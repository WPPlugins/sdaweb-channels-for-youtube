=== SDAweb Channels for YouTube ===
Contributors: rstake, sdaweb
Tags: youtube, video, channel, live stream, embed
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.5.21
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Display YouTube channels with grids, tabs, sliders, live stream badges, and lightbox playback.

== Description ==

SDAweb Channels for YouTube is a lightweight, privacy-friendly way to showcase YouTube content on your WordPress site. Add any number of public YouTube channels and display their videos using shortcodes or a Gutenberg block. Videos are cached locally so visitor page views consume zero API quota.

= Layouts & Playback =

* **Grid** — Responsive multi-column grid (1–4 columns)
* **Tabs** — Channel-tabbed interface with 3 navigation modes: scroll, wrapping pills, and avatar strip
* **Slider** — Horizontal carousel with arrow navigation
* **Auto player** (default) — Adapts to screen size: lightbox on desktop and tablet, inline on mobile phones
* **Lightbox player** — Fullscreen overlay with keyboard shortcuts (arrow keys, Escape), swipe gestures, and prev/next navigation
* **Inline player** — Play directly inside the video card with expand-to-lightbox
* **Link mode** — Opens videos on YouTube in a new tab
* **Avatar strip** — Compact row of channel avatars with labeled names and smart truncation
* **Mobile bottom sheet** — Touch-optimized player with swipe-to-dismiss
* **Landscape mobile** — Optimized layouts: horizontal cards for live streams, 2-column grid for regular content

= Live & Upcoming Streams =

* Automatic detection of live broadcasts and scheduled upcoming streams
* Smart sort order: live streams first, then all streams sorted by proximity to the current time — the most relevant broadcasts always appear first
* Dedicated `[sdawchfo_live]` shortcode for live and upcoming content
* Live badge with concurrent viewer count and pulse animation
* Upcoming badge with scheduled start time countdown
* Toggleable "Live now" and "Coming up" section headings
* Stale guard: upcoming streams auto-expire 1 hour after their scheduled start, live after 24 hours — no stuck statuses
* 5-minute background polling keeps live status current (1-minute with Broadcast Boost)
* Live Broadcast Boost — configurable day/time window for 1-minute polling during scheduled broadcasts
* Zero-quota RSS feed discovery catches scheduled broadcasts not in the uploads playlist
* Live and upcoming streams are automatically excluded from regular shortcodes

= Channel Management =

* Add channels by URL, handle (@username), or channel ID
* Drag-and-drop reordering controls tab and section display order
* Custom labels per channel for friendly display names
* Automatic video caching with configurable 1–24 hour refresh intervals (up to 3 channels per cron run)
* Manual refresh per channel or all channels at once
* Import and export channels and settings as JSON

= Shortcodes =

Four shortcodes cover every use case:

* `[sdawchfo_channel]` — Videos from a single channel (by id, handle, or label)
* `[sdawchfo_channels]` — Multiple channels in grid, tabs, or slider layout
* `[sdawchfo_feed]` — Combined feed mixing videos from all channels
* `[sdawchfo_live]` — Live and upcoming streams with empty-state message

All shortcodes support these attributes: `count`, `columns`, `layout`, `sort`, `player`, `pagination`, `per_page`, `show_stats`, `show_duration`, `show_channel`, and `live_only`.

= Additional Features =

* Gutenberg block with live preview and inspector controls
* Shortcode builder in the admin dashboard — no coding required
* Customizable frontend labels (26 strings) for full translation support
* Customizable appearance: badge styles, button styles, tab colors, and time text colors with color pickers
* Load More pagination with configurable batch size
* Video stats: views, likes, duration, publish date
* Detects and labels YouTube Shorts using the channel's own Shorts list (covers up-to-3-minute Shorts)
* Up to 100 videos per channel with automatic API pagination
* Import/export for easy migration between sites
* Tab navigation modes: scroll, wrapping pills, or avatar strip
* REST API endpoints for custom and headless integrations
* Server cron setup guidance in the admin settings
* Channel name truncation setting for the avatar strip
* Automatic cleanup of private and deleted videos from cache
* Dark theme support via CSS custom property (--sdawchfo-card-bg)
* Admin settings: tabbed Plugin Overview with 7 sections, quick-access links, and info tooltips explaining technical terms

= Privacy & Performance =

* All video data is cached in your local database
* Visitor page views make zero external API calls
* No cookies are set and no visitor data is sent to third parties
* YouTube embeds use the privacy-enhanced `youtube-nocookie.com` domain
* YouTube embeds load only when a visitor clicks play
* Lazy loading: thumbnail images load only when they scroll into view

== Third-Party Services ==

= YouTube Data API v3 =

This plugin connects to the YouTube Data API v3 to fetch channel information and video data. API calls are made server-side only when:

