<?php
/**
 * Admin menu, assets and links in the Plugins page.
 *
 * @package tecnikgeek-autoload-optimizer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the menu and its pages.
 */
function tkaopt_admin_menu() {
	add_menu_page( 'Autoload Optimizer', 'Autoload Optimizer', 'manage_options', 'tecnikgeek-autoload-optimizer', 'tkaopt_render_optimizer', 'dashicons-performance', 56 );
	add_submenu_page( 'tecnikgeek-autoload-optimizer', 'tecnikgeek-autoload-optimizer', __( 'Optimizer', 'tecnikgeek-autoload-optimizer' ), 'manage_options', 'tecnikgeek-autoload-optimizer', 'tkaopt_render_optimizer' );
	add_submenu_page( 'tecnikgeek-autoload-optimizer', 'tecnikgeek-autoload-optimizer', __( 'FAQ', 'tecnikgeek-autoload-optimizer' ), 'manage_options', 'tecnikgeek-autoload-optimizer-faq', 'tkaopt_render_faq' );
	add_submenu_page( 'tecnikgeek-autoload-optimizer', 'tecnikgeek-autoload-optimizer', __( 'Overview', 'tecnikgeek-autoload-optimizer' ), 'manage_options', 'tecnikgeek-autoload-optimizer-overview', 'tkaopt_render_overview' );
}
add_action( 'admin_menu', 'tkaopt_admin_menu', 10 );

/**
 * Optional: shows the plugin card in the TecnikGeek menu, when that menu is installed.
 */
function tkaopt_register_in_tk_menu() {
	if ( function_exists( 'tk_register_plugin' ) ) {
		tk_register_plugin( 'tecnikgeek-autoload-optimizer', 'Autoload Optimizer', '⚡' );
	}
}
add_action( 'plugins_loaded', 'tkaopt_register_in_tk_menu', 99 );

/**
 * Renders the Optimizer page.
 */
function tkaopt_render_optimizer() {
	include TKAOPT_DIR . 'admin/page-optimizer.php';
}

/**
 * Renders the FAQ page.
 */
function tkaopt_render_faq() {
	include TKAOPT_DIR . 'admin/page-faq.php';
}

/**
 * Renders the Overview page.
 */
function tkaopt_render_overview() {
	include TKAOPT_DIR . 'admin/page-overview.php';
}

/**
 * Loads CSS and JS only on the plugin pages.
 *
 * @param string $hook Current admin page.
 */
