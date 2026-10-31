<?php
/**
 * Fired when the plugin is uninstalled (deleted).
 */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

require_once plugin_dir_path( __FILE__ ) . 'includes/class-db.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-cache.php';

/**
 * Remove everything the plugin stored on the current site.
 */
function sdawchfo_uninstall_site() {
    SDAWCHFO_DB::drop_tables();
    SDAWCHFO_DB::delete_options();
    delete_option( 'sdawchfo_ytc_migrated' );

    // Clean up any transients (broad wipe — also covers RSS feed cache and throttle markers).
    SDAWCHFO_Cache::clear_all_transients();

    // Clear scheduled cron.
    wp_clear_scheduled_hook( 'sdawchfo_cron_refresh' );
    wp_clear_scheduled_hook( 'sdawchfo_cron_refresh_followup' );
    wp_clear_scheduled_hook( 'sdawchfo_cron_live_check' );
}

// On a multisite network, clean every site (1.6.0); before, only the current one.
if ( is_multisite() && function_exists( 'get_sites' ) ) {
    foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $sdawchfo_site_id ) {
        switch_to_blog( $sdawchfo_site_id );
        sdawchfo_uninstall_site();
        restore_current_blog();
    }
} else {
    sdawchfo_uninstall_site();
}
