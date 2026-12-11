=== Wholefeed Customer Reviews ===
Contributors: yog18r
Donate link: https://github.com/sponsors/yog18r
Tags: reviews, testimonials, google reviews, shortcode, star rating
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 4.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show your business's real reviews on your site, with source badges, an honest summary, grid, list or carousel layouts, and Google import.

== Description ==

Wholefeed Customer Reviews is a small, dependency-free way to display customer reviews on a WordPress site. Add each review in wp-admin, by hand, from a CSV file or with the optional Google import: the reviewer's name, the date, a star rating, the review text, and where it was left (Google, Facebook, Trustpilot, Yelp, ProductReview.com.au, directly to you, or any other platform). One shortcode or block then shows them as a card grid, a list or a carousel, with the overall rating, the review count and a plain statement of where the reviews came from.

**Your reviews live on your own site.** By default the plugin contacts no review platform: you type, paste or import each review, so it keeps working if a platform changes its API, pricing or terms. The one exception is the optional Google Business Profile import, which stays off until you connect it.

= Use it honestly =

The plugin is built around one principle: the summary your visitors see should be true.

* **Add every review you receive, including the unfavourable ones.** The overall rating and review count in the header are calculated from all published reviews, not just the ones on display.
* **No review is hidden for its rating.** A review can be kept off the website only for a moderation reason that has nothing to do with its rating: spam or fake, abusive or offensive, containing personal information, not about this business, or a duplicate. Visitors are told how many are not shown and why, and hidden reviews still count toward the average and the count.
* **Visitors know when there are more.** You choose how many reviews a page shows. When a limit leaves out reviews visitors can't load, the widget says so: "Showing 5 of 24 reviews."
* **Label sources accurately.** The header says "Google Reviews" only when every review came from Google; otherwise it names the mix.
* **Copy, don't edit,** and **link to the original** ("View on Google") so visitors can check.

Consumer law in many countries, including the Australian Consumer Law, the US FTC rule on consumer reviews and the UK's Digital Markets, Competition and Consumers Act, treats fabricated, edited or selectively presented reviews as misleading. Wholefeed Customer Reviews makes the honest presentation the only one available; entering reviews truthfully is your responsibility.

= Features =

* A **Reviews** screen in wp-admin with reviewer name, review date, star rating, source, review text, and moderation for spam, abuse, personal information, unrelated reviews and duplicates.
* **Per-review source** with a small badge on each card. Built in: Google, Facebook, Trustpilot, Yelp, ProductReview.com.au, Direct and Other (with your own label). Developers can add more with a filter.
* **Honest summary header**: average rating with fractionally filled stars, total count, and an automatic description of the sources. Set your own title if you prefer ("What our clients say").
* **Three layouts**: grid (1 to 4 columns), list, and a touch-friendly carousel with previous/next buttons.
* **Built for many reviews**: "Show more" and "Read more", sorting, source filters, and an admin list with sortable columns and bulk actions.
* **CSV import and export**: bring in years of reviews from a spreadsheet in one go (ratings such as 8/10 are converted, duplicates are skipped) and download everything as a backup.
* **Optional Google Business Profile import** using your own Google Cloud project: pull every review from one location, match the ones you had already entered by hand, keep edited reviews current and flag the ones Google removes. Off until you connect it.
* **A block for the block editor** with a live preview and all the display options in the sidebar, alongside the `[wholefeed_reviews]` shortcode for widgets and templates.
* **Optional link to the original review** on each card, so visitors can check it for themselves.
* **"Leave us a review" buttons** linking straight to your review page on each platform, with built-in guidance on where to find those links. Off until you tick "Show buttons" and add a link.
* **Categories** to group reviews by service or product and show the right ones on each page, **pinned reviews** that stay at the top, and **numbered pagination** for large sets.
* **Featured Review** and **Rating Badge** blocks (and shortcodes) for landing pages, headers and footers.
* **Styling without CSS**: presets with a live preview; a "Match my theme" scheme that follows your theme and its dark mode, plus light, dark and device schemes with their own colours; card styles, spacing, text size, alignment, summary position and avatar shapes, also set per shortcode or block.
* **Lightweight and scoped**: one small stylesheet and one small script, loaded only where reviews are shown. No jQuery, no tracking, and no external requests <!-- github -->apart from the update check <!-- /github -->unless you connect Google.
<!-- github -->
* **Automatic updates** from the project's GitHub releases, shown on the Plugins screen like any other plugin.
<!-- /github -->
* **Translation-ready** (text domain `wholefeed-customer-reviews`) and accessible: star ratings have text equivalents, badges announce their source, and the carousel and "Show more" work with a keyboard.

= Sources and badges =

Each review records where it was left. On the card the source appears as a small badge next to the date, for example "August 2026 · Google". Reviews marked "Direct" show no badge, because the header already states where the reviews came from.

The icons are simple single-colour marks drawn for this plugin, not the platforms' official logos; the text label is what identifies the source. You can turn the icons off in Reviews → Display Settings and keep the text.

= Shortcode =

Add `[wholefeed_reviews]` to any page, post, widget or block. Defaults come from Reviews → Display Settings, and each can be overridden per instance:

