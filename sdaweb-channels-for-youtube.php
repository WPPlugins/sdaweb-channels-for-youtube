<?php
/**
 * Plugin Name: SDAweb Channels for YouTube
 * Description: Curate YouTube channels and display their videos on your site with grids, tabs, and lightbox playback.
 * Version:     1.6.2
 * Author:      SDAweb - Rune Stake Stavdal, Vinjar Romsvik, Christer Andvik
 * Author URI:  https://sdaweb.no
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: sdaweb-channels-for-youtube
 * Domain Path: /languages
 * Requires at least: 6.2
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'SDAWCHFO_VERSION' ) ) {
    $sdawchfo_plugin_data = get_file_data( __FILE__, array( 'Version' => 'Version' ) );
    define( 'SDAWCHFO_VERSION', $sdawchfo_plugin_data['Version'] );
}
if ( ! defined( 'SDAWCHFO_PLUGIN_FILE' ) )     define( 'SDAWCHFO_PLUGIN_FILE', __FILE__ );
if ( ! defined( 'SDAWCHFO_PLUGIN_DIR' ) )      define( 'SDAWCHFO_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
if ( ! defined( 'SDAWCHFO_PLUGIN_URL' ) )      define( 'SDAWCHFO_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
if ( ! defined( 'SDAWCHFO_PLUGIN_BASENAME' ) ) define( 'SDAWCHFO_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

require_once SDAWCHFO_PLUGIN_DIR . 'includes/class-plugin.php';

/**
 * Get a customizable frontend label.
 *
 * Returns the admin-defined label if set, otherwise falls back to the
 * translatable default via __().
 *
 * @param string $key Label key (e.g. 'load_more', 'views').
 * @return string
 */
function sdawchfo_label( $key ) {
    static $labels = null;
    if ( null === $labels ) {
        $defaults = array(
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
            'no_live_subtext' => __( 'Upcoming streams will appear here as soon as they\'re scheduled.', 'sdaweb-channels-for-youtube' ),
            /* translators: {time} is a placeholder that the plugin replaces with a human-readable duration like "5 minutes" or "2 hours". Keep the literal token {time} in your translation. */
            'starts_in'      => __( 'Starts in {time}', 'sdaweb-channels-for-youtube' ),
            /* translators: {time} is a placeholder that the plugin replaces with a human-readable duration like "5 minutes" or "2 hours". Keep the literal token {time} in your translation. */
            'live_for'       => __( 'Live for {time}', 'sdaweb-channels-for-youtube' ),
            'starting_soon'  => __( 'Starting soon', 'sdaweb-channels-for-youtube' ),
            'channels'       => __( 'Channels', 'sdaweb-channels-for-youtube' ),
            'avatar_hint'    => __( 'Tap a channel to switch', 'sdaweb-channels-for-youtube' ),
            'watch_on_yt'    => __( 'Watch on YouTube', 'sdaweb-channels-for-youtube' ),
            'live_now'       => __( 'Live now', 'sdaweb-channels-for-youtube' ),
            'coming_up'      => __( 'Coming up', 'sdaweb-channels-for-youtube' ),
            /* translators: {count} is a placeholder that the plugin replaces with the current concurrent viewer count. Keep the literal token {count} in your translation. */
            'watching_now'   => __( '{count} watching now', 'sdaweb-channels-for-youtube' ),
            /* translators: %d is replaced with the number of videos that were just loaded. */
            'videos_loaded'  => __( '%d more videos loaded', 'sdaweb-channels-for-youtube' ),
        );
        $saved  = get_option( 'sdawchfo_labels', array() );
        $labels = array_merge( $defaults, array_filter( (array) $saved, function( $v ) { return '' !== $v; } ) );
    }
    return isset( $labels[ $key ] ) ? $labels[ $key ] : $key;
}

/**
 * Get a customizable frontend style value.
 *
 * Returns the admin-defined style if set, otherwise falls back to
 * the built-in default.
 *
 * @param string $key Style key (e.g. 'load_more_color', 'live_badge_style').
 * @return string
 */
function sdawchfo_style( $key ) {
    static $styles = null;
    if ( null === $styles ) {
        $defaults = array(
            'load_more_color'      => '#6366f1',
            'load_more_hover'      => '#4f46e5',
            'load_more_style'      => 'outline',
            'live_badge_color'     => '#e53e3e',
            'live_badge_style'     => 'pill',
            'upcoming_badge_color' => '#3182ce',
            'upcoming_badge_style' => 'pill',
            'upcoming_icon'        => 'signal',
            'tab_active_color'     => '#6366f1',
            'tab_style'            => 'subtle',
            'desktop_nav'          => 'scroll',
            'avatar_label_dir'     => 'end',
            'play_btn_color'       => 'rgba(0, 0, 0, 0.65)',
            'play_btn_hover'       => '#ff0000',
            'play_btn_size'        => 'medium',
            'play_btn_shape'       => 'rounded',
            'play_btn_visible'     => '1',
            'scheduled_time_color' => '#3182ce',
            'live_since_color'     => '#e53e3e',
        );
        $saved  = get_option( 'sdawchfo_styles', array() );
        $styles = array_merge( $defaults, array_filter( (array) $saved, function( $v ) { return '' !== $v; } ) );
    }
    return isset( $styles[ $key ] ) ? $styles[ $key ] : '';
}

/**
 * Get the singleton plugin instance.
 */
function sdawchfo() {
    return SDAWCHFO_Plugin::instance();
}

