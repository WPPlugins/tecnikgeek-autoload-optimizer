<?php
/**
 * Sidebar: author, information, donation.
 *
 * @package tecnikgeek-autoload-optimizer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="tkaopt-sidebar-col">

	<div class="tk-card tkaopt-center">
		<div class="tk-creator-label"><?php esc_html_e( 'Created by', 'tecnikgeek-autoload-optimizer' ); ?></div>
		<img src="<?php echo esc_url( TKAOPT_URL . 'assets/img/tecnikgeek-logo.png' ); ?>" alt="TecnikGeek" width="80" height="80" class="tk-creator-logo">
		<div class="tk-creator-name">TecnikGeek</div>
		<div class="tk-creator-role"><?php esc_html_e( 'Webmaster & UX/UI Designer', 'tecnikgeek-autoload-optimizer' ); ?></div>
		<div class="tk-creator-help"><?php esc_html_e( 'Need help?', 'tecnikgeek-autoload-optimizer' ); ?></div>
		<a href="<?php echo esc_url( TKAOPT_SUPPORT_URL ); ?>" target="_blank" rel="noopener" class="tk-btn-contact"><?php esc_html_e( 'Contact me', 'tecnikgeek-autoload-optimizer' ); ?></a>
	</div>

	<div class="tk-card">
		<div class="tk-info-title"><span class="dashicons dashicons-info"></span> <?php esc_html_e( 'Information', 'tecnikgeek-autoload-optimizer' ); ?></div>
		<div class="tk-info-row"><span class="tk-info-label"><?php esc_html_e( 'Version', 'tecnikgeek-autoload-optimizer' ); ?></span><span class="tk-info-value"><?php echo esc_html( TKAOPT_VER ); ?></span></div>
		<div class="tk-info-row"><span class="tk-info-label"><?php esc_html_e( 'Plan', 'tecnikgeek-autoload-optimizer' ); ?></span><span class="tk-badge tk-badge-green">FREE</span></div>
		<div class="tk-info-row"><span class="tk-info-label">PHP</span><span class="tk-info-value"><?php echo esc_html( PHP_VERSION ); ?></span></div>
		<div class="tk-info-row"><span class="tk-info-label">WordPress</span><span class="tk-info-value"><?php echo esc_html( get_bloginfo( 'version' ) ); ?></span></div>
	</div>

	<?php if ( ! ( function_exists( 'tk_pro_ha' ) && tk_pro_ha( 'tecnikgeek-autoload-optimizer' ) ) ) : // Only the free version asks for a donation. ?>
	<div class="tk-card tkaopt-coffee-card">
		<div class="tkaopt-coffee-cup" aria-hidden="true"><i></i><i></i><i></i><span class="dashicons dashicons-coffee"></span></div>
		<h2><?php esc_html_e( 'Buy me a coffee', 'tecnikgeek-autoload-optimizer' ); ?></h2>
		<p class="tkaopt-coffee-text"><?php esc_html_e( 'Do you like this plugin? It is free and stays free: support its development with a small donation.', 'tecnikgeek-autoload-optimizer' ); ?></p>
		<a href="<?php echo esc_url( TKAOPT_DONATION_URL ); ?>" target="_blank" rel="noopener" class="tkaopt-coffee-btn"><span class="dashicons dashicons-heart"></span> <?php esc_html_e( 'Make a donation', 'tecnikgeek-autoload-optimizer' ); ?></a>
	</div>
	<?php endif; ?>

</div>
