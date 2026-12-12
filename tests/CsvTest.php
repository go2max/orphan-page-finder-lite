<?php
/**
 * Tests for the CSV export row sanitiser.
 *
 * @package OrphanPageFinder
 */

use PHPUnit\Framework\TestCase;

final class CsvTest extends TestCase {

	public function test_plain_values_are_unchanged() {
		$this->assertSame(
			array( '12', 'About us', 'https://example.com/about/', '2026-01-02 03:04:05' ),
			OPF_Core::csv_row( array( 12, 'About us', 'https://example.com/about/', '2026-01-02 03:04:05' ) )
		);
	}

	/** Regression: a page titled "=HYPERLINK(...)" was exported as a live spreadsheet formula. */
	public function test_formula_like_cells_are_neutralised() {
		$row = OPF_Core::csv_row( array( '=HYPERLINK("http://evil")', '+1', '-2', '@SUM(A1)', "\tx", '' ) );
		$this->assertSame( array( "'=HYPERLINK(\"http://evil\")", "'+1", "'-2", "'@SUM(A1)", "'\tx", '' ), $row );
	}
}
