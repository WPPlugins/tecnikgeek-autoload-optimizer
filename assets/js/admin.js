/* tecnikgeek-autoload-optimizer — Optimizer page. Data and texts come from wp_localize_script (tkAopt). */
( function ( $ ) {
	'use strict';

	var T = tkAopt.i18n;
	var lastScan = null;

	/* ── Helpers ─────────────────────────────────────────── */

	function post( data ) {
		data.nonce = tkAopt.nonce;
		return $.post( tkAopt.ajaxUrl, data );
	}

	function message( text, ok ) {
		$( '#tkaopt-message' )
			.removeClass( 'tkaopt-hidden tkaopt-notice-ok tkaopt-notice-err' )
			.addClass( ok ? 'tkaopt-notice-ok' : 'tkaopt-notice-err' )
			.text( text );
	}

	function errorText( r ) {
		return ( r && r.data && r.data.message ) ? r.data.message : T.error;
	}

	function adviceBadge( advice ) {
		var map = {
			core: [ 'red', T.adviceCore ],
			safe: [ 'green', T.adviceSafe ],
			heavy: [ 'amber', T.adviceHeavy ],
			check: [ 'amber', T.adviceCheck ]
		};
		var a = map[ advice ] || map.check;
		return $( '<span class="tk-advice">' ).addClass( 'tk-advice-' + a[ 0 ] ).text( a[ 1 ] );
	}

	/* Table that becomes stacked cards on mobile (data-label on every cell). */
	function table( rows, mode ) {
		if ( ! rows.length ) {
			return $( '<p class="tkaopt-muted">' ).text( T.none );
		}
		var cols = [ T.colName, T.colSize ];
		if ( mode !== 'expired' ) {
			cols.push( T.colAdvice );
		}
		cols.push( T.colActions );

		var $t = $( '<table class="tk-table tkaopt-table">' );
		var $hr = $( '<tr>' );
		cols.forEach( function ( c ) {
			$hr.append( $( '<th>' ).text( c ) );
		} );
		$t.append( $( '<thead>' ).append( $hr ) );

		var $b = $( '<tbody>' );
		rows.forEach( function ( row ) {
			var $tr = $( '<tr>' ).attr( 'data-name', row.name );
			$tr.append( $( '<td>' ).attr( 'data-label', T.colName ).append( $( '<code>' ).text( row.name ) ) );
			$tr.append( $( '<td>' ).attr( 'data-label', T.colSize ).text( row.size_human ) );
			if ( mode !== 'expired' ) {
				$tr.append( $( '<td>' ).attr( 'data-label', T.colAdvice ).append( adviceBadge( row.advice ) ) );
			}
			var $act = $( '<td class="tkaopt-row-actions">' ).attr( 'data-label', T.colActions );
			if ( ! row.editable ) {
				$act.append( $( '<span class="tkaopt-muted">' ).text( T.protected ) );
			} else if ( mode === 'disabled' ) {
				$act.append( $( '<button type="button" class="tkaopt-btn-sm tkaopt-btn-sm-green tkaopt-on">' ).text( T.turnOn ) );
			} else {
				if ( mode === 'heavy' ) {
					$act.append( $( '<button type="button" class="tkaopt-btn-sm tkaopt-btn-sm-navy tkaopt-off">' ).text( T.turnOff ) );
				}
				$act.append( $( '<button type="button" class="tkaopt-btn-sm tkaopt-del">' ).text( T.delete ) );
			}
			$act.find( 'button' ).attr( 'data-name', row.name ).attr( 'data-size', row.size_human );
			$tr.append( $act );
			$b.append( $tr );
		} );
		return $t.append( $b );
	}

	/* ── Modals ──────────────────────────────────────────── */

	var pending = null;

	function openConfirm( title, $body, confirmLabel, danger, onOk ) {
		pending = onOk;
		$( '#tkaopt-confirm-title' ).text( title );
		$( '#tkaopt-confirm-body' ).empty().append( $body );
		$( '#tkaopt-confirm-check-label' ).text( T.confirmBackup );
		$( '#tkaopt-confirm-check' ).prop( 'checked', false );
		$( '#tkaopt-confirm-ok' )
			.text( confirmLabel )
			.prop( 'disabled', true )
			.toggleClass( 'tkaopt-btn-danger', !! danger )
			.toggleClass( 'tkaopt-btn-primary', ! danger );
		$( '#tkaopt-confirm' ).removeClass( 'tkaopt-hidden' );
	}

	function optionBox( name, size ) {
		var $box = $( '<div class="tkaopt-option-box">' );
		$box.append( $( '<div class="tkaopt-option-label">' ).text( T.nameLabel ) );
		$box.append( $( '<code>' ).text( name ) );
		if ( size ) {
			$box.append( $( '<div class="tkaopt-muted">' ).text( T.sizeLabel + ': ' + size ) );
		}
		return $box;
	}

	$( '#tkaopt-confirm-check' ).on( 'change', function () {
		$( '#tkaopt-confirm-ok' ).prop( 'disabled', ! this.checked );
	} );
	$( '#tkaopt-confirm-ok' ).on( 'click', function () {
		$( '#tkaopt-confirm' ).addClass( 'tkaopt-hidden' );
		if ( pending ) {
			pending();
		}
		pending = null;
	} );
	$( '.tkaopt-overlay' ).on( 'click', '[data-close]', function () {
		$( this ).closest( '.tkaopt-overlay' ).addClass( 'tkaopt-hidden' );
	} );
	$( document ).on( 'keydown', function ( e ) {
		if ( e.key === 'Escape' ) {
			$( '.tkaopt-overlay' ).addClass( 'tkaopt-hidden' );
		}
	} );

	/* ── Disclaimer ──────────────────────────────────────── */

	function showDisclaimer() {
		$( '#tkaopt-disclaimer-check' ).prop( 'checked', false );
		$( '#tkaopt-disclaimer-ok' ).prop( 'disabled', true );
		$( '#tkaopt-disclaimer' ).removeClass( 'tkaopt-hidden' );
	}
	if ( ! tkAopt.accepted ) {
		showDisclaimer();
	}
	$( '#tkaopt-show-disclaimer' ).on( 'click', showDisclaimer );
	$( '#tkaopt-disclaimer-check' ).on( 'change', function () {
		$( '#tkaopt-disclaimer-ok' ).prop( 'disabled', ! this.checked );
	} );
	$( '#tkaopt-disclaimer-ok' ).on( 'click', function () {
		$( '#tkaopt-disclaimer' ).addClass( 'tkaopt-hidden' );
		$( '#tkaopt-locked' ).addClass( 'tkaopt-hidden' );
		$( '#tkaopt-content' ).removeClass( 'tkaopt-hidden' );
		post( { action: 'tkaopt_accept_disclaimer' } );
	} );

	/* ── Scan ────────────────────────────────────────────── */

	function scan() {
		var $btn = $( '#tkaopt-scan' );
		$btn.prop( 'disabled', true ).find( '.tkaopt-label' ).text( T.scanning );
		$( '#tkaopt-status' ).text( '' );

		post( { action: 'tkaopt_scan' } ).done( function ( r ) {
			if ( ! r.success ) {
				message( errorText( r ), false );
				return;
			}
			var d = r.data;
			lastScan = d;
			$( '#tkaopt-total-count' ).text( d.stats.total_autoload );
			$( '#tkaopt-total-size' ).text( d.stats.total_size_human );
			$( '#tkaopt-expired-count' ).text( d.stats.expired_count );
			$( '#tkaopt-candidates-size' ).text( d.stats.candidates_size_human );
			$( '#tkaopt-heavy' ).empty().append( table( d.heavy, 'heavy' ) );
			$( '#tkaopt-expired' ).empty().append( table( d.expired, 'expired' ) );
			$( '#tkaopt-disabled' ).empty().append( table( d.disabled, 'disabled' ) );
			$( '#tkaopt-results' ).removeClass( 'tkaopt-hidden' );
			$( '#tkaopt-status' ).text( T.scanDone );
		} ).fail( function () {
			message( T.connection, false );
		} ).always( function () {
			$btn.prop( 'disabled', false ).find( '.tkaopt-label' ).text( T.scanButton );
		} );
	}
	$( '#tkaopt-scan' ).on( 'click', scan );

	/* ── Single option actions ───────────────────────────── */

	function runRowAction( data, okText ) {
		post( data ).done( function ( r ) {
			if ( r.success ) {
				message( okText, true );
				scan();
			} else {
				message( errorText( r ), false );
			}
		} ).fail( function () {
			message( T.connection, false );
		} );
	}

	$( document ).on( 'click', '.tkaopt-del', function () {
		var name = $( this ).data( 'name' );
		var $body = $( '<div>' ).append( $( '<p>' ).text( T.deleteText ) ).append( optionBox( name, $( this ).data( 'size' ) ) );
		openConfirm( T.deleteTitle, $body, T.deleteConfirm, true, function () {
			runRowAction( { action: 'tkaopt_delete', option_name: name }, T.deleted );
		} );
	} );

	$( document ).on( 'click', '.tkaopt-off', function () {
		var name = $( this ).data( 'name' );
		var $body = $( '<div>' ).append( $( '<p>' ).text( T.offText ) ).append( optionBox( name, $( this ).data( 'size' ) ) );
		openConfirm( T.offTitle, $body, T.offConfirm, false, function () {
			runRowAction( { action: 'tkaopt_set_autoload', option_name: name, autoload: 'off' }, T.offDone );
		} );
	} );

	$( document ).on( 'click', '.tkaopt-on', function () {
		runRowAction( { action: 'tkaopt_set_autoload', option_name: $( this ).data( 'name' ), autoload: 'on' }, T.onDone );
	} );

	/* ── Quick actions ───────────────────────────────────── */

	var fixTexts = { expired_transients: T.fixExpired, disable_transient_autoload: T.fixTransient, disable_large_autoload: T.fixLarge };

	$( '.tkaopt-btn-action' ).on( 'click', function () {
		var $btn = $( this );
		var fix = $btn.data( 'fix' );
		var $body = $( '<div>' )
			.append( $( '<p><strong></strong></p>' ).find( 'strong' ).text( $.trim( $btn.text() ) ).end() )
			.append( $( '<p>' ).text( fixTexts[ fix ] || '' ) );
		openConfirm( T.actionTitle, $body, T.actionConfirm, false, function () {
			$btn.prop( 'disabled', true );
			post( { action: 'tkaopt_fix', fix_type: fix } ).done( function ( r ) {
				if ( r.success ) {
					message( r.data.message, true );
					scan();
				} else {
					message( errorText( r ), false );
				}
			} ).fail( function () {
				message( T.connection, false );
			} ).always( function () {
				$btn.prop( 'disabled', false );
			} );
		} );
	} );

	/* ── Copy for an AI analysis ─────────────────────────── */

	function aiText( d ) {
		var lines = [ T.aiHeader, '', T.aiStats + ':' ];
		lines.push( '- ' + T.aiTotal + ': ' + d.stats.total_autoload );
		lines.push( '- ' + T.aiSize + ': ' + d.stats.total_size_human );
		lines.push( '- ' + T.aiExpired + ': ' + d.stats.expired_count );
		lines.push( '- ' + T.aiRecoverable + ': ' + d.stats.candidates_size_human, '', T.aiHeavy + ':' );
		d.heavy.forEach( function ( o, i ) {
			lines.push( ( i + 1 ) + '. ' + o.name + ' - ' + o.size_human );
		} );
		if ( d.candidates.length ) {
			lines.push( '', T.aiCandidates + ':' );
			d.candidates.forEach( function ( o ) {
				lines.push( '- ' + o.name + ' - ' + o.size_human );
			} );
		}
		lines.push( '', T.aiPrompt );
		return lines.join( '\n' );
	}

	$( '#tkaopt-copy-ai' ).on( 'click', function () {
		if ( ! lastScan ) {
			message( T.scanFirst, false );
			return;
		}
		var text = aiText( lastScan );
		if ( navigator.clipboard && window.isSecureContext ) {
			navigator.clipboard.writeText( text ).then( function () {
				message( T.copied, true );
			}, function () {
				message( T.copyFailed, false );
			} );
		} else {
			var $ta = $( '<textarea class="tkaopt-offscreen">' ).val( text ).appendTo( 'body' );
			$ta[ 0 ].select();
			var ok = false;
			try {
				ok = document.execCommand( 'copy' );
			} catch ( e ) {
				ok = false;
			}
			$ta.remove();
			message( ok ? T.copied : T.copyFailed, ok );
		}
	} );
}( jQuery ) );
