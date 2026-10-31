<?php
/**
 * Tabs layout template.
 *
 * @var array $data {
 *     @type array $channels   Array of channel objects.
 *     @type array $videos_map Channel ID => array of video objects.
 *     @type array $atts       Display attributes.
 * }
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer

$channels   = isset( $data['channels'] ) ? $data['channels'] : array();
$videos_map = isset( $data['videos_map'] ) ? $data['videos_map'] : array();
$atts       = isset( $data['atts'] ) ? $data['atts'] : array();

if ( empty( $channels ) ) {
    return;
}

// A stable id per shortcode instance (1.6.0) — it used to be random on every
// cache rebuild, so "remember the last tab" broke within minutes.
$tab_id      = 'sdawchfo-tabs-' . ( ! empty( $data['instance'] ) ? preg_replace( '/[^a-z0-9]/', '', (string) $data['instance'] ) : wp_rand( 1000, 9999 ) );
$columns     = isset( $atts['columns'] ) ? (int) $atts['columns'] : 3;
$player      = isset( $atts['player'] ) ? $atts['player'] : 'lightbox';
$desktop_nav = sdawchfo_style( 'desktop_nav' );
?>
<div class="sdawchfo-tabs" id="<?php echo esc_attr( $tab_id ); ?>" data-desktop-nav="<?php echo esc_attr( $desktop_nav ); ?>"
     <?php if ( 'avatars' === $desktop_nav ) : ?>data-avatar-hint="<?php echo esc_attr( sdawchfo_label( 'avatar_hint' ) ); ?>" data-label-dir="<?php echo esc_attr( sdawchfo_style( 'avatar_label_dir' ) ); ?>"<?php endif; ?>>
    <?php if ( 'avatars' === $desktop_nav ) : ?>
        <div class="sdawchfo-avatar-heading"><?php echo esc_html( sdawchfo_label( 'channels' ) ); ?></div>
    <?php endif; ?>
    <div class="sdawchfo-tab-bar-wrap">
    <div class="sdawchfo-tab-bar" role="tablist">
        <?php foreach ( $channels as $i => $ch ) :
            $active = $i === 0 ? ' sdawchfo-tab-active' : '';
            $label  = ! empty( $ch->custom_label ) ? $ch->custom_label : $ch->title;
        ?>
            <button type="button" class="sdawchfo-tab-btn<?php echo esc_attr( $active ); ?>"
                    role="tab"
                    id="<?php echo esc_attr( $tab_id . '-tab-' . $i ); ?>"
                    aria-selected="<?php echo esc_attr( $i === 0 ? 'true' : 'false' ); ?>"
                    aria-controls="<?php echo esc_attr( $tab_id . '-panel-' . $i ); ?>"
                    tabindex="<?php echo esc_attr( $i === 0 ? '0' : '-1' ); ?>"
                    data-tab="<?php echo esc_attr( $i ); ?>">
                <?php if ( ! empty( $ch->avatar_url ) ) : ?>
                    <img src="<?php echo esc_url( $ch->avatar_url ); ?>"
                         alt="" class="sdawchfo-tab-avatar" width="24" height="24" />
                <?php endif; ?>
                <span class="sdawchfo-tab-label"><?php echo esc_html( $label ); ?></span>
            </button>
        <?php endforeach; ?>
    </div>
    </div>

    <?php foreach ( $channels as $i => $ch ) :
        $tab_videos = isset( $videos_map[ $ch->channel_id ] ) ? $videos_map[ $ch->channel_id ] : array();
        $hidden = $i === 0 ? '' : ' hidden';
    ?>
        <div class="sdawchfo-tab-panel<?php echo esc_attr( $hidden ? ' sdawchfo-tab-hidden' : '' ); ?>"
             id="<?php echo esc_attr( $tab_id . '-panel-' . $i ); ?>"
             role="tabpanel"
             aria-labelledby="<?php echo esc_attr( $tab_id . '-tab-' . $i ); ?>"
             tabindex="0"
             data-tab="<?php echo esc_attr( $i ); ?>"
             <?php echo $hidden ? 'hidden' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Hardcoded boolean HTML attribute. ?>>

            <?php
            SDAWCHFO_Shortcodes::render_template( 'channel-header', array( 'channel' => $ch, 'atts' => $atts ) );

            SDAWCHFO_Shortcodes::render_template( 'grid', array(
                'videos' => $tab_videos,
                'atts'   => array_merge( $atts, array( 'channel' => $ch ) ),
            ) );
            ?>
        </div>
    <?php endforeach; ?>
</div>
