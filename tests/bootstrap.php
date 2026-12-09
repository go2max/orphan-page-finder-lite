<?php
/**
 * Minimal test bootstrap - no WordPress install required. Stubs just the
 * WP functions used by OPF_Links so the pure-PHP parsing logic can be
 * exercised in isolation.
 */

define( 'OPF_TESTING', true );

if ( ! function_exists( 'untrailingslashit' ) ) {
	function untrailingslashit( $string ) {
		return rtrim( (string) $string, '/\\' );
	}
}

require_once __DIR__ . '/../includes/class-opf-links.php';