* An admin adds or refreshes a channel
* The scheduled cron refresh runs (configurable interval, default 6 hours)
* The live status cron runs (every 5 minutes, or every 1 minute during a configured Broadcast Boost window)

No API calls are made during normal visitor page views — all data is served from the local cache.

* Service provider: Google LLC
* API endpoint: `https://www.googleapis.com/youtube/v3`
* [YouTube API Terms of Service](https://developers.google.com/youtube/terms/api-services-terms-of-service)
* [Google Privacy Policy](https://policies.google.com/privacy)

A YouTube Data API v3 key is required. You can obtain one for free from the [Google Cloud Console](https://console.cloud.google.com/apis/credentials).

= YouTube RSS Feeds =

This plugin fetches public YouTube RSS feeds (`https://www.youtube.com/feeds/videos.xml`) to discover recently published and scheduled videos. These requests are read-only, use no API quota, and contain only publicly available video IDs.

* Service provider: Google LLC (YouTube)
* [YouTube Terms of Service](https://www.youtube.com/t/terms)
* [Google Privacy Policy](https://policies.google.com/privacy)

= YouTube Embeds =

When a visitor clicks play on a video, an iframe loads from YouTube's privacy-enhanced domain (`youtube-nocookie.com`). No embed loads until the visitor initiates playback. No cookies are set by this domain.

* Service provider: Google LLC (YouTube)
* [YouTube Terms of Service](https://www.youtube.com/t/terms)
* [Google Privacy Policy](https://policies.google.com/privacy)

== Installation ==

1. Upload the `sdaweb-channels-for-youtube` folder to `/wp-content/plugins/`
2. Activate the plugin through the Plugins menu in WordPress
3. Go to **YouTube Channels > Settings** and enter your YouTube Data API v3 key
4. Click **Test Connection** to verify the key works
5. Go to **YouTube Channels > Dashboard** or **Channels** to add your first channel
6. Use the **Shortcode Builder** on the Dashboard to generate shortcodes, or add the **Gutenberg block** in the editor

== Frequently Asked Questions ==

= Where do I get a YouTube API key? =

Visit the [Google Cloud Console](https://console.cloud.google.com/apis/credentials), create a project, enable the YouTube Data API v3, and create an API key. Step-by-step instructions are included on the plugin's Settings page.

= Is the API key free? =

Yes. Google provides 10,000 free quota units per day. A typical site with 10 channels uses 300–500 units per day. Visitor page views use zero quota.

= How often are videos refreshed? =

By default every 6 hours. You can change this to anywhere from 1 to 24 hours in Settings. Live stream status is checked every 5 minutes automatically.

= How does the live stream detection work? =

The plugin checks for live and upcoming broadcasts every 5 minutes using the YouTube API and RSS feeds. Currently live streams show a red LIVE badge with viewer count. Upcoming streams show a blue UPCOMING badge with a countdown to the scheduled start time. Streams are automatically sorted by proximity to the current time, so the most imminent broadcasts always appear first regardless of when they were originally scheduled.

= Do live streams appear in regular shortcodes? =

No. Live and upcoming streams are automatically excluded from `[sdawchfo_channel]`, `[sdawchfo_channels]`, and `[sdawchfo_feed]`. Use `[sdawchfo_live]` to display them separately, or add `live_only="true"` to any shortcode to show only live content.

= How do I control the tab order? =

Drag channels into the desired order on the Channels page. This order is used for tabs and sections site-wide. To set a different order on a specific page, list channel IDs in the shortcode: `[sdawchfo_channels layout="tabs" ids="UCabc,UCxyz"]`.

= Can I display more than 50 videos? =

Yes. Set `count` to up to 100 in the shortcode or Shortcode Builder. The plugin paginates through the YouTube API automatically.

= Can I migrate settings between sites? =

Yes. Use the Import/Export section on the Settings page to download a JSON file with your channels and settings, then upload it on another site. Videos are not included — they are re-fetched automatically.

= Does this plugin work with caching plugins? =

Yes. The plugin uses WordPress transients for its own internal cache, which is compatible with object caching plugins and page caching plugins.

= What are the player modes? =

The plugin offers four player modes, selectable in the Shortcode Builder or via the `player` attribute:

* **Auto** (default) — Adapts to screen size: opens a lightbox on desktop and tablet, plays inline on mobile phones. Best for sites with mixed audiences.
* **Lightbox** — Always opens a fullscreen overlay with prev/next navigation. Best for desktop-heavy audiences.
* **Inline** — Always plays directly inside the video card with an expand-to-lightbox button. Best for mobile-heavy audiences.
* **Link** — Opens the video on YouTube in a new tab. No on-site playback.

= What happens to private or deleted videos? =

The plugin automatically detects and removes them. When a channel is refreshed, any cached videos that YouTube no longer returns (because they were made private, deleted, or removed from the uploads playlist) are purged from your local database.

= What are the tab navigation modes? =

The tabs layout offers three navigation modes, configurable in Settings > Appearance:

* **Scroll** (default) — A horizontally scrollable tab bar with arrow indicators. Works well with any number of channels.
* **Wrapping Pills** — All channels are shown as pill buttons that wrap to multiple rows. Best when you have many channels and want them all visible at once.
* **Avatar Strip** — A compact row of channel avatars with labeled names below. Long channel names are automatically truncated with a configurable truncation direction (show beginning or end).

= What is Live Broadcast Boost? =

Broadcast Boost increases the live status polling frequency from every 5 minutes to every 1 minute during a configurable time window. This is useful if your channels have a regular broadcast schedule (e.g. every Saturday from 10:30 to 13:00). Enable it in Settings and choose the day and time range. Outside the boost window, normal 5-minute polling continues. For best results, set up a real server cron that runs every minute.

= How do I set up a real server cron? =

WordPress uses a pseudo-cron that only runs when someone visits your site, which can cause delays. For reliable scheduling:

1. Add `define('DISABLE_WP_CRON', true);` to your `wp-config.php` (before "That's all, stop editing!").
2. Set up a cron job on your server (via cPanel, Plesk, or SSH) to run every minute: `*/1 * * * * wget -q -O /dev/null https://yoursite.com/wp-cron.php?doing_wp_cron >/dev/null 2>&1`

The plugin's Settings page shows your current cron status and provides the exact command for your site.

= Videos don't play in Vivaldi. What's wrong? =

As of version 1.4.9, the plugin uses YouTube's privacy-enhanced embed domain (`youtube-nocookie.com`) which resolves most Vivaldi playback issues. If you still experience problems, Vivaldi's built-in tracker and ad blocker may be blocking the embed. Click the shield icon in the address bar and disable the blocker for your site.

== Screenshots ==

1. Dashboard with shortcode builder and channel status overview
2. Grid layout displaying videos from a single channel
3. Tabbed layout with multiple channels
4. Lightbox video player with navigation
5. Live and upcoming stream display with badges
6. Admin settings page with customizable labels

== Changelog ==

The most recent releases are listed here. The complete history is in changelog.txt in the plugin folder.

= 1.5.21 =
* Fix: On phones, the round close button in the lightbox sat partly above and outside the video frame, on the dark sheet background, so it looked cut off. It now sits fully inside the top-right corner of the video. Desktop and tablet are unchanged.
* Fix: On small phones held in landscape, the same close button was pushed above the top of the screen and could not be tapped. It now stays inside the video frame there too.

= 1.5.20 =
* Fix: The two scheduled jobs that fetch new videos and check for live streams were only set up when the plugin was activated. If they went missing — after cloning or migrating a site, after a cron clean-up tool, or on a multisite network where activation ran for one site only — the site silently stopped getting new videos until the plugin was deactivated and activated again. The plugin now puts missing jobs back when it is updated and when an administrator opens the dashboard. On a site where the jobs exist, nothing changes.
* Fix: The "Auto" player was described the wrong way round in the plugin description, on the Overview screen and in the Shortcode Builder. What it does — and has always done — is open a lightbox on desktop and tablet and play inline on mobile phones. Only the texts changed.
* Accessibility: In the lightbox, Tab and Shift+Tab could leave the dialog and move into the page behind it on the first video, on the last video, and whenever the list has a single video. Keyboard focus now stays inside the lightbox.
* Accessibility: The slider now shows a focus ring when it has keyboard focus, and the expand, close and mute buttons — visible only on mouse hover — are now also shown when they have keyboard focus. Nothing changes for mouse and touch.
* The complete version history has moved to changelog.txt in the plugin folder; this section lists the most recent releases.

= 1.5.19 =
* Fix: If YouTube (or a proxy in front of it) answered a refresh with something that was technically successful but not video data — an error page, an empty or cut-off response — the plugin read it as "this channel has no videos any more" and deleted every cached video of the channel, leaving an empty feed until the next good refresh. Such an answer is now treated as a failed refresh: the cached videos stay, the channel shows the error on the Channels page and is tried again later. The same applies when YouTube lists a channel's videos but returns details for none of them. Videos that are removed or made private are still cleaned up individually as before.
* Fix: "Test API key" no longer reports success for an answer that is not YouTube data.
* Fix: Videos added by "Load More" ignored the feed's display settings and were always rendered with the lightbox player, statistics and duration on, and no description. With player="link" the added videos did nothing when clicked (they tried to open a lightbox that is not on the page); with "auto" they behaved differently on phones from the videos above them; show_stats, show_duration, show_channel and show_description were ignored. Added videos now look and behave like the rest of the feed. Pages served from a page cache keep working as before until the cache is refreshed.

= 1.5.18 =
* Code quality: the scheduled refresh no longer builds part of its database query at run time. 1.5.17 generated a list of placeholders for channels that are temporarily skipped after a failed refresh; the values were always passed safely through the database layer, but the Plugin Check tool cannot verify a generated query and raised a warning. The query now has two fixed placeholders and the skipped channels are filtered out afterwards. No change in behaviour.

== Upgrade Notice ==

= 1.5.21 =
Fixes the lightbox close button on phones: it sat partly outside the video frame and looked cut off, and in landscape on small phones it was pushed off the top of the screen.

= 1.5.20 =
Restores the scheduled video refresh if its cron jobs have gone missing (site clone, cron clean-up, multisite), corrects the description of the Auto player, and fixes keyboard focus in the lightbox and slider.

= 1.5.19 =
Fixes a case where a bad answer from YouTube could empty a channel's feed until the next refresh, and makes videos added by "Load More" follow the feed's player and display settings.

= 1.5.18 =
Maintenance release: removes a Plugin Check warning introduced in 1.5.17. No change in behaviour.

= 1.5.17 =
Fixes the "Load More" button disappearing on sites with a page cache, and channels being refreshed far less often than the refresh-interval setting says (especially with more than three channels).

= 1.5.16 =
Shorts detection now uses the channel's Shorts list (YouTube's 3-minute Shorts were being missed and short regular videos mislabelled), and the "maxres" thumbnail setting now serves the real 1280×720 image. Run Refresh All to apply to cached videos.

= 1.5.15 =
Hides never-aired live broadcast placeholders that showed up as dead cards and opened to a YouTube "player configuration error" (Error 153) when clicked. Live and upcoming streams are unaffected.

= 1.5.14 =
Upcoming streams now drop off within an hour of their start time (was 6h) and no longer show a stale countdown. Also loads the stylesheet earlier to remove the flash of unstyled cards, plus admin polish.

= 1.5.13 =
Fixes Load More returning wrong videos on channels/feeds with live streams, keeps feed ids scoped when paginating, and stops sliders truncating when Load More is set.

= 1.5.6 =
Fixes lightbox video playback in Firefox, Vivaldi, and on iPad. The lightbox no longer loads YouTube's IFrame API script, which was being blocked by tracker protection in those browsers.

= 1.4.26 =
Fixes video playback not working on tablets (iPad) in portrait orientation when using the auto player mode.

= 1.4.11 =
Fixes lightbox not visible on themes with CSS transform on body (The7, Visual Composer). Lightbox now renders outside all theme containers.

= 1.4.10 =
Fixes lightbox player not appearing on themes with CSS transforms on content wrappers.

= 1.4.9 =
YouTube embeds now use the privacy-enhanced youtube-nocookie.com domain, fixing playback in Vivaldi and other privacy-focused browsers.

= 1.4.8 =
Fixes incorrect player default in admin shortcode reference. Adds Getting Started guide for new users on the Dashboard.

= 1.4.7 =
Maintenance release with minor internal improvements.

= 1.4.6 =
Fixes landscape mobile: play and lightbox buttons now work correctly on phones in landscape orientation.

= 1.4.5 =
Channel reorder SQL now passes Plugin Check security validation.

= 1.4.4 =
WordPress.org Plugin Review compliance: proper escaping, WP_Filesystem, directory silencers, block editor i18n, and license standardization.

= 1.4.3 =
Channel reorder optimized to a single database query.

= 1.4.2 =
Major quality update: fixes N+1 queries, timezone bugs, cache key collisions, and accessibility gaps. Adds REST API limits, Gutenberg slider layout, dark theme support, and timeout-safe batch refresh.

= 1.4.1 =
RSS feed results are now cached for 15 minutes, significantly reducing HTTP requests during frequent live status checks.

= 1.4.0 =
New Auto player adapts to screen size (lightbox on desktop, inline on mobile). Landscape mobile gets optimized layouts. Private/deleted videos are now automatically purged from cache. Also adds tab navigation modes, Live Broadcast Boost, server cron guidance, and avatar strip.

= 1.3.1 =
Smarter live stream ordering: streams closest to the current time now appear first, so imminent broadcasts are no longer buried below old or far-future scheduled streams.

= 1.3.0 =
Live stream support: automatic detection of live and upcoming broadcasts, dedicated [sdawchfo_live] shortcode, RSS feed discovery, and import/export for easy migration.

= 1.2.0 =
Mobile experience upgrade: bottom sheet player, better touch navigation, and thumbnail loading fix for tabbed layouts.
