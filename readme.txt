=== Orphan Page Finder ===
Contributors: go2max
Tags: orphan pages, internal links, audit, seo
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Find published pages with no detected content or classic-menu links.

== Description ==
Orphan Page Finder builds a review-only list of published pages that nothing on your site links to, based on published content and classic navigation menus. Theme-generated links and external systems may not be visible, so every candidate needs a manual check.

* Lists published pages no post, page or classic menu links to.
* Matches relative and absolute links, http/https, www and non-www, trailing slashes, anchors, encoded slugs and plain ?page_id=N links.
* CSV export, safe to open in spreadsheet apps.
* Read-only: never edits, unpublishes or deletes anything.
* No external requests and no data collection.

Each scan checks up to 100 published pages and reads links from up to 500 published items.

The code is AI-generated and human-reviewed; please try it on a staging site first.

== Installation ==
1. Upload the plugin to `/wp-content/plugins/`, or use Plugins > Add New > Upload Plugin.
2. Activate the plugin.
3. Go to Tools > Orphan Pages to run a scan.

== Frequently Asked Questions ==
= Does this delete anything? =
No. It only reports candidates for manual review.

= Why is a page I know is linked listed? =
Only links stored in post content and classic menus are read. Page builders, widgets, block-theme navigation and JavaScript menus may not be seen.

= What happens if I uninstall? =
Only the plugin's cached scan results are removed.

== Screenshots ==
1. Scan results listing pages with no detected internal links, with CSV export.
2. Settings & About screen.

== Changelog ==
= 1.1.1 =
* Fix: www/non-www links, plain ?page_id=N permalinks and encoded slugs now match correctly.
* Fix: mailto:, tel:, javascript: and bare #anchor links are ignored.
* Security: CSV export neutralises formula-like cells.
* Results screen shows pages checked and warns when a scan cap is reached.

= 1.1.0 =
* Settings/About screen and Settings link.
* Safe uninstall routine.
* Documentation and tests.

= 1.0.0 =
* Initial release.
