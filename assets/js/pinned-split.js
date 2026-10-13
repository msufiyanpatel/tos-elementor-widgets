/**
 * TO Pinned Split Section — activates the step nearest the viewport centre
 * and cross-fades the pinned media + progress dots to match.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-pinned-split', '.toaew-psplit', function ( root ) {
		var steps = Array.prototype.slice.call( root.querySelectorAll( ':scope > .toaew-psplit__steps > .toaew-psplit__step' ) );
		var frames = Array.prototype.slice.call( root.querySelectorAll( ':scope > .toaew-psplit__media-col .toaew-psplit__frame' ) );
		var dots = Array.prototype.slice.call( root.querySelectorAll( ':scope > .toaew-psplit__media-col .toaew-psplit__dot' ) );
		var active = -1;

		if ( ! steps.length ) {
			return;
		}

		T.ensureSticky( root );

		function setActive( index ) {
			if ( index === active ) {
				return;
			}
			active = index;
			[ steps, frames, dots ].forEach( function ( list ) {
				list.forEach( function ( el, i ) {
					el.classList.toggle( 'is-active', i === index );
				} );
			} );
		}

		function update() {
			var mid = window.innerHeight / 2;
			var best = 0;
			var bestDistance = Infinity;

			steps.forEach( function ( step, i ) {
				var rect = step.getBoundingClientRect();
				var distance = Math.abs( rect.top + rect.height / 2 - mid );
				if ( distance < bestDistance ) {
					bestDistance = distance;
					best = i;
				}
			} );

			setActive( best );
		}

		T.onFrame( root, update );
	} );
}() );
