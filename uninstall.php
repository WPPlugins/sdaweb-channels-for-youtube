<?php
/**
 * Fired when the plugin is uninstalled (deleted).
 */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

require_once plugin_dir_path( __FILE__ ) . 'includes/class-db.php';

SDAWCHFO_DB::drop_tables();
SDAWCHFO_DB::delete_options();
delete_option( 'sdawchfo_ytc_migrated' );

// Clean up any transients.
global $wpdb;
// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
// Bulk transient cleanup — no per-key API exists for wildcard deletion.
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( '_transient_sdawchfo_' ) . '%' ) );
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( '_transient_timeout_sdawchfo_' ) . '%' ) );
// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching

// Clear scheduled cron.
wp_clear_scheduled_hook( 'sdawchfo_cron_refresh' );
wp_clear_scheduled_hook( 'sdawchfo_cron_live_check' );
