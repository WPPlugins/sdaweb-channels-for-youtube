(function($) {
    'use strict';

    // Add Channel Form
    $('#ytc-add-channel-form').on('submit', function(e) {
        e.preventDefault();

        var $form   = $(this);
        var $btn    = $form.find('#ytc-add-btn');
        var $status = $form.find('.ytc-add-status');
        var $spinner = $form.find('#ytc-add-spinner');

        $btn.prop('disabled', true);
        $spinner.addClass('is-active');
        $status.text(ytcAdmin.i18n.adding).removeClass('success error');

        $.post(ytcAdmin.ajaxUrl, {
            action: 'ytc_add_channel',
            nonce: ytcAdmin.nonce,
            channel_input: $form.find('#ytc-channel-input').val(),
            custom_label: $form.find('#ytc-custom-label').val()
        }, function(response) {
            $btn.prop('disabled', false);
            $spinner.removeClass('is-active');

            if (response.success) {
                $status.text(response.data.message).addClass('success');
                $form.find('#ytc-channel-input').val('');
                $form.find('#ytc-custom-label').val('');
                // Reload page to show new channel in list.
                setTimeout(function() { location.reload(); }, 1000);
            } else {
                $status.text(response.data || ytcAdmin.i18n.error).addClass('error');
            }
        }).fail(function() {
            $btn.prop('disabled', false);
            $spinner.removeClass('is-active');
            $status.text(ytcAdmin.i18n.error).addClass('error');
        });
    });

    // Refresh single channel
    $(document).on('click', '.ytc-refresh-btn', function() {
        var $btn = $(this);
        var id   = $btn.data('id');

        $btn.prop('disabled', true).text(ytcAdmin.i18n.refreshing);

        $.post(ytcAdmin.ajaxUrl, {
            action: 'ytc_refresh_channel',
            nonce: ytcAdmin.nonce,
            channel_id: id
        }, function(response) {
            if (response.success) {
                $btn.text(ytcAdmin.i18n.refreshed);
                setTimeout(function() { location.reload(); }, 1000);
            } else {
                $btn.text(response.data || ytcAdmin.i18n.error).prop('disabled', false);
            }
        }).fail(function() {
            $btn.text(ytcAdmin.i18n.error).prop('disabled', false);
        });
    });

    // Refresh all channels — one at a time to avoid timeouts
    $(document).on('click', '.ytc-refresh-all-btn', function() {
        var $btn    = $(this);
        var $status = $('.ytc-refresh-all-status');

        $btn.prop('disabled', true);
        $status.text(ytcAdmin.i18n.refreshing);

        // First get list of channel IDs.
        $.post(ytcAdmin.ajaxUrl, {
            action: 'ytc_get_channel_ids',
            nonce: ytcAdmin.nonce
        }, function(response) {
            if (!response.success || !response.data.ids.length) {
                $btn.prop('disabled', false);
                $status.text(ytcAdmin.i18n.error);
                return;
            }

            var ids     = response.data.ids;
            var total   = ids.length;
            var done    = 0;
            var errors  = 0;
            var videos  = 0;

            function refreshNext() {
                if (done >= total) {
                    var msg = ytcAdmin.i18n.refreshAllDone
                        .replace('{videos}', videos)
                        .replace('{errors}', errors);
                    $status.text(msg);
                    setTimeout(function() { location.reload(); }, 1500);
                    return;
                }

                var progress = (done + 1) + ' / ' + total;
                $status.text(ytcAdmin.i18n.refreshingProgress.replace('{progress}', progress));

                $.post(ytcAdmin.ajaxUrl, {
                    action: 'ytc_refresh_channel',
                    nonce: ytcAdmin.nonce,
                    channel_id: ids[done]
                }, function(res) {
                    if (res.success) {
                        videos += res.data.video_count || 0;
                    } else {
                        errors++;
                    }
                    done++;
                    refreshNext();
                }).fail(function() {
                    errors++;
                    done++;
                    refreshNext();
                });
            }

            refreshNext();
        }).fail(function() {
            $btn.prop('disabled', false);
            $status.text(ytcAdmin.i18n.error);
        });
    });

    // Delete channel
    $(document).on('click', '.ytc-delete-btn', function() {
        if (!confirm(ytcAdmin.i18n.confirmDelete)) {
            return;
        }

        var $btn = $(this);
        var id   = $btn.data('id');

        $btn.prop('disabled', true);

        $.post(ytcAdmin.ajaxUrl, {
            action: 'ytc_delete_channel',
            nonce: ytcAdmin.nonce,
            channel_id: id
        }, function(response) {
            if (response.success) {
                $btn.closest('tr').fadeOut(300, function() { $(this).remove(); });
            } else {
                alert(response.data || ytcAdmin.i18n.error);
                $btn.prop('disabled', false);
            }
        }).fail(function() {
            alert(ytcAdmin.i18n.error);
            $btn.prop('disabled', false);
        });
    });

    // Sortable channel rows
    if ($('.ytc-channels-page .wp-list-table tbody').length) {
        $('.ytc-channels-page .wp-list-table tbody').sortable({
            items: 'tr',
            cursor: 'move',
            axis: 'y',
            placeholder: 'ytc-sortable-placeholder',
            helper: function(e, tr) {
                var $originals = tr.children();
                var $helper = tr.clone();
                $helper.children().each(function(index) {
                    $(this).width($originals.eq(index).width());
                });
                $helper.addClass('ytc-sortable-row');
                return $helper;
            },
            update: function() {
                var order = [];
                $('.ytc-channels-page .wp-list-table tbody tr').each(function() {
                    var id = $(this).find('.ytc-refresh-btn').data('id') ||
                             $(this).find('.ytc-delete-btn').data('id');
                    if (id) {
                        order.push(id);
                    }
                });

                if (order.length) {
                    $.post(ytcAdmin.ajaxUrl, {
                        action: 'ytc_reorder_channels',
                        nonce: ytcAdmin.nonce,
                        order: order
                    });
                }
            }
        });
    }

    // Test API key
    $(document).on('click', '.ytc-test-api-btn', function() {
        var $btn    = $(this);
        var $result = $btn.siblings('.ytc-test-result');
        var currentKey = $('#ytc_api_key').val();

        $btn.prop('disabled', true);
        $result.text(ytcAdmin.i18n.testing).css('color', '');

        $.post(ytcAdmin.ajaxUrl, {
            action: 'ytc_test_api_key',
            nonce: ytcAdmin.nonce,
            api_key: currentKey
        }, function(response) {
            $btn.prop('disabled', false);
            if (response.success) {
                $result.text(ytcAdmin.i18n.testSuccess).css('color', '#00a32a');
            } else {
                $result.text(response.data || ytcAdmin.i18n.testFail).css('color', '#d63638');
            }
        }).fail(function() {
            $btn.prop('disabled', false);
            $result.text(ytcAdmin.i18n.testFail).css('color', '#d63638');
        });
    });

    // ---- Shortcode Builder ----

    var $builder = $('#ytc-builder');
    if ($builder.length) {
        var defaults = {
            layout: 'grid', columns: '3', count: '50', sort: 'recent',
            player: 'auto', pagination: 'none', per_page: '12',
            show_stats: true, show_duration: true, show_channel: false
        };

        var layoutDescs = {
            grid: 'Videos displayed in a responsive multi-column grid.',
            tabs: 'Each channel gets its own tab. Click tabs to switch.',
            slider: 'Horizontal carousel. Scroll or use arrows to browse.'
        };

        var playerDescs = {
            auto: 'Adapts to screen size: lightbox on desktop & tablet, inline on mobile phones. Best for mixed audiences.',
            lightbox: 'Always opens a fullscreen overlay. Navigate between videos with arrows. Best for desktop-heavy audiences.',
            inline: 'Always plays inside the card. Tap the expand icon for fullscreen. Best for mobile-heavy audiences.',
            link: 'Opens the video on YouTube in a new tab. No on-site playback.'
        };

        function updateDescs() {
            var layout = $('#ytc-b-layout').val();
            var player = $('#ytc-b-player').val();
            $('#ytc-b-layout-desc').text(layoutDescs[layout] || '');
            $('#ytc-b-player-desc').text(playerDescs[player] || '');
        }

        function getActiveType() {
            return $('.ytc-type-card.ytc-active').data('type') || 'channel_yt';
        }

        function buildShortcode() {
            var type = getActiveType();
            var parts = [];

            // Channel identifier
            if (type === 'channel_yt') {
                var $opt = $('#ytc-b-channel option:selected');
                var handle = $opt.data('handle');
                var chId = $opt.val();
                if (handle) {
                    parts.push('handle="' + handle.replace(/^@/, '') + '"');
                } else if (chId) {
                    parts.push('id="' + chId + '"');
                }
            } else if (type === 'channels_yt' || type === 'live_yt') {
                var allChecked = $('.ytc-b-ch-all').is(':checked');
                if (!allChecked) {
                    var ids = [];
                    $('.ytc-b-ch-item:checked').each(function() {
                        ids.push($(this).val());
                    });
                    if (ids.length) {
                        parts.push('ids="' + ids.join(',') + '"');
                    }
                }
            }

            // Only include non-default values
            var layout = $('#ytc-b-layout').val();
            if (layout !== defaults.layout) parts.push('layout="' + layout + '"');

            var columns = $('#ytc-b-columns').val();
            if (columns !== defaults.columns) parts.push('columns="' + columns + '"');

            var count = $('#ytc-b-count').val();
            if (count !== defaults.count) parts.push('count="' + count + '"');

            var sort = $('#ytc-b-sort').val();
            if (sort !== defaults.sort) parts.push('sort="' + sort + '"');

            var player = $('#ytc-b-player').val();
            if (player !== defaults.player) parts.push('player="' + player + '"');

            var pagination = $('#ytc-b-pagination').val();
            if (pagination !== defaults.pagination) parts.push('pagination="' + pagination + '"');

            if (pagination === 'loadmore') {
                var perPage = $('#ytc-b-per-page').val();
                if (perPage !== defaults.per_page) parts.push('per_page="' + perPage + '"');
            }

            var stats = $('#ytc-b-stats').is(':checked');
            if (stats !== defaults.show_stats) parts.push('show_stats="false"');

            var duration = $('#ytc-b-duration').is(':checked');
            if (duration !== defaults.show_duration) parts.push('show_duration="false"');

            var showCh = $('#ytc-b-show-channel').is(':checked');
            if (showCh !== defaults.show_channel) parts.push('show_channel="true"');

            var shortcode = '[' + type;
            if (parts.length) {
                shortcode += ' ' + parts.join(' ');
            }
            shortcode += ']';

            $('#ytc-b-result').text(shortcode);
        }

        // Type selector
        $(document).on('click', '.ytc-type-card', function() {
            $('.ytc-type-card').removeClass('ytc-active');
            $(this).addClass('ytc-active');

            var type = $(this).data('type');
            if (type === 'channel_yt') {
                $('.ytc-opt-single-channel').show();
                $('.ytc-opt-multi-channel').hide();
                $('#ytc-b-layout').val('grid');
            } else if (type === 'channels_yt') {
                $('.ytc-opt-single-channel').hide();
                $('.ytc-opt-multi-channel').show();
                $('#ytc-b-layout').val('tabs');
            } else if (type === 'live_yt') {
                $('.ytc-opt-single-channel').hide();
                $('.ytc-opt-multi-channel').show();
                $('#ytc-b-layout').val('grid');
                $('#ytc-b-player').val('link');
            } else {
                $('.ytc-opt-single-channel').hide();
                $('.ytc-opt-multi-channel').hide();
                $('#ytc-b-layout').val('grid');
            }

            updateDescs();
            buildShortcode();
        });

        // "All channels" toggle
        $(document).on('change', '.ytc-b-ch-all', function() {
            var allChecked = $(this).is(':checked');
            $('.ytc-b-ch-item').prop('disabled', allChecked).prop('checked', false);
            buildShortcode();
        });

        // Show/hide per_page row based on pagination.
        function updatePerPageVisibility() {
            var pagination = $('#ytc-b-pagination').val();
            if (pagination === 'loadmore') {
                $('.ytc-opt-per-page').show();
            } else {
                $('.ytc-opt-per-page').hide();
            }
        }

        // Any option change triggers rebuild
        $builder.on('change input', 'select, input', function() {
            updatePerPageVisibility();
            buildShortcode();
            updateDescs();
        });

        // Copy button
        $(document).on('click', '#ytc-b-copy', function() {
            var text = $('#ytc-b-result').text();
            var $btn = $(this);
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(function() {
                    $btn.find('.dashicons').removeClass('dashicons-clipboard').addClass('dashicons-yes');
                    setTimeout(function() {
                        $btn.find('.dashicons').removeClass('dashicons-yes').addClass('dashicons-clipboard');
                    }, 1500);
                });
            } else {
                // Fallback
                var $temp = $('<input>');
                $('body').append($temp);
                $temp.val(text).select();
                document.execCommand('copy');
                $temp.remove();
            }
        });

        // Initial build
        updatePerPageVisibility();
        buildShortcode();
        updateDescs();
    }

    // ---- Appearance: Color Pickers & Style Options ----

    if ($.fn.wpColorPicker && $('.ytc-color-picker').length) {
        // Curated color palette presets
        var colorPalette = [
            '#5baa17', '#008577', '#2a6496', '#7f47b2',
            '#bf1d6a', '#c41222', '#d65120', '#2b557b',
            '#4b2d7f', '#355a3a', '#6a224d', '#7b4f38',
        ];

        $('.ytc-color-picker').wpColorPicker({
            palettes: colorPalette
        });
    }

    // Style option radio cards — toggle selected class
    $(document).on('change', '.ytc-style-option input[type="radio"]', function() {
        var $group = $(this).closest('.ytc-style-options');
        $group.find('.ytc-style-option').removeClass('selected');
        $(this).closest('.ytc-style-option').addClass('selected');

        // Show/hide avatar label direction row based on nav mode.
        if ($(this).attr('name') === 'ytc_styles[desktop_nav]') {
            if ($(this).val() === 'avatars') {
                $('.ytc-avatar-label-dir-row').slideDown(200);
            } else {
                $('.ytc-avatar-label-dir-row').slideUp(200);
            }
        }
    });

    // Boost toggle — show/hide config fields.
    $(document).on('change', '#ytc-boost-enabled', function() {
        if ($(this).is(':checked')) {
            $('.ytc-boost-config').slideDown(200);
        } else {
            $('.ytc-boost-config').slideUp(200);
        }
    });

    // Icon option radio cards — toggle selected class
    $(document).on('change', '.ytc-icon-option input[type="radio"]', function() {
        var $group = $(this).closest('.ytc-icon-options');
        $group.find('.ytc-icon-option').removeClass('selected');
        $(this).closest('.ytc-icon-option').addClass('selected');
    });

    // Collapsible info cards on Settings page
    $(document).on('click', '.ytc-toggle', function() {
        var $header = $(this);
        var $body   = $('#' + $header.data('target'));

        $header.toggleClass('ytc-open');
        $body.toggleClass('ytc-visible');
    });

    // ---- Import / Export ----

    // Enable import button when file is selected
    $(document).on('change', '#ytc-import-file', function() {
        $('#ytc-import-btn').prop('disabled', !this.files.length);
    });

    // Import handler
    $(document).on('click', '#ytc-import-btn', function() {
        var $btn    = $(this);
        var $status = $('.ytc-import-status');
        var file    = $('#ytc-import-file')[0].files[0];

        if (!file) return;

        var formData = new FormData();
        formData.append('action', 'ytc_import');
        formData.append('nonce', ytcAdmin.nonce);
        formData.append('ytc_import_file', file);

        $btn.prop('disabled', true);
        $status.text('Importing...').css('color', '').removeClass('success error');

        $.ajax({
            url: ytcAdmin.ajaxUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $btn.prop('disabled', false);
                if (response.success) {
                    $status.text(response.data.message).css('color', '#00a32a');
                    setTimeout(function() { location.reload(); }, 2000);
                } else {
                    $status.text(response.data || 'Import failed.').css('color', '#d63638');
                }
            },
            error: function() {
                $btn.prop('disabled', false);
                $status.text('Import failed.').css('color', '#d63638');
            }
        });
    });

})(jQuery);
