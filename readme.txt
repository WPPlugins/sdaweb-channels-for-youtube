=== SDAweb Channels for YouTube ===
Contributors: rstake, sdaweb
Tags: youtube, video, channel, live stream, embed
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.6.2
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show one or many YouTube channels on your site: grids, tabs and sliders, live-stream badges, a lightbox player, and zero API calls per page view.

== Description ==

SDAweb Channels for YouTube turns any public YouTube channel into a fast, privacy-friendly video section on your WordPress site. Add channels by pasting their URL, pick a layout, and drop a shortcode or the block into any page. Videos are fetched in the background and stored in your own database, so visitors never trigger a YouTube API call and pages load instantly.

Built and maintained by SDAweb for church, school and community sites that stream regularly, which is why live and upcoming broadcasts are a first-class feature rather than an afterthought.

= Why site owners pick it =

* **Set up in five minutes** – paste a channel URL, handle or ID; the plugin finds the rest.
* **Looks right everywhere** – responsive grids, channel tabs and sliders that adapt to phones, tablets and the width of the column they sit in.
* **Live streams just work** – live and upcoming broadcasts are detected automatically, shown with badges, viewer counts and countdowns, and kept out of the regular lists.
* **Fast and private** – all data is cached locally, thumbnails load lazily, and the player only loads from YouTube's privacy-enhanced domain when a visitor presses play.
* **Yours to style** – colours, badge and button styles, every visitor-facing text and a set of CSS variables for dark themes.
* **Free to run** – a typical site with ten channels uses a few hundred of the 10,000 free daily YouTube API units.

= Layouts and playback =

* **Grid** – responsive multi-column grid (1–6 columns) that follows the width of its container.
* **Tabs** – one tab per channel, with three navigation styles: scrolling tabs, wrapping pills or an avatar strip. Fully keyboard-accessible.
* **Slider** – horizontal carousel with arrows, scroll-snap and keyboard support.
* **Auto player** (default) – lightbox on desktop and tablet, inline on phones.
* **Lightbox** – fullscreen overlay with previous/next, arrow keys, Escape, swipe gestures and a mobile bottom sheet.
* **Inline** – plays inside the card, with an expand-to-lightbox button.
* **Link** – opens the video on YouTube in a new tab.
* **Load More** – show a first batch and let visitors load the rest without a page reload.
* **Hide Shorts** – `exclude_shorts="true"` removes YouTube Shorts from any list; the block and the Shortcode Builder have the same switch.

= Live and upcoming streams =

* Automatic detection of live broadcasts and scheduled streams, checked every 5 minutes.
* **Broadcast Boost** – a weekly time window (for example Saturday 10:30–13:00) during which the plugin checks every minute.
* Live badge with viewer count, upcoming badge with countdown, "Starting soon" once the time has passed.
* Zero-quota RSS discovery catches streams that were scheduled at the last minute.
* Stale guard: an upcoming stream drops off one hour after its start time if it never went live; a live stream after 24 hours.
* `[sdawchfo_live]` shows only live and upcoming streams, with "Live now" and "Coming up" headings and a friendly empty state.

= Channel management =

* Add channels by URL (`youtube.com/@handle`, `/channel/UC…`, `/user/name`), by handle or by channel ID.
* Drag-and-drop ordering controls tab and section order site-wide; override it per page with the `ids` attribute.
* Custom labels per channel.
* Scheduled refresh every 1–24 hours (you choose), manual refresh per channel or for all, automatic cleanup of deleted and private videos, daily refresh of channel name, avatar and subscriber count.
* A health card on the Dashboard tells you when YouTube last answered and explains any error in plain language (for example "quota used up, resets at midnight Pacific time"). The same check appears under Tools → Site Health.
* Export and import channels and settings as a JSON file.

= Shortcodes =

* `[sdawchfo_channel id="UC…"]` – videos from one channel (by `id`, `handle` or `label`).
* `[sdawchfo_channels]` – several channels in a grid, tabs or slider.
* `[sdawchfo_feed]` – one combined list of the newest or most-viewed videos across channels.
* `[sdawchfo_live]` – live and upcoming streams only.

Common attributes for the first three: `count`, `columns`, `layout`, `sort`, `player`, `pagination`, `per_page`, `show_stats`, `show_duration`, `show_channel`, `show_description`, `exclude_shorts`, `live_only` and (for multi-channel shortcodes) `ids`. The live shortcode takes `ids`, `count`, `columns`, `player`, `show_channel`, `show_stats`, `show_duration`, `show_description` and `empty_message`. The Shortcode Builder on the Dashboard writes them for you, and the Settings page has a full reference table with examples.

= Block editor =

The **YouTube Channel** block offers the same choices as the shortcodes – channel selection, layout, columns, count, sort, player, pagination, Live Only, Show Description and Exclude Shorts – with a styled live preview in the editor.

