<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SDAWCHFO_Cache {

    const CRON_HOOK      = 'sdawchfo_cron_refresh';
    const LIVE_CRON_HOOK = 'sdawchfo_cron_live_check';

    /**
     * One-off continuation of a refresh run that had more channels due than one
     * run handles (1.5.17). A hook of its own on purpose: clear_cron() and
     * reschedule_cron() only ever touch the NEXT event of CRON_HOOK, so a second
     * event on that hook could be left behind on deactivation or turn into a
     * duplicate schedule when the interval setting changes.
     */
    const FOLLOWUP_HOOK = 'sdawchfo_cron_refresh_followup';

    /** Channels refreshed per cron run — keeps a run inside PHP's time limit. */
    const REFRESH_BATCH = 3;

    /**
     * How long a channel whose refresh failed is left alone by cron — the short
     * pause, for failures that may be over soon (quota, network). A channel that
     * itself is the problem gets a longer one, see failure_backoff_seconds().
     */
    const FAILURE_BACKOFF = 1800;

    const BACKOFF_TRANSIENT = 'sdawchfo_refresh_backoff';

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
        wp_clear_scheduled_hook( self::FOLLOWUP_HOOK );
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
     * Age in minutes after which a cron run refreshes a channel.
     *
     * The run itself happens once per refresh interval, so "older than the
     * interval" is the wrong test: last_fetch is written when a fetch ENDS, a few
     * seconds after the run that did it began, and WP-Cron runs start late by a
     * varying amount. At the next run the channel was therefore often a few
     * seconds short of a full interval old, was skipped, and waited a whole extra
     * interval — a 6-hour setting behaved like 10–12 hours (1.5.17).
     * Half the interval keeps the intended rhythm (one refresh per run) while
     * tolerating runs that start up to half an interval late, and still skips a
     * channel that was refreshed by hand shortly before the run.
     *
     * @since 1.5.17
     * @param int $interval_hours The "refresh interval" setting.
     * @return int Minutes.
     */
    public static function due_after_minutes( $interval_hours ) {
        $interval_hours = max( 1, (int) $interval_hours );
        return max( 30, (int) floor( $interval_hours * 60 / 2 ) );
    }

    /**
     * Channel IDs cron leaves alone for now because their last refresh failed.
     *
     * A failed refresh does not move last_fetch, so the channel stays the oldest
     * in the queue. Without this, three broken channels (deleted on YouTube,
     * made private…) filled every run and no other channel was ever refreshed
     * again (1.5.17). Manual refreshes are not affected.
     *
     * @return array<string,int> yt_channel_id => unix time the back-off ends.
     */
    private static function get_backoff() {
        $backoff = get_transient( self::BACKOFF_TRANSIENT );
        if ( ! is_array( $backoff ) ) {
            return array();
        }
        $now = time();
        foreach ( $backoff as $channel_id => $until ) {
            if ( (int) $until <= $now ) {
                unset( $backoff[ $channel_id ] );
            }
        }
        return $backoff;
    }

    /**
     * Is this failure about the one channel (deleted, terminated or made private
     * on YouTube, no uploads playlist), as opposed to something that hits every
     * channel alike (quota used up, key rejected, network down)?
     *
     * @since 1.6.2
     * @param mixed $error The WP_Error a refresh returned.
     * @return bool
     */
    public static function is_channel_error( $error ) {
        if ( ! is_wp_error( $error ) ) {
            return false;
        }
        $codes = array(
            'sdawchfo_not_found',
            'sdawchfo_no_playlist',
            'sdawchfo_no_video_details',
            'sdawchfo_api_error_playlistNotFound',
            'sdawchfo_api_error_channelNotFound',
            'sdawchfo_api_error_videoNotFound',
            'sdawchfo_api_error_notFound',
        );
        if ( in_array( $error->get_error_code(), $codes, true ) ) {
            return true;
        }
        $data = $error->get_error_data();
        return is_array( $data ) && isset( $data['status'] ) && 404 === (int) $data['status'];
    }

    /**
     * How long cron leaves a channel alone after this failure.
     *
     * The short pause (30 minutes) is always over before the next regular run —
     * the shortest refresh interval is one hour. That is right for a failure that
     * may have passed by then, but a channel that is itself broken came back as
     * the oldest in the queue at every run: three of them filled every batch and
     * no other channel was refreshed again (the 1.5.17 back-off did not prevent
     * this; audit 2026-12-05, B1). Such a channel now sits out two regular runs
     * and is tried again at every third. A manual Refresh is not affected.
     *
     * @since 1.6.2
     * @param mixed $error          The WP_Error the refresh returned.
     * @param int   $interval_hours The "refresh interval" setting.
     * @return int Seconds.
     */
    public static function failure_backoff_seconds( $error, $interval_hours ) {
        if ( ! self::is_channel_error( $error ) ) {
            return self::FAILURE_BACKOFF;
        }
        $interval_hours = max( 1, (int) $interval_hours );
        return max( self::FAILURE_BACKOFF, (int) ( 2.5 * $interval_hours * HOUR_IN_SECONDS ) );
    }

    /**
     * Record the outcome of a refresh for the cron back-off list.
     *
     * @param string $yt_channel_id YouTube channel ID.
     * @param bool   $failed        Whether the refresh failed.
     * @param int    $seconds       How long to leave the channel alone after a failure.
     */
    private static function note_refresh_outcome( $yt_channel_id, $failed, $seconds = self::FAILURE_BACKOFF ) {
        $backoff = self::get_backoff();
        $known   = isset( $backoff[ $yt_channel_id ] );
        if ( $failed ) {
            $backoff[ $yt_channel_id ] = time() + max( 60, (int) $seconds );
        } elseif ( $known ) {
            unset( $backoff[ $yt_channel_id ] );
        } else {
            return; // Nothing to change — skip the write.
        }
        if ( empty( $backoff ) ) {
            delete_transient( self::BACKOFF_TRANSIENT );
        } else {
            // Keep the list until its longest pause is over (plus a margin).
            set_transient( self::BACKOFF_TRANSIENT, $backoff, max( $backoff ) - time() + HOUR_IN_SECONDS );
        }
    }

    /**
     * Cron callback: refresh due channels.
     * Handles REFRESH_BATCH channels per run; when more are due it books one
     * follow-up run a minute later instead of making them wait a whole interval.
     */
    public static function cron_refresh() {
        global $wpdb;

        $interval_hours = (int) get_option( 'sdawchfo_cache_interval', 6 );
        $cache_table    = esc_sql( SDAWCHFO_DB::cache_meta_table() );
        $due_minutes    = self::due_after_minutes( $interval_hours );
        $skip_ids       = array_map( 'strval', array_keys( self::get_backoff() ) );

        // One row more than a batch, to learn whether anything is left for a
        // follow-up — plus one per backed-off channel. Those are dropped in PHP
        // below rather than with a generated NOT IN (…) list (1.5.18): the list
        // is tiny, and a query with two fixed placeholders needs no dynamically
        // built SQL at all. Backed-off channels are the oldest, so they sort
        // first; asking for that many extra rows guarantees a full batch of
        // healthy channels still comes back.
        $limit = self::REFRESH_BATCH + 1 + count( $skip_ids );

        // phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- table name comes from SDAWCHFO_DB and is passed through esc_sql() above.
        $stale_channels = $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM {$cache_table}
             WHERE last_fetch IS NULL
                OR last_fetch < DATE_SUB(UTC_TIMESTAMP(), INTERVAL %d MINUTE)
             ORDER BY last_fetch ASC
             LIMIT %d",
            $due_minutes,
            $limit
        ) );
        // phpcs:enable

        if ( ! empty( $skip_ids ) && ! empty( $stale_channels ) ) {
            $stale_channels = array_values( array_filter(
                $stale_channels,
                static function ( $channel_meta ) use ( $skip_ids ) {
                    return ! in_array( (string) $channel_meta->channel_id, $skip_ids, true );
                }
            ) );
        }

        if ( empty( $stale_channels ) ) {
            return; // All channels are fresh (or every due channel is backed off).
        }

        $more_waiting   = count( $stale_channels ) > self::REFRESH_BATCH;
        $stale_channels = array_slice( $stale_channels, 0, self::REFRESH_BATCH );

        $site_wide_failure = false;
        foreach ( $stale_channels as $channel_meta ) {
            self::maybe_refresh_channel_info( $channel_meta->channel_id );
            $result = self::refresh_channel( $channel_meta->channel_id );
            if ( is_wp_error( $result ) && ! self::is_channel_error( $result ) ) {
                $site_wide_failure = true;
            }
        }

        // Stop when YouTube rejects everything (quota used up, key revoked,
        // network down): a chain of follow-ups would just repeat the failing
        // calls every minute. A channel that failed on its own account does not
        // stop the chain (1.6.2) — until now a batch of three broken channels
        // meant "nothing succeeded", no follow-up, and the healthy channels
        // behind them were never reached.
        if ( $more_waiting && ! $site_wide_failure && ! wp_next_scheduled( self::FOLLOWUP_HOOK ) ) {
            wp_schedule_single_event( time() + MINUTE_IN_SECONDS, self::FOLLOWUP_HOOK );
        }
    }

    /**
     * Refresh a channel's title, avatar and subscriber count once a day from the
     * scheduled path (1.6.0). Until now only a manual Refresh did this, so on
     * sites nobody touched these stayed as they were the day the channel was added.
     * Costs 1 quota unit per channel per day.
     *
     * @since 1.6.0
     * @param string $yt_channel_id YouTube channel ID.
     */
    private static function maybe_refresh_channel_info( $yt_channel_id ) {
        $channel = SDAWCHFO_Channel_Manager::get_channel_by_yt_id( $yt_channel_id );
        if ( ! $channel || empty( $channel->id ) ) {
            return;
        }
        $updated = isset( $channel->updated_at ) ? strtotime( $channel->updated_at . ' UTC' ) : 0;
        if ( $updated && $updated > time() - 24 * HOUR_IN_SECONDS ) {
            return;
        }
        SDAWCHFO_Channel_Manager::refresh_channel_info( $channel->id );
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
            self::note_refresh_outcome(
                $yt_channel_id,
                true,
                self::failure_backoff_seconds( $result, (int) get_option( 'sdawchfo_cache_interval', 6 ) )
            );

            /**
             * Fires when a channel refresh fails. The cached videos are untouched.
             *
             * @since 1.6.0
             * @param string   $yt_channel_id The YouTube channel ID.
             * @param object   $channel       The channel row from the DB.
             * @param WP_Error $error         What went wrong (code like sdawchfo_api_error_quotaExceeded).
             */
            do_action( 'sdawchfo_refresh_channel_failed', $yt_channel_id, $channel, $result );
            return $result;
        }
        self::note_refresh_outcome( $yt_channel_id, false );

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
        } elseif ( 'ok' === $status ) {
            $data['error_message'] = '';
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

        // Most authoritative first: live > playlist (new schedules) > rss > recent.
        $video_ids = array_values( array_unique( array_merge( $live_ids, $playlist_ids, $rss_ids, $recent_ids ) ) );
        if ( empty( $video_ids ) ) {
            return;
        }

        // Videos that are stored, not live and older than two days cannot change
        // state any more — leave them out before asking YouTube (1.6.0). The RSS
        // feeds are mostly such videos, and with the old fixed cap of 50 IDs the
        // feeds of the 4th channel onwards were silently thrown away every tick,
        // so their new broadcasts were only noticed at the next full refresh.
        // What remains is sent in chunks of 50 (1 quota unit each), capped at 150.
        $settled   = SDAWCHFO_Video_Manager::get_settled_video_ids( $video_ids );
        $video_ids = array_values( array_diff( $video_ids, $settled ) );
        if ( empty( $video_ids ) ) {
            return;
        }
        $video_ids = array_slice( $video_ids, 0, 150 );

        $videos = SDAWCHFO_API::get_video_details( $video_ids );
        if ( is_wp_error( $videos ) ) {
            return;
        }

        $changed      = false;
        $new_by_chan  = array();
        foreach ( $videos as $video ) {
            $row_changed  = false;
            $row_inserted = false;
            if ( SDAWCHFO_Video_Manager::upsert_video( $video, $row_changed, $row_inserted ) ) {
                if ( $row_changed ) {
                    $changed = true;
                }
                if ( $row_inserted && ! empty( $video['channel_id'] ) ) {
                    $new_by_chan[ $video['channel_id'] ][] = $video['video_id'];
                }
            }
        }

        // A video first seen by the live check has no authoritative Shorts flag
        // yet (that comes from the channel's Shorts playlist during a full
        // refresh). Look it up now for the channels concerned — 1 unit each, and
        // only on the rare tick that discovers something new (1.6.0). Before, a
        // new upload of 3 minutes or less wore a "Short" badge until the next
        // scheduled refresh, hours later.
        foreach ( $new_by_chan as $yt_channel_id => $new_ids ) {
            $channel = SDAWCHFO_Channel_Manager::get_channel_by_yt_id( $yt_channel_id );
            if ( ! $channel || empty( $channel->uploads_playlist_id ) ) {
                continue;
            }
            $shorts = SDAWCHFO_API::get_shorts_video_ids( $channel->uploads_playlist_id, 50 );
            if ( ! is_wp_error( $shorts ) ) {
                SDAWCHFO_Video_Manager::mark_shorts( $new_ids, $shorts );
            }
        }

        if ( $changed ) {
            self::clear_transients();
        }
    }

    /**
     * Invalidate the rendering caches: every shortcode-output transient and the
     * inline-CSS transient.
     *
     * Since 1.6.0 the shortcode transients are not deleted but outdated: their
     * keys include a version stamp (see cache_version()) and bumping it makes
     * every existing entry unreachable. Deleting rows from wp_options with LIKE
     * did nothing on sites with a persistent object cache (Redis, Memcached),
     * where transients do not live in that table — settings changes and new
     * videos stayed invisible there for up to five minutes. The stale entries
     * expire by themselves within their 60–300 s lifetime.
     *
     * Deliberately does NOT touch the RSS feed cache (`sdawchfo_rss_*`) or the
     * live-check throttle marker (`sdawchfo_last_live_check`) — those are
     * independent of rendered HTML.
     */
    public static function clear_transients() {
        update_option( 'sdawchfo_cache_ver', (string) time() . '.' . wp_rand( 100, 999 ), true );
        delete_transient( 'sdawchfo_inline_css' );
    }

    /**
     * The current version stamp for rendered-output cache keys.
     *
     * @since 1.6.0
     * @return string
     */
    public static function cache_version() {
        return (string) get_option( 'sdawchfo_cache_ver', '0' );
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
add_action( SDAWCHFO_Cache::FOLLOWUP_HOOK, array( 'SDAWCHFO_Cache', 'cron_refresh' ) );
add_action( SDAWCHFO_Cache::LIVE_CRON_HOOK, array( 'SDAWCHFO_Cache', 'cron_live_check' ) );
add_filter( 'cron_schedules', array( 'SDAWCHFO_Cache', 'cron_schedules' ) );
