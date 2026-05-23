<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SDAWCHFO_Cache {

    const CRON_HOOK      = 'sdawchfo_cron_refresh';
    const LIVE_CRON_HOOK = 'sdawchfo_cron_live_check';

    /**
     * Register custom cron schedules.
     */
    public static function cron_schedules( $schedules ) {
        $schedules['sdawchfo_one_minute'] = array(
            'interval' => 60,
            'display'  => __( 'Every Minute', 'sdaweb-channels-for-youtube' ),
        );
        $schedules['sdawchfo_five_minutes'] = array(
            'interval' => 300,
            'display'  => __( 'Every 5 Minutes', 'sdaweb-channels-for-youtube' ),
        );
        $schedules['sdawchfo_every_2_hours'] = array(
            'interval' => 2 * HOUR_IN_SECONDS,
            'display'  => __( 'Every 2 Hours', 'sdaweb-channels-for-youtube' ),
        );
        $schedules['sdawchfo_every_4_hours'] = array(
            'interval' => 4 * HOUR_IN_SECONDS,
            'display'  => __( 'Every 4 Hours', 'sdaweb-channels-for-youtube' ),
        );
        $schedules['sdawchfo_every_6_hours'] = array(
            'interval' => 6 * HOUR_IN_SECONDS,
            'display'  => __( 'Every 6 Hours', 'sdaweb-channels-for-youtube' ),
        );
        $schedules['sdawchfo_every_12_hours'] = array(
            'interval' => 12 * HOUR_IN_SECONDS,
            'display'  => __( 'Every 12 Hours', 'sdaweb-channels-for-youtube' ),
        );
        return $schedules;
    }

    /**
     * Return the appropriate live-check cron schedule.
     * When boost is enabled, use 1-minute intervals; otherwise 5-minute.
     */
    private static function get_live_schedule() {
        $boost = get_option( 'sdawchfo_boost', array() );
        return ! empty( $boost['enabled'] ) ? 'sdawchfo_one_minute' : 'sdawchfo_five_minutes';
    }

    /**
     * Map the cache interval setting to a WP cron schedule name.
     */
    private static function get_cron_schedule() {
        $interval = (int) get_option( 'sdawchfo_cache_interval', 6 );
        $map = array(
            1  => 'hourly',
            2  => 'sdawchfo_every_2_hours',
            4  => 'sdawchfo_every_4_hours',
            6  => 'sdawchfo_every_6_hours',
            12 => 'sdawchfo_every_12_hours',
            24 => 'daily',
        );
        return isset( $map[ $interval ] ) ? $map[ $interval ] : 'sdawchfo_every_6_hours';
    }

    /**
     * Schedule the cron events.
     */
    public static function schedule_cron() {
        if ( ! wp_next_scheduled( self::CRON_HOOK ) ) {
            wp_schedule_event( time() + HOUR_IN_SECONDS, self::get_cron_schedule(), self::CRON_HOOK );
        }
        if ( ! wp_next_scheduled( self::LIVE_CRON_HOOK ) ) {
            wp_schedule_event( time() + 5 * MINUTE_IN_SECONDS, self::get_live_schedule(), self::LIVE_CRON_HOOK );
        }
    }

    /**
     * Reschedule the main refresh cron (e.g. when interval setting changes).
     */
    public static function reschedule_cron() {
        $timestamp = wp_next_scheduled( self::CRON_HOOK );
        if ( $timestamp ) {
            wp_unschedule_event( $timestamp, self::CRON_HOOK );
        }
        wp_schedule_event( time(), self::get_cron_schedule(), self::CRON_HOOK );
    }

    /**
     * Reschedule the live-check cron (e.g. when boost settings change).
     */
    public static function reschedule_live_cron() {
        $timestamp = wp_next_scheduled( self::LIVE_CRON_HOOK );
        if ( $timestamp ) {
            wp_unschedule_event( $timestamp, self::LIVE_CRON_HOOK );
        }
        wp_schedule_event( time(), self::get_live_schedule(), self::LIVE_CRON_HOOK );
        // Clear the throttle transient so the new schedule takes effect immediately.
        delete_transient( 'sdawchfo_last_live_check' );
    }

    /**
     * Check if the current moment falls inside the broadcast boost window.
     */
    private static function is_boost_window() {
        $boost = get_option( 'sdawchfo_boost', array() );
        if ( empty( $boost['enabled'] ) ) {
            return false;
        }

        $day   = isset( $boost['day'] ) ? (int) $boost['day'] : 6;
        $start = isset( $boost['start'] ) ? $boost['start'] : '10:30';
        $end   = isset( $boost['end'] ) ? $boost['end'] : '13:00';

        $current_day  = (int) wp_date( 'w' );
        if ( $current_day !== $day ) {
            return false;
        }

        $current_time = wp_date( 'H:i' );
        return ( $current_time >= $start && $current_time < $end );
    }

    /**
     * Clear the cron events.
     */
    public static function clear_cron() {
        $timestamp = wp_next_scheduled( self::CRON_HOOK );
        if ( $timestamp ) {
            wp_unschedule_event( $timestamp, self::CRON_HOOK );
        }
        $live_timestamp = wp_next_scheduled( self::LIVE_CRON_HOOK );
        if ( $live_timestamp ) {
            wp_unschedule_event( $live_timestamp, self::LIVE_CRON_HOOK );
        }
    }

    /**
     * Cron callback: refresh stale channels.
     * Processes up to 3 stale channels per run to keep all channels fresh.
     */
    public static function cron_refresh() {
        global $wpdb;

        $interval_hours = (int) get_option( 'sdawchfo_cache_interval', 6 );
        $cache_table    = esc_sql( SDAWCHFO_DB::cache_meta_table() );

        // Find up to 3 channels with the oldest last_fetch that are past due.
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $stale_channels = $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM {$cache_table}
             WHERE last_fetch IS NULL
                OR last_fetch < DATE_SUB(UTC_TIMESTAMP(), INTERVAL %d HOUR)
             ORDER BY last_fetch ASC
             LIMIT 3",
            $interval_hours
        ) );
        // phpcs:enable

        if ( empty( $stale_channels ) ) {
            return; // All channels are fresh.
        }

        foreach ( $stale_channels as $channel_meta ) {
            self::refresh_channel( $channel_meta->channel_id );
        }
    }

    /**
     * Force-refresh a single channel.
     */
    public static function force_refresh( $channel_db_id ) {
        $channel = SDAWCHFO_Channel_Manager::get_channel( $channel_db_id );
        if ( ! $channel ) {
            return new WP_Error( 'sdawchfo_not_found', __( 'Channel not found.', 'sdaweb-channels-for-youtube' ) );
        }

        // Refresh channel info from API.
        $info_result = SDAWCHFO_Channel_Manager::refresh_channel_info( $channel_db_id );
        if ( is_wp_error( $info_result ) ) {
            self::update_cache_meta( $channel->channel_id, 'error', $info_result->get_error_message() );
            return $info_result;
        }

        // Fetch videos.
        return self::refresh_channel( $channel->channel_id );
    }

    /**
     * Force-refresh all channels.
     */
    public static function force_refresh_all() {
        $channels = SDAWCHFO_Channel_Manager::get_channels();
        $results  = array();

        foreach ( $channels as $ch ) {
            $results[ $ch->channel_id ] = self::refresh_channel( $ch->channel_id );
        }

        return $results;
    }

    /**
     * Refresh videos for a channel (by YouTube channel_id).
     */
    private static function refresh_channel( $yt_channel_id ) {
        global $wpdb;

        $channel = SDAWCHFO_Channel_Manager::get_channel_by_yt_id( $yt_channel_id );
        if ( ! $channel ) {
            return new WP_Error( 'sdawchfo_not_found', __( 'Channel not found.', 'sdaweb-channels-for-youtube' ) );
        }

        self::update_cache_meta( $yt_channel_id, 'refreshing' );

        /**
         * Fires immediately before a channel's videos are refreshed from the YouTube API.
         *
         * Useful for logging, analytics, or temporarily disabling other behaviour
         * during a refresh. Do not throw exceptions — refresh continues regardless.
         *
         * @since 1.5.0
         * @param string $yt_channel_id The YouTube channel ID being refreshed.
         * @param object $channel       The channel row from the DB.
         */
        do_action( 'sdawchfo_before_refresh_channel', $yt_channel_id, $channel );

        $default_count = (int) get_option( 'sdawchfo_default_count', 50 );
        $count = max( $default_count, 50 ); // Fetch at least 50 to have a good cache.

        $result = SDAWCHFO_Video_Manager::fetch_videos( $channel->id, $count );

        if ( is_wp_error( $result ) ) {
            self::update_cache_meta( $yt_channel_id, 'error', $result->get_error_message() );
            return $result;
        }

        $now            = current_time( 'mysql', true );
        $interval_hours = (int) get_option( 'sdawchfo_cache_interval', 6 );
        $next           = gmdate( 'Y-m-d H:i:s', time() + ( $interval_hours * HOUR_IN_SECONDS ) );

        self::update_cache_meta( $yt_channel_id, 'ok', '', $now, $next );

        // Clear shortcode transients since data changed.
        self::clear_transients();

        /**
         * Fires after a channel's videos have been successfully refreshed from the YouTube API.
         *
         * Receives the number of videos stored. Use this to bust page caches,
         * notify external systems, write to a log, or send a Slack message.
         *
         * @since 1.5.0
         * @param string $yt_channel_id The YouTube channel ID that was refreshed.
         * @param object $channel       The channel row from the DB.
         * @param int    $stored        Number of videos stored in this refresh.
         */
        do_action( 'sdawchfo_after_refresh_channel', $yt_channel_id, $channel, $result );

        return $result;
    }

    /**
     * Update the cache_meta row for a channel.
     */
    private static function update_cache_meta( $yt_channel_id, $status, $error = '', $last_fetch = null, $next_fetch = null ) {
        global $wpdb;
        $table = esc_sql( SDAWCHFO_DB::cache_meta_table() );

        $data = array( 'status' => $status );
        if ( $error ) {
            $data['error_message'] = $error;
        }
        if ( $last_fetch ) {
            $data['last_fetch'] = $last_fetch;
        }
        if ( $next_fetch ) {
            $data['next_fetch'] = $next_fetch;
        }

        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $existing = $wpdb->get_var( $wpdb->prepare(
            "SELECT id FROM {$table} WHERE channel_id = %s",
            $yt_channel_id
        ) );
        // phpcs:enable

        if ( $existing ) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
            $wpdb->update( $table, $data, array( 'channel_id' => $yt_channel_id ) );
        } else {
            $data['channel_id'] = $yt_channel_id;
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
            $wpdb->insert( $table, $data );
        }
    }

    /**
     * Get cache status for a channel.
     */
    public static function get_cache_status( $yt_channel_id ) {
        global $wpdb;
        $table = esc_sql( SDAWCHFO_DB::cache_meta_table() );
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM {$table} WHERE channel_id = %s",
            $yt_channel_id
        ) );
        // phpcs:enable
    }

    /**
     * Cron callback: re-check live/upcoming videos.
     * Runs every 1 minute when boost is enabled, every 5 minutes otherwise.
     * During the boost window the check runs on every invocation (~1 min).
     * Outside the boost window it throttles to every 5 minutes.
     * Also discovers new videos via free RSS feeds to catch scheduled
     * broadcasts that the uploads playlist may not include yet.
     */
    public static function cron_live_check() {
        // Smart throttling when boost mode is enabled.
        $boost = get_option( 'sdawchfo_boost', array() );
        if ( ! empty( $boost['enabled'] ) ) {
            $now           = time();
            $last          = (int) get_transient( 'sdawchfo_last_live_check' );
            $in_boost      = self::is_boost_window();
            $min_interval  = $in_boost ? 50 : 250; // ~1 min vs ~5 min (with small buffer).

            if ( $last && ( $now - $last ) < $min_interval ) {
                return; // Too soon — skip this invocation.
            }
            set_transient( 'sdawchfo_last_live_check', $now, HOUR_IN_SECONDS );
        }

        // 0. Expire stale live/upcoming entries that the API missed.
        $expired = SDAWCHFO_Video_Manager::expire_stale_live_statuses();
        if ( $expired > 0 ) {
            self::clear_transients();
        }

        // 1. Gather known live/upcoming + recent video IDs from DB.
        $live_ids   = SDAWCHFO_Video_Manager::get_live_video_ids();
        $recent_ids = SDAWCHFO_Video_Manager::get_recent_video_ids();

        // 2. Discover new video IDs from each channel's RSS feed (free, no quota).
        //    During the boost window, cache RSS for only 2 minutes instead of 15
        //    so unscheduled live broadcasts are discovered faster.
        $in_boost    = self::is_boost_window();
        $rss_cache   = $in_boost ? 2 * MINUTE_IN_SECONDS : 15 * MINUTE_IN_SECONDS;
        $rss_ids     = array();
        $channels    = SDAWCHFO_Channel_Manager::get_channels();

        // When entering boost, clear any long-lived RSS transients left over
        // from outside the window so the shorter cache takes effect immediately.
        if ( $in_boost ) {
            foreach ( $channels as $ch ) {
                $rss_key  = 'sdawchfo_rss_' . $ch->channel_id;
                $rss_timeout = (int) get_option( '_transient_timeout_' . $rss_key, 0 );
                if ( $rss_timeout && ( $rss_timeout - time() ) > $rss_cache ) {
                    delete_transient( $rss_key );
                }
            }
        }

        foreach ( $channels as $ch ) {
            $rss_ids = array_merge( $rss_ids, SDAWCHFO_API::get_rss_video_ids( $ch->channel_id, $rss_cache ) );
        }

        // 3. Boost window only: also poll each channel's uploads playlist for the top 5 IDs.
        //    YouTube's channel RSS feed frequently omits scheduled broadcasts created
        //    shortly before air time; the uploads playlist always includes them. Cost is
        //    1 quota unit per channel per tick. Out of boost, this block is skipped so
        //    quota and behaviour are unchanged for users with no boost configured.
        $playlist_ids = array();
        if ( $in_boost ) {
            foreach ( $channels as $ch ) {
                if ( empty( $ch->uploads_playlist_id ) ) {
                    continue;
                }
                $result = SDAWCHFO_API::get_uploads( $ch->uploads_playlist_id, 5 );
                if ( ! is_wp_error( $result ) ) {
                    $playlist_ids = array_merge( $playlist_ids, $result['video_ids'] );
                }
            }
        }

        // Order matters for the 50-ID cap below: live > playlist (most authoritative for
        // new schedules) > rss > recent. Ensures newly-scheduled streams survive the slice.
        $video_ids = array_unique( array_merge( $live_ids, $playlist_ids, $rss_ids, $recent_ids ) );
        if ( empty( $video_ids ) ) {
            return;
        }

        // Limit to 50 videos per check (one API call = 1 quota unit).
        $video_ids = array_slice( $video_ids, 0, 50 );

        $videos = SDAWCHFO_API::get_video_details( $video_ids );
        if ( is_wp_error( $videos ) ) {
            return;
        }

        $changed = false;
        foreach ( $videos as $video ) {
            if ( SDAWCHFO_Video_Manager::upsert_video( $video ) ) {
                $changed = true;
            }
        }

        if ( $changed ) {
            self::clear_transients();
        }
    }

    /**
     * Clear rendering caches: shortcode-output transients and the inline-CSS transient.
     *
     * Deliberately does NOT touch the RSS feed cache (`sdawchfo_rss_*`) or the
     * live-check throttle marker (`sdawchfo_last_live_check`) — those are
     * independent of rendered HTML, and re-fetching them on every settings
     * save or refresh would waste network round-trips.
     */
    public static function clear_transients() {
        global $wpdb;
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        // Bulk transient cleanup — no per-key API exists for wildcard deletion.
        $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( '_transient_sdawchfo_sc_' ) . '%' ) );
        $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( '_transient_timeout_sdawchfo_sc_' ) . '%' ) );
        // phpcs:enable
        delete_transient( 'sdawchfo_inline_css' );
    }

    /**
     * Clear every plugin transient — including RSS feed caches and throttle markers.
     *
     * Used only on uninstall. Day-to-day invalidation should use clear_transients().
     */
    public static function clear_all_transients() {
        global $wpdb;
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( '_transient_sdawchfo_' ) . '%' ) );
        $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( '_transient_timeout_sdawchfo_' ) . '%' ) );
        // phpcs:enable
    }
}

// Register cron hooks outside class context for WP-Cron.
add_action( SDAWCHFO_Cache::CRON_HOOK, array( 'SDAWCHFO_Cache', 'cron_refresh' ) );
add_action( SDAWCHFO_Cache::LIVE_CRON_HOOK, array( 'SDAWCHFO_Cache', 'cron_live_check' ) );
add_filter( 'cron_schedules', array( 'SDAWCHFO_Cache', 'cron_schedules' ) );