= Customisation =

* 27 visitor-facing texts (buttons, badges, headings, screen-reader announcements) editable in Settings, in any language.
* Colours and styles for the play button, Load More button, live and upcoming badges, active tab and time texts, with colour pickers.
* CSS variables for themes: `--sdawchfo-card-bg`, `--sdawchfo-surface`, `--sdawchfo-surface-alt`, `--sdawchfo-text`, `--sdawchfo-muted`, `--sdawchfo-border`, `--sdawchfo-accent`.
* Developer hooks to change queries, card classes, thumbnail URLs, generated CSS and the REST payload, plus actions before and after a refresh and when a refresh fails. See `docs/hooks.md` in the plugin folder.
* Public REST endpoints for custom or headless front ends.

= Privacy and performance =

* Visitor page views make no request to Google: everything is served from the local cache.
* The plugin sets no cookies and sends no visitor data anywhere.
* Thumbnails are loaded from YouTube's image servers (i.ytimg.com) with native lazy loading and responsive sizes; the player (youtube-nocookie.com) loads only when a visitor presses play. The browser opens a connection to the player's server in advance, so the first video starts quickly.
* A suggested privacy-policy text is provided under Settings → Privacy.
* Works with page caches (WP Rocket, LiteSpeed, Cloudflare) and object caches (Redis, Memcached).

== Third-Party Services ==

= YouTube Data API v3 =

This plugin connects to the YouTube Data API v3 to fetch channel information and video data. API calls are made server-side only when:

* An admin adds, refreshes or tests a channel or the API key
* The scheduled cron refresh runs (configurable interval, default 6 hours)
* The live status cron runs (every 5 minutes, or every 1 minute during a configured Broadcast Boost window)

No API calls are made during normal visitor page views — all data is served from the local cache.

