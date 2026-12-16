<?php
/**
 * Overview page (always the last tab).
 *
 * @package tecnikgeek-autoload-optimizer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tkaopt_current_tab = 'overview';
include TKAOPT_DIR . 'admin/header.php';

$tkaopt_features = array(
	__( 'Full analysis of autoloaded options', 'tecnikgeek-autoload-optimizer' ),
	__( 'The 30 heaviest options, with advice', 'tecnikgeek-autoload-optimizer' ),
	__( 'Expired transients found and removed', 'tecnikgeek-autoload-optimizer' ),
	__( 'Autoload turned off for all transients', 'tecnikgeek-autoload-optimizer' ),
	__( 'Autoload turned off for options over 50 KB', 'tecnikgeek-autoload-optimizer' ),
	__( 'Autoload turned off for a single option', 'tecnikgeek-autoload-optimizer' ),
	__( 'List to turn autoload back on', 'tecnikgeek-autoload-optimizer' ),
	__( 'Single option deleted', 'tecnikgeek-autoload-optimizer' ),
	__( 'WordPress core options protected', 'tecnikgeek-autoload-optimizer' ),
	__( 'List ready for an AI analysis', 'tecnikgeek-autoload-optimizer' ),
	__( 'Supports the autoload values of WordPress 6.6 and later', 'tecnikgeek-autoload-optimizer' ),
	__( 'Works on mobile too', 'tecnikgeek-autoload-optimizer' ),
);

$tkaopt_safety = array(
	__( 'Warning to accept on first use', 'tecnikgeek-autoload-optimizer' ),
	__( 'Confirmation with a checkbox for every change', 'tecnikgeek-autoload-optimizer' ),
	__( 'WordPress core options cannot be changed', 'tecnikgeek-autoload-optimizer' ),
	__( 'Every change can be undone, except deleting', 'tecnikgeek-autoload-optimizer' ),
	__( 'Only administrators can use it', 'tecnikgeek-autoload-optimizer' ),
	__( 'No data is sent outside your site', 'tecnikgeek-autoload-optimizer' ),
);
?>

<div class="tk-card tk-card-accent">
	<h2><span class="dashicons dashicons-performance"></span> <?php esc_html_e( 'What is Autoload Optimizer?', 'tecnikgeek-autoload-optimizer' ); ?></h2>
	<p class="tkaopt-text">
		<?php
		printf(
			/* translators: %s: name of the options table. */
			esc_html__( 'It analyzes the %s table of your database and finds the options loaded on every page that weigh without being needed.', 'tecnikgeek-autoload-optimizer' ),
			'<code>' . esc_html( $GLOBALS['wpdb']->options ) . '</code>'
		);
		?>
	</p>
	<p class="tkaopt-text"><?php esc_html_e( 'You can remove expired transients, turn off autoload for heavy options and turn it back on whenever you want. The plugin is completely free, with every feature included.', 'tecnikgeek-autoload-optimizer' ); ?></p>
</div>

<div class="tk-card">
	<h2><span class="dashicons dashicons-controls-play"></span> <?php esc_html_e( 'How to start', 'tecnikgeek-autoload-optimizer' ); ?></h2>
	<ol class="tk-steps">
		<li>
			<?php
			printf(
				/* translators: %s: link to the Optimizer tab. */
				esc_html__( 'Open the %s tab and click "Analyze database".', 'tecnikgeek-autoload-optimizer' ),
				'<a href="' . esc_url( admin_url( 'admin.php?page=tecnikgeek-autoload-optimizer' ) ) . '">' . esc_html__( 'Optimizer', 'tecnikgeek-autoload-optimizer' ) . '</a>'
			);
			?>
		</li>
		<li><?php esc_html_e( 'Look at the numbers: how many autoloaded options you have, how much they weigh, how many transients have expired.', 'tecnikgeek-autoload-optimizer' ); ?></li>
		<li><?php esc_html_e( 'Use the quick actions to clean up with one click.', 'tecnikgeek-autoload-optimizer' ); ?></li>
		<li><?php esc_html_e( 'For a deeper look, click "Copy the list for an AI analysis" and paste it into an AI assistant: it tells you which plugin every option belongs to and what to do with it.', 'tecnikgeek-autoload-optimizer' ); ?></li>
		<li><?php esc_html_e( 'Use the buttons in the tables to turn off autoload or delete single options. If something stops working, turn autoload back on from the list at the bottom of the page.', 'tecnikgeek-autoload-optimizer' ); ?></li>
	</ol>
</div>

<div class="tk-card">
	<h2><span class="dashicons dashicons-awards"></span> <?php esc_html_e( 'Features (all free)', 'tecnikgeek-autoload-optimizer' ); ?></h2>
	<div class="tkaopt-list-grid">
		<?php foreach ( $tkaopt_features as $tkaopt_text ) : ?>
			<div><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html( $tkaopt_text ); ?></div>
		<?php endforeach; ?>
	</div>
</div>

<div class="tk-card">
	<h2><span class="dashicons dashicons-lock"></span> <?php esc_html_e( 'Safety', 'tecnikgeek-autoload-optimizer' ); ?></h2>
	<div class="tkaopt-list-grid">
		<?php foreach ( $tkaopt_safety as $tkaopt_text ) : ?>
			<div><span class="dashicons dashicons-shield"></span> <?php echo esc_html( $tkaopt_text ); ?></div>
		<?php endforeach; ?>
	</div>
</div>

<?php include TKAOPT_DIR . 'admin/footer.php'; ?>
