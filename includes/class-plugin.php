<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class YTC_Plugin {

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
        require_once YTC_PLUGIN_DIR . 'includes/class-db.php';
        require_once YTC_PLUGIN_DIR . 'includes/class-api.php';
        require_once YTC_PLUGIN_DIR . 'includes/class-channel-manager.php';
        require_once YTC_PLUGIN_DIR . 'includes/class-video-manager.php';
        require_once YTC_PLUGIN_DIR . 'includes/class-cache.php';
        require_once YTC_PLUGIN_DIR . 'includes/class-shortcodes.php';
        require_once YTC_PLUGIN_DIR . 'includes/class-rest-api.php';

        if ( is_admin() ) {
            require_once YTC_PLUGIN_DIR . 'admin/class-admin.php';
            require_once YTC_PLUGIN_DIR . 'admin/class-channel-list-table.php';
        }
    }

    private function register_hooks() {
        register_activation_hook( YTC_PLUGIN_FILE, array( $this, 'activate' ) );
        register_deactivation_hook( YTC_PLUGIN_FILE, array( $this, 'deactivate' ) );

        add_action( 'init', array( $this, 'init' ) );
        // Textdomain is loaded automatically by WordPress since 4.6.
    }

    public function activate() {
        YTC_DB::create_tables();
        YTC_Cache::schedule_cron();

        // Set default options.
        if ( false === get_option( 'ytc_api_key' ) ) {
            add_option( 'ytc_api_key', '' );
        }
        if ( false === get_option( 'ytc_default_count' ) ) {
            add_option( 'ytc_default_count', 50 );
        }
        if ( false === get_option( 'ytc_default_layout' ) ) {
            add_option( 'ytc_default_layout', 'grid' );
        }
        if ( false === get_option( 'ytc_cache_interval' ) ) {
            add_option( 'ytc_cache_interval', 6 );
        }
        if ( false === get_option( 'ytc_thumbnail_quality' ) ) {
            add_option( 'ytc_thumbnail_quality', 'high' );
        }
        if ( false === get_option( 'ytc_db_version' ) ) {
            add_option( 'ytc_db_version', YTC_VERSION );
        }
    }

    public function deactivate() {
        YTC_Cache::clear_cron();
    }

    public function init() {
        // Run DB migrations when plugin version changes.
        $db_version = get_option( 'ytc_db_version', '0' );
        if ( version_compare( $db_version, YTC_VERSION, '<' ) ) {
            YTC_DB::create_tables();
            update_option( 'ytc_db_version', YTC_VERSION );
        }

        // Initialize components that need 'init'.
        YTC_Shortcodes::register();
        YTC_REST_API::register();

        // Register Gutenberg block.
        if ( function_exists( 'register_block_type' ) ) {
            $this->register_blocks();
        }
    }

    private function register_blocks() {
        $block_dir = YTC_PLUGIN_DIR . 'blocks/youtube-channel';
        if ( ! file_exists( $block_dir . '/block.json' ) ) {
            return;
        }

        // Register the editor script manually so we can declare WP dependencies.
        wp_register_script(
            'ytc-block-editor',
            YTC_PLUGIN_URL . 'blocks/youtube-channel/index.js',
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
            YTC_VERSION,
            true
        );

        wp_set_script_translations( 'ytc-block-editor', 'sdaweb-channels-for-youtube' );

        register_block_type( $block_dir, array(
            'editor_script' => 'ytc-block-editor',
        ) );
    }

    /**
     * Get a plugin option with default fallback.
     */
    public static function get_option( $key, $default = '' ) {
        return get_option( 'ytc_' . $key, $default );
    }
}
