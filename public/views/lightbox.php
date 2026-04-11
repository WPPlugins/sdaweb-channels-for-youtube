<?php
/**
 * Lightbox overlay markup.
 * Only rendered once per page.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer

// Only render lightbox once per page.
static $lightbox_rendered = false;
if ( $lightbox_rendered ) {
    return;
}
$lightbox_rendered = true;
?>
<div class="sdawchfo-lightbox" id="sdawchfo-lightbox" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( sdawchfo_label( 'play_video' ) ); ?>" aria-describedby="sdawchfo-lightbox-hint" hidden>
    <span id="sdawchfo-lightbox-hint" class="sdawchfo-sr-only"><?php echo esc_html__( 'Press Escape to close. Use the left and right arrow keys to navigate between videos.', 'sdaweb-channels-for-youtube' ); ?></span>
    <div class="sdawchfo-lightbox-backdrop"></div>
    <button class="sdawchfo-lightbox-prev" aria-label="<?php echo esc_attr( sdawchfo_label( 'previous_video' ) ); ?>">&#8249;</button>
    <div class="sdawchfo-lightbox-content">
        <div class="sdawchfo-lightbox-drag-handle" aria-hidden="true"><span class="sdawchfo-lightbox-drag-pill"></span></div>
        <button class="sdawchfo-lightbox-close" aria-label="<?php echo esc_attr( sdawchfo_label( 'close' ) ); ?>">&times;</button>
        <div class="sdawchfo-lightbox-player">
            <div id="sdawchfo-lightbox-player-target"></div>
            <div class="sdawchfo-swipe-zone sdawchfo-swipe-left"></div>
            <div class="sdawchfo-swipe-zone sdawchfo-swipe-right"></div>
        </div>
        <div class="sdawchfo-lightbox-footer">
            <h4 class="sdawchfo-lightbox-title" id="sdawchfo-lightbox-title"></h4>
            <span class="sdawchfo-lightbox-counter" id="sdawchfo-lightbox-counter"></span>
        </div>
        <div class="sdawchfo-lightbox-mobile-nav">
            <button class="sdawchfo-lightbox-mobile-prev" aria-label="<?php echo esc_attr( sdawchfo_label( 'previous_video' ) ); ?>"><?php echo esc_html( sdawchfo_label( 'previous_video' ) ); ?></button>
            <button class="sdawchfo-lightbox-mobile-next" aria-label="<?php echo esc_attr( sdawchfo_label( 'next_video' ) ); ?>"><?php echo esc_html( sdawchfo_label( 'next_video' ) ); ?></button>
        </div>
    </div>
    <button class="sdawchfo-lightbox-next" aria-label="<?php echo esc_attr( sdawchfo_label( 'next_video' ) ); ?>">&#8250;</button>
</div>
