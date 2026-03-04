<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$channel_count = YTC_Channel_Manager::count();
$video_count   = YTC_Video_Manager::total_count();
$live_count    = YTC_Video_Manager::count_live();
$api_key       = get_option( 'ytc_api_key', '' );
$channels      = YTC_Channel_Manager::get_channels();
?>
<div class="wrap ytc-dashboard">
    <h1><?php esc_html_e( 'YouTube Channels — Dashboard', 'sdaweb-channels-for-youtube' ); ?></h1>

    <?php if ( empty( $api_key ) ) : ?>
        <div class="notice notice-warning">
            <p>
                <?php
                printf(
                    wp_kses(
                        /* translators: %s: URL to settings page */
                        __( 'YouTube API key is not configured. <a href="%s">Set it up in Settings</a>.', 'sdaweb-channels-for-youtube' ),
                        array( 'a' => array( 'href' => array() ) )
                    ),
                    esc_url( admin_url( 'admin.php?page=ytc-settings' ) )
                );
                ?>
            </p>
        </div>
    <?php endif; ?>

    <div class="ytc-stats-grid">
        <div class="ytc-stat-card">
            <span class="ytc-stat-number"><?php echo esc_html( $channel_count ); ?></span>
            <span class="ytc-stat-label"><?php esc_html_e( 'Channels', 'sdaweb-channels-for-youtube' ); ?></span>
        </div>
        <div class="ytc-stat-card">
            <span class="ytc-stat-number"><?php echo esc_html( $video_count ); ?></span>
            <span class="ytc-stat-label"><?php esc_html_e( 'Videos Cached', 'sdaweb-channels-for-youtube' ); ?></span>
        </div>
        <div class="ytc-stat-card">
            <span class="ytc-stat-number"><?php echo esc_html( get_option( 'ytc_cache_interval', 6 ) . 'h' ); ?></span>
            <span class="ytc-stat-label"><?php esc_html_e( 'Refresh Interval', 'sdaweb-channels-for-youtube' ); ?></span>
        </div>
        <div class="ytc-stat-card">
            <span class="ytc-stat-number"><?php echo esc_html( $live_count ); ?></span>
            <span class="ytc-stat-label"><?php esc_html_e( 'Live / Upcoming', 'sdaweb-channels-for-youtube' ); ?></span>
        </div>
    </div>

    <?php if ( ! empty( $channels ) ) : ?>
        <h2><?php esc_html_e( 'Channel Status', 'sdaweb-channels-for-youtube' ); ?></h2>
        <table class="widefat ytc-status-table">
            <thead>
                <tr>
                    <th><?php esc_html_e( 'Channel', 'sdaweb-channels-for-youtube' ); ?></th>
                    <th><?php esc_html_e( 'Last Refresh', 'sdaweb-channels-for-youtube' ); ?></th>
                    <th><?php esc_html_e( 'Next Refresh', 'sdaweb-channels-for-youtube' ); ?></th>
                    <th><?php esc_html_e( 'Status', 'sdaweb-channels-for-youtube' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $channels as $ch ) :
                    $meta = YTC_Cache::get_cache_status( $ch->channel_id );
                ?>
                    <tr>
                        <td>
                            <?php if ( $ch->avatar_url ) : ?>
                                <img src="<?php echo esc_url( $ch->avatar_url ); ?>" width="24" height="24" class="ytc-mini-avatar" />
                            <?php endif; ?>
                            <?php echo esc_html( $ch->custom_label ?: $ch->title ); ?>
                        </td>
                        <td>
                            <?php
                            if ( $meta && $meta->last_fetch ) {
                                echo esc_html( human_time_diff( strtotime( $meta->last_fetch ), time() ) ) . ' ' . esc_html__( 'ago', 'sdaweb-channels-for-youtube' );
                            } else {
                                echo '<em>' . esc_html__( 'Never', 'sdaweb-channels-for-youtube' ) . '</em>';
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            if ( $meta && $meta->next_fetch ) {
                                $next = strtotime( $meta->next_fetch );
                                if ( $next > time() ) {
                                    echo esc_html__( 'in ', 'sdaweb-channels-for-youtube' ) . esc_html( human_time_diff( time(), $next ) );
                                } else {
                                    echo '<em>' . esc_html__( 'Due now', 'sdaweb-channels-for-youtube' ) . '</em>';
                                }
                            } else {
                                echo '—';
                            }
                            ?>
                        </td>
                        <td>
                            <?php if ( $meta ) : ?>
                                <span class="ytc-status ytc-status-<?php echo esc_attr( $meta->status ); ?>">
                                    <?php echo esc_html( $meta->status ); ?>
                                </span>
                            <?php else : ?>
                                <span class="ytc-status ytc-status-pending">pending</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p style="margin-top: 1em;">
            <button type="button" class="button button-primary ytc-refresh-all-btn">
                <?php esc_html_e( 'Refresh All Channels', 'sdaweb-channels-for-youtube' ); ?>
            </button>
            <span class="ytc-refresh-all-status"></span>
        </p>
    <?php endif; ?>

    <!-- Shortcode Builder -->
    <div class="ytc-card ytc-builder-card">
        <div class="ytc-card-header ytc-toggle ytc-open" data-target="ytc-builder">
            <span class="dashicons dashicons-shortcode ytc-card-icon"></span>
            <h2><?php esc_html_e( 'Shortcode Builder', 'sdaweb-channels-for-youtube' ); ?></h2>
            <span class="dashicons dashicons-arrow-down-alt2 ytc-toggle-icon"></span>
        </div>
        <div class="ytc-card-body ytc-visible" id="ytc-builder">
            <p class="ytc-intro"><?php esc_html_e( 'Build a shortcode visually, then copy and paste it into any page or post.', 'sdaweb-channels-for-youtube' ); ?></p>

            <!-- Step 1: Type selector -->
            <div class="ytc-builder-step">
                <h3><?php esc_html_e( 'Shortcode Type', 'sdaweb-channels-for-youtube' ); ?></h3>
                <div class="ytc-type-cards">
                    <button type="button" class="ytc-type-card ytc-active" data-type="channel_yt">
                        <span class="dashicons dashicons-format-video"></span>
                        <strong>[channel_yt]</strong>
                        <span><?php esc_html_e( 'Single channel', 'sdaweb-channels-for-youtube' ); ?></span>
                        <em class="ytc-type-desc"><?php esc_html_e( 'Show videos from one specific channel.', 'sdaweb-channels-for-youtube' ); ?></em>
                    </button>
                    <button type="button" class="ytc-type-card" data-type="channels_yt">
                        <span class="dashicons dashicons-category"></span>
                        <strong>[channels_yt]</strong>
                        <span><?php esc_html_e( 'Multiple channels', 'sdaweb-channels-for-youtube' ); ?></span>
                        <em class="ytc-type-desc"><?php esc_html_e( 'Each channel shown in its own section or tab.', 'sdaweb-channels-for-youtube' ); ?></em>
                    </button>
                    <button type="button" class="ytc-type-card" data-type="feed_yt">
                        <span class="dashicons dashicons-playlist-video"></span>
                        <strong>[feed_yt]</strong>
                        <span><?php esc_html_e( 'Combined feed', 'sdaweb-channels-for-youtube' ); ?></span>
                        <em class="ytc-type-desc"><?php esc_html_e( 'Mix videos from all channels into one list, sorted together.', 'sdaweb-channels-for-youtube' ); ?></em>
                    </button>
                    <button type="button" class="ytc-type-card" data-type="live_yt">
                        <span class="dashicons dashicons-controls-volumeon"></span>
                        <strong>[live_yt]</strong>
                        <span><?php esc_html_e( 'Live streams', 'sdaweb-channels-for-youtube' ); ?></span>
                        <em class="ytc-type-desc"><?php esc_html_e( 'Show live and upcoming streams with auto-updating badges.', 'sdaweb-channels-for-youtube' ); ?></em>
                    </button>
                </div>
            </div>

            <!-- Step 2: Options -->
            <div class="ytc-builder-step">
                <h3><?php esc_html_e( 'Options', 'sdaweb-channels-for-youtube' ); ?></h3>
                <div class="ytc-builder-options">

                    <!-- Single channel selector -->
                    <div class="ytc-opt-row ytc-opt-single-channel">
                        <label for="ytc-b-channel"><?php esc_html_e( 'Channel', 'sdaweb-channels-for-youtube' ); ?></label>
                        <select id="ytc-b-channel">
                            <?php foreach ( $channels as $ch ) : ?>
                                <option value="<?php echo esc_attr( $ch->channel_id ); ?>"
                                        data-handle="<?php echo esc_attr( $ch->handle ); ?>"
                                        data-label="<?php echo esc_attr( $ch->custom_label ); ?>">
                                    <?php echo esc_html( $ch->custom_label ?: $ch->title ); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Multi-channel selector -->
                    <div class="ytc-opt-row ytc-opt-multi-channel" style="display:none;">
                        <label><?php esc_html_e( 'Channels', 'sdaweb-channels-for-youtube' ); ?></label>
                        <div class="ytc-channel-checks">
                            <label class="ytc-check-label">
                                <input type="checkbox" class="ytc-b-ch-all" checked />
                                <strong><?php esc_html_e( 'All channels', 'sdaweb-channels-for-youtube' ); ?></strong>
                            </label>
                            <?php foreach ( $channels as $ch ) : ?>
                                <label class="ytc-check-label">
                                    <input type="checkbox" class="ytc-b-ch-item" value="<?php echo esc_attr( $ch->channel_id ); ?>" disabled />
                                    <?php echo esc_html( $ch->custom_label ?: $ch->title ); ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <p class="description">
                            <?php
                            printf(
                                wp_kses(
                                    /* translators: %s: URL to the Channels admin page */
                                    __( 'Tab order follows the drag-and-drop order on the <a href="%s">Channels page</a>.', 'sdaweb-channels-for-youtube' ),
                                    array( 'a' => array( 'href' => array() ) )
                                ),
                                esc_url( admin_url( 'admin.php?page=ytc-channels' ) )
                            );
                            ?>
                        </p>
                    </div>

                    <div class="ytc-opt-grid">
                        <div class="ytc-opt-row">
                            <label for="ytc-b-layout"><?php esc_html_e( 'Layout', 'sdaweb-channels-for-youtube' ); ?></label>
                            <select id="ytc-b-layout">
                                <option value="grid"><?php esc_html_e( 'Grid', 'sdaweb-channels-for-youtube' ); ?></option>
                                <option value="tabs"><?php esc_html_e( 'Tabs', 'sdaweb-channels-for-youtube' ); ?></option>
                                <option value="slider"><?php esc_html_e( 'Slider', 'sdaweb-channels-for-youtube' ); ?></option>
                            </select>
                            <p class="description ytc-opt-desc" id="ytc-b-layout-desc"></p>
                        </div>
                        <div class="ytc-opt-row">
                            <label for="ytc-b-columns"><?php esc_html_e( 'Columns', 'sdaweb-channels-for-youtube' ); ?></label>
                            <select id="ytc-b-columns">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3" selected>3</option>
                                <option value="4">4</option>
                            </select>
                        </div>
                        <div class="ytc-opt-row">
                            <label for="ytc-b-count"><?php esc_html_e( 'Max videos', 'sdaweb-channels-for-youtube' ); ?></label>
                            <select id="ytc-b-count">
                                <option value="6">6</option>
                                <option value="12">12</option>
                                <option value="24">24</option>
                                <option value="50" selected>50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                        <div class="ytc-opt-row ytc-opt-per-page" style="display:none;">
                            <label for="ytc-b-per-page"><?php esc_html_e( 'Per page', 'sdaweb-channels-for-youtube' ); ?></label>
                            <input type="number" id="ytc-b-per-page" value="12" min="1" max="100" step="1" style="width:70px;" />
                        </div>
                        <div class="ytc-opt-row">
                            <label for="ytc-b-sort"><?php esc_html_e( 'Sort', 'sdaweb-channels-for-youtube' ); ?></label>
                            <select id="ytc-b-sort">
                                <option value="recent"><?php esc_html_e( 'Recent', 'sdaweb-channels-for-youtube' ); ?></option>
                                <option value="popular"><?php esc_html_e( 'Popular', 'sdaweb-channels-for-youtube' ); ?></option>
                            </select>
                        </div>
                        <div class="ytc-opt-row">
                            <label for="ytc-b-player"><?php esc_html_e( 'Player', 'sdaweb-channels-for-youtube' ); ?></label>
                            <select id="ytc-b-player">
                                <option value="auto"><?php esc_html_e( 'Auto (Recommended)', 'sdaweb-channels-for-youtube' ); ?></option>
                                <option value="lightbox"><?php esc_html_e( 'Lightbox', 'sdaweb-channels-for-youtube' ); ?></option>
                                <option value="inline"><?php esc_html_e( 'Inline', 'sdaweb-channels-for-youtube' ); ?></option>
                                <option value="link"><?php esc_html_e( 'Link to YouTube', 'sdaweb-channels-for-youtube' ); ?></option>
                            </select>
                            <p class="description ytc-opt-desc" id="ytc-b-player-desc"></p>
                        </div>
                        <div class="ytc-opt-row">
                            <label for="ytc-b-pagination"><?php esc_html_e( 'Pagination', 'sdaweb-channels-for-youtube' ); ?></label>
                            <select id="ytc-b-pagination">
                                <option value="none"><?php esc_html_e( 'None', 'sdaweb-channels-for-youtube' ); ?></option>
                                <option value="loadmore"><?php esc_html_e( 'Load More', 'sdaweb-channels-for-youtube' ); ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="ytc-opt-toggles">
                        <label class="ytc-check-label">
                            <input type="checkbox" id="ytc-b-stats" checked />
                            <?php esc_html_e( 'Show stats (views & likes)', 'sdaweb-channels-for-youtube' ); ?>
                        </label>
                        <label class="ytc-check-label">
                            <input type="checkbox" id="ytc-b-duration" checked />
                            <?php esc_html_e( 'Show duration', 'sdaweb-channels-for-youtube' ); ?>
                        </label>
                        <label class="ytc-check-label">
                            <input type="checkbox" id="ytc-b-show-channel" />
                            <?php esc_html_e( 'Show channel name', 'sdaweb-channels-for-youtube' ); ?>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Step 3: Output -->
            <div class="ytc-builder-step">
                <h3><?php esc_html_e( 'Your Shortcode', 'sdaweb-channels-for-youtube' ); ?></h3>
                <div class="ytc-builder-output">
                    <code id="ytc-b-result"></code>
                    <button type="button" class="button button-primary ytc-copy-btn" id="ytc-b-copy">
                        <span class="dashicons dashicons-clipboard"></span>
                        <?php esc_html_e( 'Copy', 'sdaweb-channels-for-youtube' ); ?>
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
