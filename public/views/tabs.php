<?php
/**
 * Tabs layout template.
 *
 * @var array $channels   Array of channel objects.
 * @var array $videos_map Channel ID => array of video objects.
 * @var array $atts       Display attributes.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( empty( $channels ) ) {
    return;
}

$tab_id      = 'ytc-tabs-' . wp_rand( 1000, 9999 );
$columns     = isset( $atts['columns'] ) ? (int) $atts['columns'] : 3;
$player      = isset( $atts['player'] ) ? $atts['player'] : 'lightbox';
$desktop_nav = ytc_style( 'desktop_nav' );
?>
<div class="ytc-tabs" id="<?php echo esc_attr( $tab_id ); ?>" data-desktop-nav="<?php echo esc_attr( $desktop_nav ); ?>"
     <?php if ( 'avatars' === $desktop_nav ) : ?>data-avatar-hint="<?php echo esc_attr( ytc_label( 'avatar_hint' ) ); ?>" data-label-dir="<?php echo esc_attr( ytc_style( 'avatar_label_dir' ) ); ?>"<?php endif; ?>>
    <?php if ( 'avatars' === $desktop_nav ) : ?>
        <div class="ytc-avatar-heading"><?php echo esc_html( ytc_label( 'channels' ) ); ?></div>
    <?php endif; ?>
    <div class="ytc-tab-bar-wrap">
    <div class="ytc-tab-bar" role="tablist">
        <?php foreach ( $channels as $i => $ch ) :
            $active = $i === 0 ? ' ytc-tab-active' : '';
            $label  = ! empty( $ch->custom_label ) ? $ch->custom_label : $ch->title;
        ?>
            <button class="ytc-tab-btn<?php echo esc_attr( $active ); ?>"
                    role="tab"
                    aria-selected="<?php echo esc_attr( $i === 0 ? 'true' : 'false' ); ?>"
                    aria-controls="<?php echo esc_attr( $tab_id . '-panel-' . $i ); ?>"
                    data-tab="<?php echo esc_attr( $i ); ?>">
                <?php if ( ! empty( $ch->avatar_url ) ) : ?>
                    <img src="<?php echo esc_url( $ch->avatar_url ); ?>"
                         alt="" class="ytc-tab-avatar" width="24" height="24" />
                <?php endif; ?>
                <span class="ytc-tab-label"><?php echo esc_html( $label ); ?></span>
            </button>
        <?php endforeach; ?>
    </div>
    </div>

    <?php foreach ( $channels as $i => $ch ) :
        $videos = isset( $videos_map[ $ch->channel_id ] ) ? $videos_map[ $ch->channel_id ] : array();
        $hidden = $i === 0 ? '' : ' hidden';
    ?>
        <div class="ytc-tab-panel<?php echo esc_attr( $hidden ? ' ytc-tab-hidden' : '' ); ?>"
             id="<?php echo esc_attr( $tab_id . '-panel-' . $i ); ?>"
             role="tabpanel"
             data-tab="<?php echo esc_attr( $i ); ?>"
             <?php echo $hidden ? 'hidden' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Hardcoded boolean HTML attribute. ?>>

            <?php
            YTC_Shortcodes::render_template( 'channel-header', array( 'channel' => $ch, 'atts' => $atts ) );

            YTC_Shortcodes::render_template( 'grid', array(
                'videos' => $videos,
                'atts'   => array_merge( $atts, array( 'channel' => $ch ) ),
            ) );
            ?>
        </div>
    <?php endforeach; ?>
</div>
