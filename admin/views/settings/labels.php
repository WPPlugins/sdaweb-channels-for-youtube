<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer
?>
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
    'no_live_subtext' => __( 'Upcoming streams will appear here as soon as they\'re scheduled.', 'sdaweb-channels-for-youtube' ),
    'starts_in'      => __( 'Starts in {time}', 'sdaweb-channels-for-youtube' ),
    'live_for'       => __( 'Live for {time}', 'sdaweb-channels-for-youtube' ),
    'starting_soon'  => __( 'Starting soon', 'sdaweb-channels-for-youtube' ),
    // Time units of the countdown and the "Live for" text (1.6.2). The placeholders
    // show the plugin's own translated defaults for "1" and for "2".
    /* translators: %d: number of seconds. */
    'unit_second'    => _n( '%d second', '%d seconds', 1, 'sdaweb-channels-for-youtube' ),
    /* translators: %d: number of seconds. */
    'unit_seconds'   => _n( '%d second', '%d seconds', 2, 'sdaweb-channels-for-youtube' ),
    /* translators: %d: number of minutes. */
    'unit_minute'    => _n( '%d minute', '%d minutes', 1, 'sdaweb-channels-for-youtube' ),
    /* translators: %d: number of minutes. */
    'unit_minutes'   => _n( '%d minute', '%d minutes', 2, 'sdaweb-channels-for-youtube' ),
    /* translators: %d: number of hours. */
    'unit_hour'      => _n( '%d hour', '%d hours', 1, 'sdaweb-channels-for-youtube' ),
    /* translators: %d: number of hours. */
    'unit_hours'     => _n( '%d hour', '%d hours', 2, 'sdaweb-channels-for-youtube' ),
    /* translators: %d: number of days. */
    'unit_day'       => _n( '%d day', '%d days', 1, 'sdaweb-channels-for-youtube' ),
    /* translators: %d: number of days. */
    'unit_days'      => _n( '%d day', '%d days', 2, 'sdaweb-channels-for-youtube' ),
    'channels'       => __( 'Channels', 'sdaweb-channels-for-youtube' ),
    'avatar_hint'    => __( 'Tap a channel to switch', 'sdaweb-channels-for-youtube' ),
    'live_now'       => __( 'Live now', 'sdaweb-channels-for-youtube' ),
    /* translators: {count} is a placeholder that the plugin replaces with the current concurrent viewer count. Keep the literal token {count} in your translation. */
    'watching_now'   => __( '{count} watching now', 'sdaweb-channels-for-youtube' ),
    'watch_on_yt'    => __( 'Watch on YouTube', 'sdaweb-channels-for-youtube' ),
    /* translators: %d is replaced with the number of videos that were just loaded. */
    'videos_loaded'  => __( '%d more videos loaded', 'sdaweb-channels-for-youtube' ),
);

$label_descriptions = array(
    'watch_on_yt'   => __( 'Tooltip and screen-reader label of the small YouTube icon on each video card.', 'sdaweb-channels-for-youtube' ),
    /* translators: %d is shown literally to the admin as the token to type into the label; it is not replaced here. */
    'videos_loaded' => __( 'Read out by screen readers after Load More has added videos. Use %d where the number should appear.', 'sdaweb-channels-for-youtube' ),
    'upcoming'      => __( 'Badge text shown on upcoming stream thumbnails.', 'sdaweb-channels-for-youtube' ),
    'starting_soon' => __( 'Shown on an upcoming stream once its scheduled start time has passed (or if no time was set), instead of a countdown.', 'sdaweb-channels-for-youtube' ),
    /* translators: %d is shown literally to the admin as the token to type into the label; it is not replaced here. */
    'unit_second'   => __( 'The eight time unit fields fill in the time in “Starts in” and “Live for”, for example “2 hours 14 minutes”. Each unit has one field for exactly 1 and one for every other number. Use %d where the number should appear, or type only the word.', 'sdaweb-channels-for-youtube' ),
    'no_live_subtext' => __( 'Secondary line under the empty-state message on the live shortcode. Hidden automatically when a custom empty message is set in the shortcode.', 'sdaweb-channels-for-youtube' ),
    'coming_up'    => __( 'Section heading displayed above the list of upcoming streams.', 'sdaweb-channels-for-youtube' ),
    'live_now'     => __( 'Section heading displayed above live streams (only shown when both live and upcoming exist).', 'sdaweb-channels-for-youtube' ),
    'watching_now' => __( 'Tooltip and screen-reader label for the concurrent viewer count on live badges. Use {count} where the number should appear.', 'sdaweb-channels-for-youtube' ),
);

