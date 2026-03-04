<?php
/**
 * Grid layout template.
 *
 * @var array  $videos Array of video objects.
 * @var array  $atts   Display attributes.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$columns   = isset( $atts['columns'] ) ? (int) $atts['columns'] : 3;
$player    = isset( $atts['player'] ) ? $atts['player'] : 'lightbox';
$pagination = isset( $atts['pagination'] ) ? $atts['pagination'] : 'none';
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
<div class="ytc-grid" style="--ytc-columns: <?php echo esc_attr( $columns ); ?>;" data-player="<?php echo esc_attr( $player ); ?>">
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

<?php if ( $pagination === 'loadmore' ) :
    $per_page  = isset( $atts['per_page'] ) ? (int) $atts['per_page'] : count( $videos );
    $max_count = isset( $atts['count'] ) ? (int) $atts['count'] : $per_page;
?>
    <div class="ytc-load-more-wrap">
        <button class="ytc-load-more-btn" data-offset="<?php echo esc_attr( count( $videos ) ); ?>"
                data-channel="<?php echo esc_attr( isset( $atts['channel'] ) ? $atts['channel']->channel_id : '' ); ?>"
                data-count="<?php echo esc_attr( $per_page ); ?>"
                data-max="<?php echo esc_attr( $max_count ); ?>"
                data-sort="<?php echo esc_attr( isset( $atts['sort'] ) ? $atts['sort'] : 'recent' ); ?>"
                <?php if ( count( $videos ) >= $max_count ) echo 'style="display:none;"'; ?>>
            <?php echo esc_html( ytc_label( 'load_more' ) ); ?>
        </button>
    </div>
<?php endif; ?>

<?php if ( in_array( $player, array( 'lightbox', 'inline', 'auto' ), true ) ) :
    YTC_Shortcodes::render_template( 'lightbox' );
endif; ?>
