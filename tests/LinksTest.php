<?php
/**
 * Tests for OPF_Links.
 *
 * @package OrphanPageFinder
 */

use PHPUnit\Framework\TestCase;

final class LinksTest extends TestCase {

	public function test_extracts_internal_relative_link() {
		$this->assertSame( array( '/about' ), OPF_Links::paths( '<a href="/about/">About</a>', 'example.com' ) );
	}

	public function test_extracts_internal_absolute_link_matching_home_host() {
		$this->assertSame( array( '/team' ), OPF_Links::paths( '<a href="https://example.com/team">Team</a>', 'example.com' ) );
	}

	public function test_single_quoted_and_extra_attributes() {
		$html = "<a class='btn' data-x=\"1\" href='/contact/'>Contact</a>";
		$this->assertSame( array( '/contact' ), OPF_Links::paths( $html, 'example.com' ) );
	}

	public function test_ignores_external_host_links() {
		$this->assertSame( array(), OPF_Links::paths( '<a href="https://other.com/page">Other</a>', 'example.com' ) );
	}

	public function test_dedupes_and_lowercases_paths() {
		$html = '<a href="/About/">A</a><a href="/about">B</a>';
		$this->assertSame( array( '/about' ), OPF_Links::paths( $html, 'example.com' ) );
	}

	public function test_root_path_normalizes_to_slash() {
		$this->assertSame( array( '/' ), OPF_Links::paths( '<a href="/">Home</a>', 'example.com' ) );
	}

	public function test_ignores_unparsable_href() {
		$this->assertSame( array(), OPF_Links::paths( '<a href="http:///bad">Bad</a>', 'example.com' ) );
	}

	public function test_empty_html_returns_empty_array() {
		$this->assertSame( array(), OPF_Links::paths( '', 'example.com' ) );
	}

	/** Regression: www. and bare host are the same site. */
	public function test_www_and_bare_host_match() {
		$this->assertSame( array( '/pricing' ), OPF_Links::paths( '<a href="https://www.example.com/pricing/">P</a>', 'example.com' ) );
		$this->assertSame( array( '/pricing' ), OPF_Links::paths( '<a href="https://example.com/pricing/">P</a>', 'www.example.com' ) );
	}

	public function test_protocol_relative_and_http_links() {
		$html = '<a href="//example.com/a">A</a><a href="http://EXAMPLE.com/b">B</a>';
		$this->assertSame( array( '/a', '/b' ), OPF_Links::paths( $html, 'example.com' ) );
	}

	/** Regression: mailto:/tel:/javascript: used to become fake paths like "/hi@example.com". */
	public function test_ignores_non_web_schemes() {
		$html = '<a href="mailto:hi@example.com">M</a><a href="tel:+15551234">T</a><a href="javascript:void(0)">J</a>';
		$this->assertSame( array(), OPF_Links::paths( $html, 'example.com' ) );
	}

	/** Regression: a bare "#top" used to mark the home page as linked. */
	public function test_ignores_bare_fragment_links() {
		$this->assertSame( array(), OPF_Links::paths( '<a href="#top">Top</a>', 'example.com' ) );
	}

	public function test_fragment_and_unrelated_query_are_dropped() {
		$html = '<a href="/faq/#shipping">F</a><a href="/faq?utm_source=x">G</a>';
		$this->assertSame( array( '/faq' ), OPF_Links::paths( $html, 'example.com' ) );
	}

	public function test_html_entities_in_href_are_decoded() {
		$this->assertSame( array( '/?page_id=7' ), OPF_Links::paths( '<a href="/?foo=1&amp;page_id=7">X</a>', 'example.com' ) );
	}

	/** Regression: with plain permalinks every page used to collapse to "/". */
	public function test_plain_permalinks_keep_page_identity() {
		$this->assertSame( '/?page_id=12', OPF_Links::key( 'https://example.com/?page_id=12', 'example.com' ) );
		$this->assertNotSame(
			OPF_Links::key( 'https://example.com/?page_id=12', 'example.com' ),
			OPF_Links::key( 'https://example.com/?page_id=13', 'example.com' )
		);
		$this->assertSame( '/?p=5', OPF_Links::key( '/?p=5', 'example.com' ) );
	}

	/** Regression: non-ASCII slugs are percent-encoded in permalinks but often typed raw in links. */
	public function test_percent_encoding_is_normalised() {
		$encoded = OPF_Links::key( 'https://example.com/%C3%BCber-uns/', 'example.com' );
		$raw     = OPF_Links::key( '/über-uns', 'example.com' );
		$this->assertSame( $encoded, $raw );
	}

	public function test_subdirectory_install_keeps_prefix() {
		$this->assertSame( '/blog/about', OPF_Links::key( 'https://example.com/blog/about/', 'example.com' ) );
	}

	public function test_any_linked() {
		$linked = array( '/about' => true );
		$this->assertTrue( OPF_Links::any_linked( array( '/about', null ), $linked ) );
		$this->assertTrue( OPF_Links::any_linked( array( null, '/about' ), $linked ) );
		$this->assertFalse( OPF_Links::any_linked( array( '/team', null ), $linked ) );
		$this->assertFalse( OPF_Links::any_linked( array(), $linked ) );
	}
}
