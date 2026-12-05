<?php
/**
 * Single video card partial.
 *
 * @var array $data {
 *     @type object $video         Video row from DB.
 *     @type array  $atts          Display attributes.
 *     @type string $thumb_quality Thumbnail quality setting.
 *     @type array  $channels_map  Channel ID => channel object.
 * }
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer

$video         = $data['video'];
$atts          = isset( $data['atts'] ) ? $data['atts'] : array();
$thumb_quality = isset( $data['thumb_quality'] ) ? $data['thumb_quality'] : get_option( 'sdawchfo_thumbnail_quality', 'high' );
$channels_map  = isset( $data['channels_map'] ) ? $data['channels_map'] : array();
$eager         = ! empty( $data['eager'] );

$player    = isset( $atts['player'] ) ? $atts['player'] : 'lightbox';
$show_stats    = isset( $atts['show_stats'] ) ? $atts['show_stats'] : true;
$show_duration = isset( $atts['show_duration'] ) ? $atts['show_duration'] : true;
$show_channel  = isset( $atts['show_channel'] ) ? $atts['show_channel'] : false;
$show_description = isset( $atts['show_description'] ) ? $atts['show_description'] : false;

// Pick thumbnail based on quality setting.
$thumb = $video->thumbnail_high;
if ( $thumb_quality === 'maxres' && ! empty( $video->thumbnail_maxres ) ) {
    $thumb = $video->thumbnail_maxres;
} elseif ( $thumb_quality === 'medium' ) {
    $thumb = $video->thumbnail_medium;
}

/**
 * Filter the thumbnail URL for a single video card.
 *
 * Lets other code rewrite thumbnail URLs — for example to serve them from
 * a CDN, a local sideload, or an image proxy. Return the original $thumb
 * unchanged to keep default behavior.
 *
 * @since 1.5.0
 * @param string $thumb         The thumbnail URL about to be rendered.
 * @param object $video         The video row from the DB.
 * @param string $thumb_quality The configured thumbnail quality ('medium', 'high', 'maxres').
 */
$thumb = apply_filters( 'sdawchfo_thumbnail_url', $thumb, $video, $thumb_quality );

// Responsive candidates for the browser to pick from (1.6.0). YouTube's sizes:
// medium 320px, high 480px, maxres 1280px; the "maxres" column may hold the
// 640px "standard" fallback instead, recognisable by its file name.
$thumb_srcset = array();
if ( ! empty( $video->thumbnail_medium ) ) {
    $thumb_srcset[] = esc_url( $video->thumbnail_medium ) . ' 320w';
}
if ( ! empty( $video->thumbnail_high ) ) {
    $thumb_srcset[] = esc_url( $video->thumbnail_high ) . ' 480w';
}
if ( ! empty( $video->thumbnail_maxres ) ) {
    $thumb_srcset[] = esc_url( $video->thumbnail_maxres ) . ( false !== strpos( $video->thumbnail_maxres, 'maxresdefault' ) ? ' 1280w' : ' 640w' );
}
// Only offer the candidates when the filter did not swap the image for something else.
if ( $thumb !== $video->thumbnail_high && $thumb !== $video->thumbnail_medium && $thumb !== $video->thumbnail_maxres ) {
    $thumb_srcset = array();
}

$youtube_url = 'https://www.youtube.com/watch?v=' . esc_attr( $video->video_id );
$is_lightbox = $player === 'lightbox';
$is_inline   = $player === 'inline';
$is_auto     = $player === 'auto';
?>
<?php
$card_live_status = isset( $video->live_status ) ? $video->live_status : 'none';

/**
 * Filter the CSS classes applied to a single video card wrapper.
 *
 * Useful for theme styling, A/B test buckets, or marking cards from
 * specific channels. Always include the default 'sdawchfo-video-card'
 * class — removing it will break plugin styles.
 *
 * @since 1.5.0
 * @param array  $card_classes Array of CSS classes (default: ['sdawchfo-video-card']).
 * @param object $video        The video row from the DB.
 */
