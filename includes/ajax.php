<?php
/**
 * AJAX handlers. Every handler checks the nonce and the manage_options capability.
 *
 * This is a database tool: direct queries on the options table are its purpose,
 * and their results must never be cached.
 *
 * phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
 *
 * @package tecnikgeek-autoload-optimizer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_ajax_tkaopt_accept_disclaimer', 'tkaopt_ajax_accept_disclaimer' );
add_action( 'wp_ajax_tkaopt_scan', 'tkaopt_ajax_scan' );
add_action( 'wp_ajax_tkaopt_fix', 'tkaopt_ajax_fix' );
add_action( 'wp_ajax_tkaopt_delete', 'tkaopt_ajax_delete' );
add_action( 'wp_ajax_tkaopt_set_autoload', 'tkaopt_ajax_set_autoload' );

/**
 * Common checks for every request.
 */
function tkaopt_ajax_check() {
	check_ajax_referer( 'tkaopt_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'tecnikgeek-autoload-optimizer' ) ), 403 );
	}
}

/**
 * Option name sent by the browser.
 *
 * @return string
 */
function tkaopt_posted_option() {
	// Nonce already verified in tkaopt_ajax_check().
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	return isset( $_POST['option_name'] ) ? sanitize_text_field( wp_unslash( $_POST['option_name'] ) ) : '';
}

/**
 * Stores that the current user accepted the warning.
 */
function tkaopt_ajax_accept_disclaimer() {
	tkaopt_ajax_check();
	update_user_meta( get_current_user_id(), 'tkaopt_disclaimer_accepted', 1 );
	wp_send_json_success();
}

/**
 * Number of expired transients still in the database.
 *
 * @return int
 */
function tkaopt_count_expired() {
	global $wpdb;
	return (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name LIKE %s AND CAST( option_value AS UNSIGNED ) < %d",
			$wpdb->esc_like( '_transient_timeout_' ) . '%',
			time()
		)
	);
}

/**
 * Full analysis of the options table.
 */
function tkaopt_ajax_scan() {
	tkaopt_ajax_check();
	global $wpdb;
	$on = tkaopt_autoload_values();

	$total = $wpdb->get_row( $wpdb->prepare( "SELECT COUNT(*) AS cnt, COALESCE( SUM( LENGTH( option_value ) ), 0 ) AS size FROM {$wpdb->options} WHERE autoload IN ( %s, %s, %s, %s )", $on[0], $on[1], $on[2], $on[3] ) );
	$heavy = $wpdb->get_results( $wpdb->prepare( "SELECT option_name, LENGTH( option_value ) AS size FROM {$wpdb->options} WHERE autoload IN ( %s, %s, %s, %s ) ORDER BY LENGTH( option_value ) DESC LIMIT 30", $on[0], $on[1], $on[2], $on[3] ) );

	$like      = array(
		$wpdb->esc_like( '_transient_' ) . '%',
		$wpdb->esc_like( '_site_transient_' ) . '%',
		'%' . $wpdb->esc_like( '_cache' ) . '%',
		'%' . $wpdb->esc_like( '_log' ) . '%',
		$wpdb->esc_like( 'wc_session_' ) . '%',
		'%' . $wpdb->esc_like( '_tracking_' ) . '%',
		$wpdb->esc_like( 'jpsq_' ) . '%',
		'%' . $wpdb->esc_like( 'dismissed' ) . '%',
	);
	$candidate = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT option_name, LENGTH( option_value ) AS size FROM {$wpdb->options} WHERE autoload IN ( %s, %s, %s, %s ) AND ( option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s ) ORDER BY LENGTH( option_value ) DESC LIMIT 100",
			$on[0], $on[1], $on[2], $on[3],
			$like[0], $like[1], $like[2], $like[3], $like[4], $like[5], $like[6], $like[7]
		)
	);

	$expired = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT o.option_name, LENGTH( o.option_value ) AS size FROM {$wpdb->options} o INNER JOIN {$wpdb->options} t ON t.option_name = CONCAT( '_transient_timeout_', SUBSTRING( o.option_name, 12 ) ) WHERE o.option_name LIKE %s AND o.option_name NOT LIKE %s AND CAST( t.option_value AS UNSIGNED ) < %d ORDER BY LENGTH( o.option_value ) DESC LIMIT 50",
			$wpdb->esc_like( '_transient_' ) . '%',
			$wpdb->esc_like( '_transient_timeout_' ) . '%',
			time()
		)
	);

	$data = array(
		'stats'      => array(
			'total_autoload'   => (int) $total->cnt,
			'total_size'       => (int) $total->size,
			'total_size_human' => size_format( (int) $total->size ),
			'expired_count'    => tkaopt_count_expired(),
		),
		'heavy'      => array(),
		'expired'    => array(),
		'candidates' => array(),
		'disabled'   => array(),
	);

	foreach ( $heavy as $row ) {
		$data['heavy'][] = tkaopt_row( $row->option_name, $row->size );
	}
	foreach ( $expired as $row ) {
		$data['expired'][] = tkaopt_row( $row->option_name, $row->size );
	}
	$candidates_size = 0;
	foreach ( $candidate as $row ) {
		$data['candidates'][] = tkaopt_row( $row->option_name, $row->size );
		$candidates_size     += (int) $row->size;
	}
	$data['stats']['candidates_size_human'] = size_format( $candidates_size );

	$data['disabled'] = tkaopt_disabled_rows();

	wp_send_json_success( $data );
}

