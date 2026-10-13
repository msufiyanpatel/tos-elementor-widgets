/**
 * TO Bento Grid — cursor spotlight: writes the pointer position into each
 * card's --toaew-bento-x / -y (one listener per grid, rAF-throttled).
 */
( function () {
	'use strict';

	window.TOAEW.register( 'toaew-bento-grid', '.toaew-bento--spotlight', function ( root ) {
		var pending = null;

		root.addEventListener( 'pointermove', function ( e ) {
			if ( 'mouse' !== e.pointerType ) {
				return;
			}
			var card = e.target.closest( '.toaew-bento__card' );
			if ( ! card ) {
				return;
			}
			if ( pending ) {
				window.cancelAnimationFrame( pending );
			}
			pending = window.requestAnimationFrame( function () {
				var box = card.getBoundingClientRect();
				card.style.setProperty( '--toaew-bento-x', ( e.clientX - box.left ).toFixed( 0 ) + 'px' );
				card.style.setProperty( '--toaew-bento-y', ( e.clientY - box.top ).toFixed( 0 ) + 'px' );
			} );
		} );
	} );
}() );
