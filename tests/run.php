<?php
/**
 * Minimal dependency-free test runner: `php tests/run.php`.
 *
 * A tiny plain-PHP pattern (discovers test_* methods automatically) with no
 * third-party dependencies. A phpunit.xml.dist is
 * also provided so PHPUnit can run these same assertions if/when it is
 * available in the dev environment.
 */

class OPF_Assert {
	public static $failures = 0;
	public static $passed   = 0;

	public static function same( $expected, $actual, $message = '' ) {
		if ( $expected === $actual ) {
			self::$passed++;
			return;
		}
		self::$failures++;
		fwrite( STDERR, "FAIL: $message\n  expected: " . var_export( $expected, true ) . "\n  actual:   " . var_export( $actual, true ) . "\n" );
	}
}

require __DIR__ . '/test-opf-links.php';

$classes = array( 'OPF_Links_Test' );
foreach ( $classes as $class_name ) {
	$instance = new $class_name();
	foreach ( get_class_methods( $instance ) as $method ) {
		if ( 0 === strpos( $method, 'test_' ) ) {
			$before = OPF_Assert::$failures;
			$instance->$method();
			$status = OPF_Assert::$failures > $before ? 'FAIL' : 'ok';
			echo "  [$status] $class_name::$method\n";
		}
	}
}

printf( "\n%d passed, %d failed\n", OPF_Assert::$passed, OPF_Assert::$failures );
exit( OPF_Assert::$failures > 0 ? 1 : 0 );
