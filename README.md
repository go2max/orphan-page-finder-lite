# Orphan Page Finder

[![CI](https://github.com/go2max/orphan-page-finder-lite/actions/workflows/ci.yml/badge.svg)](https://github.com/go2max/orphan-page-finder-lite/actions/workflows/ci.yml)
[![License: GPL v2+](https://img.shields.io/badge/license-GPL--2.0--or--later-blue.svg)](LICENSE)
[![PHP 7.4+](https://img.shields.io/badge/php-7.4%2B-777bb4.svg)](https://www.php.net/)

**A read-only WordPress tool that lists published pages nothing links to**, so you can decide whether each one needs a link, a redirect, or retiring. Visitors and search engines can only reach these "orphan" pages by typing the exact address.

![Scan results: six orphan pages found on a demo site, with an Export CSV button](assets/screenshots/scan-results.png)

<sub>Real screenshot: WordPress 7.2 on PHP 8.3 (WordPress Playground), demo site with 14 published pages. The six listed pages have no links from content or the main menu.</sub>

## Features

- Lists published pages that no post, page or classic navigation menu links to.
- Matches links sensibly: relative or absolute, `http`/`https`, `www.` or not, trailing slashes, `#anchors`, percent-encoded slugs, and plain `?page_id=N` links.
- One-click CSV export (safe to open in Excel or LibreOffice).
- Strictly read-only: it never edits, unpublishes or deletes anything.
- No tracking and no external requests; no dependencies at runtime.
- Administrators only; every action is nonce-protected.

## Install

**From a ZIP (recommended)**

1. Download the [latest code as a ZIP](https://github.com/go2max/orphan-page-finder-lite/archive/refs/heads/main.zip).
2. In WordPress go to **Plugins > Add New > Upload Plugin**, choose the ZIP, install and activate.

**From source**

```bash
cd wp-content/plugins
git clone https://github.com/go2max/orphan-page-finder-lite.git orphan-page-finder
```

Then activate **Orphan Page Finder** under **Plugins**. To build a clean release ZIP from a clone (tests and docs excluded): `git archive --prefix=orphan-page-finder/ -o orphan-page-finder.zip HEAD`.

More detail: [docs/INSTALLATION.md](docs/INSTALLATION.md).

## Usage

1. Go to **Tools > Orphan Pages** and click **Scan published pages**.
2. Review the list. Click a title to open it in the editor.
3. For each page, decide: link to it from a relevant page or menu, redirect it, or unpublish it by hand.
4. Optionally click **Export CSV** to share the list. Results are cached for one hour, per user.

How the scan works and what it can't see: [docs/HOW_IT_WORKS.md](docs/HOW_IT_WORKS.md). Step-by-step guide: [docs/USER_GUIDE.md](docs/USER_GUIDE.md).

<details>
<summary>Settings &amp; About screen</summary>

![Settings and About screen showing version and scan limit](assets/screenshots/settings-about.png)

</details>

## FAQ

**Does it change or delete my pages?** No. The only thing it stores is a temporary (one hour) scan result per user.

**Why is a page I know is linked showing up?** Only links stored in post content and classic menus are read. Links added at render time (page builders, widgets, block-theme navigation, JavaScript menus) are not seen, so treat results as candidates to review.

**How many pages does it check?** Up to 100 published pages per scan, reading links from up to 500 published items. The results screen tells you when a cap was reached.

**What happens on uninstall?** Its cached scan results are removed. Nothing else is stored.

More: [docs/FAQ.md](docs/FAQ.md).

## Requirements

- WordPress 6.2 or newer
- PHP 7.4 or newer (CI runs on 7.4, 8.1 and 8.3)

## Development

```bash
composer install
vendor/bin/phpunit
composer lint        # php -l on every PHP file
```

The unit tests need no WordPress install. For a hands-on check on a real site, use [docs/TESTING.md](docs/TESTING.md).

## Contributing

Issues and pull requests are welcome. Keep the plugin read-only and free of external requests, and add a test with every fix. See [docs/CONTRIBUTING.md](docs/CONTRIBUTING.md).

The code is AI-generated and human-reviewed; try it on a staging site before production.

## License

[GPL-2.0-or-later](LICENSE).