$label_toggles = array(
    'live_now'   => 'show_live_now_heading',
    'coming_up'  => 'show_coming_up_heading',
);

// Human-readable field names so admins don't have to read raw internal keys.
$label_names = array(
    'load_more'      => __( 'Load-more button', 'sdaweb-channels-for-youtube' ),
    'loading'        => __( 'Loading text', 'sdaweb-channels-for-youtube' ),
    'no_videos'      => __( 'No videos message', 'sdaweb-channels-for-youtube' ),
    'views'          => __( '“views” word', 'sdaweb-channels-for-youtube' ),
    'ago'            => __( '“ago” word', 'sdaweb-channels-for-youtube' ),
    'subscribers'    => __( '“subscribers” word', 'sdaweb-channels-for-youtube' ),
    'live'           => __( 'Live badge text', 'sdaweb-channels-for-youtube' ),
    'short'          => __( 'Shorts badge text', 'sdaweb-channels-for-youtube' ),
    'play_video'     => __( 'Play button label', 'sdaweb-channels-for-youtube' ),
    'watch_lightbox' => __( 'Expand-to-lightbox label', 'sdaweb-channels-for-youtube' ),
    'close'          => __( 'Close button label', 'sdaweb-channels-for-youtube' ),
    'previous_video' => __( 'Previous-video label', 'sdaweb-channels-for-youtube' ),
    'next_video'     => __( 'Next-video label', 'sdaweb-channels-for-youtube' ),
    'stop_video'     => __( 'Stop-video label', 'sdaweb-channels-for-youtube' ),
    'upcoming'       => __( 'Upcoming badge text', 'sdaweb-channels-for-youtube' ),
    'coming_up'      => __( '“Coming up” heading', 'sdaweb-channels-for-youtube' ),
    'no_live_videos' => __( 'No live streams message', 'sdaweb-channels-for-youtube' ),
    'no_live_subtext' => __( 'No live streams — subtext', 'sdaweb-channels-for-youtube' ),
    'starts_in'      => __( '“Starts in” countdown', 'sdaweb-channels-for-youtube' ),
    'live_for'       => __( '“Live for” text', 'sdaweb-channels-for-youtube' ),
    'starting_soon'  => __( '“Starting soon” text', 'sdaweb-channels-for-youtube' ),
    'unit_second'    => __( 'Time unit: 1 second', 'sdaweb-channels-for-youtube' ),
    'unit_seconds'   => __( 'Time unit: several seconds', 'sdaweb-channels-for-youtube' ),
    'unit_minute'    => __( 'Time unit: 1 minute', 'sdaweb-channels-for-youtube' ),
    'unit_minutes'   => __( 'Time unit: several minutes', 'sdaweb-channels-for-youtube' ),
    'unit_hour'      => __( 'Time unit: 1 hour', 'sdaweb-channels-for-youtube' ),
    'unit_hours'     => __( 'Time unit: several hours', 'sdaweb-channels-for-youtube' ),
    'unit_day'       => __( 'Time unit: 1 day', 'sdaweb-channels-for-youtube' ),
    'unit_days'      => __( 'Time unit: several days', 'sdaweb-channels-for-youtube' ),
    'channels'       => __( '“Channels” heading (avatar strip)', 'sdaweb-channels-for-youtube' ),
    'avatar_hint'    => __( 'Avatar strip hint', 'sdaweb-channels-for-youtube' ),
    'live_now'       => __( '“Live now” heading', 'sdaweb-channels-for-youtube' ),
    'watching_now'   => __( 'Concurrent viewers text', 'sdaweb-channels-for-youtube' ),
    'watch_on_yt'    => __( '“Watch on YouTube” link label', 'sdaweb-channels-for-youtube' ),
    'videos_loaded'  => __( 'Load More announcement', 'sdaweb-channels-for-youtube' ),
);
?>
<table class="form-table">
    <?php foreach ( $label_fields as $key => $default ) : ?>
        <tr>
            <th scope="row">
                <label for="sdawchfo_label_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( isset( $label_names[ $key ] ) ? $label_names[ $key ] : ucwords( str_replace( '_', ' ', $key ) ) ); ?></label>
                <code class="sdawchfo-label-key"><?php echo esc_html( $key ); ?></code>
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
