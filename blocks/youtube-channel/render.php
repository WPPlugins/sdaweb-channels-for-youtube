<?php
/**
 * Server-side render for the YouTube Channel block.
 *
 * Builds the matching shortcode and renders it, so the block and the
 * shortcodes always behave the same. An attribute is only forwarded when the
 * block has a value for it, so the site-wide defaults (Default Layout,
 * Default Video Count) apply to blocks too (1.6.0).
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block content.
 * @var WP_Block $block      Block instance.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer

$channel_ids = isset( $attributes['channelIds'] ) && is_array( $attributes['channelIds'] ) ? array_filter( array_map( 'sanitize_text_field', $attributes['channelIds'] ) ) : array();
$channel_ids = array_values( $channel_ids );

$bool = static function ( $key, $fallback ) use ( $attributes ) {
    return ( isset( $attributes[ $key ] ) ? (bool) $attributes[ $key ] : $fallback ) ? 'true' : 'false';
};

$pairs = array();
if ( ! empty( $attributes['count'] ) ) {
    $pairs['count'] = (string) absint( $attributes['count'] );
}
if ( ! empty( $attributes['layout'] ) ) {
    $pairs['layout'] = (string) $attributes['layout'];
}
$pairs['columns']          = (string) ( isset( $attributes['columns'] ) ? absint( $attributes['columns'] ) : 3 );
$pairs['sort']             = isset( $attributes['sort'] ) ? (string) $attributes['sort'] : 'recent';
$pairs['show_channel']     = $bool( 'showChannel', false );
$pairs['show_stats']       = $bool( 'showStats', true );
$pairs['show_duration']    = $bool( 'showDuration', true );
$pairs['show_description'] = $bool( 'showDescription', false );
$pairs['player']           = isset( $attributes['player'] ) ? (string) $attributes['player'] : 'auto';
$pairs['pagination']       = isset( $attributes['pagination'] ) ? (string) $attributes['pagination'] : 'none';
$pairs['live_only']        = $bool( 'liveOnly', false );
$pairs['exclude_shorts']   = $bool( 'excludeShorts', false );

if ( empty( $channel_ids ) ) {
    $tag = 'sdawchfo_feed';
} elseif ( 1 === count( $channel_ids ) ) {
    $tag          = 'sdawchfo_channel';
    $pairs['id']  = $channel_ids[0];
} else {
    $tag          = 'sdawchfo_channels';
    $pairs['ids'] = implode( ',', $channel_ids );
}

$shortcode = '[' . $tag;
foreach ( $pairs as $name => $value ) {
    // Shortcode attribute values are plain tokens; keep them to safe characters.
    $shortcode .= ' ' . $name . '="' . preg_replace( '/[^A-Za-z0-9_,.@-]/', '', $value ) . '"';
}
$shortcode .= ']';

$wrapper_attributes = get_block_wrapper_attributes();
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() is safe.
echo '<div ' . $wrapper_attributes . '>';
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode output is escaped internally by SDAWCHFO_Shortcodes.
echo do_shortcode( $shortcode );
echo '</div>';
