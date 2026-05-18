<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer

$sdawchfo_site_url    = home_url();
$sdawchfo_site_parts  = wp_parse_url( $sdawchfo_site_url );
$sdawchfo_site_scheme = isset( $sdawchfo_site_parts['scheme'] ) ? $sdawchfo_site_parts['scheme'] : 'https';
$sdawchfo_site_host   = isset( $sdawchfo_site_parts['host'] ) ? $sdawchfo_site_parts['host'] : '';
if ( '' !== $sdawchfo_site_host && strpos( $sdawchfo_site_host, 'www.' ) === 0 ) {
    $sdawchfo_alt_host = substr( $sdawchfo_site_host, 4 );
} elseif ( '' !== $sdawchfo_site_host ) {
    $sdawchfo_alt_host = 'www.' . $sdawchfo_site_host;
} else {
    $sdawchfo_alt_host = '';
}
$sdawchfo_site_pattern = $sdawchfo_site_scheme . '://' . $sdawchfo_site_host . '/*';
$sdawchfo_alt_pattern  = '' !== $sdawchfo_alt_host ? $sdawchfo_site_scheme . '://' . $sdawchfo_alt_host . '/*' : '';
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
                        <p>
                            <?php
                            printf(
                                wp_kses(
                                    /* translators: %s: URL to Google Cloud Console */
                                    __( 'Go to <a href="%s" target="_blank">console.cloud.google.com</a> and sign in with any Google account (Gmail or Google Workspace). Accept the Terms of Service if prompted.', 'sdaweb-channels-for-youtube' ),
                                    array( 'a' => array( 'href' => array(), 'target' => array() ) )
                                ),
                                'https://console.cloud.google.com/'
                            );
                            ?>
                        </p>
                    </div>
                </div>

                <div class="sdawchfo-step">
                    <div class="sdawchfo-step-number">2</div>
                    <div class="sdawchfo-step-body">
                        <h4><?php esc_html_e( 'Select or create a project', 'sdaweb-channels-for-youtube' ); ?></h4>
                        <ol>
                            <li><?php esc_html_e( 'Click the project dropdown at the top of the page.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'If you already have a project you\'d like to use, simply select it and skip to step 3.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Otherwise, click "New Project" in the top-right of the dialog, enter a name (e.g. "My WordPress Site"), click "Create", and then select your new project from the dropdown.', 'sdaweb-channels-for-youtube' ); ?></li>
                        </ol>
                    </div>
                </div>

                <div class="sdawchfo-step">
                    <div class="sdawchfo-step-number">3</div>
                    <div class="sdawchfo-step-body">
                        <h4><?php esc_html_e( 'Enable the YouTube Data API v3', 'sdaweb-channels-for-youtube' ); ?></h4>
                        <p>
                            <?php
                            printf(
                                wp_kses(
                                    /* translators: %s: URL to YouTube Data API library page */
                                    __( 'Go to <a href="%s" target="_blank">APIs &amp; Services &rarr; Library</a>, search for "YouTube Data API v3", and click on it.', 'sdaweb-channels-for-youtube' ),
                                    array( 'a' => array( 'href' => array(), 'target' => array() ) )
                                ),
                                'https://console.cloud.google.com/apis/library'
                            );
                            ?>
                        </p>
                        <p><?php esc_html_e( 'Click the blue "Enable" button. If the API is already enabled in this project, you\'ll see "API Enabled" with a "Manage" button instead — that\'s fine, just continue to step 4.', 'sdaweb-channels-for-youtube' ); ?></p>
                    </div>
                </div>

                <div class="sdawchfo-step">
                    <div class="sdawchfo-step-number">4</div>
                    <div class="sdawchfo-step-body">
                        <h4><?php esc_html_e( 'Create and restrict your API key', 'sdaweb-channels-for-youtube' ); ?></h4>
                        <p>
                            <?php
                            printf(
                                wp_kses(
                                    /* translators: %s: URL to Google Cloud credentials page */
                                    __( 'Go to <a href="%s" target="_blank">APIs &amp; Services &rarr; Credentials</a>.', 'sdaweb-channels-for-youtube' ),
                                    array( 'a' => array( 'href' => array(), 'target' => array() ) )
                                ),
                                'https://console.cloud.google.com/apis/credentials'
                            );
                            ?>
                        </p>
                        <p><?php esc_html_e( 'Click "+ Create Credentials" at the top and choose "API key". A side panel titled "Create API key" will open — leave it open and fill in the fields below before clicking Create.', 'sdaweb-channels-for-youtube' ); ?></p>
                        <ul>
                            <li><strong><?php esc_html_e( 'Name:', 'sdaweb-channels-for-youtube' ); ?></strong> <?php esc_html_e( 'Give the key a recognisable name, e.g. "My WordPress YouTube key".', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><strong><?php esc_html_e( 'API restrictions:', 'sdaweb-channels-for-youtube' ); ?></strong> <?php esc_html_e( 'Open the dropdown, tick "YouTube Data API v3", and click OK. "Selected APIs: YouTube Data API v3" should now appear below.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li>
                                <strong><?php esc_html_e( 'Application restrictions:', 'sdaweb-channels-for-youtube' ); ?></strong>
                                <?php
                                printf(
                                    wp_kses(
                                        /* translators: %s: this site's URL pattern, e.g. https://example.com/* */
                                        __( 'Select "Websites". A "Website restrictions" section appears. Click "+ Add" and enter this site\'s URL pattern: <code>%s</code>', 'sdaweb-channels-for-youtube' ),
                                        array( 'code' => array() )
                                    ),
                                    esc_html( $sdawchfo_site_pattern )
                                );
                                ?>
                                <?php if ( '' !== $sdawchfo_alt_pattern ) : ?>
                                    <br>
                                    <?php
                                    printf(
                                        wp_kses(
                                            /* translators: %s: the alternate URL pattern (with or without the www prefix) */
                                            __( 'If this site is also reachable with the opposite www prefix, click "+ Add" again and enter that variant too: <code>%s</code>', 'sdaweb-channels-for-youtube' ),
                                            array( 'code' => array() )
                                        ),
                                        esc_html( $sdawchfo_alt_pattern )
                                    );
                                    ?>
                                <?php endif; ?>
                            </li>
                        </ul>
                        <p><?php esc_html_e( 'Click the blue "Create" button at the bottom of the panel. A dialog will display your new API key — copy it and paste it into the field above in WordPress.', 'sdaweb-channels-for-youtube' ); ?></p>
                    </div>
                </div>

                <div class="sdawchfo-step">
                    <div class="sdawchfo-step-number">5</div>
                    <div class="sdawchfo-step-body">
                        <h4><?php esc_html_e( '(Optional) Review or update your key later', 'sdaweb-channels-for-youtube' ); ?></h4>
                        <p>
                            <?php
                            printf(
                                wp_kses(
                                    /* translators: %s: URL to Google Cloud credentials page */
                                    __( 'You can return to <a href="%s" target="_blank">APIs &amp; Services &rarr; Credentials</a> at any time and click the key\'s name to add more referrer URLs, change the API restriction, or rotate the key.', 'sdaweb-channels-for-youtube' ),
                                    array( 'a' => array( 'href' => array(), 'target' => array() ) )
                                ),
                                'https://console.cloud.google.com/apis/credentials'
                            );
                            ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="sdawchfo-quota-box">
                <h4><span class="dashicons dashicons-info-outline"></span> <?php esc_html_e( 'Notes', 'sdaweb-channels-for-youtube' ); ?></h4>
                <ul>
                    <li><?php esc_html_e( 'The Credentials page often shows a yellow banner about configuring the OAuth consent screen — you can safely ignore it. This plugin uses a simple API key, not OAuth.', 'sdaweb-channels-for-youtube' ); ?></li>
                    <li><?php esc_html_e( 'Restrictions can take a few minutes to propagate. If the first sync returns a "referrer not allowed" or "API key not valid" error, wait 2–3 minutes and try again.', 'sdaweb-channels-for-youtube' ); ?></li>
                </ul>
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
