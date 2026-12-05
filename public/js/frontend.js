(function() {
    'use strict';

    var YT_NOCOOKIE_ORIGIN = 'https://www.youtube-nocookie.com';

    // Browser storage can throw (Safari private mode, "block all cookies",
    // sandboxed frames). One such throw used to abort the whole init (1.6.0).
    function storageGet(store, key) {
        try { return window[store].getItem(key); } catch (e) { return null; }
    }
    function storageSet(store, key, value) {
        try { window[store].setItem(key, value); } catch (e) { /* storage blocked */ }
    }

    // Script-driven scrolling honours the OS "reduce motion" setting (1.6.0);
    // CSS scroll-behavior does not override the explicit option passed here.
    function scrollBehavior() {
        try {
            return window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
        } catch (e) {
            return 'smooth';
        }
    }

    // Ctrl/Cmd/Shift-click and middle-click mean "open the link yourself":
    // the play links now carry the real YouTube URL, so let the browser have it.
    function isModifiedClick(e) {
        return e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.button === 1;
    }

    function setPlayerAttributes(iframe, title) {
        iframe.setAttribute('frameborder', '0');
        iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
        iframe.setAttribute('allowfullscreen', '');
        // YouTube needs a referrer to allow the embed; a site-wide "no-referrer"
        // policy would otherwise give Error 153 (1.6.0).
        iframe.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
        iframe.setAttribute('title', title || '');
    }

    // ---- What the player tells us (1.6.2) ------------------------------------
    // The plugin has no sound button of its own any more; the visitor uses
    // YouTube's. To carry that choice to the next video we only LISTEN: with
    // enablejsapi=1 the player reports its state (muted, playing, position) to
    // the page by postMessage once the page has said it is listening. Nothing
    // here is required for playback — if the reports ever stop coming, every
    // video simply starts muted, as before.
    var soundOn = false; // the visitor turned sound on in a player on this page.

    function buildEmbedUrl(videoId, startAt) {
        if (!/^[a-zA-Z0-9_-]{11}$/.test(videoId)) {
            return '';
        }
        var origin = '';
        try { origin = window.location.origin || ''; } catch (e) { origin = ''; }
        // Muted unless the visitor has turned sound on: browsers only allow an
        // unmuted start after the visitor has acted, and they have by then.
        // playsinline=1 keeps an iPhone from forcing fullscreen.
        var url = YT_NOCOOKIE_ORIGIN + '/embed/' + videoId
            + '?autoplay=1&mute=' + (soundOn ? '0' : '1') + '&rel=0&playsinline=1&enablejsapi=1';
        if (origin && origin !== 'null') {
            url += '&origin=' + encodeURIComponent(origin);
        }
        if (startAt > 1) {
            url += '&start=' + Math.floor(startAt);
        }
        return url;
    }

    // Where to continue a video that moves to another player. A live stream
    // always opens at the live moment: its reported position is a clock value,
    // not seconds into a recording (seen 2026-12-05: 11,127,430).
    function resumeTime(iframe) {
        if (!iframe || iframe._sdawchfoLive) return 0;
        var card = iframe.closest ? iframe.closest('[data-live-status]') : null;
        if (card) return 0;
        return iframe._sdawchfoTime || 0;
    }

    function ourPlayers() {
        return document.querySelectorAll('iframe.sdawchfo-lightbox-iframe, iframe.sdawchfo-inline-iframe');
    }

    // Create a player iframe and start listening to it.
    function createPlayer(className, videoId, title, startAt) {
        var url = buildEmbedUrl(videoId, startAt);
        if (!url) return null;
        var iframe = document.createElement('iframe');
        iframe.className = className;
        iframe.src = url;
        setPlayerAttributes(iframe, title);
        iframe._sdawchfoVideoId = videoId;
        iframe._sdawchfoTime = 0;
        iframe._sdawchfoLive = false;    // a live stream has no position worth carrying over.
        iframe._sdawchfoHeard = false;   // has it reported anything yet?
        iframe._sdawchfoPlayed = false;  // has it reported "playing"?
        iframe._sdawchfoWithSound = soundOn;

        iframe.addEventListener('load', function() {
            var tries = 0;
            var timer = setInterval(function() {
                tries++;
                if (iframe._sdawchfoHeard || tries > 12 || !iframe.parentNode) {
                    clearInterval(timer);
                    return;
                }
                try {
                    iframe.contentWindow.postMessage(JSON.stringify({ event: 'listening', id: 1, channel: 'widget' }), YT_NOCOOKIE_ORIGIN);
                } catch (err) { /* not ready yet */ }
            }, 250);
        });

        // Started with sound but the browser would not play it (Safari can refuse
        // an unmuted start): fall back to a muted start instead of a still frame.
        if (iframe._sdawchfoWithSound) {
            setTimeout(function() {
                if (!iframe.parentNode || iframe._sdawchfoPlayed || !iframe._sdawchfoHeard) return;
                soundOn = false;
                iframe._sdawchfoWithSound = false;
                iframe._sdawchfoHeard = false;
                iframe.src = buildEmbedUrl(videoId, resumeTime(iframe));
            }, 4000);
        }
        return iframe;
    }

    window.addEventListener('message', function(e) {
        if (e.origin !== YT_NOCOOKIE_ORIGIN || typeof e.data !== 'string') return;
        var iframe = null;
        var frames = ourPlayers();
        for (var i = 0; i < frames.length; i++) {
            if (frames[i].contentWindow === e.source) { iframe = frames[i]; break; }
        }
        if (!iframe) return;
        var data;
        try { data = JSON.parse(e.data); } catch (err) { return; }
        if (!data || typeof data !== 'object') return;
        iframe._sdawchfoHeard = true;
        var info = data.info;
        if (!info || typeof info !== 'object') return;
        if (typeof info.currentTime === 'number') {
            iframe._sdawchfoTime = info.currentTime;
        }
        if (info.videoData && info.videoData.isLive === true) {
            iframe._sdawchfoLive = true;
        }
        if (info.playerState === 1) {
            iframe._sdawchfoPlayed = true;
        }
        if (typeof info.muted === 'boolean') {
            soundOn = !info.muted;
        }
    });

    // Stop in-card players: all of them, or only those inside `root`.
    function stopAllInline(root) {
        var active = (root || document).querySelectorAll('.sdawchfo-thumbnail-wrap.sdawchfo-inline-active');
        active.forEach(function(wrap) {
            var iframe = wrap.querySelector('.sdawchfo-inline-iframe');
            var close = wrap._sdawchfoClose;
            if (iframe) wrap.removeChild(iframe);
            if (close && close.parentNode) close.parentNode.removeChild(close);
            wrap._sdawchfoClose = null;
            wrap.classList.remove('sdawchfo-inline-active');
        });
    }

    // Play a video inside its card. The stop button goes below the video, at the
    // top of the card's text area (1.6.2): on top of the player it covered
    // YouTube's settings button, and on touch screens it was invisible.
    function startInline(trigger) {
        var wrap = trigger.closest('.sdawchfo-thumbnail-wrap');
        if (!wrap) return;
        if (wrap.querySelector('.sdawchfo-inline-iframe')) return; // already playing

        var videoId = trigger.getAttribute('data-video-id') || '';
        if (!/^[a-zA-Z0-9_-]{11}$/.test(videoId)) return;

        stopAllInline();

        var iframe = createPlayer('sdawchfo-inline-iframe', videoId, trigger.getAttribute('data-title'), 0);
        if (!iframe) return;

        var closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'sdawchfo-inline-close';
        var cross = document.createElement('span');
        cross.setAttribute('aria-hidden', 'true');
        cross.textContent = '\u00d7';
        closeBtn.appendChild(cross);
        closeBtn.appendChild(document.createTextNode(' ' + sdawchfoFront.labels.stopVideo));

        wrap.classList.add('sdawchfo-inline-active');
        wrap.appendChild(iframe);
        wrap._sdawchfoClose = closeBtn;

        var card = wrap.closest('.sdawchfo-video-card');
        var info = card ? card.querySelector('.sdawchfo-video-info') : null;
        if (info) {
            info.insertBefore(closeBtn, info.firstChild);
        } else if (wrap.parentNode) {
            wrap.parentNode.insertBefore(closeBtn, wrap.nextSibling);
        }

        closeBtn.addEventListener('click', function(ev) {
            ev.preventDefault();
            ev.stopPropagation();
            stopAllInline(wrap.parentNode);
            // The button is gone: hand keyboard focus back to the card's play link.
            if (trigger.focus) trigger.focus();
        });
    }

    // ========================================
    // Lightbox with Navigation
    // ========================================
    function initLightbox() {
        var lightbox = document.getElementById('sdawchfo-lightbox');
        if (!lightbox) return;

        var titleEl   = document.getElementById('sdawchfo-lightbox-title');
        var counterEl = document.getElementById('sdawchfo-lightbox-counter');
        var closeBtn  = lightbox.querySelector('.sdawchfo-lightbox-close');
        var backdrop  = lightbox.querySelector('.sdawchfo-lightbox-backdrop');
        var prevBtn   = lightbox.querySelector('.sdawchfo-lightbox-prev');
        var nextBtn   = lightbox.querySelector('.sdawchfo-lightbox-next');

        var content      = lightbox.querySelector('.sdawchfo-lightbox-content');
        var dragHandle   = lightbox.querySelector('.sdawchfo-lightbox-drag-handle');
        var mobilePrev   = lightbox.querySelector('.sdawchfo-lightbox-mobile-prev');
        var mobileNext   = lightbox.querySelector('.sdawchfo-lightbox-mobile-next');
        var playerContainer = lightbox.querySelector('.sdawchfo-lightbox-player');

        var playlist = [];
        var currentIndex = -1;
        var lightboxIframe = null;

        // Touch tracking for swipe
        var touchStartX = 0;
        var touchStartY = 0;

        // Mobile detection
        var mobileQuery = window.matchMedia('(max-width: 767px)');
        function isMobileSheet() {
            return mobileQuery.matches;
        }

        var playlistScope = null;

        function collectPlaylist() {
            playlist = [];
            var seen = {};
            var scope = playlistScope || document;
            var triggers = scope.querySelectorAll('.sdawchfo-lightbox-trigger');
            triggers.forEach(function(el) {
                var videoId = el.getAttribute('data-video-id');
                if (videoId && !seen[videoId]) {
                    seen[videoId] = true;
                    playlist.push({
                        videoId: videoId,
                        title: el.getAttribute('data-title') || ''
                    });
                }
            });
        }

        function showVideo(index, startAt) {
            if (index < 0 || index >= playlist.length) return;
            currentIndex = index;
            var item = playlist[index];

            // Tear down any existing iframe (cuts audio immediately).
            if (lightboxIframe) {
                lightboxIframe.src = 'about:blank';
                if (lightboxIframe.parentNode) {
                    lightboxIframe.parentNode.removeChild(lightboxIframe);
                }
                lightboxIframe = null;
            }

            // Build and mount a fresh iframe synchronously inside the click handler
            // so user-activation is preserved (required for autoplay in Firefox / iPad Safari).
            var iframe = createPlayer('sdawchfo-lightbox-iframe', item.videoId, item.title, startAt || 0);
            if (!iframe) return;
            iframe.id = 'sdawchfo-lightbox-player-target';

            var oldTarget = playerContainer.querySelector('#sdawchfo-lightbox-player-target');
            if (oldTarget) {
                playerContainer.replaceChild(iframe, oldTarget);
            } else {
                playerContainer.insertBefore(iframe, playerContainer.firstChild);
            }
            lightboxIframe = iframe;

            if (titleEl) titleEl.textContent = item.title;
            if (counterEl) counterEl.textContent = (index + 1) + ' / ' + playlist.length;
            updateNavButtons();
        }

        function updateNavButtons() {
            var atStart = currentIndex <= 0;
            var atEnd   = currentIndex >= playlist.length - 1;
            if (prevBtn)    prevBtn.disabled = atStart;
            if (nextBtn)    nextBtn.disabled = atEnd;
            if (mobilePrev) mobilePrev.disabled = atStart;
            if (mobileNext) mobileNext.disabled = atEnd;
        }

        var previousFocus = null;

        // The browser's back button closes the lightbox (1.6.2): opening adds one
        // history entry, closing by any other means takes it away again.
        var historyEntry = false;

        function openLightbox(videoId, title) {
            // The same video is already playing in its card: carry on from there.
            var startAt = 0;
            var inline = document.querySelectorAll('iframe.sdawchfo-inline-iframe');
            for (var n = 0; n < inline.length; n++) {
                if (inline[n]._sdawchfoVideoId === videoId) {
                    startAt = resumeTime(inline[n]);
                }
            }
            stopAllInline();
            collectPlaylist();
            // Find the index of the clicked video
            currentIndex = -1;
            for (var i = 0; i < playlist.length; i++) {
                if (playlist[i].videoId === videoId) {
                    currentIndex = i;
                    break;
                }
            }
            if (currentIndex === -1) {
                // Video not in playlist, add it
                currentIndex = 0;
                playlist = [{ videoId: videoId, title: title }];
            }
            var wasOpen = !lightbox.hidden;
            showVideo(currentIndex, startAt);
            if (!wasOpen) {
                previousFocus = document.activeElement;
                try {
                    window.history.pushState({ sdawchfoLightbox: true }, '');
                    historyEntry = true;
                } catch (err) { historyEntry = false; }
            }
            lightbox.hidden = false;
            document.body.style.overflow = 'hidden';
            // Neutralize any CSS transform on body (e.g. vc_transform from themes)
            // so that position:fixed on the lightbox works correctly.
            document.body.style.setProperty('transform', 'none', 'important');
            // Focus the close button for keyboard users.
            var closeBtn = lightbox.querySelector('.sdawchfo-lightbox-close');
            if (closeBtn) closeBtn.focus();
        }

        function closeLightbox(fromBackButton) {
            if (lightbox.hidden) return;
            if (historyEntry) {
                historyEntry = false;
                if (fromBackButton !== true) {
                    try { window.history.back(); } catch (err) { /* nothing to undo */ }
                }
            }
            if (lightboxIframe) {
                lightboxIframe.src = 'about:blank';
                if (lightboxIframe.parentNode) {
                    lightboxIframe.parentNode.removeChild(lightboxIframe);
                }
                lightboxIframe = null;
            }
            // Reset the player target as an empty div, ready for the next open.
            var oldTarget = playerContainer.querySelector('#sdawchfo-lightbox-player-target');
            if (oldTarget) {
                var freshDiv = document.createElement('div');
                freshDiv.id = 'sdawchfo-lightbox-player-target';
                playerContainer.replaceChild(freshDiv, oldTarget);
            }
            lightbox.hidden = true;
            document.body.style.overflow = '';
            document.body.style.removeProperty('transform');
            currentIndex = -1;
            // Reset any drag-induced inline styles
            if (content) {
                content.style.transform = '';
                content.style.transition = '';
            }
            // Restore focus to the element that opened the lightbox.
            if (previousFocus) {
                previousFocus.focus();
                previousFocus = null;
            }
        }

        // Can the element take focus right now? Not when it is disabled, and not when
        // it or an ancestor is hidden (the mobile navigation row on a wide screen).
        function canFocus(el) {
            if (el.disabled) return false;
            for (var node = el; node && node.nodeType === 1; node = node.parentNode) {
                var style = window.getComputedStyle(node);
                if (style.display === 'none' || style.visibility === 'hidden') return false;
                if (node === lightbox) break;
            }
            return true;
        }

        // Trap focus inside lightbox. Only elements that can take focus count: the
        // first and last in the markup are the Previous / Next arrows, and on the
        // first video, the last video or a one-video list they are disabled. A
        // disabled button is never document.activeElement, so the wrap below never
        // fired and Tab walked out of the dialog into the page behind it (1.5.20).
        lightbox.addEventListener('keydown', function(e) {
            if (e.key !== 'Tab') return;
            var focusable = Array.prototype.filter.call(
                lightbox.querySelectorAll('button, [href], iframe, [tabindex]:not([tabindex="-1"])'),
                canFocus
            );
            if (!focusable.length) return;
            var first = focusable[0];
            var last  = focusable[focusable.length - 1];
            if (e.shiftKey) {
                if (document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                }
            } else {
                if (document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        });

        function prevVideo() {
            if (currentIndex > 0) {
                showVideo(currentIndex - 1);
            }
        }

        function nextVideo() {
            if (currentIndex < playlist.length - 1) {
                showVideo(currentIndex + 1);
            }
        }

        // Expose openLightbox and scope setter for the auto player.
        lightbox._openLightbox = openLightbox;
        lightbox._setScope = function(scope) { playlistScope = scope; };

        // Delegate click events for lightbox triggers.
        document.addEventListener('click', function(e) {
            var trigger = e.target.closest('.sdawchfo-lightbox-trigger');
            if (trigger) {
                if (isModifiedClick(e)) return;
                e.preventDefault();
                var videoId = trigger.getAttribute('data-video-id');
                var title   = trigger.getAttribute('data-title');
                // Scope playlist to the nearest grid/slider/live-wrap container.
                var container = trigger.closest('.sdawchfo-live-wrap, .sdawchfo-grid, .sdawchfo-slider-track, .sdawchfo-tab-panel');
                playlistScope = container || document;
                openLightbox(videoId, title);
            }
        });

        window.addEventListener('popstate', function() {
            if (!lightbox.hidden) closeLightbox(true);
        });

        // Close button.
        if (closeBtn) {
            closeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                closeLightbox();
            });
        }

        // Click backdrop to close.
        if (backdrop) {
            backdrop.addEventListener('click', function() { closeLightbox(); });
        }

        // Prev/Next buttons.
        if (prevBtn) {
            prevBtn.addEventListener('click', function(e) {
                e.preventDefault();
                prevVideo();
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function(e) {
                e.preventDefault();
                nextVideo();
            });
        }

        // Keyboard: ESC closes, Left/Right navigates.
        document.addEventListener('keydown', function(e) {
            if (lightbox.hidden) return;
            if (e.key === 'Escape') {
                closeLightbox();
            } else if (e.key === 'ArrowLeft') {
                e.preventDefault();
                prevVideo();
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                nextVideo();
            }
        });

        // Wire mobile nav buttons.
        if (mobilePrev) {
            mobilePrev.addEventListener('click', function(e) {
                e.preventDefault();
                prevVideo();
            });
        }
        if (mobileNext) {
            mobileNext.addEventListener('click', function(e) {
                e.preventDefault();
                nextVideo();
            });
        }

        // Swipe left/right anywhere on the lightbox outside the video (title area,
        // sheet, backdrop) to navigate. Touches on the video itself belong to YouTube's
        // player; the invisible strips that used to catch them there covered its
        // fullscreen button and are gone (1.6.2).
        lightbox.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
            touchStartY = e.changedTouches[0].screenY;
        }, { passive: true });

        lightbox.addEventListener('touchend', function(e) {
            var deltaX = e.changedTouches[0].screenX - touchStartX;
            var deltaY = e.changedTouches[0].screenY - touchStartY;
            // Only navigate when horizontal movement clearly dominates
            if (Math.abs(deltaX) > 50 && Math.abs(deltaX) > Math.abs(deltaY) * 1.5) {
                if (deltaX > 0) {
                    prevVideo();
                } else {
                    nextVideo();
                }
            }
        }, { passive: true });

        // Swipe-down-to-dismiss on drag handle (mobile bottom sheet).
        if (dragHandle && content) {
            var dragStartY = 0;
            var dragging = false;

            dragHandle.addEventListener('touchstart', function(e) {
                if (!isMobileSheet()) return;
                dragStartY = e.touches[0].clientY;
                dragging = true;
                content.style.transition = 'none';
            }, { passive: true });

            dragHandle.addEventListener('touchmove', function(e) {
                if (!dragging) return;
                var deltaY = e.touches[0].clientY - dragStartY;
                if (deltaY < 0) deltaY = 0; // only allow dragging down
                content.style.transform = 'translateY(' + deltaY + 'px)';
            }, { passive: true });

            dragHandle.addEventListener('touchend', function(e) {
                if (!dragging) return;
                dragging = false;
                var deltaY = e.changedTouches[0].clientY - dragStartY;
                var threshold = Math.min(100, content.offsetHeight * 0.3);
                if (deltaY > threshold) {
                    // Dismiss — slide fully down then close
                    content.style.transition = 'transform 0.2s ease-out';
                    content.style.transform = 'translateY(100%)';
                    setTimeout(function() {
                        closeLightbox();
                    }, 200);
                } else {
                    // Snap back
                    content.style.transition = 'transform 0.2s ease-out';
                    content.style.transform = 'translateY(0)';
                }
            }, { passive: true });
        }

        // Reset drag state on orientation / resize change.
        window.addEventListener('resize', function() {
            if (content) {
                content.style.transform = '';
                content.style.transition = '';
            }
        });
    }

    // ========================================
    // Inline Player
    // ========================================
    function initInlinePlayer() {
        document.addEventListener('click', function(e) {
            var trigger = e.target.closest('.sdawchfo-inline-trigger');
            if (!trigger) return;
            if (isModifiedClick(e)) return;
            e.preventDefault();

            startInline(trigger);
        });
    }

    // ========================================
    // Tabs
    // ========================================
    function initTabs() {
        var tabContainers = document.querySelectorAll('.sdawchfo-tabs');

        tabContainers.forEach(function(container) {
            var buttons = container.querySelectorAll('.sdawchfo-tab-btn');
            var panels  = container.querySelectorAll('.sdawchfo-tab-panel');
            var tabsId  = container.id;
            var tabBar  = container.querySelector('.sdawchfo-tab-bar');
            var tabWrap = container.querySelector('.sdawchfo-tab-bar-wrap');

            var navMode = container.getAttribute('data-desktop-nav') || 'scroll';

            function getActiveMode() {
                return navMode;
            }

            // Restore last active tab from sessionStorage.
            var savedTab = storageGet('sessionStorage', 'sdawchfo_active_tab_' + tabsId);
            if (savedTab !== null) {
                var savedIndex = parseInt(savedTab, 10);
                if (container.querySelector('.sdawchfo-tab-btn[data-tab="' + savedIndex + '"]')) {
                    activateTab(savedIndex);
                }
            }

            function selectTab(btn) {
                var index = parseInt(btn.getAttribute('data-tab'), 10);
                activateTab(index);
                storageSet('sessionStorage', 'sdawchfo_active_tab_' + tabsId, index);
                // Avatar mode: update active name + dismiss hint
                if (navMode === 'avatars') {
                    updateActiveChannelName();
                    dismissAvatarHint();
                }
            }

            buttons.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    selectTab(btn);
                });
            });

            // Keyboard pattern for a tablist (1.6.0): Left/Right move between
            // tabs, Home/End jump to the first/last, the selected tab is the
            // only tab stop (roving tabindex). Before this the markup promised
            // a tablist that only the mouse could use.
            if (tabBar) {
                tabBar.addEventListener('keydown', function(e) {
                    var keys = { ArrowLeft: -1, ArrowRight: 1, Home: 'first', End: 'last' };
                    if (!(e.key in keys)) return;
                    var list = Array.prototype.slice.call(buttons);
                    var current = list.indexOf(document.activeElement);
                    if (current === -1) return;
                    var next;
                    if (keys[e.key] === 'first') {
                        next = 0;
                    } else if (keys[e.key] === 'last') {
                        next = list.length - 1;
                    } else {
                        next = (current + keys[e.key] + list.length) % list.length;
                    }
                    e.preventDefault();
                    list[next].focus();
                    selectTab(list[next]);
                });
            }

            function activateTab(index) {
                stopAllInline(container);
                buttons.forEach(function(b) {
                    b.classList.remove('sdawchfo-tab-active');
                    b.setAttribute('aria-selected', 'false');
                    b.setAttribute('tabindex', '-1');
                });
                panels.forEach(function(p) {
                    p.hidden = true;
                    p.classList.add('sdawchfo-tab-hidden');
                });

                var activeBtn   = container.querySelector('.sdawchfo-tab-btn[data-tab="' + index + '"]');
                var activePanel = container.querySelector('.sdawchfo-tab-panel[data-tab="' + index + '"]');

                if (activeBtn) {
                    activeBtn.classList.add('sdawchfo-tab-active');
                    activeBtn.setAttribute('aria-selected', 'true');
                    activeBtn.setAttribute('tabindex', '0');
                }
                if (activePanel) {
                    activePanel.hidden = false;
                    activePanel.classList.remove('sdawchfo-tab-hidden');
                }
            }

            // --- Avatar Strip: active name + first-visit hint ---
            var activeNameEl = null;
            var hintEl = null;
            var hintDismissed = false;

            function initAvatarMode() {
                // Active channel name display below the strip
                if (!activeNameEl) {
                    activeNameEl = document.createElement('div');
                    activeNameEl.className = 'sdawchfo-avatar-active-name';
                    tabWrap.parentNode.insertBefore(activeNameEl, tabWrap.nextSibling);
                }
                updateActiveChannelName();

                // First-visit hint
                var hintKey = 'sdawchfo_avatar_hint_seen';
                if (!storageGet('localStorage', hintKey)) {
                    var hintText = container.getAttribute('data-avatar-hint') || 'Tap a channel to switch';
                    hintEl = document.createElement('div');
                    hintEl.className = 'sdawchfo-avatar-hint';
                    hintEl.textContent = hintText;
                    // Insert hint after the active name
                    activeNameEl.parentNode.insertBefore(hintEl, activeNameEl.nextSibling);
                } else {
                    hintDismissed = true;
                }
            }

            function updateActiveChannelName() {
                if (!activeNameEl) return;
                var activeBtn = container.querySelector('.sdawchfo-tab-btn.sdawchfo-tab-active');
                if (!activeBtn) return;
                var label = activeBtn.querySelector('.sdawchfo-tab-label');
                if (!label) return;

                var inner = document.createElement('span');
                inner.className = 'sdawchfo-avatar-active-name-inner';
                inner.innerHTML = '<span class="sdawchfo-active-name-dot"></span>';
                inner.appendChild(document.createTextNode(label.textContent));

                activeNameEl.innerHTML = '';
                activeNameEl.appendChild(inner);
            }

            function dismissAvatarHint() {
                if (hintDismissed) return;
                hintDismissed = true;
                storageSet('localStorage', 'sdawchfo_avatar_hint_seen', '1');
                if (hintEl) {
                    hintEl.classList.add('sdawchfo-hint-fade');
                    setTimeout(function() {
                        if (hintEl && hintEl.parentNode) {
                            hintEl.parentNode.removeChild(hintEl);
                        }
                    }, 700);
                }
            }

            // --- Apply the selected navigation mode ---
            if (navMode === 'avatars') {
                initAvatarMode();
            }

            // --- Fade gradient edges, chevron arrows & nudge animation ---
            if (tabBar && tabWrap) {
                // Create chevron arrow indicators
                var arrowLeft = document.createElement('span');
                arrowLeft.className = 'sdawchfo-tab-scroll-arrow sdawchfo-tab-scroll-arrow-left';
                arrowLeft.innerHTML = '&#8249;';
                tabWrap.appendChild(arrowLeft);

                var arrowRight = document.createElement('span');
                arrowRight.className = 'sdawchfo-tab-scroll-arrow sdawchfo-tab-scroll-arrow-right';
                arrowRight.innerHTML = '&#8250;';
                tabWrap.appendChild(arrowRight);

                function updateScrollIndicators() {
                    var scrollLeft = Math.round(tabBar.scrollLeft);
                    var maxScroll  = tabBar.scrollWidth - tabBar.clientWidth;

                    if (scrollLeft > 4) {
                        tabWrap.classList.add('sdawchfo-scroll-left');
                    } else {
                        tabWrap.classList.remove('sdawchfo-scroll-left');
                    }

                    if (maxScroll > 4 && scrollLeft < maxScroll - 4) {
                        tabWrap.classList.add('sdawchfo-scroll-right');
                    } else {
                        tabWrap.classList.remove('sdawchfo-scroll-right');
                    }
                }

                tabBar.addEventListener('scroll', updateScrollIndicators, { passive: true });
                updateScrollIndicators();

                // Click arrows to scroll the tab bar
                function getTabScrollAmount() {
                    var btn = tabBar.querySelector('.sdawchfo-tab-btn');
                    if (!btn) return 200;
                    return btn.offsetWidth + 8;
                }

                arrowLeft.addEventListener('click', function() {
                    tabBar.scrollBy({ left: -getTabScrollAmount(), behavior: scrollBehavior() });
                });

                arrowRight.addEventListener('click', function() {
                    tabBar.scrollBy({ left: getTabScrollAmount(), behavior: scrollBehavior() });
                });

                // Nudge animation — once per session on touch devices
                var overflows = tabBar.scrollWidth > tabBar.clientWidth + 4;
                if (overflows) {
                    var nudgeKey = 'sdawchfo_tab_nudge_' + tabsId;
                    var isTouch  = window.matchMedia('(pointer: coarse)').matches;

                    if (isTouch && !storageGet('sessionStorage', nudgeKey) && scrollBehavior() === 'smooth') {
                        storageSet('sessionStorage', nudgeKey, '1');
                        setTimeout(function() {
                            tabBar.scrollTo({ left: 100, behavior: 'smooth' });
                            setTimeout(function() {
                                tabBar.scrollTo({ left: 0, behavior: 'smooth' });
                            }, 500);
                        }, 800);
                    }
                }
            }
        });
    }

    // ========================================
    // Slider
    // ========================================
    function initSlider() {
        var sliders = document.querySelectorAll('.sdawchfo-slider');

        sliders.forEach(function(slider) {
            var track   = slider.querySelector('.sdawchfo-slider-track');
            var prevBtn = slider.querySelector('.sdawchfo-slider-prev');
            var nextBtn = slider.querySelector('.sdawchfo-slider-next');

            if (!track) return;

            function getScrollAmount() {
                var card = track.querySelector('.sdawchfo-video-card');
                if (!card) return 300;
                var style = getComputedStyle(track);
                var gap = parseFloat(style.gap) || 16;
                return card.offsetWidth + gap;
            }

            function updateArrows() {
                var scrollLeft = Math.round(track.scrollLeft);
                var maxScroll = track.scrollWidth - track.clientWidth;
                if (prevBtn) {
                    prevBtn.disabled = scrollLeft <= 0;
                }
                if (nextBtn) {
                    nextBtn.disabled = scrollLeft >= maxScroll - 1;
                }
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', function() {
                    track.scrollBy({ left: -getScrollAmount(), behavior: scrollBehavior() });
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', function() {
                    track.scrollBy({ left: getScrollAmount(), behavior: scrollBehavior() });
                });
            }

            track.addEventListener('scroll', updateArrows, { passive: true });

            // Keyboard navigation when slider is focused
            slider.setAttribute('tabindex', '0');
            slider.addEventListener('keydown', function(e) {
                if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    track.scrollBy({ left: -getScrollAmount(), behavior: scrollBehavior() });
                } else if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    track.scrollBy({ left: getScrollAmount(), behavior: scrollBehavior() });
                }
            });

            // Initial arrow state
            updateArrows();
        });
    }

    // ========================================
    // Load More
    // ========================================
    function initLoadMore() {
        document.addEventListener('click', function(e) {
            var btn = e.target.closest('.sdawchfo-load-more-btn');
            if (!btn) return;

            e.preventDefault();
            btn.disabled = true;
            btn.textContent = sdawchfoFront.labels.loading;

            var offset    = parseInt(btn.getAttribute('data-offset'), 10);
            var channelId = btn.getAttribute('data-channel');
            var channelIds = btn.getAttribute('data-channel-ids') || '';
            var count     = parseInt(btn.getAttribute('data-count'), 10);
            var max       = parseInt(btn.getAttribute('data-max'), 10) || Infinity;
            var sort      = btn.getAttribute('data-sort') || 'recent';
            var excludeLive   = btn.getAttribute('data-exclude-live') === '1';
            var liveOnly      = btn.getAttribute('data-live-only') === '1';
            var excludeShorts = btn.getAttribute('data-exclude-shorts') === '1';

            // Clamp this batch so we don't exceed the max ceiling.
            var remaining = max - offset;
            if (remaining <= 0) {
                btn.style.display = 'none';
                return;
            }
            var batchSize = Math.min(count, remaining);

            var params = new URLSearchParams({
                count: batchSize,
                offset: offset,
                sort: sort
            });
            // A multi-channel feed sends `ids`; a single channel sends `channel_id`.
            if (channelIds) {
                params.set('ids', channelIds);
            } else if (channelId) {
                params.set('channel_id', channelId);
            }
            // Mirror the initial render's live/shorts filters so pagination stays aligned.
            if (excludeLive)   { params.set('exclude_live', '1'); }
            if (liveOnly)      { params.set('live_only', '1'); }
            if (excludeShorts) { params.set('exclude_shorts', '1'); }

            // Display settings of this feed (1.5.19), so appended cards match the
            // ones already on the page. Only sent when the button carries them: a
            // page cached before 1.5.19 has no such attributes, and the server
            // then renders the cards exactly as it always did.
            [
                ['data-player', 'player'],
                ['data-show-stats', 'show_stats'],
                ['data-show-duration', 'show_duration'],
                ['data-show-channel', 'show_channel'],
                ['data-show-description', 'show_description']
            ].forEach(function(pair) {
                var value = btn.getAttribute(pair[0]);
                if (value !== null && value !== '') {
                    params.set(pair[1], value);
                }
            });

            var url = sdawchfoFront.restUrl + 'videos?' + params.toString();

            // No X-WP-Nonce header (1.5.17). /videos is a public, read-only route
            // that needs no nonce — but WordPress rejects a request that carries
            // an INVALID one with 403, even for anonymous visitors. The nonce is
            // baked into the page, so on a page served from a page cache for more
            // than 12–24 hours it was stale for everyone: every Load More click got
            // a 403, which the code below read as "no more videos" and hid the
            // button. Without the header the request is simply anonymous.
            fetch(url, { credentials: 'same-origin' })
            .then(function(response) {
                // An HTTP error is not "no more videos": go to .catch(), which
                // gives the visitor the button back instead of removing it.
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.json();
            })
            .then(function(data) {
                if (data && data.html) {
                    var wrap = btn.closest('.sdawchfo-load-more-wrap');
                    // The grid sits right before the button, since 1.6.0 inside a
                    // sizing wrapper (.sdawchfo-grid-wrap); accept both.
                    var prev = wrap ? wrap.previousElementSibling : null;
                    var grid = null;
                    if (prev) {
                        grid = prev.classList.contains('sdawchfo-grid') ? prev : prev.querySelector('.sdawchfo-grid');
                    }
                    var before = grid ? grid.querySelectorAll('.sdawchfo-video-card').length : 0;
                    if (grid) {
                        grid.insertAdjacentHTML('beforeend', data.html);
                    }
                    var added = grid ? grid.querySelectorAll('.sdawchfo-video-card').length - before : batchSize;

                    // Announce to screen readers: the number actually added (the
                    // last page is usually smaller than the batch size).
                    if (wrap && sdawchfoFront.labels && sdawchfoFront.labels.videosLoaded) {
                        var status = wrap.querySelector('[data-sdawchfo-loadmore-status]');
                        if (status) {
                            status.textContent = sdawchfoFront.labels.videosLoaded.replace('%d', added);
                        }
                    }

                    var newOffset = offset + batchSize;
                    btn.setAttribute('data-offset', newOffset);
                    btn.textContent = sdawchfoFront.labels.loadMore;
                    btn.disabled = false;

                    // Hide button if no more videos or we've reached the max ceiling.
                    if (!data.has_more || newOffset >= max) {
                        btn.style.display = 'none';
                    }
                } else {
                    btn.style.display = 'none';
                }
            })
            .catch(function() {
                btn.textContent = sdawchfoFront.labels.loadMore;
                btn.disabled = false;
            });
        });
    }

    // ========================================
    // Auto Player — lightbox on wide screens, inline on mobile
    // ========================================
    function initAutoPlayer() {
        var autoBreakpoint = 768;

        var landscapeMobile = window.matchMedia('(orientation: landscape) and (max-height: 500px)');

        document.addEventListener('click', function(e) {
            var trigger = e.target.closest('.sdawchfo-auto-trigger');
            if (!trigger) return;
            if (isModifiedClick(e)) return;
            e.preventDefault();

            if (window.innerWidth >= autoBreakpoint && !landscapeMobile.matches) {
                // Wide screen — use lightbox.
                var lightbox = document.getElementById('sdawchfo-lightbox');
                if (lightbox && lightbox._openLightbox) {
                    var videoId = trigger.getAttribute('data-video-id');
                    var title = trigger.getAttribute('data-title') || '';
                    var container = trigger.closest('.sdawchfo-live-wrap, .sdawchfo-grid, .sdawchfo-slider-track, .sdawchfo-tab-panel');
                    lightbox._setScope(container || document);
                    lightbox._openLightbox(videoId, title);
                }
            } else {
                // Narrow screen or landscape mobile — play inline.
                startInline(trigger);
            }
        });
    }

    // ========================================
    // Live and upcoming streams: clocks that tick, and a quiet refresh (1.6.2)
    // ========================================
    // The page used to be frozen at the moment it was built: "Starts in 3 hours"
    // stayed that way, and a stream that went live only showed after a reload.
    //  - Clocks: every card says when its stream starts or started; the texts
    //    are rewritten here, with the same words the server uses, and with no
    //    server traffic.
    //  - Refresh: a live section asks this site (never YouTube) for its current
    //    content, about once a minute while the tab is visible, and takes over
    //    what changed. A card that is playing is never rebuilt.

    // Server clock minus browser clock, in ms. Only used when the browser's
    // clock is clearly wrong; small differences are not worth chasing.
    var clockOffset = 0;
    function nowMs() { return Date.now() + clockOffset; }

    // "5 minutes": the words are the plugin's own (English, translated through
    // the plugin's language files like every other text), sent along by the
    // server with the plural rules of the site language already worked out:
    // per unit the forms ('f') and which form each number takes ('i').
    function formatUnit(n, unit) {
        var table = (typeof sdawchfoFront !== 'undefined' && sdawchfoFront.timeUnits) ? sdawchfoFront.timeUnits[unit] : null;
        if (!table || !table.f || !table.i) return null;
        var len = table.i.length;
        var pos = n <= len ? n : ((n - 1) % len) + 1;
        var form = table.f[parseInt(table.i.charAt(pos - 1), 10)];
        return typeof form === 'string' ? form.replace('%d', function() { return n; }) : null;
    }

    // A time span in words: "45 seconds", "14 minutes", "2 hours 14 minutes",
    // "3 days 5 hours". A countdown is rounded up (never "0 minutes" too early),
    // time already passed is rounded down.
    function formatSpan(seconds, countdown) {
        if (countdown && seconds < 60) {
            return formatUnit(Math.max(1, Math.ceil(seconds)), 'second');
        }
        var mins = Math.max(1, countdown ? Math.ceil(seconds / 60) : Math.floor(seconds / 60));
        var parts;
        if (mins < 60) {
            parts = [formatUnit(mins, 'minute')];
        } else if (mins < 1440) {
            parts = [formatUnit(Math.floor(mins / 60), 'hour'), mins % 60 ? formatUnit(mins % 60, 'minute') : ''];
        } else {
            var hours = Math.floor(mins / 60);
            parts = [formatUnit(Math.floor(hours / 24), 'day'), hours % 24 ? formatUnit(hours % 24, 'hour') : ''];
        }
        if (parts[0] === null || parts[1] === null) return null;
        return parts[1] ? parts[0] + ' ' + parts[1] : parts[0];
    }

    var clockTimer = null;

    // Rewrite every clock on the page; returns ms until the next rewrite is due.
    function tickClocks() {
        var els = document.querySelectorAll('[data-sdawchfo-clock]');
        var now = nowMs();
        var next = 0;
        for (var i = 0; i < els.length; i++) {
            var el = els[i];
            var ts = parseInt(el.getAttribute('data-sdawchfo-ts'), 10) * 1000;
            var tpl = el.getAttribute('data-sdawchfo-tpl') || '{time}';
            if (!ts) continue;
            var text = null;
            if (el.getAttribute('data-sdawchfo-clock') === 'starts') {
                var left = (ts - now) / 1000;
                if (left <= 0) {
                    // Start time reached: say so, and let the refresh find the live stream.
                    text = el.getAttribute('data-sdawchfo-soon');
                    el.removeAttribute('data-sdawchfo-clock');
                } else {
                    var span = formatSpan(left, true);
                    text = span === null ? null : tpl.replace('{time}', function() { return span; });
                    var wait = left <= 61 ? 1000 : Math.min(15000, (left - 60) * 1000);
                    next = next ? Math.min(next, wait) : wait;
                }
            } else {
                var since = formatSpan(Math.max(0, (now - ts) / 1000), false);
                text = since === null ? null : tpl.replace('{time}', function() { return since; });
                next = next ? Math.min(next, 15000) : 15000;
            }
            if (text !== null && text !== '' && el.textContent !== text) {
                el.textContent = text;
            }
        }
        return next;
    }

    function runClocks() {
        if (clockTimer) { clearTimeout(clockTimer); clockTimer = null; }
        if (document.hidden) return;   // picked up again by visibilitychange.
        var next = tickClocks();
        if (next) clockTimer = setTimeout(runClocks, Math.max(1000, next));
    }

    function initLiveClocks() {
        runClocks();
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) runClocks();
        });
    }

    function initLiveRefresh() {
        if (typeof window.fetch !== 'function' || typeof sdawchfoFront === 'undefined' || !sdawchfoFront.restUrl) return;
        var wraps = document.querySelectorAll('.sdawchfo-live-wrap[data-sdawchfo-live]');
        if (!wraps.length) return;

        var cfg = sdawchfoFront.liveRefresh || {};
        var NORMAL = Math.max(15, parseInt(cfg.interval, 10) || 60) * 1000;
        var FAST   = Math.max(15, parseInt(cfg.fast, 10) || 30) * 1000;
        var states = [];

        function cardsOf(root) { return root.querySelectorAll('.sdawchfo-video-card'); }
        function isPlaying(card) { return !!card.querySelector('iframe'); }
        function lightboxOpen() {
            var lb = document.getElementById('sdawchfo-lightbox');
            return !!lb && !lb.hidden;
        }

        // A card as the server sent it: without the clock texts, which this script rewrites.
        function fingerprint(card) {
            var copy = card.cloneNode(true);
            var clocks = copy.querySelectorAll('[data-sdawchfo-ts]');
            for (var i = 0; i < clocks.length; i++) {
                clocks[i].textContent = '';
                clocks[i].setAttribute('data-sdawchfo-clock', '');
            }
            return copy.outerHTML;
        }

        // Which cards, in which order and state, under how many headings.
        function shape(root) {
            var out = [root.querySelectorAll('.sdawchfo-live-section-heading').length, root.querySelectorAll('.sdawchfo-grid').length];
            var cards = cardsOf(root);
            for (var i = 0; i < cards.length; i++) {
                out.push(cards[i].getAttribute('data-video-id') + ':' + (cards[i].getAttribute('data-live-status') || ''));
            }
            return out.join('|');
        }

        function findCard(root, id) {
            var cards = cardsOf(root);
            for (var i = 0; i < cards.length; i++) {
                if (cards[i].getAttribute('data-video-id') === id) return cards[i];
            }
            return null;
        }

        // Where the keyboard is, so a rebuilt card does not drop the focus.
        function focusMark(wrap) {
            var el = document.activeElement;
            if (!el || !wrap.contains(el)) return null;
            var card = el.closest('.sdawchfo-video-card');
            if (!card) return null;
            var all = card.querySelectorAll('a[href], button');
            return { id: card.getAttribute('data-video-id'), index: Array.prototype.indexOf.call(all, el) };
        }
        function focusRestore(wrap, mark) {
            if (!mark || mark.index < 0) return;
            var card = findCard(wrap, mark.id);
            var all = card ? card.querySelectorAll('a[href], button') : [];
            if (all[mark.index]) {
                try { all[mark.index].focus({ preventScroll: true }); } catch (e) { all[mark.index].focus(); }
            }
        }

        // A card that is new or changed fades in (frontend.css; not for visitors
        // who asked for reduced motion). The class goes away with the animation.
        function fadeIn(card) {
            card.classList.add('sdawchfo-card-fresh');
            var done = function() { card.classList.remove('sdawchfo-card-fresh'); };
            card.addEventListener('animationend', done, { once: true });
            setTimeout(done, 1000);   // no animation ran (reduced motion, hidden tab).
        }

        // Take over the server's content. Returns false when part of it has to
        // wait (a video is playing in a card that would be moved or removed);
        // the same content is then offered again on the next round.
        function apply(wrap, html) {
            var fresh = document.createElement('div');
            fresh.innerHTML = html;

            var mark = focusMark(wrap);
            var oldCards = cardsOf(wrap);
            var playing = false;
            var i;
            for (i = 0; i < oldCards.length; i++) {
                if (isPlaying(oldCards[i])) playing = true;
            }
            var sameShape = shape(wrap) === shape(fresh);

            if (!playing && !sameShape) {
                // Streams came, went or changed state: rebuild the section.
                // Cards that were already there in the same state stay calm;
                // the ones that are new, or changed state, fade in.
                var had = {};
                for (i = 0; i < oldCards.length; i++) {
                    had[oldCards[i].getAttribute('data-video-id') + ':' + (oldCards[i].getAttribute('data-live-status') || '')] = true;
                }
                while (wrap.firstChild) wrap.removeChild(wrap.firstChild);
                while (fresh.firstChild) wrap.appendChild(fresh.firstChild);
                var nowCards = cardsOf(wrap);
                for (i = 0; i < nowCards.length; i++) {
                    if (!had[nowCards[i].getAttribute('data-video-id') + ':' + (nowCards[i].getAttribute('data-live-status') || '')]) {
                        fadeIn(nowCards[i]);
                    }
                }
                focusRestore(wrap, mark);
                return true;
            }

            // Card by card, in place. Moving a playing card would restart its
            // video, so that one only gets its text lines renewed.
            for (i = 0; i < oldCards.length; i++) {
                var oldCard = oldCards[i];
                var newCard = findCard(fresh, oldCard.getAttribute('data-video-id'));
                if (!newCard) continue;
                if (isPlaying(oldCard)) {
                    var oldInfo = oldCard.querySelector('.sdawchfo-video-meta');
                    var newInfo = newCard.querySelector('.sdawchfo-video-meta');
                    if (oldInfo && newInfo && !oldInfo.contains(document.activeElement)) {
                        oldInfo.parentNode.replaceChild(newInfo, oldInfo);
                    }
                } else if (fingerprint(oldCard) !== fingerprint(newCard)) {
                    oldCard.parentNode.replaceChild(newCard, oldCard);
                    fadeIn(newCard);
                }
            }
            focusRestore(wrap, mark);
            return sameShape;
        }

        // Around the start of an upcoming stream the answer is asked for more often.
        function nearStart(wrap) {
            var els = wrap.querySelectorAll('[data-live-status="upcoming"] [data-sdawchfo-ts]');
            var now = nowMs();
            for (var i = 0; i < els.length; i++) {
                var ts = parseInt(els[i].getAttribute('data-sdawchfo-ts'), 10) * 1000;
                if (ts && ts - now < 120000 && now - ts < 600000) return true;
            }
            return false;
        }

        function schedule(state, delay) {
            if (state.timer) clearTimeout(state.timer);
            state.timer = null;
            if (state.stopped) return;
            state.due = Date.now() + delay;
            state.timer = setTimeout(function() { run(state); }, delay);
        }

        function run(state) {
            if (state.stopped || state.busy) return;
            if (document.hidden) { state.due = 0; return; }   // visibilitychange runs it.
            if (lightboxOpen()) { schedule(state, 15000); return; }

            var base = sdawchfoFront.restUrl;
            var url = base + 'live' + (base.indexOf('?') === -1 ? '?' : '&') +
                'a=' + encodeURIComponent(state.wrap.getAttribute('data-sdawchfo-live')) +
                '&s=' + encodeURIComponent(state.wrap.getAttribute('data-sdawchfo-live-sig')) +
                '&h=' + encodeURIComponent(state.hash);

            state.busy = true;
            // Anonymous on purpose: the answer is the same for everybody, so
            // browsers and page caches may reuse it.
            fetch(url, { credentials: 'omit' })
            .then(function(response) {
                if (response.status === 403 || response.status === 404) {
                    state.stopped = true;   // switched off, or the page is older than the site's keys.
                    throw new Error('HTTP ' + response.status);
                }
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.json();
            })
            .then(function(data) {
                state.busy = false;
                state.failures = 0;
                if (data && data.now) {
                    var off = data.now * 1000 - Date.now();
                    clockOffset = Math.abs(off) > 90000 ? off : 0;
                }
                if (data && typeof data.html === 'string' && data.hash && data.hash !== state.hash) {
                    if (apply(state.wrap, data.html)) state.hash = data.hash;
                }
                runClocks();
                schedule(state, nearStart(state.wrap) ? FAST : NORMAL);
            })
            .catch(function() {
                state.busy = false;
                state.failures++;
                // Back off: 2, 4, then 5 minutes at most. The page keeps what it has.
                schedule(state, Math.min(NORMAL * Math.pow(2, state.failures), 300000));
            });
        }

        for (var w = 0; w < wraps.length; w++) {
            var state = { wrap: wraps[w], hash: wraps[w].getAttribute('data-sdawchfo-live-hash') || '', timer: null, busy: false, stopped: false, failures: 0, due: 0 };
            states.push(state);
            // A page that comes from a cache can be much older than it looks:
            // bring it up to date at once. A fresh page waits for the first round.
            var builtAt = parseInt(wraps[w].getAttribute('data-sdawchfo-live-at'), 10) * 1000;
            var stale = !builtAt || Math.abs(Date.now() - builtAt) > 90000;
            schedule(state, stale ? 1500 : (nearStart(wraps[w]) ? FAST : NORMAL));
        }

        document.addEventListener('visibilitychange', function() {
            if (document.hidden) return;
            for (var k = 0; k < states.length; k++) {
                // Back on the tab: catch up if a round was missed, else keep the plan.
                if (!states[k].stopped && Date.now() >= states[k].due) schedule(states[k], 300);
            }
        });
    }

    // ========================================
    // Initialize on DOM ready
    // ========================================
    function init() {
        initLightbox();
        initInlinePlayer();
        initAutoPlayer();
        initTabs();
        initSlider();
        initLoadMore();
        initLiveClocks();
        initLiveRefresh();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
