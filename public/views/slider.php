<?php
/**
 * Slider layout template.
 *
 * @var array $data {
 *     @type array  $videos Array of video objects.
 *     @type array  $atts   Display attributes.
 * }
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer

$videos = isset( $data['videos'] ) ? $data['videos'] : array();
$atts   = isset( $data['atts'] ) ? $data['atts'] : array();

$player        = isset( $atts['player'] ) ? $atts['player'] : 'lightbox';
$thumb_quality = get_option( 'sdawchfo_thumbnail_quality', 'high' );

// Pre-fetch channel data to avoid per-card queries.
$channels_map = array();
if ( ! empty( $atts['show_channel'] ) ) {
    $channel_ids = array_unique( wp_list_pluck( $videos, 'channel_id' ) );
    foreach ( $channel_ids as $cid ) {
        $ch = SDAWCHFO_Channel_Manager::get_channel_by_yt_id( $cid );
        if ( $ch ) {
            $channels_map[ $cid ] = $ch;
        }
    }
}

if ( empty( $videos ) ) {
    echo '<p class="sdawchfo-no-videos">' . esc_html( sdawchfo_label( 'no_videos' ) ) . '</p>';
    return;
}
?>
<div class="sdawchfo-slider" data-player="<?php echo esc_attr( $player ); ?>">
    <div class="sdawchfo-slider-track">
        <?php foreach ( $videos as $video ) :
            $card_data = array(
                'video'          => $video,
                'atts'           => $atts,
                'thumb_quality'  => $thumb_quality,
                'channels_map'   => $channels_map,
            );
            SDAWCHFO_Shortcodes::render_template( 'video-card', $card_data );
        endforeach; ?>
    </div>
    <button type="button" class="sdawchfo-slider-prev" aria-label="<?php echo esc_attr( sdawchfo_label( 'previous_video' ) ); ?>">&#8249;</button>
    <button type="button" class="sdawchfo-slider-next" aria-label="<?php echo esc_attr( sdawchfo_label( 'next_video' ) ); ?>">&#8250;</button>
</div>

<?php if ( in_array( $player, array( 'lightbox', 'inline', 'auto' ), true ) ) :
    SDAWCHFO_Shortcodes::flag_lightbox();
endif; ?>
