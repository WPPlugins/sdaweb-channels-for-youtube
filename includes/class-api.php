<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class YTC_API {

    private static $base_url = 'https://www.googleapis.com/youtube/v3';

    /**
     * Get the stored API key.
     */
    private static function get_api_key() {
        return get_option( 'ytc_api_key', '' );
    }

    /**
     * Make a GET request to the YouTube Data API.
     */
    private static function request( $endpoint, $params = array(), $override_key = '' ) {
        $api_key = $override_key ? $override_key : self::get_api_key();
        if ( empty( $api_key ) ) {
            return new WP_Error( 'ytc_no_api_key', __( 'YouTube API key is not configured.', 'sdaweb-channels-for-youtube' ) );
        }

        $params['key'] = $api_key;
        $url = self::$base_url . '/' . $endpoint . '?' . http_build_query( $params );

        $response = wp_remote_get( $url, array(
            'timeout' => 15,
            'headers' => array(
                'Referer' => home_url(),
            ),
        ) );

        if ( is_wp_error( $response ) ) {
            return $response;
        }

        $code = wp_remote_retrieve_response_code( $response );
        $body = json_decode( wp_remote_retrieve_body( $response ), true );

        if ( $code !== 200 ) {
            $message = isset( $body['error']['message'] ) ? $body['error']['message'] : __( 'YouTube API request failed.', 'sdaweb-channels-for-youtube' );
            $reason  = isset( $body['error']['errors'][0]['reason'] ) ? $body['error']['errors'][0]['reason'] : 'unknown';
            return new WP_Error( 'ytc_api_error_' . $reason, $message, array( 'status' => $code ) );
        }

        return $body;
    }

    /**
     * Test the API key by making a simple request.
     */
    public static function test_connection( $api_key = '' ) {
        $result = self::request( 'channels', array(
            'part' => 'id',
            'id'   => 'UC_x5XG1OV2P6uZZ5FSM9Ttw', // Google Developers channel
        ), $api_key );

        if ( is_wp_error( $result ) ) {
            return $result;
        }

        return true;
    }

    /**
     * Resolve a channel from user input (URL, ID, or handle).
     */
    public static function resolve_channel( $input ) {
        $input = trim( $input );

        // Extract channel ID from URL patterns.
        // youtube.com/channel/UCxxxx
        if ( preg_match( '#youtube\.com/channel/(UC[a-zA-Z0-9_-]+)#', $input, $m ) ) {
            return self::get_channel_info( $m[1] );
        }

        // youtube.com/@handle
        if ( preg_match( '#youtube\.com/@([a-zA-Z0-9_.-]+)#', $input, $m ) ) {
            return self::get_channel_by_handle( $m[1] );
        }

        // youtube.com/c/customname or youtube.com/user/username (legacy)
        if ( preg_match( '#youtube\.com/(?:c|user)/([a-zA-Z0-9_.-]+)#', $input, $m ) ) {
            // Try searching by handle first.
            return self::get_channel_by_handle( $m[1] );
        }

        // Raw handle: @handle or just handle
        if ( preg_match( '/^@?([a-zA-Z0-9_.-]+)$/', $input, $m ) ) {
            // Could be a handle or channel ID.
            if ( strpos( $input, 'UC' ) === 0 && strlen( $input ) === 24 ) {
                return self::get_channel_info( $input );
            }
            return self::get_channel_by_handle( $m[1] );
        }

        // Direct channel ID.
        if ( preg_match( '/^UC[a-zA-Z0-9_-]{22}$/', $input ) ) {
            return self::get_channel_info( $input );
        }

        return new WP_Error( 'ytc_invalid_input', __( 'Could not recognize the channel URL, ID, or handle.', 'sdaweb-channels-for-youtube' ) );
    }

    /**
     * Fetch channel info by ID.
     */
    public static function get_channel_info( $channel_id ) {
        $result = self::request( 'channels', array(
            'part' => 'snippet,contentDetails,brandingSettings,statistics',
            'id'   => $channel_id,
        ) );

        if ( is_wp_error( $result ) ) {
            return $result;
        }

        if ( empty( $result['items'] ) ) {
            return new WP_Error( 'ytc_channel_not_found', __( 'Channel not found.', 'sdaweb-channels-for-youtube' ) );
        }

        return self::normalize_channel_data( $result['items'][0] );
    }

    /**
     * Fetch channel info by handle.
     */
    public static function get_channel_by_handle( $handle ) {
        $handle = ltrim( $handle, '@' );

        $result = self::request( 'channels', array(
            'part'      => 'snippet,contentDetails,brandingSettings,statistics',
            'forHandle' => $handle,
        ) );

        if ( is_wp_error( $result ) ) {
            return $result;
        }

        if ( empty( $result['items'] ) ) {
            /* translators: %s: YouTube handle */
            return new WP_Error( 'ytc_channel_not_found', sprintf( __( 'Channel not found for handle: @%s', 'sdaweb-channels-for-youtube' ), $handle ) );
        }

        return self::normalize_channel_data( $result['items'][0] );
    }

    /**
     * Normalize raw API channel data into a flat array.
     */
    private static function normalize_channel_data( $item ) {
        $snippet    = $item['snippet'] ?? array();
        $stats      = $item['statistics'] ?? array();
        $content    = $item['contentDetails'] ?? array();
        $branding   = $item['brandingSettings'] ?? array();

        return array(
            'channel_id'          => $item['id'],
            'handle'              => $snippet['customUrl'] ?? '',
            'title'               => $snippet['title'] ?? '',
            'description'         => $snippet['description'] ?? '',
            'avatar_url'          => $snippet['thumbnails']['high']['url'] ?? ( $snippet['thumbnails']['default']['url'] ?? '' ),
            'banner_url'          => $branding['image']['bannerExternalUrl'] ?? '',
            'subscriber_count'    => (int) ( $stats['subscriberCount'] ?? 0 ),
            'video_count'         => (int) ( $stats['videoCount'] ?? 0 ),
            'uploads_playlist_id' => $content['relatedPlaylists']['uploads'] ?? '',
        );
    }

    /**
     * Get uploads from a playlist.
     *
     * @param string $playlist_id The uploads playlist ID.
     * @param int    $max_results Max results per page (max 50).
     * @param string $page_token  Pagination token.
     * @return array|WP_Error Array with 'items' and 'nextPageToken'.
     */
    public static function get_uploads( $playlist_id, $max_results = 50, $page_token = '' ) {
        $params = array(
            'part'       => 'snippet',
            'playlistId' => $playlist_id,
            'maxResults' => min( $max_results, 50 ),
        );

        if ( ! empty( $page_token ) ) {
            $params['pageToken'] = $page_token;
        }

        $result = self::request( 'playlistItems', $params );

        if ( is_wp_error( $result ) ) {
            return $result;
        }

        $video_ids = array();
        foreach ( $result['items'] as $item ) {
            $vid = $item['snippet']['resourceId']['videoId'] ?? '';
            if ( $vid ) {
                $video_ids[] = $vid;
            }
        }

        return array(
            'video_ids'     => $video_ids,
            'nextPageToken' => $result['nextPageToken'] ?? '',
            'totalResults'  => $result['pageInfo']['totalResults'] ?? 0,
        );
    }

    /**
     * Get detailed info for up to 50 videos.
     *
     * @param array $video_ids Array of video IDs.
     * @return array|WP_Error Array of normalized video data.
     */
    public static function get_video_details( $video_ids ) {
        if ( empty( $video_ids ) ) {
            return array();
        }

        // Process in chunks of 50.
        $chunks  = array_chunk( $video_ids, 50 );
        $all_videos = array();

        foreach ( $chunks as $chunk ) {
            $result = self::request( 'videos', array(
                'part' => 'snippet,contentDetails,statistics,player,liveStreamingDetails',
                'id'   => implode( ',', $chunk ),
            ) );

            if ( is_wp_error( $result ) ) {
                return $result;
            }

            foreach ( $result['items'] as $item ) {
                $all_videos[] = self::normalize_video_data( $item );
            }
        }

        return $all_videos;
    }

    /**
     * Normalize raw API video data into a flat array.
     */
    private static function normalize_video_data( $item ) {
        $snippet  = $item['snippet'] ?? array();
        $content  = $item['contentDetails'] ?? array();
        $stats    = $item['statistics'] ?? array();
        $player   = $item['player'] ?? array();
        $live     = $item['liveStreamingDetails'] ?? array();

        $duration_iso = $content['duration'] ?? 'PT0S';
        $duration_seconds = self::iso8601_to_seconds( $duration_iso );

        $thumbnails = $snippet['thumbnails'] ?? array();

        return array(
            'video_id'         => $item['id'],
            'channel_id'       => $snippet['channelId'] ?? '',
            'title'            => $snippet['title'] ?? '',
            'description'      => $snippet['description'] ?? '',
            'published_at'     => isset( $snippet['publishedAt'] ) ? gmdate( 'Y-m-d H:i:s', strtotime( $snippet['publishedAt'] ) ) : null,
            'duration'         => $duration_iso,
            'duration_seconds' => $duration_seconds,
            'thumbnail_medium' => $thumbnails['medium']['url'] ?? '',
            'thumbnail_high'   => $thumbnails['high']['url'] ?? '',
            'thumbnail_maxres' => $thumbnails['maxresdefault']['url'] ?? ( $thumbnails['standard']['url'] ?? '' ),
            'view_count'       => (int) ( $stats['viewCount'] ?? 0 ),
            'like_count'       => (int) ( $stats['likeCount'] ?? 0 ),
            'comment_count'    => (int) ( $stats['commentCount'] ?? 0 ),
            'is_live'          => ( ! empty( $live['actualStartTime'] ) && empty( $live['actualEndTime'] ) ) || ( isset( $snippet['liveBroadcastContent'] ) && $snippet['liveBroadcastContent'] === 'live' ) ? 1 : 0,
            'is_short'         => $duration_seconds > 0 && $duration_seconds <= 60 ? 1 : 0,
            'live_status'      => isset( $snippet['liveBroadcastContent'] ) && in_array( $snippet['liveBroadcastContent'], array( 'live', 'upcoming' ), true ) ? $snippet['liveBroadcastContent'] : 'none',
            'scheduled_at'     => isset( $live['scheduledStartTime'] ) ? gmdate( 'Y-m-d H:i:s', strtotime( $live['scheduledStartTime'] ) ) : null,
            'actual_start_at'  => isset( $live['actualStartTime'] ) ? gmdate( 'Y-m-d H:i:s', strtotime( $live['actualStartTime'] ) ) : null,
            'concurrent_viewers' => (int) ( $live['concurrentViewers'] ?? 0 ),
            'definition'       => $content['definition'] ?? 'hd',
            'embed_html'       => $player['embedHtml'] ?? '',
        );
    }

    /**
     * Fetch video IDs from a channel's public RSS feed (zero quota cost).
     *
     * @param string $channel_id YouTube channel ID.
     * @return array Array of video ID strings (up to 15).
     */
    public static function get_rss_video_ids( $channel_id ) {
        $cache_key = 'ytc_rss_' . $channel_id;
        $cached    = get_transient( $cache_key );
        if ( is_array( $cached ) ) {
            return $cached;
        }

        $url = 'https://www.youtube.com/feeds/videos.xml?channel_id=' . urlencode( $channel_id );

        $response = wp_remote_get( $url, array( 'timeout' => 10 ) );

        if ( is_wp_error( $response ) || wp_remote_retrieve_response_code( $response ) !== 200 ) {
            return array();
        }

        $body = wp_remote_retrieve_body( $response );
        if ( empty( $body ) ) {
            return array();
        }

        // Suppress XML warnings for malformed feeds.
        $prev = libxml_use_internal_errors( true );
        $xml  = simplexml_load_string( $body );
        libxml_use_internal_errors( $prev );

        if ( ! $xml ) {
            return array();
        }

        $video_ids = array();
        $xml->registerXPathNamespace( 'yt', 'http://www.youtube.com/xml/schemas/2015' );

        foreach ( $xml->entry as $entry ) {
            $yt_id = $entry->children( 'yt', true )->videoId;
            if ( $yt_id ) {
                $video_ids[] = (string) $yt_id;
            }
        }

        set_transient( $cache_key, $video_ids, 15 * MINUTE_IN_SECONDS );

        return $video_ids;
    }

    /**
     * Convert ISO 8601 duration to seconds.
     */
    private static function iso8601_to_seconds( $duration ) {
        try {
            $interval = new DateInterval( $duration );
            return ( $interval->d * 86400 ) + ( $interval->h * 3600 ) + ( $interval->i * 60 ) + $interval->s;
        } catch ( \Exception $e ) {
            return 0;
        }
    }

    /**
     * Format seconds into human-readable duration.
     */
    public static function format_duration( $iso_duration ) {
        $seconds = self::iso8601_to_seconds( $iso_duration );
        if ( $seconds <= 0 ) {
            return '0:00';
        }
        $h = floor( $seconds / 3600 );
        $m = floor( ( $seconds % 3600 ) / 60 );
        $s = $seconds % 60;

        if ( $h > 0 ) {
            return sprintf( '%d:%02d:%02d', $h, $m, $s );
        }
        return sprintf( '%d:%02d', $m, $s );
    }
}
