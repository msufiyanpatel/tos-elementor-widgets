/**
 * TO Stacking Cards — writes --toaew-sc-depth on each card: how many later
 * cards (fractionally) have slid over it. CSS turns depth into scale + dim.
 */
( function () {
	'use strict';

	window.TOAEW.register( 'toaew-stacking-cards', '.toaew-sc', function ( root ) {
		var items = Array.prototype.slice.call( root.querySelectorAll( ':scope > .toaew-sc__item' ) );
		var cards = items.map( function ( item ) {
			return item.querySelector( '.toaew-sc__card' );
		} );

		if ( items.length < 2 ) {
			return;
		}

		window.TOAEW.ensureSticky( root );

		function update() {
			if ( window.TOAEW.reducedMotion() ) {
				return;
			}

			var rects = items.map( function ( item ) {
				return item.getBoundingClientRect();
			} );

			// Peek offset in px (the control is px-only). Note: the computed
			// "top" of a sticky element is not its CSS offset in Chrome, so
			// positions are derived from the cards' rects relative to each other.
			var peek = parseFloat( window.getComputedStyle( root ).getPropertyValue( '--toaew-sc-peek' ) ) || 0;

			for ( var i = 0; i < items.length; i++ ) {
				var depth = 0;
				var height = rects[ i ].height || 1;

				for ( var j = i + 1; j < items.length; j++ ) {
					// Card j rests (j - i) peeks below card i once stacked:
					// 0 while a card-height away, 1 once it has arrived.
					var rest = rects[ i ].top + ( j - i ) * peek;
					depth += window.TOAEW.clamp( 1 - ( rects[ j ].top - rest ) / height, 0, 1 );
				}

				cards[ i ].style.setProperty( '--toaew-sc-depth', depth.toFixed( 3 ) );
			}
		}

		window.TOAEW.onFrame( root, update );
	} );
}() );