* `[wholefeed_reviews layout="carousel"]` — `grid` (default), `list` or `carousel`.
* `[wholefeed_reviews columns="2"]` — maximum grid columns, 1 to 4. Collapses automatically on smaller screens.
* `[wholefeed_reviews limit="6"]` — show six and add a "Show more" button for the rest.
* `[wholefeed_reviews limit="6" show_more="no"]` — show six and stop, with a line such as "Showing 6 of 24 reviews." (Not with `order="highest"`, which always lets visitors load the rest.)
* `[wholefeed_reviews limit="0"]` — every review, loaded 24 at a time: a "Show more" button in grids and lists, and more cards as visitors scroll a carousel. Only the first batch is in the page, so large review collections stay fast.
* `[wholefeed_reviews source="google"]` — one source only; the header then describes that source alone. Several: `source="google,facebook"`.
* `[wholefeed_reviews order="highest"]` — `newest` (default), `oldest`, `highest` or `random`.
* `[wholefeed_reviews show_header="no"]` — cards only.
* `[wholefeed_reviews title="What our clients say"]` — custom header title.
* `[wholefeed_reviews buttons="yes"]` — force the "Leave us a review" buttons on (or `"no"` to hide them) for this instance.
* `[wholefeed_reviews category="mortgages"]` — only reviews in a category (by slug; comma-separate several). The header describes that subset.
* `[wholefeed_reviews paginate="12"]` — numbered pages of twelve instead of "Show more". Use one paginated shortcode per page.
* `[wholefeed_reviews scheme="dark" card_style="outlined" density="compact"]` — style for this instance only: scheme `theme`, `light`, `dark` or `auto`; card style `shadow`, `outlined`, `flat` or `minimal`; density `compact`, `comfortable` or `spacious`.
* `[wholefeed_reviews summary="left" summary_align="center" card_align="center"]` — for this instance only: summary `top`, `bottom`, `left` or `right`; alignment `start` (left), `center` or `end` (right).
* `[wholefeed_reviews layout="carousel" autoplay="6"]` — the carousel moves on every six seconds; `0` disables it.
* `[wholefeed_review id="42"]` — one review on its own as a featured quote. The ID is in the address bar when editing the review. Also takes `scheme`, `card_style` and `density`.
* `[wholefeed_rating]` — inline "★★★★★ 4.8 from 120 reviews" badge. Accepts `source` and `category`; `stars="no"` or `count="no"` trims it.
* `[wholefeed_buttons]` — the buttons on their own. `heading="..."` changes the heading; `heading="-"` removes it.

The settings screen shows this reference with the list of source keys.

= Blocks =

In the block editor there are three blocks, all previewed with the same code that renders the front end:

* **Reviews**: the main reviews display. Every option in the sidebar starts at "Default", which follows Reviews → Display Settings; change only what should differ on that page. Supports wide and full alignment.
* **Featured Review**: pick one review from a searchable list to show it on its own as a highlighted quote, with its own colour scheme, card style and spacing if you like.
* **Rating Badge**: the compact "4.8 from 120 reviews" line, with optional source and category filters.

= Categories, pinning and pagination =