* Service provider: Google LLC
* API endpoint: `https://www.googleapis.com/youtube/v3`
* [YouTube API Terms of Service](https://developers.google.com/youtube/terms/api-services-terms-of-service)
* [Google Privacy Policy](https://policies.google.com/privacy)

A YouTube Data API v3 key is required. You can obtain one for free from the [Google Cloud Console](https://console.cloud.google.com/apis/credentials); the Settings page walks you through it.

= YouTube RSS Feeds =

This plugin fetches public YouTube RSS feeds (`https://www.youtube.com/feeds/videos.xml`) to discover recently published and scheduled videos. These requests are read-only, use no API quota, and contain only publicly available video IDs.

* Service provider: Google LLC (YouTube)
* [YouTube Terms of Service](https://www.youtube.com/t/terms)
* [Google Privacy Policy](https://policies.google.com/privacy)

= YouTube Thumbnails, Channel Pictures and Embeds =

Video thumbnails are loaded in the visitor's browser from YouTube's image servers (`i.ytimg.com`), and channel profile pictures (avatars) from Google's image servers (the address YouTube gives for each channel, normally on `yt3.ggpht.com`), when a page containing the plugin is shown. So that the first video starts quickly, the browser also opens a connection (a preconnect hint) to YouTube's privacy-enhanced domain (`youtube-nocookie.com`) at that point: no video, cookies or page content are sent, but the server can see the visitor's IP address. When a visitor clicks play, an iframe loads from `youtube-nocookie.com`. No player or video loads until the visitor initiates playback.

* Service provider: Google LLC (YouTube)
* [YouTube Terms of Service](https://www.youtube.com/t/terms)
* [Google Privacy Policy](https://policies.google.com/privacy)

= Bundled library =

The colour pickers in the settings use [wp-color-picker-alpha](https://github.com/kallookoo/wp-color-picker-alpha) (GPL-2.0-or-later). The unminified source is available at that address.

== Installation ==

1. Upload the `sdaweb-channels-for-youtube` folder to `/wp-content/plugins/`, or install it from Plugins → Add New.
2. Activate the plugin through the Plugins menu.
3. Go to **YouTube Channels → Settings**, paste your YouTube Data API v3 key and click **Test Connection**. The page includes a step-by-step guide for getting a free key.
4. Go to **YouTube Channels → Channels** and add your first channel by URL, handle or ID.
5. Use the **Shortcode Builder** on the Dashboard, or insert the **YouTube Channel** block in the editor.

== Frequently Asked Questions ==

= Where do I get a YouTube API key, and is it free? =

From the [Google Cloud Console](https://console.cloud.google.com/apis/credentials): create a project, enable the YouTube Data API v3 and create an API key. It is free: Google gives every project 10,000 quota units per day. The Settings page has a step-by-step guide with the exact URL pattern to restrict the key to your site.

= How much of the quota does the plugin use? =

A site with one channel uses about 300 units a day, almost all of it for the 5-minute live check. Ten channels on the default 6-hour refresh use roughly 400 units. Broadcast Boost adds about 150 units per channel for every hour it is active. Visitors never use quota. The Dashboard shows the state of the connection, and if the quota is ever used up, cached videos keep showing until Google resets the quota at midnight Pacific time.

= How do I hide YouTube Shorts? =

Add `exclude_shorts="true"` to the shortcode, for example `[sdawchfo_feed exclude_shorts="true"]`, switch on **Exclude Shorts** in the block, or tick the box in the Shortcode Builder. Shorts are recognised from the channel's own Shorts list, so Shorts up to three minutes long are caught too. To hide them site-wide without editing shortcodes, add this to your theme's functions.php:

`add_filter( 'sdawchfo_video_query_args', function( $args ) { $args['exclude_shorts'] = true; return $args; } );`

= How often are videos refreshed? =

By default every 6 hours; choose anything from 1 to 24 hours in Settings. Live status is checked every 5 minutes. Channel name, avatar and subscriber count are refreshed once a day. Use **Refresh** or **Refresh All** on the Channels page to update immediately.

= My videos are not updating. What should I check? =

1. Open **YouTube Channels → Dashboard**: the **YouTube API** card tells you whether the last request succeeded and, if not, why (invalid key, quota, website restriction).
2. Check the **Status** column on the Channels page for a per-channel error.
3. WordPress runs scheduled jobs only when someone visits the site. On a quiet site set up a real server cron (see the next question). **Tools → Site Health** also reports when one of the plugin's scheduled jobs is missing.

= How do I set up a real server cron? =

Add `define('DISABLE_WP_CRON', true);` to `wp-config.php` and create a cron job on your server that calls `https://yoursite.com/wp-cron.php?doing_wp_cron` every minute. The Settings page shows the exact command for your site. This is strongly recommended if you use Broadcast Boost.

= How does live-stream detection work? =

Every 5 minutes the plugin asks YouTube about the videos that could be live: known live or upcoming streams, recent uploads, and anything new in the channel's RSS feed (which costs no quota). Live streams get a red LIVE badge with the viewer count; scheduled streams get a blue UPCOMING badge with a countdown. They are automatically excluded from the normal shortcodes and shown by `[sdawchfo_live]` or `live_only="true"`. A page with `[sdawchfo_live]` that is open in a browser takes over these changes by itself, about once a minute, by asking your own site.

= What is Broadcast Boost? =

A weekly time window during which the live check runs every minute instead of every 5, so a stream that starts at 10:30 appears on your site within a minute. Set the day and the time range in Settings. Outside the window the normal 5-minute check continues.

= Which player should I choose? =

**Auto** (default) opens a lightbox on desktop and tablet and plays inline on phones; good for most sites. **Lightbox** always uses the overlay with previous/next navigation. **Inline** always plays inside the card and offers an expand button. **Link** sends visitors to YouTube in a new tab. Set it per shortcode or block.

= Does it work with caching plugins? =

Yes. Page caches (WP Rocket, LiteSpeed Cache, Cloudflare, host caches) serve the plugin's HTML like any other content, and Load More keeps working on cached pages. Object caches (Redis, Memcached) are supported; the plugin's own caches are invalidated correctly when videos or settings change.

= How do I control the order of tabs and sections? =

Drag channels into the order you want on the Channels page; that order is used everywhere. For a different order on one page, list channel IDs in the shortcode: `[sdawchfo_channels layout="tabs" ids="UCabc,UCxyz"]`.

= Can I show more than 50 videos? =

Yes, up to 100 per channel with `count="100"`. Combine it with `pagination="loadmore"` and `per_page` to show a first batch and load the rest on demand.

= Can I adapt the look to a dark theme? =

Set the CSS variables on your `body` or theme wrapper, for example `--sdawchfo-card-bg: #1e1e1e; --sdawchfo-surface: #1e1e1e; --sdawchfo-text: #f3f3f3; --sdawchfo-muted: #b0b0b0; --sdawchfo-border: #333;`. Badge, button and tab colours have their own settings under Settings → Appearance.

= Can I change the texts shown to visitors? =

Yes. Settings → Frontend Labels lets you edit all 27 texts, from the Load More button to the screen-reader announcements, in any language and without translation files.

= What happens to deleted or private videos? =

They are removed from your site at the next refresh of that channel. If YouTube ever answers with something that is not video data, the plugin keeps the cache instead of emptying it and shows the error on the Channels page.

= Can I move my setup to another site? =

Yes. Settings → Import / Export downloads a JSON file with channels and settings (the API key is not included). Import it on the other site and run Refresh All.

= Is my API key visible to visitors? =

No. The key is used only on your server and is never sent to the browser. Since 1.6.0 it is not even printed into the settings page; the field shows a masked hint instead.

= Videos do not play in Vivaldi or Brave. Why? =

The plugin uses YouTube's privacy-enhanced domain (youtube-nocookie.com) and no tracking scripts, which satisfies most blockers. If a video still does not play, the browser's own blocker is stopping the YouTube player itself; allow it for your site via the shield icon.

== Screenshots ==

1. Dashboard with connection health, channel status and the Shortcode Builder
2. Grid layout with lazy-loaded thumbnails and Load More
3. Tabs layout with the avatar strip navigation
4. Lightbox player with previous/next navigation
5. Live and upcoming streams with badges and countdown
6. Settings: appearance options with colour pickers and style previews

== Changelog ==

The most recent releases are listed here. The complete history is in changelog.txt in the plugin folder.

= 1.6.2 =
* New: Sound follows the visitor. When sound has been turned on in YouTube's player, the next video starts with sound too; it used to go silent again at every video.
* New: A video playing in a card continues at the same second when it is opened in the lightbox, instead of starting over.
* New: The browser's back button closes the lightbox. It used to leave the page.
* New: Live pages keep themselves up to date. A page with `[sdawchfo_live]` now shows a stream that goes live, ends or is scheduled, and the current viewer number, without a reload: about once a minute, while the tab is visible, it asks your own site (never YouTube, so no API quota) for changes. A video that is playing is left alone, and a new or changed card fades in. Can be switched off under Settings → General → Live Page Updates. Developers: new filter `sdawchfo_live_refresh_seconds` (see docs/hooks.md).
* New: The countdown to an upcoming stream and the "Live for …" time keep ticking in the browser, down to the second in the last minute. The time is written out in full ("2 hours 14 minutes") with words from the plugin's own translatable texts; a site can also set them itself under Settings → Labels.
* Fix: On phones, parts of the plugin lay on top of YouTube's own fullscreen and settings buttons. Held sideways, a tap on fullscreen jumped to the next video; upright, most of the fullscreen button did not react; a tap on the settings gear closed the video. Nothing of the plugin's is placed on top of the video any more.
* Changed: The plugin's own sound button in the lightbox is gone. YouTube's player has a sound button in the same corner, and the two could disagree about whether sound was on. The "Mute" and "Unmute" texts are removed from Settings → Frontend Labels (27 texts remain).
* Changed: On phones the lightbox close button sits in the bar above the video. The stop button of the in-card player is a labelled button below the video and always visible (it was invisible on touch screens).
* Changed: Swiping between videos works on the area around the video (title, sheet, background). The invisible strips over the video's edges are gone, and a swipe no longer skips a video.
* Fix: A video playing in a card stops when the lightbox opens and when another channel tab is chosen. Two videos could play at once, one of them out of sight.
* Fix: The in-card player asks iPhones to play in place (`playsinline`) and always starts muted.
* Fix: The previous/next arrows no longer overlap the video on medium-wide screens, and the lightbox fits small phones held sideways.
* Fix: Channels that fail on their own account (deleted, terminated or made private on YouTube) no longer keep the others from being refreshed. With three such channels, the scheduled refresh never reached the healthy ones; a broken channel is now set aside for two refresh rounds and the rest continue.
* Changed: The lightbox close button on computers and tablets is a round button with a drawn cross, above the top-right corner of the video and clear of its frame. It was a bare × character that depended on the theme font.
* Changed: The small buttons on a video thumbnail are tidied up. "Watch in lightbox" sits at the top right, shows its label on hover or keyboard focus and has a larger touch area. "Watch on YouTube" moved off the picture: it is a text link at the right of the line under the title (on cards without that line the YouTube icon stays on the thumbnail).
* Changed: A screen exactly 768 px wide (a tablet held upright) gets the regular lightbox instead of the phone sheet.
* Readme and privacy text: now state that channel profile pictures are loaded from Google's image servers, and that the browser opens an early connection to the player's server (youtube-nocookie.com) when the page loads.

= 1.6.1 =
* Tested with WordPress 7.2.
* Housekeeping: the "Tested up to" line now lives only in readme.txt, as the plugin directory asks. Nothing changes in how the plugin works.

== Upgrade Notice ==

= 1.6.2 =
Fixes the player on phones: the fullscreen and settings buttons of the YouTube player were partly covered. Sound is now set with the player itself, a video continues where it was when the lightbox opens, and each card has clearer buttons.

= 1.6.1 =
Tested with WordPress 7.2. A maintenance release: nothing changes in how the plugin works.

= 1.6.0 =
Adds an Exclude Shorts option, a YouTube connection health check, cache clearing that works with Redis, better live detection with many channels, native lazy thumbnails, keyboard tabs, a styled block preview and many fixes. Blocks on the default layout now follow the Default Layout setting.

= 1.5.21 =
Fixes the lightbox close button on phones: it sat partly outside the video frame and looked cut off, and in landscape on small phones it was pushed off the top of the screen.
