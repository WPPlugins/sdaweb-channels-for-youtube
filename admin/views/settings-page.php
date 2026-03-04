<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="wrap ytc-settings">
    <h1><?php esc_html_e( 'YouTube Channels — Settings', 'sdaweb-channels-for-youtube' ); ?></h1>

    <form method="post" action="options.php">
        <?php settings_fields( 'ytc_settings' ); ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="ytc_api_key"><?php esc_html_e( 'YouTube API Key', 'sdaweb-channels-for-youtube' ); ?></label>
                </th>
                <td>
                    <input type="password" name="ytc_api_key" id="ytc_api_key"
                           value="<?php echo esc_attr( get_option( 'ytc_api_key', '' ) ); ?>"
                           class="regular-text" autocomplete="off" />
                    <button type="button" class="button ytc-test-api-btn">
                        <?php esc_html_e( 'Test Connection', 'sdaweb-channels-for-youtube' ); ?>
                    </button>
                    <span class="ytc-test-result"></span>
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
                    <label for="ytc_default_count"><?php esc_html_e( 'Default Video Count', 'sdaweb-channels-for-youtube' ); ?></label>
                </th>
                <td>
                    <select name="ytc_default_count" id="ytc_default_count">
                        <?php
                        $current = (int) get_option( 'ytc_default_count', 12 );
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
                    <label for="ytc_default_layout"><?php esc_html_e( 'Default Layout', 'sdaweb-channels-for-youtube' ); ?></label>
                </th>
                <td>
                    <select name="ytc_default_layout" id="ytc_default_layout">
                        <?php $current_layout = get_option( 'ytc_default_layout', 'grid' ); ?>
                        <option value="grid" <?php selected( $current_layout, 'grid' ); ?>><?php esc_html_e( 'Grid', 'sdaweb-channels-for-youtube' ); ?></option>
                        <option value="tabs" <?php selected( $current_layout, 'tabs' ); ?>><?php esc_html_e( 'Tabs', 'sdaweb-channels-for-youtube' ); ?></option>
                        <option value="slider" <?php selected( $current_layout, 'slider' ); ?>><?php esc_html_e( 'Slider', 'sdaweb-channels-for-youtube' ); ?></option>
                    </select>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="ytc_cache_interval"><?php esc_html_e( 'Cache Refresh Interval', 'sdaweb-channels-for-youtube' ); ?></label>
                </th>
                <td>
                    <select name="ytc_cache_interval" id="ytc_cache_interval">
                        <?php
                        $current_interval = (int) get_option( 'ytc_cache_interval', 6 );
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
                    <div class="ytc-cron-info" style="margin-top:12px;">
                        <?php if ( $cron_disabled ) : ?>
                            <div class="ytc-cron-status ytc-cron-ok">
                                <span class="dashicons dashicons-yes-alt"></span>
                                <?php esc_html_e( 'Server cron is configured correctly. WP-Cron is disabled and your server handles scheduling.', 'sdaweb-channels-for-youtube' ); ?>
                            </div>
                        <?php else : ?>
                            <div class="ytc-cron-status ytc-cron-warn">
                                <span class="dashicons dashicons-warning"></span>
                                <?php esc_html_e( 'WordPress is using its built-in pseudo-cron, which only runs when someone visits your site. For reliable scheduling, set up a real server cron:', 'sdaweb-channels-for-youtube' ); ?>
                            </div>
                            <div class="ytc-cron-steps">
                                <p><strong><?php esc_html_e( 'Step 1:', 'sdaweb-channels-for-youtube' ); ?></strong> <?php esc_html_e( 'Add this to wp-config.php (before "That\'s all, stop editing!"):', 'sdaweb-channels-for-youtube' ); ?></p>
                                <code class="ytc-cron-code">define('DISABLE_WP_CRON', true);</code>
                                <p><strong><?php esc_html_e( 'Step 2:', 'sdaweb-channels-for-youtube' ); ?></strong> <?php esc_html_e( 'Add this cron job on your server (cPanel, Plesk, or SSH):', 'sdaweb-channels-for-youtube' ); ?></p>
                                <code class="ytc-cron-code">*/1 * * * * wget -q -O /dev/null <?php echo esc_html( $site_url ); ?>?doing_wp_cron >/dev/null 2>&1</code>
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
                    <?php $boost = get_option( 'ytc_boost', array() ); ?>
                    <label class="ytc-boost-toggle">
                        <input type="checkbox" name="ytc_boost[enabled]" value="1" <?php checked( ! empty( $boost['enabled'] ) ); ?> id="ytc-boost-enabled" />
                        <?php esc_html_e( 'Increase check frequency during scheduled broadcast times', 'sdaweb-channels-for-youtube' ); ?>
                    </label>

                    <div class="ytc-boost-config"<?php echo empty( $boost['enabled'] ) ? ' style="display:none"' : ''; ?>>
                        <div class="ytc-boost-fields">
                            <div class="ytc-boost-field">
                                <label for="ytc-boost-day"><?php esc_html_e( 'Day', 'sdaweb-channels-for-youtube' ); ?></label>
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
                                <select name="ytc_boost[day]" id="ytc-boost-day">
                                    <?php foreach ( $days as $val => $label ) : ?>
                                        <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $boost_day, $val ); ?>>
                                            <?php echo esc_html( $label ); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="ytc-boost-field">
                                <label for="ytc-boost-start"><?php esc_html_e( 'From', 'sdaweb-channels-for-youtube' ); ?></label>
                                <input type="time" name="ytc_boost[start]" id="ytc-boost-start"
                                       value="<?php echo esc_attr( isset( $boost['start'] ) ? $boost['start'] : '10:30' ); ?>" />
                            </div>
                            <div class="ytc-boost-field">
                                <label for="ytc-boost-end"><?php esc_html_e( 'Until', 'sdaweb-channels-for-youtube' ); ?></label>
                                <input type="time" name="ytc_boost[end]" id="ytc-boost-end"
                                       value="<?php echo esc_attr( isset( $boost['end'] ) ? $boost['end'] : '13:00' ); ?>" />
                            </div>
                        </div>
                        <div class="ytc-boost-note">
                            <span class="dashicons dashicons-clock"></span>
                            <?php esc_html_e( 'During this window, live status checks increase from every 5 minutes to every minute. Outside the window, normal 5-minute checks continue. Requires your server cron to run every minute.', 'sdaweb-channels-for-youtube' ); ?>
                        </div>
                    </div>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="ytc_thumbnail_quality"><?php esc_html_e( 'Thumbnail Quality', 'sdaweb-channels-for-youtube' ); ?></label>
                </th>
                <td>
                    <select name="ytc_thumbnail_quality" id="ytc_thumbnail_quality">
                        <?php $current_thumb = get_option( 'ytc_thumbnail_quality', 'high' ); ?>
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
        $saved_labels = get_option( 'ytc_labels', array() );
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
            'no_live_videos' => __( 'No live or upcoming streams right now.', 'sdaweb-channels-for-youtube' ),
            'starts_in'      => __( 'Starts in {time}', 'sdaweb-channels-for-youtube' ),
            'live_for'       => __( 'Live for {time}', 'sdaweb-channels-for-youtube' ),
            'channels'       => __( 'Channels', 'sdaweb-channels-for-youtube' ),
            'avatar_hint'    => __( 'Tap a channel to switch', 'sdaweb-channels-for-youtube' ),
        );
        ?>
        <table class="form-table">
            <?php foreach ( $label_fields as $key => $default ) : ?>
                <tr>
                    <th scope="row">
                        <label for="ytc_label_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $key ); ?></label>
                    </th>
                    <td>
                        <input type="text"
                               name="ytc_labels[<?php echo esc_attr( $key ); ?>]"
                               id="ytc_label_<?php echo esc_attr( $key ); ?>"
                               value="<?php echo esc_attr( isset( $saved_labels[ $key ] ) ? $saved_labels[ $key ] : '' ); ?>"
                               placeholder="<?php echo esc_attr( $default ); ?>"
                               class="regular-text" />
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <?php submit_button(); ?>

        <h2><?php esc_html_e( 'Appearance', 'sdaweb-channels-for-youtube' ); ?></h2>
        <p class="description"><?php esc_html_e( 'Customize colors and styles for buttons and badges on the frontend.', 'sdaweb-channels-for-youtube' ); ?></p>

        <?php $saved_styles = get_option( 'ytc_styles', array() ); ?>

        <table class="form-table ytc-appearance-table">
            <!-- Load More Button -->
            <tr>
                <th scope="row"><?php esc_html_e( 'Load More Button', 'sdaweb-channels-for-youtube' ); ?></th>
                <td>
                    <div class="ytc-appearance-row">
                        <div class="ytc-color-fields">
                            <div class="ytc-color-field">
                                <label><?php esc_html_e( 'Color', 'sdaweb-channels-for-youtube' ); ?></label>
                                <input type="text"
                                       name="ytc_styles[load_more_color]"
                                       value="<?php echo esc_attr( isset( $saved_styles['load_more_color'] ) ? $saved_styles['load_more_color'] : '#6366f1' ); ?>"
                                       class="ytc-color-picker"
                                       data-default-color="#6366f1" />
                            </div>
                            <div class="ytc-color-field">
                                <label><?php esc_html_e( 'Hover Color', 'sdaweb-channels-for-youtube' ); ?></label>
                                <input type="text"
                                       name="ytc_styles[load_more_hover]"
                                       value="<?php echo esc_attr( isset( $saved_styles['load_more_hover'] ) ? $saved_styles['load_more_hover'] : '#4f46e5' ); ?>"
                                       class="ytc-color-picker"
                                       data-default-color="#4f46e5" />
                            </div>
                        </div>
                        <div class="ytc-style-field">
                            <label><?php esc_html_e( 'Style', 'sdaweb-channels-for-youtube' ); ?></label>
                            <?php $load_more_style = isset( $saved_styles['load_more_style'] ) ? $saved_styles['load_more_style'] : 'outline'; ?>
                            <div class="ytc-style-options" data-name="ytc_styles[load_more_style]">
                                <label class="ytc-style-option<?php echo esc_attr( $load_more_style === 'outline' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[load_more_style]" value="outline" <?php checked( $load_more_style, 'outline' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-btn-outline"><?php esc_html_e( 'Load More', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Outline', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="ytc-style-option<?php echo esc_attr( $load_more_style === 'filled' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[load_more_style]" value="filled" <?php checked( $load_more_style, 'filled' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-btn-filled"><?php esc_html_e( 'Load More', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Filled', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="ytc-style-option<?php echo esc_attr( $load_more_style === 'rounded' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[load_more_style]" value="rounded" <?php checked( $load_more_style, 'rounded' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-btn-rounded"><?php esc_html_e( 'Load More', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Rounded', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="ytc-style-option<?php echo esc_attr( $load_more_style === 'minimal' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[load_more_style]" value="minimal" <?php checked( $load_more_style, 'minimal' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-btn-minimal"><?php esc_html_e( 'Load More', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Minimal', 'sdaweb-channels-for-youtube' ); ?></span>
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
                    <div class="ytc-appearance-row">
                        <div class="ytc-color-field">
                            <label><?php esc_html_e( 'Color', 'sdaweb-channels-for-youtube' ); ?></label>
                            <input type="text"
                                   name="ytc_styles[live_badge_color]"
                                   value="<?php echo esc_attr( isset( $saved_styles['live_badge_color'] ) ? $saved_styles['live_badge_color'] : '#e53e3e' ); ?>"
                                   class="ytc-color-picker"
                                   data-default-color="#e53e3e" />
                        </div>
                        <div class="ytc-style-field">
                            <label><?php esc_html_e( 'Style', 'sdaweb-channels-for-youtube' ); ?></label>
                            <?php $live_badge_style = isset( $saved_styles['live_badge_style'] ) ? $saved_styles['live_badge_style'] : 'pill'; ?>
                            <div class="ytc-style-options" data-name="ytc_styles[live_badge_style]">
                                <label class="ytc-style-option<?php echo esc_attr( $live_badge_style === 'pill' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[live_badge_style]" value="pill" <?php checked( $live_badge_style, 'pill' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-badge-pill ytc-preview-live"><?php esc_html_e( 'LIVE', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Pill', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="ytc-style-option<?php echo esc_attr( $live_badge_style === 'square' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[live_badge_style]" value="square" <?php checked( $live_badge_style, 'square' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-badge-square ytc-preview-live"><?php esc_html_e( 'LIVE', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Square', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="ytc-style-option<?php echo esc_attr( $live_badge_style === 'outline' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[live_badge_style]" value="outline" <?php checked( $live_badge_style, 'outline' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-badge-outline ytc-preview-live"><?php esc_html_e( 'LIVE', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Outline', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="ytc-style-option<?php echo esc_attr( $live_badge_style === 'dot-only' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[live_badge_style]" value="dot-only" <?php checked( $live_badge_style, 'dot-only' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-badge-dot ytc-preview-live"><span class="ytc-dot"></span> <?php esc_html_e( 'LIVE', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Dot', 'sdaweb-channels-for-youtube' ); ?></span>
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
                    <div class="ytc-appearance-row">
                        <div class="ytc-color-field">
                            <label><?php esc_html_e( 'Color', 'sdaweb-channels-for-youtube' ); ?></label>
                            <input type="text"
                                   name="ytc_styles[upcoming_badge_color]"
                                   value="<?php echo esc_attr( isset( $saved_styles['upcoming_badge_color'] ) ? $saved_styles['upcoming_badge_color'] : '#3182ce' ); ?>"
                                   class="ytc-color-picker"
                                   data-default-color="#3182ce" />
                        </div>
                        <div class="ytc-style-field">
                            <label><?php esc_html_e( 'Style', 'sdaweb-channels-for-youtube' ); ?></label>
                            <?php $upcoming_badge_style = isset( $saved_styles['upcoming_badge_style'] ) ? $saved_styles['upcoming_badge_style'] : 'pill'; ?>
                            <div class="ytc-style-options" data-name="ytc_styles[upcoming_badge_style]">
                                <label class="ytc-style-option<?php echo esc_attr( $upcoming_badge_style === 'pill' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[upcoming_badge_style]" value="pill" <?php checked( $upcoming_badge_style, 'pill' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-badge-pill ytc-preview-upcoming"><?php esc_html_e( 'UPCOMING', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Pill', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="ytc-style-option<?php echo esc_attr( $upcoming_badge_style === 'square' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[upcoming_badge_style]" value="square" <?php checked( $upcoming_badge_style, 'square' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-badge-square ytc-preview-upcoming"><?php esc_html_e( 'UPCOMING', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Square', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="ytc-style-option<?php echo esc_attr( $upcoming_badge_style === 'outline' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[upcoming_badge_style]" value="outline" <?php checked( $upcoming_badge_style, 'outline' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-badge-outline ytc-preview-upcoming"><?php esc_html_e( 'UPCOMING', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Outline', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="ytc-style-option<?php echo esc_attr( $upcoming_badge_style === 'dot-only' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[upcoming_badge_style]" value="dot-only" <?php checked( $upcoming_badge_style, 'dot-only' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-badge-dot ytc-preview-upcoming"><span class="ytc-dot"></span> <?php esc_html_e( 'UPCOMING', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Dot', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="ytc-icon-picker-row">
                        <label><?php esc_html_e( 'Icon', 'sdaweb-channels-for-youtube' ); ?></label>
                        <?php $upcoming_icon = isset( $saved_styles['upcoming_icon'] ) ? $saved_styles['upcoming_icon'] : 'signal'; ?>
                        <div class="ytc-icon-options" data-name="ytc_styles[upcoming_icon]">
                            <label class="ytc-icon-option<?php echo esc_attr( $upcoming_icon === 'none' ? ' selected' : '' ); ?>" title="<?php esc_attr_e( 'No icon', 'sdaweb-channels-for-youtube' ); ?>">
                                <input type="radio" name="ytc_styles[upcoming_icon]" value="none" <?php checked( $upcoming_icon, 'none' ); ?> />
                                <span class="ytc-icon-preview">
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="4" y1="4" x2="12" y2="12"/><line x1="12" y1="4" x2="4" y2="12"/></svg>
                                </span>
                                <span class="ytc-icon-label"><?php esc_html_e( 'None', 'sdaweb-channels-for-youtube' ); ?></span>
                            </label>
                            <label class="ytc-icon-option<?php echo esc_attr( $upcoming_icon === 'signal' ? ' selected' : '' ); ?>" title="<?php esc_attr_e( 'Broadcast signal', 'sdaweb-channels-for-youtube' ); ?>">
                                <input type="radio" name="ytc_styles[upcoming_icon]" value="signal" <?php checked( $upcoming_icon, 'signal' ); ?> />
                                <span class="ytc-icon-preview">
                                    <svg viewBox="0 0 16 16" fill="currentColor"><path d="M3.05 3.05a7 7 0 0 1 9.9 0l-.7.7a6 6 0 0 0-8.49 0l-.7-.7Zm2.12 2.12a4 4 0 0 1 5.66 0l-.7.71a3 3 0 0 0-4.24 0l-.72-.71ZM8 7a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z"/></svg>
                                </span>
                                <span class="ytc-icon-label"><?php esc_html_e( 'Signal', 'sdaweb-channels-for-youtube' ); ?></span>
                            </label>
                            <label class="ytc-icon-option<?php echo esc_attr( $upcoming_icon === 'clock' ? ' selected' : '' ); ?>" title="<?php esc_attr_e( 'Clock', 'sdaweb-channels-for-youtube' ); ?>">
                                <input type="radio" name="ytc_styles[upcoming_icon]" value="clock" <?php checked( $upcoming_icon, 'clock' ); ?> />
                                <span class="ytc-icon-preview">
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="8" r="6"/><path d="M8 4.5V8l2.5 1.5"/></svg>
                                </span>
                                <span class="ytc-icon-label"><?php esc_html_e( 'Clock', 'sdaweb-channels-for-youtube' ); ?></span>
                            </label>
                            <label class="ytc-icon-option<?php echo esc_attr( $upcoming_icon === 'calendar' ? ' selected' : '' ); ?>" title="<?php esc_attr_e( 'Calendar', 'sdaweb-channels-for-youtube' ); ?>">
                                <input type="radio" name="ytc_styles[upcoming_icon]" value="calendar" <?php checked( $upcoming_icon, 'calendar' ); ?> />
                                <span class="ytc-icon-preview">
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="12" height="11" rx="1.5"/><path d="M2 6.5h12"/><path d="M5.5 1.5v3"/><path d="M10.5 1.5v3"/></svg>
                                </span>
                                <span class="ytc-icon-label"><?php esc_html_e( 'Calendar', 'sdaweb-channels-for-youtube' ); ?></span>
                            </label>
                            <label class="ytc-icon-option<?php echo esc_attr( $upcoming_icon === 'bell' ? ' selected' : '' ); ?>" title="<?php esc_attr_e( 'Bell', 'sdaweb-channels-for-youtube' ); ?>">
                                <input type="radio" name="ytc_styles[upcoming_icon]" value="bell" <?php checked( $upcoming_icon, 'bell' ); ?> />
                                <span class="ytc-icon-preview">
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 13a2 2 0 0 0 4 0"/><path d="M4 7a4 4 0 0 1 8 0c0 2.5 1 4 1.5 4.5H2.5C3 11 4 9.5 4 7Z"/></svg>
                                </span>
                                <span class="ytc-icon-label"><?php esc_html_e( 'Bell', 'sdaweb-channels-for-youtube' ); ?></span>
                            </label>
                            <label class="ytc-icon-option<?php echo esc_attr( $upcoming_icon === 'play' ? ' selected' : '' ); ?>" title="<?php esc_attr_e( 'Play circle', 'sdaweb-channels-for-youtube' ); ?>">
                                <input type="radio" name="ytc_styles[upcoming_icon]" value="play" <?php checked( $upcoming_icon, 'play' ); ?> />
                                <span class="ytc-icon-preview">
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="8" r="6"/><path d="M6.5 5.5l4 2.5-4 2.5z" fill="currentColor" stroke="none"/></svg>
                                </span>
                                <span class="ytc-icon-label"><?php esc_html_e( 'Play', 'sdaweb-channels-for-youtube' ); ?></span>
                            </label>
                        </div>
                    </div>
                </td>
            </tr>

            <!-- Active Tab -->
            <tr>
                <th scope="row"><?php esc_html_e( 'Active Tab', 'sdaweb-channels-for-youtube' ); ?></th>
                <td>
                    <div class="ytc-appearance-row">
                        <div class="ytc-color-field">
                            <label><?php esc_html_e( 'Color', 'sdaweb-channels-for-youtube' ); ?></label>
                            <input type="text"
                                   name="ytc_styles[tab_active_color]"
                                   value="<?php echo esc_attr( isset( $saved_styles['tab_active_color'] ) ? $saved_styles['tab_active_color'] : '#6366f1' ); ?>"
                                   class="ytc-color-picker"
                                   data-default-color="#6366f1" />
                        </div>
                        <div class="ytc-style-field">
                            <label><?php esc_html_e( 'Style', 'sdaweb-channels-for-youtube' ); ?></label>
                            <?php $tab_style = isset( $saved_styles['tab_style'] ) ? $saved_styles['tab_style'] : 'subtle'; ?>
                            <div class="ytc-style-options" data-name="ytc_styles[tab_style]">
                                <label class="ytc-style-option<?php echo esc_attr( $tab_style === 'subtle' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[tab_style]" value="subtle" <?php checked( $tab_style, 'subtle' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-tab-subtle"><?php esc_html_e( 'Channel', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Subtle Fill', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="ytc-style-option<?php echo esc_attr( $tab_style === 'pill' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[tab_style]" value="pill" <?php checked( $tab_style, 'pill' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-tab-pill"><?php esc_html_e( 'Channel', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Pill', 'sdaweb-channels-for-youtube' ); ?></span>
                                </label>
                                <label class="ytc-style-option<?php echo esc_attr( $tab_style === 'card' ? ' selected' : '' ); ?>">
                                    <input type="radio" name="ytc_styles[tab_style]" value="card" <?php checked( $tab_style, 'card' ); ?> />
                                    <span class="ytc-style-preview ytc-preview-tab-card"><?php esc_html_e( 'Channel', 'sdaweb-channels-for-youtube' ); ?></span>
                                    <span class="ytc-style-label"><?php esc_html_e( 'Card Lift', 'sdaweb-channels-for-youtube' ); ?></span>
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
                    <div class="ytc-style-options" data-name="ytc_styles[desktop_nav]">
                        <label class="ytc-style-option<?php echo esc_attr( $desktop_nav === 'scroll' ? ' selected' : '' ); ?>">
                            <input type="radio" name="ytc_styles[desktop_nav]" value="scroll" <?php checked( $desktop_nav, 'scroll' ); ?> />
                            <span class="ytc-style-preview ytc-preview-nav-scroll">
                                <span class="ytc-nav-preview-bar">
                                    <span class="ytc-nav-pill active">&bull; A</span>
                                    <span class="ytc-nav-pill">&bull; B</span>
                                    <span class="ytc-nav-pill">&bull; C</span>
                                    <span class="ytc-nav-arrow">&rsaquo;</span>
                                </span>
                            </span>
                            <span class="ytc-style-label"><?php esc_html_e( 'Scroll', 'sdaweb-channels-for-youtube' ); ?></span>
                        </label>
                        <label class="ytc-style-option<?php echo esc_attr( $desktop_nav === 'wrapping' ? ' selected' : '' ); ?>">
                            <input type="radio" name="ytc_styles[desktop_nav]" value="wrapping" <?php checked( $desktop_nav, 'wrapping' ); ?> />
                            <span class="ytc-style-preview ytc-preview-nav-wrapping">
                                <span class="ytc-nav-preview-wrap">
                                    <span class="ytc-nav-pill active">&bull; A</span>
                                    <span class="ytc-nav-pill">&bull; B</span>
                                    <span class="ytc-nav-pill">&bull; C</span>
                                    <span class="ytc-nav-pill">&bull; D</span>
                                    <span class="ytc-nav-pill">&bull; E</span>
                                </span>
                            </span>
                            <span class="ytc-style-label"><?php esc_html_e( 'Wrapping Pills', 'sdaweb-channels-for-youtube' ); ?></span>
                        </label>
                        <label class="ytc-style-option<?php echo esc_attr( $desktop_nav === 'avatars' ? ' selected' : '' ); ?>">
                            <input type="radio" name="ytc_styles[desktop_nav]" value="avatars" <?php checked( $desktop_nav, 'avatars' ); ?> />
                            <span class="ytc-style-preview ytc-preview-nav-avatars">
                                <span class="ytc-nav-preview-bar">
                                    <span class="ytc-nav-avatar active"></span>
                                    <span class="ytc-nav-avatar"></span>
                                    <span class="ytc-nav-avatar"></span>
                                    <span class="ytc-nav-avatar"></span>
                                    <span class="ytc-nav-avatar"></span>
                                </span>
                            </span>
                            <span class="ytc-style-label"><?php esc_html_e( 'Avatar Strip', 'sdaweb-channels-for-youtube' ); ?></span>
                        </label>
                    </div>
                </td>
            </tr>

            <!-- Avatar Label Truncation (shown when Avatar Strip is selected) -->
            <tr class="ytc-avatar-label-dir-row"<?php echo esc_attr( $desktop_nav !== 'avatars' ? ' style="display:none"' : '' ); ?>>
                <th scope="row"><?php esc_html_e( 'Channel Name Truncation', 'sdaweb-channels-for-youtube' ); ?></th>
                <td>
                    <p class="description" style="margin-bottom:10px;">
                        <?php esc_html_e( 'When channel names are too long, which part to show on desktop.', 'sdaweb-channels-for-youtube' ); ?>
                    </p>
                    <?php $label_dir = isset( $saved_styles['avatar_label_dir'] ) ? $saved_styles['avatar_label_dir'] : 'end'; ?>
                    <div class="ytc-style-options" data-name="ytc_styles[avatar_label_dir]">
                        <label class="ytc-style-option<?php echo esc_attr( $label_dir === 'start' ? ' selected' : '' ); ?>">
                            <input type="radio" name="ytc_styles[avatar_label_dir]" value="start" <?php checked( $label_dir, 'start' ); ?> />
                            <span class="ytc-style-preview ytc-preview-truncation">
                                <span class="ytc-trunc-demo">
                                    <span class="ytc-trunc-avatar"></span>
                                    <span class="ytc-trunc-name">Adventist...</span>
                                </span>
                            </span>
                            <span class="ytc-style-label"><?php esc_html_e( 'Show beginning', 'sdaweb-channels-for-youtube' ); ?></span>
                        </label>
                        <label class="ytc-style-option<?php echo esc_attr( $label_dir === 'end' ? ' selected' : '' ); ?>">
                            <input type="radio" name="ytc_styles[avatar_label_dir]" value="end" <?php checked( $label_dir, 'end' ); ?> />
                            <span class="ytc-style-preview ytc-preview-truncation">
                                <span class="ytc-trunc-demo">
                                    <span class="ytc-trunc-avatar"></span>
                                    <span class="ytc-trunc-name">...Bergen</span>
                                </span>
                            </span>
                            <span class="ytc-style-label"><?php esc_html_e( 'Show end', 'sdaweb-channels-for-youtube' ); ?></span>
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
                    <div class="ytc-color-field">
                        <input type="text"
                               name="ytc_styles[scheduled_time_color]"
                               value="<?php echo esc_attr( isset( $saved_styles['scheduled_time_color'] ) ? $saved_styles['scheduled_time_color'] : '#3182ce' ); ?>"
                               class="ytc-color-picker"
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
                    <div class="ytc-color-field">
                        <input type="text"
                               name="ytc_styles[live_since_color]"
                               value="<?php echo esc_attr( isset( $saved_styles['live_since_color'] ) ? $saved_styles['live_since_color'] : '#e53e3e' ); ?>"
                               class="ytc-color-picker"
                               data-default-color="#e53e3e" />
                    </div>
                    <p class="description"><?php esc_html_e( 'Color for the elapsed time text below live stream thumbnails.', 'sdaweb-channels-for-youtube' ); ?></p>
                </td>
            </tr>
        </table>

        <?php submit_button(); ?>
    </form>

    <!-- Plugin Overview -->
    <div class="ytc-card">
        <div class="ytc-card-header ytc-toggle" data-target="ytc-overview">
            <span class="dashicons dashicons-info-outline ytc-card-icon"></span>
            <h2><?php esc_html_e( 'Plugin Overview', 'sdaweb-channels-for-youtube' ); ?></h2>
            <span class="dashicons dashicons-arrow-down-alt2 ytc-toggle-icon"></span>
        </div>
        <div class="ytc-card-body" id="ytc-overview">
            <p class="ytc-intro"><?php esc_html_e( 'Display YouTube channels on your WordPress site with responsive layouts, live stream support, and built-in video playback. Add any number of public channels using a single API key. All video data is cached locally — visitor page views use zero API quota.', 'sdaweb-channels-for-youtube' ); ?></p>

            <h3><?php esc_html_e( 'Layouts & Playback', 'sdaweb-channels-for-youtube' ); ?></h3>
            <div class="ytc-features-grid">
                <div class="ytc-feature">
                    <span class="dashicons dashicons-grid-view"></span>
                    <span><?php esc_html_e( 'Responsive grid layout with 1–4 columns', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-category"></span>
                    <span><?php esc_html_e( 'Tabbed layout with channel avatars and subscriber counts', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-slides"></span>
                    <span><?php esc_html_e( 'Horizontal slider with arrow navigation', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-format-video"></span>
                    <span><?php esc_html_e( 'Lightbox player with keyboard and swipe navigation', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-video-alt3"></span>
                    <span><?php esc_html_e( 'Inline player — play directly inside the video card', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-smartphone"></span>
                    <span><?php esc_html_e( 'Mobile bottom sheet player with swipe-to-dismiss', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
            </div>

            <h3><?php esc_html_e( 'Live & Upcoming Streams', 'sdaweb-channels-for-youtube' ); ?></h3>
            <div class="ytc-features-grid">
                <div class="ytc-feature">
                    <span class="dashicons dashicons-controls-record"></span>
                    <span><?php esc_html_e( 'Automatic detection of live broadcasts and scheduled streams', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-sort"></span>
                    <span><?php esc_html_e( 'Smart sorting: streams closest to current time appear first', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-clock"></span>
                    <span><?php esc_html_e( '5-minute background polling keeps live status current (1-minute with Broadcast Boost)', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-rss"></span>
                    <span><?php esc_html_e( 'RSS feed discovery catches scheduled broadcasts (zero quota cost)', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-visibility"></span>
                    <span><?php esc_html_e( 'Live badge with viewer count, upcoming badge with countdown', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
            </div>

            <h3><?php esc_html_e( 'Management & Tools', 'sdaweb-channels-for-youtube' ); ?></h3>
            <div class="ytc-features-grid">
                <div class="ytc-feature">
                    <span class="dashicons dashicons-plus-alt2"></span>
                    <span><?php esc_html_e( 'Add channels by URL, handle, or channel ID', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-sort"></span>
                    <span><?php esc_html_e( 'Drag-and-drop channel reordering', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-update"></span>
                    <span><?php esc_html_e( 'Automatic caching with 1–24 hour refresh intervals', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-block-default"></span>
                    <span><?php esc_html_e( 'Gutenberg block with live preview', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-shortcode"></span>
                    <span><?php esc_html_e( 'Visual shortcode builder — no coding required', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-arrow-down-alt"></span>
                    <span><?php esc_html_e( 'Load More pagination with configurable batch size', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-chart-bar"></span>
                    <span><?php esc_html_e( 'Video stats: views, likes, duration, publish date', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-translation"></span>
                    <span><?php esc_html_e( 'Customizable frontend labels for full translation support', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-migrate"></span>
                    <span><?php esc_html_e( 'Import/export channels and settings for easy migration', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-columns"></span>
                    <span><?php esc_html_e( 'Tab navigation modes: scroll, wrapping pills, or avatar strip', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-superhero"></span>
                    <span><?php esc_html_e( 'Live Broadcast Boost — 1-minute polling during scheduled broadcasts', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-feature">
                    <span class="dashicons dashicons-clock"></span>
                    <span><?php esc_html_e( 'Server cron setup guidance with auto-detection', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
            </div>

            <h3><?php esc_html_e( 'Shortcodes', 'sdaweb-channels-for-youtube' ); ?></h3>
            <div class="ytc-shortcode-cards">
                <div class="ytc-sc-card">
                    <code class="ytc-sc-name">[channel_yt]</code>
                    <p><?php esc_html_e( 'Videos from a single channel. Identify by id, handle, or custom label.', 'sdaweb-channels-for-youtube' ); ?></p>
                </div>
                <div class="ytc-sc-card">
                    <code class="ytc-sc-name">[channels_yt]</code>
                    <p><?php esc_html_e( 'Multiple channels in grid, tabs, or slider layout with optional channel filtering.', 'sdaweb-channels-for-youtube' ); ?></p>
                </div>
                <div class="ytc-sc-card">
                    <code class="ytc-sc-name">[feed_yt]</code>
                    <p><?php esc_html_e( 'Combined feed mixing videos from all channels, sorted by date or popularity.', 'sdaweb-channels-for-youtube' ); ?></p>
                </div>
                <div class="ytc-sc-card">
                    <code class="ytc-sc-name">[live_yt]</code>
                    <p><?php esc_html_e( 'Live and upcoming streams sorted by proximity to now, with badges, countdown, and customizable empty-state message.', 'sdaweb-channels-for-youtube' ); ?></p>
                </div>
            </div>

            <h3><?php esc_html_e( 'Shortcode Attributes', 'sdaweb-channels-for-youtube' ); ?></h3>
            <table class="ytc-ref-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Attribute', 'sdaweb-channels-for-youtube' ); ?></th>
                        <th><?php esc_html_e( 'Default', 'sdaweb-channels-for-youtube' ); ?></th>
                        <th><?php esc_html_e( 'Description', 'sdaweb-channels-for-youtube' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><code>id</code></td><td><span class="ytc-na">—</span></td><td><?php esc_html_e( 'YouTube channel ID (e.g. UCxxxxxx)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>handle</code></td><td><span class="ytc-na">—</span></td><td><?php esc_html_e( 'YouTube handle without @ (e.g. mkbhd)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>label</code></td><td><span class="ytc-na">—</span></td><td><?php esc_html_e( 'Custom label assigned to a channel in the admin', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>ids</code></td><td><span class="ytc-na">—</span></td><td><?php esc_html_e( 'Comma-separated channel IDs for multi-channel shortcodes', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>count</code></td><td><code>50</code></td><td><?php esc_html_e( 'Maximum number of videos to fetch (up to 100)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>columns</code></td><td><code>3</code></td><td><?php esc_html_e( 'Number of grid columns (1–4)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>layout</code></td><td><code>grid</code></td><td><?php esc_html_e( 'Layout mode: grid, tabs, or slider', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>sort</code></td><td><code>recent</code></td><td><?php esc_html_e( 'Sort order: recent or popular', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>player</code></td><td><code>lightbox</code></td><td><?php esc_html_e( 'Video player: lightbox (overlay), inline (play in card), or link (open on YouTube)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>pagination</code></td><td><code>none</code></td><td><?php esc_html_e( 'Pagination: none or loadmore', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>per_page</code></td><td><code>12</code></td><td><?php esc_html_e( 'Videos per Load More batch (only with pagination="loadmore")', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>show_stats</code></td><td><code>true</code></td><td><?php esc_html_e( 'Show view count and publish date on video cards', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>show_duration</code></td><td><code>true</code></td><td><?php esc_html_e( 'Show video duration badge on thumbnails', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>show_channel</code></td><td><code>false</code></td><td><?php esc_html_e( 'Show channel name on each video card', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>live_only</code></td><td><code>false</code></td><td><?php esc_html_e( 'Show only live and upcoming streams', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                    <tr><td><code>empty_message</code></td><td><span class="ytc-na">—</span></td><td><?php esc_html_e( 'Custom message when no live streams are found (live_yt only)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                </tbody>
            </table>

            <h3><?php esc_html_e( 'Examples', 'sdaweb-channels-for-youtube' ); ?></h3>
            <div class="ytc-examples">
                <div class="ytc-example">
                    <code>[channel_yt handle="mkbhd" count="6" columns="3"]</code>
                    <span><?php esc_html_e( '6 latest videos from MKBHD in a 3-column grid', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-example">
                    <code>[channels_yt layout="tabs"]</code>
                    <span><?php esc_html_e( 'All channels in a tabbed interface', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-example">
                    <code>[feed_yt count="24" sort="popular"]</code>
                    <span><?php esc_html_e( 'Top 24 most-viewed videos across all channels', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-example">
                    <code>[channel_yt handle="mkbhd" player="inline" pagination="loadmore" per_page="6"]</code>
                    <span><?php esc_html_e( 'Inline playback with Load More showing 6 videos at a time', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-example">
                    <code>[live_yt]</code>
                    <span><?php esc_html_e( 'All live and upcoming streams across every channel', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-example">
                    <code>[live_yt ids="UCabc,UCxyz" empty_message="No streams scheduled."]</code>
                    <span><?php esc_html_e( 'Live streams from specific channels with custom empty message', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
                <div class="ytc-example">
                    <code>[channels_yt layout="slider" columns="4" show_channel="true"]</code>
                    <span><?php esc_html_e( 'All channels in slider layout with channel names visible', 'sdaweb-channels-for-youtube' ); ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- API Key Guide -->
    <div class="ytc-card">
        <div class="ytc-card-header ytc-toggle" data-target="ytc-api-guide">
            <span class="dashicons dashicons-admin-network ytc-card-icon"></span>
            <h2><?php esc_html_e( 'How to Get a YouTube API Key', 'sdaweb-channels-for-youtube' ); ?></h2>
            <span class="dashicons dashicons-arrow-down-alt2 ytc-toggle-icon"></span>
        </div>
        <div class="ytc-card-body" id="ytc-api-guide">
            <p class="ytc-intro"><?php esc_html_e( 'A YouTube API key is free and lets this plugin fetch video data from any public YouTube channel. Google provides 10,000 quota units per day at no cost — enough for most sites.', 'sdaweb-channels-for-youtube' ); ?></p>

            <div class="ytc-steps">
                <div class="ytc-step">
                    <div class="ytc-step-number">1</div>
                    <div class="ytc-step-body">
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

                <div class="ytc-step">
                    <div class="ytc-step-number">2</div>
                    <div class="ytc-step-body">
                        <h4><?php esc_html_e( 'Create a Project', 'sdaweb-channels-for-youtube' ); ?></h4>
                        <ol>
                            <li><?php esc_html_e( 'Click the project dropdown at the top of the page.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Click "New Project" in the top-right of the dialog.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Enter a name (e.g. "My WordPress Site") and click "Create".', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Select your new project from the dropdown.', 'sdaweb-channels-for-youtube' ); ?></li>
                        </ol>
                    </div>
                </div>

                <div class="ytc-step">
                    <div class="ytc-step-number">3</div>
                    <div class="ytc-step-body">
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

                <div class="ytc-step">
                    <div class="ytc-step-number">4</div>
                    <div class="ytc-step-body">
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

                <div class="ytc-step">
                    <div class="ytc-step-number">5</div>
                    <div class="ytc-step-body">
                        <h4><?php esc_html_e( 'Restrict Your API Key (Recommended)', 'sdaweb-channels-for-youtube' ); ?></h4>
                        <p class="ytc-step-note"><?php esc_html_e( 'For security, restrict the key to your website only:', 'sdaweb-channels-for-youtube' ); ?></p>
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
                    </div>
                </div>
            </div>

            <div class="ytc-quota-box">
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
    <div class="ytc-card">
        <div class="ytc-card-header ytc-toggle" data-target="ytc-import-export">
            <span class="dashicons dashicons-migrate ytc-card-icon"></span>
            <h2><?php esc_html_e( 'Import / Export', 'sdaweb-channels-for-youtube' ); ?></h2>
            <span class="dashicons dashicons-arrow-down-alt2 ytc-toggle-icon"></span>
        </div>
        <div class="ytc-card-body" id="ytc-import-export">
            <p class="ytc-intro"><?php esc_html_e( 'Export your channels and settings to a JSON file, or import from a previous export. Videos are not included — they are re-fetched automatically after import.', 'sdaweb-channels-for-youtube' ); ?></p>

            <div class="ytc-ie-sections">
                <div class="ytc-ie-section">
                    <h3><?php esc_html_e( 'Export', 'sdaweb-channels-for-youtube' ); ?></h3>
                    <p><?php esc_html_e( 'Download a JSON file containing all your channels (IDs, labels, sort order) and plugin settings. API key is not included.', 'sdaweb-channels-for-youtube' ); ?></p>
                    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                        <input type="hidden" name="action" value="ytc_export" />
                        <?php wp_nonce_field( 'ytc_export' ); ?>
                        <button type="submit" class="button button-primary">
                            <span class="dashicons dashicons-download" style="margin-top:4px;"></span>
                            <?php esc_html_e( 'Export Channels & Settings', 'sdaweb-channels-for-youtube' ); ?>
                        </button>
                    </form>
                </div>

                <div class="ytc-ie-section">
                    <h3><?php esc_html_e( 'Import', 'sdaweb-channels-for-youtube' ); ?></h3>
                    <p><?php esc_html_e( 'Upload a previously exported JSON file. Existing channels will be kept — duplicates are skipped. Settings will be overwritten.', 'sdaweb-channels-for-youtube' ); ?></p>
                    <div class="ytc-import-form">
                        <input type="file" id="ytc-import-file" accept=".json" />
                        <button type="button" class="button button-primary" id="ytc-import-btn" disabled>
                            <span class="dashicons dashicons-upload" style="margin-top:4px;"></span>
                            <?php esc_html_e( 'Import', 'sdaweb-channels-for-youtube' ); ?>
                        </button>
                    </div>
                    <span class="ytc-import-status"></span>
                </div>
            </div>
        </div>
    </div>
</div>
