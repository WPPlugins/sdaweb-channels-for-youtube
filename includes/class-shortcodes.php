<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SDAWCHFO_Shortcodes {

    private static $has_shortcode = false;
    private static $needs_lightbox = false;
    private static $enqueued = false;

    public static function register() {
        // The stylesheet handle is registered at init so the block can declare it
        // in block.json and the editor preview gets styled too (1.6.0).
        self::register_style();

        add_shortcode( 'sdawchfo_channel', array( __CLASS__, 'render_channel' ) );
        add_shortcode( 'sdawchfo_channels', array( __CLASS__, 'render_channels' ) );
        add_shortcode( 'sdawchfo_feed', array( __CLASS__, 'render_feed' ) );
        add_shortcode( 'sdawchfo_live', array( __CLASS__, 'render_live' ) );

        // Enqueue assets early; shortcodes set the flag during do_shortcode which runs in the_content.
        // We use wp_enqueue_scripts to register, and wp_footer as a late-enqueue fallback.
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
        add_action( 'wp_footer', array( __CLASS__, 'maybe_enqueue_assets' ), 1 );
        add_action( 'wp_footer', array( __CLASS__, 'maybe_render_lightbox' ), 20 );

        // DNS-prefetch for YouTube hosts on pages that actually use the plugin (1.4.38).
        add_filter( 'wp_resource_hints', array( __CLASS__, 'add_resource_hints' ), 10, 2 );
    }

    /**
     * Add preconnect hints for YouTube hosts when the current singular post
     * contains one of our shortcodes or our block. Purely additive — only
     * adds entries to the preconnect list, never modifies existing ones.
     *
     * Upgraded from dns-prefetch to preconnect in 1.5.1 — preconnect performs
     * the full TCP + TLS handshake ahead of time (not just the DNS lookup),
     * which saves ~50-150ms on first interaction with the third-party host.
     * Browser support is universal since 2018 (Chrome 50+, Firefox 39+,
     * Safari 11.1+, Edge 17+).
     *
     * No `crossorigin` attribute is set: i.ytimg.com images are loaded via
     * normal <img> without CORS, and the youtube-nocookie iframe creates its
     * own loading context. Adding `crossorigin` would open a second, unused
     * connection.
     *
     * @since 1.4.38
     * @param array  $hints         Existing hints for this relation type.
     * @param string $relation_type Relation type (preconnect, dns-prefetch, etc.).
     * @return array
     */
    public static function add_resource_hints( $hints, $relation_type ) {
        if ( 'preconnect' !== $relation_type ) {
            return $hints;
        }
        if ( self::current_request_uses_plugin() ) {
            $hints[] = 'https://www.youtube-nocookie.com';
            $hints[] = 'https://i.ytimg.com';
        }
        return $hints;
    }

    /**
     * Whether the current singular request contains one of our shortcodes or
     * our block. Used both for preconnect hints and for the early (head)
     * stylesheet enqueue. Detection is limited to the main post content — the
     * wp_footer fallback still covers shortcodes rendered from widgets,
     * templates, or manual do_shortcode() calls.
     *
     * @return bool
     */
    private static function current_request_uses_plugin() {
        if ( ! is_singular() ) {
            return false;
        }
        $post = get_post();
        if ( ! $post ) {
            return false;
        }
        foreach ( array( 'sdawchfo_channel', 'sdawchfo_channels', 'sdawchfo_feed', 'sdawchfo_live' ) as $tag ) {
            if ( has_shortcode( $post->post_content, $tag ) ) {
                return true;
            }
        }
        if ( function_exists( 'has_block' ) && has_block( 'sdawchfo/youtube-channel', $post ) ) {
            return true;
        }
        return false;
    }

    /**
     * Enqueue the frontend stylesheet + script and attach the customization
     * inline CSS. Idempotent — safe to call from both the early (head) path
     * and the wp_footer fallback; the static guard prevents double output.
     * The script is registered in_footer, so only the CSS moves to <head>.
     */
    public static function enqueue_frontend() {
        if ( self::$enqueued ) {
            return;
        }
        self::$enqueued = true;

        wp_enqueue_style( 'sdawchfo-frontend' );
        wp_enqueue_script( 'sdawchfo-frontend' );

        $inline_css = get_transient( 'sdawchfo_inline_css' );
        if ( false === $inline_css ) {
            $inline_css = self::generate_inline_styles();
            set_transient( 'sdawchfo_inline_css', $inline_css, DAY_IN_SECONDS );
        }
        if ( $inline_css ) {
            wp_add_inline_style( 'sdawchfo-frontend', $inline_css );
        }
    }

    /**
     * Register (but don't enqueue) frontend assets early so they can be enqueued later.
     */
    public static function register_style() {
        if ( ! wp_style_is( 'sdawchfo-frontend', 'registered' ) ) {
            wp_register_style( 'sdawchfo-frontend', SDAWCHFO_PLUGIN_URL . 'public/css/frontend.css', array(), SDAWCHFO_VERSION );
        }
    }

    public static function register_assets() {
        self::register_style();
        // Footer + defer (the array form is understood from WordPress 6.3; 6.2 reads it as "in footer").
        wp_register_script( 'sdawchfo-frontend', SDAWCHFO_PLUGIN_URL . 'public/js/frontend.js', array(), SDAWCHFO_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
        wp_localize_script( 'sdawchfo-frontend', 'sdawchfoFront', array(
            'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
            'restUrl'   => rest_url( 'sdawchfo/v1/' ),
            'restNonce' => wp_create_nonce( 'wp_rest' ),
            /**
             * Filter how often (in seconds) a page with live streams asks this site for
             * changes: normally, and around the start time of an upcoming stream. Minimum 15.
             *
             * @since 1.6.2
             * @param array $seconds array( 'interval' => 60, 'fast' => 30 ).
             */
            'liveRefresh' => array_map( 'absint', (array) apply_filters( 'sdawchfo_live_refresh_seconds', array( 'interval' => 60, 'fast' => 30 ) ) ),
            'timeUnits' => sdawchfo_time_unit_tables(),
            'labels'    => array(
                'loadMore'     => sdawchfo_label( 'load_more' ),
                'loading'      => sdawchfo_label( 'loading' ),
                'stopVideo'    => sdawchfo_label( 'stop_video' ),
                'videosLoaded' => sdawchfo_label( 'videos_loaded' ),
            ),
        ) );

        // When the current post is known to use the plugin, enqueue now so the
        // stylesheet prints in <head> before first paint (no flash of unstyled
        // cards). Anything the head detection misses is still caught by the
        // wp_footer fallback below.
        if ( self::current_request_uses_plugin() ) {
            self::enqueue_frontend();
        }
    }

    /**
     * Flag that the lightbox markup is needed on this page.
     */
    public static function flag_lightbox() {
        self::$needs_lightbox = true;
    }

    /**
     * Render the lightbox markup in wp_footer, outside all theme containers.
     */
    public static function maybe_render_lightbox() {
        if ( self::$needs_lightbox ) {
            self::render_template( 'lightbox' );
        }
    }

    /**
     * Enqueue frontend assets if any of our shortcodes were used on this page.
     */
    public static function maybe_enqueue_assets() {
        if ( self::$has_shortcode ) {
            self::enqueue_frontend();
        }
    }

    /**
     * Sanitize a hex or rgba color at output time (defense-in-depth).
     *
     * @param string $color Color value (hex or rgba).
     * @return string Sanitized color, or empty string if invalid.
     */
    private static function safe_color( $color ) {
        // Allow rgba() values through.
        if ( strpos( $color, 'rgba(' ) === 0 ) {
            if ( preg_match( '/^rgba\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*[0-1](?:\.\d+)?\s*\)$/', $color ) ) {
                return $color;
            }
            return '';
        }
        $sanitized = sanitize_hex_color( $color );
        return $sanitized ? $sanitized : '';
    }

    /**
     * Convert hex color to rgba string.
     *
     * @param string $hex   Hex color (e.g. #e53e3e).
     * @param float  $alpha Opacity (0–1).
     * @return string rgba() value.
     */
    private static function hex_to_rgba( $hex, $alpha = 1.0 ) {
        $hex = ltrim( $hex, '#' );
        if ( strlen( $hex ) === 3 ) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        $r = hexdec( substr( $hex, 0, 2 ) );
        $g = hexdec( substr( $hex, 2, 2 ) );
        $b = hexdec( substr( $hex, 4, 2 ) );
        return "rgba({$r},{$g},{$b},{$alpha})";
    }

    /**
     * Generate inline CSS for appearance customizations.
     *
     * Only outputs rules that differ from the defaults in frontend.css.
     *
     * @return string CSS rules or empty string.
     */
    private static function generate_inline_styles() {
        $css = '';

        // --- Play button ---
        $play_visible = sdawchfo_style( 'play_btn_visible' );
        if ( '0' === $play_visible ) {
            $css .= '.sdawchfo-play-btn{display:none!important;}';
        } else {
            $play_color = self::safe_color( sdawchfo_style( 'play_btn_color' ) );
            if ( $play_color && 'rgba(0, 0, 0, 0.65)' !== $play_color ) {
                $css .= ".sdawchfo-play-btn{background:{$play_color};}";
            }

            $play_hover = self::safe_color( sdawchfo_style( 'play_btn_hover' ) );
            if ( $play_hover && '#ff0000' !== strtolower( $play_hover ) ) {
                $css .= ".sdawchfo-thumbnail-wrap:hover .sdawchfo-play-btn{background:{$play_hover};}";
            }

            $play_shape = sdawchfo_style( 'play_btn_shape' );
            if ( 'circle' === $play_shape ) {
                $css .= '.sdawchfo-play-btn{width:56px;height:56px;border-radius:50%;}';
            }

            $play_size = sdawchfo_style( 'play_btn_size' );
            switch ( $play_size ) {
                case 'small':
                    if ( 'circle' === $play_shape ) {
                        $css .= '.sdawchfo-play-btn{width:40px;height:40px;}';
                        $css .= '.sdawchfo-play-btn svg{width:16px;height:16px;}';
                    } else {
                        $css .= '.sdawchfo-play-btn{width:52px;height:36px;}';
                        $css .= '.sdawchfo-play-btn svg{width:17px;height:17px;}';
                    }
                    break;
                case 'large':
                    if ( 'circle' === $play_shape ) {
                        $css .= '.sdawchfo-play-btn{width:72px;height:72px;}';
                        $css .= '.sdawchfo-play-btn svg{width:28px;height:28px;}';
                    } else {
                        $css .= '.sdawchfo-play-btn{width:84px;height:60px;}';
                        $css .= '.sdawchfo-play-btn svg{width:28px;height:28px;}';
                    }
                    break;
            }
        }

        // --- Load More button ---
        $lm_color       = self::safe_color( sdawchfo_style( 'load_more_color' ) );
        $lm_hover_color = self::safe_color( sdawchfo_style( 'load_more_hover' ) );
        $lm_style       = sdawchfo_style( 'load_more_style' );
        $lm_color_changed = ( '#6366f1' !== $lm_color );

        if ( ! $lm_color || ! $lm_hover_color ) {
            $lm_color       = $lm_color ? $lm_color : '#6366f1';
            $lm_hover_color = $lm_hover_color ? $lm_hover_color : '#4f46e5';
        }

        $lm_rules = '';
        $lm_hover = '';

        // Each style variant fully defines both normal and hover states.
        switch ( $lm_style ) {
            case 'filled':
                $lm_rules = "background:{$lm_color};color:#fff;border-color:{$lm_color};border-radius:6px;";
                $lm_hover = "background:{$lm_hover_color};border-color:{$lm_hover_color};color:#fff;";
                break;
            case 'rounded':
                $lm_rules = "background:{$lm_color};color:#fff;border-color:{$lm_color};border-radius:50px;";
                $lm_hover = "background:{$lm_hover_color};border-color:{$lm_hover_color};color:#fff;";
                break;
            case 'minimal':
                $lm_rules = "border:none;background:transparent;color:{$lm_color};";
                $lm_hover = "text-decoration:underline;background:transparent;color:{$lm_hover_color};";
                break;
            default: // 'outline'
                if ( $lm_color_changed ) {
                    $lm_rules = "color:{$lm_color};border-color:{$lm_color};";
                }
                $lm_hover = "background:{$lm_hover_color};color:#fff;";
                break;
        }

        if ( $lm_rules ) {
            $css .= ".sdawchfo-load-more-btn{{$lm_rules}}";
        }
        if ( $lm_hover ) {
            $css .= ".sdawchfo-load-more-btn:hover{{$lm_hover}}";
        }

        // --- Live badge ---
        $live_color = self::safe_color( sdawchfo_style( 'live_badge_color' ) );
        $live_style = sdawchfo_style( 'live_badge_style' );

        $css .= self::generate_badge_css(
            '.sdawchfo-live-badge',
            $live_color ? $live_color : '#e53e3e',
            '#e53e3e',
            $live_style
        );

        // --- Upcoming badge ---
        $up_color = self::safe_color( sdawchfo_style( 'upcoming_badge_color' ) );
        $up_style = sdawchfo_style( 'upcoming_badge_style' );

        $css .= self::generate_badge_css(
            '.sdawchfo-upcoming-badge',
            $up_color ? $up_color : '#3182ce',
            '#3182ce',
            $up_style
        );

        // --- Active tab ---
        $tab_color = self::safe_color( sdawchfo_style( 'tab_active_color' ) );
        $tab_color = $tab_color ? $tab_color : '#6366f1';
        $tab_style = sdawchfo_style( 'tab_style' );

        switch ( $tab_style ) {
            case 'pill':
                $css .= ".sdawchfo-tab-btn.sdawchfo-tab-active{background:{$tab_color};color:#fff;border-bottom-color:transparent;border-radius:20px;}";
                $css .= ".sdawchfo-tab-btn.sdawchfo-tab-active:hover{background:{$tab_color};color:#fff;}";
                break;
            case 'card':
                $css .= ".sdawchfo-tab-btn.sdawchfo-tab-active{background:#fff;color:#1d2327;border-bottom-color:transparent;border-top:3px solid {$tab_color};border-radius:6px 6px 0 0;box-shadow:0 1px 4px rgba(0,0,0,0.1);}";
                break;
            default: // 'subtle'
                if ( '#6366f1' !== $tab_color ) {
                    $css .= ".sdawchfo-tab-btn.sdawchfo-tab-active{border-bottom-color:{$tab_color};}";
                }
                break;
        }

        // --- Nav mode: avatar ring and wrapping pill active color ---
        $desktop_nav = sdawchfo_style( 'desktop_nav' );
        if ( 'avatars' === $desktop_nav ) {
            $rgba_ring = self::hex_to_rgba( $tab_color, 0.3 );
            $css .= ".sdawchfo-tabs[data-desktop-nav=\"avatars\"] .sdawchfo-tab-btn.sdawchfo-tab-active .sdawchfo-tab-avatar{box-shadow:0 0 0 2px #fff,0 0 0 4px {$tab_color};transform:scale(1.05);}";
            $css .= ".sdawchfo-tabs[data-desktop-nav=\"avatars\"] .sdawchfo-tab-btn:not(.sdawchfo-tab-active):hover .sdawchfo-tab-avatar{box-shadow:0 0 0 2px #fff,0 0 0 3px {$rgba_ring};}";
            $css .= ".sdawchfo-tabs[data-desktop-nav=\"avatars\"] .sdawchfo-tab-btn.sdawchfo-tab-active .sdawchfo-tab-label{color:{$tab_color};}";
            $css .= ".sdawchfo-avatar-active-name-inner .sdawchfo-active-name-dot{background:{$tab_color};}";
        }
        if ( 'wrapping' === $desktop_nav ) {
            $css .= ".sdawchfo-tabs[data-desktop-nav=\"wrapping\"] .sdawchfo-tab-btn.sdawchfo-tab-active{border-color:{$tab_color};}";
        }

        // --- Scheduled time text ---
        $sched_color = self::safe_color( sdawchfo_style( 'scheduled_time_color' ) );
        $sched_color = $sched_color ? $sched_color : '#3182ce';
        if ( '#3182ce' !== $sched_color ) {
            $css .= ".sdawchfo-scheduled-time{color:{$sched_color};}";
        }

        // --- Live since text ---
        $live_since_color = self::safe_color( sdawchfo_style( 'live_since_color' ) );
        $live_since_color = $live_since_color ? $live_since_color : '#e53e3e';
        if ( '#e53e3e' !== $live_since_color ) {
            $css .= ".sdawchfo-live-since{color:{$live_since_color};}";
        }

        /**
         * Filter the generated inline CSS before it is cached and emitted.
         *
         * The filtered value is what gets stored in the sdawchfo_inline_css
         * transient and inlined via wp_add_inline_style(). Use this to append
         * theme overrides or strip rules you do not want.
         *
         * @since 1.5.0
         * @param string $css The generated CSS string.
         */
        $css = apply_filters( 'sdawchfo_inline_css', $css );

        return $css;
    }

    /**
     * Generate CSS for a badge element based on color and style.
     *
     * @param string $selector     CSS selector.
     * @param string $color        Chosen color.
     * @param string $default      Default color from frontend.css.
     * @param string $style        Style variant: pill, square, outline, dot-only.
     * @return string CSS rules.
     */
    private static function generate_badge_css( $selector, $color, $default, $style ) {
        $css = '';
        $rules = '';

        switch ( $style ) {
            case 'square':
                if ( $default !== $color ) {
                    $rules .= "background:{$color};";
                }
                $rules .= 'border-radius:4px;';
                break;

            case 'outline':
                $rules .= "background:transparent;color:{$color};border:2px solid {$color};";
                break;

            case 'dot-only':
                $rules .= "background:transparent;color:{$color};padding:2px 0;";
                // Hide the default ::before pulse dot — we'll style it differently.
                $css .= "{$selector}::before{background:{$color};}";
                break;

            default: // 'pill'
                if ( $default !== $color ) {
                    $rules .= "background:{$color};";
                }
                $rules .= 'border-radius:10px;';
                break;
        }

        if ( $rules ) {
            $css = "{$selector}{{$rules}}" . $css;
        }

        return $css;
    }

    /**
     * Get default shortcode attributes.
     */
    private static function get_defaults() {
        return array(
            'id'               => '',
            'ids'              => '',
            'handle'           => '',
            'label'            => '',
            'count'            => (int) get_option( 'sdawchfo_default_count', 50 ),
            'layout'           => get_option( 'sdawchfo_default_layout', 'grid' ),
            'columns'          => 3,
            'sort'             => 'recent',
            'show_channel'     => 'false',
            'show_description' => 'false',
            'show_stats'       => 'true',
            'show_duration'    => 'true',
            'player'           => 'auto',
            'pagination'       => 'none',
            'per_page'         => 12,
            'live_only'        => 'false',
            'exclude_shorts'   => 'false',
        );
    }

    /**
     * Parse boolean attribute.
     */
    private static function is_true( $val ) {
        return in_array( strtolower( $val ), array( 'true', '1', 'yes' ), true );
    }

    /**
     * Resolve a channel from shortcode attributes.
     */
    private static function resolve_channel_from_atts( $atts ) {
        if ( ! empty( $atts['id'] ) ) {
            return SDAWCHFO_Channel_Manager::get_channel_by_yt_id( $atts['id'] );
        }
        if ( ! empty( $atts['handle'] ) ) {
            return SDAWCHFO_Channel_Manager::get_channel_by_handle( $atts['handle'] );
        }
        if ( ! empty( $atts['label'] ) ) {
            global $wpdb;
            $table = esc_sql( SDAWCHFO_DB::channels_table() );
            // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            return $wpdb->get_row( $wpdb->prepare(
                "SELECT * FROM {$table} WHERE custom_label = %s",
                $atts['label']
            ) );
            // phpcs:enable
        }
        return null;
    }

    /**
     * [sdawchfo_channel] — Single channel display.
     */
    public static function render_channel( $atts ) {
        self::$has_shortcode = true;

        $atts = shortcode_atts( self::get_defaults(), $atts, 'sdawchfo_channel' );

        // Load More cannot render inside a slider (no button is emitted), and the
        // initial slice would silently truncate the track to per_page. Disable it.
        if ( 'slider' === $atts['layout'] ) {
            $atts['pagination'] = 'none';
        }

        $channel = self::resolve_channel_from_atts( $atts );

        if ( ! $channel ) {
            return self::editor_notice( __( 'SDAweb Channels for YouTube: no channel matches this shortcode. Check the id, handle or label on the Channels page.', 'sdaweb-channels-for-youtube' ), 'Channel not found' );
        }

        // Flag the lightbox BEFORE the cache check. The lightbox markup is
        // emitted on wp_footer:20 (outside the cached shortcode output) and
        // depends on $needs_lightbox being true at that hook. Templates that
        // run on a fresh render also set this flag, but cache-hit requests
        // skip the templates entirely — without this early flag the lightbox
        // would be missing from the second-through-300th-second pageload. (1.5.8)
        if ( in_array( $atts['player'], array( 'auto', 'lightbox', 'inline' ), true ) ) {
            self::flag_lightbox();
        }

        // Check transient cache.
        $cache_key = 'sdawchfo_sc_' . md5( SDAWCHFO_Cache::cache_version() . wp_json_encode( $atts ) . $channel->channel_id );
        $cached    = get_transient( $cache_key );
        if ( false !== $cached ) {
            return $cached;
        }

        // Clamp to 1–100: count="0" gave LIMIT 0 and count="-1" an SQL error;
        // per_page="0" sent count=0 to the REST route, which rejected it (1.6.0).
        $count    = max( 1, min( (int) $atts['count'], 100 ) );
        $per_page = max( 1, min( (int) $atts['per_page'], $count ) );

        $is_live_only   = self::is_true( $atts['live_only'] );
        $exclude_shorts = self::is_true( $atts['exclude_shorts'] );
        $videos = SDAWCHFO_Video_Manager::get_videos( array(
            'channel_id'     => $channel->channel_id,
            'sort'           => $atts['sort'],
            'count'          => $count,
            'live_only'      => $is_live_only,
            'exclude_live'   => ! $is_live_only,
            'exclude_shorts' => $exclude_shorts,
        ) );

        // When using Load More, only show the first batch initially.
        $initial_videos = ( $atts['pagination'] === 'loadmore' )
            ? array_slice( $videos, 0, $per_page )
            : $videos;

        $display_atts = array(
            'columns'          => (int) $atts['columns'],
            'show_channel'     => self::is_true( $atts['show_channel'] ),
            'show_description' => self::is_true( $atts['show_description'] ),
            'show_stats'       => self::is_true( $atts['show_stats'] ),
            'show_duration'    => self::is_true( $atts['show_duration'] ),
            'player'           => $atts['player'],
            'pagination'       => $atts['pagination'],
            'per_page'         => $per_page,
            'count'            => $count,
            'sort'             => $atts['sort'],
            'channel'          => $channel,
            'live_only'        => $is_live_only,
            'exclude_live'     => ! $is_live_only,
            'exclude_shorts'   => $exclude_shorts,
        );

        ob_start();

        if ( $atts['layout'] === 'tabs' ) {
            self::render_template( 'tabs', array(
                'channels'    => array( $channel ),
                'videos_map'  => array( $channel->channel_id => $initial_videos ),
                'atts'        => $display_atts,
                'instance'    => substr( md5( $cache_key ), 0, 8 ),
            ) );
        } elseif ( $atts['layout'] === 'slider' ) {
            self::render_template( 'slider', array(
                'videos' => $initial_videos,
                'atts'   => $display_atts,
            ) );
        } else {
            self::render_template( 'grid', array(
                'videos' => $initial_videos,
                'atts'   => $display_atts,
            ) );
        }

        $output = ob_get_clean();

        // Cache for 5 minutes.
        set_transient( $cache_key, $output, 300 );

        return $output;
    }

    /**
     * [sdawchfo_channels] — Multiple channels display.
     */
    public static function render_channels( $atts ) {
        self::$has_shortcode = true;

        $atts = shortcode_atts( self::get_defaults(), $atts, 'sdawchfo_channels' );

        // Load More cannot render inside a slider — disable it (see render_channel).
        if ( 'slider' === $atts['layout'] ) {
            $atts['pagination'] = 'none';
        }

        // Get channels.
        $args = array();
        if ( ! empty( $atts['ids'] ) ) {
            $args['ids'] = array_map( 'trim', explode( ',', $atts['ids'] ) );
        }
        $channels = SDAWCHFO_Channel_Manager::get_channels( $args );

        if ( empty( $channels ) ) {
            return self::editor_notice( __( 'SDAweb Channels for YouTube: no channels found for this shortcode. Add channels on the Channels page or check the ids attribute.', 'sdaweb-channels-for-youtube' ), 'No channels found' );
        }

        // Flag the lightbox BEFORE the cache check — see render_channel for rationale. (1.5.8)
        if ( in_array( $atts['player'], array( 'auto', 'lightbox', 'inline' ), true ) ) {
            self::flag_lightbox();
        }

        // Check transient cache.
        $cache_key = 'sdawchfo_sc_' . md5( SDAWCHFO_Cache::cache_version() . 'sdawchfo_channels' . wp_json_encode( $atts ) );
        $cached    = get_transient( $cache_key );
        if ( false !== $cached ) {
            return $cached;
        }

        // Clamp to 1–100: count="0" gave LIMIT 0 and count="-1" an SQL error;
        // per_page="0" sent count=0 to the REST route, which rejected it (1.6.0).
        $count    = max( 1, min( (int) $atts['count'], 100 ) );
        $per_page = max( 1, min( (int) $atts['per_page'], $count ) );

        $is_live_only   = self::is_true( $atts['live_only'] );
        $exclude_shorts = self::is_true( $atts['exclude_shorts'] );

        $display_atts = array(
            'columns'          => (int) $atts['columns'],
            'show_channel'     => self::is_true( $atts['show_channel'] ),
            'show_description' => self::is_true( $atts['show_description'] ),
            'show_stats'       => self::is_true( $atts['show_stats'] ),
            'show_duration'    => self::is_true( $atts['show_duration'] ),
            'player'           => $atts['player'],
            'pagination'       => $atts['pagination'],
            'per_page'         => $per_page,
            'count'            => $count,
            'sort'             => $atts['sort'],
            'live_only'        => $is_live_only,
            'exclude_live'     => ! $is_live_only,
            'exclude_shorts'   => $exclude_shorts,
        );

        // Build videos map per channel.
        $videos_map = array();
        foreach ( $channels as $ch ) {
            $all_videos = SDAWCHFO_Video_Manager::get_videos( array(
                'channel_id'     => $ch->channel_id,
                'sort'           => $atts['sort'],
                'count'          => $count,
                'live_only'      => $is_live_only,
                'exclude_live'   => ! $is_live_only,
                'exclude_shorts' => $exclude_shorts,
            ) );
            $videos_map[ $ch->channel_id ] = ( $atts['pagination'] === 'loadmore' )
                ? array_slice( $all_videos, 0, $per_page )
                : $all_videos;
        }

        ob_start();

        if ( $atts['layout'] === 'tabs' ) {
            self::render_template( 'tabs', array(
                'channels'   => $channels,
                'videos_map' => $videos_map,
                'atts'       => $display_atts,
                'instance'   => substr( md5( $cache_key ), 0, 8 ),
            ) );
        } elseif ( $atts['layout'] === 'slider' ) {
            // Slider: show all channels sequentially with slider layout.
            foreach ( $channels as $ch ) {
                echo '<div class="sdawchfo-channel-section">';
                self::render_template( 'channel-header', array( 'channel' => $ch, 'atts' => $display_atts ) );
                self::render_template( 'slider', array(
                    'videos' => $videos_map[ $ch->channel_id ],
                    'atts'   => array_merge( $display_atts, array( 'channel' => $ch ) ),
                ) );
                echo '</div>';
            }
        } else {
            // Grid: show all channels sequentially.
            foreach ( $channels as $ch ) {
                echo '<div class="sdawchfo-channel-section">';
                self::render_template( 'channel-header', array( 'channel' => $ch, 'atts' => $display_atts ) );
                self::render_template( 'grid', array(
                    'videos' => $videos_map[ $ch->channel_id ],
                    'atts'   => array_merge( $display_atts, array( 'channel' => $ch ) ),
                ) );
                echo '</div>';
            }
        }

        $output = ob_get_clean();
        set_transient( $cache_key, $output, 300 );

        return $output;
    }

    /**
     * [sdawchfo_feed] — Combined feed from all channels.
     */
    public static function render_feed( $atts ) {
        self::$has_shortcode = true;

        $atts = shortcode_atts( self::get_defaults(), $atts, 'sdawchfo_feed' );

        // Load More cannot render inside a slider — disable it (see render_channel).
        if ( 'slider' === $atts['layout'] ) {
            $atts['pagination'] = 'none';
        }

        // Flag the lightbox BEFORE the cache check — see render_channel for rationale. (1.5.8)
        if ( in_array( $atts['player'], array( 'auto', 'lightbox', 'inline' ), true ) ) {
            self::flag_lightbox();
        }

        // Check transient cache.
        $cache_key = 'sdawchfo_sc_' . md5( SDAWCHFO_Cache::cache_version() . 'sdawchfo_feed' . wp_json_encode( $atts ) );
        $cached    = get_transient( $cache_key );
        if ( false !== $cached ) {
            return $cached;
        }

        // Clamp to 1–100: count="0" gave LIMIT 0 and count="-1" an SQL error;
        // per_page="0" sent count=0 to the REST route, which rejected it (1.6.0).
        $count    = max( 1, min( (int) $atts['count'], 100 ) );
        $per_page = max( 1, min( (int) $atts['per_page'], $count ) );

        $is_live_only   = self::is_true( $atts['live_only'] );
        $exclude_shorts = self::is_true( $atts['exclude_shorts'] );
        $feed_ids       = ! empty( $atts['ids'] )
            ? array_filter( array_map( 'trim', explode( ',', $atts['ids'] ) ) )
            : array();

        $feed_args = array(
            'sort'           => $atts['sort'],
            'count'          => $count,
            'live_only'      => $is_live_only,
            'exclude_live'   => ! $is_live_only,
            'exclude_shorts' => $exclude_shorts,
        );

        if ( ! empty( $feed_ids ) ) {
            $feed_args['channel_ids'] = $feed_ids;
        }

        $videos = SDAWCHFO_Video_Manager::get_combined_feed( $feed_args );

        // When using Load More, only show the first batch initially.
        $initial_videos = ( $atts['pagination'] === 'loadmore' )
            ? array_slice( $videos, 0, $per_page )
            : $videos;

        $display_atts = array(
            'columns'          => (int) $atts['columns'],
            'show_channel'     => true, // Always show channel in feed.
            'show_description' => self::is_true( $atts['show_description'] ),
            'show_stats'       => self::is_true( $atts['show_stats'] ),
            'show_duration'    => self::is_true( $atts['show_duration'] ),
            'player'           => $atts['player'],
            'pagination'       => $atts['pagination'],
            'per_page'         => $per_page,
            'count'            => $count,
            'sort'             => $atts['sort'],
            'live_only'        => $is_live_only,
            'exclude_live'     => ! $is_live_only,
            'exclude_shorts'   => $exclude_shorts,
            'channel_ids'      => $feed_ids,
        );

        ob_start();

        if ( $atts['layout'] === 'slider' ) {
            self::render_template( 'slider', array(
                'videos' => $initial_videos,
                'atts'   => $display_atts,
            ) );
        } else {
            self::render_template( 'grid', array(
                'videos' => $initial_videos,
                'atts'   => $display_atts,
            ) );
        }

        $output = ob_get_clean();

        set_transient( $cache_key, $output, 300 );

        return $output;
    }

    /**
     * [sdawchfo_live] — Live and upcoming streams.
     */
    public static function render_live( $atts ) {
        self::$has_shortcode = true;

        $atts = shortcode_atts( self::live_defaults(), $atts, 'sdawchfo_live' );

        // Flag the lightbox BEFORE the cache check — see render_channel for rationale.
        // Default player for live is 'link' (no lightbox), but admins can override. (1.5.8)
        if ( in_array( $atts['player'], array( 'auto', 'lightbox', 'inline' ), true ) ) {
            self::flag_lightbox();
        }

        $payload = self::live_payload( $atts );

        // The wrapper is built outside the 60-second cache: it carries what the
        // browser needs to ask for a fresh copy of what is inside it (1.6.2).
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- live_refresh_attributes() escapes every value.
        return '<div class="sdawchfo-live-wrap"' . self::live_refresh_attributes( $atts, $payload['hash'] ) . '>' . $payload['html'] . '</div>';
    }

    /**
     * Attributes of [sdawchfo_live] and their defaults.
     */
    private static function live_defaults() {
        return array(
            'ids'              => '',
            'count'            => 12,
            'columns'          => 3,
            'show_channel'     => 'true',
            'show_description' => 'false',
            'show_stats'       => 'true',
            'show_duration'    => 'false',
            'player'           => 'link',
            'empty_message'    => '',
            'layout'           => 'grid',
        );
    }

    /**
     * Is the automatic refresh of live sections switched on (Settings → General)?
     */
    public static function live_refresh_enabled() {
        return '0' !== (string) get_option( 'sdawchfo_live_refresh', '1' );
    }

    /**
     * Sign the attributes of one live section. The refresh route only answers
     * for attribute sets this site has printed itself, so nobody can make it
     * render (and cache) arbitrary combinations.
     *
     * @param string $encoded The attributes as printed in the page.
     * @return string
     */
    private static function live_signature( $encoded ) {
        return substr( hash_hmac( 'sha256', 'sdawchfo_live|' . $encoded, wp_salt( 'auth' ) ), 0, 32 );
    }

    /**
     * The data attributes that let the browser refresh a live section.
     *
     * @param array  $atts Parsed shortcode attributes.
     * @param string $hash Fingerprint of the content inside the section.
     * @return string Escaped attributes with a leading space, or '' when the refresh is off.
     */
    private static function live_refresh_attributes( $atts, $hash ) {
        if ( ! self::live_refresh_enabled() ) {
            return '';
        }
        $encoded = rawurlencode( wp_json_encode( $atts ) );
        return sprintf(
            ' data-sdawchfo-live="%1$s" data-sdawchfo-live-sig="%2$s" data-sdawchfo-live-hash="%3$s" data-sdawchfo-live-at="%4$d"',
            esc_attr( $encoded ),
            esc_attr( self::live_signature( $encoded ) ),
            esc_attr( $hash ),
            time()
        );
    }

    /**
     * Answer a refresh request from the browser (REST route /live, 1.6.2).
     *
     * @param string $encoded Attributes exactly as printed in data-sdawchfo-live.
     * @param string $sig     Signature printed next to them.
     * @return array|false    array( 'html' => string, 'hash' => string ), or false when the request is not ours.
     */
    public static function live_refresh_payload( $encoded, $sig ) {
        if ( ! self::live_refresh_enabled() ) {
            return false;
        }
        if ( ! is_string( $encoded ) || ! is_string( $sig ) || ! hash_equals( self::live_signature( $encoded ), $sig ) ) {
            return false;
        }
        $atts = json_decode( rawurldecode( $encoded ), true );
        if ( ! is_array( $atts ) ) {
            return false;
        }
        return self::live_payload( shortcode_atts( self::live_defaults(), $atts ) );
    }

    /**
     * What goes inside a live section, with a fingerprint of it.
     *
     * The fingerprint leaves out the "Starts in …" / "Live for …" texts: they
     * change every minute and the browser keeps them ticking itself, so only a
     * real change (a new stream, a status, a viewer number) counts as "changed".
     *
     * @param array $atts Parsed shortcode attributes.
     * @return array array( 'html' => string, 'hash' => string )
     */
    private static function live_payload( $atts ) {
        // Check transient cache (60-second TTL for faster updates).
        $cache_key = 'sdawchfo_sc_' . md5( SDAWCHFO_Cache::cache_version() . 'sdawchfo_live_inner' . wp_json_encode( $atts ) );
        $cached    = get_transient( $cache_key );
        if ( is_array( $cached ) && isset( $cached['html'], $cached['hash'] ) ) {
            return $cached;
        }

        $count = max( 1, min( (int) $atts['count'], 100 ) );

        $feed_args = array(
            'sort'      => 'recent',
            'count'     => $count,
            'live_only' => true,
        );

        if ( ! empty( $atts['ids'] ) ) {
            $feed_args['channel_ids'] = array_map( 'trim', explode( ',', $atts['ids'] ) );
        }

        $videos = SDAWCHFO_Video_Manager::get_combined_feed( $feed_args );

        ob_start();

        if ( empty( $videos ) ) {
            $msg        = ! empty( $atts['empty_message'] ) ? $atts['empty_message'] : sdawchfo_label( 'no_live_videos' );
            // Skip the generic subtext when the admin supplied their own complete message.
            $subtext    = ! empty( $atts['empty_message'] ) ? '' : sdawchfo_label( 'no_live_subtext' );
            echo '<div class="sdawchfo-no-live">';
            // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Hardcoded SVG markup, no dynamic values.
            echo '<span class="sdawchfo-no-live-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4.9 4.9a10 10 0 0 0 0 14.2"/><path d="M7.8 7.8a6 6 0 0 0 0 8.4"/><path d="M16.2 7.8a6 6 0 0 1 0 8.4"/><path d="M19.1 4.9a10 10 0 0 1 0 14.2"/><circle cx="12" cy="12" r="1.8" fill="currentColor" stroke="none"/></svg></span>';
            echo '<p class="sdawchfo-no-live-title">' . esc_html( $msg ) . '</p>';
            if ( '' !== $subtext ) {
                echo '<p class="sdawchfo-no-live-text">' . esc_html( $subtext ) . '</p>';
            }
            echo '</div>';
        } else {
            $display_atts = array(
                'columns'          => (int) $atts['columns'],
                'show_channel'     => self::is_true( $atts['show_channel'] ),
                'show_description' => self::is_true( $atts['show_description'] ),
                'show_stats'       => self::is_true( $atts['show_stats'] ),
                'show_duration'    => self::is_true( $atts['show_duration'] ),
                'player'           => $atts['player'],
                'pagination'       => 'none',
                'per_page'         => $count,
                'count'            => $count,
                'sort'             => 'recent',
            );

            // Separate live and upcoming videos.
            $live_videos     = array();
            $upcoming_videos = array();
            foreach ( $videos as $v ) {
                $status = isset( $v->live_status ) ? $v->live_status : 'none';
                if ( 'live' === $status ) {
                    $live_videos[] = $v;
                } else {
                    $upcoming_videos[] = $v;
                }
            }

            $saved_labels     = get_option( 'sdawchfo_labels', array() );
            $show_live_now    = ! isset( $saved_labels['show_live_now_heading'] ) || '1' === $saved_labels['show_live_now_heading'];
            $show_coming_up   = ! isset( $saved_labels['show_coming_up_heading'] ) || '1' === $saved_labels['show_coming_up_heading'];

            if ( ! empty( $live_videos ) ) {
                if ( $show_live_now && ! empty( $upcoming_videos ) ) {
                    echo '<h3 class="sdawchfo-live-section-heading">' . esc_html( sdawchfo_label( 'live_now' ) ) . '</h3>';
                }
                self::render_template( 'grid', array(
                    'videos' => $live_videos,
                    'atts'   => $display_atts,
                ) );
            }

            if ( ! empty( $upcoming_videos ) ) {
                if ( $show_coming_up ) {
                    echo '<h3 class="sdawchfo-live-section-heading sdawchfo-upcoming-heading">' . esc_html( sdawchfo_label( 'coming_up' ) ) . '</h3>';
                }
                self::render_template( 'grid', array(
                    'videos' => $upcoming_videos,
                    'atts'   => $display_atts,
                ) );
            }
        }
        $html = ob_get_clean();

        $stable  = preg_replace( '~(<span class="sdawchfo-(?:scheduled-time|live-since)"[^>]*>)[^<]*</span>~', '$1</span>', $html );
        $payload = array(
            'html' => $html,
            'hash' => md5( (string) $stable ),
        );

        // 60-second cache for live content.
        set_transient( $cache_key, $payload, 60 );

        return $payload;
    }

    /**
     * What a broken shortcode renders: a visible note for people who can edit
     * content, an HTML comment for everybody else (1.6.0). Visitors never saw
     * anything before either; editors used to get an empty space and no clue.
     *
     * @param string $message Translated message for editors.
     * @param string $comment Short ASCII note for the HTML comment.
     * @return string Escaped HTML.
     */
    private static function editor_notice( $message, $comment ) {
        if ( current_user_can( 'edit_posts' ) ) {
            return '<p class="sdawchfo-editor-notice">' . esc_html( $message ) . '</p>';
        }
        return '<!-- SDAWCHFO: ' . esc_html( $comment ) . ' -->';
    }

    /**
     * Render a template file.
     */
    public static function render_template( $name, $data = array() ) {
        $file = SDAWCHFO_PLUGIN_DIR . 'public/views/' . sanitize_file_name( $name ) . '.php';
        if ( file_exists( $file ) ) {
            include $file;
        }
    }
}
