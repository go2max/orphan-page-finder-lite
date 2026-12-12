<?php
/**
 * Core scan / render logic.
 *
 * @package OrphanPageFinder
 */

// Allow the test suite (OPF_TESTING) to load this file without WordPress.
if ( ! defined( 'ABSPATH' ) && ! defined( 'OPF_TESTING' ) ) { exit; }

/**
 * Registers the admin screens, runs the scan and builds the CSV export.
 *
 * The main plugin file calls OPF_Core::boot() once with a small settings
 * array (version, page scan cap, plugin basename).
 */
final class OPF_Core {

	/** Slug used for the admin page URL (tools.php?page=orphan-page-finder). */
	const PAGE = 'orphan-page-finder';

	/** @var array Configuration set by boot(). */
	private static $cfg = array();

	/**
	 * Hook everything into WordPress.
	 *
	 * @param array $cfg Keys: version, page_limit, basename.
	 */
	public static function boot( array $cfg ) {
		self::$cfg = wp_parse_args(
			$cfg,
			array(
				'version'    => '1.1.1',
				'page_limit' => 100,
				'basename'   => '',
			)
		);

		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );

		// admin-post.php handlers: the scan and export buttons post here.
		add_action( 'admin_post_opf_scan', array( __CLASS__, 'scan' ) );
		add_action( 'admin_post_opf_export', array( __CLASS__, 'export' ) );

