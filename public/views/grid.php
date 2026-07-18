<?php
/**
 * Grid layout template.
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

$columns   = isset( $atts['columns'] ) ? (int) $atts['columns'] : 3;
$player    = isset( $atts['player'] ) ? $atts['player'] : 'lightbox';
$pagination = isset( $atts['pagination'] ) ? $atts['pagination'] : 'none';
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
<div class="sdawchfo-grid" style="--sdawchfo-columns: <?php echo esc_attr( $columns ); ?>;" data-player="<?php echo esc_attr( $player ); ?>">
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

<?php if ( $pagination === 'loadmore' ) :
    $per_page  = isset( $atts['per_page'] ) ? (int) $atts['per_page'] : count( $videos );
    $max_count = isset( $atts['count'] ) ? (int) $atts['count'] : $per_page;

    // Effective query filters must round-trip to the REST Load More call so the
    // paginated result set matches the initial server render (channel scope +
    // live/shorts filters). Without these, offsets point into a different set
    // and videos get skipped or duplicated.
    $lm_exclude_live   = ! empty( $atts['exclude_live'] );
    $lm_live_only      = ! empty( $atts['live_only'] );
    $lm_exclude_shorts = ! empty( $atts['exclude_shorts'] );
    $lm_channel_ids    = ( ! empty( $atts['channel_ids'] ) && is_array( $atts['channel_ids'] ) )
        ? implode( ',', $atts['channel_ids'] )
        : '';
?>
    <div class="sdawchfo-load-more-wrap">
        <button class="sdawchfo-load-more-btn" data-offset="<?php echo esc_attr( count( $videos ) ); ?>"
                data-channel="<?php echo esc_attr( isset( $atts['channel'] ) ? $atts['channel']->channel_id : '' ); ?>"
                data-channel-ids="<?php echo esc_attr( $lm_channel_ids ); ?>"
                data-count="<?php echo esc_attr( $per_page ); ?>"
                data-max="<?php echo esc_attr( $max_count ); ?>"
                data-sort="<?php echo esc_attr( isset( $atts['sort'] ) ? $atts['sort'] : 'recent' ); ?>"
                data-exclude-live="<?php echo esc_attr( $lm_exclude_live ? '1' : '0' ); ?>"
                data-live-only="<?php echo esc_attr( $lm_live_only ? '1' : '0' ); ?>"
                data-exclude-shorts="<?php echo esc_attr( $lm_exclude_shorts ? '1' : '0' ); ?>"
                <?php if ( count( $videos ) >= $max_count ) echo 'style="display:none;"'; ?>>
            <?php echo esc_html( sdawchfo_label( 'load_more' ) ); ?>
        </button>
        <span class="sdawchfo-sr-only" data-sdawchfo-loadmore-status aria-live="polite" aria-atomic="true"></span>
    </div>
<?php endif; ?>

<?php if ( in_array( $player, array( 'lightbox', 'inline', 'auto' ), true ) ) :
    SDAWCHFO_Shortcodes::flag_lightbox();
endif; ?>
