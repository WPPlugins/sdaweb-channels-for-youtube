<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer
?>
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
