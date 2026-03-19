<?php
/**
 * Channel branding header partial.
 *
 * @var array $data {
 *     @type object $channel Channel row from DB.
 *     @type array  $atts    Display attributes.
 * }
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer

$channel = $data['channel'];
$label   = ! empty( $channel->custom_label ) ? $channel->custom_label : $channel->title;
?>
<div class="sdawchfo-channel-header">
    <?php if ( ! empty( $channel->avatar_url ) ) : ?>
        <img src="<?php echo esc_url( $channel->avatar_url ); ?>"
             alt="<?php echo esc_attr( $label ); ?>"
             class="sdawchfo-channel-avatar-lg" width="48" height="48" />
    <?php endif; ?>
    <div class="sdawchfo-channel-header-info">
        <h3 class="sdawchfo-channel-name"><?php echo esc_html( $label ); ?></h3>
        <?php if ( $channel->subscriber_count > 0 ) : ?>
            <span class="sdawchfo-channel-subs">
                <?php echo esc_html( sdawchfo_format_count( $channel->subscriber_count ) ); ?>
                <?php echo esc_html( sdawchfo_label( 'subscribers' ) ); ?>
            </span>
        <?php endif; ?>
    </div>
</div>
