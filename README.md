# Orphan Page Finder

A gentle, read-only WordPress tool that points out **published pages nothing links to**, so you can decide whether they deserve a link, a redirect, or a retirement.

## Why

Over time, sites collect pages that visitors (and search engines) can only reach by typing the exact address. These "orphan" pages are easy to forget. Orphan Page Finder builds a short review list so you can tidy up, on your own schedule.

## Features

- Scans published pages and lists the ones with no detected internal link.
- Looks at links inside your published content and in classic navigation menus.
- Exports the list to CSV.
- Strictly read-only: it never edits, unpublishes or deletes anything.
- Nothing leaves your server. No tracking, no external requests.
- Small and dependency-free.

## Quick start

1. Copy this folder to `wp-content/plugins/orphan-page-finder/` and activate it.
2. Go to **Tools > Orphan Pages**.
3. Click **Scan published pages**.
4. Review the list. Click a title to open it in the editor. Optionally click **Export CSV**.

## Install

See [docs/INSTALLATION.md](docs/INSTALLATION.md). Requires WordPress 6.2+ and PHP 7.4+.

## Usage walkthrough

After a scan you see "N review candidates" and a table of Page, URL and Modified GMT. For each page, ask yourself: should something link here? If yes, add a link from a relevant page or menu. If it is outdated, consider a redirect or unpublishing it (by hand, after checking). Details: [docs/USER_GUIDE.md](docs/USER_GUIDE.md).

## How it works

1. Fetches up to 100 published pages (the pages to check).
2. Reads the content of up to 500 published items of public post types and collects every internal link path.
3. Adds the links from all classic navigation menus.
4. Reports pages whose path is not in that set (the front page is always skipped).

The result is cached for one hour in a per-user transient. More in [docs/HOW_IT_WORKS.md](docs/HOW_IT_WORKS.md).

## Privacy and safety

- **Reads:** published pages and other public content, classic menus, the front page setting.
- **Writes:** only a temporary (one hour) cached scan result per user, stored as a transient.
- **Never:** modifies content, contacts external servers, or collects analytics.
- Only users who can `manage_options` (administrators) can scan or export, and every action is nonce-protected.
- Deleting the plugin removes its transients.

## Limitations

- It is a heuristic. Links created at render time (page builders, widgets, JavaScript menus, block-theme navigation) may not be seen, so some results are false positives. Always review manually.
- Each scan checks at most 100 published pages and reads links from at most 500 published items (a safety cap to keep scans light). On larger sites, later pages are not checked.
- Only the `page` post type is checked; links in custom fields or excerpts are not read.

## FAQ

See [docs/FAQ.md](docs/FAQ.md).

## Running the tests

```bash
php tests/run.php
```

No WordPress install or Composer is needed. A `phpunit.xml.dist` is included if you prefer PHPUnit.

## Contributing

See [docs/CONTRIBUTING.md](docs/CONTRIBUTING.md).

Want to try it on a real site first? Follow the hands-on checklist in [docs/TESTING.md](docs/TESTING.md).

## About / Built with AI

This plugin was designed and written by **Maxxed AI**. The code is AI-generated and was directed and reviewed by humans. It is small and has a few automated tests, but please be honest with yourself: read the code and try it on a staging site before using it on production.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
