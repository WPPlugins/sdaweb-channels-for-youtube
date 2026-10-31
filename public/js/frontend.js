(function() {
    'use strict';

    // Global mute state — videos start muted for better UX.
    var isMuted = true;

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

    function buildEmbedUrl(videoId) {
        if (!/^[a-zA-Z0-9_-]{11}$/.test(videoId)) {
            return '';
        }
        return YT_NOCOOKIE_ORIGIN + '/embed/' + videoId + '?autoplay=1&rel=0&mute=' + (isMuted ? '1' : '0');
    }

    // Lightbox embed: same nocookie host, but with enablejsapi=1 so we can drive
    // mute/unmute via postMessage without loading youtube.com/iframe_api (which
    // is blocked by Firefox ETP Strict and Vivaldi/Brave tracker blockers, and
    // loses user-activation across its async load on Firefox/iPad Safari).
    function buildLightboxEmbedUrl(videoId) {
        if (!/^[a-zA-Z0-9_-]{11}$/.test(videoId)) {
            return '';
        }
        var origin = '';
        try { origin = window.location.origin || ''; } catch (e) { origin = ''; }
        var url = YT_NOCOOKIE_ORIGIN + '/embed/' + videoId
            + '?autoplay=1&mute=1&rel=0&playsinline=1&enablejsapi=1';
        if (origin) {
            url += '&origin=' + encodeURIComponent(origin);
        }
        return url;
    }

    function stopAllInline() {
        var active = document.querySelectorAll('.sdawchfo-thumbnail-wrap.sdawchfo-inline-active');
        active.forEach(function(wrap) {
            var iframe = wrap.querySelector('.sdawchfo-inline-iframe');
            var close = wrap.querySelector('.sdawchfo-inline-close');
            if (iframe) wrap.removeChild(iframe);
            if (close) wrap.removeChild(close);
            wrap.classList.remove('sdawchfo-inline-active');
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
        var mobileQuery = window.matchMedia('(max-width: 768px)');
        function isMobileSheet() {
            return mobileQuery.matches;
        }

        var isTouch = window.matchMedia('(pointer: coarse)').matches;

        // --- Mute toggle overlay (touch devices only) ---
        var muteBtn = document.createElement('button');
        muteBtn.className = 'sdawchfo-mute-toggle' + (isTouch ? '' : ' sdawchfo-mute-desktop');
        muteBtn.setAttribute('aria-label', sdawchfoFront.labels.unmute);
        // SVG icons for consistent rendering
        var svgMuted   = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19"></polygon><line x1="23" y1="9" x2="17" y2="15"></line><line x1="17" y1="9" x2="23" y2="15"></line></svg>';
        var svgUnmuted = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19"></polygon><path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path><path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path></svg>';
        muteBtn.innerHTML = svgMuted;
        playerContainer.appendChild(muteBtn);

        function updateMuteButton() {
            muteBtn.innerHTML = isMuted ? svgMuted : svgUnmuted;
            muteBtn.setAttribute('aria-label', isMuted ? sdawchfoFront.labels.unmute : sdawchfoFront.labels.mute);
            muteBtn.classList.toggle('sdawchfo-muted', isMuted);
        }

        function postToLightboxIframe(func) {
            if (!lightboxIframe || !lightboxIframe.contentWindow) return;
            try {
                lightboxIframe.contentWindow.postMessage(
                    JSON.stringify({ event: 'command', func: func, args: [] }),
                    YT_NOCOOKIE_ORIGIN
                );
            } catch (err) {
                // postMessage can throw on a cross-origin iframe that hasn't loaded yet — ignore.
            }
        }

        muteBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (!lightboxIframe) return;
            if (isMuted) {
                postToLightboxIframe('unMute');
                isMuted = false;
            } else {
                postToLightboxIframe('mute');
                isMuted = true;
            }
            updateMuteButton();
        });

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

        function showVideo(index) {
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
            var embedUrl = buildLightboxEmbedUrl(item.videoId);
            if (!embedUrl) return;

            var iframe = document.createElement('iframe');
            iframe.id = 'sdawchfo-lightbox-player-target';
            iframe.className = 'sdawchfo-lightbox-iframe';
            iframe.src = embedUrl;
            setPlayerAttributes(iframe, item.title);

            var oldTarget = playerContainer.querySelector('#sdawchfo-lightbox-player-target');
            if (oldTarget) {
                playerContainer.replaceChild(iframe, oldTarget);
            } else {
                playerContainer.insertBefore(iframe, playerContainer.firstChild);
            }
            lightboxIframe = iframe;

            // Always start muted for reliable autoplay; reset overlay state to match.
            isMuted = true;
            updateMuteButton();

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

        // Swipe hint — shown once per session on touch devices.
        var swipeHintShown = false;
        var player = lightbox.querySelector('.sdawchfo-lightbox-player');

        var svgArrowLeft  = '<svg class="sdawchfo-swipe-hint-arrow" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5"/><path d="M12 5l-7 7 7 7"/></svg>';
        var svgArrowRight = '<svg class="sdawchfo-swipe-hint-arrow" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>';

        function showSwipeHint() {
            if (swipeHintShown || !player) return;
            if (!window.matchMedia('(pointer: coarse)').matches) return;
            if (playlist.length <= 1) return;

            swipeHintShown = true;

            var hintLeft = document.createElement('div');
            hintLeft.className = 'sdawchfo-swipe-hint sdawchfo-swipe-hint-left';
            hintLeft.innerHTML = svgArrowLeft;

            var hintRight = document.createElement('div');
            hintRight.className = 'sdawchfo-swipe-hint sdawchfo-swipe-hint-right';
            hintRight.innerHTML = svgArrowRight;

            player.appendChild(hintLeft);
            player.appendChild(hintRight);

            setTimeout(function() {
                hintLeft.classList.add('sdawchfo-hint-fade');
                hintRight.classList.add('sdawchfo-hint-fade');
                setTimeout(function() {
                    if (hintLeft.parentNode) hintLeft.parentNode.removeChild(hintLeft);
                    if (hintRight.parentNode) hintRight.parentNode.removeChild(hintRight);
                }, 600);
            }, 3500);
        }

        var previousFocus = null;

        function openLightbox(videoId, title) {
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
            showVideo(currentIndex);
            previousFocus = document.activeElement;
            lightbox.hidden = false;
            document.body.style.overflow = 'hidden';
            // Neutralize any CSS transform on body (e.g. vc_transform from themes)
            // so that position:fixed on the lightbox works correctly.
            document.body.style.setProperty('transform', 'none', 'important');
            // Focus the close button for keyboard users.
            var closeBtn = lightbox.querySelector('.sdawchfo-lightbox-close');
            if (closeBtn) closeBtn.focus();
            showSwipeHint();
        }

        function closeLightbox() {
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

        // Close button.
        if (closeBtn) {
            closeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                closeLightbox();
            });
        }

        // Click backdrop to close.
        if (backdrop) {
            backdrop.addEventListener('click', closeLightbox);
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

        // Swipe zones — transparent edge zones over the iframe for touch navigation.
        var swipeLeft  = lightbox.querySelector('.sdawchfo-swipe-left');
        var swipeRight = lightbox.querySelector('.sdawchfo-swipe-right');

        function addSwipeZone(zone, onSwipe) {
            if (!zone) return;
            var startX = 0;
            var startY = 0;

            zone.addEventListener('touchstart', function(e) {
                startX = e.changedTouches[0].screenX;
                startY = e.changedTouches[0].screenY;
            }, { passive: true });

            zone.addEventListener('touchend', function(e) {
                var deltaX = e.changedTouches[0].screenX - startX;
                var deltaY = e.changedTouches[0].screenY - startY;
                // Only act if horizontal movement dominates and exceeds threshold.
                if (Math.abs(deltaX) > 50 && Math.abs(deltaX) > Math.abs(deltaY) * 1.5) {
                    onSwipe(deltaX);
                }
            }, { passive: true });
        }

        // Left zone: swipe right = previous video.
        addSwipeZone(swipeLeft, function(deltaX) {
            if (deltaX > 0) prevVideo();
        });
        // Right zone: swipe left = next video.
        addSwipeZone(swipeRight, function(deltaX) {
            if (deltaX < 0) nextVideo();
        });

        // Touch swipe on lightbox — horizontal to navigate.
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

            var wrap = trigger.closest('.sdawchfo-thumbnail-wrap');
            if (!wrap) return;

            // If this card is already playing, ignore
            if (wrap.querySelector('.sdawchfo-inline-iframe')) return;

            var videoId = trigger.getAttribute('data-video-id');
            if (!videoId) return;

            // Stop any other inline video first
            stopAllInline();

            var iframe = document.createElement('iframe');
            iframe.className = 'sdawchfo-inline-iframe';
            iframe.src = buildEmbedUrl(videoId);
            setPlayerAttributes(iframe, trigger.getAttribute('data-title'));

            var closeBtn = document.createElement('button');
            closeBtn.className = 'sdawchfo-inline-close';
            closeBtn.setAttribute('aria-label', sdawchfoFront.labels.stopVideo);
            closeBtn.innerHTML = '&times;';

            // Hide thumbnail content, show iframe
            wrap.classList.add('sdawchfo-inline-active');
            wrap.appendChild(iframe);
            wrap.appendChild(closeBtn);

            closeBtn.addEventListener('click', function(ev) {
                ev.preventDefault();
                ev.stopPropagation();
                wrap.removeChild(iframe);
                wrap.removeChild(closeBtn);
                wrap.classList.remove('sdawchfo-inline-active');
            });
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

        function playInline(trigger) {
            var wrap = trigger.closest('.sdawchfo-thumbnail-wrap');
            if (!wrap) return;
            if (wrap.querySelector('.sdawchfo-inline-iframe')) return;

            var videoId = trigger.getAttribute('data-video-id');
            if (!videoId) return;

            stopAllInline();

            var iframe = document.createElement('iframe');
            iframe.className = 'sdawchfo-inline-iframe';
            iframe.src = buildEmbedUrl(videoId);
            setPlayerAttributes(iframe, trigger.getAttribute('data-title'));

            var closeBtn = document.createElement('button');
            closeBtn.className = 'sdawchfo-inline-close';
            closeBtn.setAttribute('aria-label', sdawchfoFront.labels.stopVideo);
            closeBtn.innerHTML = '&times;';

            wrap.classList.add('sdawchfo-inline-active');
            wrap.appendChild(iframe);
            wrap.appendChild(closeBtn);

            closeBtn.addEventListener('click', function(ev) {
                ev.preventDefault();
                ev.stopPropagation();
                wrap.removeChild(iframe);
                wrap.removeChild(closeBtn);
                wrap.classList.remove('sdawchfo-inline-active');
            });
        }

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
                playInline(trigger);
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
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
