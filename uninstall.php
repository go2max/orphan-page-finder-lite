<?php
/**
 * Uninstall handler for Orphan Page Finder.
 *
 * Only runs when WordPress deletes the plugin via the admin "Delete" action
 * (never on deactivate). It removes only this plugin's own transients and
 * never touches pages, posts, menus, or any other site content.
 *
 * @package OrphanPageFinder
 */

// Safety check: only run when WordPress itself is uninstalling the plugin.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

// Remove this plugin's per-user scan-result transients (own data only).
// Transients live in the options table as "_transient_<name>" plus a
// matching "_transient_timeout_<name>" row that stores the expiry time.
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_opf\_results\_%' OR option_name LIKE '\_transient\_timeout\_opf\_results\_%'" );
