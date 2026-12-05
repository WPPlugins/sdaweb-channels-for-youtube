<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SDAWCHFO_DB {

    public static function channels_table() {
        global $wpdb;
        return $wpdb->prefix . 'sdawchfo_channels';
    }

    public static function videos_table() {
        global $wpdb;
        return $wpdb->prefix . 'sdawchfo_videos';
    }

    public static function cache_meta_table() {
        global $wpdb;
        return $wpdb->prefix . 'sdawchfo_cache_meta';
    }

    public static function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        $channels_table = self::channels_table();
        $videos_table   = self::videos_table();
        $cache_table    = self::cache_meta_table();

        $sql_channels = "CREATE TABLE {$channels_table} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            channel_id varchar(30) NOT NULL,
            handle varchar(100) DEFAULT '',
            title varchar(255) NOT NULL DEFAULT '',
            custom_label varchar(255) DEFAULT '',
            description text,
            avatar_url varchar(500) DEFAULT '',
            banner_url varchar(500) DEFAULT '',
            subscriber_count bigint(20) unsigned DEFAULT 0,
            video_count bigint(20) unsigned DEFAULT 0,
            uploads_playlist_id varchar(50) DEFAULT '',
            sort_order int(11) NOT NULL DEFAULT 0,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY channel_id (channel_id),
            KEY sort_order (sort_order)
        ) $charset_collate;";

        $sql_videos = "CREATE TABLE {$videos_table} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            video_id varchar(20) NOT NULL,
            channel_id varchar(30) NOT NULL,
            title varchar(500) NOT NULL DEFAULT '',
            description text,
            published_at datetime DEFAULT NULL,
            duration varchar(20) DEFAULT '',
            thumbnail_medium varchar(500) DEFAULT '',
            thumbnail_high varchar(500) DEFAULT '',
            thumbnail_maxres varchar(500) DEFAULT '',
            view_count bigint(20) unsigned DEFAULT 0,
            like_count bigint(20) unsigned DEFAULT 0,
            comment_count bigint(20) unsigned DEFAULT 0,
            is_live tinyint(1) DEFAULT 0,
            is_short tinyint(1) DEFAULT 0,
            live_status varchar(10) DEFAULT 'none',
            scheduled_at datetime DEFAULT NULL,
            actual_start_at datetime DEFAULT NULL,
            concurrent_viewers bigint(20) unsigned DEFAULT 0,
            definition varchar(10) DEFAULT 'hd',
            embed_html text,
            fetched_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY video_id (video_id),
            KEY channel_id (channel_id),
            KEY published_at (published_at),
            KEY live_status (live_status)
        ) $charset_collate;";

        $sql_cache = "CREATE TABLE {$cache_table} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            channel_id varchar(30) NOT NULL,
            last_fetch datetime DEFAULT NULL,
            next_fetch datetime DEFAULT NULL,
            status varchar(20) NOT NULL DEFAULT 'pending',
            error_message text,
            PRIMARY KEY  (id),
            UNIQUE KEY channel_id (channel_id)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql_channels );
        dbDelta( $sql_videos );
        dbDelta( $sql_cache );
    }

    public static function drop_tables() {
        global $wpdb;
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Schema cleanup only runs on uninstall.
        $videos   = esc_sql( self::videos_table() );
        $cache    = esc_sql( self::cache_meta_table() );
        $channels = esc_sql( self::channels_table() );
        $wpdb->query( "DROP TABLE IF EXISTS {$videos}" );
        $wpdb->query( "DROP TABLE IF EXISTS {$cache}" );
        $wpdb->query( "DROP TABLE IF EXISTS {$channels}" );
        // phpcs:enable
    }

    public static function delete_options() {
        delete_option( 'sdawchfo_api_key' );
        delete_option( 'sdawchfo_default_count' );
        delete_option( 'sdawchfo_default_layout' );
        delete_option( 'sdawchfo_cache_interval' );
        delete_option( 'sdawchfo_thumbnail_quality' );
        delete_option( 'sdawchfo_db_version' );
        delete_option( 'sdawchfo_labels' );
        delete_option( 'sdawchfo_styles' );
        delete_option( 'sdawchfo_boost' );
        delete_option( 'sdawchfo_live_refresh' );
        delete_option( 'sdawchfo_ytc_migrated' );
        delete_option( 'sdawchfo_cache_ver' );
        delete_option( 'sdawchfo_api_last_ok' );
        delete_option( 'sdawchfo_api_last_error' );
    }
}
