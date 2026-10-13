/**
 * TO Stats Counter — eased count-up on view. The real value stays in the
 * markup (and in a screen-reader copy) while the visible digits animate.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	function format( value, decimals, sep ) {
		var fixed = Math.abs( value ).toFixed( decimals ).split( '.' );
		var dec = ',' === sep ? '.' : ( '.' === sep ? ',' : '.' );
		var int = sep ? fixed[ 0 ].replace( /\B(?=(\d{3})+(?!\d))/g, sep ) : fixed[ 0 ];
		return ( value < 0 ? '-' : '' ) + int + ( fixed[ 1 ] ? dec + fixed[ 1 ] : '' );
	}

	T.register( 'toaew-stats-counter', '.toaew-stats', function ( root ) {
		var duration = parseInt( root.getAttribute( 'data-duration' ), 10 ) || 2000;
		var sep = root.getAttribute( 'data-separator' ) || '';
		var values = Array.prototype.slice.call( root.querySelectorAll( '.toaew-stats__value' ) );
		var items = Array.prototype.slice.call( root.querySelectorAll( '.toaew-stats__item' ) );

		// Dividers: hide the one at the start of each visual row.
		function markRows() {
			items.forEach( function ( item, i ) {
				item.classList.toggle( 'is-row-start', i === 0 || item.offsetTop !== items[ i - 1 ].offsetTop );
			} );
		}
		T.onFrame( root, function ( resized ) {
			if ( resized ) {
				markRows();
			}
		} );

		if ( T.reducedMotion() || T.isEditMode() ) {
			return;
		}

		values.forEach( function ( el ) {
			var number = el.parentNode;
			var sr = document.createElement( 'span' );
			sr.className = 'toaew-stats__sr';
			sr.textContent = number.textContent.trim();
			number.parentNode.insertBefore( sr, number );
			number.setAttribute( 'aria-hidden', 'true' );
			el.textContent = format( 0, parseInt( el.getAttribute( 'data-decimals' ), 10 ) || 0, sep );
		} );

		T.inView( root, function () {
			var start = null;
			function frame( now ) {
				if ( ! root.isConnected ) {
					return;
				}
				if ( null === start ) {
					start = now;
				}
				var t = Math.min( 1, ( now - start ) / duration );
				var eased = t === 1 ? 1 : 1 - Math.pow( 2, -10 * t );
				values.forEach( function ( el ) {
					var target = parseFloat( el.getAttribute( 'data-value' ) ) || 0;
					el.textContent = format( target * eased, parseInt( el.getAttribute( 'data-decimals' ), 10 ) || 0, sep );
				} );
				if ( t < 1 ) {
					window.requestAnimationFrame( frame );
				}
			}
			window.requestAnimationFrame( frame );
		}, 0.4 );
	} );
}() );
