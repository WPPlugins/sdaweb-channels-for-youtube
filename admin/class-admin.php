<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SDAWCHFO_Admin {

    private static $initiated = false;

    public static function init() {
        if ( self::$initiated ) {
            return;
        }
        self::$initiated = true;

        add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
        add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );

        // AJAX handlers.
        add_action( 'wp_ajax_sdawchfo_add_channel', array( __CLASS__, 'ajax_add_channel' ) );
        add_action( 'wp_ajax_sdawchfo_refresh_channel', array( __CLASS__, 'ajax_refresh_channel' ) );
        add_action( 'wp_ajax_sdawchfo_refresh_all', array( __CLASS__, 'ajax_refresh_all' ) );
        add_action( 'wp_ajax_sdawchfo_get_channel_ids', array( __CLASS__, 'ajax_get_channel_ids' ) );
        add_action( 'wp_ajax_sdawchfo_delete_channel', array( __CLASS__, 'ajax_delete_channel' ) );
        add_action( 'wp_ajax_sdawchfo_reorder_channels', array( __CLASS__, 'ajax_reorder_channels' ) );
        add_action( 'wp_ajax_sdawchfo_test_api_key', array( __CLASS__, 'ajax_test_api_key' ) );
        add_action( 'wp_ajax_sdawchfo_import', array( __CLASS__, 'ajax_import' ) );

        // Admin-post handler for file download (export).
        add_action( 'admin_post_sdawchfo_export', array( __CLASS__, 'handle_export' ) );
    }

    public static function register_menu() {
        add_menu_page(
            __( 'YouTube Channels', 'sdaweb-channels-for-youtube' ),
            __( 'YouTube Channels', 'sdaweb-channels-for-youtube' ),
            'manage_options',
            'sdawchfo-dashboard',
            array( __CLASS__, 'render_dashboard' ),
            'dashicons-video-alt3',
            30
        );

        add_submenu_page(
            'sdawchfo-dashboard',
            __( 'Dashboard', 'sdaweb-channels-for-youtube' ),
            __( 'Dashboard', 'sdaweb-channels-for-youtube' ),
            'manage_options',
            'sdawchfo-dashboard',
            array( __CLASS__, 'render_dashboard' )
        );

        add_submenu_page(
            'sdawchfo-dashboard',
            __( 'Channels', 'sdaweb-channels-for-youtube' ),
            __( 'Channels', 'sdaweb-channels-for-youtube' ),
            'manage_options',
            'sdawchfo-channels',
            array( __CLASS__, 'render_channels' )
        );

        add_submenu_page(
            'sdawchfo-dashboard',
            __( 'Settings', 'sdaweb-channels-for-youtube' ),
            __( 'Settings', 'sdaweb-channels-for-youtube' ),
            'manage_options',
            'sdawchfo-settings',
            array( __CLASS__, 'render_settings' )
        );
    }

    public static function register_settings() {
        register_setting( 'sdawchfo_settings', 'sdawchfo_api_key', array(
            'sanitize_callback' => 'sanitize_text_field',
        ) );
        register_setting( 'sdawchfo_settings', 'sdawchfo_default_count', array(
            'sanitize_callback' => array( __CLASS__, 'sanitize_default_count' ),
        ) );
        register_setting( 'sdawchfo_settings', 'sdawchfo_default_layout', array(
            'sanitize_callback' => array( __CLASS__, 'sanitize_default_layout' ),
        ) );
        register_setting( 'sdawchfo_settings', 'sdawchfo_cache_interval', array(
            'sanitize_callback' => array( __CLASS__, 'sanitize_cache_interval' ),
        ) );
        register_setting( 'sdawchfo_settings', 'sdawchfo_thumbnail_quality', array(
            'sanitize_callback' => array( __CLASS__, 'sanitize_thumbnail_quality' ),
        ) );
        register_setting( 'sdawchfo_settings', 'sdawchfo_labels', array(
            'sanitize_callback' => array( __CLASS__, 'sanitize_labels' ),
        ) );
        register_setting( 'sdawchfo_settings', 'sdawchfo_styles', array(
            'sanitize_callback' => array( __CLASS__, 'sanitize_styles' ),
        ) );
        register_setting( 'sdawchfo_settings', 'sdawchfo_boost', array(
            'sanitize_callback' => array( __CLASS__, 'sanitize_boost' ),
        ) );

        // Clear shortcode output cache when any display setting changes.
        $cache_settings = array( 'sdawchfo_default_count', 'sdawchfo_default_layout', 'sdawchfo_thumbnail_quality', 'sdawchfo_labels', 'sdawchfo_styles' );
        foreach ( $cache_settings as $option ) {
            add_action( "update_option_{$option}", array( 'SDAWCHFO_Channel_Manager', 'clear_transients' ) );
        }

        // Reschedule cron when the cache interval changes.
        add_action( 'update_option_sdawchfo_cache_interval', array( 'SDAWCHFO_Cache', 'reschedule_cron' ) );

        // Reschedule live-check cron when boost settings change.
        add_action( 'update_option_sdawchfo_boost', array( 'SDAWCHFO_Cache', 'reschedule_live_cron' ) );
    }

    public static function sanitize_default_count( $input ) {
        $val = absint( $input );
        return in_array( $val, array( 6, 12, 24, 50, 100 ), true ) ? $val : 12;
    }

    public static function sanitize_default_layout( $input ) {
        $val = sanitize_text_field( $input );
        return in_array( $val, array( 'grid', 'tabs', 'slider' ), true ) ? $val : 'grid';
    }

    public static function sanitize_cache_interval( $input ) {
        $val = absint( $input );
        return in_array( $val, array( 1, 2, 4, 6, 12, 24 ), true ) ? $val : 6;
    }

    public static function sanitize_thumbnail_quality( $input ) {
        $val = sanitize_text_field( $input );
        return in_array( $val, array( 'medium', 'high', 'maxres' ), true ) ? $val : 'high';
    }

    /**
     * Sanitize the sdawchfo_labels option.
     *
     * @param mixed $input Raw input array.
     * @return array Sanitized labels (empty strings removed).
     */
    public static function sanitize_labels( $input ) {
        if ( ! is_array( $input ) ) {
            return array();
        }
        $clean = array();
        foreach ( $input as $key => $value ) {
            $key   = sanitize_key( $key );
            $value = sanitize_text_field( $value );
            if ( '' !== $value ) {
                $clean[ $key ] = $value;
            }
        }
        return $clean;
    }

    /**
     * Sanitize the sdawchfo_styles option.
     *
     * @param mixed $input Raw input array.
     * @return array Sanitized styles.
     */
    public static function sanitize_styles( $input ) {
        if ( ! is_array( $input ) ) {
            return array();
        }

        $clean = array();

        // Hex-only color keys.
        $color_keys = array(
            'load_more_color', 'load_more_hover', 'live_badge_color', 'upcoming_badge_color',
            'tab_active_color', 'scheduled_time_color', 'live_since_color', 'play_btn_hover',
        );
        foreach ( $color_keys as $key ) {
            if ( isset( $input[ $key ] ) ) {
                $color = sanitize_hex_color( $input[ $key ] );
                if ( $color ) {
                    $clean[ $key ] = $color;
                }
            }
        }

        // Color keys that support RGBA (alpha transparency).
        $rgba_keys = array( 'play_btn_color' );
        foreach ( $rgba_keys as $key ) {
            if ( isset( $input[ $key ] ) ) {
                $color = self::sanitize_color_with_alpha( $input[ $key ] );
                if ( $color ) {
                    $clean[ $key ] = $color;
                }
            }
        }

        // Play button visibility: flipped checkbox (checked = hidden).
        $clean['play_btn_visible'] = ! empty( $input['play_btn_hidden'] ) ? '0' : '1';

        $style_options = array(
            'load_more_style'      => array( 'outline', 'filled', 'rounded', 'minimal' ),
            'live_badge_style'     => array( 'pill', 'square', 'outline', 'dot-only' ),
            'upcoming_badge_style' => array( 'pill', 'square', 'outline', 'dot-only' ),
            'tab_style'            => array( 'subtle', 'pill', 'card' ),
            'desktop_nav'          => array( 'scroll', 'wrapping', 'avatars' ),
            'avatar_label_dir'     => array( 'start', 'end' ),
            'upcoming_icon'        => array( 'none', 'signal', 'clock', 'calendar', 'bell', 'play' ),
            'play_btn_size'        => array( 'small', 'medium', 'large' ),
            'play_btn_shape'       => array( 'rounded', 'circle' ),
        );
        foreach ( $style_options as $key => $allowed ) {
            if ( isset( $input[ $key ] ) && in_array( $input[ $key ], $allowed, true ) ) {
                $clean[ $key ] = $input[ $key ];
            }
        }

        return $clean;
    }

    /**
     * Sanitize a color value that may be hex or rgba.
     *
     * @param string $color The color value.
     * @return string Sanitized color or empty string if invalid.
     */
    private static function sanitize_color_with_alpha( $color ) {
        $color = trim( $color );

        // RGBA format: rgba(r, g, b, a)
        if ( strpos( $color, 'rgba(' ) === 0 ) {
            if ( preg_match( '/^rgba\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(0|1|0?\.\d+|1\.0*)\s*\)$/', $color, $m ) ) {
                $r = (int) $m[1];
                $g = (int) $m[2];
                $b = (int) $m[3];
                $a = (float) $m[4];
                if ( $r <= 255 && $g <= 255 && $b <= 255 && $a >= 0 && $a <= 1 ) {
                    return sprintf( 'rgba(%d, %d, %d, %s)', $r, $g, $b, rtrim( rtrim( number_format( $a, 2 ), '0' ), '.' ) );
                }
            }
            return '';
        }

        // Fall back to hex.
        return sanitize_hex_color( $color ) ?: '';
    }

    /**
     * Sanitize the sdawchfo_boost option.
     */
    public static function sanitize_boost( $input ) {
        if ( ! is_array( $input ) ) {
            return array();
        }

        $clean = array();
        $clean['enabled'] = ! empty( $input['enabled'] ) ? 1 : 0;

        if ( isset( $input['day'] ) ) {
            $day = (int) $input['day'];
            $clean['day'] = ( $day >= 0 && $day <= 6 ) ? $day : 6;
        }

        if ( isset( $input['start'] ) && preg_match( '/^\d{2}:\d{2}$/', $input['start'] ) ) {
            $clean['start'] = $input['start'];
        }

        if ( isset( $input['end'] ) && preg_match( '/^\d{2}:\d{2}$/', $input['end'] ) ) {
            $clean['end'] = $input['end'];
        }

        return $clean;
    }

    public static function enqueue_assets( $hook ) {
        // Only load on our admin pages.
        if ( strpos( $hook, 'sdawchfo-' ) === false ) {
            return;
        }

        $admin_css_deps = array();
        $admin_js_deps  = array( 'jquery', 'jquery-ui-sortable' );

        // Enqueue color picker on settings page.
        if ( strpos( $hook, 'sdawchfo-settings' ) !== false ) {
            wp_enqueue_style( 'wp-color-picker' );
            $admin_css_deps[] = 'wp-color-picker';
            $admin_js_deps[]  = 'wp-color-picker';

            // Alpha (transparency) support for color pickers.
            wp_enqueue_script(
                'wp-color-picker-alpha',
                SDAWCHFO_PLUGIN_URL . 'admin/js/wp-color-picker-alpha.min.js',
                array( 'wp-color-picker' ),
                '3.0.4',
                true
            );
            $admin_js_deps[] = 'wp-color-picker-alpha';
        }

        wp_enqueue_style(
            'sdawchfo-admin',
            SDAWCHFO_PLUGIN_URL . 'admin/css/admin.css',
            $admin_css_deps,
            SDAWCHFO_VERSION
        );

        wp_enqueue_script( 'jquery-ui-sortable' );

        wp_enqueue_script(
            'sdawchfo-admin',
            SDAWCHFO_PLUGIN_URL . 'admin/js/admin.js',
            $admin_js_deps,
            SDAWCHFO_VERSION,
            true
        );

        wp_localize_script( 'sdawchfo-admin', 'sdawchfoAdmin', array(
            'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
            'nonce'        => wp_create_nonce( 'sdawchfo_admin_nonce' ),
            'defaultCount' => (int) get_option( 'sdawchfo_default_count', 50 ),
            'i18n'    => array(
                'confirmDelete'  => __( 'Are you sure you want to delete this channel? All cached videos will be removed.', 'sdaweb-channels-for-youtube' ),
                'refreshing'     => __( 'Refreshing...', 'sdaweb-channels-for-youtube' ),
                'refreshed'      => __( 'Refreshed!', 'sdaweb-channels-for-youtube' ),
                'adding'         => __( 'Adding channel...', 'sdaweb-channels-for-youtube' ),
                'added'          => __( 'Channel added!', 'sdaweb-channels-for-youtube' ),
                'testing'        => __( 'Testing...', 'sdaweb-channels-for-youtube' ),
                'testSuccess'    => __( 'Connection successful!', 'sdaweb-channels-for-youtube' ),
                'testFail'       => __( 'Connection failed.', 'sdaweb-channels-for-youtube' ),
                'error'              => __( 'An error occurred.', 'sdaweb-channels-for-youtube' ),
                'refreshingProgress' => __( 'Refreshing channel {progress}...', 'sdaweb-channels-for-youtube' ),
                'refreshAllDone'     => __( 'All channels refreshed. {videos} videos fetched. {errors} errors.', 'sdaweb-channels-for-youtube' ),
                'importing'          => __( 'Importing...', 'sdaweb-channels-for-youtube' ),
                'importFailed'       => __( 'Import failed.', 'sdaweb-channels-for-youtube' ),
            ),
        ) );
    }

    public static function render_dashboard() {
        include SDAWCHFO_PLUGIN_DIR . 'admin/views/dashboard.php';
    }

    public static function render_channels() {
        // Handle add/edit sub-views.
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin page routing, no data modification.
        $action = isset( $_GET['action'] ) ? sanitize_text_field( wp_unslash( $_GET['action'] ) ) : 'list';

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin page routing, no data modification.
        if ( $action === 'edit' && ! empty( absint( $_GET['channel_id'] ?? 0 ) ) ) {
            include SDAWCHFO_PLUGIN_DIR . 'admin/views/channel-edit.php';
            return;
        }

        include SDAWCHFO_PLUGIN_DIR . 'admin/views/channel-list.php';
    }

    public static function render_settings() {
        include SDAWCHFO_PLUGIN_DIR . 'admin/views/settings-page.php';
    }

    // ---- AJAX Handlers ----

    public static function ajax_add_channel() {
        check_ajax_referer( 'sdawchfo_admin_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Permission denied.', 'sdaweb-channels-for-youtube' ) );
        }

        $input       = isset( $_POST['channel_input'] ) ? sanitize_text_field( wp_unslash( $_POST['channel_input'] ) ) : '';
        $custom_label = isset( $_POST['custom_label'] ) ? sanitize_text_field( wp_unslash( $_POST['custom_label'] ) ) : '';

        if ( empty( $input ) ) {
            wp_send_json_error( __( 'Please enter a channel URL, ID, or handle.', 'sdaweb-channels-for-youtube' ) );
        }

        $result = SDAWCHFO_Channel_Manager::add_channel( $input, $custom_label );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( $result->get_error_message() );
        }

        // Trigger initial video fetch.
        SDAWCHFO_Cache::force_refresh( $result );

        wp_send_json_success( array(
            'message'    => __( 'Channel added successfully!', 'sdaweb-channels-for-youtube' ),
            'channel_id' => $result,
        ) );
    }

    public static function ajax_refresh_channel() {
        check_ajax_referer( 'sdawchfo_admin_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Permission denied.', 'sdaweb-channels-for-youtube' ) );
        }

        $id = isset( $_POST['channel_id'] ) ? absint( $_POST['channel_id'] ) : 0;
        if ( ! $id ) {
            wp_send_json_error( __( 'Invalid channel ID.', 'sdaweb-channels-for-youtube' ) );
        }

        $result = SDAWCHFO_Cache::force_refresh( $id );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( $result->get_error_message() );
        }

        wp_send_json_success( array(
            /* translators: %d: number of videos fetched */
            'message'     => sprintf( __( 'Refreshed! %d videos fetched.', 'sdaweb-channels-for-youtube' ), $result ),
            'video_count' => $result,
        ) );
    }

    public static function ajax_refresh_all() {
        check_ajax_referer( 'sdawchfo_admin_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Permission denied.', 'sdaweb-channels-for-youtube' ) );
        }

        $results = SDAWCHFO_Cache::force_refresh_all();
        $total   = 0;
        $errors  = array();

        foreach ( $results as $ch_id => $result ) {
            if ( is_wp_error( $result ) ) {
                $errors[] = $ch_id . ': ' . $result->get_error_message();
            } else {
                $total += (int) $result;
            }
        }

        wp_send_json_success( array(
            /* translators: %d: total number of videos fetched */
            'message' => sprintf( __( 'All channels refreshed. %d total videos fetched.', 'sdaweb-channels-for-youtube' ), $total ),
            'errors'  => $errors,
        ) );
    }

    /**
     * Return list of channel DB IDs for batch refresh.
     */
    public static function ajax_get_channel_ids() {
        check_ajax_referer( 'sdawchfo_admin_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Permission denied.', 'sdaweb-channels-for-youtube' ) );
        }

        $channels = SDAWCHFO_Channel_Manager::get_channels();
        $ids      = array();
        foreach ( $channels as $ch ) {
            $ids[] = (int) $ch->id;
        }

        wp_send_json_success( array( 'ids' => $ids ) );
    }

    public static function ajax_delete_channel() {
        check_ajax_referer( 'sdawchfo_admin_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Permission denied.', 'sdaweb-channels-for-youtube' ) );
        }

        $id = isset( $_POST['channel_id'] ) ? absint( $_POST['channel_id'] ) : 0;
        if ( ! $id ) {
            wp_send_json_error( __( 'Invalid channel ID.', 'sdaweb-channels-for-youtube' ) );
        }

        $result = SDAWCHFO_Channel_Manager::remove_channel( $id );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( $result->get_error_message() );
        }

        wp_send_json_success( array( 'message' => __( 'Channel deleted.', 'sdaweb-channels-for-youtube' ) ) );
    }

    public static function ajax_reorder_channels() {
        check_ajax_referer( 'sdawchfo_admin_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Permission denied.', 'sdaweb-channels-for-youtube' ) );
        }

        $order = isset( $_POST['order'] ) ? array_map( 'absint', wp_unslash( $_POST['order'] ) ) : array();
        if ( empty( $order ) ) {
            wp_send_json_error( __( 'No order data.', 'sdaweb-channels-for-youtube' ) );
        }

        SDAWCHFO_Channel_Manager::reorder_channels( $order );
        wp_send_json_success();
    }

    public static function ajax_test_api_key() {
        check_ajax_referer( 'sdawchfo_admin_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Permission denied.', 'sdaweb-channels-for-youtube' ) );
        }

        // Test the key from the form field (not the saved one).
        $api_key = isset( $_POST['api_key'] ) ? sanitize_text_field( wp_unslash( $_POST['api_key'] ) ) : '';
        if ( empty( $api_key ) ) {
            wp_send_json_error( __( 'Please enter an API key.', 'sdaweb-channels-for-youtube' ) );
        }

        $result = SDAWCHFO_API::test_connection( $api_key );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( $result->get_error_message() );
        }

        wp_send_json_success( array( 'message' => __( 'API key is valid!', 'sdaweb-channels-for-youtube' ) ) );
    }

    /**
     * Handle export — outputs a JSON file download.
     */
    public static function handle_export() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'Permission denied.', 'sdaweb-channels-for-youtube' ) );
        }

        check_admin_referer( 'sdawchfo_export' );

        $channels = SDAWCHFO_Channel_Manager::get_channels();
        $export_channels = array();

        foreach ( $channels as $ch ) {
            $export_channels[] = array(
                'channel_id'          => $ch->channel_id,
                'handle'              => $ch->handle,
                'title'               => $ch->title,
                'custom_label'        => $ch->custom_label,
                'description'         => $ch->description,
                'avatar_url'          => $ch->avatar_url,
                'banner_url'          => $ch->banner_url,
                'subscriber_count'    => (int) $ch->subscriber_count,
                'video_count'         => (int) $ch->video_count,
                'uploads_playlist_id' => $ch->uploads_playlist_id,
                'sort_order'          => (int) $ch->sort_order,
            );
        }

        $export = array(
            'plugin'      => 'sdaweb-channels-for-youtube',
            'version'     => SDAWCHFO_VERSION,
            'exported_at' => gmdate( 'c' ),
            'channels'    => $export_channels,
            'settings'    => array(
                'default_count'     => (int) get_option( 'sdawchfo_default_count', 50 ),
                'default_layout'    => get_option( 'sdawchfo_default_layout', 'grid' ),
                'cache_interval'    => (int) get_option( 'sdawchfo_cache_interval', 6 ),
                'thumbnail_quality' => get_option( 'sdawchfo_thumbnail_quality', 'high' ),
                'labels'            => get_option( 'sdawchfo_labels', array() ),
                'styles'            => get_option( 'sdawchfo_styles', array() ),
            ),
        );

        $filename = 'sdawchfo-export-' . gmdate( 'Y-m-d' ) . '.json';

        header( 'Content-Type: application/json; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
        header( 'Cache-Control: no-cache, no-store, must-revalidate' );

        echo wp_json_encode( $export, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
        exit;
    }

    /**
     * Handle import — reads an uploaded JSON file and restores data.
     */
    public static function ajax_import() {
        check_ajax_referer( 'sdawchfo_admin_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Permission denied.', 'sdaweb-channels-for-youtube' ) );
        }

        if ( empty( $_FILES['sdawchfo_import_file'] ) ) {
            wp_send_json_error( __( 'No file uploaded.', 'sdaweb-channels-for-youtube' ) );
        }

        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- File array is validated below; tmp_name is read via WP_Filesystem, not output.
        $file = $_FILES['sdawchfo_import_file'];

        if ( $file['error'] !== UPLOAD_ERR_OK ) {
            wp_send_json_error( __( 'File upload error.', 'sdaweb-channels-for-youtube' ) );
        }

        if ( $file['size'] > 1048576 ) {
            wp_send_json_error( __( 'File too large. Maximum 1 MB.', 'sdaweb-channels-for-youtube' ) );
        }

        global $wp_filesystem;
        if ( ! function_exists( 'WP_Filesystem' ) ) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
        }
        WP_Filesystem();
        $json = $wp_filesystem->get_contents( $file['tmp_name'] );
        $data = json_decode( $json, true );

        if ( ! $data || ! isset( $data['plugin'] ) || $data['plugin'] !== 'sdaweb-channels-for-youtube' ) {
            wp_send_json_error( __( 'Invalid export file. Please upload a file exported from this plugin.', 'sdaweb-channels-for-youtube' ) );
        }

        global $wpdb;
        $channels_table = esc_sql( SDAWCHFO_DB::channels_table() );
        $cache_table    = esc_sql( SDAWCHFO_DB::cache_meta_table() );
        $imported       = 0;
        $skipped        = 0;

        // Import channels.
        if ( ! empty( $data['channels'] ) && is_array( $data['channels'] ) ) {
            foreach ( $data['channels'] as $ch ) {
                if ( empty( $ch['channel_id'] ) ) {
                    continue;
                }

                // Skip duplicates.
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
                $exists = $wpdb->get_var( $wpdb->prepare(
                    // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- table name from $wpdb->prefix, escaped.
                    "SELECT id FROM {$channels_table} WHERE channel_id = %s",
                    $ch['channel_id']
                ) );

                if ( $exists ) {
                    $skipped++;
                    continue;
                }

                $now = current_time( 'mysql', true );

                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
                $wpdb->insert( $channels_table, array(
                    'channel_id'          => sanitize_text_field( $ch['channel_id'] ),
                    'handle'              => sanitize_text_field( $ch['handle'] ?? '' ),
                    'title'               => sanitize_text_field( $ch['title'] ?? '' ),
                    'custom_label'        => sanitize_text_field( $ch['custom_label'] ?? '' ),
                    'description'         => sanitize_textarea_field( $ch['description'] ?? '' ),
                    'avatar_url'          => esc_url_raw( $ch['avatar_url'] ?? '' ),
                    'banner_url'          => esc_url_raw( $ch['banner_url'] ?? '' ),
                    'subscriber_count'    => absint( $ch['subscriber_count'] ?? 0 ),
                    'video_count'         => absint( $ch['video_count'] ?? 0 ),
                    'uploads_playlist_id' => sanitize_text_field( $ch['uploads_playlist_id'] ?? '' ),
                    'sort_order'          => absint( $ch['sort_order'] ?? 0 ),
                    'created_at'          => $now,
                    'updated_at'          => $now,
                ) );

                if ( $wpdb->insert_id ) {
                    // Create cache_meta entry.
                    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
                    $wpdb->insert( $cache_table, array(
                        'channel_id' => sanitize_text_field( $ch['channel_id'] ),
                        'status'     => 'pending',
                    ) );
                    $imported++;
                }
            }
        }

        // Import settings.
        if ( ! empty( $data['settings'] ) && is_array( $data['settings'] ) ) {
            $s = $data['settings'];
            if ( isset( $s['default_count'] ) ) {
                update_option( 'sdawchfo_default_count', self::sanitize_default_count( $s['default_count'] ) );
            }
            if ( isset( $s['default_layout'] ) ) {
                update_option( 'sdawchfo_default_layout', self::sanitize_default_layout( $s['default_layout'] ) );
            }
            if ( isset( $s['cache_interval'] ) ) {
                update_option( 'sdawchfo_cache_interval', self::sanitize_cache_interval( $s['cache_interval'] ) );
            }
            if ( isset( $s['thumbnail_quality'] ) ) {
                update_option( 'sdawchfo_thumbnail_quality', self::sanitize_thumbnail_quality( $s['thumbnail_quality'] ) );
            }
            if ( isset( $s['labels'] ) && is_array( $s['labels'] ) ) {
                update_option( 'sdawchfo_labels', self::sanitize_labels( $s['labels'] ) );
            }
            if ( isset( $s['styles'] ) && is_array( $s['styles'] ) ) {
                update_option( 'sdawchfo_styles', self::sanitize_styles( $s['styles'] ) );
            }
        }

        SDAWCHFO_Channel_Manager::clear_transients();

        wp_send_json_success( array(
            'message' => sprintf(
                /* translators: 1: number of channels imported, 2: number of channels skipped as duplicates */
                __( 'Import complete. %1$d channels imported, %2$d skipped (already exist). Settings restored. Refresh channels to fetch videos.', 'sdaweb-channels-for-youtube' ),
                $imported,
                $skipped
            ),
        ) );
    }
}

// Initialize admin.
if ( is_admin() ) {
    SDAWCHFO_Admin::init();
}
