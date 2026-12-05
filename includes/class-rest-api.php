<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SDAWCHFO_REST_API {

    const REST_NAMESPACE = 'sdawchfo/v1';

    public static function register() {
        add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
    }

    public static function register_routes() {
        // GET /sdawchfo/v1/channels — list all channels (public, read-only).
        register_rest_route( self::REST_NAMESPACE, '/channels', array(
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => array( __CLASS__, 'get_channels' ),
            'permission_callback' => '__return_true', // Public read-only endpoint — serves cached channel data, no data modification
        ) );

        // GET /sdawchfo/v1/live — the current content of one live section (public, read-only, 1.6.2).
        register_rest_route( self::REST_NAMESPACE, '/live', array(
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => array( __CLASS__, 'get_live' ),
            'permission_callback' => '__return_true', // Public read-only endpoint — serves the same cached HTML the page itself shows, and only for attribute sets signed by this site.
            'args'                => array(
                'a' => array(
                    'required'          => true,
                    'type'              => 'string',
                    'validate_callback' => array( __CLASS__, 'validate_live_token' ),
                ),
                's' => array(
                    'required'          => true,
                    'type'              => 'string',
                    'sanitize_callback' => 'sanitize_key',
                ),
                'h' => array(
                    'type'              => 'string',
                    'default'           => '',
                    'sanitize_callback' => 'sanitize_key',
                ),
            ),
        ) );

        // GET /sdawchfo/v1/videos — query videos (public, read-only).
        register_rest_route( self::REST_NAMESPACE, '/videos', array(
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => array( __CLASS__, 'get_videos' ),
            'permission_callback' => '__return_true', // Public read-only endpoint — serves cached video data, no data modification
            'args'                => array(
                'channel_id' => array(
                    'type'              => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'ids' => array(
                    'type'              => 'string',
                    'default'           => '',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'count' => array(
                    'type'              => 'integer',
                    'default'           => 12,
                    'sanitize_callback' => 'absint',
                    'validate_callback' => function( $value ) {
                        return $value >= 1 && $value <= 200;
                    },
                ),
                'offset' => array(
                    'type'              => 'integer',
                    'default'           => 0,
                    'sanitize_callback' => 'absint',
                ),
                'sort' => array(
                    'type'              => 'string',
                    'default'           => 'recent',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'exclude_shorts' => array(
                    'type'              => 'boolean',
                    'default'           => false,
                ),
                'live_only' => array(
                    'type'              => 'boolean',
                    'default'           => false,
                ),
                'live_status' => array(
                    'type'              => 'string',
                    'default'           => '',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'exclude_live' => array(
                    'type'              => 'boolean',
                    'default'           => false,
                ),
                // Display settings of the feed that asks (1.5.19). No defaults on
                // purpose: a request without them — a page cached before 1.5.19, or
                // third-party code — gets the cards rendered exactly as before.
                'player' => array(
                    'type'              => 'string',
                    'sanitize_callback' => 'sanitize_key',
                ),
                'show_stats' => array(
                    'type' => 'boolean',
                ),
                'show_duration' => array(
                    'type' => 'boolean',
                ),
                'show_channel' => array(
                    'type' => 'boolean',
                ),
                'show_description' => array(
                    'type' => 'boolean',
                ),
            ),
        ) );

        // POST /sdawchfo/v1/channels/add — add channel (admin only).
        register_rest_route( self::REST_NAMESPACE, '/channels/add', array(
            'methods'             => WP_REST_Server::CREATABLE,
            'callback'            => array( __CLASS__, 'add_channel' ),
            'permission_callback' => array( __CLASS__, 'admin_permission' ),
            'args'                => array(
                'input' => array(
                    'required'          => true,
                    'type'              => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'label' => array(
                    'type'              => 'string',
                    'default'           => '',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
            ),
        ) );

        // POST /sdawchfo/v1/channels/{id}/refresh — refresh channel (admin only).
        register_rest_route( self::REST_NAMESPACE, '/channels/(?P<id>\d+)/refresh', array(
            'methods'             => WP_REST_Server::CREATABLE,
            'callback'            => array( __CLASS__, 'refresh_channel' ),
            'permission_callback' => array( __CLASS__, 'admin_permission' ),
            'args'                => array(
                'id' => array(
                    'type'              => 'integer',
                    'sanitize_callback' => 'absint',
                ),
            ),
        ) );

        // POST /sdawchfo/v1/channels/reorder — update sort order (admin only).
        register_rest_route( self::REST_NAMESPACE, '/channels/reorder', array(
            'methods'             => WP_REST_Server::CREATABLE,
            'callback'            => array( __CLASS__, 'reorder_channels' ),
            'permission_callback' => array( __CLASS__, 'admin_permission' ),
            'args'                => array(
                'order' => array(
                    'required' => true,
                    'type'     => 'array',
                    'items'    => array( 'type' => 'integer' ),
                ),
            ),
        ) );
    }

    /**
     * Permission check: must be able to manage_options.
     */
    public static function admin_permission() {
        return current_user_can( 'manage_options' );
    }

    /**
     * GET /channels
     */
    public static function get_channels( $request ) {
        $channels = SDAWCHFO_Channel_Manager::get_channels();
        $data     = array();

        foreach ( $channels as $ch ) {
            $data[] = array(
                'id'               => (int) $ch->id,
                'channel_id'       => $ch->channel_id,
                'handle'           => $ch->handle,
                'title'            => $ch->title,
                'custom_label'     => $ch->custom_label,
                'avatar_url'       => $ch->avatar_url,
                'subscriber_count' => (int) $ch->subscriber_count,
                'video_count'      => (int) $ch->video_count,
                'sort_order'       => (int) $ch->sort_order,
            );
        }

        $response = rest_ensure_response( $data );
        $response->header( 'Cache-Control', 'public, max-age=300' );
        return $response;
    }

    /**
     * The display attributes the Load More cards are rendered with.
     *
     * Each one comes from the request when the button sent it, otherwise it keeps
     * the value this route always used (player "lightbox", stats and duration on,
     * description off, channel shown for multi-channel feeds only).
     *
     * A `player` other than the three scripted modes means "plain link to
     * YouTube", exactly as public/views/video-card.php treats it.
     *
     * @since 1.5.19
     * @param WP_REST_Request $request              The request.
     * @param bool            $legacy_show_channel  show_channel when the request does not say.
     * @return array{player:string,show_stats:bool,show_duration:bool,show_channel:bool,show_description:bool}
     */
    public static function card_atts_from_request( $request, $legacy_show_channel ) {
        $player = $request->get_param( 'player' );
        if ( null === $player || '' === $player ) {
            $player = 'lightbox';
        } elseif ( ! in_array( $player, array( 'auto', 'lightbox', 'inline' ), true ) ) {
            $player = 'link';
        }

        $flag = static function ( $name, $fallback ) use ( $request ) {
            $value = $request->get_param( $name );
            return null === $value ? (bool) $fallback : (bool) rest_sanitize_boolean( $value );
        };

        return array(
            'player'           => $player,
            'show_stats'       => $flag( 'show_stats', true ),
            'show_duration'    => $flag( 'show_duration', true ),
            'show_channel'     => $flag( 'show_channel', $legacy_show_channel ),
            'show_description' => $flag( 'show_description', false ),
        );
    }

    /**
     * GET /videos
     */
    public static function get_videos( $request ) {
        $args = array(
            'sort'           => $request->get_param( 'sort' ),
            'count'          => $request->get_param( 'count' ),
            'offset'         => $request->get_param( 'offset' ),
            'exclude_shorts' => $request->get_param( 'exclude_shorts' ),
            'live_only'      => $request->get_param( 'live_only' ),
            'live_status'    => $request->get_param( 'live_status' ),
            'exclude_live'   => $request->get_param( 'exclude_live' ),
        );

        // Channel scope: a comma-separated `ids` list (multi-channel feed) takes
        // precedence over a single `channel_id`. Both round-trip from the Load
        // More button so pagination stays scoped to the initial render.
        $channel_id = $request->get_param( 'channel_id' );
        $ids_param  = $request->get_param( 'ids' );
        if ( ! empty( $ids_param ) ) {
            $ids_array = array_filter( array_map( 'trim', explode( ',', $ids_param ) ) );
            if ( ! empty( $ids_array ) ) {
                $args['channel_id'] = $ids_array;
            }
        } elseif ( $channel_id ) {
            $args['channel_id'] = $channel_id;
        }

        $original_count = $args['count'];
        $args['count']  = $original_count + 1;
        $videos         = SDAWCHFO_Video_Manager::get_videos( $args );
        $has_more       = count( $videos ) > $original_count;
        $videos         = array_slice( $videos, 0, $original_count );

        // Render HTML for load-more.
        $thumb_quality = get_option( 'sdawchfo_thumbnail_quality', 'high' );
        $card_atts     = self::card_atts_from_request( $request, empty( $channel_id ) );
        $show_channel  = $card_atts['show_channel'];

        // Pre-fetch channel data to avoid per-card queries.
        $channels_map = array();
        if ( $show_channel ) {
            $cids = array_unique( wp_list_pluck( $videos, 'channel_id' ) );
            foreach ( $cids as $cid ) {
                $ch = SDAWCHFO_Channel_Manager::get_channel_by_yt_id( $cid );
                if ( $ch ) {
                    $channels_map[ $cid ] = $ch;
                }
            }
        }

        $html = '';
        foreach ( $videos as $video ) {
            ob_start();
            $data = array(
                'video'         => $video,
                'atts'          => $card_atts,
                'thumb_quality' => $thumb_quality,
                'channels_map'  => $channels_map,
            );
            SDAWCHFO_Shortcodes::render_template( 'video-card', $data );
            $html .= ob_get_clean();
        }

        // embed_html was stored but never used and is no longer fetched (1.6.0).
        foreach ( $videos as $video ) {
            if ( is_object( $video ) && isset( $video->embed_html ) ) {
                unset( $video->embed_html );
            }
        }

        $payload = array(
            'videos'   => $videos,
            'html'     => $html,
            'has_more' => $has_more,
        );

        /**
         * Filter the response payload returned by the public /videos REST endpoint.
         *
         * Lets other code add custom fields, strip data, or wrap the response.
         * The filtered array is passed to rest_ensure_response().
         *
         * @since 1.5.0
         * @param array           $payload  The response payload (videos, html, has_more).
         * @param WP_REST_Request $request  The original REST request object.
         */
        $payload = apply_filters( 'sdawchfo_rest_videos_response', $payload, $request );

        $response = rest_ensure_response( $payload );
        $response->header( 'Cache-Control', 'public, max-age=60' );
        return $response;
    }

    /**
     * POST /channels/add
     */
    public static function add_channel( $request ) {
        $input = $request->get_param( 'input' );
        $label = $request->get_param( 'label' );

        $result = SDAWCHFO_Channel_Manager::add_channel( $input, $label );

        if ( is_wp_error( $result ) ) {
            return $result;
        }

        // Trigger initial fetch.
        SDAWCHFO_Cache::force_refresh( $result );

        return rest_ensure_response( array(
            'id'      => $result,
            'message' => __( 'Channel added successfully.', 'sdaweb-channels-for-youtube' ),
        ) );
    }

    /**
     * POST /channels/{id}/refresh
     */
    public static function refresh_channel( $request ) {
        $id     = $request->get_param( 'id' );
        $result = SDAWCHFO_Cache::force_refresh( $id );

        if ( is_wp_error( $result ) ) {
            return $result;
        }

        return rest_ensure_response( array(
            'message'     => __( 'Channel refreshed.', 'sdaweb-channels-for-youtube' ),
            'video_count' => $result,
        ) );
    }

    /**
     * POST /channels/reorder
     */
    public static function reorder_channels( $request ) {
        $order = $request->get_param( 'order' );
        SDAWCHFO_Channel_Manager::reorder_channels( array_map( 'absint', $order ) );

        return rest_ensure_response( array(
            'message' => __( 'Order updated.', 'sdaweb-channels-for-youtube' ),
        ) );
    }

    /**
     * The attribute token of a live section: URL-encoded JSON, nothing else.
     *
     * @param mixed $value Request value.
     * @return bool
     */
    public static function validate_live_token( $value ) {
        return is_string( $value ) && strlen( $value ) <= 4000 && 1 === preg_match( '/^[A-Za-z0-9%._~-]+$/', $value );
    }

    /**
     * GET /live — what a live section should show right now (1.6.2).
     *
     * Answers from the same 60-second cache as the page, never from YouTube,
     * so it costs no API quota. When the browser already has this content
     * (same fingerprint) the HTML is left out.
     *
     * @param WP_REST_Request $request Request.
     * @return WP_REST_Response|WP_Error
     */
    public static function get_live( $request ) {
        $payload = SDAWCHFO_Shortcodes::live_refresh_payload( $request->get_param( 'a' ), $request->get_param( 's' ) );

        if ( false === $payload ) {
            return new WP_Error(
                'sdawchfo_live_refresh_refused',
                __( 'This live section cannot be refreshed.', 'sdaweb-channels-for-youtube' ),
                array( 'status' => 403 )
            );
        }

        $data = array(
            'hash' => $payload['hash'],
            'now'  => time(),
        );
        if ( $payload['hash'] !== $request->get_param( 'h' ) ) {
            $data['html'] = $payload['html'];
        }

        $response = rest_ensure_response( $data );
        // Browsers and page caches may reuse the answer for a short while.
        $response->header( 'Cache-Control', 'public, max-age=20' );

        return $response;
    }
}
