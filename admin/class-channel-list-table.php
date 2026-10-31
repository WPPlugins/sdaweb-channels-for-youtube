<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'WP_List_Table' ) ) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class SDAWCHFO_Channel_List_Table extends WP_List_Table {

    public function __construct() {
        parent::__construct( array(
            'singular' => 'channel',
            'plural'   => 'channels',
            'ajax'     => false,
        ) );
    }

    public function get_columns() {
        return array(
            'avatar'       => '',
            'title'        => __( 'Channel', 'sdaweb-channels-for-youtube' ),
            'custom_label' => __( 'Label', 'sdaweb-channels-for-youtube' ),
            'video_count'  => __( 'Videos Cached', 'sdaweb-channels-for-youtube' ),
            'last_refresh' => __( 'Last Refresh', 'sdaweb-channels-for-youtube' ),
            'status'       => __( 'Status', 'sdaweb-channels-for-youtube' ),
            'actions'      => __( 'Actions', 'sdaweb-channels-for-youtube' ),
        );
    }

    public function get_sortable_columns() {
        // Channels are ordered by drag-and-drop (sort_order), so no column sort
        // is offered — advertising one that prepare_items() ignores is misleading.
        return array();
    }

    public function prepare_items() {
        $columns  = $this->get_columns();
        $hidden   = array();
        $sortable = $this->get_sortable_columns();

        $this->_column_headers = array( $columns, $hidden, $sortable );

        $this->items = SDAWCHFO_Channel_Manager::get_channels();
    }

    public function column_avatar( $item ) {
        if ( ! empty( $item->avatar_url ) ) {
            return sprintf(
                '<img src="%s" alt="%s" class="sdawchfo-channel-avatar" width="40" height="40" />',
                esc_url( $item->avatar_url ),
                esc_attr( $item->title )
            );
        }
        return '<span class="dashicons dashicons-format-video"></span>';
    }

    public function column_title( $item ) {
        $handle = $item->handle ? ' <span class="sdawchfo-handle">(' . esc_html( $item->handle ) . ')</span>' : '';
        return '<strong>' . esc_html( $item->title ) . '</strong>' . $handle;
    }

    public function column_custom_label( $item ) {
        return esc_html( $item->custom_label );
    }

    public function column_video_count( $item ) {
        $cached = SDAWCHFO_Video_Manager::count_by_channel( $item->channel_id );
        return sprintf( '%d / %d', $cached, $item->video_count );
    }

    public function column_last_refresh( $item ) {
        $meta = SDAWCHFO_Cache::get_cache_status( $item->channel_id );
        if ( ! $meta || ! $meta->last_fetch ) {
            return '<em>' . esc_html__( 'Never', 'sdaweb-channels-for-youtube' ) . '</em>';
        }
        return sprintf(
            '<span title="%s">%s</span>',
            esc_attr( $meta->last_fetch ),
            // last_fetch is stored as Y-m-d H:i:s UTC; tag the string so strtotime() does not interpret it as server-local.
            esc_html( human_time_diff( strtotime( $meta->last_fetch . ' UTC' ), time() ) ) . ' ' . esc_html__( 'ago', 'sdaweb-channels-for-youtube' )
        );
    }

    public function column_status( $item ) {
        $meta = SDAWCHFO_Cache::get_cache_status( $item->channel_id );
        if ( ! $meta ) {
            return '<span class="sdawchfo-status sdawchfo-status-pending">' . esc_html( SDAWCHFO_Admin::status_label( 'pending' ) ) . '</span>';
        }

        $status_class = 'sdawchfo-status-' . esc_attr( $meta->status );
        $output = '<span class="sdawchfo-status ' . $status_class . '">' . esc_html( SDAWCHFO_Admin::status_label( $meta->status ) ) . '</span>';

        if ( $meta->status === 'error' && ! empty( $meta->error_message ) ) {
            $output .= '<br><small class="sdawchfo-error-msg">' . esc_html( $meta->error_message ) . '</small>';
        }

        return $output;
    }

    public function column_actions( $item ) {
        $edit_url = admin_url( 'admin.php?page=sdawchfo-channels&action=edit&channel_id=' . $item->id );

        $actions = sprintf(
            '<a href="%s" class="button button-small">%s</a> ',
            esc_url( $edit_url ),
            esc_html__( 'Edit', 'sdaweb-channels-for-youtube' )
        );
        $actions .= sprintf(
            '<button type="button" class="button button-small sdawchfo-refresh-btn" data-id="%d">%s</button> ',
            $item->id,
            esc_html__( 'Refresh', 'sdaweb-channels-for-youtube' )
        );
        $actions .= sprintf(
            '<button type="button" class="button button-small button-link-delete sdawchfo-delete-btn" data-id="%d">%s</button>',
            $item->id,
            esc_html__( 'Delete', 'sdaweb-channels-for-youtube' )
        );

        return $actions;
    }

    public function column_default( $item, $column_name ) {
        return isset( $item->$column_name ) ? esc_html( $item->$column_name ) : '';
    }

    public function no_items() {
        esc_html_e( 'No channels added yet. Add your first channel above!', 'sdaweb-channels-for-youtube' );
    }
}
