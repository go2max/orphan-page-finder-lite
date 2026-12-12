<?php
/**
 * Link extraction helper.
 *
 * @package OrphanPageFinder
 */

// Allow the test suite (OPF_TESTING) to load this file without WordPress.
if ( ! defined( 'ABSPATH' ) && ! defined( 'OPF_TESTING' ) ) { exit; }

/**
 * Extracts internal link keys from HTML content and URLs.
 *
 * A "key" is a normalised form of an internal address: lowercase,
 * URL-decoded, no trailing slash ("/" for the site root). Both the links
 * found in content and each page's own permalink are turned into keys the
 * same way, so "/About/", "/about" and "https://www.example.com/about"
 * all match the same page.
 *
 * Sites on plain permalinks address pages as "/?page_id=123", so when a
 * URL carries a page_id, p or pagename query argument it is appended to
 * the key (e.g. "/?page_id=123"); any other query string is ignored.
 */
final class OPF_Links {

	/**
	 * Return the unique, normalised internal keys linked from some HTML.
	 *
	 * @param string $html      HTML to search (usually a post's content).
	 * @param string $home_host This site's host name, e.g. "example.com".
	 *                          Links to any other host are ignored.
	 * @return string[] List of keys such as "/about" ("/" for the home page).
	 */
	public static function paths( $html, $home_host ) {
		$paths = array();

		// Find every <a ... href="..."> (single or double quotes). We use a
		// simple pattern rather than a full HTML parser to keep things fast.
		if ( preg_match_all( '/<a\b[^>]*\bhref\s*=\s*([\"\'])(.*?)\1/is', (string) $html, $m ) ) {
			foreach ( $m[2] as $href ) {
				$key = self::key( $href, $home_host );
				if ( null !== $key ) {
					$paths[] = $key;
				}
			}
		}

		return array_values( array_unique( $paths ) );
	}

	/**
	 * Turn one URL into a normalised internal key.
	 *
	 * @param string $url       Absolute, protocol-relative or root-relative URL.
	 * @param string $home_host This site's host name.
	 * @return string|null The key, or null when the URL is not an internal
	 *                     page link (another host, mailto:, tel:, a bare
	 *                     #fragment, or something PHP cannot parse).
	 */
	public static function key( $url, $home_host ) {
		// Decode things like &amp; before parsing the address.
		$url = trim( html_entity_decode( (string) $url, ENT_QUOTES, 'UTF-8' ) );

		// A bare "#section" or "?x" link points at the current page, not
		// at some other page, so it cannot make another page "linked".
		if ( '' === $url || '#' === $url[0] ) {
			return null;
		}

		$parts = parse_url( $url );
		if ( false === $parts ) {
			return null;
		}

		// Only web links count: skip mailto:, tel:, javascript: and so on.
		if ( isset( $parts['scheme'] ) && ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) ) {
			return null;
		}

		// Links to a different website cannot make a page here "linked".
		// "www.example.com" and "example.com" are treated as the same site.
		if ( ! empty( $parts['host'] ) && self::host( $parts['host'] ) !== self::host( $home_host ) ) {
			return null;
		}

		// An absolute URL with a scheme but no host (e.g. "http:///bad").
		if ( isset( $parts['scheme'] ) && empty( $parts['host'] ) ) {
			return null;
		}

		// Normalise: always a leading slash, decoded, lowercase, no
		// trailing slash; an empty result means the site root, written "/".
		$path = '/' . ltrim( rawurldecode( $parts['path'] ?? '/' ), '/' );
		$path = untrailingslashit( strtolower( $path ) );
		$key  = '' === $path ? '/' : $path;

		// Plain-permalink addresses such as "/?page_id=12".
		if ( ! empty( $parts['query'] ) ) {
			parse_str( $parts['query'], $query );
			foreach ( array( 'page_id', 'p', 'pagename' ) as $arg ) {
				if ( isset( $query[ $arg ] ) && is_scalar( $query[ $arg ] ) && '' !== (string) $query[ $arg ] ) {
					$key .= '?' . $arg . '=' . strtolower( untrailingslashit( (string) $query[ $arg ] ) );
					break;
				}
			}
		}

		return $key;
	}

	/**
	 * Whether any of a page's keys appears in the set of linked keys.
	 *
	 * @param array $keys   The page's keys (nulls are ignored).
	 * @param array $linked Linked keys, as array( key => true ).
	 * @return bool
	 */
	public static function any_linked( array $keys, array $linked ) {
		foreach ( $keys as $key ) {
			if ( null !== $key && ! empty( $linked[ $key ] ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Lowercase a host name and drop a leading "www.".
	 *
	 * @param string $host Host name.
	 * @return string
	 */
	private static function host( $host ) {
		$host = strtolower( (string) $host );
		return 0 === strpos( $host, 'www.' ) ? substr( $host, 4 ) : $host;
	}
}
