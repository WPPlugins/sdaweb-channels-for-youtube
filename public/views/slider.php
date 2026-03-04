<?php
/**
 * Slider layout template.
 *
 * @var array  $videos Array of video objects.
 * @var array  $atts   Display attributes.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$player        = isset( $atts['player'] ) ? $atts['player'] : 'lightbox';
$thumb_quality = get_option( 'ytc_thumbnail_quality', 'high' );

// Pre-fetch channel data to avoid per-card queries.
if ( ! isset( $channels_map ) ) {
    $channels_map = array();
    if ( ! empty( $atts['show_channel'] ) ) {
        $channel_ids = array_unique( array_column( $videos, 'channel_id' ) );
        foreach ( $channel_ids as $cid ) {
            $ch = YTC_Channel_Manager::get_channel_by_yt_id( $cid );
            if ( $ch ) {
                $channels_map[ $cid ] = $ch;
            }
        }
    }
}

if ( empty( $videos ) ) {
    echo '<p class="ytc-no-videos">' . esc_html( ytc_label( 'no_videos' ) ) . '</p>';
    return;
}
?>
<div class="ytc-slider" data-player="<?php echo esc_attr( $player ); ?>">
    <div class="ytc-slider-track">
        <?php foreach ( $videos as $video ) :
            $data = array(
                'video'          => $video,
                'atts'           => $atts,
                'thumb_quality'  => $thumb_quality,
                'channels_map'   => $channels_map,
            );
            YTC_Shortcodes::render_template( 'video-card', $data );
        endforeach; ?>
    </div>
    <button class="ytc-slider-prev" aria-label="<?php echo esc_attr( ytc_label( 'previous_video' ) ); ?>">&#8249;</button>
    <button class="ytc-slider-next" aria-label="<?php echo esc_attr( ytc_label( 'next_video' ) ); ?>">&#8250;</button>
</div>

<?php if ( in_array( $player, array( 'lightbox', 'inline', 'auto' ), true ) ) :
    YTC_Shortcodes::render_template( 'lightbox' );
endif; ?>
