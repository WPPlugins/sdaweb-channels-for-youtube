<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer
?>
<div class="wrap sdawchfo-settings">
    <h1><?php esc_html_e( 'YouTube Channels — Settings', 'sdaweb-channels-for-youtube' ); ?></h1>

    <div class="sdawchfo-quick-links">
        <button type="button" class="sdawchfo-quick-link" data-scroll-to="sdawchfo-overview">
            <span class="dashicons dashicons-info-outline"></span>
            <?php esc_html_e( 'Overview', 'sdaweb-channels-for-youtube' ); ?>
        </button>
        <button type="button" class="sdawchfo-quick-link" data-scroll-to="sdawchfo-api-guide">
            <span class="dashicons dashicons-admin-network"></span>
            <?php esc_html_e( 'API Key Guide', 'sdaweb-channels-for-youtube' ); ?>
        </button>
        <button type="button" class="sdawchfo-quick-link" data-scroll-to="sdawchfo-import-export">
            <span class="dashicons dashicons-database-export"></span>
            <?php esc_html_e( 'Import / Export', 'sdaweb-channels-for-youtube' ); ?>
        </button>
    </div>

    <form method="post" action="options.php">
        <?php settings_fields( 'sdawchfo_settings' ); ?>

        <?php require __DIR__ . '/settings/general.php'; ?>
        <?php require __DIR__ . '/settings/labels.php'; ?>
        <?php require __DIR__ . '/settings/appearance.php'; ?>
    </form>

    <?php require __DIR__ . '/settings/overview.php'; ?>
    <?php require __DIR__ . '/settings/api-guide.php'; ?>
    <?php require __DIR__ . '/settings/import-export.php'; ?>
</div>