/**
 * Turn a "Starts in" / "Live for" label into a template with one {time}
 * placeholder, for the clock that keeps ticking in the browser (1.6.2).
 * Labels may carry {time} or %s, or neither (the time is then appended).
 *
 * @param string $label The label as set under Labels.
 * @return string
 */
function sdawchfo_clock_template( $label ) {
    $label = (string) $label;
    if ( false !== strpos( $label, '{time}' ) ) {
        return $label;
    }
    if ( false !== strpos( $label, '%s' ) ) {
        return str_replace( '%s', '{time}', $label );
    }
    return $label . ' {time}';
}

/**
 * A number of seconds, minutes, hours or days in words (1.6.2), returned with
 * the %d still in place. A site can set its own words under Settings → Labels
 * (one field for "1", one for every other number); otherwise the English
 * default goes through the plugin's translations, with full plural support.
 *
 * @param string $unit second|minute|hour|day.
 * @param int    $n    The number, for the plural form.
 * @return string
 */
function sdawchfo_time_unit( $unit, $n ) {
    if ( ! in_array( $unit, array( 'second', 'minute', 'hour', 'day' ), true ) ) {
        $unit = 'day';
    }
    $saved = (array) get_option( 'sdawchfo_labels', array() );
    $key   = 'unit_' . $unit . ( 1 === (int) $n ? '' : 's' );
    if ( isset( $saved[ $key ] ) && '' !== trim( (string) $saved[ $key ] ) ) {
        $own = trim( (string) $saved[ $key ] );
        // Just the word ("minutter") is fine too: the number then goes in front.
        return false === strpos( $own, '%d' ) ? '%d ' . $own : $own;
    }

    switch ( $unit ) {
        case 'second':
            /* translators: %d: number of seconds. */
            return _n( '%d second', '%d seconds', $n, 'sdaweb-channels-for-youtube' );
        case 'minute':
            /* translators: %d: number of minutes. */
            return _n( '%d minute', '%d minutes', $n, 'sdaweb-channels-for-youtube' );
        case 'hour':
            /* translators: %d: number of hours. */
            return _n( '%d hour', '%d hours', $n, 'sdaweb-channels-for-youtube' );
        default:
            /* translators: %d: number of days. */
            return _n( '%d day', '%d days', $n, 'sdaweb-channels-for-youtube' );
    }
}

/**
 * A time span in words: "45 seconds", "14 minutes", "2 hours 14 minutes",
 * "3 days 5 hours". A countdown is rounded up, time already passed is rounded
 * down. The script in the browser builds the same texts (formatSpan).
 *
 * @param int  $seconds   Length of the span.
 * @param bool $countdown True for "starts in", false for "live for".
 * @return string
 */
function sdawchfo_time_span( $seconds, $countdown ) {
    $seconds = max( 0, (int) $seconds );
    if ( $countdown && $seconds < 60 ) {
        $n = max( 1, $seconds );
        return str_replace( '%d', (string) $n, sdawchfo_time_unit( 'second', $n ) );
    }
    $mins = max( 1, $countdown ? (int) ceil( $seconds / 60 ) : (int) floor( $seconds / 60 ) );
    if ( $mins < 60 ) {
        return str_replace( '%d', (string) $mins, sdawchfo_time_unit( 'minute', $mins ) );
    }
    if ( $mins < 1440 ) {
        $big   = array( 'hour', (int) floor( $mins / 60 ) );
        $small = array( 'minute', $mins % 60 );
    } else {
        $hours = (int) floor( $mins / 60 );
        $big   = array( 'day', (int) floor( $hours / 24 ) );
        $small = array( 'hour', $hours % 24 );
    }
    $out = str_replace( '%d', (string) $big[1], sdawchfo_time_unit( $big[0], $big[1] ) );
    if ( $small[1] > 0 ) {
        $out .= ' ' . str_replace( '%d', (string) $small[1], sdawchfo_time_unit( $small[0], $small[1] ) );
    }
    return $out;
}

/**
 * The unit words for the browser, with the plural rules of the site language
 * already applied: per unit the distinct forms ('f') and, for each number from
 * 1 up, which form it takes ('i', one digit per number). Small, and right for
 * languages with more than two plural forms.
 *
 * @return array
 */
function sdawchfo_time_unit_tables() {
    $tables = array();
    foreach ( array( 'second' => 59, 'minute' => 59, 'hour' => 23, 'day' => 100 ) as $unit => $max ) {
        $forms = array();
        $index = '';
        for ( $n = 1; $n <= $max; $n++ ) {
            $form = sdawchfo_time_unit( $unit, $n );
            $pos  = array_search( $form, $forms, true );
            if ( false === $pos ) {
                $forms[] = $form;
                $pos     = count( $forms ) - 1;
            }
            $index .= (string) min( 9, $pos );
        }
        $tables[ $unit ] = array(
            'f' => $forms,
            'i' => $index,
        );
    }
    return $tables;
}

/**
 * Format large numbers (e.g. 1.2M, 45K).
 */
function sdawchfo_format_count( $num ) {
    $num = (float) $num;
    if ( $num >= 1000 ) {
        $k = round( $num / 1000, 1 );
        // 999,950 used to come out as "1000K" (1.6.0); the decimal now follows the site locale (1,5K in Norwegian).
        if ( $k >= 1000 ) {
            $m = round( $num / 1000000, 1 );
            return number_format_i18n( $m, floor( $m ) === $m ? 0 : 1 ) . 'M';
        }
        return number_format_i18n( $k, floor( $k ) === $k ? 0 : 1 ) . 'K';
    }
    return number_format_i18n( $num );
}

sdawchfo();
