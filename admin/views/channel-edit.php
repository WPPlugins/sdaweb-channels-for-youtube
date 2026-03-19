<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin page routing, no data modification.
$channel_id = isset( $_GET['channel_id'] ) ? absint( $_GET['channel_id'] ) : 0;
$channel    = $channel_id ? SDAWCHFO_Channel_Manager::get_channel( $channel_id ) : null;

if ( ! $channel ) {
    echo '<div class="wrap"><p>' . esc_html__( 'Channel not found.', 'sdaweb-channels-for-youtube' ) . '</p></div>';
    return;
}

// Handle form submission.
if ( isset( $_POST['sdawchfo_save_channel'] ) && isset( $_POST['_wpnonce'] ) && current_user_can( 'manage_options' ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'sdawchfo_edit_channel_' . $channel_id ) ) {
    $custom_label = isset( $_POST['custom_label'] ) ? sanitize_text_field( wp_unslash( $_POST['custom_label'] ) ) : '';
    SDAWCHFO_Channel_Manager::update_channel( $channel_id, array( 'custom_label' => $custom_label ) );
    $channel = SDAWCHFO_Channel_Manager::get_channel( $channel_id );
    echo '<div class="notice notice-success"><p>' . esc_html__( 'Channel updated.', 'sdaweb-channels-for-youtube' ) . '</p></div>';
}

$cache_meta  = SDAWCHFO_Cache::get_cache_status( $channel->channel_id );
$video_count = SDAWCHFO_Video_Manager::count_by_channel( $channel->channel_id );
?>
<div class="wrap sdawchfo-channel-edit">
    <h1>
        <a href="<?php echo esc_url( admin_url( 'admin.php?page=sdawchfo-channels' ) ); ?>" class="page-title-action">&larr; <?php esc_html_e( 'Back to Channels', 'sdaweb-channels-for-youtube' ); ?></a>
        <?php esc_html_e( 'Edit Channel', 'sdaweb-channels-for-youtube' ); ?>
    </h1>

    <div class="sdawchfo-channel-info-card">
        <?php if ( $channel->avatar_url ) : ?>
            <img src="<?php echo esc_url( $channel->avatar_url ); ?>" alt="" class="sdawchfo-edit-avatar" />
        <?php endif; ?>
        <div class="sdawchfo-channel-details">
            <h2><?php echo esc_html( $channel->title ); ?></h2>
            <?php if ( $channel->handle ) : ?>
                <p class="sdawchfo-handle"><?php echo esc_html( $channel->handle ); ?></p>
            <?php endif; ?>
            <p>
                <?php echo esc_html( number_format_i18n( $channel->subscriber_count ) ); ?> <?php esc_html_e( 'subscribers', 'sdaweb-channels-for-youtube' ); ?>
                &middot;
                <?php echo esc_html( $video_count ); ?> <?php esc_html_e( 'videos cached', 'sdaweb-channels-for-youtube' ); ?>
            </p>
        </div>
    </div>

    <form method="post">
        <?php wp_nonce_field( 'sdawchfo_edit_channel_' . $channel_id ); ?>

        <table class="form-table">
            <tr>
                <th><label for="custom_label"><?php esc_html_e( 'Custom Label', 'sdaweb-channels-for-youtube' ); ?></label></th>
                <td>
                    <input type="text" name="custom_label" id="custom_label"
                           value="<?php echo esc_attr( $channel->custom_label ); ?>"
                           class="regular-text" />
                    <p class="description"><?php esc_html_e( 'Display name used in tabs and headings. Leave blank to use the YouTube channel name.', 'sdaweb-channels-for-youtube' ); ?></p>
                </td>
            </tr>
            <tr>
                <th><?php esc_html_e( 'Channel ID', 'sdaweb-channels-for-youtube' ); ?></th>
                <td><code><?php echo esc_html( $channel->channel_id ); ?></code></td>
            </tr>
            <tr>
                <th><?php esc_html_e( 'Uploads Playlist', 'sdaweb-channels-for-youtube' ); ?></th>
                <td><code><?php echo esc_html( $channel->uploads_playlist_id ); ?></code></td>
            </tr>
            <tr>
                <th><?php esc_html_e( 'Cache Status', 'sdaweb-channels-for-youtube' ); ?></th>
                <td>
                    <?php if ( $cache_meta ) : ?>
                        <span class="sdawchfo-status sdawchfo-status-<?php echo esc_attr( $cache_meta->status ); ?>">
                            <?php echo esc_html( $cache_meta->status ); ?>
                        </span>
                        <?php if ( $cache_meta->last_fetch ) : ?>
                            — <?php esc_html_e( 'Last fetch:', 'sdaweb-channels-for-youtube' ); ?>
                            <?php echo esc_html( $cache_meta->last_fetch ); ?>
                        <?php endif; ?>
                    <?php else : ?>
                        <em><?php esc_html_e( 'Not yet fetched', 'sdaweb-channels-for-youtube' ); ?></em>
                    <?php endif; ?>
                    <br />
                    <button type="button" class="button sdawchfo-refresh-btn" data-id="<?php echo esc_attr( $channel->id ); ?>" style="margin-top:8px;">
                        <?php esc_html_e( 'Refresh Now', 'sdaweb-channels-for-youtube' ); ?>
                    </button>
                </td>
            </tr>
            <tr>
                <th><?php esc_html_e( 'Shortcode', 'sdaweb-channels-for-youtube' ); ?></th>
                <td>
                    <code>[sdawchfo_channel id="<?php echo esc_attr( $channel->channel_id ); ?>"]</code>
                    <?php if ( $channel->handle ) : ?>
                        <br /><?php esc_html_e( 'or', 'sdaweb-channels-for-youtube' ); ?>
                        <code>[sdawchfo_channel handle="<?php echo esc_attr( ltrim( $channel->handle, '@' ) ); ?>"]</code>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" name="sdawchfo_save_channel" class="button button-primary" value="<?php esc_attr_e( 'Save Changes', 'sdaweb-channels-for-youtube' ); ?>" />
        </p>
    </form>
</div>
