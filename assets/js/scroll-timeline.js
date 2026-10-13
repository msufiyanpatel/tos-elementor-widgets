/**
 * TO Scroll Timeline — fills the line up to the activation line and marks
 * milestones whose marker has passed it as active.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-scroll-timeline', '.toaew-stl', function ( root ) {
		var track = root.querySelector( ':scope > .toaew-stl__track' );
		var items = Array.prototype.slice.call( root.querySelectorAll( ':scope > .toaew-stl__list > .toaew-stl__item' ) );
		var trigger = parseFloat( root.getAttribute( 'data-trigger' ) ) || 0.6;
		var reverse = root.getAttribute( 'data-reverse' ) !== '0';

		if ( ! track || ! items.length ) {
			return;
		}

		root.classList.add( 'is-ready' );

		function update() {
			var line = window.innerHeight * trigger;
			var rect = track.getBoundingClientRect();
			var progress = T.reducedMotion() ? 1 : T.clamp( ( line - rect.top ) / ( rect.height || 1 ), 0, 1 );

			root.style.setProperty( '--toaew-stl-progress', progress.toFixed( 4 ) );

			items.forEach( function ( item ) {
				var marker = item.querySelector( '.toaew-stl__marker' );
				var box = marker.getBoundingClientRect();
				var reached = T.reducedMotion() || box.top + box.height / 2 <= line;

				if ( reached ) {
					item.classList.add( 'is-active' );
				} else if ( reverse ) {
					item.classList.remove( 'is-active' );
				}
			} );
		}

		T.onFrame( root, update );
	} );
}() );
