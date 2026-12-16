<?php
/**
 * Plugin Name:       Autoload Optimizer by TecnikGeek
 * Plugin URI:        https://pietrodefilippis.it/plugin/tk-autoload-optimizer/
 * Description:       Finds the autoloaded options that slow down every page of your site, removes expired transients and turns autoload off where it is not needed, with a list to turn it back on.
 * Version:           1.3.1
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            TecnikGeek
 * Author URI:        https://pietrodefilippis.it
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       tecnikgeek-autoload-optimizer
 * Category:          Prestazioni
 * Category Emoji:    ⚡
 *
 * @package tecnikgeek-autoload-optimizer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'TKAOPT_VER' ) ) {
	define( 'TKAOPT_VER', '1.3.1' );
}
define( 'TKAOPT_FILE', __FILE__ );
define( 'TKAOPT_DIR', plugin_dir_path( __FILE__ ) );
define( 'TKAOPT_URL', plugin_dir_url( __FILE__ ) );

/* Fixed links: no call to external servers. */
define( 'TKAOPT_SUPPORT_URL', 'https://pietrodefilippis.it/contatti/' );
define( 'TKAOPT_DONATION_URL', 'https://pietrodefilippis.it/donazione/' );

require_once TKAOPT_DIR . 'includes/functions.php';
require_once TKAOPT_DIR . 'includes/ajax.php';
require_once TKAOPT_DIR . 'includes/admin-menu.php';

