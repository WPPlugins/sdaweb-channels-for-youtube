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

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="sdawchfo_api_key"><?php esc_html_e( 'YouTube API Key', 'sdaweb-channels-for-youtube' ); ?></label>
                </th>
                <td>
                    <input type="text" name="sdawchfo_api_key" id="sdawchfo_api_key"
                           value="<?php echo esc_attr( get_option( 'sdawchfo_api_key', '' ) ); ?>"
                           class="regular-text sdawchfo-api-key-input" autocomplete="off"
                           style="-webkit-text-security: disc; text-security: disc;" />
                    <button type="button" class="button sdawchfo-toggle-key-btn" aria-label="<?php esc_attr_e( 'Show/hide API key', 'sdaweb-channels-for-youtube' ); ?>">
                        <span class="dashicons dashicons-visibility"></span>
                    </button>
                    <button type="button" class="button sdawchfo-test-api-btn">
                        <?php esc_html_e( 'Test Connection', 'sdaweb-channels-for-youtube' ); ?>
                    </button>
                    <span class="sdawchfo-test-result"></span>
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
                        $current = (int) get_option( 'sdawchfo_default_count', 12 );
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
                                <span class="dashicons dashicons-yes-alt"></span>
                                <?php esc_html_e( 'Server cron is configured correctly. WP-Cron is disabled and your server handles scheduling.', 'sdaweb-channels-for-youtube' ); ?>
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

        <h2><?php esc_html_e( 'Frontend Labels', 'sdaweb-channels-for-youtube' ); ?></h2>
        <p class="description"><?php esc_html_e( 'Customize the text shown to visitors. Leave a field empty to use the default.', 'sdaweb-channels-for-youtube' ); ?></p>

        <?php
        $saved_labels = get_option( 'sdawchfo_labels', array() );
        $label_fields = array(
            'load_more'      => __( 'Load More', 'sdaweb-channels-for-youtube' ),
            'loading'        => __( 'Loading...', 'sdaweb-channels-for-youtube' ),
            'no_videos'      => __( 'No videos found.', 'sdaweb-channels-for-youtube' ),
            'views'          => __( 'views', 'sdaweb-channels-for-youtube' ),
            'ago'            => __( 'ago', 'sdaweb-channels-for-youtube' ),
            'subscribers'    => __( 'subscribers', 'sdaweb-channels-for-youtube' ),
            'live'           => __( 'LIVE', 'sdaweb-channels-for-youtube' ),
            'short'          => __( 'Short', 'sdaweb-channels-for-youtube' ),
            'play_video'     => __( 'Play video', 'sdaweb-channels-for-youtube' ),
            'watch_lightbox' => __( 'Watch in lightbox', 'sdaweb-channels-for-youtube' ),
            'close'          => __( 'Close', 'sdaweb-channels-for-youtube' ),
            'previous_video' => __( 'Previous video', 'sdaweb-channels-for-youtube' ),
            'next_video'     => __( 'Next video', 'sdaweb-channels-for-youtube' ),
            'stop_video'     => __( 'Stop video', 'sdaweb-channels-for-youtube' ),
            'upcoming'       => __( 'UPCOMING', 'sdaweb-channels-for-youtube' ),
            'coming_up'      => __( 'Coming up', 'sdaweb-channels-for-youtube' ),
            'no_live_videos' => __( 'No live or upcoming streams right now.', 'sdaweb-channels-for-youtube' ),
            'starts_in'      => __( 'Starts in {time}', 'sdaweb-channels-for-youtube' ),
            'live_for'       => __( 'Live for {time}', 'sdaweb-channels-for-youtube' ),
            'channels'       => __( 'Channels', 'sdaweb-channels-for-youtube' ),
            'avatar_hint'    => __( 'Tap a channel to switch', 'sdaweb-channels-for-youtube' ),
            'live_now'       => __( 'Live now', 'sdaweb-channels-for-youtube' ),
        );

        $label_descriptions = array(
            'upcoming'   => __( 'Badge text shown on upcoming stream thumbnails.', 'sdaweb-channels-for-youtube' ),
            'coming_up'  => __( 'Section heading displayed above the list of upcoming streams.', 'sdaweb-channels-for-youtube' ),
            'live_now'   => __( 'Section heading displayed above live streams (only shown when both live and upcoming exist).', 'sdaweb-channels-for-youtube' ),
        );

        $label_toggles = array(
            'live_now'   => 'show_live_now_heading',
            'coming_up'  => 'show_coming_up_heading',
        );
        ?>
        <table class="form-table">
            <?php foreach ( $label_fields as $key => $default ) : ?>
                <tr>
                    <th scope="row">
                        <label for="sdawchfo_label_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $key ); ?></label>
                    </th>
                    <td>
                        <input type="text"
                               name="sdawchfo_labels[<?php echo esc_attr( $key ); ?>]"
                               id="sdawchfo_label_<?php echo esc_attr( $key ); ?>"
                               value="<?php echo esc_attr( isset( $saved_labels[ $key ] ) ? $saved_labels[ $key ] : '' ); ?>"
                               placeholder="<?php echo esc_attr( $default ); ?>"
                               class="regular-text" />
                        <?php if ( isset( $label_toggles[ $key ] ) ) :
                            $toggle_key = $label_toggles[ $key ];
                            $is_checked = isset( $saved_labels[ $toggle_key ] ) ? ( '1' === $saved_labels[ $toggle_key ] ) : true;
                        ?>
                            <label style="margin-left: 8px;">
                                <input type="hidden" name="sdawchfo_labels[<?php echo esc_attr( $toggle_key ); ?>]" value="0" />
                                <input type="checkbox" name="sdawchfo_labels[<?php echo esc_attr( $toggle_key ); ?>]" value="1" <?php checked( $is_checked ); ?> />
                                <?php esc_html_e( 'Show heading', 'sdaweb-channels-for-youtube' ); ?>
                            </label>
                        <?php endif; ?>
                        <?php if ( isset( $label_descriptions[ $key ] ) ) : ?>
                            <p class="description"><?php echo esc_html( $label_descriptions[ $key ] ); ?></p>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <?php submit_button(); ?>

        <h2><?php esc_html_e( 'Appearance', 'sdaweb-channels-for-youtube' ); ?></h2>
        <p class="description"><?php esc_html_e( 'Customize colors and styles for buttons and badges on the frontend.', 'sdaweb-channels-for-youtube' ); ?></p>

        <?php $saved_styles = get_option( 'sdawchfo_styles', array() ); ?>

        <table class="form-table sdawchfo-appearance-table">
            <!-- Play Button -->
            <tr>
                <th scope="row"><?php esc_html_e( 'Play Button', 'sdaweb-channels-for-youtube' ); ?></th>
                <td>
                    <?php
                    $play_visible = isset( $saved_styles['play_btn_visible'] ) ? $saved_styles['play_btn_visible'] : '1';
                    $play_size    = isset( $saved_styles['play_btn_size'] ) ? $saved_styles['play_btn_size'] : 'medium';
                    $play_shape   = isset( $saved_styles['play_btn_shape'] ) ? $saved_styles['play_btn_shape'] : 'rounded';
                    ?>

                    <div class="sdawchfo-appearance-row">
                        <div class="sdawchfo-color-fields">
                            <div class="sdawchfo-color-field">
                                <label><?php esc_html_e( 'Color', 'sdaweb-channels-for-youtube' ); ?></label>
                                <input type="text"
                                       name="sdawchfo_styles[play_btn_color]"
                                       value="<?php echo esc_attr( isset( $saved_styles['play_btn_color'] ) ? $saved_styles['play_btn_color'] : 'rgba(0, 0, 0, 0.65)' ); ?>"
                                       class="sdawchfo-color-picker"
                                       data-alpha-enabled="true"
                                       data-alpha-color-type="rgba"
                                       data-default-color="rgba(0, 0, 0, 0.65)" />
                            </div>
                            <div class="sdawchfo-color-field">
                                <label><?php esc_html_e( 'Hover Color', 'sdaweb-channels-for-youtube' ); ?></label>
                                <input type="text"
                                       name="sdawchfo_styles[play_btn_hover]"
                                       value="<?php echo esc_attr( isset( $saved_styles['play_btn_hover'] ) ? $saved_styles['play_btn_hover'] : '#ff0000' ); ?>"
                                       class="sdawchfo-color-picker"
                                       data-default-color="#ff0000" />
                            </div>
                        </div>

                        <div class="sdawchfo-style-field">
                            <label><?php esc_html_e( 'Shape', 'sdaweb-channels-for-youtube' ); ?></label>
                            <div class="sdawchfo-style-options" data-name="sdawchfo_styles[play_btn_shape]">
                                <label class="sdawchfo-style-option<?php echo esc_attr( $play_shape === 'rounded' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[play_btn_shape]" value="rounded" <?php checked( $play_shape, 'rounded' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-play-rounded">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"><polygon points="10,7 10,17 17,12" fill="currentColor"/></svg>
                                    </span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Rounded', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="sdawchfo-style-option<?php echo esc_attr( $play_shape === 'circle' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[play_btn_shape]" value="circle" <?php checked( $play_shape, 'circle' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-play-circle">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"><polygon points="10,7 10,17 17,12" fill="currentColor"/></svg>
                                    </span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Circle', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                            </div>
                        </div>

                        <div class="sdawchfo-style-field">
                            <label><?php esc_html_e( 'Size', 'sdaweb-channels-for-youtube' ); ?></label>
                            <div class="sdawchfo-style-options" data-name="sdawchfo_styles[play_btn_size]">
                                <label class="sdawchfo-style-option<?php echo esc_attr( $play_size === 'small' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[play_btn_size]" value="small" <?php checked( $play_size, 'small' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-play-sm">
                                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none"><polygon points="10,7 10,17 17,12" fill="currentColor"/></svg>
                                    </span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Small', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="sdawchfo-style-option<?php echo esc_attr( $play_size === 'medium' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[play_btn_size]" value="medium" <?php checked( $play_size, 'medium' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-play-md">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"><polygon points="10,7 10,17 17,12" fill="currentColor"/></svg>
                                    </span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Medium', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="sdawchfo-style-option<?php echo esc_attr( $play_size === 'large' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[play_btn_size]" value="large" <?php checked( $play_size, 'large' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-play-lg">
                                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none"><polygon points="10,7 10,17 17,12" fill="currentColor"/></svg>
                                    </span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Large', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 12px;">
                        <label>
                            <input type="checkbox" name="sdawchfo_styles[play_btn_visible]" value="1" <?php checked( $play_visible, '1' ); ?> />
                            <?php esc_html_e( 'Show play button on thumbnails', 'sdaweb-channels-for-youtube' ); ?>
                        </label>
                        <p class="description"><?php esc_html_e( 'Uncheck to hide the play button overlay. Thumbnails remain clickable.', 'sdaweb-channels-for-youtube' ); ?></p>
                    </div>
                </td>
            </tr>

            <!-- Load More Button -->
            <tr>
                <th scope="row"><?php esc_html_e( 'Load More Button', 'sdaweb-channels-for-youtube' ); ?></th>
                <td>
                    <div class="sdawchfo-appearance-row">
                        <div class="sdawchfo-color-fields">
                            <div class="sdawchfo-color-field">
                                <label><?php esc_html_e( 'Color', 'sdaweb-channels-for-youtube' ); ?></label>
                                <input type="text"
                                       name="sdawchfo_styles[load_more_color]"
                                       value="<?php echo esc_attr( isset( $saved_styles['load_more_color'] ) ? $saved_styles['load_more_color'] : '#6366f1' ); ?>"
                                       class="sdawchfo-color-picker"
                                       data-default-color="#6366f1" />
                            </div>
                            <div class="sdawchfo-color-field">
                                <label><?php esc_html_e( 'Hover Color', 'sdaweb-channels-for-youtube' ); ?></label>
                                <input type="text"
                                       name="sdawchfo_styles[load_more_hover]"
                                       value="<?php echo esc_attr( isset( $saved_styles['load_more_hover'] ) ? $saved_styles['load_more_hover'] : '#4f46e5' ); ?>"
                                       class="sdawchfo-color-picker"
                                       data-default-color="#4f46e5" />
                            </div>
                        </div>
                        <div class="sdawchfo-style-field">
                            <label><?php esc_html_e( 'Style', 'sdaweb-channels-for-youtube' ); ?></label>
                            <?php $load_more_style = isset( $saved_styles['load_more_style'] ) ? $saved_styles['load_more_style'] : 'outline'; ?>
                            <div class="sdawchfo-style-options" data-name="sdawchfo_styles[load_more_style]">
                                <label class="sdawchfo-style-option<?php echo esc_attr( $load_more_style === 'outline' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[load_more_style]" value="outline" <?php checked( $load_more_style, 'outline' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-btn-outline"><?php esc_html_e( 'Load More', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Outline', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="sdawchfo-style-option<?php echo esc_attr( $load_more_style === 'filled' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[load_more_style]" value="filled" <?php checked( $load_more_style, 'filled' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-btn-filled"><?php esc_html_e( 'Load More', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Filled', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="sdawchfo-style-option<?php echo esc_attr( $load_more_style === 'rounded' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[load_more_style]" value="rounded" <?php checked( $load_more_style, 'rounded' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-btn-rounded"><?php esc_html_e( 'Load More', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Rounded', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="sdawchfo-style-option<?php echo esc_attr( $load_more_style === 'minimal' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[load_more_style]" value="minimal" <?php checked( $load_more_style, 'minimal' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-btn-minimal"><?php esc_html_e( 'Load More', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Minimal', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>

            <!-- Live Badge -->
            <tr>
                <th scope="row"><?php esc_html_e( 'Live Badge', 'sdaweb-channels-for-youtube' ); ?></th>
                <td>
                    <div class="sdawchfo-appearance-row">
                        <div class="sdawchfo-color-field">
                            <label><?php esc_html_e( 'Color', 'sdaweb-channels-for-youtube' ); ?></label>
                            <input type="text"
                                   name="sdawchfo_styles[live_badge_color]"
                                   value="<?php echo esc_attr( isset( $saved_styles['live_badge_color'] ) ? $saved_styles['live_badge_color'] : '#e53e3e' ); ?>"
                                   class="sdawchfo-color-picker"
                                   data-default-color="#e53e3e" />
                        </div>
                        <div class="sdawchfo-style-field">
                            <label><?php esc_html_e( 'Style', 'sdaweb-channels-for-youtube' ); ?></label>
                            <?php $live_badge_style = isset( $saved_styles['live_badge_style'] ) ? $saved_styles['live_badge_style'] : 'pill'; ?>
                            <div class="sdawchfo-style-options" data-name="sdawchfo_styles[live_badge_style]">
                                <label class="sdawchfo-style-option<?php echo esc_attr( $live_badge_style === 'pill' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[live_badge_style]" value="pill" <?php checked( $live_badge_style, 'pill' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-badge-pill sdawchfo-preview-live"><?php esc_html_e( 'LIVE', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Pill', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="sdawchfo-style-option<?php echo esc_attr( $live_badge_style === 'square' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[live_badge_style]" value="square" <?php checked( $live_badge_style, 'square' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-badge-square sdawchfo-preview-live"><?php esc_html_e( 'LIVE', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Square', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="sdawchfo-style-option<?php echo esc_attr( $live_badge_style === 'outline' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[live_badge_style]" value="outline" <?php checked( $live_badge_style, 'outline' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-badge-outline sdawchfo-preview-live"><?php esc_html_e( 'LIVE', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Outline', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="sdawchfo-style-option<?php echo esc_attr( $live_badge_style === 'dot-only' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[live_badge_style]" value="dot-only" <?php checked( $live_badge_style, 'dot-only' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-badge-dot sdawchfo-preview-live"><span class="sdawchfo-dot"></span> <?php esc_html_e( 'LIVE', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Dot', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>

            <!-- Upcoming Badge -->
            <tr>
                <th scope="row"><?php esc_html_e( 'Upcoming Badge', 'sdaweb-channels-for-youtube' ); ?></th>
                <td>
                    <div class="sdawchfo-appearance-row">
                        <div class="sdawchfo-color-field">
                            <label><?php esc_html_e( 'Color', 'sdaweb-channels-for-youtube' ); ?></label>
                            <input type="text"
                                   name="sdawchfo_styles[upcoming_badge_color]"
                                   value="<?php echo esc_attr( isset( $saved_styles['upcoming_badge_color'] ) ? $saved_styles['upcoming_badge_color'] : '#3182ce' ); ?>"
                                   class="sdawchfo-color-picker"
                                   data-default-color="#3182ce" />
                        </div>
                        <div class="sdawchfo-style-field">
                            <label><?php esc_html_e( 'Style', 'sdaweb-channels-for-youtube' ); ?></label>
                            <?php $upcoming_badge_style = isset( $saved_styles['upcoming_badge_style'] ) ? $saved_styles['upcoming_badge_style'] : 'pill'; ?>
                            <div class="sdawchfo-style-options" data-name="sdawchfo_styles[upcoming_badge_style]">
                                <label class="sdawchfo-style-option<?php echo esc_attr( $upcoming_badge_style === 'pill' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[upcoming_badge_style]" value="pill" <?php checked( $upcoming_badge_style, 'pill' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-badge-pill sdawchfo-preview-upcoming"><?php esc_html_e( 'UPCOMING', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Pill', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="sdawchfo-style-option<?php echo esc_attr( $upcoming_badge_style === 'square' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[upcoming_badge_style]" value="square" <?php checked( $upcoming_badge_style, 'square' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-badge-square sdawchfo-preview-upcoming"><?php esc_html_e( 'UPCOMING', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Square', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="sdawchfo-style-option<?php echo esc_attr( $upcoming_badge_style === 'outline' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[upcoming_badge_style]" value="outline" <?php checked( $upcoming_badge_style, 'outline' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-badge-outline sdawchfo-preview-upcoming"><?php esc_html_e( 'UPCOMING', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Outline', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="sdawchfo-style-option<?php echo esc_attr( $upcoming_badge_style === 'dot-only' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[upcoming_badge_style]" value="dot-only" <?php checked( $upcoming_badge_style, 'dot-only' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-badge-dot sdawchfo-preview-upcoming"><span class="sdawchfo-dot"></span> <?php esc_html_e( 'UPCOMING', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Dot', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="sdawchfo-icon-picker-row">
                        <label><?php esc_html_e( 'Icon', 'sdaweb-channels-for-youtube' ); ?></label>
                        <?php $upcoming_icon = isset( $saved_styles['upcoming_icon'] ) ? $saved_styles['upcoming_icon'] : 'signal'; ?>
                        <div class="sdawchfo-icon-options" data-name="sdawchfo_styles[upcoming_icon]">
                            <label class="sdawchfo-icon-option<?php echo esc_attr( $upcoming_icon === 'none' ? ' selected' : '' ); ?>" title="<?php esc_attr_e( 'No icon', 'sdaweb-channels-for-youtube' ); ?>">
                                <input type="radio" name="sdawchfo_styles[upcoming_icon]" value="none" <?php checked( $upcoming_icon, 'none' ); ?> />
                                <span class="sdawchfo-icon-preview">
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="4" y1="4" x2="12" y2="12"/><line x1="12" y1="4" x2="4" y2="12"/></svg>
                                </span>
                                <span class="sdawchfo-icon-label"><?php esc_html_e( 'None', 'sdaweb-channels-for-youtube' ); ?></span>
                            </label>
                            <label class="sdawchfo-icon-option<?php echo esc_attr( $upcoming_icon === 'signal' ? ' selected' : '' ); ?>" title="<?php esc_attr_e( 'Broadcast signal', 'sdaweb-channels-for-youtube' ); ?>">
                                <input type="radio" name="sdawchfo_styles[upcoming_icon]" value="signal" <?php checked( $upcoming_icon, 'signal' ); ?> />
                                <span class="sdawchfo-icon-preview">
                                    <svg viewBox="0 0 16 16" fill="currentColor"><path d="M3.05 3.05a7 7 0 0 1 9.9 0l-.7.7a6 6 0 0 0-8.49 0l-.7-.7Zm2.12 2.12a4 4 0 0 1 5.66 0l-.7.71a3 3 0 0 0-4.24 0l-.72-.71ZM8 7a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z"/></svg>
                                </span>
                                <span class="sdawchfo-icon-label"><?php esc_html_e( 'Signal', 'sdaweb-channels-for-youtube' ); ?></span>
                            </label>
                            <label class="sdawchfo-icon-option<?php echo esc_attr( $upcoming_icon === 'clock' ? ' selected' : '' ); ?>" title="<?php esc_attr_e( 'Clock', 'sdaweb-channels-for-youtube' ); ?>">
                                <input type="radio" name="sdawchfo_styles[upcoming_icon]" value="clock" <?php checked( $upcoming_icon, 'clock' ); ?> />
                                <span class="sdawchfo-icon-preview">
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="8" r="6"/><path d="M8 4.5V8l2.5 1.5"/></svg>
                                </span>
                                <span class="sdawchfo-icon-label"><?php esc_html_e( 'Clock', 'sdaweb-channels-for-youtube' ); ?></span>
                            </label>
                            <label class="sdawchfo-icon-option<?php echo esc_attr( $upcoming_icon === 'calendar' ? ' selected' : '' ); ?>" title="<?php esc_attr_e( 'Calendar', 'sdaweb-channels-for-youtube' ); ?>">
                                <input type="radio" name="sdawchfo_styles[upcoming_icon]" value="calendar" <?php checked( $upcoming_icon, 'calendar' ); ?> />
                                <span class="sdawchfo-icon-preview">
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="12" height="11" rx="1.5"/><path d="M2 6.5h12"/><path d="M5.5 1.5v3"/><path d="M10.5 1.5v3"/></svg>
                                </span>
                                <span class="sdawchfo-icon-label"><?php esc_html_e( 'Calendar', 'sdaweb-channels-for-youtube' ); ?></span>
                            </label>
                            <label class="sdawchfo-icon-option<?php echo esc_attr( $upcoming_icon === 'bell' ? ' selected' : '' ); ?>" title="<?php esc_attr_e( 'Bell', 'sdaweb-channels-for-youtube' ); ?>">
                                <input type="radio" name="sdawchfo_styles[upcoming_icon]" value="bell" <?php checked( $upcoming_icon, 'bell' ); ?> />
                                <span class="sdawchfo-icon-preview">
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 13a2 2 0 0 0 4 0"/><path d="M4 7a4 4 0 0 1 8 0c0 2.5 1 4 1.5 4.5H2.5C3 11 4 9.5 4 7Z"/></svg>
                                </span>
                                <span class="sdawchfo-icon-label"><?php esc_html_e( 'Bell', 'sdaweb-channels-for-youtube' ); ?></span>
                            </label>
                            <label class="sdawchfo-icon-option<?php echo esc_attr( $upcoming_icon === 'play' ? ' selected' : '' ); ?>" title="<?php esc_attr_e( 'Play circle', 'sdaweb-channels-for-youtube' ); ?>">
                                <input type="radio" name="sdawchfo_styles[upcoming_icon]" value="play" <?php checked( $upcoming_icon, 'play' ); ?> />
                                <span class="sdawchfo-icon-preview">
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="8" r="6"/><path d="M6.5 5.5l4 2.5-4 2.5z" fill="currentColor" stroke="none"/></svg>
                                </span>
                                <span class="sdawchfo-icon-label"><?php esc_html_e( 'Play', 'sdaweb-channels-for-youtube' ); ?></span>
                            </label>
                        </div>
                    </div>
                </td>
            </tr>

            <!-- Active Tab -->
            <tr>
                <th scope="row"><?php esc_html_e( 'Active Tab', 'sdaweb-channels-for-youtube' ); ?></th>
                <td>
                    <div class="sdawchfo-appearance-row">
                        <div class="sdawchfo-color-field">
                            <label><?php esc_html_e( 'Color', 'sdaweb-channels-for-youtube' ); ?></label>
                            <input type="text"
                                   name="sdawchfo_styles[tab_active_color]"
                                   value="<?php echo esc_attr( isset( $saved_styles['tab_active_color'] ) ? $saved_styles['tab_active_color'] : '#6366f1' ); ?>"
                                   class="sdawchfo-color-picker"
                                   data-default-color="#6366f1" />
                        </div>
                        <div class="sdawchfo-style-field">
                            <label><?php esc_html_e( 'Style', 'sdaweb-channels-for-youtube' ); ?></label>
                            <?php $tab_style = isset( $saved_styles['tab_style'] ) ? $saved_styles['tab_style'] : 'subtle'; ?>
                            <div class="sdawchfo-style-options" data-name="sdawchfo_styles[tab_style]">
                                <label class="sdawchfo-style-option<?php echo esc_attr( $tab_style === 'subtle' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[tab_style]" value="subtle" <?php checked( $tab_style, 'subtle' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-tab-subtle"><?php esc_html_e( 'Channel', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Subtle Fill', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="sdawchfo-style-option<?php echo esc_attr( $tab_style === 'pill' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[tab_style]" value="pill" <?php checked( $tab_style, 'pill' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-tab-pill"><?php esc_html_e( 'Channel', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Pill', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="sdawchfo-style-option<?php echo esc_attr( $tab_style === 'card' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="sdawchfo_styles[tab_style]" value="card" <?php checked( $tab_style, 'card' ); ?> />
                                    <span class="sdawchfo-style-preview sdawchfo-preview-tab-card"><?php esc_html_e( 'Channel', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="sdawchfo-style-label"><?php esc_html_e( 'Card Lift', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>

            <!-- Tab Navigation Style -->
            <tr>
                <th scope="row"><?php esc_html_e( 'Tab Navigation', 'sdaweb-channels-for-youtube' ); ?></th>
                <td>
                    <p class="description" style="margin-bottom:10px;">
                        <?php esc_html_e( 'How channel tabs are navigated. Applies to all screen sizes.', 'sdaweb-channels-for-youtube' ); ?>
                    </p>
                    <?php $desktop_nav = isset( $saved_styles['desktop_nav'] ) ? $saved_styles['desktop_nav'] : 'scroll'; ?>
                    <div class="sdawchfo-style-options" data-name="sdawchfo_styles[desktop_nav]">
                        <label class="sdawchfo-style-option<?php echo esc_attr( $desktop_nav === 'scroll' ? ' selected' : '' ); ?>">
                            <input type="radio" name="sdawchfo_styles[desktop_nav]" value="scroll" <?php checked( $desktop_nav, 'scroll' ); ?> />
                            <span class="sdawchfo-style-preview sdawchfo-preview-nav-scroll">
                                <span class="sdawchfo-nav-preview-bar">
                                    <span class="sdawchfo-nav-pill active">&bull; A</span>
                                    <span class="sdawchfo-nav-pill">&bull; B</span>
                                    <span class="sdawchfo-nav-pill">&bull; C</span>
                                    <span class="sdawchfo-nav-arrow">&rsaquo;</span>
                                </span>
                            </span>
                            <span class="sdawchfo-style-label"><?php esc_html_e( 'Scroll', 'sdaweb-channels-for-youtube' ); ?></span>
                        </label>
                        <label class="sdawchfo-style-option<?php echo esc_attr( $desktop_nav === 'wrapping' ? ' selected' : '' ); ?>">
                            <input type="radio" name="sdawchfo_styles[desktop_nav]" value="wrapping" <?php checked( $desktop_nav, 'wrapping' ); ?> />
                            <span class="sdawchfo-style-preview sdawchfo-preview-nav-wrapping">
                                <span class="sdawchfo-nav-preview-wrap">
                                    <span class="sdawchfo-nav-pill active">&bull; A</span>
                                    <span class="sdawchfo-nav-pill">&bull; B</span>
                                    <span class="sdawchfo-nav-pill">&bull; C</span>
                                    <span class="sdawchfo-nav-pill">&bull; D</span>
                                    <span class="sdawchfo-nav-pill">&bull; E</span>
                                </span>
                            </span>
                            <span class="sdawchfo-style-label"><?php esc_html_e( 'Wrapping Pills', 'sdaweb-channels-for-youtube' ); ?></span>
                        </label>
                        <label class="sdawchfo-style-option<?php echo esc_attr( $desktop_nav === 'avatars' ? ' selected' : '' ); ?>">
                            <input type="radio" name="sdawchfo_styles[desktop_nav]" value="avatars" <?php checked( $desktop_nav, 'avatars' ); ?> />
                            <span class="sdawchfo-style-preview sdawchfo-preview-nav-avatars">
                                <span class="sdawchfo-nav-preview-bar">
                                    <span class="sdawchfo-nav-avatar active"></span>
                                    <span class="sdawchfo-nav-avatar"></span>
                                    <span class="sdawchfo-nav-avatar"></span>
                                    <span class="sdawchfo-nav-avatar"></span>
                                    <span class="sdawchfo-nav-avatar"></span>
                                </span>
                            </span>
                            <span class="sdawchfo-style-label"><?php esc_html_e( 'Avatar Strip', 'sdaweb-channels-for-youtube' ); ?></span>
                        </label>
                    </div>
                </td>
            </tr>

            <!-- Avatar Label Truncation (shown when Avatar Strip is selected) -->
            <tr class="sdawchfo-avatar-label-dir-row"<?php echo esc_attr( $desktop_nav !== 'avatars' ? ' style="display:none"' : '' ); ?>>
                <th scope="row"><?php esc_html_e( 'Channel Name Truncation', 'sdaweb-channels-for-youtube' ); ?></th>
                <td>
                    <p class="description" style="margin-bottom:10px;">
                        <?php esc_html_e( 'When channel names are too long, which part to show on desktop.', 'sdaweb-channels-for-youtube' ); ?>
                    </p>
                    <?php $label_dir = isset( $saved_styles['avatar_label_dir'] ) ? $saved_styles['avatar_label_dir'] : 'end'; ?>
                    <div class="sdawchfo-style-options" data-name="sdawchfo_styles[avatar_label_dir]">
                        <label class="sdawchfo-style-option<?php echo esc_attr( $label_dir === 'start' ? ' selected' : '' ); ?>">
                            <input type="radio" name="sdawchfo_styles[avatar_label_dir]" value="start" <?php checked( $label_dir, 'start' ); ?> />
                            <span class="sdawchfo-style-preview sdawchfo-preview-truncation">
                                <span class="sdawchfo-trunc-demo">
                                    <span class="sdawchfo-trunc-avatar"></span>
                                    <span class="sdawchfo-trunc-name">Adventist...</span>
                                </span>
                            </span>
                            <span class="sdawchfo-style-label"><?php esc_html_e( 'Show beginning', 'sdaweb-channels-for-youtube' ); ?></span>
                        </label>
                        <label class="sdawchfo-style-option<?php echo esc_attr( $label_dir === 'end' ? ' selected' : '' ); ?>">
                            <input type="radio" name="sdawchfo_styles[avatar_label_dir]" value="end" <?php checked( $label_dir, 'end' ); ?> />
                            <span class="sdawchfo-style-preview sdawchfo-preview-truncation">
                                <span class="sdawchfo-trunc-demo">
                                    <span class="sdawchfo-trunc-avatar"></span>
                                    <span class="sdawchfo-trunc-name">...Bergen</span>
                                </span>
                            </span>
                            <span class="sdawchfo-style-label"><?php esc_html_e( 'Show end', 'sdaweb-channels-for-youtube' ); ?></span>
                        </label>
                    </div>
                </td>
            </tr>

            <!-- Scheduled Time Text -->
            <tr>
                <th scope="row">
                    <label><?php esc_html_e( '"Starts in" Text', 'sdaweb-channels-for-youtube' ); ?></label>
                </th>
                <td>
                    <div class="sdawchfo-color-field">
                        <input type="text"
                               name="sdawchfo_styles[scheduled_time_color]"
                               value="<?php echo esc_attr( isset( $saved_styles['scheduled_time_color'] ) ? $saved_styles['scheduled_time_color'] : '#3182ce' ); ?>"
                               class="sdawchfo-color-picker"
                               data-default-color="#3182ce" />
                    </div>
                    <p class="description"><?php esc_html_e( 'Color for the countdown text below upcoming stream thumbnails.', 'sdaweb-channels-for-youtube' ); ?></p>
                </td>
            </tr>

            <!-- Live Since Text -->
            <tr>
                <th scope="row">
                    <label><?php esc_html_e( '"Live for" Text', 'sdaweb-channels-for-youtube' ); ?></label>
                </th>
                <td>
                    <div class="sdawchfo-color-field">
                        <input type="text"
                               name="sdawchfo_styles[live_since_color]"
                               value="<?php echo esc_attr( isset( $saved_styles['live_since_color'] ) ? $saved_styles['live_since_color'] : '#e53e3e' ); ?>"
                               class="sdawchfo-color-picker"
                               data-default-color="#e53e3e" />
                    </div>
                    <p class="description"><?php esc_html_e( 'Color for the elapsed time text below live stream thumbnails.', 'sdaweb-channels-for-youtube' ); ?></p>
                </td>
            </tr>
        </table>

        <?php submit_button(); ?>
    </form>

    <!-- Plugin Overview -->
    <div class="sdawchfo-card">
        <div class="sdawchfo-card-header sdawchfo-toggle" data-target="sdawchfo-overview">
            <span class="dashicons dashicons-info-outline sdawchfo-card-icon"></span>
            <h2><?php esc_html_e( 'Plugin Overview', 'sdaweb-channels-for-youtube' ); ?></h2>
            <span class="dashicons dashicons-arrow-down-alt2 sdawchfo-toggle-icon"></span>
        </div>
        <div class="sdawchfo-card-body" id="sdawchfo-overview">
            <p class="sdawchfo-intro"><?php esc_html_e( 'Display YouTube channels on your WordPress site with responsive layouts, live stream support, and built-in video playback. Add any number of public channels using a single API key. All video data is cached locally — visitor page views use zero API quota.', 'sdaweb-channels-for-youtube' ); ?></p>

            <!-- Overview Tabs -->
            <div class="sdawchfo-ov-tabs">
                <button type="button" class="sdawchfo-ov-tab sdawchfo-ov-tab-active" data-ov-tab="layouts"><?php esc_html_e( 'Layouts', 'sdaweb-channels-for-youtube' ); ?></button>
                <button type="button" class="sdawchfo-ov-tab" data-ov-tab="players"><?php esc_html_e( 'Players', 'sdaweb-channels-for-youtube' ); ?></button>
                <button type="button" class="sdawchfo-ov-tab" data-ov-tab="live"><?php esc_html_e( 'Live Streams', 'sdaweb-channels-for-youtube' ); ?></button>
                <button type="button" class="sdawchfo-ov-tab" data-ov-tab="customize"><?php esc_html_e( 'Customize', 'sdaweb-channels-for-youtube' ); ?></button>
                <button type="button" class="sdawchfo-ov-tab" data-ov-tab="privacy"><?php esc_html_e( 'Privacy', 'sdaweb-channels-for-youtube' ); ?></button>
                <button type="button" class="sdawchfo-ov-tab" data-ov-tab="management"><?php esc_html_e( 'Management', 'sdaweb-channels-for-youtube' ); ?></button>
                <button type="button" class="sdawchfo-ov-tab" data-ov-tab="shortcodes"><?php esc_html_e( 'Shortcodes', 'sdaweb-channels-for-youtube' ); ?></button>
            </div>

            <!-- Tab: Layouts -->
            <div class="sdawchfo-ov-panel sdawchfo-ov-panel-active" data-ov-panel="layouts">
                <p class="sdawchfo-ov-intro"><?php esc_html_e( 'Three responsive layout modes for displaying videos on any screen size.', 'sdaweb-channels-for-youtube' ); ?></p>
                <div class="sdawchfo-features-grid">
                    <div class="sdawchfo-feature sdawchfo-feature-rich">
                        <span class="dashicons dashicons-grid-view"></span>
                        <div>
                            <strong><?php esc_html_e( 'Grid', 'sdaweb-channels-for-youtube' ); ?></strong>
                            <span><?php esc_html_e( 'Responsive multi-column grid (1–4 columns). Automatically adapts to mobile, tablet, and desktop.', 'sdaweb-channels-for-youtube' ); ?></span>
                        </div>
                    </div>
                    <div class="sdawchfo-feature sdawchfo-feature-rich">
                        <span class="dashicons dashicons-category"></span>
                        <div>
                            <strong><?php esc_html_e( 'Tabs', 'sdaweb-channels-for-youtube' ); ?></strong>
                            <span><?php esc_html_e( 'Channel-tabbed interface with three navigation modes: horizontal scroll, wrapping pills, or avatar strip with smart name truncation.', 'sdaweb-channels-for-youtube' ); ?></span>
                        </div>
                    </div>
                    <div class="sdawchfo-feature sdawchfo-feature-rich">
                        <span class="dashicons dashicons-slides"></span>
                        <div>
                            <strong><?php esc_html_e( 'Slider', 'sdaweb-channels-for-youtube' ); ?></strong>
                            <span><?php esc_html_e( 'Horizontal carousel with arrow navigation and scroll snap. Channel headers separate each group.', 'sdaweb-channels-for-youtube' ); ?></span>
                        </div>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-smartphone"></span>
                        <span><?php esc_html_e( 'Landscape mobile optimization: horizontal cards for live streams, 2-column grid for regular content', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-arrow-down-alt"></span>
                        <span><?php esc_html_e( 'Load More pagination with configurable batch size', 'sdaweb-channels-for-youtube' ); ?>
                            <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'Pagination splits a long list of videos into smaller batches. Visitors click a button to load the next set without reloading the page.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Tab: Players -->
            <div class="sdawchfo-ov-panel" data-ov-panel="players">
                <p class="sdawchfo-ov-intro"><?php esc_html_e( 'Four player modes control how videos play on your site. Set per shortcode or globally.', 'sdaweb-channels-for-youtube' ); ?></p>
                <div class="sdawchfo-features-grid">
                    <div class="sdawchfo-feature sdawchfo-feature-rich">
                        <span class="dashicons dashicons-desktop"></span>
                        <div>
                            <strong><?php esc_html_e( 'Auto (default)', 'sdaweb-channels-for-youtube' ); ?></strong>
                            <span><?php esc_html_e( 'Adapts to screen size — plays inline on desktop and opens a lightbox on mobile. Best for mixed audiences.', 'sdaweb-channels-for-youtube' ); ?></span>
                        </div>
                    </div>
                    <div class="sdawchfo-feature sdawchfo-feature-rich">
                        <span class="dashicons dashicons-format-video"></span>
                        <div>
                            <strong><?php esc_html_e( 'Lightbox', 'sdaweb-channels-for-youtube' ); ?>
                                <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'A lightbox is an overlay that dims the page and plays the video in a floating window above the content.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                            </strong>
                            <span><?php esc_html_e( 'Fullscreen overlay with prev/next navigation, keyboard shortcuts (arrow keys, Escape), and swipe gestures.', 'sdaweb-channels-for-youtube' ); ?></span>
                        </div>
                    </div>
                    <div class="sdawchfo-feature sdawchfo-feature-rich">
                        <span class="dashicons dashicons-video-alt3"></span>
                        <div>
                            <strong><?php esc_html_e( 'Inline', 'sdaweb-channels-for-youtube' ); ?></strong>
                            <span><?php esc_html_e( 'Play directly inside the video card. An expand button opens the lightbox for full-size viewing.', 'sdaweb-channels-for-youtube' ); ?></span>
                        </div>
                    </div>
                    <div class="sdawchfo-feature sdawchfo-feature-rich">
                        <span class="dashicons dashicons-external"></span>
                        <div>
                            <strong><?php esc_html_e( 'Link', 'sdaweb-channels-for-youtube' ); ?></strong>
                            <span><?php esc_html_e( 'Opens the video on YouTube in a new tab. No on-site playback — useful when you want to drive traffic to YouTube.', 'sdaweb-channels-for-youtube' ); ?></span>
                        </div>
                    </div>
                    <div class="sdawchfo-feature sdawchfo-feature-rich">
                        <span class="dashicons dashicons-smartphone"></span>
                        <div>
                            <strong><?php esc_html_e( 'Mobile Bottom Sheet', 'sdaweb-channels-for-youtube' ); ?>
                                <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'A bottom sheet is a panel that slides up from the bottom of the screen — like YouTube\'s own mobile player.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                            </strong>
                            <span><?php esc_html_e( 'Touch-optimized player that slides up from the bottom. Swipe down to dismiss, swipe left/right to navigate.', 'sdaweb-channels-for-youtube' ); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Live Streams -->
            <div class="sdawchfo-ov-panel" data-ov-panel="live">
                <p class="sdawchfo-ov-intro"><?php esc_html_e( 'Automatic detection and display of live broadcasts and scheduled upcoming streams.', 'sdaweb-channels-for-youtube' ); ?></p>
                <div class="sdawchfo-features-grid">
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-controls-record"></span>
                        <span><?php esc_html_e( 'Automatic detection of live broadcasts and scheduled upcoming streams', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-sort"></span>
                        <span><?php esc_html_e( 'Smart sorting: live streams first, then upcoming sorted by proximity to current time', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-visibility"></span>
                        <span><?php esc_html_e( 'Live badge with concurrent viewer count, upcoming badge with countdown timer', 'sdaweb-channels-for-youtube' ); ?>
                            <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'Concurrent viewers is the number of people watching a live stream right now.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                        </span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-clock"></span>
                        <span><?php esc_html_e( '5-minute background polling keeps live status current (1-minute with Broadcast Boost)', 'sdaweb-channels-for-youtube' ); ?>
                            <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'Broadcast Boost is a turbo mode that checks for live streams every minute instead of every 5, during a time window you choose. Configure it in the settings above.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                        </span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-rss"></span>
                        <span><?php esc_html_e( 'RSS feed discovery catches scheduled broadcasts at zero API quota cost', 'sdaweb-channels-for-youtube' ); ?>
                            <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'RSS is a public data feed from YouTube that lists recent videos. The plugin reads it for free — no API key needed, no quota used.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                        </span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-shield"></span>
                        <span><?php esc_html_e( 'Stale guard: upcoming streams auto-expire after 6 hours, live streams after 24 hours', 'sdaweb-channels-for-youtube' ); ?>
                            <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'The stale guard automatically resets streams that are stuck as &quot;live&quot; or &quot;upcoming&quot; long past their scheduled time, so your site never shows outdated status.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                        </span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-heading"></span>
                        <span><?php esc_html_e( 'Toggleable "Live now" and "Coming up" section headings in the live shortcode', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-hidden"></span>
                        <span><?php esc_html_e( 'Live and upcoming streams are automatically excluded from regular shortcodes', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                </div>
            </div>

            <!-- Tab: Customize -->
            <div class="sdawchfo-ov-panel" data-ov-panel="customize">
                <p class="sdawchfo-ov-intro"><?php esc_html_e( 'Tailor the look and language of every frontend element to match your site.', 'sdaweb-channels-for-youtube' ); ?></p>
                <div class="sdawchfo-features-grid">
                    <div class="sdawchfo-feature sdawchfo-feature-rich">
                        <span class="dashicons dashicons-translation"></span>
                        <div>
                            <strong><?php esc_html_e( 'Frontend Labels', 'sdaweb-channels-for-youtube' ); ?></strong>
                            <span><?php esc_html_e( '26 customizable text strings — buttons, badges, headings, and status messages. Full translation support via .pot file.', 'sdaweb-channels-for-youtube' ); ?></span>
                        </div>
                    </div>
                    <div class="sdawchfo-feature sdawchfo-feature-rich">
                        <span class="dashicons dashicons-art"></span>
                        <div>
                            <strong><?php esc_html_e( 'Appearance Styles', 'sdaweb-channels-for-youtube' ); ?></strong>
                            <span><?php esc_html_e( '17 style settings with color pickers: Load More button (4 styles), live/upcoming badges (4 styles each), tab colors, and time text colors.', 'sdaweb-channels-for-youtube' ); ?></span>
                        </div>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-columns"></span>
                        <span><?php esc_html_e( 'Tab navigation modes: horizontal scroll, wrapping pills, or avatar strip with name truncation', 'sdaweb-channels-for-youtube' ); ?>
                            <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'Avatar strip is a compact row of circular channel profile pictures used for navigation instead of text tabs.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                        </span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-tag"></span>
                        <span><?php esc_html_e( 'Upcoming badge icons: choose from 6 icon options (signal, clock, calendar, bell, play, or none)', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-admin-customizer"></span>
                        <span><?php esc_html_e( 'Dark theme support via CSS custom property (--sdawchfo-card-bg)', 'sdaweb-channels-for-youtube' ); ?>
                            <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'A CSS custom property is a color variable your theme can override. Set --sdawchfo-card-bg to match dark backgrounds.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                        </span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-heading"></span>
                        <span><?php esc_html_e( 'Show/hide toggles for "Live now" and "Coming up" section headings', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                </div>
            </div>

            <!-- Tab: Privacy -->
            <div class="sdawchfo-ov-panel" data-ov-panel="privacy">
                <p class="sdawchfo-ov-intro"><?php esc_html_e( 'Built with privacy and performance in mind — no tracking, no cookies, minimal external requests.', 'sdaweb-channels-for-youtube' ); ?></p>
                <div class="sdawchfo-features-grid">
                    <div class="sdawchfo-feature sdawchfo-feature-rich">
                        <span class="dashicons dashicons-database"></span>
                        <div>
                            <strong><?php esc_html_e( 'Local Cache', 'sdaweb-channels-for-youtube' ); ?>
                                <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'A cache is a local copy of your video data stored in your WordPress database, so pages load instantly without contacting YouTube every time.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                            </strong>
                            <span><?php esc_html_e( 'All video data is stored in your local database. Visitor page views make zero external API calls.', 'sdaweb-channels-for-youtube' ); ?></span>
                        </div>
                    </div>
                    <div class="sdawchfo-feature sdawchfo-feature-rich">
                        <span class="dashicons dashicons-privacy"></span>
                        <div>
                            <strong><?php esc_html_e( 'Privacy-Enhanced Embeds', 'sdaweb-channels-for-youtube' ); ?>
                                <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'youtube-nocookie.com is YouTube\'s special embed URL that does not set tracking cookies on your visitors\' browsers.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                            </strong>
                            <span><?php esc_html_e( 'YouTube embeds use the privacy-enhanced youtube-nocookie.com domain. No tracking cookies are set.', 'sdaweb-channels-for-youtube' ); ?></span>
                        </div>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-controls-play"></span>
                        <span><?php esc_html_e( 'Click-to-load: YouTube embeds load only when a visitor clicks play', 'sdaweb-channels-for-youtube' ); ?>
                            <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'An embed is a YouTube video player inserted directly into your page. Click-to-load means no YouTube code runs until the visitor actually wants to watch.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                        </span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-performance"></span>
                        <span><?php esc_html_e( 'Lazy loading: thumbnail images load only when they scroll into view', 'sdaweb-channels-for-youtube' ); ?>
                            <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'Lazy loading defers image downloads until the visitor scrolls near them, making pages load faster — especially with many videos.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                        </span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-no"></span>
                        <span><?php esc_html_e( 'No cookies are set and no visitor data is sent to third parties', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-dashboard"></span>
                        <span><?php esc_html_e( 'API quota optimized: batch requests, RSS discovery, and multi-level caching minimize YouTube API usage', 'sdaweb-channels-for-youtube' ); ?>
                            <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'API quota is the daily limit on how many requests you can make to YouTube (10,000 units free). This plugin is designed to use as few units as possible.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Tab: Management -->
            <div class="sdawchfo-ov-panel" data-ov-panel="management">
                <p class="sdawchfo-ov-intro"><?php esc_html_e( 'Tools for managing channels, refreshing data, and integrating with your site.', 'sdaweb-channels-for-youtube' ); ?></p>
                <div class="sdawchfo-features-grid">
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-plus-alt2"></span>
                        <span><?php esc_html_e( 'Add channels by URL, handle (@username), or channel ID', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-sort"></span>
                        <span><?php esc_html_e( 'Drag-and-drop channel reordering controls tab and section display order', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-nametag"></span>
                        <span><?php esc_html_e( 'Custom labels per channel for friendly display names', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-update"></span>
                        <span><?php esc_html_e( 'Automatic caching with configurable 1–24 hour refresh intervals', 'sdaweb-channels-for-youtube' ); ?>
                            <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'Caching stores video data locally so your pages load instantly. The refresh interval controls how often the plugin fetches fresh data from YouTube.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                        </span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-controls-repeat"></span>
                        <span><?php esc_html_e( 'Manual refresh per channel or all channels at once', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-trash"></span>
                        <span><?php esc_html_e( 'Automatic cleanup of private and deleted videos from cache', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-block-default"></span>
                        <span><?php esc_html_e( 'Gutenberg block with live preview and inspector controls', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-shortcode"></span>
                        <span><?php esc_html_e( 'Visual shortcode builder — no coding required', 'sdaweb-channels-for-youtube' ); ?>
                            <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'A shortcode is a small tag like [sdawchfo_live] you paste into any page to display content. The builder generates the tag for you.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                        </span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-migrate"></span>
                        <span><?php esc_html_e( 'Import/export channels and settings as JSON for easy migration', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-rest-api"></span>
                        <span><?php esc_html_e( 'REST API endpoints for custom and headless integrations', 'sdaweb-channels-for-youtube' ); ?>
                            <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'REST API endpoints let other developers or themes fetch your channel and video data programmatically, e.g. for custom page builders or mobile apps.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                        </span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-chart-bar"></span>
                        <span><?php esc_html_e( 'Video stats: views, likes, duration, publish date, and Shorts detection', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-clock"></span>
                        <span><?php esc_html_e( 'Server cron setup guidance with auto-detection of current status', 'sdaweb-channels-for-youtube' ); ?>
                            <span class="sdawchfo-tip" data-tip="<?php esc_attr_e( 'A cron job is a scheduled background task that runs automatically at set intervals — like a timer that refreshes your videos even when nobody is visiting your site.', 'sdaweb-channels-for-youtube' ); ?>">&#9432;</span>
                        </span>
                    </div>
                    <div class="sdawchfo-feature">
                        <span class="dashicons dashicons-info-outline"></span>
                        <span><?php esc_html_e( 'Quick-access links at the top of Settings for Overview, API Key Guide, and Import/Export', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                </div>
            </div>

            <!-- Tab: Shortcodes -->
            <div class="sdawchfo-ov-panel" data-ov-panel="shortcodes">
                <p class="sdawchfo-ov-intro"><?php esc_html_e( 'Four shortcodes cover every use case. Use the Shortcode Builder on the Dashboard for a visual interface.', 'sdaweb-channels-for-youtube' ); ?></p>

                <div class="sdawchfo-shortcode-cards">
                    <div class="sdawchfo-sc-card">
                        <code class="sdawchfo-sc-name">[sdawchfo_channel]</code>
                        <p><?php esc_html_e( 'Videos from a single channel. Identify by id, handle, or custom label.', 'sdaweb-channels-for-youtube' ); ?></p>
                    </div>
                    <div class="sdawchfo-sc-card">
                        <code class="sdawchfo-sc-name">[sdawchfo_channels]</code>
                        <p><?php esc_html_e( 'Multiple channels in grid, tabs, or slider layout with optional channel filtering.', 'sdaweb-channels-for-youtube' ); ?></p>
                    </div>
                    <div class="sdawchfo-sc-card">
                        <code class="sdawchfo-sc-name">[sdawchfo_feed]</code>
                        <p><?php esc_html_e( 'Combined feed mixing videos from all channels, sorted by date or popularity.', 'sdaweb-channels-for-youtube' ); ?></p>
                    </div>
                    <div class="sdawchfo-sc-card">
                        <code class="sdawchfo-sc-name">[sdawchfo_live]</code>
                        <p><?php esc_html_e( 'Live and upcoming streams sorted by proximity to now, with badges, countdown, and customizable empty-state message.', 'sdaweb-channels-for-youtube' ); ?></p>
                    </div>
                </div>

                <h3><?php esc_html_e( 'Shortcode Attributes', 'sdaweb-channels-for-youtube' ); ?></h3>
                <table class="sdawchfo-ref-table">
                    <thead>
                        <tr>
                            <th><?php esc_html_e( 'Attribute', 'sdaweb-channels-for-youtube' ); ?></th>
                            <th><?php esc_html_e( 'Default', 'sdaweb-channels-for-youtube' ); ?></th>
                            <th><?php esc_html_e( 'Description', 'sdaweb-channels-for-youtube' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td><code>id</code></td><td><span class="sdawchfo-na">—</span></td><td><?php esc_html_e( 'YouTube channel ID (e.g. UCxxxxxx)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>handle</code></td><td><span class="sdawchfo-na">—</span></td><td><?php esc_html_e( 'YouTube handle without @ (e.g. mkbhd)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>label</code></td><td><span class="sdawchfo-na">—</span></td><td><?php esc_html_e( 'Custom label assigned to a channel in the admin', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>ids</code></td><td><span class="sdawchfo-na">—</span></td><td><?php esc_html_e( 'Comma-separated channel IDs for multi-channel shortcodes', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>count</code></td><td><code>50</code></td><td><?php esc_html_e( 'Maximum number of videos to fetch (up to 100)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>columns</code></td><td><code>3</code></td><td><?php esc_html_e( 'Number of grid columns (1–4)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>layout</code></td><td><code>grid</code></td><td><?php esc_html_e( 'Layout mode: grid, tabs, or slider', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>sort</code></td><td><code>recent</code></td><td><?php esc_html_e( 'Sort order: recent or popular', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>player</code></td><td><code>auto</code></td><td><?php esc_html_e( 'Video player: auto (inline on desktop, lightbox on mobile), lightbox (always overlay), inline (play in card), or link (open on YouTube)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>pagination</code></td><td><code>none</code></td><td><?php esc_html_e( 'Pagination: none or loadmore', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>per_page</code></td><td><code>12</code></td><td><?php esc_html_e( 'Videos per Load More batch (only with pagination="loadmore")', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>show_stats</code></td><td><code>true</code></td><td><?php esc_html_e( 'Show view count and publish date on video cards', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>show_duration</code></td><td><code>true</code></td><td><?php esc_html_e( 'Show video duration badge on thumbnails', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>show_channel</code></td><td><code>false</code></td><td><?php esc_html_e( 'Show channel name on each video card', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>live_only</code></td><td><code>false</code></td><td><?php esc_html_e( 'Show only live and upcoming streams', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>empty_message</code></td><td><span class="sdawchfo-na">—</span></td><td><?php esc_html_e( 'Custom message when no live streams are found (sdawchfo_live only)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    </tbody>
                </table>

                <h3><?php esc_html_e( 'Examples', 'sdaweb-channels-for-youtube' ); ?></h3>
                <div class="sdawchfo-examples">
                    <div class="sdawchfo-example">
                        <code>[sdawchfo_channel handle="mkbhd" count="6" columns="3"]</code>
                        <span><?php esc_html_e( '6 latest videos from MKBHD in a 3-column grid', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-example">
                        <code>[sdawchfo_channels layout="tabs"]</code>
                        <span><?php esc_html_e( 'All channels in a tabbed interface', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-example">
                        <code>[sdawchfo_feed count="24" sort="popular"]</code>
                        <span><?php esc_html_e( 'Top 24 most-viewed videos across all channels', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-example">
                        <code>[sdawchfo_channel handle="mkbhd" player="inline" pagination="loadmore" per_page="6"]</code>
                        <span><?php esc_html_e( 'Inline playback with Load More showing 6 videos at a time', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-example">
                        <code>[sdawchfo_live]</code>
                        <span><?php esc_html_e( 'All live and upcoming streams across every channel', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-example">
                        <code>[sdawchfo_live ids="UCabc,UCxyz" empty_message="No streams scheduled."]</code>
                        <span><?php esc_html_e( 'Live streams from specific channels with custom empty message', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-example">
                        <code>[sdawchfo_channels layout="slider" columns="4" show_channel="true"]</code>
                        <span><?php esc_html_e( 'All channels in slider layout with channel names visible', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- API Key Guide -->
    <div class="sdawchfo-card">
        <div class="sdawchfo-card-header sdawchfo-toggle" data-target="sdawchfo-api-guide">
            <span class="dashicons dashicons-admin-network sdawchfo-card-icon"></span>
            <h2><?php esc_html_e( 'How to Get a YouTube API Key', 'sdaweb-channels-for-youtube' ); ?></h2>
            <span class="dashicons dashicons-arrow-down-alt2 sdawchfo-toggle-icon"></span>
        </div>
        <div class="sdawchfo-card-body" id="sdawchfo-api-guide">
            <p class="sdawchfo-intro"><?php esc_html_e( 'A YouTube API key is free and lets this plugin fetch video data from any public YouTube channel. Google provides 10,000 quota units per day at no cost — enough for most sites.', 'sdaweb-channels-for-youtube' ); ?></p>

            <div class="sdawchfo-steps">
                <div class="sdawchfo-step">
                    <div class="sdawchfo-step-number">1</div>
                    <div class="sdawchfo-step-body">
                        <h4><?php esc_html_e( 'Sign in to Google Cloud Console', 'sdaweb-channels-for-youtube' ); ?></h4>
                        <ol>
                            <li>
                                <?php
                                printf(
                                    wp_kses(
                                        /* translators: %s: URL to Google Cloud Console */
                                        __( 'Go to <a href="%s" target="_blank">console.cloud.google.com</a>', 'sdaweb-channels-for-youtube' ),
                                        array( 'a' => array( 'href' => array(), 'target' => array() ) )
                                    ),
                                    'https://console.cloud.google.com/'
                                );
                                ?>
                            </li>
                            <li><?php esc_html_e( 'Sign in with any Google account (Gmail or Google Workspace).', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Accept the Terms of Service if prompted.', 'sdaweb-channels-for-youtube' ); ?></li>
                        </ol>
                    </div>
                </div>

                <div class="sdawchfo-step">
                    <div class="sdawchfo-step-number">2</div>
                    <div class="sdawchfo-step-body">
                        <h4><?php esc_html_e( 'Create a Project', 'sdaweb-channels-for-youtube' ); ?></h4>
                        <ol>
                            <li><?php esc_html_e( 'Click the project dropdown at the top of the page.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Click "New Project" in the top-right of the dialog.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Enter a name (e.g. "My WordPress Site") and click "Create".', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Select your new project from the dropdown.', 'sdaweb-channels-for-youtube' ); ?></li>
                        </ol>
                    </div>
                </div>

                <div class="sdawchfo-step">
                    <div class="sdawchfo-step-number">3</div>
                    <div class="sdawchfo-step-body">
                        <h4><?php esc_html_e( 'Enable the YouTube Data API v3', 'sdaweb-channels-for-youtube' ); ?></h4>
                        <ol>
                            <li>
                                <?php
                                printf(
                                    wp_kses(
                                        /* translators: %s: URL to YouTube Data API library page */
                                        __( 'Go to <a href="%s" target="_blank">APIs &amp; Services &rarr; Library</a>', 'sdaweb-channels-for-youtube' ),
                                        array( 'a' => array( 'href' => array(), 'target' => array() ) )
                                    ),
                                    'https://console.cloud.google.com/apis/library'
                                );
                                ?>
                            </li>
                            <li><?php esc_html_e( 'Search for "YouTube Data API v3".', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Click on it, then click the blue "Enable" button.', 'sdaweb-channels-for-youtube' ); ?></li>
                        </ol>
                    </div>
                </div>

                <div class="sdawchfo-step">
                    <div class="sdawchfo-step-number">4</div>
                    <div class="sdawchfo-step-body">
                        <h4><?php esc_html_e( 'Create an API Key', 'sdaweb-channels-for-youtube' ); ?></h4>
                        <ol>
                            <li>
                                <?php
                                printf(
                                    wp_kses(
                                        /* translators: %s: URL to Google Cloud credentials page */
                                        __( 'Go to <a href="%s" target="_blank">APIs &amp; Services &rarr; Credentials</a>', 'sdaweb-channels-for-youtube' ),
                                        array( 'a' => array( 'href' => array(), 'target' => array() ) )
                                    ),
                                    'https://console.cloud.google.com/apis/credentials'
                                );
                                ?>
                            </li>
                            <li><?php esc_html_e( 'Click "+ Create Credentials" at the top.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Select "API key" from the dropdown.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Copy the key and paste it into the field above.', 'sdaweb-channels-for-youtube' ); ?></li>
                        </ol>
                    </div>
                </div>

                <div class="sdawchfo-step">
                    <div class="sdawchfo-step-number">5</div>
                    <div class="sdawchfo-step-body">
                        <h4><?php esc_html_e( 'Restrict Your API Key (Recommended)', 'sdaweb-channels-for-youtube' ); ?></h4>
                        <p class="sdawchfo-step-note"><?php esc_html_e( 'For security, restrict the key to your website only:', 'sdaweb-channels-for-youtube' ); ?></p>
                        <ol>
                            <li><?php esc_html_e( 'Click your API key name on the Credentials page to edit it.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Under "Application restrictions", select "HTTP referrers (websites)".', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li>
                                <?php
                                printf(
                                    wp_kses(
                                        /* translators: %s: the site URL pattern */
                                        __( 'Add your site URL pattern: <code>%s/*</code>', 'sdaweb-channels-for-youtube' ),
                                        array( 'code' => array() )
                                    ),
                                    esc_html( home_url() )
                                );
                                ?>
                            </li>
                            <li><?php esc_html_e( 'Under "API restrictions", select "Restrict key" and choose only "YouTube Data API v3".', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Click "Save".', 'sdaweb-channels-for-youtube' ); ?></li>
                        </ol>
                        <p class="sdawchfo-step-note"><strong><?php esc_html_e( 'Note:', 'sdaweb-channels-for-youtube' ); ?></strong> <?php esc_html_e( 'Google may show a warning about configuring the OAuth consent screen — you can safely ignore this. This plugin uses a simple API key, not OAuth authentication.', 'sdaweb-channels-for-youtube' ); ?></p>
                    </div>
                </div>
            </div>

            <div class="sdawchfo-quota-box">
                <h4><span class="dashicons dashicons-performance"></span> <?php esc_html_e( 'Quota & Limits', 'sdaweb-channels-for-youtube' ); ?></h4>
                <ul>
                    <li><?php esc_html_e( 'Free tier: 10,000 quota units per day.', 'sdaweb-channels-for-youtube' ); ?></li>
                    <li><?php esc_html_e( 'Channel info = 1 unit. Page of videos = ~3 units.', 'sdaweb-channels-for-youtube' ); ?></li>
                    <li><?php esc_html_e( '10 channels with default settings = ~300–500 units/day.', 'sdaweb-channels-for-youtube' ); ?></li>
                    <li><?php esc_html_e( 'Need more? Request a free quota increase from Google.', 'sdaweb-channels-for-youtube' ); ?></li>
                    <li><strong><?php esc_html_e( 'Visitor page views use zero API quota — all data is cached locally.', 'sdaweb-channels-for-youtube' ); ?></strong></li>
                </ul>
            </div>
        </div>
    </div>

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
</div>
