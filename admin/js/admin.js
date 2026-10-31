(function($) {
    'use strict';

    // Add Channel Form
    $('#sdawchfo-add-channel-form').on('submit', function(e) {
        e.preventDefault();

        var $form   = $(this);
        var $btn    = $form.find('#sdawchfo-add-btn');
        var $status = $form.find('.sdawchfo-add-status');
        var $spinner = $form.find('#sdawchfo-add-spinner');

        $btn.prop('disabled', true);
        $spinner.addClass('is-active');
        $status.text(sdawchfoAdmin.i18n.adding).removeClass('success error');

        $.post(sdawchfoAdmin.ajaxUrl, {
            action: 'sdawchfo_add_channel',
            nonce: sdawchfoAdmin.nonce,
            channel_input: $form.find('#sdawchfo-channel-input').val(),
            custom_label: $form.find('#sdawchfo-custom-label').val()
        }, function(response) {
            $btn.prop('disabled', false);
            $spinner.removeClass('is-active');

            if (response.success) {
                $status.text(response.data.message).addClass('success');
                $form.find('#sdawchfo-channel-input').val('');
                $form.find('#sdawchfo-custom-label').val('');
                // Reload page to show new channel in list.
                setTimeout(function() { location.reload(); }, 1000);
            } else {
                $status.text(response.data || sdawchfoAdmin.i18n.error).addClass('error');
            }
        }).fail(function() {
            $btn.prop('disabled', false);
            $spinner.removeClass('is-active');
            $status.text(sdawchfoAdmin.i18n.error).addClass('error');
        });
    });

    // Refresh single channel
    $(document).on('click', '.sdawchfo-refresh-btn', function() {
        var $btn = $(this);
        var id   = $btn.data('id');

        $btn.prop('disabled', true).text(sdawchfoAdmin.i18n.refreshing);

        $.post(sdawchfoAdmin.ajaxUrl, {
            action: 'sdawchfo_refresh_channel',
            nonce: sdawchfoAdmin.nonce,
            channel_id: id
        }, function(response) {
            if (response.success) {
                $btn.text(sdawchfoAdmin.i18n.refreshed);
                setTimeout(function() { location.reload(); }, 1000);
            } else {
                $btn.text(response.data || sdawchfoAdmin.i18n.error).prop('disabled', false);
            }
        }).fail(function() {
            $btn.text(sdawchfoAdmin.i18n.error).prop('disabled', false);
        });
    });

    // Refresh all channels — one at a time to avoid timeouts
    $(document).on('click', '.sdawchfo-refresh-all-btn', function() {
        var $btn    = $(this);
        var $status = $('.sdawchfo-refresh-all-status');

        $btn.prop('disabled', true);
        $status.text(sdawchfoAdmin.i18n.refreshing);

        // First get list of channel IDs.
        $.post(sdawchfoAdmin.ajaxUrl, {
            action: 'sdawchfo_get_channel_ids',
            nonce: sdawchfoAdmin.nonce
        }, function(response) {
            if (!response.success || !response.data.ids.length) {
                $btn.prop('disabled', false);
                $status.text(sdawchfoAdmin.i18n.error);
                return;
            }

            var ids     = response.data.ids;
            var total   = ids.length;
            var done    = 0;
            var errors  = 0;
            var videos  = 0;

            function refreshNext() {
                if (done >= total) {
                    var msg = sdawchfoAdmin.i18n.refreshAllDone
                        .replace('{videos}', videos)
                        .replace('{errors}', errors);
                    $status.text(msg);
                    setTimeout(function() { location.reload(); }, 1500);
                    return;
                }

                var progress = (done + 1) + ' / ' + total;
                $status.text(sdawchfoAdmin.i18n.refreshingProgress.replace('{progress}', progress));

                $.post(sdawchfoAdmin.ajaxUrl, {
                    action: 'sdawchfo_refresh_channel',
                    nonce: sdawchfoAdmin.nonce,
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
            $status.text(sdawchfoAdmin.i18n.error);
        });
    });

    // Delete channel
    $(document).on('click', '.sdawchfo-delete-btn', function() {
        if (!confirm(sdawchfoAdmin.i18n.confirmDelete)) {
            return;
        }

        var $btn = $(this);
        var id   = $btn.data('id');

        $btn.prop('disabled', true);

        $.post(sdawchfoAdmin.ajaxUrl, {
            action: 'sdawchfo_delete_channel',
            nonce: sdawchfoAdmin.nonce,
            channel_id: id
        }, function(response) {
            if (response.success) {
                $btn.closest('tr').fadeOut(300, function() { $(this).remove(); });
            } else {
                alert(response.data || sdawchfoAdmin.i18n.error);
                $btn.prop('disabled', false);
            }
        }).fail(function() {
            alert(sdawchfoAdmin.i18n.error);
            $btn.prop('disabled', false);
        });
    });

    // Sortable channel rows
    if ($('.sdawchfo-channels-page .wp-list-table tbody').length) {
        $('.sdawchfo-channels-page .wp-list-table tbody').sortable({
            items: 'tr',
            cursor: 'move',
            axis: 'y',
            placeholder: 'sdawchfo-sortable-placeholder',
            helper: function(e, tr) {
                var $originals = tr.children();
                var $helper = tr.clone();
                $helper.children().each(function(index) {
                    $(this).width($originals.eq(index).width());
                });
                $helper.addClass('sdawchfo-sortable-row');
                return $helper;
            },
            update: function() {
                var order = [];
                $('.sdawchfo-channels-page .wp-list-table tbody tr').each(function() {
                    var id = $(this).find('.sdawchfo-refresh-btn').data('id') ||
                             $(this).find('.sdawchfo-delete-btn').data('id');
                    if (id) {
                        order.push(id);
                    }
                });

                if (order.length) {
                    $.post(sdawchfoAdmin.ajaxUrl, {
                        action: 'sdawchfo_reorder_channels',
                        nonce: sdawchfoAdmin.nonce,
                        order: order
                    });
                }
            }
        });
    }

    // The eye button. The saved key is never printed into the page (1.6.0), so
    // with an empty field the eye fetches it on request and shows it; clicking
    // again empties the field (= "keep the saved key") and masks it. While a
    // new key is being typed the eye simply flips the field between masked
    // and plain text (Firefox ignores CSS text-security, hence the type flip).
    $(document).on('click', '.sdawchfo-toggle-key-btn', function() {
        var $btn   = $(this);
        var $input = $('#sdawchfo_api_key');
        var $icon  = $btn.find('.dashicons');
        function show() {
            $input.attr('type', 'text');
            $icon.removeClass('dashicons-visibility').addClass('dashicons-hidden');
        }
        function hide() {
            $input.attr('type', 'password');
            $icon.removeClass('dashicons-hidden').addClass('dashicons-visibility');
        }
        if ($input.data('revealed')) {
            // Showing the saved key: go back to "nothing typed, keep the key".
            $input.val('').removeData('revealed');
            hide();
            return;
        }
        if ($input.val() === '' && String($input.data('has-key')) === '1') {
            $btn.prop('disabled', true);
            $.post(sdawchfoAdmin.ajaxUrl, {
                action: 'sdawchfo_reveal_api_key',
                nonce: sdawchfoAdmin.nonce
            }, function(response) {
                $btn.prop('disabled', false);
                if (response.success && response.data && response.data.key) {
                    $input.val(response.data.key).data('revealed', true);
                    show();
                }
            }).fail(function() {
                $btn.prop('disabled', false);
            });
            return;
        }
        if ($input.attr('type') === 'password') {
            show();
        } else {
            hide();
        }
    });

    // Test API key
    $(document).on('click', '.sdawchfo-test-api-btn', function() {
        var $btn    = $(this);
        var $result = $btn.siblings('.sdawchfo-test-result');
        var currentKey = $('#sdawchfo_api_key').val();

        $btn.prop('disabled', true);
        $result.text(sdawchfoAdmin.i18n.testing).css('color', '');

        $.post(sdawchfoAdmin.ajaxUrl, {
            action: 'sdawchfo_test_api_key',
            nonce: sdawchfoAdmin.nonce,
            api_key: currentKey
        }, function(response) {
            $btn.prop('disabled', false);
            if (response.success) {
                $result.text(sdawchfoAdmin.i18n.testSuccess).css('color', '#00a32a');
            } else {
                $result.text(response.data || sdawchfoAdmin.i18n.testFail).css('color', '#d63638');
            }
        }).fail(function() {
            $btn.prop('disabled', false);
            $result.text(sdawchfoAdmin.i18n.testFail).css('color', '#d63638');
        });
    });

    // ---- Shortcode Builder ----

    var $builder = $('#sdawchfo-builder');
    if ($builder.length) {
        // What each shortcode falls back to when an attribute is omitted. The
        // Default Layout / Default Video Count settings are the site-wide
        // defaults; [sdawchfo_live] has its own, smaller set (1.6.0).
        var siteDefaults = {
            layout: (sdawchfoAdmin && sdawchfoAdmin.defaultLayout) || 'grid',
            columns: '3',
            count: String((sdawchfoAdmin && sdawchfoAdmin.defaultCount) || 50),
            sort: 'recent',
            player: 'auto', pagination: 'none', per_page: '12',
            show_stats: true, show_duration: true, show_channel: false,
            show_description: false, exclude_shorts: false
        };
        var liveDefaults = {
            layout: 'grid', columns: '3', count: '12', sort: 'recent',
            player: 'link', pagination: 'none', per_page: '12',
            show_stats: true, show_duration: false, show_channel: true,
            show_description: false, exclude_shorts: false
        };
        // Options the live shortcode does not have.
        var liveUnsupported = ['#sdawchfo-b-layout', '#sdawchfo-b-sort', '#sdawchfo-b-pagination', '#sdawchfo-b-count', '#sdawchfo-b-exclude-shorts'];

        var layoutDescs = (sdawchfoAdmin.i18n && sdawchfoAdmin.i18n.layoutDescs) || {};
        var playerDescs = (sdawchfoAdmin.i18n && sdawchfoAdmin.i18n.playerDescs) || {};

        function defaultsFor(type) {
            return type === 'sdawchfo_live' ? liveDefaults : siteDefaults;
        }

        function updateDescs() {
            var layout = $('#sdawchfo-b-layout').val();
            var player = $('#sdawchfo-b-player').val();
            $('#sdawchfo-b-layout-desc').text(layoutDescs[layout] || '');
            $('#sdawchfo-b-player-desc').text(playerDescs[player] || '');
        }

        function getActiveType() {
            return $('.sdawchfo-type-card.sdawchfo-active').data('type') || 'sdawchfo_channel';
        }

        function buildShortcode() {
            var type = getActiveType();
            var defaults = defaultsFor(type);
            var isLive = type === 'sdawchfo_live';
            var parts = [];

            // Channel identifier — the channel ID never changes, a handle can (1.6.0).
            if (type === 'sdawchfo_channel') {
                var chId = $('#sdawchfo-b-channel option:selected').val();
                if (chId) {
                    parts.push('id="' + chId + '"');
                }
            } else if (type === 'sdawchfo_channels' || type === 'sdawchfo_live') {
                var allChecked = $('.sdawchfo-b-ch-all').is(':checked');
                if (!allChecked) {
                    var ids = [];
                    $('.sdawchfo-b-ch-item:checked').each(function() {
                        ids.push($(this).val());
                    });
                    if (ids.length) {
                        parts.push('ids="' + ids.join(',') + '"');
                    }
                }
            }

            // Only include values that differ from what the shortcode would use anyway.
            var layout = $('#sdawchfo-b-layout').val();
            if (!isLive && layout !== defaults.layout) parts.push('layout="' + layout + '"');

            var columns = $('#sdawchfo-b-columns').val();
            if (columns !== defaults.columns) parts.push('columns="' + columns + '"');

            var count = $('#sdawchfo-b-count').val();
            if (!isLive && count !== defaults.count) parts.push('count="' + count + '"');

            var sort = $('#sdawchfo-b-sort').val();
            if (!isLive && sort !== defaults.sort) parts.push('sort="' + sort + '"');

            var player = $('#sdawchfo-b-player').val();
            if (player !== defaults.player) parts.push('player="' + player + '"');

            var pagination = $('#sdawchfo-b-pagination').val();
            if (!isLive && pagination !== defaults.pagination) parts.push('pagination="' + pagination + '"');

            if (!isLive && pagination === 'loadmore') {
                var perPage = $('#sdawchfo-b-per-page').val();
                if (perPage !== defaults.per_page) parts.push('per_page="' + perPage + '"');
            }

            var stats = $('#sdawchfo-b-stats').is(':checked');
            if (stats !== defaults.show_stats) parts.push('show_stats="' + (stats ? 'true' : 'false') + '"');

            var duration = $('#sdawchfo-b-duration').is(':checked');
            if (duration !== defaults.show_duration) parts.push('show_duration="' + (duration ? 'true' : 'false') + '"');

            var showCh = $('#sdawchfo-b-show-channel').is(':checked');
            if (showCh !== defaults.show_channel) parts.push('show_channel="' + (showCh ? 'true' : 'false') + '"');

            var showDesc = $('#sdawchfo-b-show-description').is(':checked');
            if (showDesc !== defaults.show_description) parts.push('show_description="' + (showDesc ? 'true' : 'false') + '"');

            var noShorts = $('#sdawchfo-b-exclude-shorts').is(':checked');
            if (!isLive && noShorts !== defaults.exclude_shorts) parts.push('exclude_shorts="' + (noShorts ? 'true' : 'false') + '"');

            var shortcode = '[' + type;
            if (parts.length) {
                shortcode += ' ' + parts.join(' ');
            }
            shortcode += ']';

            $('#sdawchfo-b-result').text(shortcode);
        }

        // Type selector
        $(document).on('click', '.sdawchfo-type-card', function() {
            $('.sdawchfo-type-card').removeClass('sdawchfo-active');
            $(this).addClass('sdawchfo-active');

            var type = $(this).data('type');
            var d = defaultsFor(type);
            // Reset the form to the defaults of the chosen type so the preview
            // starts from what the shortcode does on its own.
            $('#sdawchfo-b-layout').val(type === 'sdawchfo_channels' ? 'tabs' : d.layout);
            $('#sdawchfo-b-player').val(d.player);
            $('#sdawchfo-b-stats').prop('checked', d.show_stats);
            $('#sdawchfo-b-duration').prop('checked', d.show_duration);
            $('#sdawchfo-b-show-channel').prop('checked', d.show_channel);
            $('#sdawchfo-b-show-description').prop('checked', d.show_description);
            $('#sdawchfo-b-exclude-shorts').prop('checked', d.exclude_shorts);
            if (type === 'sdawchfo_channel') {
                $('.sdawchfo-opt-single-channel').show();
                $('.sdawchfo-opt-multi-channel').hide();
            } else if (type === 'sdawchfo_channels' || type === 'sdawchfo_live') {
                $('.sdawchfo-opt-single-channel').hide();
                $('.sdawchfo-opt-multi-channel').show();
            } else {
                $('.sdawchfo-opt-single-channel').hide();
                $('.sdawchfo-opt-multi-channel').hide();
            }
            // The live shortcode has no layout/sort/pagination/count/shorts options.
            liveUnsupported.forEach(function(sel) {
                $(sel).closest('.sdawchfo-opt-row, .sdawchfo-check-label').toggle(type !== 'sdawchfo_live');
            });

            updateDescs();
            buildShortcode();
        });

        // "All channels" toggle
        $(document).on('change', '.sdawchfo-b-ch-all', function() {
            var allChecked = $(this).is(':checked');
            $('.sdawchfo-b-ch-item').prop('disabled', allChecked).prop('checked', false);
            buildShortcode();
        });

        // Show/hide per_page row based on pagination.
        function updatePerPageVisibility() {
            var pagination = $('#sdawchfo-b-pagination').val();
            if (pagination === 'loadmore') {
                $('.sdawchfo-opt-per-page').show();
            } else {
                $('.sdawchfo-opt-per-page').hide();
            }
        }

        // Any option change triggers rebuild
        $builder.on('change input', 'select, input', function() {
            updatePerPageVisibility();
            buildShortcode();
            updateDescs();
        });

        // Copy button
        $(document).on('click', '#sdawchfo-b-copy', function() {
            var text = $('#sdawchfo-b-result').text();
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

    if ($.fn.wpColorPicker && $('.sdawchfo-color-picker').length) {
        // Curated color palette presets
        var colorPalette = [
            '#5baa17', '#008577', '#2a6496', '#7f47b2',
            '#bf1d6a', '#c41222', '#d65120', '#2b557b',
            '#4b2d7f', '#355a3a', '#6a224d', '#7b4f38',
        ];

        $('.sdawchfo-color-picker').wpColorPicker({
            palettes: colorPalette
        });
    }

    // Style option radio cards — toggle selected class
    $(document).on('change', '.sdawchfo-style-option input[type="radio"]', function() {
        var $group = $(this).closest('.sdawchfo-style-options');
        $group.find('.sdawchfo-style-option').removeClass('selected');
        $(this).closest('.sdawchfo-style-option').addClass('selected');

        // Show/hide avatar label direction row based on nav mode.
        if ($(this).attr('name') === 'sdawchfo_styles[desktop_nav]') {
            if ($(this).val() === 'avatars') {
                $('.sdawchfo-avatar-label-dir-row').slideDown(200);
            } else {
                $('.sdawchfo-avatar-label-dir-row').slideUp(200);
            }
        }
    });

    // Boost toggle — show/hide config fields.
    $(document).on('change', '#sdawchfo-boost-enabled', function() {
        if ($(this).is(':checked')) {
            $('.sdawchfo-boost-config').slideDown(200);
        } else {
            $('.sdawchfo-boost-config').slideUp(200);
        }
    });

    // Icon option radio cards — toggle selected class
    $(document).on('change', '.sdawchfo-icon-option input[type="radio"]', function() {
        var $group = $(this).closest('.sdawchfo-icon-options');
        $group.find('.sdawchfo-icon-option').removeClass('selected');
        $(this).closest('.sdawchfo-icon-option').addClass('selected');
    });

    // Collapsible info cards on Settings page
    $(document).on('click', '.sdawchfo-toggle', function() {
        var $header = $(this);
        var $body   = $('#' + $header.data('target'));

        $header.toggleClass('sdawchfo-open');
        $body.toggleClass('sdawchfo-visible');
    });

    // Quick links: scroll to section and open if collapsed
    $(document).on('click', '.sdawchfo-quick-link', function() {
        var target  = $(this).data('scroll-to');
        var $body   = $('#' + target);
        var $header = $body.prev('.sdawchfo-card-header');

        // Open the card if it's not already open
        if (!$header.hasClass('sdawchfo-open')) {
            $header.addClass('sdawchfo-open');
            $body.addClass('sdawchfo-visible');
        }

        // Smooth scroll to the card
        $('html, body').animate({
            scrollTop: $header.closest('.sdawchfo-card').offset().top - 40
        }, 400);
    });

    // Tooltip positioning: flip to left when near right edge
    $(document).on('mouseenter', '.sdawchfo-tip', function() {
        var $el   = $(this);
        var rect  = this.getBoundingClientRect();
        var space = window.innerWidth - rect.right;
        $el.toggleClass('sdawchfo-tip-left', space < 280);
    });

    // Overview tab navigation
    $(document).on('click', '.sdawchfo-ov-tab', function() {
        var $tab   = $(this);
        var target = $tab.data('ov-tab');
        var $wrap  = $tab.closest('.sdawchfo-card-body');

        $wrap.find('.sdawchfo-ov-tab').removeClass('sdawchfo-ov-tab-active');
        $tab.addClass('sdawchfo-ov-tab-active');

        $wrap.find('.sdawchfo-ov-panel').removeClass('sdawchfo-ov-panel-active');
        $wrap.find('.sdawchfo-ov-panel[data-ov-panel="' + target + '"]').addClass('sdawchfo-ov-panel-active');
    });


    // ---- Import / Export ----

    // Enable import button when file is selected
    $(document).on('change', '#sdawchfo-import-file', function() {
        $('#sdawchfo-import-btn').prop('disabled', !this.files.length);
    });

    // Import handler
    $(document).on('click', '#sdawchfo-import-btn', function() {
        var $btn    = $(this);
        var $status = $('.sdawchfo-import-status');
        var file    = $('#sdawchfo-import-file')[0].files[0];

        if (!file) return;

        var formData = new FormData();
        formData.append('action', 'sdawchfo_import');
        formData.append('nonce', sdawchfoAdmin.nonce);
        formData.append('sdawchfo_import_file', file);

        $btn.prop('disabled', true);
        $status.text(sdawchfoAdmin.i18n.importing).css('color', '').removeClass('success error');

        $.ajax({
            url: sdawchfoAdmin.ajaxUrl,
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
                    $status.text(response.data || sdawchfoAdmin.i18n.importFailed).css('color', '#d63638');
                }
            },
            error: function() {
                $btn.prop('disabled', false);
                $status.text(sdawchfoAdmin.i18n.importFailed).css('color', '#d63638');
            }
        });
    });

})(jQuery);