		if ( ! empty( self::$cfg['basename'] ) ) {
			add_filter( 'plugin_action_links_' . self::$cfg['basename'], array( __CLASS__, 'action_links' ) );
		}
	}

	/** Add the two pages under the Tools menu. */
	public static function menu() {
		add_management_page( 'Orphan Page Finder', 'Orphan Pages', 'manage_options', self::PAGE, array( __CLASS__, 'render' ) );
		add_management_page(
			'Orphan Page Finder Settings',
			'Orphan Pages Settings',
			'manage_options',
			self::PAGE . '-settings',
			array( __CLASS__, 'render_settings' )
		);
	}

	/**
	 * Load the small stylesheet, but only on this plugin's own screens.
	 *
	 * @param string $hook Current admin page hook suffix.
	 */
	public static function assets( $hook ) {
		if ( 'tools_page_' . self::PAGE === $hook || 'tools_page_' . self::PAGE . '-settings' === $hook ) {
			wp_enqueue_style( 'opf-admin', OPF_URL . 'assets/admin.css', array(), self::$cfg['version'] );
		}
	}

	/**
	 * Add a "Settings" shortcut on the Plugins list.
	 *
	 * @param string[] $links Existing action links.
	 * @return string[]
	 */
	public static function action_links( $links ) {
		$settings = '<a href="' . esc_url( admin_url( 'tools.php?page=' . self::PAGE . '-settings' ) ) . '">' . esc_html__( 'Settings', 'orphan-page-finder' ) . '</a>';
		array_unshift( $links, $settings );
		return $links;
	}

	/**
	 * Name of the transient that holds this user's latest scan results.
	 * One per user, so two admins do not see each other's results.
	 */
	private static function key() {
		return 'opf_results_' . get_current_user_id();
	}

	/**
	 * Gatekeeper for the form handlers: administrators only, and the request
	 * must carry a valid nonce (protects against forged requests).
	 *
	 * @param string $action Nonce action name.
	 */
	private static function auth( $action ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed.', '', array( 'response' => 403 ) );
		}
		check_admin_referer( $action );
	}

	/**
	 * Run a scan and store the findings, then send the user back to the
	 * results screen.
	 *
	 * How it works, in plain words:
	 *  1. Fetch up to "page_limit" published pages (the ones to check).
	 *  2. Fetch a bigger pool of published public content (the places links
	 *     might live) and collect every internal link path found in it.
	 *  3. Add the paths from all classic navigation menus.
	 *  4. Any page whose path is not in that list (and is not the front page)
	 *     is a "review candidate".
	 * Nothing is written to the database except a one-hour cached result.
	 */
	public static function scan() {
		self::auth( 'opf_scan' );

		$limit = (int) self::$cfg['page_limit'];

		// Step 1: the pages we are checking.
		$pages = get_posts(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'numberposts' => $limit,
				'orderby'     => 'ID',
				'order'       => 'ASC',
			)
		);
		$host    = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
		$linked  = array();

		// Step 2: the content we read links from (IDs only, to stay light).
		$sources = get_posts(
			array(
				'post_type'   => get_post_types( array( 'public' => true ), 'names' ),
				'post_status' => 'publish',
				'numberposts' => max( 500, $limit * 2 ),
				'fields'      => 'ids',
			)
		);
		foreach ( $sources as $id ) {
			foreach ( OPF_Links::paths( get_post_field( 'post_content', $id ), $host ) as $path ) {
				$linked[ $path ] = true;
			}
		}

		// Step 3: links that appear in classic navigation menus.
		foreach ( wp_get_nav_menus() as $menu ) {
			foreach ( wp_get_nav_menu_items( $menu->term_id ) ?: array() as $item ) {
				$key = OPF_Links::key( $item->url, $host );
				if ( null !== $key ) {
					$linked[ $key ] = true;
				}
			}
		}

		// Step 4: compare. The front page is always skipped; it is reachable
		// by definition.
		$front = (int) get_option( 'page_on_front' );
		$rows  = array();
		foreach ( $pages as $page ) {
			if ( (int) $page->ID === $front ) {
				continue;
			}
			// A page counts as linked if something points at its permalink
			// or at its plain "?page_id=N" address (which WordPress
			// redirects to the permalink).
			$keys = array(
				OPF_Links::key( get_permalink( $page ), $host ),
				OPF_Links::key( home_url( '/?page_id=' . $page->ID ), $host ),
			);
			if ( ! OPF_Links::any_linked( $keys, $linked ) ) {
				$rows[] = array(
					'id'       => (int) $page->ID,
					'title'    => $page->post_title,
					'url'      => get_permalink( $page ),
					'modified' => $page->post_modified_gmt,
				);
			}
		}

		// Cache the result for an hour so the results screen and CSV export
		// can use it. It expires on its own.
		set_transient(
			self::key(),
			array(
				'rows'         => $rows,
				'pages'        => count( $pages ),
				'page_limit'   => $limit,
				'source_limit' => count( $sources ) === max( 500, $limit * 2 ),
			),
			HOUR_IN_SECONDS
		);

		wp_safe_redirect( add_query_arg( array( 'page' => self::PAGE, 'opf_notice' => 'scanned' ), admin_url( 'tools.php' ) ) );
		exit;
	}

	/**
	 * Stream the latest findings as a CSV download. Uses the cached scan
	 * result; it does not re-scan.
	 */
	public static function export() {
		self::auth( 'opf_export' );
		$d = get_transient( self::key() );
		if ( ! is_array( $d ) || empty( $d['rows'] ) ) {
			wp_die( 'Run a scan with findings first.' );
		}
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=orphan-pages-' . gmdate( 'Y-m-d-His' ) . '.csv' );
		$o = fopen( 'php://output', 'w' );
		fputcsv( $o, array( 'Page ID', 'Title', 'URL', 'Modified GMT' ) );
		foreach ( $d['rows'] as $r ) {
			fputcsv( $o, self::csv_row( array_values( $r ) ) );
		}
		fclose( $o );
		exit;
	}

	/**
	 * Make a row safe to open in a spreadsheet: a cell that starts with
	 * =, +, -, @, tab or carriage return could be run as a formula by
	 * Excel or LibreOffice (CSV injection), so it gets a leading quote.
	 *
	 * @param array $row Cell values.
	 * @return array
	 */
	public static function csv_row( array $row ) {
		foreach ( $row as $i => $cell ) {
			$cell = (string) $cell;
			if ( '' !== $cell && false !== strpos( "=+-@\t\r", $cell[0] ) ) {
				$cell = "'" . $cell;
			}
			$row[ $i ] = $cell;
		}
		return $row;
	}

	/** Main screen: the Scan button plus the latest results table. */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$d = get_transient( self::key() );
		echo '<div class="wrap opf-wrap"><h1>Orphan Page Finder</h1><p>Read-only heuristic using links found in bounded published content and classic navigation menus. Theme-generated links may require manual review.</p>';

		// Neutral note about the built-in safety cap.
		echo '<p class="description">Each scan checks up to ' . (int) self::$cfg['page_limit'] . ' published pages, to keep scans fast and light on your server.</p>';

		echo '<form class="opf-panel" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="opf_scan">';
		wp_nonce_field( 'opf_scan' );
		submit_button( 'Scan published pages', 'primary', 'submit', false );
		echo '</form>';

		if ( is_array( $d ) ) {
			echo '<section class="opf-panel"><h2>' . esc_html( count( $d['rows'] ) ) . ' review candidates</h2>';
			if ( isset( $d['pages'] ) ) {
				echo '<p class="description">Checked ' . (int) $d['pages'] . ' published pages.</p>';
			}
			if ( isset( $d['pages'], $d['page_limit'] ) && (int) $d['pages'] >= (int) $d['page_limit'] ) {
				echo '<div class="notice notice-warning inline"><p>The scan reached the ' . (int) $d['page_limit'] . '-page cap. Pages beyond it (by ID) were not checked.</p></div>';
			}
			if ( ! empty( $d['source_limit'] ) ) {
				echo '<div class="notice notice-warning inline"><p>The link-source cap was reached, so links in older content may not have been read. Some candidates may be false positives.</p></div>';
			}
			if ( $d['rows'] ) {
				echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="opf_export">';
				wp_nonce_field( 'opf_export' );
				submit_button( 'Export CSV', 'secondary', 'submit', false );
				echo '</form><table class="widefat striped"><thead><tr><th>Page</th><th>URL</th><th>Modified GMT</th></tr></thead><tbody>';
				foreach ( $d['rows'] as $r ) {
					echo '<tr><td><a href="' . esc_url( get_edit_post_link( $r['id'] ) ) . '">' . esc_html( $r['title'] ?: '(no title)' ) . '</a></td><td>' . esc_html( $r['url'] ) . '</td><td>' . esc_html( $r['modified'] ) . '</td></tr>';
				}
				echo '</tbody></table>';
			}
			echo '</section>';
		}
		echo '</div>';
	}

	/** "Settings & About" screen: just shows the version and scan limit. */
	public static function render_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo '<div class="wrap opf-wrap"><h1>Orphan Page Finder &mdash; Settings &amp; About</h1>';
		echo '<section class="opf-panel"><h2>About</h2><table class="form-table"><tbody>';
		echo '<tr><th>Version</th><td>' . esc_html( self::$cfg['version'] ) . '</td></tr>';
		echo '<tr><th>Scan limit</th><td>' . (int) self::$cfg['page_limit'] . ' published pages per run</td></tr>';
		echo '</tbody></table></section>';
		echo '</div>';
	}
}
