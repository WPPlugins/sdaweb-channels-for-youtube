<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer

$list_table = new SDAWCHFO_Channel_List_Table();
$list_table->prepare_items();
?>
<div class="wrap sdawchfo-channels-page">
    <h1><?php esc_html_e( 'YouTube Channels', 'sdaweb-channels-for-youtube' ); ?></h1>

    <!-- Add Channel Form -->
    <div class="sdawchfo-add-channel-card">
        <h2><?php esc_html_e( 'Add Channel', 'sdaweb-channels-for-youtube' ); ?></h2>
        <form id="sdawchfo-add-channel-form" class="sdawchfo-add-form">
            <div class="sdawchfo-form-row">
                <label for="sdawchfo-channel-input"><?php esc_html_e( 'Channel URL, ID, or @handle', 'sdaweb-channels-for-youtube' ); ?></label>
                <input type="text" id="sdawchfo-channel-input" name="channel_input"
                       placeholder="<?php esc_attr_e( 'e.g. @mkbhd or https://youtube.com/@mkbhd', 'sdaweb-channels-for-youtube' ); ?>"
                       class="regular-text" required />
            </div>
            <div class="sdawchfo-form-row">
                <label for="sdawchfo-custom-label"><?php esc_html_e( 'Custom Label (optional)', 'sdaweb-channels-for-youtube' ); ?></label>
                <input type="text" id="sdawchfo-custom-label" name="custom_label"
                       placeholder="<?php esc_attr_e( 'Display name for tabs & headings', 'sdaweb-channels-for-youtube' ); ?>"
                       class="regular-text" />
            </div>
            <div class="sdawchfo-form-row">
                <button type="submit" class="button button-primary" id="sdawchfo-add-btn">
                    <?php esc_html_e( 'Add Channel', 'sdaweb-channels-for-youtube' ); ?>
                </button>
                <span class="spinner" id="sdawchfo-add-spinner"></span>
                <span class="sdawchfo-add-status"></span>
            </div>
        </form>
    </div>

    <!-- How to find channel info -->
    <div class="sdawchfo-card">
        <div class="sdawchfo-card-header sdawchfo-toggle" data-target="sdawchfo-find-channel">
            <span class="dashicons dashicons-search sdawchfo-card-icon"></span>
            <h2><?php esc_html_e( 'How to Find a Channel URL, Handle, or ID', 'sdaweb-channels-for-youtube' ); ?></h2>
            <span class="dashicons dashicons-arrow-down-alt2 sdawchfo-toggle-icon"></span>
        </div>
        <div class="sdawchfo-card-body" id="sdawchfo-find-channel">
            <p class="sdawchfo-intro"><?php esc_html_e( 'You can add any public YouTube channel using one of the three methods below. All three work — just paste or type it into the field above.', 'sdaweb-channels-for-youtube' ); ?></p>

            <div class="sdawchfo-method-cards">

                <div class="sdawchfo-method-card">
                    <div class="sdawchfo-method-header">
                        <span class="dashicons dashicons-admin-links"></span>
                        <h3><?php esc_html_e( 'Channel URL', 'sdaweb-channels-for-youtube' ); ?></h3>
                        <span class="sdawchfo-method-tag sdawchfo-tag-easiest"><?php esc_html_e( 'Easiest', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-method-body">
                        <p><?php esc_html_e( 'Copy the URL directly from your browser while visiting the channel on YouTube.', 'sdaweb-channels-for-youtube' ); ?></p>
                        <ol>
                            <li><?php esc_html_e( 'Go to the channel on YouTube.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Copy the full URL from the address bar.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Paste it into the field above.', 'sdaweb-channels-for-youtube' ); ?></li>
                        </ol>
                        <div class="sdawchfo-accepted-formats">
                            <span class="sdawchfo-format-label"><?php esc_html_e( 'Accepted formats:', 'sdaweb-channels-for-youtube' ); ?></span>
                            <code>https://www.youtube.com/@mkbhd</code>
                            <code>https://www.youtube.com/channel/UCBcRF18a7Qf58cCRy5xuWwQ</code>
                            <code>https://www.youtube.com/c/LinusTechTips</code>
                            <code>https://www.youtube.com/user/marquesbrownlee</code>
                        </div>
                    </div>
                </div>

                <div class="sdawchfo-method-card">
                    <div class="sdawchfo-method-header">
                        <span class="dashicons dashicons-nametag"></span>
                        <h3><?php esc_html_e( '@Handle', 'sdaweb-channels-for-youtube' ); ?></h3>
                        <span class="sdawchfo-method-tag sdawchfo-tag-quick"><?php esc_html_e( 'Quick', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-method-body">
                        <p><?php esc_html_e( 'Every YouTube channel has a unique handle starting with @. You can usually see it right below the channel name on their page.', 'sdaweb-channels-for-youtube' ); ?></p>
                        <ol>
                            <li><?php esc_html_e( 'Go to the channel on YouTube.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Look for the @name below the channel title (e.g. @mkbhd).', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Type or paste it into the field above — with or without the @.', 'sdaweb-channels-for-youtube' ); ?></li>
                        </ol>
                        <div class="sdawchfo-accepted-formats">
                            <span class="sdawchfo-format-label"><?php esc_html_e( 'Examples:', 'sdaweb-channels-for-youtube' ); ?></span>
                            <code>@mkbhd</code>
                            <code>mkbhd</code>
                            <code>@LinusTechTips</code>
                        </div>
                    </div>
                </div>

                <div class="sdawchfo-method-card">
                    <div class="sdawchfo-method-header">
                        <span class="dashicons dashicons-tag"></span>
                        <h3><?php esc_html_e( 'Channel ID', 'sdaweb-channels-for-youtube' ); ?></h3>
                        <span class="sdawchfo-method-tag sdawchfo-tag-advanced"><?php esc_html_e( 'Advanced', 'sdaweb-channels-for-youtube' ); ?></span>
                    </div>
                    <div class="sdawchfo-method-body">
                        <p><?php esc_html_e( 'The channel ID is a unique 24-character code starting with "UC". This is the most precise way to identify a channel.', 'sdaweb-channels-for-youtube' ); ?></p>
                        <ol>
                            <li><?php esc_html_e( 'Go to the channel on YouTube.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li><?php esc_html_e( 'Click on "More about this channel" or check the URL — some channels show the ID in the address bar.', 'sdaweb-channels-for-youtube' ); ?></li>
                            <li>
                                <?php
                                printf(
                                    wp_kses(
                                        /* translators: %s: URL to a channel ID lookup tool */
                                        __( 'If the ID is not visible, you can use a free tool like <a href="%s" target="_blank">Comment Picker</a> — paste the channel URL and it will show you the ID.', 'sdaweb-channels-for-youtube' ),
                                        array( 'a' => array( 'href' => array(), 'target' => array() ) )
                                    ),
                                    'https://commentpicker.com/youtube-channel-id.php'
                                );
                                ?>
                            </li>
                        </ol>
                        <div class="sdawchfo-accepted-formats">
                            <span class="sdawchfo-format-label"><?php esc_html_e( 'Example:', 'sdaweb-channels-for-youtube' ); ?></span>
                            <code>UCBcRF18a7Qf58cCRy5xuWwQ</code>
                        </div>
                    </div>
                </div>

            </div>

            <div class="sdawchfo-tip-box">
                <span class="dashicons dashicons-lightbulb"></span>
                <p><?php esc_html_e( 'Tip: The channel URL is the easiest option — just visit the channel on YouTube, copy the URL from the address bar, and paste it here. The plugin will figure out the rest automatically.', 'sdaweb-channels-for-youtube' ); ?></p>
            </div>
        </div>
    </div>

    <!-- Channel List -->
    <div class="sdawchfo-tip-box">
        <span class="dashicons dashicons-sort"></span>
        <p><?php esc_html_e( 'Drag rows to reorder. This order controls how channels appear in tabs and sections on your site. To set a different order on a specific page, list channel IDs in the shortcode: ids="UC...,UC..."', 'sdaweb-channels-for-youtube' ); ?></p>
    </div>
    <form id="sdawchfo-channel-list-form">
        <?php $list_table->display(); ?>
    </form>
</div>
