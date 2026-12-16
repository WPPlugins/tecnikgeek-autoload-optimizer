<?php
/**
 * Optimizer page.
 *
 * @package tecnikgeek-autoload-optimizer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tkaopt_current_tab = 'optimizer';
$tkaopt_accepted    = (bool) get_user_meta( get_current_user_id(), 'tkaopt_disclaimer_accepted', true );
include TKAOPT_DIR . 'admin/header.php';
?>

<div id="tkaopt-locked" class="<?php echo $tkaopt_accepted ? 'tkaopt-hidden' : ''; ?>">
	<div class="tk-card tkaopt-locked-card">
		<div class="tkaopt-locked-icon"><span class="dashicons dashicons-lock"></span></div>
		<h2><?php esc_html_e( 'Read the warning before you start', 'tecnikgeek-autoload-optimizer' ); ?></h2>
		<p><?php esc_html_e( 'This tool writes to the database. Read and accept the warning to use it.', 'tecnikgeek-autoload-optimizer' ); ?></p>
		<button type="button" id="tkaopt-show-disclaimer" class="tkaopt-btn tkaopt-btn-primary"><span class="dashicons dashicons-clipboard"></span> <?php esc_html_e( 'Read and accept', 'tecnikgeek-autoload-optimizer' ); ?></button>
	</div>
</div>

<div id="tkaopt-content" class="<?php echo $tkaopt_accepted ? '' : 'tkaopt-hidden'; ?>">

	<div class="tk-card">
		<h2><span class="dashicons dashicons-search"></span> <?php esc_html_e( 'Database analysis', 'tecnikgeek-autoload-optimizer' ); ?></h2>
		<p class="tkaopt-muted"><?php esc_html_e( 'Analyze the autoloaded options to find out what is loaded on every page and how much it weighs.', 'tecnikgeek-autoload-optimizer' ); ?></p>
		<button type="button" id="tkaopt-scan" class="tkaopt-btn tkaopt-btn-primary"><span class="dashicons dashicons-search"></span> <span class="tkaopt-label"><?php esc_html_e( 'Analyze database', 'tecnikgeek-autoload-optimizer' ); ?></span></button>
		<span id="tkaopt-status" class="tkaopt-muted tkaopt-status"></span>
	</div>

	<div id="tkaopt-message" class="tkaopt-notice tkaopt-hidden" role="status"></div>

	<div id="tkaopt-results" class="tkaopt-hidden">
		<div class="tkaopt-stats-grid">
			<div class="tkaopt-stat-box tkaopt-stat-blue"><div class="tkaopt-stat-num" id="tkaopt-total-count">-</div><div class="tkaopt-stat-label"><?php esc_html_e( 'Autoloaded options', 'tecnikgeek-autoload-optimizer' ); ?></div></div>
			<div class="tkaopt-stat-box tkaopt-stat-amber"><div class="tkaopt-stat-num" id="tkaopt-total-size">-</div><div class="tkaopt-stat-label"><?php esc_html_e( 'Total size', 'tecnikgeek-autoload-optimizer' ); ?></div></div>
			<div class="tkaopt-stat-box tkaopt-stat-red"><div class="tkaopt-stat-num" id="tkaopt-expired-count">-</div><div class="tkaopt-stat-label"><?php esc_html_e( 'Expired transients', 'tecnikgeek-autoload-optimizer' ); ?></div></div>
			<div class="tkaopt-stat-box tkaopt-stat-green"><div class="tkaopt-stat-num" id="tkaopt-candidates-size">-</div><div class="tkaopt-stat-label"><?php esc_html_e( 'Recoverable', 'tecnikgeek-autoload-optimizer' ); ?></div></div>
		</div>

		<div class="tk-card">
			<h2><span class="dashicons dashicons-admin-tools"></span> <?php esc_html_e( 'Quick actions', 'tecnikgeek-autoload-optimizer' ); ?></h2>
			<div class="tkaopt-actions">
				<button type="button" class="tkaopt-btn tkaopt-btn-action" data-fix="expired_transients"><span class="dashicons dashicons-trash"></span> <?php esc_html_e( 'Delete expired transients', 'tecnikgeek-autoload-optimizer' ); ?></button>
				<button type="button" class="tkaopt-btn tkaopt-btn-action" data-fix="disable_transient_autoload"><span class="dashicons dashicons-controls-pause"></span> <?php esc_html_e( 'Turn off autoload for transients', 'tecnikgeek-autoload-optimizer' ); ?></button>
				<button type="button" class="tkaopt-btn tkaopt-btn-action" data-fix="disable_large_autoload"><span class="dashicons dashicons-archive"></span> <?php esc_html_e( 'Turn off autoload for options over 50 KB', 'tecnikgeek-autoload-optimizer' ); ?></button>
				<button type="button" id="tkaopt-copy-ai" class="tkaopt-btn tkaopt-btn-amber"><span class="dashicons dashicons-clipboard"></span> <?php esc_html_e( 'Copy the list for an AI analysis', 'tecnikgeek-autoload-optimizer' ); ?></button>
			</div>
		</div>

		<div class="tk-card">
			<h2><span class="dashicons dashicons-chart-bar"></span> <?php esc_html_e( 'The 30 heaviest autoloaded options', 'tecnikgeek-autoload-optimizer' ); ?></h2>
			<div id="tkaopt-heavy"></div>
		</div>

		<div class="tk-card">
			<h2><span class="dashicons dashicons-clock"></span> <?php esc_html_e( 'Expired transients', 'tecnikgeek-autoload-optimizer' ); ?></h2>
			<div id="tkaopt-expired"></div>
		</div>

		<div class="tk-card">
			<h2><span class="dashicons dashicons-backup"></span> <?php esc_html_e( 'Autoload turned off by this plugin', 'tecnikgeek-autoload-optimizer' ); ?></h2>
			<p class="tkaopt-muted"><?php esc_html_e( 'If something stops working after a change, turn the autoload of the option back on from here.', 'tecnikgeek-autoload-optimizer' ); ?></p>
			<div id="tkaopt-disabled"></div>
		</div>
	</div>
</div>

<div id="tkaopt-disclaimer" class="tkaopt-overlay tkaopt-hidden" role="dialog" aria-modal="true" aria-labelledby="tkaopt-disclaimer-title">
	<div class="tkaopt-modal">
		<div class="tkaopt-modal-head">
			<span class="dashicons dashicons-warning"></span>
			<div>
				<div class="tkaopt-modal-title" id="tkaopt-disclaimer-title"><?php esc_html_e( 'Important warning', 'tecnikgeek-autoload-optimizer' ); ?></div>
				<div class="tkaopt-modal-sub"><?php esc_html_e( 'Read carefully before you go on', 'tecnikgeek-autoload-optimizer' ); ?></div>
			</div>
		</div>
		<div class="tkaopt-modal-body">
			<p>
				<?php
				printf(
					/* translators: %s: name of the options table. */
					esc_html__( 'This tool changes the WordPress database directly (table %s). Deleting or changing options can break the site or lose settings and data.', 'tecnikgeek-autoload-optimizer' ),
					'<code>' . esc_html( $GLOBALS['wpdb']->options ) . '</code>'
				);
				?>
			</p>
			<div class="tkaopt-box-red"><?php esc_html_e( 'TecnikGeek and Autoload Optimizer are not responsible for data loss, malfunctions or damage caused by the use of this tool. Make a full backup of the database before any change.', 'tecnikgeek-autoload-optimizer' ); ?></div>
			<label class="tkaopt-check">
				<input type="checkbox" id="tkaopt-disclaimer-check">
				<?php esc_html_e( 'I have read and understood the warning. I use this tool under my own responsibility and I have a backup of the database.', 'tecnikgeek-autoload-optimizer' ); ?>
			</label>
		</div>
		<div class="tkaopt-modal-foot">
			<button type="button" class="tkaopt-btn tkaopt-btn-ghost" data-close><?php esc_html_e( 'Cancel', 'tecnikgeek-autoload-optimizer' ); ?></button>
			<button type="button" id="tkaopt-disclaimer-ok" class="tkaopt-btn tkaopt-btn-primary" disabled><?php esc_html_e( 'Accept and continue', 'tecnikgeek-autoload-optimizer' ); ?></button>
		</div>
	</div>
</div>

<div id="tkaopt-confirm" class="tkaopt-overlay tkaopt-hidden" role="dialog" aria-modal="true" aria-labelledby="tkaopt-confirm-title">
	<div class="tkaopt-modal">
		<div class="tkaopt-modal-head">
			<span class="dashicons dashicons-admin-tools"></span>
			<div class="tkaopt-modal-title" id="tkaopt-confirm-title"></div>
		</div>
		<div class="tkaopt-modal-body">
			<div id="tkaopt-confirm-body"></div>
			<label class="tkaopt-check">
				<input type="checkbox" id="tkaopt-confirm-check">
				<span id="tkaopt-confirm-check-label"></span>
			</label>
		</div>
		<div class="tkaopt-modal-foot">
			<button type="button" class="tkaopt-btn tkaopt-btn-ghost" data-close><?php esc_html_e( 'Cancel', 'tecnikgeek-autoload-optimizer' ); ?></button>
			<button type="button" id="tkaopt-confirm-ok" class="tkaopt-btn tkaopt-btn-primary" disabled></button>
		</div>
	</div>
</div>

<?php include TKAOPT_DIR . 'admin/footer.php'; ?>
