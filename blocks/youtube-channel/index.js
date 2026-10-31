( function( blocks, element, blockEditor, components, serverSideRender, data, i18n ) {
    var el                = element.createElement;
    var __                = i18n.__;
    var registerBlockType = blocks.registerBlockType;
    var InspectorControls = blockEditor.InspectorControls;
    var useBlockProps      = blockEditor.useBlockProps;
    var PanelBody         = components.PanelBody;
    var SelectControl     = components.SelectControl;
    var RangeControl      = components.RangeControl;
    var ToggleControl     = components.ToggleControl;
    var CheckboxControl   = components.CheckboxControl;
    var Spinner           = components.Spinner;
    var Disabled          = components.Disabled;
    var ServerSideRender  = serverSideRender;
    var useState          = element.useState;
    var useEffect         = element.useEffect;
    var adminDefaultCount  = ( typeof sdawchfoBlockDefaults !== 'undefined' ) ? sdawchfoBlockDefaults.count : 50;
    var adminDefaultLayout = ( typeof sdawchfoBlockDefaults !== 'undefined' && sdawchfoBlockDefaults.layout ) ? sdawchfoBlockDefaults.layout : 'grid';

    registerBlockType( 'sdawchfo/youtube-channel', {
        edit: function( props ) {
            var attributes    = props.attributes;
            var setAttributes = props.setAttributes;
            var blockProps    = useBlockProps();

            var channelsState = useState( [] );
            var channels      = channelsState[0];
            var setChannels   = channelsState[1];

            var loadingState  = useState( true );
            var loading       = loadingState[0];
            var setLoading    = loadingState[1];

            // Fetch channels from REST API.
            useEffect( function() {
                wp.apiFetch( { path: '/sdawchfo/v1/channels' } ).then( function( data ) {
                    setChannels( data || [] );
                    setLoading( false );
                } ).catch( function() {
                    setLoading( false );
                } );
            }, [] );

            function toggleChannel( channelId ) {
                var current = attributes.channelIds.slice();
                var index   = current.indexOf( channelId );
                if ( index > -1 ) {
                    current.splice( index, 1 );
                } else {
                    current.push( channelId );
                }
                setAttributes( { channelIds: current } );
            }

            var inspectorControls = el( InspectorControls, {},
                // Channel Selection
                el( PanelBody, { title: __( 'Channel Selection', 'sdaweb-channels-for-youtube' ), initialOpen: true },
                    loading
                        ? el( Spinner )
                        : channels.length === 0
                            ? el( 'p', {}, __( 'No channels added yet. Add channels in the YouTube Channels admin.', 'sdaweb-channels-for-youtube' ) )
                            : channels.map( function( ch ) {
                                return el( CheckboxControl, {
                                    key: ch.channel_id,
                                    label: ( ch.custom_label || ch.title ) + ( ch.handle ? ' (' + ch.handle + ')' : '' ),
                                    checked: attributes.channelIds.indexOf( ch.channel_id ) > -1,
                                    onChange: function() { toggleChannel( ch.channel_id ); }
                                } );
                            } ),
                    el( 'p', { style: { fontSize: '12px', color: '#757575' } },
                        __( 'Leave all unchecked to show a combined feed from all channels.', 'sdaweb-channels-for-youtube' )
                    )
                ),

                // Layout
                el( PanelBody, { title: __( 'Layout', 'sdaweb-channels-for-youtube' ), initialOpen: false },
                    el( SelectControl, {
                        label: __( 'Layout', 'sdaweb-channels-for-youtube' ),
                        value: attributes.layout || '',
                        help: attributes.layout ? '' : __( 'Using the Default Layout from the plugin settings', 'sdaweb-channels-for-youtube' ) + ' (' + adminDefaultLayout + ')',
                        options: [
                            { label: __( 'Site default', 'sdaweb-channels-for-youtube' ), value: '' },
                            { label: __( 'Grid', 'sdaweb-channels-for-youtube' ), value: 'grid' },
                            { label: __( 'Tabs', 'sdaweb-channels-for-youtube' ), value: 'tabs' },
                            { label: __( 'Slider', 'sdaweb-channels-for-youtube' ), value: 'slider' },
                        ],
                        onChange: function( val ) { setAttributes( { layout: val } ); }
                    } ),
                    el( RangeControl, {
                        label: __( 'Columns', 'sdaweb-channels-for-youtube' ),
                        value: attributes.columns,
                        min: 1,
                        max: 6,
                        onChange: function( val ) { setAttributes( { columns: val } ); }
                    } ),
                    el( RangeControl, {
                        label: __( 'Video Count', 'sdaweb-channels-for-youtube' ),
                        value: attributes.count || adminDefaultCount,
                        min: 1,
                        max: 100,
                        allowReset: true,
                        resetFallbackValue: 0,
                        help: attributes.count === 0 ? __( 'Using site default', 'sdaweb-channels-for-youtube' ) + ' (' + adminDefaultCount + ')' : '',
                        onChange: function( val ) { setAttributes( { count: val || 0 } ); }
                    } ),
                    el( SelectControl, {
                        label: __( 'Sort By', 'sdaweb-channels-for-youtube' ),
                        value: attributes.sort,
                        options: [
                            { label: __( 'Most Recent', 'sdaweb-channels-for-youtube' ), value: 'recent' },
                            { label: __( 'Most Popular', 'sdaweb-channels-for-youtube' ), value: 'popular' },
                        ],
                        onChange: function( val ) { setAttributes( { sort: val } ); }
                    } )
                ),

                // Display Options
                el( PanelBody, { title: __( 'Display Options', 'sdaweb-channels-for-youtube' ), initialOpen: false },
                    el( ToggleControl, {
                        label: __( 'Show Channel Info', 'sdaweb-channels-for-youtube' ),
                        checked: attributes.showChannel,
                        onChange: function( val ) { setAttributes( { showChannel: val } ); }
                    } ),
                    el( ToggleControl, {
                        label: __( 'Show Description', 'sdaweb-channels-for-youtube' ),
                        checked: !! attributes.showDescription,
                        onChange: function( val ) { setAttributes( { showDescription: val } ); }
                    } ),
                    el( ToggleControl, {
                        label: __( 'Show Stats', 'sdaweb-channels-for-youtube' ),
                        checked: attributes.showStats,
                        onChange: function( val ) { setAttributes( { showStats: val } ); }
                    } ),
                    el( ToggleControl, {
                        label: __( 'Show Duration', 'sdaweb-channels-for-youtube' ),
                        checked: attributes.showDuration,
                        onChange: function( val ) { setAttributes( { showDuration: val } ); }
                    } ),
                    el( SelectControl, {
                        label: __( 'Player', 'sdaweb-channels-for-youtube' ),
                        value: attributes.player,
                        options: [
                            { label: __( 'Auto (Recommended)', 'sdaweb-channels-for-youtube' ), value: 'auto' },
                            { label: __( 'Lightbox', 'sdaweb-channels-for-youtube' ), value: 'lightbox' },
                            { label: __( 'Inline', 'sdaweb-channels-for-youtube' ), value: 'inline' },
                            { label: __( 'YouTube (new tab)', 'sdaweb-channels-for-youtube' ), value: 'link' },
                        ],
                        onChange: function( val ) { setAttributes( { player: val } ); }
                    } ),
                    el( SelectControl, {
                        label: __( 'Pagination', 'sdaweb-channels-for-youtube' ),
                        value: attributes.pagination,
                        options: [
                            { label: __( 'None', 'sdaweb-channels-for-youtube' ), value: 'none' },
                            { label: __( 'Load More', 'sdaweb-channels-for-youtube' ), value: 'loadmore' },
                        ],
                        onChange: function( val ) { setAttributes( { pagination: val } ); }
                    } ),
                    el( ToggleControl, {
                        label: __( 'Live Only', 'sdaweb-channels-for-youtube' ),
                        help: __( 'Show only live and upcoming streams.', 'sdaweb-channels-for-youtube' ),
                        checked: attributes.liveOnly,
                        onChange: function( val ) { setAttributes( { liveOnly: val } ); }
                    } ),
                    el( ToggleControl, {
                        label: __( 'Exclude Shorts', 'sdaweb-channels-for-youtube' ),
                        help: __( 'Hide YouTube Shorts from the list.', 'sdaweb-channels-for-youtube' ),
                        checked: !! attributes.excludeShorts,
                        onChange: function( val ) { setAttributes( { excludeShorts: val } ); }
                    } )
                )
            );

            // Disabled: the preview's play links and buttons must not react to
            // clicks inside the editor (1.6.0).
            return el( 'div', blockProps,
                inspectorControls,
                el( Disabled, {},
                el( ServerSideRender, {
                    block: 'sdawchfo/youtube-channel',
                    attributes: attributes,
                    EmptyResponsePlaceholder: function() {
                        return el( 'div', {
                            style: {
                                padding: '40px 20px',
                                textAlign: 'center',
                                background: '#f0f0f0',
                                borderRadius: '4px',
                                color: '#757575'
                            }
                        },
                        el( 'span', { className: 'dashicons dashicons-video-alt3', style: { fontSize: '36px', marginBottom: '8px', display: 'block' } } ),
                        el( 'p', {}, __( 'YouTube Channel Block', 'sdaweb-channels-for-youtube' ) ),
                        el( 'p', { style: { fontSize: '12px' } }, __( 'Select channels in the block settings panel.', 'sdaweb-channels-for-youtube' ) )
                        );
                    }
                } ) )
            );
        },

        save: function() {
            // Dynamic block — rendered on server.
            return null;
        }
    } );

} )(
    window.wp.blocks,
    window.wp.element,
    window.wp.blockEditor,
    window.wp.components,
    window.wp.serverSideRender,
    window.wp.data,
    window.wp.i18n
);