Under Reviews → Categories, create categories such as "Mortgage advice" or "Insurance" and tick them on each review. Then `[wholefeed_reviews category="mortgage-advice"]` (or the block's "Only these categories") shows just those reviews, with a header that describes that subset honestly. Tick "Pin to the top" on a review to keep it first whatever the sort order; the Reviews list has Pin and Unpin bulk actions. For sites with many reviews, `paginate="12"` replaces the "Show more" button with numbered pages that can be linked to and crawled.

= "Leave us a review" buttons =

Reviews → Display Settings → "Leave us a review" buttons. Tick "Show buttons", then paste the link to your review page for each platform you use; the row's "Where do I find this link?" note explains how to get the direct link for Google, Facebook, Trustpilot, Yelp and ProductReview.com.au. Button text defaults to "Review us on Google" and so on, and can be changed per platform. The buttons appear under the reviews, open in a new tab by default, and can also be placed anywhere on their own with `[wholefeed_buttons]`.

= Import and export =

Reviews → Import / Export. Export downloads every review, including hidden ones and drafts, as a CSV file. Import takes a CSV with a header row. Only `reviewer_name` and `rating` are required; the optional columns are `review_date`, `review_text`, `source`, `source_label`, `review_url`, `categories`, `pinned`, `display`, `hidden_reason` and `status`. Download the template from the page to get started. Ratings written as fractions (4/5, 8/10) are converted to stars, platform names are matched to sources, and rows that match an existing review are skipped so a corrected file can be re-imported safely.

= Google Business Profile import =

Reviews → Google import. This is optional, off by default, and uses a Google Cloud project that you own; the plugin never contacts Google otherwise, and nothing passes through anyone else's servers.

Google only lets approved projects read Business Profile reviews, so there is one-off setup on Google's side, and the Google import page walks you through all six steps. You need a verified profile at least 60 days old that lists your website, a Cloud project, Google's approval of an access request (days to weeks), three APIs, a consent screen and an OAuth client.

To keep the connection from expiring, set the consent screen audience to Internal on a Google Workspace account, or to External followed by "Publish app" on a personal Google account (Google ends a Testing app's connection after 7 days). If a Workspace administrator restricts third-party apps, they also mark the app as Trusted in the Admin console; the page gives the exact steps. Once connected, the plugin reads every review for one location.

The first sync is a preview. Reviews already on the site with the source "Google" are matched to the profile by reviewer name, rating and text, and you approve each match before anything changes, so reviews you entered by hand are linked, not duplicated. After that, "Sync now" or the optional daily sync imports new reviews and updates edited ones. Linked reviews take Google's reviewer name, rating, text and date; showing, hiding, pinning and categories stay as you set them. A new Google review that closely matches an unlinked review on the site is linked automatically, so click "Preview sync" first if you want to check. A review that disappears from Google is kept and marked "No longer on Google" in the Reviews list.

All reviews on the profile are imported, low ratings included. A review can be imported as hidden only for one of the moderation reasons (spam, abusive, personal information, not about this business, duplicate); it still counts in the header, and visitors are told it is not shown.

The Client ID, Client Secret and Google connection are stored encrypted (see the FAQ on security).

<!-- github -->
= Updates =

The plugin checks the project's GitHub releases and offers new versions on the Plugins and Updates screens, exactly like a plugin from the WordPress.org directory. No account or token is needed. It only ever installs the `if-reviews.zip` attached to a published release, never unreleased code from the repository. To opt out, add `add_filter( 'wholefeed_update_checker_enabled', '__return_false' );` to a small plugin or your theme.

<!-- /github -->
= For developers =

* `wholefeed_sources` — add or rename sources. Each entry has a `label` and optional `description` and inline SVG `icon`.
* `wholefeed_source_has_badge` — decide which sources show a badge on cards.
* `wholefeed_reviews` — filter the loaded reviews before stats and display.
* `wholefeed_date_format` — PHP date format for review dates (default `F Y`).
* `wholefeed_show_more_label` — label of the "Show more" button.
* `wholefeed_batch_size` — cards loaded at a time when every review is shown (default 24).
* `wholefeed_crypto_available` — return false to stop the plugin storing private values at all.
* `wholefeed_cta_buttons` — alter the "Leave us a review" buttons.
* `wholefeed_cta_help` — the "Where do I find this link?" help for each platform.
* `wholefeed_google_fetched_reviews` — alter reviews fetched from Google before they are matched.
<!-- github -->
* `wholefeed_update_checker_enabled` — disable GitHub update checks.
<!-- /github -->

Reviews are stored as the `wholefeed_review` post type with meta keys `_wholefeed_reviewer_name`, `_wholefeed_review_date` (Y-m-d), `_wholefeed_rating` (1-5), `_wholefeed_review_text`, `_wholefeed_source`, `_wholefeed_source_label`, `_wholefeed_review_url`, `_wholefeed_pinned` and `_wholefeed_display_on_website` ('1' or '0'), plus the `wholefeed_review_category` taxonomy. Settings live in the `wholefeed_options` option and the Google connection in `wholefeed_google`. Google-synced reviews also carry `_wholefeed_google_review_id`, `_wholefeed_google_updated` and `_wholefeed_google_missing`.

Sites that used this plugin before 4.0.0 (as Candid Reviews or WP Reviews, with `[if_reviews]` shortcodes) are moved to these names automatically, and their earlier shortcodes, blocks, filters and wp-config.php constants keep working.

Source code, issues and releases: https://github.com/yog18r/Wordpress-Reviews

== Installation ==

<!-- github -->
1. Download `if-reviews.zip` from the latest release at https://github.com/yog18r/Wordpress-Reviews/releases
2. In wp-admin go to Plugins → Add New Plugin → Upload Plugin, choose the zip and activate it.
<!-- /github -->
<!-- wporg
1. In wp-admin go to Plugins → Add New Plugin, search for "Wholefeed Customer Reviews", then install and activate it.
2. Or download it from WordPress.org and upload it under Plugins → Add New Plugin → Upload Plugin.
-->
3. Go to **Reviews → Add New** and enter your first review: name, date, rating, source and text.
4. Optionally adjust colours and layout defaults under **Reviews → Display Settings**.
5. Add `[wholefeed_reviews]` to a page.

<!-- github -->
Future versions appear on the Plugins screen automatically.

<!-- /github -->

== External services ==

<!-- wporg
The plugin contacts no outside service unless you choose to connect a Google Business Profile under Reviews → Google import. That optional feature uses Google's services as follows; nothing is sent until you start it, and only to Google.
-->
<!-- github -->
This version checks GitHub for its own updates (below). Apart from that, the plugin contacts no outside service unless you choose to connect a Google Business Profile under Reviews → Google import, which uses Google's services as follows; nothing is sent to Google until you start it.

* **GitHub (plugin updates):** `api.github.com` and `github.com`, about twice a day and whenever WordPress checks for updates, to look for a new release and to download it. Sent: only the request itself, whose standard WordPress user agent includes your site's address. Turn it off with the `wholefeed_update_checker_enabled` filter. GitHub's [Terms of Service](https://docs.github.com/site-policy/github-terms/github-terms-of-service) and [Privacy Statement](https://docs.github.com/site-policy/privacy-policies/github-general-privacy-statement) apply.
<!-- /github -->

* **Google sign-in (OAuth 2.0):** `accounts.google.com` and `oauth2.googleapis.com`. Used when you click Connect or Reconnect, to sign in to Google and obtain an access token, and later to refresh that token. Sent: your Google Cloud Client ID and Client Secret, the one-time sign-in code, and the saved refresh token. When you disconnect, or delete the plugin, the token is sent to `oauth2.googleapis.com/revoke` so Google forgets the connection.
* **Google Business Profile APIs:** `mybusinessaccountmanagement.googleapis.com`, `mybusinessbusinessinformation.googleapis.com` and `mybusiness.googleapis.com`. Used when you choose a location, click Preview sync or Sync now, and once a day if you turn on automatic sync. Sent: the access token and your account and location identifiers. Received: your business locations and the reviews left on your profile.

No information about your site's visitors is ever sent. Google's [Terms of Service](https://policies.google.com/terms), [Privacy Policy](https://policies.google.com/privacy) and [APIs Terms of Service](https://developers.google.com/terms) apply to this use.

== Frequently Asked Questions ==

= Does this pull reviews from Google or anywhere else automatically? =

<!-- github -->
Not by default. Every review is entered by hand or imported from a CSV, and the plugin makes no network requests of its own apart from checking GitHub for plugin updates. <!-- /github --><!-- wporg
Not by default. Every review is entered by hand or imported from a CSV, and the plugin makes no network requests of its own.
--> If you own a Google Business Profile you can optionally connect it (Reviews → Google import) using your own Google Cloud project, after which the plugin reads your reviews from Google's Business Profile API and keeps them current. No other platform is pulled automatically.

= Why does the Google import need a Google Cloud project? Other plugins do not ask for one. =

Plugins that import Google reviews "without an API key" send the request through their own servers and cap the free tier, because that service is what they sell. This plugin runs no service. It uses Google's own Business Profile API, which returns every review but is open only to projects Google has approved. That approval is the one-off setup described on the Google import page, and it means your reviews never pass through a third party.

= Does the plugin add review schema (star ratings in search results)? =

No, deliberately. Google does not show review stars for reviews a business publishes about itself, and that includes reviews copied from Google, Facebook or Trustpilot. Adding the markup anyway would earn nothing and risks a penalty for misleading structured data. The stars beside your business in search results come from your Google Business Profile, not your website. The plugin therefore outputs plain, accessible HTML with no structured data.

= How are my Google credentials kept safe? =

Anything the plugin stores that is not shown publicly, such as the Google Client ID, Client Secret, connection token and account identifiers, is encrypted before it is saved, using a key derived from the security keys in your wp-config.php. A copy of the database on its own, such as a leaked backup or a staging site, cannot reveal them. Reviews are not encrypted, because they are public anyway.

If the server cannot encrypt, the plugin stores nothing private rather than storing it in plain text. If wp-config.php has no security keys of its own (WordPress then keeps them in the database), connecting to Google is turned off until you add them; the Google import page shows how, and anything already saved moves to the new key by itself.

For more control, add these to wp-config.php:

* `define( 'WHOLEFEED_GOOGLE_CLIENT_ID', '...' );` and `define( 'WHOLEFEED_GOOGLE_CLIENT_SECRET', '...' );` keep the credentials out of the database entirely.
* `define( 'WHOLEFEED_ENCRYPTION_KEY', '...' );` sets a dedicated encryption key. Use this if a security plugin changes your WordPress security keys from time to time: when the keys change and the old ones are gone, the saved connection cannot be read and you have to enter the Client Secret and connect again. Make it at least 32 random characters, different on every site: copy one value from api.wordpress.org/secret-key/1.1/salt/, use a password manager's generator, or run `wp eval 'echo bin2hex( random_bytes( 32 ) );'`. Never reuse a key between sites or put it in version control. To change it later without connecting again, put the old value in `define( 'WHOLEFEED_ENCRYPTION_KEY_PREVIOUS', '...' );`, open the Google import page once, then remove that line.

For client sites, the strongest setup is all three: the Client ID and Client Secret as constants, and a dedicated encryption key that is unique to the site.

Connect with a Google account that is a Manager of the profile rather than its Owner, so a misused connection could never remove the owner or transfer the profile.

Google's sign-in returns to your site with a one-time code in the address. It expires within minutes and is useless without the Client Secret, but treat your web server's access logs as private all the same. The plugin tells browsers not to cache that page or pass its address on.

<!-- github -->
= How do I know an update really came from the developer? =

Updates are installed only from the `if-reviews.zip` file of a published GitHub release, and releases cannot be changed once published. Each release is signed by GitHub, and you can check a downloaded file with the GitHub command line tool: `gh release verify-asset v2.9.1 if-reviews.zip -R yog18r/Wordpress-Reviews`. On sites where you want to review every release first, turn automatic plugin updates off for Wholefeed Customer Reviews and update by hand.

<!-- /github -->
= Can I hide a bad review? =

Not for being bad. Hiding negative reviews misleads visitors, and consumer law in many countries (including the US FTC rule on consumer reviews and the Australian Consumer Law) treats it as deceptive. A review can be hidden only if it is spam or fake, abusive or offensive, contains personal information, is not about this business, or is a duplicate: choose the reason under "On the website" when editing it. Hidden reviews still count toward the average and review count, and the widget tells visitors how many are not shown and why. If a review is unfair, the honest response is a public reply on the platform where it was left.

= Why does the header say "Reviews" and not "Google Reviews"? =

The header names a platform only when every review in that shortcode came from it. Reviews created before version 2.0 have no source recorded and are treated as "Direct". Select them on the Reviews list and use the bulk action "Set source: Google" (or whichever applies).

= Can I show only my best reviews? =

No. Earlier versions had an "Automatically hide low ratings" setting; 3.0.0 removed it, and the reviews it hid are shown again. You can sort by highest rating first, but then "Show more" is locked on so visitors can always load the rest. To show particular reviews on their own, use Featured Review blocks and choose each one, or pin them.

= How do I import reviews from a spreadsheet? =

Reviews → Import / Export. Download the template, fill it in (one review per row, header row kept), and upload it. Only the reviewer name and rating are required. Dates are best as YYYY-MM-DD; ratings may be 1 to 5 or a fraction such as 8/10. Rows matching an existing review are skipped, so you can fix and re-import a file without creating duplicates.

= Can I link each review to the original? =

Yes. Each review has an optional URL field. When set, the card shows a "View on Google" (or Facebook, etc.) link that opens in a new tab. On Google, open the review, use its three-dot menu and choose "Share review" to copy a link. Turn the links off site-wide in Display Settings if you prefer.

= Can I show different reviews on different pages? =

Yes. Give reviews categories (Reviews → Categories) and use `category="slug"` on the shortcode or the block's "Only these categories" field. Each page gets its own subset and its own honest header. The source filter works the same way, and the two can be combined.

= How do I get more reviews? =

Turn on the "Leave us a review" buttons in Display Settings and paste your review links. The Google link in particular (from "Ask for reviews" in Google Business Profile) opens the review form directly, which removes most of the friction. Put `[wholefeed_buttons]` on a thank-you page or in your footer as well.

= Can I show only my Google reviews in one place and everything elsewhere? =

Yes: `[wholefeed_reviews source="google"]` on one page and `[wholefeed_reviews]` on another. Each instance calculates its own header from the reviews it includes.

= I have dozens of reviews. What is the best layout? =

A carousel keeps the page short: `[wholefeed_reviews layout="carousel"]`. If you prefer a grid, cap it and let visitors expand: `[wholefeed_reviews limit="6"]`. Both can be set as defaults in Display Settings.

= Will the reviews follow my theme's dark mode? =

Yes, with the colour scheme "Match my theme" (the default on new sites). The reviews then have no fixed colours of their own: text uses your page's text colour, and cards are a faint tint of it over whatever is behind them. When your theme switches between light and dark, whether from the visitor's device setting or a switch on your site, the reviews change with it instantly. Your star, accent and avatar colours stay as you set them. Dark-mode plugins that invert the whole page with a filter are the exception: they also invert the stars.

= What is the difference between the star colour and the accent colour? =

The star colour fills the star ratings. The accent colour is for small highlights: the border on buttons and carousel arrows when they are hovered or focused, and the current page number. Leave the star colour blank to use the accent colour for both. Each has a dark version for dark cards; leave it blank to use the light one.

= Can I change the colours to match my site? =

Yes. Reviews → Display Settings → Appearance starts with a live preview and a "Start from a style" list (Classic, Minimal, Outlined, Dark, Compact) that fills in the settings for you. From there you can change the colour scheme ("Match my theme", light, dark, or follow the visitor's device), card style, spacing, text size, star, accent and card colours (separate light and dark sets), where the summary sits and how it and the reviews are aligned, avatar shape, corner radius and avatar colours. Only the settings that apply to your choices are shown. For one widget only, use `scheme="dark"`, `card_style="outlined"` or `density="compact"` on the shortcode, or the Style panel in the Reviews and Featured Review blocks.

= What happens to my reviews if I delete the plugin? =

They stay in the database unless you tick "Delete all reviews when the plugin is deleted" in Display Settings before uninstalling. Settings are always removed on uninstall.

<!-- github -->
= Will this conflict with a plugin of the same name on WordPress.org? =

No. The plugin declares its own update source, so WordPress will never offer an unrelated plugin as an update for it.

<!-- /github -->
== Screenshots ==

1. The shortcode rendered as a grid, with the summary header and source badges.
2. The same reviews as a carousel.
3. The Reviews list in wp-admin with sortable rating and date columns, source filter and bulk actions.
4. The review edit screen, with the "On the website" moderation choice.
5. Reviews → Display Settings → Appearance, with style presets and a live preview.

== Changelog ==

= 4.0.2 =
* Tested with WordPress 7.2.
* Updated: the update checker used by the GitHub version (Plugin Update Checker 6.0, which updates its Markdown library as a precaution). Sites installed from WordPress.org don't include it and are unaffected.

= 4.0.1 =
* Fixed: after the plugin was deactivated and activated again, or a site switched from the GitHub copy to the WordPress.org one, the daily Google sync was no longer scheduled. It is now put back the next time an admin page loads, if automatic sync is on.

= 4.0.0 =
Renamed to **Wholefeed Customer Reviews**, at the request of the WordPress.org plugin review team. Back up your database before updating, as for any major version.

* Changed: every name the plugin stores or registers now starts with `wholefeed`. Reviews, categories, settings and the Google connection move to the new names automatically, once, the first time a page loads after updating.
* Changed: the shortcodes are `[wholefeed_reviews]`, `[wholefeed_review]`, `[wholefeed_buttons]` and `[wholefeed_rating]`. On sites updated from an earlier version, the earlier shortcodes, blocks, developer filters, wp-config.php constants and Google sign-in address all keep working, so there is nothing to edit.
* Changed: PHP code that calls the plugin's own functions (`if_reviews_...()`) needs the new `wholefeed_` names.
* New: when a limit leaves out reviews visitors can't load, the widget says so ("Showing 5 of 24 reviews.").
* Improved: admin scripts are separate files instead of inline, and notices appear only on the Reviews list and can be dismissed.

= 3.0.2 =
* Fixed: in the Google import preview, "Link to another Google review" refused every choice and blocked Apply (since 2.9.1).
* Fixed: in the same preview, typing something that isn't a review in that box and then picking another action also blocked Apply, with no message.

= 3.0.1 =
* Improved: with "Highest rating first", the "Show more" setting is now visibly locked on (ticked and greyed out, in Display Settings and the Reviews block), with a note explaining why and suggesting Featured Review blocks to show particular reviews. Other orders can still turn it off.

= 3.0.0 =
Reviews can no longer be hidden for their rating.

* Removed: the "Automatically hide low ratings" setting. Reviews it hid are shown again, and a notice says so once.
* Changed: hiding a review needs a reason that has nothing to do with its rating: spam or fake, abusive or offensive, personal information, not about this business, or duplicate. The "Display this review" checkbox is now an "On the website" choice, and the bulk "Hide" action is gone. Reviews hidden before 3.0.0 stay hidden, marked "Reason needed", until you choose a reason or show them.
* New: when any reviews are hidden, the widget tells visitors how many and why ("2 reviews are not shown: 1 spam or fake and 1 duplicate. The rating and review count include them.").
* Changed: Google import no longer offers "Skip": every review on the profile is imported, either shown or hidden for one of the reasons. Reviews skipped by earlier versions are imported hidden, marked "Reason needed".
* Changed: CSV import needs a `hidden_reason` for rows with display "no"; without one the review is imported as shown. Export includes the column.
* Changed: with "Highest rating first", a "Show more" button (or carousel loading) is always offered, so visitors can reach every review.

= 2.9.3 =
* Fixed: Google reviews could be imported twice when a sync ran between Preview sync and Apply (the daily sync, or Sync now in another tab), or when Apply was sent from two tabs. Apply now checks what is already on the site rather than trusting the preview, a preview can only be applied once, and only one sync or Apply runs at a time.
* Improved: if a review can't be saved during a sync, the result now says how many, instead of leaving them out of the count.

= 2.9.2 =
* Changed: renamed to **Candid Reviews**, a name of its own for the WordPress.org plugin directory. Only the name you see changes: the plugin folder, the `[if_reviews]` shortcodes, the blocks, your reviews and settings all stay as they are.
* Developers: five internal functions now use the `if_reviews_` prefix (for example `if_reviews_single_shortcode()`), and the unused 1.x alias `if_get_review_initials()` is gone.
* Docs: a section listing the outside services the optional Google import uses.

= 2.9.1 =
Checked against Chrome's Modern Web Guidance; fixes from that review:

* Accessibility: text in the reviews now grows when a visitor has set a larger default text size in their browser (it never gets smaller, including on themes that shrink the root font size).
* Accessibility: "Read more" buttons say whose review they open, "Show more" announces how many reviews it added (or why it couldn't), and keeps focus while loading.
* Accessibility: carousel Previous and Next hand focus to each other at the ends instead of losing it, respect reduced motion, and stay available to mouse users in narrow or zoomed windows. The pause button no longer announces itself as "pressed".
* Accessibility: every setting on Display Settings is a labelled field with its help text read out; the review editor's help text is linked to its fields too.
* Improved: the hidden part of a long review can be found with the browser's find in page (Chrome, Edge, Firefox), which opens it.
* Improved: carousel autoplay pauses while the carousel is off screen, so it no longer loads more reviews nobody is looking at.
* Improved: titles and review text wrap more evenly; the current page number stays visible in Windows high-contrast mode.
* Fixed: after scrolling a carousel back to the start, Previous could stay enabled.
* Admin: Google import's "Link to another review" uses the browser's own form check instead of a pop-up; Preview, Sync, Apply and CSV import can't be sent twice by a double click.
* Security: Google details saved unencrypted by versions before 2.4.3 are never used while the server can't encrypt (they are encrypted automatically once it can); the page says why syncing stopped.
* Security: the Google sign-in return page is never cached and never passes its address (which holds a one-time code) to another site; error text from Google is shown as plain text, shortened.
* Security: a warning when IF_REVIEWS_ENCRYPTION_KEY is shorter than 32 characters, and a new IF_REVIEWS_ENCRYPTION_KEY_PREVIOUS constant for changing that key without connecting again. The FAQ explains how to generate a key and how to verify a release with GitHub.

= 2.9.0 =
* New: **dark star and accent colours**, so stars and highlights can differ on dark cards. Blank uses the light colour. With "Match my theme" they apply when your theme is in dark mode; the new "Theme dark mode" setting says how to tell, with a default that covers common themes and dark mode plugins.
* New: **summary position**: above, below, or to the left or right of the reviews. Beside the reviews, it moves above them when there isn't room, such as on phones.
* New: **alignment** for the summary and for the text inside each review (left, centre or right). Centred puts the avatar above the name.
* New: **avatar shape** (circle, rounded square, square) or no avatars.
* New: switches to hide the review date and the review source under the reviewer's name.
* New: `summary`, `summary_align` and `card_align` shortcode attributes, and matching options in the Reviews block's Style panel; the Featured Review block and `[if_review]` take `card_align`.
* Improved: the star and accent settings explain what each colour is for.

= 2.8.0 =
* New: **editable dark colours**. The Dark scheme's card background, border, text and date colours can now be changed and saved, like the light ones. "Light or dark, following the visitor's device" uses both sets.
* Improved: Display Settings shows only the settings that apply. "Match my theme" hides the card colours it takes from your theme, Light and Dark show their own colours, and card styles hide what they don't use (Flat has no border, Minimal no card background or corners).
* New: the **Featured Review** block and `[if_review]` shortcode take a colour scheme, card style and spacing of their own (`scheme`, `card_style`, `density`), like the Reviews block.
* Changed: "Preview on a dark page" is now "Preview in dark mode", and with the device-following scheme it previews the dark colours.

= 2.7.1 =
* Fixed: with "Match my theme", dates, "Read more" and "View on Google" links now meet the 4.5:1 contrast that small text needs on typical light themes (flagged by Google PageSpeed). They are still a little softer than the review text.
* Improved: each "View on Google" link tells screen readers whose review it opens, so the links in a list are no longer identical.

= 2.7.0 =
* New: **"Match my theme" colour scheme**. Reviews take your theme's own text and background colours instead of fixed ones, so they fit any theme and follow its light/dark switch instantly (tested against a Blocksy-style switch). It is the default for new sites; sites updated from earlier versions keep their current look until they choose it.
* New: the colour pickers in Display Settings show your theme's palette as swatches, when the theme has one.
* New: a "Match my theme" style preset, and a "Preview on a dark page" switch on the settings preview.
* Changed: the Dark scheme uses neutral near-black cards instead of blue-grey.

= 2.6.0 =
* New: **style presets and a live preview** at the top of Reviews → Display Settings → Appearance. Pick Classic, Minimal, Outlined, Dark or Compact to fill in the settings, adjust anything, and watch the preview update before you save.
* New: **colour scheme**: light, dark (for dark themes and dark page sections), or match the visitor's device.
* New: **card style**: soft shadow, outlined, flat, or minimal (dividers instead of cards), plus an optional hover lift.
* New: **spacing** (compact, comfortable, spacious) and **text size** (small, default, large).
* New: a separate **star colour**, so stars can be gold while the accent matches your brand. The settings warn when the stars would be hard to see on the card background.
* New: optional **"Imported from Google"** line on reviews synced by the Google import.
* New: `scheme`, `card_style` and `density` shortcode attributes, and a Style panel in the Reviews block, to style one widget differently.
* Improved: grids follow the width they actually have, so a three-column grid in a narrow column or sidebar drops to two or one.

= 2.5.0 =
* Faster with large numbers of reviews. Only the first batch of cards is sent with the page; "Show more" and carousels fetch the next batch when needed. Measured with 5,000 reviews: the default widget went from about 480 ms and 8 MB of HTML to about 10 ms and 36 KB.
* Faster: rebuilding the review cache takes a handful of database queries instead of one per review, the cache is about half the size, several widgets on one page share one load, and the rating badge uses cached totals.
* Fixed: reviews added during a CSV import or Google sync could stay invisible for up to a day if a visitor loaded a page mid-import.
* Fixed: random order with page numbers or "Show more" no longer repeats or skips reviews.
* Google import: the preview handles large profiles (one shared, searchable list for linking reviews by hand instead of a copy in every row; faster matching), and your choices are no longer lost on profiles with more than about 1,000 reviews.
* Featured Review block: the review picker is searchable and lists every review, not only the newest 500, and loads only when the block is used.
* Security: the list of Google locations to choose from is stored encrypted; "Delete all reviews" on uninstall now also removes trashed reviews and review categories; updates only accept a release file named exactly if-reviews.zip.
* Accessibility: the carousel's pause button now shows on phones and touching the carousel stops autoplay; focus outlines use the text colour so they are visible; cards are labelled "Review by …" for screen readers; star ratings stay readable in Windows high-contrast mode; the current page number stays readable on dark accent colours.
* Appearance fixes: reviewer names no longer disappear on dark themes; header text follows the page's text colour; cards no longer lift on hover as if clickable; the page-number list no longer gets its own border; right-to-left languages fill stars and scroll the carousel correctly; reviews print cleanly.
* Compatibility: works on servers without PHP's mbstring extension; the stylesheet no longer loads on pages without reviews on older WordPress versions with classic themes; the rating badge is one translatable sentence.

= 2.4.5 =
* Security: the block editor's review picker now lists only reviews shown on the site for Authors and Contributors. Hidden reviews appear only for Editors and Administrators, who can manage reviews anyway.
* Security: updates now come only from the `if-reviews.zip` attached to a published GitHub release. The update checker no longer falls back to a tag's or the main branch's source code.
* Improved: saving an unrelated Google import setting no longer clears credentials that cannot be read at that moment (for example while security keys are being changed). They become usable again as soon as the right key is back.
* Improved: after an update, credentials saved by older versions are encrypted on the next page load of any kind, not only the next visit to wp-admin.
* Improved: if Google cannot be reached when you disconnect, the page says so and links to where you can remove the app yourself.

= 2.4.4 =
* Security: encryption now fails closed. If the server cannot encrypt, the plugin stores nothing private instead of storing it in plain text.
* Security: connecting to Google is turned off on sites whose wp-config.php has no security keys of its own, because the encryption key would then sit in the database beside the data. The Google import page explains how to add keys; an existing connection keeps syncing meanwhile.
* Improved: when you add security keys or a dedicated `IF_REVIEWS_ENCRYPTION_KEY`, saved credentials move to the new key automatically, with no need to connect again.
* Improved: reviews are cached between page views and the cache is cleared whenever a review, its details or its categories change, so pages stay fast on sites with thousands of reviews.
* Improved: in the Google import preview, an unrecognised choice falls back to the suggested action.
* Development: a regression test suite (`tests/run.sh`) runs the plugin in a throwaway WordPress with Google's API mocked, and runs on every push.

= 2.4.3 =
* Security: anything the plugin stores that is not shown publicly is now encrypted. The Google Client ID, Client Secret, connection tokens and account identifiers are sealed with libsodium using a key from your wp-config.php, so a copy of the database alone, such as a leaked backup or a staging site, cannot reveal them. Existing values are encrypted automatically the next time you open an admin page.
* New: optional wp-config.php constants. `IF_REVIEWS_GOOGLE_CLIENT_ID` and `IF_REVIEWS_GOOGLE_CLIENT_SECRET` keep the credentials out of the database entirely, and `IF_REVIEWS_ENCRYPTION_KEY` sets a dedicated encryption key.
* New: the Google import page warns if the server cannot encrypt, or if wp-config.php has no security keys of its own. If the keys change, it asks you to enter the Client Secret and connect again.
* Docs: the setup guide recommends connecting as a Manager of the profile rather than its Owner, keeping the Cloud project private, and checking connected apps from time to time.
* Release pipeline: GitHub Actions are pinned to exact commits.

= 2.4.2 =
* Security: CSV export could be tricked by review text containing a backslash and quote into placing a live spreadsheet formula in the file. Fixed for export and import.
* Security: only Editors and Administrators can now add or edit reviews. Previously Authors and Contributors could too, which let them change the rating shown on the site.
* Security: the Google Client Secret is no longer sent back to the settings page (leave the field blank to keep the saved one), the sign-in callback checks its security token before anything else, and admin notices are shown as plain text.
* Hardening: disconnecting sends the token to Google in the request body, deleting the plugin also revokes the Google connection and clears temporary data, and backslashes in review text are no longer stripped when saving.
* New: a Reconnect button on the Google import page when Google stops accepting the connection. Reconnecting keeps your location, settings and sync history.
* Docs: the readme and in-app help were corrected where they no longer matched the plugin, and shortened throughout.

= 2.4.1 =
* Fixed: in the Google import preview, a Google review the matcher did not pair with an existing review could only be imported or skipped. The Action menu now also lists every other unlinked Google review on the site, so you can link any of them by hand.
* Improved: rating-only reviews with the same reviewer name and rating are now offered as a possible match even when their dates are far apart or the site's copy has no date.

= 2.4.0 =
* New: **Google Business Profile import** (Reviews → Google import). Connect your own, Google-approved Cloud project with OAuth and the plugin reads every review of one location through the Business Profile API. The first sync is a preview in which reviews you had already entered by hand are matched by reviewer name, rating and text and linked instead of duplicated, with each match yours to confirm or change. Later syncs, on demand or once a day, update edited reviews, import new ones and mark reviews that have gone from Google as "No longer on Google" without deleting them. Hidden, pinned and category settings are never overwritten. Off until you connect it; the plugin still makes no request to Google otherwise.
* Docs: the readme now explains that the plugin deliberately emits no review schema, and why.

= 2.3.1 =
* Improved: avatar colours in Display Settings are now a list of swatches with a colour picker, an "Add colour" button and a remove link per colour, instead of a comma-separated text field. Saved data is unchanged.
* Improved: neighbouring avatars no longer share a colour. Each reviewer still takes their colour from their name; where that would match one of the cards immediately before it (one row's worth in a grid), the next colour in the palette is used for that card.

= 2.3.0 =
* New: **review categories**. Tag reviews by service or product under Reviews → Categories, then show a subset with `category="slug"` on the shortcode or block. The header describes that subset. Categories have an admin filter, a list column and a CSV column.
* New: **Featured Review** block and `[if_review id="42"]` shortcode: one review on its own as a highlighted quote.
* New: **Rating Badge** block and `[if_reviews_rating]` shortcode: a compact "★★★★★ 4.8 from 120 reviews" badge for headers, footers and calls to action, with optional source and category filters.
* New: **numbered pagination** with `paginate="12"` (and the block's "Reviews per page"), as an alternative to the "Show more" button for large sets.
* New: **pinned reviews**. Tick "Pin to the top" on a review (or use the bulk action) to keep it first whatever the sort order.
* New: **carousel autoplay** (Display Settings or `autoplay="6"`), with a pause button, pausing on hover and focus, and disabled for visitors who prefer reduced motion.
* Changed: avatar colours are now chosen from the reviewer's name, so the same person gets the same colour everywhere, including after "Show more" and in the featured block.
* Added a plugin icon and banner, shown on update notices and in the "View details" window from this version onwards, and the plugin's own mark in the admin menu.

= 2.2.0 =
* New: **"Leave us a review" buttons**. Display Settings has a new section with one row per platform (Google, Facebook, Trustpilot, Yelp, ProductReview.com.au, Other): paste your review-page link, optionally change the button text, and the buttons appear under the widget. Off by default. Each row explains where to find that platform's direct review link.
* New: `[if_reviews_buttons]` shortcode to place the buttons on their own, plus a `buttons="yes|no"` attribute and a block option to override per instance.
* Changed: renamed to **WP Reviews**. Only the display name changes: the plugin folder (`if-reviews`), the `[if_reviews]` shortcode, the block, the settings and all stored reviews are untouched, and updates continue as before.

= 2.1.0 =
* New: **CSV import and export** under Reviews → Import / Export, with a downloadable template. Ratings such as 4/5 or 8/10 are converted to stars, platform names are matched to sources, common date formats are accepted, and rows matching an existing review are skipped.
* New: a **Reviews block** for the block editor with a live preview and every display option in the sidebar. Options left at "Default" follow Display Settings.
* New: optional **link to the original review** per review, shown as "View on Google" (or the relevant platform) on the card. Can be switched off in Display Settings.
* New: **"Read more"** for long reviews. Set a character length in Display Settings; longer reviews are cut at a word boundary with a button to expand.
* New: opt-in **automatic hiding of low ratings** (Display Settings → "Automatically hide low ratings"). Off by default. Hidden reviews still count toward the header's average and count, and are marked "Auto-hidden" in the Reviews list and on their edit screen.
* Improved: styles load in the head on pages that contain the block, not only the shortcode.

= 2.0.0 =
* New: per-review **Source** (Google, Facebook, Trustpilot, Yelp, ProductReview.com.au, Direct, Other with a custom label), shown as a badge on each card. Developers can add sources with the `if_reviews_sources` filter.
* New: the summary header describes the reviews honestly. It names a platform only when every review came from it, and lists the mix otherwise. The hardcoded Google logo and "Google Reviews" text have been removed.
* New: fractional star fill in the header (4.8 shows 96% of the stars coloured) instead of five fixed stars.
* New: **list** and **carousel** layouts alongside the grid, a `columns` setting (1 to 4), a `limit` with a "Show more" button, sort orders (newest, oldest, highest, random) and a `source` filter, all available as settings defaults and shortcode attributes.
* New: optional custom header title (setting and `title` attribute) and a toggle for source icons.
* New: Reviews list columns for reviewer, rating, source, review date and visibility; sortable rating and date; a source filter; bulk actions to set the source or show/hide many reviews at once.
* New: the review title defaults to the reviewer name when left blank.
* New: automatic updates from GitHub releases via the bundled Plugin Update Checker library (MIT).
* New: uninstall routine. Settings are removed; reviews are removed only if you opt in under Display Settings → Data.
* Improved: styles and script now also load when the shortcode is placed in a widget or template, not only in post content.
* Improved: all strings are translatable (text domain `if-reviews`), and the widget is more accessible (star ratings and badges have text equivalents; carousel and "Show more" are keyboard operable).
* Improved: dates are formatted with the site's timezone and locale.
* Fixed: the readme previously said hidden reviews were excluded from the average. They never were, and still are not; the documentation now matches the behaviour.
* Requires WordPress 6.3 or later.

= 1.1.0 =
* Added a Display Settings screen (Reviews → Display Settings) for accent colour, card background, border colour, corner radius, text colours and avatar colours.
* Avatar colour cycling is generated from the configured palette instead of a fixed set of four.
* Avatar text colour (light/dark) is calculated automatically for contrast.
* Rebranded as IF Reviews as a standalone, portable plugin.

= 1.0.0 =
* Initial release: Reviews custom post type, admin meta box, automatic initials and the `[if_reviews]` shortcode.

== Upgrade Notice ==

= 4.0.2 =
Tested with WordPress 7.2; updates the GitHub version's update checker.

= 4.0.1 =
Restores the daily Google sync if deactivating the plugin removed it.

= 4.0.0 =
Renamed to Wholefeed Customer Reviews. Your reviews, settings and Google connection move across automatically and existing shortcodes and blocks keep working. Back up your database first.

= 3.0.2 =
Fixes "Link to another Google review" blocking Apply in the Google import preview.

= 3.0.1 =
Makes it clear in the settings that "Show more" stays on with "Highest rating first".

= 3.0.0 =
Reviews can no longer be hidden for their rating. The automatic low-rating filter is removed (those reviews show again), hiding needs a moderation reason, and visitors are told when reviews are not shown. Reviews you hid before are marked "Reason needed" on the Reviews list.

= 2.9.3 =
Fixes Google reviews occasionally being imported twice when a sync and Apply overlapped.

= 2.9.2 =
WP Reviews is now called Candid Reviews. Nothing else changes: your reviews, settings, shortcodes and blocks carry over.

= 2.9.1 =
Accessibility and modern-browser fixes, plus hardening of how Google credentials are handled. No settings change.

= 2.9.0 =
Dark star and accent colours, summary above, below or beside the reviews, alignment and avatar options. Your site looks the same after updating.

= 2.8.0 =
Dark colours you can edit, a settings screen that shows only what applies, and style options for the Featured Review block. Your site looks the same after updating.

= 2.7.1 =
Accessibility fixes: clearer dates and links with "Match my theme", and review links that name the reviewer for screen readers.

= 2.7.0 =
Adds a "Match my theme" colour scheme that follows your theme's colours and dark mode. Your current look is kept until you choose it.

= 2.6.0 =
Style presets with a live preview, dark mode, card styles, spacing and text size options. Your settings are kept; the one automatic change is that grids now choose their number of columns from the space they have rather than the screen width.

= 2.5.0 =
Much faster on sites with many reviews, plus accessibility and appearance fixes. Recommended.

= 2.4.5 =
Small security hardening for the block editor, updates and stored Google credentials. Recommended.

= 2.4.4 =
Hardens how Google credentials are stored and speeds up pages on sites with many reviews. No action needed on most sites.

= 2.4.3 =
Encrypts stored Google credentials and tokens. No action needed; existing values are encrypted automatically.

= 2.4.2 =
Security fixes for CSV export and review permissions, plus a Reconnect button for the Google import. Recommended for all sites.

= 2.4.1 =
Lets you link any existing Google review by hand in the Google import preview.

= 2.4.0 =
Adds an optional Google Business Profile import using your own Google Cloud project. Nothing changes unless you connect it.

= 2.3.1 =
Colour-picker swatches for avatar colours and no more matching avatars side by side. A few avatars may shift to a neighbouring colour once.

= 2.3.0 =
Adds review categories, a Featured Review block, a Rating Badge block, numbered pagination, pinned reviews, carousel autoplay and a plugin icon. Avatar colours now follow the reviewer's name, so some avatars may change colour once. Everything else carries over.

= 2.2.0 =
The plugin is now called WP Reviews, and can show "Leave us a review" buttons (off until you add links in Display Settings). Your reviews, settings, shortcodes and blocks carry over.

= 2.1.0 =
Adds CSV import/export, a block, review links, "Read more" and an optional minimum-rating filter. All off or neutral by default; nothing changes on your site until you use them.

= 2.0.0 =
The header says "Google Reviews" only when every review is marked as Google. After updating, select your reviews and use the bulk action "Set source: Google" (or the right platform). Everything else carries over.
