<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer
?>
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
