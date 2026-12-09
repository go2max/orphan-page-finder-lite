<?php
require_once __DIR__ . '/bootstrap.php';

/**
 * Lightweight test case for OPF_Links::paths(). Written against a tiny
 * custom assertion runner (see tests/run.php) so it has zero third-party
 * dependencies; if PHPUnit is available in the dev environment this same
 * class of assertions can be ported to it directly.
 */
class OPF_Links_Test {

	public function test_extracts_internal_relative_link() {
		$html = '<a href="/about/">About</a>';
		OPF_Assert::same( array( '/about' ), OPF_Links::paths( $html, 'example.com' ) );
	}

	public function test_extracts_internal_absolute_link_matching_home_host() {
		$html = '<a href="https://example.com/team">Team</a>';
		OPF_Assert::same( array( '/team' ), OPF_Links::paths( $html, 'example.com' ) );
	}

	public function test_ignores_external_host_links() {
		$html = '<a href="https://other.com/page">Other</a>';
		OPF_Assert::same( array(), OPF_Links::paths( $html, 'example.com' ) );
	}

	public function test_dedupes_and_lowercases_paths() {
		$html = '<a href="/About/">A</a><a href="/about">B</a>';
		OPF_Assert::same( array( '/about' ), OPF_Links::paths( $html, 'example.com' ) );
	}

	public function test_root_path_normalizes_to_slash() {
		$html = '<a href="/">Home</a>';
		OPF_Assert::same( array( '/' ), OPF_Links::paths( $html, 'example.com' ) );
	}

	public function test_ignores_unparsable_href() {
		$html = '<a href="http:///bad">Bad</a>';
		OPF_Assert::same( array(), OPF_Links::paths( $html, 'example.com' ) );
	}

	public function test_empty_html_returns_empty_array() {
		OPF_Assert::same( array(), OPF_Links::paths( '', 'example.com' ) );
	}
}
