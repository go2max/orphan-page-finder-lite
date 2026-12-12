<?php
/**
 * Plugin Name: Orphan Page Finder
 * Description: Identify published pages with no detected internal content or menu links.
 * Version: 1.1.1
 * Author: Maxxed AI
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Text Domain: orphan-page-finder
 *
 * Orphan Page Finder is a read-only tool. It looks through your published
 * content and classic menus, then lists pages that nothing seems to link to,
 * so a human can decide what to do with them. It never changes your content.
 *
 * @package OrphanPageFinder
 */

// Stop direct access: this file should only ever run inside WordPress.
if ( ! defined( 'ABSPATH' ) ) { exit; }

// Plugin version. Also used as the stylesheet cache-busting version.
define( 'OPF_VERSION', '1.1.1' );

// Filesystem path and URL of the plugin folder (both end with a slash).
define( 'OPF_DIR', plugin_dir_path( __FILE__ ) );
define( 'OPF_URL', plugin_dir_url( __FILE__ ) );

require_once OPF_DIR . 'includes/class-opf-links.php';
require_once OPF_DIR . 'includes/class-opf-core.php';

// Start the plugin. 'page_limit' is a safety cap on how many published pages
// one scan will examine, which keeps scans quick and gentle on large sites.
OPF_Core::boot(
	array(
		'version'    => OPF_VERSION,
		'page_limit' => 100,
		'basename'   => plugin_basename( __FILE__ ),
	)
);
