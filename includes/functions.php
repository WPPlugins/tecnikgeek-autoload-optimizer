<?php
/**
 * Database helpers.
 *
 * @package tecnikgeek-autoload-optimizer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Values of the "autoload" column that mean "loaded on every page".
 * Since WordPress 6.6 they are not only "yes": also "on", "auto-on" and "auto".
 * Always four values (repeated if needed), so every query can use "IN ( %s, %s, %s, %s )".
 *
 * @return string[]
 */
function tkaopt_autoload_values() {
	$values = function_exists( 'wp_autoload_values_to_autoload' ) ? array_values( wp_autoload_values_to_autoload() ) : array( 'yes' );
	return array_slice( array_pad( $values, 4, $values[0] ), 0, 4 );
}

/**
 * Options of WordPress core that must never be deleted or have autoload turned off.
 *
 * @return string[]
 */
function tkaopt_core_options() {
	return array(
		'siteurl', 'home', 'blogname', 'blogdescription', 'admin_email', 'active_plugins',
		'current_theme', 'stylesheet', 'template', 'rewrite_rules', 'sidebars_widgets',
		'cron', 'db_version', 'initial_db_version', 'wp_user_roles', 'WPLANG',
		'permalink_structure', 'category_base', 'tag_base', 'date_format', 'time_format',
		'start_of_week', 'timezone_string', 'gmt_offset', 'fresh_site', 'can_compress_scripts',
		'auto_core_update_notified', 'recently_activated', 'uninstall_plugins',
	);
}

/**
 * Prefixes of options that belong to WordPress core or to the active theme.
 *
 * @return string[]
 */
function tkaopt_core_prefixes() {
	return array( 'widget_', 'theme_mods_', 'nav_menu', $GLOBALS['wpdb']->prefix . 'user_roles' );
}

/**
 * Advice for an option: "core" (never touch), "safe", "check" or "heavy".
 *
 * @param string $name Option name.
 * @param int    $size Size in bytes.
 * @return string
 */
function tkaopt_advice( $name, $size = 0 ) {
	// Option names are compared without case: on most databases "SiteURL" and "siteurl" are the same row.
	$lname = strtolower( (string) $name );
	if ( in_array( $lname, array_map( 'strtolower', tkaopt_core_options() ), true ) ) {
		return 'core';
	}
	foreach ( tkaopt_core_prefixes() as $prefix ) {
		if ( 0 === strpos( $lname, strtolower( $prefix ) ) ) {
			return 'core';
		}
	}
	if ( 0 === strpos( $name, '_transient_' ) || 0 === strpos( $name, '_site_transient_' ) ) {
		return 'safe';
	}
	if ( preg_match( '/(_cache|_log|wc_session_|_tracking_|jpsq_|dismissed)/', $name ) ) {
		return 'safe';
	}
	if ( $size > 102400 ) {
		return 'heavy';
	}
	return 'check';
}

/**
 * True if the option can be deleted or have autoload turned off from the plugin.
 *
 * @param string $name Option name.
 * @return bool
 */
function tkaopt_is_editable( $name ) {
	$lname = strtolower( (string) $name );
	return '' !== $lname && 'core' !== tkaopt_advice( $name ) && 0 !== strpos( $lname, 'tkaopt_' ) && 0 !== strpos( $lname, 'tk_ao_' );
}

/**
 * Turns autoload on or off for some options (WordPress 6.4+ functions, plain query as a fallback).
 *
 * @param string[] $names Option names.
 * @param bool     $on    True to load them on every page.
 */
function tkaopt_set_autoload( $names, $on ) {
	$names = array_values( array_filter( array_map( 'strval', (array) $names ) ) );
	if ( ! $names ) {
		return;
	}
	if ( function_exists( 'wp_set_options_autoload' ) ) {
		wp_set_options_autoload( $names, (bool) $on );
		return;
	}
	global $wpdb;
	foreach ( $names as $name ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- the options cache is cleared right after.
		$wpdb->update( $wpdb->options, array( 'autoload' => $on ? 'yes' : 'no' ), array( 'option_name' => $name ) );
	}
	tkaopt_clear_options_cache();
}

/**
 * Moves the data saved by versions before 1.3.0 (old "tk_ao_" names) to the new names, once.
 */
function tkaopt_migrate() {
	if ( get_option( 'tkaopt_migrated' ) ) {
		return;
	}
	$old = get_option( 'tk_ao_disabled_list', null );
	if ( is_array( $old ) && false === get_option( 'tkaopt_disabled_list', false ) ) {
		update_option( 'tkaopt_disabled_list', $old, false );
	}
	delete_option( 'tk_ao_disabled_list' );
	foreach ( get_users( array( 'meta_key' => 'tk_ao_disclaimer_accepted', 'fields' => 'ID' ) ) as $user_id ) { // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- runs once.
		update_user_meta( $user_id, 'tkaopt_disclaimer_accepted', 1 );
		delete_user_meta( $user_id, 'tk_ao_disclaimer_accepted' );
	}
	update_option( 'tkaopt_migrated', 1, false );
}
add_action( 'admin_init', 'tkaopt_migrate' );

/**
 * Options whose autoload was turned off by this plugin, so they can be turned back on.
 *
 * @return string[]
 */
function tkaopt_get_disabled_list() {
	$list = get_option( 'tkaopt_disabled_list', array() );
	return is_array( $list ) ? array_values( array_unique( array_map( 'strval', $list ) ) ) : array();
}

/**
 * Saves the list of options turned off by this plugin (never autoloaded itself).
 *
 * @param string[] $list Option names.
 */
function tkaopt_save_disabled_list( $list ) {
	$list = array_slice( array_values( array_unique( $list ) ), -500 );
	update_option( 'tkaopt_disabled_list', $list, false );
}

/**
 * Clears the cached copy of the autoloaded options after a change.
 */
function tkaopt_clear_options_cache() {
	wp_cache_delete( 'alloptions', 'options' );
	wp_cache_delete( 'notoptions', 'options' );
}

/**
 * Formats a row of the scan for the browser.
 *
 * @param string $name Option name.
 * @param int    $size Size in bytes.
 * @return array
 */
function tkaopt_row( $name, $size ) {
	return array(
		'name'       => $name,
		'size'       => (int) $size,
		'size_human' => size_format( (int) $size ),
		'advice'     => tkaopt_advice( $name, (int) $size ),
		'editable'   => tkaopt_is_editable( $name ),
	);
}
