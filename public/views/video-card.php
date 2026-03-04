<?php
/**
 * Single video card partial.
 *
 * @var object $video         Video row from DB.
 * @var array  $atts          Display attributes.
 * @var string $thumb_quality Thumbnail quality setting.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$player    = isset( $atts['player'] ) ? $atts['player'] : 'lightbox';
$show_stats    = isset( $atts['show_stats'] ) ? $atts['show_stats'] : true;
$show_duration = isset( $atts['show_duration'] ) ? $atts['show_duration'] : true;
$show_channel  = isset( $atts['show_channel'] ) ? $atts['show_channel'] : false;
$show_description = isset( $atts['show_description'] ) ? $atts['show_description'] : false;

// Pick thumbnail based on quality setting.
$thumb_quality = isset( $thumb_quality ) ? $thumb_quality : get_option( 'ytc_thumbnail_quality', 'high' );
$thumb = $video->thumbnail_high;
if ( $thumb_quality === 'maxres' && ! empty( $video->thumbnail_maxres ) ) {
    $thumb = $video->thumbnail_maxres;
} elseif ( $thumb_quality === 'medium' ) {
    $thumb = $video->thumbnail_medium;
}

$youtube_url = 'https://www.youtube.com/watch?v=' . esc_attr( $video->video_id );
$is_lightbox = $player === 'lightbox';
$is_inline   = $player === 'inline';
$is_auto     = $player === 'auto';
?>
<div class="ytc-video-card" data-video-id="<?php echo esc_attr( $video->video_id ); ?>">
    <div class="ytc-thumbnail-wrap">
        <?php if ( $is_auto ) : ?>
            <a href="#" class="ytc-auto-trigger" data-video-id="<?php echo esc_attr( $video->video_id ); ?>"
               data-title="<?php echo esc_attr( $video->title ); ?>">
        <?php elseif ( $is_lightbox ) : ?>
            <a href="#" class="ytc-lightbox-trigger" data-video-id="<?php echo esc_attr( $video->video_id ); ?>"
               data-title="<?php echo esc_attr( $video->title ); ?>">
        <?php elseif ( $is_inline ) : ?>
            <a href="#" class="ytc-inline-trigger" data-video-id="<?php echo esc_attr( $video->video_id ); ?>">
        <?php else : ?>
            <a href="<?php echo esc_url( $youtube_url ); ?>" target="_blank" rel="noopener noreferrer">
        <?php endif; ?>
                <img class="ytc-thumbnail"
                     src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='480' height='360'%3E%3C/svg%3E"
                     data-src="<?php echo esc_url( $thumb ); ?>"
                     alt="<?php echo esc_attr( $video->title ); ?>" />
                <span class="ytc-play-btn" aria-label="<?php echo esc_attr( ytc_label( 'play_video' ) ); ?>">
                    <svg viewBox="0 0 24 24" fill="none"><polygon points="9.5,7 9.5,17 17,12" fill="#fff"/></svg>
                </span>
            </a>

        <?php if ( $is_inline || $is_auto ) : ?>
            <button class="ytc-expand-btn ytc-lightbox-trigger"
                    data-video-id="<?php echo esc_attr( $video->video_id ); ?>"
                    data-title="<?php echo esc_attr( $video->title ); ?>"
                    aria-label="<?php echo esc_attr( ytc_label( 'watch_lightbox' ) ); ?>">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                    <rect x="2" y="4" width="20" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="2"/>
                    <polygon points="10,8 10,16 17,12"/>
                </svg>
            </button>
        <?php endif; ?>

        <?php
        $live_status = isset( $video->live_status ) ? $video->live_status : 'none';
        $is_live_or_upcoming = in_array( $live_status, array( 'live', 'upcoming' ), true );
        ?>

        <?php if ( $show_duration && ! empty( $video->duration ) && ! $is_live_or_upcoming ) : ?>
            <span class="ytc-duration"><?php echo esc_html( YTC_API::format_duration( $video->duration ) ); ?></span>
        <?php endif; ?>

        <?php if ( $live_status === 'live' ) : ?>
            <span class="ytc-live-badge">
                <?php echo esc_html( ytc_label( 'live' ) ); ?>
                <?php if ( ! empty( $video->concurrent_viewers ) && (int) $video->concurrent_viewers > 0 ) : ?>
                    <span class="ytc-live-viewers">&middot; <?php echo esc_html( ytc_format_count( (int) $video->concurrent_viewers ) ); ?></span>
                <?php endif; ?>
            </span>
        <?php elseif ( $live_status === 'upcoming' ) : ?>
            <span class="ytc-upcoming-badge"><?php
                $upcoming_icon = ytc_style( 'upcoming_icon' );
                // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Hardcoded SVG markup, no dynamic values.
                switch ( $upcoming_icon ) {
                    case 'signal':
                        echo '<svg class="ytc-upcoming-icon" width="14" height="14" viewBox="0 0 16 16" fill="currentColor"><path d="M3.05 3.05a7 7 0 0 1 9.9 0l-.7.7a6 6 0 0 0-8.49 0l-.7-.7Zm2.12 2.12a4 4 0 0 1 5.66 0l-.7.71a3 3 0 0 0-4.24 0l-.72-.71ZM8 7a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z"/></svg>';
                        break;
                    case 'clock':
                        echo '<svg class="ytc-upcoming-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="8" r="6"/><path d="M8 4.5V8l2.5 1.5"/></svg>';
                        break;
                    case 'calendar':
                        echo '<svg class="ytc-upcoming-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="12" height="11" rx="1.5"/><path d="M2 6.5h12"/><path d="M5.5 1.5v3"/><path d="M10.5 1.5v3"/></svg>';
                        break;
                    case 'bell':
                        echo '<svg class="ytc-upcoming-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 13a2 2 0 0 0 4 0"/><path d="M4 7a4 4 0 0 1 8 0c0 2.5 1 4 1.5 4.5H2.5C3 11 4 9.5 4 7Z"/></svg>';
                        break;
                    case 'play':
                        echo '<svg class="ytc-upcoming-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="8" r="6"/><path d="M6.5 5.5l4 2.5-4 2.5z" fill="currentColor" stroke="none"/></svg>';
                        break;
                }
                // phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
            ?><?php echo esc_html( ytc_label( 'upcoming' ) ); ?></span>
        <?php elseif ( $video->is_live ) : ?>
            <span class="ytc-live-badge"><?php echo esc_html( ytc_label( 'live' ) ); ?></span>
        <?php endif; ?>

        <?php if ( $video->is_short && ! $is_live_or_upcoming ) : ?>
            <span class="ytc-short-badge"><?php echo esc_html( ytc_label( 'short' ) ); ?></span>
        <?php endif; ?>
    </div>

    <div class="ytc-video-info">
        <h3 class="ytc-video-title">
            <?php if ( $is_lightbox || $is_inline || $is_auto ) : ?>
                <a href="#" class="ytc-lightbox-trigger" data-video-id="<?php echo esc_attr( $video->video_id ); ?>"
                   data-title="<?php echo esc_attr( $video->title ); ?>">
                    <?php echo esc_html( $video->title ); ?>
                </a>
            <?php else : ?>
                <a href="<?php echo esc_url( $youtube_url ); ?>" target="_blank" rel="noopener noreferrer">
                    <?php echo esc_html( $video->title ); ?>
                </a>
            <?php endif; ?>
        </h3>

        <?php if ( $show_channel ) :
            $channel_row = isset( $channels_map[ $video->channel_id ] ) ? $channels_map[ $video->channel_id ] : YTC_Channel_Manager::get_channel_by_yt_id( $video->channel_id );
            if ( $channel_row ) :
        ?>
            <div class="ytc-video-channel">
                <?php if ( ! empty( $channel_row->avatar_url ) ) : ?>
                    <img src="<?php echo esc_url( $channel_row->avatar_url ); ?>"
                         alt="" class="ytc-video-channel-avatar" width="20" height="20" />
                <?php endif; ?>
                <span><?php echo esc_html( $channel_row->custom_label ?: $channel_row->title ); ?></span>
            </div>
        <?php endif; endif; ?>

        <?php if ( $show_stats ) : ?>
            <div class="ytc-video-meta">
                <?php if ( $live_status === 'upcoming' && ! empty( $video->scheduled_at ) ) : ?>
                    <span class="ytc-scheduled-time"><?php
                        $diff  = human_time_diff( time(), strtotime( $video->scheduled_at ) );
                        $label = ytc_label( 'starts_in' );
                        if ( strpos( $label, '{time}' ) !== false || strpos( $label, '%s' ) !== false ) {
                            echo esc_html( str_replace( array( '{time}', '%s' ), $diff, $label ) );
                        } else {
                            echo esc_html( $label . ' ' . $diff );
                        }
                    ?></span>
                <?php elseif ( $live_status === 'live' && ! empty( $video->actual_start_at ) ) : ?>
                    <span class="ytc-live-since"><?php
                        $diff  = human_time_diff( strtotime( $video->actual_start_at ), time() );
                        $label = ytc_label( 'live_for' );
                        if ( strpos( $label, '{time}' ) !== false || strpos( $label, '%s' ) !== false ) {
                            echo esc_html( str_replace( array( '{time}', '%s' ), $diff, $label ) );
                        } else {
                            echo esc_html( $label . ' ' . $diff );
                        }
                    ?></span>
                <?php else : ?>
                    <?php if ( $video->view_count > 0 ) : ?>
                        <span class="ytc-views"><?php echo esc_html( ytc_format_count( $video->view_count ) ); ?> <?php echo esc_html( ytc_label( 'views' ) ); ?></span>
                    <?php endif; ?>
                    <?php if ( $video->published_at ) : ?>
                        <span class="ytc-date"><?php echo esc_html( human_time_diff( strtotime( $video->published_at ), time() ) ); ?> <?php echo esc_html( ytc_label( 'ago' ) ); ?></span>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ( $show_description && ! empty( $video->description ) ) : ?>
            <p class="ytc-video-desc"><?php echo esc_html( wp_trim_words( $video->description, 20 ) ); ?></p>
        <?php endif; ?>
    </div>
</div>