/**
 * Options turned off by this plugin that still exist and are still off.
 *
 * @return array
 */
function tkaopt_disabled_rows() {
	global $wpdb;
	$list = tkaopt_get_disabled_list();
	if ( empty( $list ) ) {
		return array();
	}
	$placeholders = implode( ', ', array_fill( 0, count( $list ), '%s' ) );
	// $placeholders only contains "%s" markers, one for each name in $list: the values go through prepare().
	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, PluginCheck.Security.DirectDB.UnescapedDBParameter
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT option_name, LENGTH( option_value ) AS size FROM {$wpdb->options} WHERE option_name IN ( {$placeholders} ) AND autoload NOT IN ( %s, %s, %s, %s ) ORDER BY option_name", ...array_merge( $list, tkaopt_autoload_values() ) ) );
	// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, PluginCheck.Security.DirectDB.UnescapedDBParameter

	$out   = array();
	$still = array();
	foreach ( $rows as $row ) {
		$out[]   = tkaopt_row( $row->option_name, $row->size );
		$still[] = $row->option_name;
	}
	if ( count( $still ) !== count( $list ) ) {
		tkaopt_save_disabled_list( $still );
	}
	return $out;
}

/**
 * Quick actions on many options at once.
 */
function tkaopt_ajax_fix() {
	tkaopt_ajax_check();
	global $wpdb;

	// Nonce already verified in tkaopt_ajax_check().
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$type  = isset( $_POST['fix_type'] ) ? sanitize_key( wp_unslash( $_POST['fix_type'] ) ) : '';
	$count = 0;

	switch ( $type ) {
		case 'expired_transients':
			$count = tkaopt_count_expired();
			delete_expired_transients( true );
			break;

		case 'disable_transient_autoload':
			$off   = function_exists( 'wp_autoload_values_to_autoload' ) ? 'off' : 'no';
			$on    = tkaopt_autoload_values();
			$count = (int) $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->options} SET autoload = %s WHERE autoload IN ( %s, %s, %s, %s ) AND ( option_name LIKE %s OR option_name LIKE %s )", $off, $on[0], $on[1], $on[2], $on[3], $wpdb->esc_like( '_transient_' ) . '%', $wpdb->esc_like( '_site_transient_' ) . '%' ) );
			tkaopt_clear_options_cache();
			break;

		case 'disable_large_autoload':
			$on    = tkaopt_autoload_values();
			$names = $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE autoload IN ( %s, %s, %s, %s ) AND LENGTH( option_value ) > %d", $on[0], $on[1], $on[2], $on[3], 51200 ) );
			$names = array_values( array_filter( $names, 'tkaopt_is_editable' ) );
			if ( $names ) {
				tkaopt_set_autoload( $names, false );
				tkaopt_save_disabled_list( array_merge( tkaopt_get_disabled_list(), $names ) );
			}
			$count = count( $names );
			tkaopt_clear_options_cache();
			break;

		default:
			wp_send_json_error( array( 'message' => __( 'Unknown action.', 'tecnikgeek-autoload-optimizer' ) ) );
	}

	wp_send_json_success(
		array(
			'affected' => $count,
			/* translators: %d: number of options. */
			'message'  => sprintf( _n( '%d option processed.', '%d options processed.', $count, 'tecnikgeek-autoload-optimizer' ), $count ),
		)
	);
}

/**
 * Deletes a single option (or transient).
 */
function tkaopt_ajax_delete() {
	tkaopt_ajax_check();
	$name = tkaopt_posted_option();
	if ( ! tkaopt_is_editable( $name ) ) {
		wp_send_json_error( array( 'message' => __( 'This option is protected and cannot be deleted.', 'tecnikgeek-autoload-optimizer' ) ) );
	}

	if ( 0 === strpos( $name, '_site_transient_' ) ) {
		delete_site_transient( substr( $name, 16 ) );
	} elseif ( 0 === strpos( $name, '_transient_' ) ) {
		delete_transient( substr( $name, 11 ) );
	}
	delete_option( $name );

	tkaopt_save_disabled_list( array_diff( tkaopt_get_disabled_list(), array( $name ) ) );
	wp_send_json_success( array( 'deleted' => $name ) );
}

/**
 * Turns autoload off or back on for a single option.
 */
function tkaopt_ajax_set_autoload() {
	tkaopt_ajax_check();
	$name = tkaopt_posted_option();
	// Nonce already verified in tkaopt_ajax_check().
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$on = isset( $_POST['autoload'] ) && 'on' === sanitize_key( wp_unslash( $_POST['autoload'] ) );

	if ( ! tkaopt_is_editable( $name ) ) {
		wp_send_json_error( array( 'message' => __( 'This option is protected and cannot be changed.', 'tecnikgeek-autoload-optimizer' ) ) );
	}

	tkaopt_set_autoload( array( $name ), $on );
	tkaopt_clear_options_cache();

	$list = tkaopt_get_disabled_list();
	$list = $on ? array_diff( $list, array( $name ) ) : array_merge( $list, array( $name ) );
	tkaopt_save_disabled_list( $list );

	wp_send_json_success( array( 'name' => $name ) );
}
