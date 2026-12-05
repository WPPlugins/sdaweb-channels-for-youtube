<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer
?>
<table class="form-table">
    <tr>
        <th scope="row">
            <label for="sdawchfo_api_key"><?php esc_html_e( 'YouTube API Key', 'sdaweb-channels-for-youtube' ); ?></label>
        </th>
        <td>
            <?php $sdawchfo_masked_key = SDAWCHFO_Admin::masked_api_key(); ?>
            <input type="password" name="sdawchfo_api_key" id="sdawchfo_api_key"
                   value=""
                   placeholder="<?php echo esc_attr( '' !== $sdawchfo_masked_key ? $sdawchfo_masked_key : __( 'Paste your YouTube Data API v3 key', 'sdaweb-channels-for-youtube' ) ); ?>"
                   class="regular-text sdawchfo-api-key-input" autocomplete="new-password"
                   data-has-key="<?php echo esc_attr( '' !== $sdawchfo_masked_key ? '1' : '0' ); ?>" />
            <button type="button" class="button sdawchfo-toggle-key-btn" aria-label="<?php esc_attr_e( 'Show/hide API key', 'sdaweb-channels-for-youtube' ); ?>">
                <span class="dashicons dashicons-visibility"></span>
            </button>
            <button type="button" class="button sdawchfo-test-api-btn">
                <?php esc_html_e( 'Test Connection', 'sdaweb-channels-for-youtube' ); ?>
            </button>
            <span class="sdawchfo-test-result"></span>
            <?php if ( '' !== $sdawchfo_masked_key ) : ?>
                <p class="description">
                    <?php esc_html_e( 'A key is saved (the field shows its last four characters). Click the eye to show the whole key, leave the field empty to keep it, paste a new key to replace it, or tick the box below to remove it.', 'sdaweb-channels-for-youtube' ); ?>
                </p>
                <label>
                    <input type="checkbox" name="sdawchfo_api_key_remove" value="1" />
                    <?php esc_html_e( 'Remove the saved key', 'sdaweb-channels-for-youtube' ); ?>
                </label>
            <?php endif; ?>
            <p class="description">
                <?php
                printf(
                    wp_kses(
                        /* translators: %s: URL to Google Cloud Console */
                        __( 'Get your API key from the <a href="%s" target="_blank">Google Cloud Console</a>. Enable the YouTube Data API v3.', 'sdaweb-channels-for-youtube' ),
                        array( 'a' => array( 'href' => array(), 'target' => array() ) )
                    ),
                    'https://console.cloud.google.com/apis/credentials'
                );
                ?>
            </p>
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label for="sdawchfo_default_count"><?php esc_html_e( 'Default Video Count', 'sdaweb-channels-for-youtube' ); ?></label>
        </th>
        <td>
            <select name="sdawchfo_default_count" id="sdawchfo_default_count">
                <?php
                $current = (int) get_option( 'sdawchfo_default_count', 50 );
                foreach ( array( 6, 12, 24, 50, 100 ) as $val ) :
                ?>
                    <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $current, $val ); ?>>
                        <?php echo esc_html( $val ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <p class="description"><?php esc_html_e( 'Number of videos shown by default in shortcodes.', 'sdaweb-channels-for-youtube' ); ?></p>
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label for="sdawchfo_default_layout"><?php esc_html_e( 'Default Layout', 'sdaweb-channels-for-youtube' ); ?></label>
        </th>
        <td>
            <select name="sdawchfo_default_layout" id="sdawchfo_default_layout">
                <?php $current_layout = get_option( 'sdawchfo_default_layout', 'grid' ); ?>
                <option value="grid" <?php selected( $current_layout, 'grid' ); ?>><?php esc_html_e( 'Grid', 'sdaweb-channels-for-youtube' ); ?></option>
                <option value="tabs" <?php selected( $current_layout, 'tabs' ); ?>><?php esc_html_e( 'Tabs', 'sdaweb-channels-for-youtube' ); ?></option>
                <option value="slider" <?php selected( $current_layout, 'slider' ); ?>><?php esc_html_e( 'Slider', 'sdaweb-channels-for-youtube' ); ?></option>
            </select>
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label for="sdawchfo_cache_interval"><?php esc_html_e( 'Cache Refresh Interval', 'sdaweb-channels-for-youtube' ); ?></label>
        </th>
        <td>
            <select name="sdawchfo_cache_interval" id="sdawchfo_cache_interval">
                <?php
                $current_interval = (int) get_option( 'sdawchfo_cache_interval', 6 );
                $intervals = array(
                    1  => __( '1 hour', 'sdaweb-channels-for-youtube' ),
                    2  => __( '2 hours', 'sdaweb-channels-for-youtube' ),
                    4  => __( '4 hours', 'sdaweb-channels-for-youtube' ),
                    6  => __( '6 hours', 'sdaweb-channels-for-youtube' ),
                    12 => __( '12 hours', 'sdaweb-channels-for-youtube' ),
                    24 => __( '24 hours', 'sdaweb-channels-for-youtube' ),
                );
                foreach ( $intervals as $val => $label ) :
                ?>
                    <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $current_interval, $val ); ?>>
                        <?php echo esc_html( $label ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <p class="description"><?php esc_html_e( 'How often to automatically refresh video data from YouTube.', 'sdaweb-channels-for-youtube' ); ?></p>

            <?php
            $cron_disabled = defined( 'DISABLE_WP_CRON' ) && DISABLE_WP_CRON;
            $site_url      = site_url( 'wp-cron.php' );
            ?>
            <div class="sdawchfo-cron-info" style="margin-top:12px;">
                <?php if ( $cron_disabled ) : ?>
                    <div class="sdawchfo-cron-status sdawchfo-cron-ok">
                        <span class="dashicons dashicons-info-outline"></span>
                        <?php esc_html_e( 'WordPress pseudo-cron is disabled (DISABLE_WP_CRON), so scheduling relies on a real server cron. Make sure your host runs wp-cron.php on a schedule — ideally every minute — otherwise automatic refreshes and live-status checks will not run.', 'sdaweb-channels-for-youtube' ); ?>
                    </div>
                <?php else : ?>
                    <div class="sdawchfo-cron-status sdawchfo-cron-warn">
                        <span class="dashicons dashicons-warning"></span>
                        <?php esc_html_e( 'WordPress is using its built-in pseudo-cron, which only runs when someone visits your site. For reliable scheduling, set up a real server cron:', 'sdaweb-channels-for-youtube' ); ?>
                    </div>
                    <div class="sdawchfo-cron-steps">
                        <p><strong><?php esc_html_e( 'Step 1:', 'sdaweb-channels-for-youtube' ); ?></strong> <?php esc_html_e( 'Add this to wp-config.php (before "That\'s all, stop editing!"):', 'sdaweb-channels-for-youtube' ); ?></p>
                        <code class="sdawchfo-cron-code">define('DISABLE_WP_CRON', true);</code>
                        <p><strong><?php esc_html_e( 'Step 2:', 'sdaweb-channels-for-youtube' ); ?></strong> <?php esc_html_e( 'Add this cron job on your server (cPanel, Plesk, or SSH):', 'sdaweb-channels-for-youtube' ); ?></p>
                        <code class="sdawchfo-cron-code">*/1 * * * * wget -q -O /dev/null <?php echo esc_html( $site_url ); ?>?doing_wp_cron >/dev/null 2>&1</code>
                        <p class="description"><?php esc_html_e( 'This runs every minute. WordPress will then execute scheduled tasks at their correct intervals.', 'sdaweb-channels-for-youtube' ); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label for="sdawchfo-live-refresh"><?php esc_html_e( 'Live Page Updates', 'sdaweb-channels-for-youtube' ); ?></label>
        </th>
        <td>
            <input type="hidden" name="sdawchfo_live_refresh" value="0" />
            <label>
                <input type="checkbox" name="sdawchfo_live_refresh" value="1" <?php checked( '0' !== (string) get_option( 'sdawchfo_live_refresh', '1' ) ); ?> id="sdawchfo-live-refresh" />
                <?php esc_html_e( 'Keep live and upcoming streams up to date without reloading the page', 'sdaweb-channels-for-youtube' ); ?>
            </label>
            <p class="description"><?php esc_html_e( 'While a page with the live streams shortcode is open, it asks this site about once a minute for new streams, status changes and viewer numbers. This uses no YouTube API quota. The countdown to an upcoming stream keeps ticking either way.', 'sdaweb-channels-for-youtube' ); ?></p>
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label><?php esc_html_e( 'Live Broadcast Boost', 'sdaweb-channels-for-youtube' ); ?></label>
        </th>
        <td>
            <?php $boost = get_option( 'sdawchfo_boost', array() ); ?>
            <label class="sdawchfo-boost-toggle">
                <input type="checkbox" name="sdawchfo_boost[enabled]" value="1" <?php checked( ! empty( $boost['enabled'] ) ); ?> id="sdawchfo-boost-enabled" />
                <?php esc_html_e( 'Increase check frequency during scheduled broadcast times', 'sdaweb-channels-for-youtube' ); ?>
            </label>

            <div class="sdawchfo-boost-config"<?php echo empty( $boost['enabled'] ) ? ' style="display:none"' : ''; ?>>
                <div class="sdawchfo-boost-fields">
                    <div class="sdawchfo-boost-field">
                        <label for="sdawchfo-boost-day"><?php esc_html_e( 'Day', 'sdaweb-channels-for-youtube' ); ?></label>
                        <?php
                        $boost_day = isset( $boost['day'] ) ? (int) $boost['day'] : 6;
                        $days = array(
                            0 => __( 'Sunday', 'sdaweb-channels-for-youtube' ),
                            1 => __( 'Monday', 'sdaweb-channels-for-youtube' ),
                            2 => __( 'Tuesday', 'sdaweb-channels-for-youtube' ),
                            3 => __( 'Wednesday', 'sdaweb-channels-for-youtube' ),
                            4 => __( 'Thursday', 'sdaweb-channels-for-youtube' ),
                            5 => __( 'Friday', 'sdaweb-channels-for-youtube' ),
                            6 => __( 'Saturday', 'sdaweb-channels-for-youtube' ),
                        );
                        ?>
                        <select name="sdawchfo_boost[day]" id="sdawchfo-boost-day">
                            <?php foreach ( $days as $val => $label ) : ?>
                                <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $boost_day, $val ); ?>>
                                    <?php echo esc_html( $label ); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="sdawchfo-boost-field">
                        <label for="sdawchfo-boost-start"><?php esc_html_e( 'From', 'sdaweb-channels-for-youtube' ); ?></label>
                        <input type="time" name="sdawchfo_boost[start]" id="sdawchfo-boost-start"
                               value="<?php echo esc_attr( isset( $boost['start'] ) ? $boost['start'] : '10:30' ); ?>" />
                    </div>
                    <div class="sdawchfo-boost-field">
                        <label for="sdawchfo-boost-end"><?php esc_html_e( 'Until', 'sdaweb-channels-for-youtube' ); ?></label>
                        <input type="time" name="sdawchfo_boost[end]" id="sdawchfo-boost-end"
                               value="<?php echo esc_attr( isset( $boost['end'] ) ? $boost['end'] : '13:00' ); ?>" />
                    </div>
                </div>
                <div class="sdawchfo-boost-note">
                    <span class="dashicons dashicons-clock"></span>
                    <?php esc_html_e( 'During this window, live status checks increase from every 5 minutes to every minute. Outside the window, normal 5-minute checks continue. Requires your server cron to run every minute.', 'sdaweb-channels-for-youtube' ); ?>
                </div>
            </div>
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label for="sdawchfo_thumbnail_quality"><?php esc_html_e( 'Thumbnail Quality', 'sdaweb-channels-for-youtube' ); ?></label>
        </th>
        <td>
            <select name="sdawchfo_thumbnail_quality" id="sdawchfo_thumbnail_quality">
                <?php $current_thumb = get_option( 'sdawchfo_thumbnail_quality', 'high' ); ?>
                <option value="medium" <?php selected( $current_thumb, 'medium' ); ?>><?php esc_html_e( 'Medium (320px)', 'sdaweb-channels-for-youtube' ); ?></option>
                <option value="high" <?php selected( $current_thumb, 'high' ); ?>><?php esc_html_e( 'High (480px)', 'sdaweb-channels-for-youtube' ); ?></option>
                <option value="maxres" <?php selected( $current_thumb, 'maxres' ); ?>><?php esc_html_e( 'Max Resolution (1280px)', 'sdaweb-channels-for-youtube' ); ?></option>
            </select>
        </td>
    </tr>
</table>

<?php submit_button(); ?>
