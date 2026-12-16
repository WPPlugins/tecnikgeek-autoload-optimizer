<?php
/**
 * FAQ page.
 *
 * @package tecnikgeek-autoload-optimizer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tkaopt_current_tab = 'faq';

$tkaopt_groups = array(
	array(
		'title' => __( 'How it works, in a nutshell', 'tecnikgeek-autoload-optimizer' ),
		'icon'  => 'lightbulb',
		'items' => array(
			array(
				__( 'What is autoload?', 'tecnikgeek-autoload-optimizer' ),
				__( 'WordPress keeps the settings of the site and of its plugins in a database table (<code>wp_options</code>). The ones marked <em>autoload</em> are read <strong>all together on every page</strong>, even when they are not needed. If they are many and heavy, every visit starts uphill.', 'tecnikgeek-autoload-optimizer' ),
			),
			array(
				__( 'How much should autoload weigh?', 'tecnikgeek-autoload-optimizer' ),
				__( 'Below <strong>800 KB</strong> you are fine, up to 1 MB is acceptable, beyond that you feel it. A site that has been around for years, or moved from one hosting to another, easily reaches several MB, mostly from plugins that are no longer there.', 'tecnikgeek-autoload-optimizer' ),
			),
			array(
				__( 'What exactly does this plugin do?', 'tecnikgeek-autoload-optimizer' ),
				__( 'It reads the table, sorts the options by size and gives you advice for each one. Then it offers two ways: <strong>turning autoload off</strong> (the option stays, but is no longer read on every page) or <strong>deleting it</strong>. The first one is almost always the right one.', 'tecnikgeek-autoload-optimizer' ),
			),
		),
	),
	array(
		'title' => __( 'What I can remove safely', 'tecnikgeek-autoload-optimizer' ),
		'icon'  => 'shield',
		'items' => array(
			array(
				__( 'What are "orphan" options?', 'tecnikgeek-autoload-optimizer' ),
				__( 'Settings of plugins or themes that are <strong>no longer installed</strong>: nobody reads them, they just sit there and weigh. They are the first and safest to remove. To recognize them, use <strong>Copy the list for an AI analysis</strong> and paste it into an AI assistant: it tells you which plugin each option belongs to.', 'tecnikgeek-autoload-optimizer' ),
			),
			array(
				__( 'Can I turn off autoload for everything that is big?', 'tecnikgeek-autoload-optimizer' ),
				__( 'No, and the plugin does not let you do it blindly. Some WordPress options must stay in autoload (permalink rules, widgets, the options of the active theme): they are marked <em>Do not touch</em> and have no buttons. Turn off autoload for the plugin options you recognize and that are not needed on every page: transient caches, logs, data of old imports.', 'tecnikgeek-autoload-optimizer' ),
			),
			array(
				__( 'Is it better to turn off autoload or to delete?', 'tecnikgeek-autoload-optimizer' ),
				__( '<strong>Turn off autoload.</strong> The gain is the same, because the option is no longer read on every page, but the data stays, and if a plugin needs it, it finds it. Delete only orphan options, and only after a backup.', 'tecnikgeek-autoload-optimizer' ),
			),
			array(
				__( 'Do I need a backup first?', 'tecnikgeek-autoload-optimizer' ),
				__( 'Yes, always, before deleting. These are writes to the database and there is no undo button. If your hosting makes automatic backups, check that there is one from today.', 'tecnikgeek-autoload-optimizer' ),
			),
		),
	),
	array(
		'title' => __( 'If something goes wrong', 'tecnikgeek-autoload-optimizer' ),
		'icon'  => 'warning',
		'items' => array(
			array(
				__( 'I turned off autoload for an option and the site behaves strangely.', 'tecnikgeek-autoload-optimizer' ),
				__( 'Turn it back on: run the analysis, find the option in the list <strong>Autoload turned off by this plugin</strong> at the bottom of the page and click <em>Turn autoload back on</em>. Well-written plugins do not even notice, but some read the option assuming it is already in memory.', 'tecnikgeek-autoload-optimizer' ),
			),
			array(
				__( 'I deleted an option that was needed.', 'tecnikgeek-autoload-optimizer' ),
				__( 'If the plugin is still active, it usually creates it again with the default values: open its settings and set them again. If it was a long configuration, it can only be recovered from the database backup.', 'tecnikgeek-autoload-optimizer' ),
			),
			array(
				__( 'I cleaned up but the site is not faster.', 'tecnikgeek-autoload-optimizer' ),
				__( 'Autoload is one of the causes, not the only one. If the size went down but the site is still slow, look elsewhere: heavy plugins, images that are not optimized, cache turned off, an old PHP version.', 'tecnikgeek-autoload-optimizer' ),
			),
			array(
				__( 'How often should I do it?', 'tecnikgeek-autoload-optimizer' ),
				__( 'Two or three times a year, and above all <strong>after uninstalling plugins</strong>: that is when orphan options are born. Uninstalling a plugin rarely deletes its options.', 'tecnikgeek-autoload-optimizer' ),
			),
		),
	),
);

include TKAOPT_DIR . 'admin/header.php';
?>

<div class="tk-card">
	<div class="tk-card-testa">
		<span class="tk-card-icona"><span class="dashicons dashicons-editor-help"></span></span>
		<h2><?php esc_html_e( 'Frequently asked questions', 'tecnikgeek-autoload-optimizer' ); ?></h2>
	</div>
	<p class="description"><?php esc_html_e( 'How the plugin works and answers to the things that happen most often. Click a question to open it.', 'tecnikgeek-autoload-optimizer' ); ?></p>
</div>

<?php foreach ( $tkaopt_groups as $tkaopt_group ) : ?>
	<div class="tk-card">
		<div class="tk-card-testa">
			<span class="tk-card-icona"><span class="dashicons dashicons-<?php echo esc_attr( $tkaopt_group['icon'] ); ?>"></span></span>
			<h2><?php echo esc_html( $tkaopt_group['title'] ); ?></h2>
		</div>
		<?php foreach ( $tkaopt_group['items'] as $tkaopt_item ) : ?>
			<details class="tk-faq">
				<summary><?php echo esc_html( $tkaopt_item[0] ); ?></summary>
				<div class="tk-faq-risposta"><?php echo wp_kses_post( wpautop( $tkaopt_item[1] ) ); ?></div>
			</details>
		<?php endforeach; ?>
	</div>
<?php endforeach; ?>

<?php include TKAOPT_DIR . 'admin/footer.php'; ?>
