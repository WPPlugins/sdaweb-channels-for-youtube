<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer
?>
    <!-- Import / Export -->
    <div class="sdawchfo-card">
        <div class="sdawchfo-card-header sdawchfo-toggle" data-target="sdawchfo-import-export">
            <span class="dashicons dashicons-migrate sdawchfo-card-icon"></span>
            <h2><?php esc_html_e( 'Import / Export', 'sdaweb-channels-for-youtube' ); ?></h2>
            <span class="dashicons dashicons-arrow-down-alt2 sdawchfo-toggle-icon"></span>
        </div>
        <div class="sdawchfo-card-body" id="sdawchfo-import-export">
            <p class="sdawchfo-intro"><?php esc_html_e( 'Export your channels and settings to a JSON file, or import from a previous export. Videos are not included — they are re-fetched automatically after import.', 'sdaweb-channels-for-youtube' ); ?></p>

            <div class="sdawchfo-ie-sections">
                <div class="sdawchfo-ie-section">
                    <h3><?php esc_html_e( 'Export', 'sdaweb-channels-for-youtube' ); ?></h3>
                    <p><?php esc_html_e( 'Download a JSON file containing all your channels (IDs, labels, sort order) and plugin settings. API key is not included.', 'sdaweb-channels-for-youtube' ); ?></p>
                    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                        <input type="hidden" name="action" value="sdawchfo_export" />
                        <?php wp_nonce_field( 'sdawchfo_export' ); ?>
                        <button type="submit" class="button button-primary">
                            <span class="dashicons dashicons-download" style="margin-top:4px;"></span>
                            <?php esc_html_e( 'Export Channels & Settings', 'sdaweb-channels-for-youtube' ); ?>
                        </button>
                    </form>
                </div>

                <div class="sdawchfo-ie-section">
                    <h3><?php esc_html_e( 'Import', 'sdaweb-channels-for-youtube' ); ?></h3>
                    <p><?php esc_html_e( 'Upload a previously exported JSON file. Existing channels will be kept — duplicates are skipped. Settings will be overwritten.', 'sdaweb-channels-for-youtube' ); ?></p>
                    <div class="sdawchfo-import-form">
                        <input type="file" id="sdawchfo-import-file" accept=".json" />
                        <button type="button" class="button button-primary" id="sdawchfo-import-btn" disabled>
                            <span class="dashicons dashicons-upload" style="margin-top:4px;"></span>
                            <?php esc_html_e( 'Import', 'sdaweb-channels-for-youtube' ); ?>
                        </button>
                    </div>
                    <span class="sdawchfo-import-status"></span>
                </div>
            </div>
        </div>
    </div>
