/**
 * TO Spotlight Cards — one pointer listener per grid; positions the light
 * on every card relative to that card (rAF-throttled).
 */
( function () {
	'use strict';

	window.TOAEW.register( 'toaew-spotlight-cards', '.toaew-spot', function ( root ) {
		var cards = Array.prototype.slice.call( root.querySelectorAll( '.toaew-spot__card' ) );
		var frame = null;
		var last = null;

		function paint() {
			frame = null;
			cards.forEach( function ( card ) {
				var box = card.getBoundingClientRect();
				card.style.setProperty( '--toaew-spot-x', ( last.x - box.left ).toFixed( 0 ) + 'px' );
				card.style.setProperty( '--toaew-spot-y', ( last.y - box.top ).toFixed( 0 ) + 'px' );
			} );
		}

		root.addEventListener( 'pointermove', function ( e ) {
			if ( 'mouse' !== e.pointerType && 'pen' !== e.pointerType ) {
				return;
			}
			last = { x: e.clientX, y: e.clientY };
			root.classList.add( 'is-active' );
			if ( ! frame ) {
				frame = window.requestAnimationFrame( paint );
			}
		} );

		root.addEventListener( 'pointerleave', function () {
			root.classList.remove( 'is-active' );
		} );
	} );
}() );
