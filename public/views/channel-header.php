<?php
/**
 * Channel branding header partial.
 *
 * @var object $channel Channel row from DB.
 * @var array  $atts    Display attributes.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$label = ! empty( $channel->custom_label ) ? $channel->custom_label : $channel->title;
?>
<div class="ytc-channel-header">
    <?php if ( ! empty( $channel->avatar_url ) ) : ?>
        <img src="<?php echo esc_url( $channel->avatar_url ); ?>"
             alt="<?php echo esc_attr( $label ); ?>"
             class="ytc-channel-avatar-lg" width="48" height="48" />
    <?php endif; ?>
    <div class="ytc-channel-header-info">
        <h3 class="ytc-channel-name"><?php echo esc_html( $label ); ?></h3>
        <?php if ( $channel->subscriber_count > 0 ) : ?>
            <span class="ytc-channel-subs">
                <?php echo esc_html( ytc_format_count( $channel->subscriber_count ) ); ?>
                <?php echo esc_html( ytc_label( 'subscribers' ) ); ?>
            </span>
        <?php endif; ?>
    </div>
</div>
