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
        add_action( 'admin_init', array( $this, 'add_privacy_policy_content' ) );
        // Put the two cron jobs back if they went missing (site clone/migration, a
        // cron clean-up tool, a network where activation ran for one site only).
        // schedule_cron() checks wp_next_scheduled() first, so on a healthy site
        // this does nothing (1.5.20).
        add_action( 'admin_init', array( 'SDAWCHFO_Cache', 'schedule_cron' ) );
        // Textdomain is loaded automatically by WordPress since 4.6.
    }

    /**
     * Activation. On a multisite network activated for the whole network, set up
     * every site — the hook used to run for the main site only (1.6.0).
     *
     * @param bool $network_wide Whether the plugin is being network-activated.
     */
    public function activate( $network_wide = false ) {
        if ( $network_wide && function_exists( 'is_multisite' ) && is_multisite() && function_exists( 'get_sites' ) ) {
            foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $site_id ) {
                switch_to_blog( $site_id );
                $this->activate_site();
                restore_current_blog();
            }
            return;
        }
        $this->activate_site();
    }

    /**
     * Set up the current site: tables, cron, default options.
     */
    private function activate_site() {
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

    /**
     * Run once per plugin version: DB migrations, and — since 1.5.20 — make sure
     * the cron jobs exist. WordPress does not run the activation hook on an
     * update, and that hook used to be the only place they were scheduled.
     * Public so it can be unit-tested.
     */
    public function maybe_upgrade() {
        $db_version = get_option( 'sdawchfo_db_version', '0' );
        if ( version_compare( $db_version, SDAWCHFO_VERSION, '<' ) ) {
            SDAWCHFO_DB::create_tables();
            SDAWCHFO_Channel_Manager::clear_transients();
            SDAWCHFO_Cache::schedule_cron();
            update_option( 'sdawchfo_db_version', SDAWCHFO_VERSION );
        }
    }

    public function init() {
        // Migrate from old "ytc_" prefix if needed.
        $this->maybe_migrate_from_ytc();

        $this->maybe_upgrade();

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

        wp_localize_script( 'sdawchfo-block-editor', 'sdawchfoBlockDefaults', array(
            'count'  => (int) get_option( 'sdawchfo_default_count', 50 ),
            'layout' => (string) get_option( 'sdawchfo_default_layout', 'grid' ),
        ) );

        register_block_type( $block_dir, array(
            'editor_script' => 'sdawchfo-block-editor',
            'style'         => 'sdawchfo-frontend',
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
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange
                $wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $new_name ) );
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange
                $wpdb->query( $wpdb->prepare( 'RENAME TABLE %i TO %i', $old_name, $new_name ) );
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
            $wpdb->prepare(
                "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
                '_transient_ytc_%',
                '_transient_timeout_ytc_%'
            )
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

    /**
     * Register suggested privacy policy content.
     */
    public function add_privacy_policy_content() {
        if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
            return;
        }

        $content = '<h2>' . esc_html__( 'YouTube Video Embeds', 'sdaweb-channels-for-youtube' ) . '</h2>' .
            '<p>' . esc_html__( 'This site uses the SDAweb Channels for YouTube plugin to display YouTube videos. The plugin connects to the following third-party services:', 'sdaweb-channels-for-youtube' ) . '</p>' .
            '<h3>' . esc_html__( 'YouTube Data API v3', 'sdaweb-channels-for-youtube' ) . '</h3>' .
            '<p>' . esc_html__( 'The plugin uses the YouTube Data API to fetch channel information and video metadata (titles, thumbnails, view counts, live status). API requests are made from the server and do not transmit visitor data to Google. Requests are cached and refreshed periodically via WordPress cron.', 'sdaweb-channels-for-youtube' ) . '</p>' .
            '<h3>' . esc_html__( 'Video Thumbnails and Channel Pictures', 'sdaweb-channels-for-youtube' ) . '</h3>' .
            '<p>' . esc_html__( 'Video thumbnail images are loaded directly from YouTube\'s image servers (i.ytimg.com), and channel profile pictures from Google\'s image servers (for example yt3.ggpht.com), when a page containing the plugin is rendered. This means Google can see the visitor\'s IP address as soon as the page loads, before any video is played.', 'sdaweb-channels-for-youtube' ) . '</p>' .
            '<h3>' . esc_html__( 'YouTube Video Player', 'sdaweb-channels-for-youtube' ) . '</h3>' .
            '<p>' . esc_html__( 'So that the first video starts quickly, the visitor\'s browser opens a connection to youtube-nocookie.com when a page containing the plugin is loaded. No video, cookies or page content are sent at that point, but YouTube can see the visitor\'s IP address. When a visitor plays a video, an iframe from youtube-nocookie.com (privacy-enhanced mode) is loaded. At that point, YouTube may set cookies and collect data according to its privacy policy.', 'sdaweb-channels-for-youtube' ) . '</p>' .
            '<p>' . esc_html__( 'For more information, see:', 'sdaweb-channels-for-youtube' ) . '</p>' .
            '<ul>' .
            '<li><a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Google Privacy Policy', 'sdaweb-channels-for-youtube' ) . '</a></li>' .
            '<li><a href="https://developers.google.com/youtube/terms/api-services-terms-of-service" target="_blank" rel="noopener noreferrer">' . esc_html__( 'YouTube API Terms of Service', 'sdaweb-channels-for-youtube' ) . '</a></li>' .
            '</ul>';

        wp_add_privacy_policy_content(
            'SDAweb Channels for YouTube',
            wp_kses_post( $content )
        );
    }
}
