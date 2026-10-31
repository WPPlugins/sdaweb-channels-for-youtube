<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer

$channel_count = SDAWCHFO_Channel_Manager::count();
$video_count   = SDAWCHFO_Video_Manager::total_count();
$live_count    = SDAWCHFO_Video_Manager::count_live();
$api_key       = get_option( 'sdawchfo_api_key', '' );
$channels      = SDAWCHFO_Channel_Manager::get_channels();
?>
<div class="wrap sdawchfo-dashboard">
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
                    esc_url( admin_url( 'admin.php?page=sdawchfo-settings' ) )
                );
                ?>
            </p>
        </div>
    <?php endif; ?>

    <div class="sdawchfo-stats-grid">
        <div class="sdawchfo-stat-card">
            <span class="sdawchfo-stat-number"><?php echo esc_html( $channel_count ); ?></span>
            <span class="sdawchfo-stat-label"><?php esc_html_e( 'Channels', 'sdaweb-channels-for-youtube' ); ?></span>
        </div>
        <div class="sdawchfo-stat-card">
            <span class="sdawchfo-stat-number"><?php echo esc_html( $video_count ); ?></span>
            <span class="sdawchfo-stat-label"><?php esc_html_e( 'Videos Cached', 'sdaweb-channels-for-youtube' ); ?></span>
        </div>
        <div class="sdawchfo-stat-card">
            <span class="sdawchfo-stat-number"><?php echo esc_html( get_option( 'sdawchfo_cache_interval', 6 ) . 'h' ); ?></span>
            <span class="sdawchfo-stat-label"><?php esc_html_e( 'Refresh Interval', 'sdaweb-channels-for-youtube' ); ?></span>
        </div>
        <div class="sdawchfo-stat-card">
            <span class="sdawchfo-stat-number"><?php echo esc_html( $live_count ); ?></span>
            <span class="sdawchfo-stat-label"><?php esc_html_e( 'Live / Upcoming', 'sdaweb-channels-for-youtube' ); ?></span>
        </div>
        <?php $sdawchfo_health = SDAWCHFO_API::get_health(); ?>
        <div class="sdawchfo-stat-card sdawchfo-health-card sdawchfo-health-<?php echo esc_attr( $sdawchfo_health['state'] ); ?>">
            <span class="sdawchfo-stat-number"><?php echo esc_html( $sdawchfo_health['label'] ); ?></span>
            <span class="sdawchfo-stat-label"><?php esc_html_e( 'YouTube API', 'sdaweb-channels-for-youtube' ); ?></span>
            <span class="sdawchfo-stat-note"><?php echo esc_html( $sdawchfo_health['message'] ); ?></span>
        </div>
    </div>

    <?php if ( empty( $api_key ) || empty( $channels ) ) : ?>
        <div class="sdawchfo-card sdawchfo-getting-started-card">
            <div class="sdawchfo-card-header sdawchfo-toggle sdawchfo-open" data-target="sdawchfo-getting-started">
                <span class="dashicons dashicons-welcome-learn-more sdawchfo-card-icon"></span>
                <h2><?php esc_html_e( 'Getting Started', 'sdaweb-channels-for-youtube' ); ?></h2>
                <span class="dashicons dashicons-arrow-down-alt2 sdawchfo-toggle-icon"></span>
            </div>
            <div class="sdawchfo-card-body sdawchfo-visible" id="sdawchfo-getting-started">
                <p class="sdawchfo-intro"><?php esc_html_e( 'Follow these steps to start displaying YouTube videos on your site:', 'sdaweb-channels-for-youtube' ); ?></p>
                <div class="sdawchfo-steps">
                    <div class="sdawchfo-step">
                        <div class="sdawchfo-step-number <?php echo esc_attr( ! empty( $api_key ) ? 'sdawchfo-step-done' : '' ); ?>">1</div>
                        <div class="sdawchfo-step-body">
                            <h4><?php esc_html_e( 'Add your YouTube API key', 'sdaweb-channels-for-youtube' ); ?></h4>
                            <?php if ( empty( $api_key ) ) : ?>
                                <p>
                                    <?php
                                    printf(
                                        wp_kses(
                                            /* translators: %s: URL to the plugin settings page */
                                            __( 'Go to <a href="%s">Settings</a> and enter your YouTube Data API v3 key. The Settings page includes a complete step-by-step guide for getting a free API key from Google.', 'sdaweb-channels-for-youtube' ),
                                            array( 'a' => array( 'href' => array() ) )
                                        ),
                                        esc_url( admin_url( 'admin.php?page=sdawchfo-settings' ) )
                                    );
                                    ?>
                                </p>
                            <?php else : ?>
                                <p class="sdawchfo-step-complete"><?php esc_html_e( 'Done! API key is configured.', 'sdaweb-channels-for-youtube' ); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="sdawchfo-step">
                        <div class="sdawchfo-step-number <?php echo esc_attr( ! empty( $channels ) ? 'sdawchfo-step-done' : '' ); ?>">2</div>
                        <div class="sdawchfo-step-body">
                            <h4><?php esc_html_e( 'Add your first channel', 'sdaweb-channels-for-youtube' ); ?></h4>
                            <?php if ( empty( $channels ) ) : ?>
                                <p>
                                    <?php
                                    printf(
                                        wp_kses(
                                            /* translators: %s: URL to the channels management page */
                                            __( 'Go to <a href="%s">Channels</a> and paste a YouTube channel URL, handle (@username), or channel ID. The plugin will find the channel and start caching its videos.', 'sdaweb-channels-for-youtube' ),
                                            array( 'a' => array( 'href' => array() ) )
                                        ),
                                        esc_url( admin_url( 'admin.php?page=sdawchfo-channels' ) )
                                    );
                                    ?>
                                </p>
                            <?php else : ?>
                                <p class="sdawchfo-step-complete">
                                    <?php
                                    printf(
                                        /* translators: %d: number of channels */
                                        esc_html( _n( 'Done! You have %d channel.', 'Done! You have %d channels.', $channel_count, 'sdaweb-channels-for-youtube' ) ),
                                        (int) $channel_count
                                    );
                                    ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="sdawchfo-step">
                        <div class="sdawchfo-step-number">3</div>
                        <div class="sdawchfo-step-body">
                            <h4><?php esc_html_e( 'Display videos on your site', 'sdaweb-channels-for-youtube' ); ?></h4>
                            <p><?php esc_html_e( 'Use the Shortcode Builder below to generate a shortcode, then paste it into any page or post. You can also use the YouTube Channel block in the Gutenberg editor.', 'sdaweb-channels-for-youtube' ); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ( ! empty( $channels ) ) : ?>
        <h2><?php esc_html_e( 'Channel Status', 'sdaweb-channels-for-youtube' ); ?></h2>
        <table class="widefat sdawchfo-status-table">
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
                    $meta = SDAWCHFO_Cache::get_cache_status( $ch->channel_id );
                ?>
                    <tr>
                        <td>
                            <?php if ( $ch->avatar_url ) : ?>
                                <img src="<?php echo esc_url( $ch->avatar_url ); ?>" width="24" height="24" class="sdawchfo-mini-avatar" />
                            <?php endif; ?>
                            <?php echo esc_html( $ch->custom_label ?: $ch->title ); ?>
                        </td>
                        <td>
                            <?php
                            if ( $meta && $meta->last_fetch ) {
                                // Stored as Y-m-d H:i:s UTC; tag the string so strtotime() never reads it as server-local.
                                echo esc_html( human_time_diff( strtotime( $meta->last_fetch . ' UTC' ), time() ) ) . ' ' . esc_html__( 'ago', 'sdaweb-channels-for-youtube' );
                            } else {
                                echo '<em>' . esc_html__( 'Never', 'sdaweb-channels-for-youtube' ) . '</em>';
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            if ( $meta && $meta->next_fetch ) {
                                $next = strtotime( $meta->next_fetch . ' UTC' );
                                if ( $next > time() ) {
                                    /* translators: %s: a duration such as "3 hours" */
                                    echo esc_html( sprintf( __( 'in %s', 'sdaweb-channels-for-youtube' ), human_time_diff( time(), $next ) ) );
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
                                <span class="sdawchfo-status sdawchfo-status-<?php echo esc_attr( $meta->status ); ?>">
                                    <?php echo esc_html( SDAWCHFO_Admin::status_label( $meta->status ) ); ?>
                                </span>
                            <?php else : ?>
                                <span class="sdawchfo-status sdawchfo-status-pending"><?php echo esc_html( SDAWCHFO_Admin::status_label( 'pending' ) ); ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p style="margin-top: 1em;">
            <button type="button" class="button button-primary sdawchfo-refresh-all-btn">
                <?php esc_html_e( 'Refresh All Channels', 'sdaweb-channels-for-youtube' ); ?>
            </button>
            <span class="sdawchfo-refresh-all-status"></span>
        </p>
    <?php endif; ?>

    <!-- Shortcode Builder -->
    <div class="sdawchfo-card sdawchfo-builder-card">
        <div class="sdawchfo-card-header sdawchfo-toggle sdawchfo-open" data-target="sdawchfo-builder">
            <span class="dashicons dashicons-shortcode sdawchfo-card-icon"></span>
            <h2><?php esc_html_e( 'Shortcode Builder', 'sdaweb-channels-for-youtube' ); ?></h2>
            <span class="dashicons dashicons-arrow-down-alt2 sdawchfo-toggle-icon"></span>
        </div>
        <div class="sdawchfo-card-body sdawchfo-visible" id="sdawchfo-builder">
            <p class="sdawchfo-intro"><?php esc_html_e( 'Build a shortcode visually, then copy and paste it into any page or post.', 'sdaweb-channels-for-youtube' ); ?></p>

            <!-- Step 1: Type selector -->
            <div class="sdawchfo-builder-step">
                <h3><?php esc_html_e( 'Shortcode Type', 'sdaweb-channels-for-youtube' ); ?></h3>
                <div class="sdawchfo-type-cards">
                    <button type="button" class="sdawchfo-type-card sdawchfo-active" data-type="sdawchfo_channel">
                        <span class="dashicons dashicons-format-video"></span>
                        <strong>[sdawchfo_channel]</strong>
                        <span><?php esc_html_e( 'Single channel', 'sdaweb-channels-for-youtube' ); ?></span>
                        <em class="sdawchfo-type-desc"><?php esc_html_e( 'Show videos from one specific channel.', 'sdaweb-channels-for-youtube' ); ?></em>
                    </button>
                    <button type="button" class="sdawchfo-type-card" data-type="sdawchfo_channels">
                        <span class="dashicons dashicons-category"></span>
                        <strong>[sdawchfo_channels]</strong>
                        <span><?php esc_html_e( 'Multiple channels', 'sdaweb-channels-for-youtube' ); ?></span>
                        <em class="sdawchfo-type-desc"><?php esc_html_e( 'Each channel shown in its own section or tab.', 'sdaweb-channels-for-youtube' ); ?></em>
                    </button>
                    <button type="button" class="sdawchfo-type-card" data-type="sdawchfo_feed">
                        <span class="dashicons dashicons-playlist-video"></span>
                        <strong>[sdawchfo_feed]</strong>
                        <span><?php esc_html_e( 'Combined feed', 'sdaweb-channels-for-youtube' ); ?></span>
                        <em class="sdawchfo-type-desc"><?php esc_html_e( 'Mix videos from all channels into one list, sorted together.', 'sdaweb-channels-for-youtube' ); ?></em>
                    </button>
                    <button type="button" class="sdawchfo-type-card" data-type="sdawchfo_live">
                        <span class="dashicons dashicons-controls-volumeon"></span>
                        <strong>[sdawchfo_live]</strong>
                        <span><?php esc_html_e( 'Live streams', 'sdaweb-channels-for-youtube' ); ?></span>
                        <em class="sdawchfo-type-desc"><?php esc_html_e( 'Show live and upcoming streams with auto-updating badges.', 'sdaweb-channels-for-youtube' ); ?></em>
                    </button>
                </div>
            </div>

            <!-- Step 2: Options -->
            <div class="sdawchfo-builder-step">
                <h3><?php esc_html_e( 'Options', 'sdaweb-channels-for-youtube' ); ?></h3>
                <div class="sdawchfo-builder-options">

                    <!-- Single channel selector -->
                    <div class="sdawchfo-opt-row sdawchfo-opt-single-channel">
                        <label for="sdawchfo-b-channel"><?php esc_html_e( 'Channel', 'sdaweb-channels-for-youtube' ); ?></label>
                        <select id="sdawchfo-b-channel">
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
                    <div class="sdawchfo-opt-row sdawchfo-opt-multi-channel" style="display:none;">
                        <label><?php esc_html_e( 'Channels', 'sdaweb-channels-for-youtube' ); ?></label>
                        <div class="sdawchfo-channel-checks">
                            <label class="sdawchfo-check-label">
                                <input type="checkbox" class="sdawchfo-b-ch-all" checked />
                                <strong><?php esc_html_e( 'All channels', 'sdaweb-channels-for-youtube' ); ?></strong>
                            </label>
                            <?php foreach ( $channels as $ch ) : ?>
                                <label class="sdawchfo-check-label">
                                    <input type="checkbox" class="sdawchfo-b-ch-item" value="<?php echo esc_attr( $ch->channel_id ); ?>" disabled />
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
                                esc_url( admin_url( 'admin.php?page=sdawchfo-channels' ) )
                            );
                            ?>
                        </p>
                    </div>

                    <div class="sdawchfo-opt-grid">
                        <div class="sdawchfo-opt-row">
                            <label for="sdawchfo-b-layout"><?php esc_html_e( 'Layout', 'sdaweb-channels-for-youtube' ); ?></label>
                            <select id="sdawchfo-b-layout">
                                <option value="grid"><?php esc_html_e( 'Grid', 'sdaweb-channels-for-youtube' ); ?></option>
                                <option value="tabs"><?php esc_html_e( 'Tabs', 'sdaweb-channels-for-youtube' ); ?></option>
                                <option value="slider"><?php esc_html_e( 'Slider', 'sdaweb-channels-for-youtube' ); ?></option>
                            </select>
                            <p class="description sdawchfo-opt-desc" id="sdawchfo-b-layout-desc"></p>
                        </div>
                        <div class="sdawchfo-opt-row">
                            <label for="sdawchfo-b-columns"><?php esc_html_e( 'Columns', 'sdaweb-channels-for-youtube' ); ?></label>
                            <select id="sdawchfo-b-columns">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3" selected>3</option>
                                <option value="4">4</option>
                            </select>
                        </div>
                        <div class="sdawchfo-opt-row">
                            <label for="sdawchfo-b-count"><?php esc_html_e( 'Max videos', 'sdaweb-channels-for-youtube' ); ?></label>
                            <?php $builder_count = (int) get_option( 'sdawchfo_default_count', 50 ); ?>
                            <select id="sdawchfo-b-count">
                                <?php foreach ( array( 6, 12, 24, 50, 100 ) as $bc_val ) : ?>
                                    <option value="<?php echo esc_attr( $bc_val ); ?>" <?php selected( $builder_count, $bc_val ); ?>><?php echo esc_html( $bc_val ); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="sdawchfo-opt-row sdawchfo-opt-per-page" style="display:none;">
                            <label for="sdawchfo-b-per-page"><?php esc_html_e( 'Per page', 'sdaweb-channels-for-youtube' ); ?></label>
                            <input type="number" id="sdawchfo-b-per-page" value="12" min="1" max="100" step="1" style="width:70px;" />
                        </div>
                        <div class="sdawchfo-opt-row">
                            <label for="sdawchfo-b-sort"><?php esc_html_e( 'Sort', 'sdaweb-channels-for-youtube' ); ?></label>
                            <select id="sdawchfo-b-sort">
                                <option value="recent"><?php esc_html_e( 'Recent', 'sdaweb-channels-for-youtube' ); ?></option>
                                <option value="popular"><?php esc_html_e( 'Popular', 'sdaweb-channels-for-youtube' ); ?></option>
                            </select>
                        </div>
                        <div class="sdawchfo-opt-row">
                            <label for="sdawchfo-b-player"><?php esc_html_e( 'Player', 'sdaweb-channels-for-youtube' ); ?></label>
                            <select id="sdawchfo-b-player">
                                <option value="auto"><?php esc_html_e( 'Auto (Recommended)', 'sdaweb-channels-for-youtube' ); ?></option>
                                <option value="lightbox"><?php esc_html_e( 'Lightbox', 'sdaweb-channels-for-youtube' ); ?></option>
                                <option value="inline"><?php esc_html_e( 'Inline', 'sdaweb-channels-for-youtube' ); ?></option>
                                <option value="link"><?php esc_html_e( 'Link to YouTube', 'sdaweb-channels-for-youtube' ); ?></option>
                            </select>
                            <p class="description sdawchfo-opt-desc" id="sdawchfo-b-player-desc"></p>
                        </div>
                        <div class="sdawchfo-opt-row">
                            <label for="sdawchfo-b-pagination"><?php esc_html_e( 'Pagination', 'sdaweb-channels-for-youtube' ); ?></label>
                            <select id="sdawchfo-b-pagination">
                                <option value="none"><?php esc_html_e( 'None', 'sdaweb-channels-for-youtube' ); ?></option>
                                <option value="loadmore"><?php esc_html_e( 'Load More', 'sdaweb-channels-for-youtube' ); ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="sdawchfo-opt-toggles">
                        <label class="sdawchfo-check-label">
                            <input type="checkbox" id="sdawchfo-b-stats" checked />
                            <?php esc_html_e( 'Show stats (views & date)', 'sdaweb-channels-for-youtube' ); ?>
                        </label>
                        <label class="sdawchfo-check-label">
                            <input type="checkbox" id="sdawchfo-b-duration" checked />
                            <?php esc_html_e( 'Show duration', 'sdaweb-channels-for-youtube' ); ?>
                        </label>
                        <label class="sdawchfo-check-label">
                            <input type="checkbox" id="sdawchfo-b-show-channel" />
                            <?php esc_html_e( 'Show channel name', 'sdaweb-channels-for-youtube' ); ?>
                        </label>
                        <label class="sdawchfo-check-label">
                            <input type="checkbox" id="sdawchfo-b-show-description" />
                            <?php esc_html_e( 'Show description', 'sdaweb-channels-for-youtube' ); ?>
                        </label>
                        <label class="sdawchfo-check-label">
                            <input type="checkbox" id="sdawchfo-b-exclude-shorts" />
                            <?php esc_html_e( 'Exclude Shorts', 'sdaweb-channels-for-youtube' ); ?>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Step 3: Output -->
            <div class="sdawchfo-builder-step">
                <h3><?php esc_html_e( 'Your Shortcode', 'sdaweb-channels-for-youtube' ); ?></h3>
                <div class="sdawchfo-builder-output">
                    <code id="sdawchfo-b-result"></code>
                    <button type="button" class="button button-primary sdawchfo-copy-btn" id="sdawchfo-b-copy">
                        <span class="dashicons dashicons-clipboard"></span>
                        <?php esc_html_e( 'Copy', 'sdaweb-channels-for-youtube' ); ?>
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
