<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SDAWCHFO_Video_Manager {

    /**
     * Fetch videos for a channel from the API and store in DB.
     *
     * @param int $channel_db_id DB id of the channel.
     * @param int $count         Max videos to fetch.
     * @return int|WP_Error Number of videos stored, or error.
     */
    public static function fetch_videos( $channel_db_id, $count = 50 ) {
        $channel = SDAWCHFO_Channel_Manager::get_channel( $channel_db_id );
        if ( ! $channel ) {
            return new WP_Error( 'sdawchfo_not_found', __( 'Channel not found.', 'sdaweb-channels-for-youtube' ) );
        }

        if ( empty( $channel->uploads_playlist_id ) ) {
            return new WP_Error( 'sdawchfo_no_playlist', __( 'No uploads playlist ID for this channel.', 'sdaweb-channels-for-youtube' ) );
        }

        $all_video_ids = array();
        $page_token    = '';
        $remaining     = $count;

        // Paginate through playlist to collect video IDs.
        while ( $remaining > 0 ) {
            $per_page = min( $remaining, 50 );
            $result   = SDAWCHFO_API::get_uploads( $channel->uploads_playlist_id, $per_page, $page_token );

            if ( is_wp_error( $result ) ) {
                return $result;
            }

            $all_video_ids = array_merge( $all_video_ids, $result['video_ids'] );
            $remaining    -= count( $result['video_ids'] );

            if ( empty( $result['nextPageToken'] ) || count( $result['video_ids'] ) === 0 ) {
                break;
            }
            $page_token = $result['nextPageToken'];
        }

        if ( empty( $all_video_ids ) ) {
            return 0;
        }

        // Resolve which of these uploads are Shorts via the channel's "UUSH…"
        // auto-playlist (1 quota unit per 50 Shorts). If that lookup fails the
        // API client falls back to a duration heuristic and upsert_video()
        // preserves any previously known flag.
        $shorts_ids = SDAWCHFO_API::get_shorts_video_ids( $channel->uploads_playlist_id, count( $all_video_ids ) );
        if ( is_wp_error( $shorts_ids ) ) {
            $shorts_ids = null;
        }

        // Get full video details.
        $videos = SDAWCHFO_API::get_video_details( $all_video_ids, $shorts_ids );
        if ( is_wp_error( $videos ) ) {
            return $videos;
        }

        $returned_ids = array_column( $videos, 'video_id' );

        // The playlist lists videos but YouTube returned details for none of
        // them (1.5.19). Purging on that would delete every cached video of the
        // channel at once. All of a channel's latest uploads turning private in
        // the same interval is possible but far less likely than a bad answer,
        // and the two are indistinguishable here — so keep the cache and report
        // it; the channel shows the error in the admin and is tried again later.
        if ( empty( $returned_ids ) ) {
            return new WP_Error(
                'sdawchfo_no_video_details',
                sprintf(
                    /* translators: %d: number of videos in the channel's uploads playlist */
                    __( 'YouTube listed %d videos but returned details for none of them. Cached videos were kept.', 'sdaweb-channels-for-youtube' ),
                    count( $all_video_ids )
                )
            );
        }

        // Store in DB.
        $stored = 0;
        foreach ( $videos as $video ) {
            if ( self::upsert_video( $video ) ) {
                $stored++;
            }
        }

        // Purge cached videos no longer returned by the API.
        // Covers both: videos removed from playlist entirely, and videos
        // still in playlist but private/deleted (YouTube omits them from details).
        self::purge_stale_videos( $channel->channel_id, $returned_ids );

        return $stored;
    }

    /**
     * Insert or update a video in the DB.
     *
     * @param array     $video    Normalised video data from SDAWCHFO_API.
     * @param bool|null $changed  Set to true when the row was inserted or a stored
     *                            value actually differs, false when nothing shown
     *                            to visitors changed (1.6.0). The live check used
     *                            to treat every call as a change and emptied the
     *                            rendering cache on every tick.
     * @param bool|null $inserted Set to true when the video was new to the database.
     * @return bool Whether the write succeeded.
     */
    public static function upsert_video( $video, &$changed = null, &$inserted = null ) {
        global $wpdb;
        $table    = esc_sql( SDAWCHFO_DB::videos_table() );
        $changed  = false;
        $inserted = false;

        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $existing_row = $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM {$table} WHERE video_id = %s",
            $video['video_id']
        ), ARRAY_A );
        // phpcs:enable
        $existing = ( is_array( $existing_row ) && ! empty( $existing_row['id'] ) ) ? (int) $existing_row['id'] : 0;

        $data = array(
            'video_id'         => $video['video_id'],
            'channel_id'       => $video['channel_id'],
            'title'            => $video['title'],
            'description'      => $video['description'],
            'published_at'     => $video['published_at'],
            'duration'         => $video['duration'],
            'thumbnail_medium' => $video['thumbnail_medium'],
            'thumbnail_high'   => $video['thumbnail_high'],
            'thumbnail_maxres' => $video['thumbnail_maxres'],
            'view_count'       => $video['view_count'],
            'like_count'       => $video['like_count'],
            'comment_count'    => $video['comment_count'],
            'is_live'          => $video['is_live'],
            'is_short'         => $video['is_short'],
            'live_status'      => $video['live_status'] ?? 'none',
            'scheduled_at'     => $video['scheduled_at'] ?? null,
            'actual_start_at'  => $video['actual_start_at'] ?? null,
            'concurrent_viewers' => $video['concurrent_viewers'] ?? 0,
            'definition'       => $video['definition'],
            'embed_html'       => $video['embed_html'],
            'fetched_at'       => current_time( 'mysql', true ),
        );

        // is_short is only authoritative when it came from the Shorts playlist
        // lookup (full channel refresh). The live-check path fetches details
        // without it, so keep the stored flag for rows we already know about.
        if ( $existing && empty( $video['is_short_known'] ) ) {
            unset( $data['is_short'] );
        }

        if ( $existing ) {
            foreach ( $data as $column => $value ) {
                if ( 'fetched_at' === $column ) {
                    continue;
                }
                $stored = isset( $existing_row[ $column ] ) ? $existing_row[ $column ] : null;
                if ( (string) $stored !== (string) $value ) {
                    $changed = true;
                    break;
                }
            }
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
            return $wpdb->update( $table, $data, array( 'id' => $existing ) ) !== false;
        }

        $changed  = true;
        $inserted = true;
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        return $wpdb->insert( $table, $data ) !== false;
    }

    /**
     * Of the given video IDs, those that are stored, are not live or upcoming and
     * were published more than 48 hours ago — their live state cannot change any
     * more, so the live check need not ask YouTube about them (1.6.0).
     *
     * @since 1.6.0
     * @param string[] $video_ids Candidate IDs.
     * @return string[] The settled subset.
     */
    public static function get_settled_video_ids( array $video_ids ) {
        global $wpdb;
        $video_ids = array_values( array_unique( array_filter( array_map( 'strval', $video_ids ) ) ) );
        if ( empty( $video_ids ) ) {
            return array();
        }
        $table        = esc_sql( SDAWCHFO_DB::videos_table() );
        $placeholders = implode( ',', array_fill( 0, count( $video_ids ), '%s' ) );
        // The age is a fixed placeholder so the query always carries one the
        // checker can see; the IN (…) list is generated like purge_stale_videos().
        $params = array_merge( array( 48 ), $video_ids );
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared
        $settled = $wpdb->get_col( $wpdb->prepare(
            "SELECT video_id FROM {$table} WHERE live_status = 'none' AND published_at < DATE_SUB(UTC_TIMESTAMP(), INTERVAL %d HOUR) AND video_id IN ($placeholders)",
            $params
        ) );
        // phpcs:enable
        return is_array( $settled ) ? $settled : array();
    }

    /**
     * Set the Shorts flag of specific rows from an authoritative Shorts list (1.6.0).
     *
     * @since 1.6.0
     * @param string[] $video_ids  Rows to update.
     * @param string[] $shorts_ids The channel's Shorts video IDs.
     */
    public static function mark_shorts( array $video_ids, array $shorts_ids ) {
        global $wpdb;
        $lookup = array_flip( $shorts_ids );
        foreach ( $video_ids as $video_id ) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
            $wpdb->update( SDAWCHFO_DB::videos_table(), array( 'is_short' => isset( $lookup[ $video_id ] ) ? 1 : 0 ), array( 'video_id' => $video_id ), array( '%d' ), array( '%s' ) );
        }
    }

    /**
     * Query videos from the DB.
     *
     * @param array $args {
     *     @type string|array $channel_id  YouTube channel ID(s).
     *     @type string       $sort        'recent' or 'popular'.
     *     @type int          $count       Number of videos.
     *     @type int          $offset      Offset for pagination.
     *     @type bool         $exclude_shorts Exclude Shorts.
     * }
     */
    public static function get_videos( $args = array() ) {
        global $wpdb;

        $defaults = array(
            'channel_id'     => '',
            'sort'           => 'recent',
            'count'          => 12,
            'offset'         => 0,
            'exclude_shorts' => false,
            'live_only'      => false,
            'live_status'    => '',
            'exclude_live'   => false,
        );
        $args = wp_parse_args( $args, $defaults );

        /**
         * Filter the video query arguments before the database query runs.
         *
         * Allows other plugins or theme code to add, remove, or change query
         * arguments — for example to exclude certain channels, force a sort
         * order, or add custom WHERE conditions via a follow-up filter.
         *
         * @since 1.5.0
         * @param array $args {
         *     Query arguments.
         *
         *     @type string|array $channel_id     YouTube channel ID(s).
         *     @type string       $sort           'recent' or 'popular'.
         *     @type int          $count          Number of videos.
         *     @type int          $offset         Offset for pagination.
         *     @type bool         $exclude_shorts Exclude Shorts.
         *     @type bool         $live_only      Only return live/upcoming.
         *     @type string       $live_status    Filter by live_status value.
         *     @type bool         $exclude_live   Exclude live/upcoming.
         * }
         */
        $args = apply_filters( 'sdawchfo_video_query_args', $args );

        $table  = esc_sql( SDAWCHFO_DB::videos_table() );
        $where  = '1=1';
        $params = array();

        if ( ! empty( $args['channel_id'] ) ) {
            if ( is_array( $args['channel_id'] ) ) {
                $placeholders = implode( ',', array_fill( 0, count( $args['channel_id'] ), '%s' ) );
                $where .= " AND channel_id IN ($placeholders)";
                $params = array_merge( $params, $args['channel_id'] );
            } else {
                $where .= ' AND channel_id = %s';
                $params[] = $args['channel_id'];
            }
        }

        if ( $args['exclude_shorts'] ) {
            $where .= ' AND is_short = 0';
        }

        if ( $args['live_only'] ) {
            $where .= " AND live_status IN ('live','upcoming')";
            // Exclude stale entries: upcoming more than 1h past its start time, live older than 24h.
            // A scheduled stream may go live a little after its time, so we keep it visible for a
            // 1-hour grace; a no-show (or a placeholder that never aired) then drops off, and if it
            // does start it is picked up as 'live' on the next poll. Uses COALESCE to fall back to
            // published_at when scheduled_at/actual_start_at is NULL.
            $where .= " AND NOT (live_status = 'upcoming' AND COALESCE(scheduled_at, published_at) < DATE_SUB(UTC_TIMESTAMP(), INTERVAL 1 HOUR))";
            $where .= " AND NOT (live_status = 'live' AND COALESCE(actual_start_at, published_at) < DATE_SUB(UTC_TIMESTAMP(), INTERVAL 24 HOUR))";
        } elseif ( ! empty( $args['live_status'] ) ) {
            $where .= ' AND live_status = %s';
            $params[] = $args['live_status'];
        } elseif ( $args['exclude_live'] ) {
            $where .= " AND live_status = 'none'";
        }

        // Exclude never-aired livestream placeholders — "ghost" rows YouTube refuses
        // to embed (Error 153 "player configuration error"). A pre-created live
        // broadcast that was never streamed to keeps a zero duration and, once its
        // scheduled time passes, expire_stale_live_statuses() demotes it to
        // live_status = 'none', so it looks like a normal recording and shows up as a
        // dead, unplayable card. A real recording always has a positive duration;
        // only currently live or upcoming streams legitimately have zero duration, and
        // those are surfaced through the live_only / live_status paths above (skipped
        // here). Applies to the default grid, feed, per-channel, "recordings"
        // (exclude_live) views, and their Load More pagination.
        if ( ! $args['live_only'] && empty( $args['live_status'] ) ) {
            $where .= " AND NOT ( live_status = 'none' AND ( duration IS NULL OR duration IN ('', '0', 'P0D', 'PT0S') ) )";
        }

        if ( $args['live_only'] ) {
            $orderby = "FIELD(live_status, 'live', 'upcoming') ASC, ABS(TIMESTAMPDIFF(SECOND, UTC_TIMESTAMP(), COALESCE(scheduled_at, actual_start_at, published_at))) ASC";
        } else {
            // Recent sort uses COALESCE(actual_start_at, published_at) so archived live broadcasts
            // sort by their airdate rather than their original schedule-creation date.
            $orderby = $args['sort'] === 'popular' ? 'view_count DESC' : 'COALESCE(actual_start_at, published_at) DESC';
        }

        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- $where/$orderby are built from hardcoded literals; user values use prepare() placeholders.
        $sql = "SELECT * FROM {$table} WHERE {$where} ORDER BY {$orderby} LIMIT %d OFFSET %d";
        $params[] = (int) $args['count'];
        $params[] = (int) $args['offset'];

        return $wpdb->get_results( $wpdb->prepare( $sql, $params ) );
        // phpcs:enable
    }

    /**
     * Get a combined feed from all (or selected) channels.
     */
    public static function get_combined_feed( $args = array() ) {
        $defaults = array(
            'channel_ids'    => array(),
            'sort'           => 'recent',
            'count'          => 24,
            'offset'         => 0,
            'exclude_shorts' => false,
            'live_only'      => false,
            'live_status'    => '',
            'exclude_live'   => false,
        );
        $args = wp_parse_args( $args, $defaults );

        $query_args = array(
            'sort'           => $args['sort'],
            'count'          => $args['count'],
            'offset'         => $args['offset'],
            'exclude_shorts' => $args['exclude_shorts'],
            'live_only'      => $args['live_only'],
            'live_status'    => $args['live_status'],
            'exclude_live'   => $args['exclude_live'],
        );

        if ( ! empty( $args['channel_ids'] ) ) {
            $query_args['channel_id'] = $args['channel_ids'];
        }

        return self::get_videos( $query_args );
    }

    /**
     * Purge cached videos for a channel that are no longer returned by the API.
     *
     * @param string $channel_id   YouTube channel ID.
     * @param array  $current_ids  Video IDs that are currently in the playlist.
     */
    public static function purge_stale_videos( $channel_id, $current_ids ) {
        if ( empty( $current_ids ) ) {
            // Playlist returned zero videos — all were removed or made private.
            $deleted = (int) self::delete_videos_by_channel( $channel_id );
            if ( $deleted > 0 ) {
                /**
                 * Fires when stale videos are removed from the local cache.
                 *
                 * @since 1.5.0
                 * @param string $channel_id YouTube channel ID.
                 * @param int    $deleted    Number of rows deleted.
                 * @param string $reason     'empty_playlist' when the playlist returned zero videos,
                 *                           'not_in_playlist' when only specific stale entries were removed.
                 */
                do_action( 'sdawchfo_stale_videos_purged', $channel_id, $deleted, 'empty_playlist' );
            }
            return;
        }
        global $wpdb;
        $table        = esc_sql( SDAWCHFO_DB::videos_table() );
        $placeholders = implode( ',', array_fill( 0, count( $current_ids ), '%s' ) );
        $params       = array_merge( array( $channel_id ), $current_ids );
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared
        $deleted = (int) $wpdb->query( $wpdb->prepare(
            "DELETE FROM {$table} WHERE channel_id = %s AND video_id NOT IN ($placeholders)",
            $params
        ) );
        // phpcs:enable
        if ( $deleted > 0 ) {
            /** This filter is documented in includes/class-video-manager.php */
            do_action( 'sdawchfo_stale_videos_purged', $channel_id, $deleted, 'not_in_playlist' );
        }
    }

    /**
     * Delete all videos for a channel.
     */
    public static function delete_videos_by_channel( $channel_id ) {
        global $wpdb;
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        return $wpdb->delete( SDAWCHFO_DB::videos_table(), array( 'channel_id' => $channel_id ) );
    }

    /**
     * Count videos for a channel.
     */
    public static function count_by_channel( $channel_id ) {
        global $wpdb;
        $table = esc_sql( SDAWCHFO_DB::videos_table() );
        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        return (int) $wpdb->get_var( $wpdb->prepare(
            "SELECT COUNT(*) FROM {$table} WHERE channel_id = %s",
            $channel_id
        ) );
        // phpcs:enable
    }

    /**
     * Count total cached videos.
     */
    public static function total_count() {
        global $wpdb;
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM %i", SDAWCHFO_DB::videos_table() ) );
    }

    /**
     * Get video IDs where live_status is 'live' or 'upcoming'.
     *
     * @return array Array of video_id strings.
     */
    public static function get_live_video_ids() {
        global $wpdb;
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        return $wpdb->get_col( $wpdb->prepare( "SELECT video_id FROM %i WHERE live_status IN ('live','upcoming')", SDAWCHFO_DB::videos_table() ) );
    }

    /**
     * Get video IDs published within the last 48 hours (to catch newly scheduled streams).
     *
     * @return array Array of video_id strings.
     */
    public static function get_recent_video_ids() {
        global $wpdb;
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        return $wpdb->get_col( $wpdb->prepare( "SELECT video_id FROM %i WHERE published_at >= DATE_SUB(UTC_TIMESTAMP(), INTERVAL 48 HOUR)", SDAWCHFO_DB::videos_table() ) );
    }

    /**
     * Expire stale live/upcoming statuses that the API failed to update.
     *
     * Upcoming streams whose start time is more than 1 hour in the past,
     * and live streams whose actual_start_at is more than 24 hours in the past,
     * are almost certainly finished or no-shows. Reset them to 'none' as a
     * safety net. A stream that starts within the grace flips to 'live' on the
     * next poll before this ever fires.
     *
     * @return int Number of rows updated.
     */
    public static function expire_stale_live_statuses() {
        global $wpdb;
        $table = SDAWCHFO_DB::videos_table();

        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        $affected = 0;

        // Upcoming streams that should have started more than 1 hour ago.
        $affected += (int) $wpdb->query( $wpdb->prepare(
            "UPDATE %i SET live_status = 'none', is_live = 0 WHERE live_status = 'upcoming' AND scheduled_at IS NOT NULL AND scheduled_at < DATE_SUB(UTC_TIMESTAMP(), INTERVAL 1 HOUR)",
            $table
        ) );

        // Upcoming streams with no scheduled_at — fall back to published_at (1 hour).
        $affected += (int) $wpdb->query( $wpdb->prepare(
            "UPDATE %i SET live_status = 'none', is_live = 0 WHERE live_status = 'upcoming' AND scheduled_at IS NULL AND published_at < DATE_SUB(UTC_TIMESTAMP(), INTERVAL 1 HOUR)",
            $table
        ) );

        // Live streams that started more than 24 hours ago.
        $affected += (int) $wpdb->query( $wpdb->prepare(
            "UPDATE %i SET live_status = 'none', is_live = 0 WHERE live_status = 'live' AND actual_start_at IS NOT NULL AND actual_start_at < DATE_SUB(UTC_TIMESTAMP(), INTERVAL 24 HOUR)",
            $table
        ) );

        // Live streams with no actual_start_at — fall back to published_at (24 hours).
        $affected += (int) $wpdb->query( $wpdb->prepare(
            "UPDATE %i SET live_status = 'none', is_live = 0 WHERE live_status = 'live' AND actual_start_at IS NULL AND published_at < DATE_SUB(UTC_TIMESTAMP(), INTERVAL 24 HOUR)",
            $table
        ) );
        // phpcs:enable

        return $affected;
    }

    /**
     * Count live + upcoming videos.
     *
     * @return int
     */
    public static function count_live() {
        global $wpdb;
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM %i WHERE live_status IN ('live','upcoming')", SDAWCHFO_DB::videos_table() ) );
    }
}
