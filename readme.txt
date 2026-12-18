=== A21 Efemérides – Marketing estacional ===
Contributors: andymalaga
Tags: animation, seasonal, calendar, christmas, marketing
Requires at least: 6.3
Requires PHP: 7.4
Tested up to: 7.2
Stable tag: 2.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

Surprise visitors with animated characters and custom greetings on special dates. Bring your site to life and support seasonal marketing campaigns.

== Description ==

Illustrated greetings and farewells in English and Spanish. Click a character for its optional link. Adjust both stops or show the link at farewell.

* Create a draft with [a21ef_foto_grupo], [a21ef_hoy] and [a21ef_regalo]. Publish to enable default links. Exclude it from full-page caches. Only select a public WooCommerce coupon. Pages survive uninstall.
* Create up to 20 annual events with a presenter. Add an optional link to a collection, promotion or booking page. No built-in click tracking.
* Choose your homepage, blog, WooCommerce shop, specific page or post IDs, or exclusions. The scope applies to all automatic events. The checkout stays excluded.
* Choose individual events, set a session limit from zero to ten and set the interval between appearances.
* Customize titles, greetings, farewells and monitor labels. Restore each field independently.
* Preview any scene as an administrator. Check estimated coverage for this year and the next three. Export a pose as SVG or PNG in your browser.
* Dates follow the site time zone, except clock changes which use the visitor’s device time zone. The calendar estimates these using the site time zone. Meteor windows are approximate. Automatic greetings require a secure context, Web Locks and session storage. Reduced motion is respected.
* No visitor tracking, remote animation services or cookies. The player uses sessionStorage and Web Locks to coordinate tabs on the same origin. A local settings file in uploads/a21-efemerides/ajustes.json contains site-wide settings and public custom messages. Do not enter private information.

== Installation ==

1. Upload and activate A21 Efemérides. Disable older copies of the holiday animations.
2. Open Settings > A21 Efemérides. Make sure the uploads directory is writable.
3. Purge full-page caches after changing settings and set the HTML cache lifetime to 31 days or less. Exclude logged-in previews from caching.

== Frequently Asked Questions ==

= How does the plugin limit resource usage? =

Zero disables automatic playback. A short schedule and session check defer the player and SVG until needed. Previews and [a21ef_foto_grupo] work independently.

= What happens on uninstall? =

Deactivation keeps settings. Uninstall deletes settings by default unless you disable cleanup.

= Can I use a full-page cache? =

Yes. Follow the installation steps. Newly enabled greetings require a cache refresh.

= How do I update a page created before 2.0.1? =

Old tags still work in post content. Use the new tags above for direct PHP calls. Saved pages stay unchanged.

== External services ==

Only when an administrator clicks the domain lookup button, the server retrieves the RDAP directory from https://data.iana.org/rdap/dns.json and sends the site domain to the listed HTTPS registry endpoint. This requests the registration date. These services receive the server IP. No visitor data is sent. Dates are suggestions and can be entered manually. Some registries do not provide this information. See https://www.icann.org/en/data-protection/privacy-policy and https://www.iana.org/assignments/rdap-dns for the registry list. Each registry has its own terms and privacy policy.

== Cache and storage ==

Upcoming links and messages are public. Export excludes local page and coupon IDs. Check links before importing. A temporary undo copy uses session storage in the admin tab.

== Screenshots ==

1. Group photo, shortcode and playback settings.
2. Calendar with search, filters and batch controls.
3. Edit greetings and preview the two monitors.
4. Phone preview and image downloads.
5. The Three Kings and the paper prankster.
6. WordPress anniversary on a phone.

== Changelog ==

= 2.0.2 =
* Restore in-place animation tests and character previews broken in 2.0.1.
* Show actionable preview errors while keeping permission and nonce checks.

= 2.0.1 =
* Use the a21ef prefix and keep existing shortcodes working in post content.
* Update the RDAP privacy link. Prefer installed Spanish language packs over the bundled fallback.

= 2.0.0 =
* Share active walks across tabs. Use full-width templates when available and explain overlapping meteor showers.
* Add cybersecurity stories and two cats on vacuum duty. Refresh the group portrait.
* Pause or skip a walk. Preview and publish a campaign draft, browse pages and coupons in batches, and retry a failed event save.

= 1.9.9 =
* Two stops, daily stories, optional WooCommerce gift, settings backups and meteor overlays across events.

= 1.9.8 =
* Show shooting stars across the screen for the Lyrids, Perseids, Orionids and Geminids. Keep the Santa variant and respect reduced motion.

= 1.9.7 =
* Keep date fields within small screens. Resume the calendar when an empty day ends.
* Share illustration paths across events. Update the settings footer and respect reduced motion.

= 1.9.6 =
* Seasonal marketing title, four-year calendar, compact filters, bulk changes with undo and a complete event editor.
* Export illustrations locally. Add clock changes and timekeeping milestones. Refresh the panorama and help.
* Look up shortcode usage only on request.

= 1.9.5 =
* Show the version by the title and use local author images and the contact page in Settings.
* Graduated playback sliders, annual date overrides and reset controls in the calendar.
* Filter edited dates and review coverage without leaving the editor.

= 1.9.4 =
* Show the group panorama, shortcode and usage links above playback settings.
* Version the shared image URL so browsers refresh older photos. Display the installed version.

= 1.9.3 =
* Search, month, topic and status filters, reversible quick selections and site-wide visibility rules.
* Compact date groups with cross-year labels. Meteor activity periods are approximate.
* Three new presenters, side-view walking, continuous pumpkin rolling and a glowing Halloween greeting.
* Retry interrupted saves, Escape to skip, keyboard reading pauses and session separation by site.
* Smaller 1280 by 360 group panorama.

= 1.9.2 =
* Custom dates, optional campaign buttons, contextual help and inline character previews.
* Domain anniversary is opt-in. The calendar now works across midnight without scheduling a purge.

= 1.9.1 =
* Panoramic group photo, shortcode detection, inline previews and site anniversary.
* Optional WP-Optimize integration, calendar priorities and settings summary.

= 1.9.0 =
* English and Spanish messages and settings. More accessible text editing.
* Preserve a recovery copy while updating settings through the WordPress filesystem API.
* Replace third-party logo artwork with plain text identifiers.

= 1.8.0 =
* Select the current event on the server and defer animation resources until playback.
* Add editable messages, monitor labels, live counters and protected previews.

= 1.7.0 =
* Individual event switches, live totals and optional cleanup on uninstall.

= 1.6.0 =
* Renamed A21 Personajes 1.5.0 to A21 Efemérides. Added the calendar, group photo, chalkboards and farewells.

= 1.5.0 (A21 Personajes) =
* Adjust walking and reading time. Click during a greeting for a farewell.

= 1.4.0 =
* Holy Week, regional school holidays and annual summary.

= 1.3.0 =
* Andalusian dancer, Halloween pumpkin and Carnival musician.

= 1.2.2 =
* Combine the three Kings previews in one row.

= 1.2.1 =
* Speech bubbles and previous, current and next highlights.

= 1.2.0 =
* Settings page, automatic JSON saves and playback limits shared across tabs.

= 1.1.0 =
* Dated preview menu, revised drawings and the next-day prank.

= 1.0.0 =
* A21 Personajes launches with illustrated events, the Kings crossing and cookie-free previews.
