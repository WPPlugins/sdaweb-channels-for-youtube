<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SDAWCHFO_Plugin {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->load_includes();
        $this->register_hooks();
    }

    private function load_includes() {
        require_once SDAWCHFO_PLUGIN_DIR . 'includes/class-db.php';
        require_once SDAWCHFO_PLUGIN_DIR . 'includes/class-api.php';
        require_once SDAWCHFO_PLUGIN_DIR . 'includes/class-channel-manager.php';
        require_once SDAWCHFO_PLUGIN_DIR . 'includes/class-video-manager.php';
        require_once SDAWCHFO_PLUGIN_DIR . 'includes/class-cache.php';
        require_once SDAWCHFO_PLUGIN_DIR . 'includes/class-shortcodes.php';
        require_once SDAWCHFO_PLUGIN_DIR . 'includes/class-rest-api.php';

        if ( is_admin() ) {
            require_once SDAWCHFO_PLUGIN_DIR . 'admin/class-admin.php';
            require_once SDAWCHFO_PLUGIN_DIR . 'admin/class-channel-list-table.php';
        }
    }

    private function register_hooks() {
        register_activation_hook( SDAWCHFO_PLUGIN_FILE, array( $this, 'activate' ) );
        register_deactivation_hook( SDAWCHFO_PLUGIN_FILE, array( $this, 'deactivate' ) );

        add_action( 'init', array( $this, 'init' ) );
        // Textdomain is loaded automatically by WordPress since 4.6.
    }

    public function activate() {
        SDAWCHFO_DB::create_tables();
        SDAWCHFO_Cache::schedule_cron();

        // Set default options.
        if ( false === get_option( 'sdawchfo_api_key' ) ) {
            add_option( 'sdawchfo_api_key', '' );
        }
        if ( false === get_option( 'sdawchfo_default_count' ) ) {
            add_option( 'sdawchfo_default_count', 50 );
        }
        if ( false === get_option( 'sdawchfo_default_layout' ) ) {
            add_option( 'sdawchfo_default_layout', 'grid' );
        }
        if ( false === get_option( 'sdawchfo_cache_interval' ) ) {
            add_option( 'sdawchfo_cache_interval', 6 );
        }
        if ( false === get_option( 'sdawchfo_thumbnail_quality' ) ) {
            add_option( 'sdawchfo_thumbnail_quality', 'high' );
        }
        if ( false === get_option( 'sdawchfo_db_version' ) ) {
            add_option( 'sdawchfo_db_version', SDAWCHFO_VERSION );
        }
    }

    public function deactivate() {
        SDAWCHFO_Cache::clear_cron();
    }

    public function init() {
        // Migrate from old "ytc_" prefix if needed.
        $this->maybe_migrate_from_ytc();

        // Run DB migrations when plugin version changes.
        $db_version = get_option( 'sdawchfo_db_version', '0' );
        if ( version_compare( $db_version, SDAWCHFO_VERSION, '<' ) ) {
            SDAWCHFO_DB::create_tables();
            SDAWCHFO_Channel_Manager::clear_transients();
            update_option( 'sdawchfo_db_version', SDAWCHFO_VERSION );
        }

        // Initialize components that need 'init'.
        SDAWCHFO_Shortcodes::register();
        SDAWCHFO_REST_API::register();

        // Register Gutenberg block.
        if ( function_exists( 'register_block_type' ) ) {
            $this->register_blocks();
        }
    }

    private function register_blocks() {
        $block_dir = SDAWCHFO_PLUGIN_DIR . 'blocks/youtube-channel';
        if ( ! file_exists( $block_dir . '/block.json' ) ) {
            return;
        }

        // Register the editor script manually so we can declare WP dependencies.
        wp_register_script(
            'sdawchfo-block-editor',
            SDAWCHFO_PLUGIN_URL . 'blocks/youtube-channel/index.js',
            array(
                'wp-blocks',
                'wp-element',
                'wp-block-editor',
                'wp-components',
                'wp-server-side-render',
                'wp-data',
                'wp-api-fetch',
                'wp-i18n',
            ),
            SDAWCHFO_VERSION,
            true
        );

        wp_set_script_translations( 'sdawchfo-block-editor', 'sdaweb-channels-for-youtube' );

        register_block_type( $block_dir, array(
            'editor_script' => 'sdawchfo-block-editor',
        ) );
    }

    /**
     * Migrate data from the old "ytc_" prefix to "sdawchfo_".
     *
     * Runs once: renames DB tables, copies options, clears old cron hooks.
     * Uses a dedicated flag so it works even if activate() already created
     * new empty tables and default options.
     */
    private function maybe_migrate_from_ytc() {
        // Already migrated.
        if ( get_option( 'sdawchfo_ytc_migrated' ) ) {
            return;
        }

        global $wpdb;

        // Check if old tables exist with data.
        $old_channels = $wpdb->prefix . 'ytc_channels';
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $has_old_tables = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $old_channels ) ) === $old_channels );

        if ( ! $has_old_tables ) {
            // No old data — mark as done and return.
            update_option( 'sdawchfo_ytc_migrated', 1 );
            return;
        }

        // 1. Drop new empty tables created by activate(), then rename old ones.
        $tables = array( 'channels', 'videos', 'cache_meta' );
        foreach ( $tables as $t ) {
            $old_name = $wpdb->prefix . 'ytc_' . $t;
            $new_name = $wpdb->prefix . 'sdawchfo_' . $t;
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange
            if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $old_name ) ) === $old_name ) {
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
                $wpdb->query( "DROP TABLE IF EXISTS `{$new_name}`" );
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
                $wpdb->query( "RENAME TABLE `{$old_name}` TO `{$new_name}`" );
            }
        }

        // 2. Migrate options (overwrite any defaults set by activate).
        $option_keys = array(
            'api_key',
            'default_count',
            'default_layout',
            'cache_interval',
            'thumbnail_quality',
            'db_version',
            'labels',
            'styles',
            'boost',
        );
        foreach ( $option_keys as $key ) {
            $old_val = get_option( 'ytc_' . $key );
            if ( false !== $old_val ) {
                update_option( 'sdawchfo_' . $key, $old_val );
                delete_option( 'ytc_' . $key );
            }
        }

        // 3. Clear old cron hooks and reschedule.
        wp_clear_scheduled_hook( 'ytc_cron_refresh' );
        wp_clear_scheduled_hook( 'ytc_cron_live_check' );
        SDAWCHFO_Cache::schedule_cron();

        // 4. Clean up old transients.
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $wpdb->query(
            "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_ytc_%' OR option_name LIKE '_transient_timeout_ytc_%'"
        );

        // 5. Mark migration as done.
        update_option( 'sdawchfo_ytc_migrated', 1 );
    }

    /**
     * Get a plugin option with default fallback.
     */
    public static function get_option( $key, $default = '' ) {
        return get_option( 'sdawchfo_' . $key, $default );
    }
}