function tkaopt_enqueue( $hook ) {
	// Only reads which admin page is open.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
	if ( 0 !== strpos( $page, 'tecnikgeek-autoload-optimizer' ) ) {
		return;
	}

	wp_enqueue_style( 'tkaopt-admin', TKAOPT_URL . 'assets/css/admin.css', array(), TKAOPT_VER );

	if ( 'tecnikgeek-autoload-optimizer' !== $page ) {
		return;
	}

	wp_enqueue_script( 'tkaopt-admin', TKAOPT_URL . 'assets/js/admin.js', array( 'jquery' ), TKAOPT_VER, true );
	wp_localize_script(
		'tkaopt-admin',
		'tkAopt',
		array(
			'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'tkaopt_nonce' ),
			'accepted' => (bool) get_user_meta( get_current_user_id(), 'tkaopt_disclaimer_accepted', true ),
			'table'    => $GLOBALS['wpdb']->options,
			'i18n'     => tkaopt_js_strings(),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'tkaopt_enqueue' );

/**
 * Texts used by the JavaScript of the Optimizer page.
 *
 * @return array
 */
function tkaopt_js_strings() {
	return array(
		'scanning'        => __( 'Analysis in progress…', 'tecnikgeek-autoload-optimizer' ),
		'scanDone'        => __( 'Analysis completed', 'tecnikgeek-autoload-optimizer' ),
		'scanButton'      => __( 'Analyze database', 'tecnikgeek-autoload-optimizer' ),
		'error'           => __( 'Something went wrong. Please try again.', 'tecnikgeek-autoload-optimizer' ),
		'connection'      => __( 'Connection error. Please check your connection and try again.', 'tecnikgeek-autoload-optimizer' ),
		'adviceCore'      => __( 'Do not touch', 'tecnikgeek-autoload-optimizer' ),
		'adviceSafe'      => __( 'Safe', 'tecnikgeek-autoload-optimizer' ),
		'adviceCheck'     => __( 'Check', 'tecnikgeek-autoload-optimizer' ),
		'adviceHeavy'     => __( 'Heavy', 'tecnikgeek-autoload-optimizer' ),
		'protected'       => __( 'Protected', 'tecnikgeek-autoload-optimizer' ),
		'turnOff'         => __( 'Turn off autoload', 'tecnikgeek-autoload-optimizer' ),
		'turnOn'          => __( 'Turn autoload back on', 'tecnikgeek-autoload-optimizer' ),
		'delete'          => __( 'Delete', 'tecnikgeek-autoload-optimizer' ),
		'colName'         => __( 'Option', 'tecnikgeek-autoload-optimizer' ),
		'colSize'         => __( 'Size', 'tecnikgeek-autoload-optimizer' ),
		'colAdvice'       => __( 'Advice', 'tecnikgeek-autoload-optimizer' ),
		'colActions'      => __( 'Actions', 'tecnikgeek-autoload-optimizer' ),
		'cancel'          => __( 'Cancel', 'tecnikgeek-autoload-optimizer' ),
		'confirmBackup'   => __( 'I confirm and I have a backup of the database.', 'tecnikgeek-autoload-optimizer' ),
		'deleteTitle'     => __( 'Delete this option?', 'tecnikgeek-autoload-optimizer' ),
		'deleteText'      => __( 'The option will be permanently removed from the database. This cannot be undone.', 'tecnikgeek-autoload-optimizer' ),
		'deleteConfirm'   => __( 'Delete permanently', 'tecnikgeek-autoload-optimizer' ),
		'offTitle'        => __( 'Turn off autoload?', 'tecnikgeek-autoload-optimizer' ),
		'offText'         => __( 'The option stays in the database but is no longer loaded on every page. You can turn it back on at any time from the list at the bottom of this page.', 'tecnikgeek-autoload-optimizer' ),
		'offConfirm'      => __( 'Turn off', 'tecnikgeek-autoload-optimizer' ),
		'onDone'          => __( 'Autoload turned back on.', 'tecnikgeek-autoload-optimizer' ),
		'offDone'         => __( 'Autoload turned off.', 'tecnikgeek-autoload-optimizer' ),
		'deleted'         => __( 'Option deleted.', 'tecnikgeek-autoload-optimizer' ),
		'actionTitle'     => __( 'Run this action?', 'tecnikgeek-autoload-optimizer' ),
		'actionConfirm'   => __( 'Run action', 'tecnikgeek-autoload-optimizer' ),
		'fixExpired'      => __( 'Removes from the database every transient whose expiry date has passed. This data is no longer used.', 'tecnikgeek-autoload-optimizer' ),
		'fixTransient'    => __( 'Turns off autoload for all transients: WordPress will read them only when they are really needed.', 'tecnikgeek-autoload-optimizer' ),
		'fixLarge'        => __( 'Turns off autoload for options larger than 50 KB, except WordPress core options. They will appear in the list at the bottom of the page, where you can turn them back on.', 'tecnikgeek-autoload-optimizer' ),
		'nameLabel'       => __( 'Option name', 'tecnikgeek-autoload-optimizer' ),
		'sizeLabel'       => __( 'Size', 'tecnikgeek-autoload-optimizer' ),
		'scanFirst'       => __( 'Run the analysis first.', 'tecnikgeek-autoload-optimizer' ),
		'copied'          => __( 'List copied. Paste it into your favourite AI assistant: it will tell you which options to delete and which to turn off, then use the buttons in the tables.', 'tecnikgeek-autoload-optimizer' ),
		'copyFailed'      => __( 'Copy failed: your browser blocked it.', 'tecnikgeek-autoload-optimizer' ),
		/* translators: Header of the text copied for the AI assistant. */
		'aiHeader'        => __( 'WORDPRESS AUTOLOAD ANALYSIS', 'tecnikgeek-autoload-optimizer' ),
		'aiStats'         => __( 'Statistics', 'tecnikgeek-autoload-optimizer' ),
		'aiTotal'         => __( 'Autoloaded options', 'tecnikgeek-autoload-optimizer' ),
		'aiSize'          => __( 'Total size', 'tecnikgeek-autoload-optimizer' ),
		'aiExpired'       => __( 'Expired transients', 'tecnikgeek-autoload-optimizer' ),
		'aiRecoverable'   => __( 'Recoverable', 'tecnikgeek-autoload-optimizer' ),
		'aiHeavy'         => __( 'Heaviest autoloaded options', 'tecnikgeek-autoload-optimizer' ),
		'aiCandidates'    => __( 'Candidates for optimization', 'tecnikgeek-autoload-optimizer' ),
		'aiPrompt'        => __( "Analyze this list and for each option tell me:\n- which plugin or theme it belongs to\n- whether that plugin is probably no longer installed (orphan option)\n- whether it is safer to delete it or only to turn off its autoload\n- why\nAt the end, give me two short lists: options to delete and options whose autoload should be turned off.", 'tecnikgeek-autoload-optimizer' ),
		'none'            => __( 'Nothing to show.', 'tecnikgeek-autoload-optimizer' ),
	);
}

/**
 * Links next to "Deactivate" in the Plugins page.
 *
 * @param string[] $links Existing links.
 * @return string[]
 */
function tkaopt_action_links( $links ) {
	$overview = '<a href="' . esc_url( admin_url( 'admin.php?page=tecnikgeek-autoload-optimizer-overview' ) ) . '">' . esc_html__( 'Overview', 'tecnikgeek-autoload-optimizer' ) . '</a>';
	$donate   = '<a href="' . esc_url( TKAOPT_DONATION_URL ) . '" target="_blank" rel="noopener" style="color:#d97706;font-weight:700;">' . esc_html__( 'Make a donation', 'tecnikgeek-autoload-optimizer' ) . '</a>';
	array_unshift( $links, $overview );
	if ( ! ( function_exists( 'tk_pro_ha' ) && tk_pro_ha( 'tecnikgeek-autoload-optimizer' ) ) ) { // Only the free version asks for a donation.
		$links[] = $donate;
	}
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( TKAOPT_FILE ), 'tkaopt_action_links' );
