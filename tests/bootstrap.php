<?php
/**
 * PHPUnit bootstrap - no WordPress install required. Stubs just the WP
 * functions the pure-PHP helpers use, so the link-matching and CSV logic
 * can be tested in isolation.
 *
 * @package OrphanPageFinder
 */

define( 'OPF_TESTING', true );

if ( file_exists( dirname( __DIR__ ) . '/vendor/autoload.php' ) ) {
	require_once dirname( __DIR__ ) . '/vendor/autoload.php';
}

if ( ! function_exists( 'untrailingslashit' ) ) {
	function untrailingslashit( $value ) {
		return rtrim( (string) $value, '/\\' );
	}
}

require_once dirname( __DIR__ ) . '/includes/class-opf-links.php';
require_once dirname( __DIR__ ) . '/includes/class-opf-core.php';
