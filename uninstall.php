<?php
/**
 * Removes the plugin data when it is deleted from the Plugins page.
 * Autoload changes made on other options are left as they are.
 *
 * @package tecnikgeek-autoload-optimizer
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'tkaopt_disabled_list' );
delete_option( 'tkaopt_migrated' );
delete_metadata( 'user', 0, 'tkaopt_disclaimer_accepted', '', true );
// Names used before 1.3.0.
delete_option( 'tk_ao_disabled_list' );
delete_transient( 'tk_ao_server_settings' );
delete_metadata( 'user', 0, 'tk_ao_disclaimer_accepted', '', true );
