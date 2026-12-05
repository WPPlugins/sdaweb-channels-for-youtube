<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer
?>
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
                            <span><?php esc_html_e( 'Responsive multi-column grid (1–6 columns). Automatically adapts to mobile, tablet, and desktop — and to the width of the column it sits in.', 'sdaweb-channels-for-youtube' ); ?></span>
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
                <p class="sdawchfo-ov-intro"><?php esc_html_e( 'Four player modes control how videos play on your site. Set per shortcode or per block.', 'sdaweb-channels-for-youtube' ); ?></p>
                <div class="sdawchfo-features-grid">
                    <div class="sdawchfo-feature sdawchfo-feature-rich">
                        <span class="dashicons dashicons-desktop"></span>
                        <div>
                            <strong><?php esc_html_e( 'Auto (default)', 'sdaweb-channels-for-youtube' ); ?></strong>
                            <span><?php esc_html_e( 'Adapts to screen size — opens a lightbox on desktop and tablet, plays inline on mobile phones. Best for mixed audiences.', 'sdaweb-channels-for-youtube' ); ?></span>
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
                        <span><?php esc_html_e( 'Stale guard: upcoming streams auto-expire 1 hour after their start time, live streams after 24 hours', 'sdaweb-channels-for-youtube' ); ?>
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
                            <span><?php esc_html_e( '27 customizable text strings — buttons, badges, headings, announcements and status messages. Full translation support via .pot file.', 'sdaweb-channels-for-youtube' ); ?></span>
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
                        <span><?php esc_html_e( 'The plugin itself sets no cookies and sends no visitor data anywhere; thumbnails come from YouTube’s image servers and the player loads only after a click', 'sdaweb-channels-for-youtube' ); ?></span>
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
                        <span><?php esc_html_e( 'Video stats: views, duration, publish date, and Shorts detection with an option to hide Shorts', 'sdaweb-channels-for-youtube' ); ?></span>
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
                <p class="sdawchfo-ov-intro"><?php esc_html_e( 'Four shortcodes cover every use case. Use the Shortcode Builder on the Dashboard for a visual interface. The live shortcode has its own, smaller set of attributes: ids, count, columns, player, show_channel, show_stats, show_duration, show_description and empty_message.', 'sdaweb-channels-for-youtube' ); ?></p>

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
                        <tr><td><code>columns</code></td><td><code>3</code></td><td><?php esc_html_e( 'Number of grid columns (1–6)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>layout</code></td><td><code>grid</code></td><td><?php esc_html_e( 'Layout mode: grid, tabs, or slider', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>sort</code></td><td><code>recent</code></td><td><?php esc_html_e( 'Sort order: recent or popular', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>player</code></td><td><code>auto</code></td><td><?php esc_html_e( 'Video player: auto (lightbox on desktop and tablet, inline on mobile phones), lightbox (always overlay), inline (play in card), or link (open on YouTube)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>pagination</code></td><td><code>none</code></td><td><?php esc_html_e( 'Pagination: none or loadmore', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>per_page</code></td><td><code>12</code></td><td><?php esc_html_e( 'Videos per Load More batch (only with pagination="loadmore")', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>show_stats</code></td><td><code>true</code></td><td><?php esc_html_e( 'Show view count and publish date on video cards', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>show_duration</code></td><td><code>true</code></td><td><?php esc_html_e( 'Show video duration badge on thumbnails', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>show_channel</code></td><td><code>false</code></td><td><?php esc_html_e( 'Show channel name on each video card', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>show_description</code></td><td><code>false</code></td><td><?php esc_html_e( 'Show the first words of the video description under the title', 'sdaweb-channels-for-youtube' ); ?></td></tr>
                        <tr><td><code>exclude_shorts</code></td><td><code>false</code></td><td><?php esc_html_e( 'Hide YouTube Shorts (not available on sdawchfo_live)', 'sdaweb-channels-for-youtube' ); ?></td></tr>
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
                        <code>[sdawchfo_feed exclude_shorts="true"]</code>
                        <span><?php esc_html_e( 'Combined feed without YouTube Shorts', 'sdaweb-channels-for-youtube' ); ?></span>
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
