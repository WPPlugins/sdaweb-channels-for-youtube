<?php
/**
 * Server-side render for the YouTube Channel block.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block content.
 * @var WP_Block $block      Block instance.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template variables set by renderer

$channel_ids = $attributes['channelIds'] ?? array();
$count       = ! empty( $attributes['count'] ) ? $attributes['count'] : (int) get_option( 'sdawchfo_default_count', 50 );
$layout      = $attributes['layout'] ?? 'grid';
$columns     = $attributes['columns'] ?? 3;
$sort        = $attributes['sort'] ?? 'recent';
$show_channel = $attributes['showChannel'] ?? false;
$show_stats   = $attributes['showStats'] ?? true;
$show_duration = $attributes['showDuration'] ?? true;
$player       = $attributes['player'] ?? 'auto';
$pagination   = $attributes['pagination'] ?? 'none';
$live_only    = $attributes['liveOnly'] ?? false;

// Build shortcode attributes string.
if ( empty( $channel_ids ) ) {
    // Show combined feed from all channels.
    $shortcode = sprintf(
        '[sdawchfo_feed count="%d" layout="%s" columns="%d" sort="%s" show_channel="%s" show_stats="%s" show_duration="%s" player="%s" pagination="%s" live_only="%s"]',
        $count,
        esc_attr( $layout ),
        $columns,
        esc_attr( $sort ),
        $show_channel ? 'true' : 'false',
        $show_stats ? 'true' : 'false',
        $show_duration ? 'true' : 'false',
        esc_attr( $player ),
        esc_attr( $pagination ),
        $live_only ? 'true' : 'false'
    );
} elseif ( count( $channel_ids ) === 1 ) {
    $shortcode = sprintf(
        '[sdawchfo_channel id="%s" count="%d" layout="%s" columns="%d" sort="%s" show_channel="%s" show_stats="%s" show_duration="%s" player="%s" pagination="%s" live_only="%s"]',
        esc_attr( $channel_ids[0] ),
        $count,
        esc_attr( $layout ),
        $columns,
        esc_attr( $sort ),
        $show_channel ? 'true' : 'false',
        $show_stats ? 'true' : 'false',
        $show_duration ? 'true' : 'false',
        esc_attr( $player ),
        esc_attr( $pagination ),
        $live_only ? 'true' : 'false'
    );
} else {
    $shortcode = sprintf(
        '[sdawchfo_channels ids="%s" count="%d" layout="%s" columns="%d" sort="%s" show_channel="%s" show_stats="%s" show_duration="%s" player="%s" pagination="%s" live_only="%s"]',
        esc_attr( implode( ',', $channel_ids ) ),
        $count,
        esc_attr( $layout ),
        $columns,
        esc_attr( $sort ),
        $show_channel ? 'true' : 'false',
        $show_stats ? 'true' : 'false',
        $show_duration ? 'true' : 'false',
        esc_attr( $player ),
        esc_attr( $pagination ),
        $live_only ? 'true' : 'false'
    );
}

$wrapper_attributes = get_block_wrapper_attributes();
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() is safe.
echo '<div ' . $wrapper_attributes . '>';
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode output is escaped internally by SDAWCHFO_Shortcodes.
echo do_shortcode( $shortcode );
echo '</div>';
