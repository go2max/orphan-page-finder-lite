# Installation

## Requirements
- WordPress 6.2 or newer
- PHP 7.4 or newer

## Manual install
1. Download or clone this repository.
2. Copy the folder into `wp-content/plugins/`, for example `wp-content/plugins/orphan-page-finder/orphan-page-finder.php`.
3. In WordPress, open **Plugins** and activate **Orphan Page Finder**.

## ZIP install
Upload the GitHub "Download ZIP" file, or build a clean one from a clone with `git archive --prefix=orphan-page-finder/ -o orphan-page-finder.zip HEAD`, then use **Plugins > Add New > Upload Plugin**.

## First run
Open **Tools > Orphan Pages** and press **Scan published pages**.

## Uninstall
Deactivate, then Delete the plugin. Only the plugin's cached scan results (transients) are removed. Your content is never touched.
