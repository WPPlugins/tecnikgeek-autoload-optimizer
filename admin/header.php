<?php
/**
 * Header bar and tabs.
 *
 * @package tecnikgeek-autoload-optimizer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tkaopt_tabs = array(
	'optimizer' => array( __( 'Optimizer', 'tecnikgeek-autoload-optimizer' ), 'performance', 'tecnikgeek-autoload-optimizer' ),
	'faq'       => array( __( 'FAQ', 'tecnikgeek-autoload-optimizer' ), 'editor-help', 'tecnikgeek-autoload-optimizer-faq' ),
	'overview'  => array( __( 'Overview', 'tecnikgeek-autoload-optimizer' ), 'info', 'tecnikgeek-autoload-optimizer-overview' ),
);
?>
<div class="wrap tkaopt-wrap">
	<h1 class="tkaopt-notice-anchor"></h1>
	<div class="tkaopt-header-bar">
		<div class="tkaopt-header-left">
			<div class="tkaopt-header-icon"><span class="dashicons dashicons-performance"></span></div>
			<div>
				<h1>Autoload Optimizer <span class="tk-version">v<?php echo esc_html( TKAOPT_VER ); ?></span></h1>
				<div class="tk-subtitle"><?php esc_html_e( 'Analyze and optimize the autoloaded options of the database', 'tecnikgeek-autoload-optimizer' ); ?></div>
			</div>
		</div>
		<span class="tk-plan-pill tk-pill-free">FREE</span>
	</div>
	<div class="tkaopt-toolbar">
		<?php foreach ( $tkaopt_tabs as $tkaopt_key => $tkaopt_tab ) : ?>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $tkaopt_tab[2] ) ); ?>" class="tkaopt-tab <?php echo ( $tkaopt_key === $tkaopt_current_tab ) ? 'tkaopt-tab--active' : ''; ?>">
				<span class="dashicons dashicons-<?php echo esc_attr( $tkaopt_tab[1] ); ?>"></span> <?php echo esc_html( $tkaopt_tab[0] ); ?>
			</a>
		<?php endforeach; ?>
	</div>
	<div class="tkaopt-layout">
		<div class="tkaopt-main">
