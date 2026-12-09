<?php
/**
 * Link extraction helper.
 *
 * @package OrphanPageFinder
 */

// Allow the test suite (OPF_TESTING) to load this file without WordPress.
if ( ! defined( 'ABSPATH' ) && ! defined( 'OPF_TESTING' ) ) { exit; }

/**
 * Extracts internal link paths from HTML content.
 *
 * Given a chunk of HTML (for example a post's content) it finds every
 * <a href="..."> link that points at this same website and returns the
 * link's path in a normalised form (lowercase, no trailing slash), so that
 * "/About/" and "/about" are treated as the same page.
 */
final class OPF_Links {

	/**
	 * Return the unique, normalised internal paths linked from some HTML.
	 *
	 * @param string $html      HTML to search (usually a post's content).
	 * @param string $home_host This site's host name, e.g. "example.com".
	 *                          Links to any other host are ignored.
	 * @return string[] List of paths such as "/about" ("/" for the home page).
	 */
	public static function paths( $html, $home_host ) {
		$paths = array();

		// Find every <a ... href="..."> (single or double quotes). We use a
		// simple pattern rather than a full HTML parser to keep things fast.
		if ( preg_match_all( '/<a\b[^>]*\bhref\s*=\s*([\"\'])(.*?)\1/is', (string) $html, $m ) ) {
			foreach ( $m[2] as $href ) {
				// Decode things like &amp; before parsing the address.
				$parts = parse_url( html_entity_decode( $href, ENT_QUOTES, 'UTF-8' ) );

				// Skip addresses PHP cannot parse, and links that point to a
				// different website (they cannot make a page here "linked").
				if ( false === $parts || ! empty( $parts['host'] ) && strtolower( $parts['host'] ) !== strtolower( $home_host ) ) {
					continue;
				}

				// Normalise: always a leading slash, lowercase, no trailing
				// slash; an empty result means the site root, written "/".
				$path    = '/' . ltrim( $parts['path'] ?? '/', '/' );
				$paths[] = untrailingslashit( strtolower( $path ) ) ?: '/';
			}
		}

		return array_values( array_unique( $paths ) );
	}
}