$card_classes = apply_filters( 'sdawchfo_video_card_classes', array( 'sdawchfo-video-card' ), $video );
?>
<div class="<?php echo esc_attr( implode( ' ', (array) $card_classes ) ); ?>" data-video-id="<?php echo esc_attr( $video->video_id ); ?>"<?php if ( in_array( $card_live_status, array( 'live', 'upcoming' ), true ) ) echo ' data-live-status="' . esc_attr( $card_live_status ) . '"'; ?>>
    <div class="sdawchfo-thumbnail-wrap">
        <?php
        // The play links point at the real YouTube watch page (1.6.0): the script
        // intercepts a plain click as before, while Ctrl/Cmd-click, middle-click,
        // "open in new tab" and a page without JavaScript all still reach the video.
        if ( $is_auto ) : ?>
            <a href="<?php echo esc_url( $youtube_url ); ?>" class="sdawchfo-auto-trigger" data-video-id="<?php echo esc_attr( $video->video_id ); ?>"
               data-title="<?php echo esc_attr( $video->title ); ?>">
        <?php elseif ( $is_lightbox ) : ?>
            <a href="<?php echo esc_url( $youtube_url ); ?>" class="sdawchfo-lightbox-trigger" data-video-id="<?php echo esc_attr( $video->video_id ); ?>"
               data-title="<?php echo esc_attr( $video->title ); ?>">
        <?php elseif ( $is_inline ) : ?>
            <a href="<?php echo esc_url( $youtube_url ); ?>" class="sdawchfo-inline-trigger" data-video-id="<?php echo esc_attr( $video->video_id ); ?>"
               data-title="<?php echo esc_attr( $video->title ); ?>">
        <?php else : ?>
            <a href="<?php echo esc_url( $youtube_url ); ?>" target="_blank" rel="noopener noreferrer">
        <?php endif; ?>
                <?php
                // Native lazy loading replaces the script-driven data-src swap (1.6.0):
                // thumbnails now show without JavaScript and in the block editor preview.
                ?>
                <img class="sdawchfo-thumbnail"
                     src="<?php echo esc_url( $thumb ); ?>"
                     <?php if ( ! empty( $thumb_srcset ) ) : ?>
                     srcset="<?php echo esc_attr( implode( ', ', $thumb_srcset ) ); ?>"
                     sizes="(max-width: 480px) 100vw, (max-width: 768px) 50vw, 33vw"
                     <?php endif; ?>
                     width="480" height="360"
                     loading="<?php echo esc_attr( $eager ? 'eager' : 'lazy' ); ?>"
                     decoding="async"
                     <?php if ( $eager ) : ?>fetchpriority="high"<?php endif; ?>
                     alt="<?php echo esc_attr( $video->title ); ?>" />
                <span class="sdawchfo-play-btn" aria-label="<?php echo esc_attr( sdawchfo_label( 'play_video' ) ); ?>">
                    <svg viewBox="0 0 24 24" fill="none"><polygon points="9.5,7 9.5,17 17,12" fill="#fff"/></svg>
                </span>
            </a>

        <?php
        // Secondary actions at the top right of the thumbnail (1.6.2): an icon
        // that grows into its label on hover or keyboard focus. "Watch in
        // lightbox" where the big button plays in the card; the YouTube mark only
        // on cards without the line under the title, which otherwise carries the
        // link to YouTube in words. One button means a click cannot land on the
        // wrong one.
        $has_expand_action = ( $is_inline || $is_auto );
        if ( $has_expand_action || ! $show_stats ) :
        ?>
        <div class="sdawchfo-card-actions">
            <?php if ( $is_inline || $is_auto ) : ?>
                <button type="button" class="sdawchfo-card-action sdawchfo-expand-btn sdawchfo-lightbox-trigger"
                        data-video-id="<?php echo esc_attr( $video->video_id ); ?>"
                        data-title="<?php echo esc_attr( $video->title ); ?>"
                        aria-label="<?php echo esc_attr( sdawchfo_label( 'watch_lightbox' ) ); ?>">
                    <span class="sdawchfo-card-action-label" aria-hidden="true"><?php echo esc_html( sdawchfo_label( 'watch_lightbox' ) ); ?></span>
                    <span class="sdawchfo-card-action-icon">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
                    </span>
                </button>
            <?php endif; ?>
            <?php if ( ! $show_stats ) : ?>
            <a href="<?php echo esc_url( $youtube_url ); ?>" class="sdawchfo-card-action sdawchfo-yt-link"
               target="_blank" rel="noopener noreferrer"
               aria-label="<?php echo esc_attr( sdawchfo_label( 'watch_on_yt' ) ); ?>">
                <span class="sdawchfo-card-action-label" aria-hidden="true"><?php echo esc_html( sdawchfo_label( 'watch_on_yt' ) ); ?></span>
                <span class="sdawchfo-card-action-icon">
                    <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><rect class="sdawchfo-yt-mark-bg" x="8" y="8" width="8" height="8"/><path class="sdawchfo-yt-mark" d="M21.58 7.19c-.23-.86-.91-1.54-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.81.42c-.86.23-1.54.91-1.77 1.77C2 8.75 2 12 2 12s0 3.25.42 4.81c.23.86.91 1.54 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.81-.42c.86-.23 1.54-.91 1.77-1.77C22 15.25 22 12 22 12s0-3.25-.42-4.81zM10 15V9l5.2 3L10 15z"/></svg>
                </span>
            </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php
        $live_status = isset( $video->live_status ) ? $video->live_status : 'none';
        $is_live_or_upcoming = in_array( $live_status, array( 'live', 'upcoming' ), true );
        ?>

        <?php if ( $show_duration && ! empty( $video->duration ) && ! $is_live_or_upcoming ) : ?>
            <span class="sdawchfo-duration"><?php echo esc_html( SDAWCHFO_API::format_duration( $video->duration ) ); ?></span>
        <?php endif; ?>

        <?php if ( $live_status === 'live' ) : ?>
            <span class="sdawchfo-live-badge">
                <?php echo esc_html( sdawchfo_label( 'live' ) ); ?>
                <?php if ( ! empty( $video->concurrent_viewers ) && (int) $video->concurrent_viewers > 0 ) :
                    $viewer_count = sdawchfo_format_count( (int) $video->concurrent_viewers );
                    $viewer_label = sdawchfo_label( 'watching_now' );
                    if ( strpos( $viewer_label, '{count}' ) !== false ) {
                        $viewer_aria = str_replace( '{count}', $viewer_count, $viewer_label );
                    } else {
                        $viewer_aria = $viewer_count . ' ' . $viewer_label;
                    }
                ?>
                    <span class="sdawchfo-live-viewers" role="img" aria-label="<?php echo esc_attr( $viewer_aria ); ?>" title="<?php echo esc_attr( $viewer_aria ); ?>">
                        <span class="sdawchfo-live-viewers-sep" aria-hidden="true">&middot;</span>
                        <svg class="sdawchfo-live-viewers-icon" aria-hidden="true" focusable="false" viewBox="0 0 20 20" fill="currentColor"><path d="M10 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/><path fill-rule="evenodd" d="M.664 10.59a1.65 1.65 0 0 1 0-1.18l.07-.181a10.75 10.75 0 0 1 18.532 0l.07.181a1.65 1.65 0 0 1 0 1.18l-.07.181a10.75 10.75 0 0 1-18.532 0l-.07-.181ZM14 10a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" clip-rule="evenodd"/></svg>
                        <span class="sdawchfo-live-viewers-count"><?php echo esc_html( $viewer_count ); ?></span>
                    </span>
                <?php endif; ?>
            </span>
        <?php elseif ( $live_status === 'upcoming' ) : ?>
            <span class="sdawchfo-upcoming-badge"><?php
                $upcoming_icon = sdawchfo_style( 'upcoming_icon' );
                // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Hardcoded SVG markup, no dynamic values.
                switch ( $upcoming_icon ) {
                    case 'signal':
                        echo '<svg class="sdawchfo-upcoming-icon" width="14" height="14" viewBox="0 0 16 16" fill="currentColor"><path d="M3.05 3.05a7 7 0 0 1 9.9 0l-.7.7a6 6 0 0 0-8.49 0l-.7-.7Zm2.12 2.12a4 4 0 0 1 5.66 0l-.7.71a3 3 0 0 0-4.24 0l-.72-.71ZM8 7a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z"/></svg>';
                        break;
                    case 'clock':
                        echo '<svg class="sdawchfo-upcoming-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="8" r="6"/><path d="M8 4.5V8l2.5 1.5"/></svg>';
                        break;
                    case 'calendar':
                        echo '<svg class="sdawchfo-upcoming-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="12" height="11" rx="1.5"/><path d="M2 6.5h12"/><path d="M5.5 1.5v3"/><path d="M10.5 1.5v3"/></svg>';
                        break;
                    case 'bell':
                        echo '<svg class="sdawchfo-upcoming-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 13a2 2 0 0 0 4 0"/><path d="M4 7a4 4 0 0 1 8 0c0 2.5 1 4 1.5 4.5H2.5C3 11 4 9.5 4 7Z"/></svg>';
                        break;
                    case 'play':
                        echo '<svg class="sdawchfo-upcoming-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="8" r="6"/><path d="M6.5 5.5l4 2.5-4 2.5z" fill="currentColor" stroke="none"/></svg>';
                        break;
                }
                // phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
            ?><?php echo esc_html( sdawchfo_label( 'upcoming' ) ); ?></span>
        <?php elseif ( $video->is_live ) : ?>
            <span class="sdawchfo-live-badge"><?php echo esc_html( sdawchfo_label( 'live' ) ); ?></span>
        <?php endif; ?>

        <?php if ( $video->is_short && ! $is_live_or_upcoming ) : ?>
            <span class="sdawchfo-short-badge"><?php echo esc_html( sdawchfo_label( 'short' ) ); ?></span>
        <?php endif; ?>
    </div>

    <div class="sdawchfo-video-info">
        <?php if ( $show_channel ) :
            $channel_row = isset( $channels_map[ $video->channel_id ] ) ? $channels_map[ $video->channel_id ] : SDAWCHFO_Channel_Manager::get_channel_by_yt_id( $video->channel_id );
            if ( $channel_row ) :
        ?>
            <div class="sdawchfo-video-channel">
                <?php if ( ! empty( $channel_row->avatar_url ) ) : ?>
                    <img src="<?php echo esc_url( $channel_row->avatar_url ); ?>"
                         alt="" class="sdawchfo-video-channel-avatar" width="20" height="20" />
                <?php endif; ?>
                <span><?php echo esc_html( $channel_row->custom_label ?: $channel_row->title ); ?></span>
            </div>
        <?php endif; endif; ?>

        <div class="sdawchfo-video-info-text">
            <h3 class="sdawchfo-video-title">
                <?php if ( $is_lightbox || $is_inline || $is_auto ) : ?>
                    <a href="<?php echo esc_url( $youtube_url ); ?>" class="sdawchfo-lightbox-trigger" data-video-id="<?php echo esc_attr( $video->video_id ); ?>"
                       data-title="<?php echo esc_attr( $video->title ); ?>">
                        <?php echo esc_html( $video->title ); ?>
                    </a>
                <?php else : ?>
                    <a href="<?php echo esc_url( $youtube_url ); ?>" target="_blank" rel="noopener noreferrer">
                        <?php echo esc_html( $video->title ); ?>
                    </a>
                <?php endif; ?>
            </h3>

            <?php if ( $show_channel && isset( $channel_row ) && $channel_row ) : ?>
                <div class="sdawchfo-video-channel-name"><?php echo esc_html( $channel_row->custom_label ?: $channel_row->title ); ?></div>
            <?php endif; ?>

            <?php if ( $show_stats ) : ?>
                <div class="sdawchfo-video-meta sdawchfo-has-yt">
                    <?php
                    // For an upcoming stream, only show a countdown while its scheduled
                    // start time is still in the future. Once that time has passed (or
                    // no time was set), show a neutral "Starting soon" instead of a
                    // negative countdown or a misleading publish date.
                    $upcoming_sched_ts = ( 'upcoming' === $live_status && ! empty( $video->scheduled_at ) )
                        ? strtotime( $video->scheduled_at . ' UTC' )
                        : 0;
                    ?>
                    <?php if ( 'upcoming' === $live_status && $upcoming_sched_ts > time() ) : ?>
                        <span class="sdawchfo-scheduled-time" data-sdawchfo-clock="starts" data-sdawchfo-ts="<?php echo esc_attr( (int) $upcoming_sched_ts ); ?>" data-sdawchfo-tpl="<?php echo esc_attr( sdawchfo_clock_template( sdawchfo_label( 'starts_in' ) ) ); ?>" data-sdawchfo-soon="<?php echo esc_attr( sdawchfo_label( 'starting_soon' ) ); ?>"><?php
                            // DB stores Y-m-d H:i:s in UTC; tag the string so strtotime() does not interpret it as server-local.
                            $diff  = sdawchfo_time_span( $upcoming_sched_ts - time(), true );
                            $label = sdawchfo_label( 'starts_in' );
                            if ( strpos( $label, '{time}' ) !== false || strpos( $label, '%s' ) !== false ) {
                                echo esc_html( str_replace( array( '{time}', '%s' ), $diff, $label ) );
                            } else {
                                echo esc_html( $label . ' ' . $diff );
                            }
                        ?></span>
                    <?php elseif ( 'upcoming' === $live_status ) : ?>
                        <span class="sdawchfo-scheduled-time" data-sdawchfo-ts="<?php echo esc_attr( (int) $upcoming_sched_ts ); ?>"><?php echo esc_html( sdawchfo_label( 'starting_soon' ) ); ?></span>
                    <?php elseif ( $live_status === 'live' && ! empty( $video->actual_start_at ) ) : ?>
                        <span class="sdawchfo-live-since" data-sdawchfo-clock="live" data-sdawchfo-ts="<?php echo esc_attr( (int) strtotime( $video->actual_start_at . ' UTC' ) ); ?>" data-sdawchfo-tpl="<?php echo esc_attr( sdawchfo_clock_template( sdawchfo_label( 'live_for' ) ) ); ?>"><?php
                            $diff  = sdawchfo_time_span( time() - strtotime( $video->actual_start_at . ' UTC' ), false );
                            $label = sdawchfo_label( 'live_for' );
                            if ( strpos( $label, '{time}' ) !== false || strpos( $label, '%s' ) !== false ) {
                                echo esc_html( str_replace( array( '{time}', '%s' ), $diff, $label ) );
                            } else {
                                echo esc_html( $label . ' ' . $diff );
                            }
                        ?></span>
                    <?php else : ?>
                        <?php if ( $video->view_count > 0 ) : ?>
                            <span class="sdawchfo-views"><?php echo esc_html( sdawchfo_format_count( $video->view_count ) ); ?> <?php echo esc_html( sdawchfo_label( 'views' ) ); ?></span>
                        <?php endif; ?>
                        <?php
                        // For archived live broadcasts, YouTube's publishedAt is the time the broadcast
                        // was *scheduled*, not when it aired. Prefer actual_start_at when present.
                        $display_date = ! empty( $video->actual_start_at ) ? $video->actual_start_at : $video->published_at;
                        /**
                         * Filter the timestamp used for the "X ago" label on a video card.
                         *
                         * @since 1.5.3
                         * @param string|null $display_date Y-m-d H:i:s UTC, or null.
                         * @param object      $video        The video row from the DB.
                         */
                        $display_date = apply_filters( 'sdawchfo_video_display_date', $display_date, $video );
                        $display_ts   = $display_date ? strtotime( $display_date . ' UTC' ) : false;
                        ?>
                        <?php if ( $display_ts ) : ?>
                            <span class="sdawchfo-date"><?php echo esc_html( human_time_diff( $display_ts, time() ) ); ?> <?php echo esc_html( sdawchfo_label( 'ago' ) ); ?></span>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php // The way to YouTube in words: a touch screen has no hover to reveal the icon's label (1.6.2). ?>
                    <span class="sdawchfo-meta-yt"><a href="<?php echo esc_url( $youtube_url ); ?>" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M21.58 7.19c-.23-.86-.91-1.54-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.81.42c-.86.23-1.54.91-1.77 1.77C2 8.75 2 12 2 12s0 3.25.42 4.81c.23.86.91 1.54 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.81-.42c.86-.23 1.54-.91 1.77-1.77C22 15.25 22 12 22 12s0-3.25-.42-4.81zM10 15V9l5.2 3L10 15z"/></svg><?php echo esc_html( sdawchfo_label( 'watch_on_yt' ) ); ?></a></span>
                </div>
            <?php endif; ?>

            <?php if ( $show_description && ! empty( $video->description ) ) : ?>
                <p class="sdawchfo-video-desc"><?php echo esc_html( wp_trim_words( $video->description, 20 ) ); ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>
