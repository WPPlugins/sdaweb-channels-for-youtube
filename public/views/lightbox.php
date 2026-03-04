<?php
/**
 * Lightbox overlay markup.
 * Only rendered once per page.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Only render lightbox once per page.
static $lightbox_rendered = false;
if ( $lightbox_rendered ) {
    return;
}
$lightbox_rendered = true;
?>
<div class="ytc-lightbox" id="ytc-lightbox" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( ytc_label( 'play_video' ) ); ?>" hidden>
    <div class="ytc-lightbox-backdrop"></div>
    <button class="ytc-lightbox-prev" aria-label="<?php echo esc_attr( ytc_label( 'previous_video' ) ); ?>">&#8249;</button>
    <div class="ytc-lightbox-content">
        <div class="ytc-lightbox-drag-handle" aria-hidden="true"><span class="ytc-lightbox-drag-pill"></span></div>
        <button class="ytc-lightbox-close" aria-label="<?php echo esc_attr( ytc_label( 'close' ) ); ?>">&times;</button>
        <div class="ytc-lightbox-player">
            <iframe id="ytc-lightbox-iframe"
                    src=""
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen></iframe>
            <div class="ytc-swipe-zone ytc-swipe-left"></div>
            <div class="ytc-swipe-zone ytc-swipe-right"></div>
        </div>
        <div class="ytc-lightbox-footer">
            <h4 class="ytc-lightbox-title" id="ytc-lightbox-title"></h4>
            <span class="ytc-lightbox-counter" id="ytc-lightbox-counter"></span>
        </div>
        <div class="ytc-lightbox-mobile-nav">
            <button class="ytc-lightbox-mobile-prev" aria-label="<?php echo esc_attr( ytc_label( 'previous_video' ) ); ?>"><?php echo esc_html( ytc_label( 'previous_video' ) ); ?></button>
            <button class="ytc-lightbox-mobile-next" aria-label="<?php echo esc_attr( ytc_label( 'next_video' ) ); ?>"><?php echo esc_html( ytc_label( 'next_video' ) ); ?></button>
        </div>
    </div>
    <button class="ytc-lightbox-next" aria-label="<?php echo esc_attr( ytc_label( 'next_video' ) ); ?>">&#8250;</button>
</div>
