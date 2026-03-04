<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class YTC_Channel_Manager {

    /**
     * Add a channel by URL, ID, or handle.
     */
    public static function add_channel( $input, $custom_label = '' ) {
        global $wpdb;

        $data = YTC_API::resolve_channel( $input );
        if ( is_wp_error( $data ) ) {
            return $data;
        }

        $table = esc_sql( YTC_DB::channels_table() );

        // Check for duplicate.
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $existing = $wpdb->get_var( $wpdb->prepare(
            "SELECT id FROM {$table} WHERE channel_id = %s",
            $data['channel_id']
        ) );
        // phpcs:enable

        if ( $existing ) {
            return new WP_Error( 'ytc_duplicate', __( 'This channel has already been added.', 'sdaweb-channels-for-youtube' ) );
        }

        // Get next sort order.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $max_sort = (int) $wpdb->get_var( "SELECT MAX(sort_order) FROM {$table}" );

        $now = current_time( 'mysql', true );

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $wpdb->insert( YTC_DB::channels_table(), array(
            'channel_id'          => $data['channel_id'],
            'handle'              => $data['handle'],
            'title'               => $data['title'],
            'custom_label'        => $custom_label ?: $data['title'],
            'description'         => $data['description'],
            'avatar_url'          => $data['avatar_url'],
            'banner_url'          => $data['banner_url'],
            'subscriber_count'    => $data['subscriber_count'],
            'video_count'         => $data['video_count'],
            'uploads_playlist_id' => $data['uploads_playlist_id'],
            'sort_order'          => $max_sort + 1,
            'created_at'          => $now,
            'updated_at'          => $now,
        ) );

        $channel_db_id = $wpdb->insert_id;

        if ( ! $channel_db_id ) {
            return new WP_Error( 'ytc_db_error', __( 'Failed to insert channel into database.', 'sdaweb-channels-for-youtube' ) );
        }

        // Create cache_meta entry.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $wpdb->insert( YTC_DB::cache_meta_table(), array(
            'channel_id' => $data['channel_id'],
            'status'     => 'pending',
        ) );

        return $channel_db_id;
    }

    /**
     * Remove a channel and all its data.
     */
    public static function remove_channel( $id ) {
        global $wpdb;

        $channel = self::get_channel( $id );
        if ( ! $channel ) {
            return new WP_Error( 'ytc_not_found', __( 'Channel not found.', 'sdaweb-channels-for-youtube' ) );
        }

        // Delete videos.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $wpdb->delete( YTC_DB::videos_table(), array( 'channel_id' => $channel->channel_id ) );

        // Delete cache_meta.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $wpdb->delete( YTC_DB::cache_meta_table(), array( 'channel_id' => $channel->channel_id ) );

        // Delete channel.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $wpdb->delete( YTC_DB::channels_table(), array( 'id' => $id ) );

        // Clear related transients.
        self::clear_transients();

        return true;
    }

    /**
     * Update channel fields.
     */
    public static function update_channel( $id, $data ) {
        global $wpdb;

        $allowed = array( 'custom_label', 'sort_order' );
        $update  = array();

        foreach ( $allowed as $field ) {
            if ( isset( $data[ $field ] ) ) {
                $update[ $field ] = $data[ $field ];
            }
        }

        if ( empty( $update ) ) {
            return false;
        }

        $update['updated_at'] = current_time( 'mysql', true );

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $result = $wpdb->update( YTC_DB::channels_table(), $update, array( 'id' => $id ) );

        self::clear_transients();

        return $result !== false;
    }

    /**
     * Get a single channel by DB id.
     */
    public static function get_channel( $id ) {
        global $wpdb;
        $table = esc_sql( YTC_DB::channels_table() );
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM {$table} WHERE id = %d",
            $id
        ) );
        // phpcs:enable
    }

    /**
     * Get a single channel by YouTube channel_id.
     */
    public static function get_channel_by_yt_id( $channel_id ) {
        global $wpdb;
        $table = esc_sql( YTC_DB::channels_table() );
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM {$table} WHERE channel_id = %s",
            $channel_id
        ) );
        // phpcs:enable
    }

    /**
     * Get a channel by handle.
     */
    public static function get_channel_by_handle( $handle ) {
        global $wpdb;
        $handle = ltrim( $handle, '@' );
        $table  = esc_sql( YTC_DB::channels_table() );
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM {$table} WHERE handle = %s OR handle = %s",
            $handle,
            '@' . $handle
        ) );
        // phpcs:enable
    }

    /**
     * Get channels with optional filtering/sorting.
     */
    public static function get_channels( $args = array() ) {
        global $wpdb;

        $defaults = array(
            'orderby' => 'sort_order',
            'order'   => 'ASC',
            'ids'     => array(),
        );
        $args = wp_parse_args( $args, $defaults );

        $table = esc_sql( YTC_DB::channels_table() );
        $where = '1=1';
        $params = array();

        if ( ! empty( $args['ids'] ) ) {
            $placeholders = implode( ',', array_fill( 0, count( $args['ids'] ), '%s' ) );
            $where .= " AND channel_id IN ($placeholders)";
            $params = array_merge( $params, $args['ids'] );
        }

        $orderby = in_array( $args['orderby'], array( 'sort_order', 'title', 'created_at' ), true ) ? $args['orderby'] : 'sort_order';
        $order   = strtoupper( $args['order'] ) === 'DESC' ? 'DESC' : 'ASC';

        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- $orderby/$order are whitelisted; $where uses prepare() placeholders for user values.
        $sql = "SELECT * FROM {$table} WHERE {$where} ORDER BY {$orderby} {$order}";

        if ( ! empty( $params ) ) {
            $sql = $wpdb->prepare( $sql, $params );
        }

        $results = $wpdb->get_results( $sql );
        // phpcs:enable

        // When explicit ids are provided, preserve their order.
        if ( ! empty( $args['ids'] ) ) {
            $id_order = array_flip( $args['ids'] );
            usort( $results, function ( $a, $b ) use ( $id_order ) {
                $pos_a = isset( $id_order[ $a->channel_id ] ) ? $id_order[ $a->channel_id ] : PHP_INT_MAX;
                $pos_b = isset( $id_order[ $b->channel_id ] ) ? $id_order[ $b->channel_id ] : PHP_INT_MAX;
                return $pos_a - $pos_b;
            } );
        }

        return $results;
    }

    /**
     * Reorder channels by an array of DB IDs.
     */
    public static function reorder_channels( $ordered_ids ) {
        global $wpdb;
        if ( empty( $ordered_ids ) ) {
            return true;
        }

        $table_name = YTC_DB::channels_table();
        foreach ( $ordered_ids as $index => $id ) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom table, cache cleared below.
            $wpdb->update( $table_name, array( 'sort_order' => $index + 1 ), array( 'id' => (int) $id ), array( '%d' ), array( '%d' ) );
        }

        self::clear_transients();
        return true;
    }

    /**
     * Refresh a channel's info from the API.
     */
    public static function refresh_channel_info( $id ) {
        global $wpdb;

        $channel = self::get_channel( $id );
        if ( ! $channel ) {
            return new WP_Error( 'ytc_not_found', __( 'Channel not found.', 'sdaweb-channels-for-youtube' ) );
        }

        $data = YTC_API::get_channel_info( $channel->channel_id );
        if ( is_wp_error( $data ) ) {
            return $data;
        }

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $wpdb->update( YTC_DB::channels_table(), array(
            'handle'              => $data['handle'],
            'title'               => $data['title'],
            'description'         => $data['description'],
            'avatar_url'          => $data['avatar_url'],
            'banner_url'          => $data['banner_url'],
            'subscriber_count'    => $data['subscriber_count'],
            'video_count'         => $data['video_count'],
            'uploads_playlist_id' => $data['uploads_playlist_id'],
            'updated_at'          => current_time( 'mysql', true ),
        ), array( 'id' => $id ) );

        return true;
    }

    /**
     * Get channel count.
     */
    public static function count() {
        global $wpdb;
        $table = esc_sql( YTC_DB::channels_table() );
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
    }

    /**
     * Clear all shortcode-related transients.
     */
    public static function clear_transients() {
        global $wpdb;
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        // Bulk transient cleanup — no per-key API exists for wildcard deletion.
        $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( '_transient_ytc_' ) . '%' ) );
        $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( '_transient_timeout_ytc_' ) . '%' ) );
        // phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
    }
}
