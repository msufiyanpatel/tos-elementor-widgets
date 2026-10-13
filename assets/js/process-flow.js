/**
 * TO Phased Process Flow — marks row ends (so rails never point past the
 * edge, for any column count), switches to the vertical layout when the grid
 * has one column, measures phase bridges, and triggers the draw animation.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-process-flow', '.toaew-pflow', function ( root ) {
		var grids = Array.prototype.slice.call( root.querySelectorAll( '.toaew-pflow__grid' ) );

		function measure() {
			var stacked = false;

			grids.forEach( function ( grid ) {
				var columns = window.getComputedStyle( grid ).gridTemplateColumns.split( ' ' ).filter( Boolean ).length;
				if ( columns <= 1 ) {
					stacked = true;
				}

				var steps = Array.prototype.slice.call( grid.children );
				steps.forEach( function ( step, i ) {
					var next = steps[ i + 1 ];
					step.classList.toggle( 'is-row-end', ! next || next.offsetTop !== step.offsetTop );
					step.classList.remove( 'is-bridge' );
				} );
			} );

			root.classList.toggle( 'toaew-pflow--stacked', stacked );

			// Phase bridges: distance from a phase's last node to the next
			// phase's first node (vertical layout only).
			if ( stacked ) {
				grids.forEach( function ( grid, g ) {
					var nextGrid = grids[ g + 1 ];
					var last = grid.lastElementChild;
					if ( ! nextGrid || ! last || ! nextGrid.firstElementChild ) {
						return;
					}
					var lastNode = last.querySelector( '.toaew-pflow__node' ).getBoundingClientRect();
					var nextNode = nextGrid.firstElementChild.querySelector( '.toaew-pflow__node' ).getBoundingClientRect();
					var stepBox = last.getBoundingClientRect();
					var bridge = nextNode.top - 8 - stepBox.bottom;

					if ( lastNode && bridge > 0 ) {
						last.classList.add( 'is-bridge' );
						last.style.setProperty( '--toaew-pflow-bridge', bridge.toFixed( 1 ) + 'px' );
					}
				} );
			}

			root.classList.add( 'is-measured' );
		}

		T.onFrame( root, function ( resized ) {
			if ( resized ) {
				measure();
			}
		} );

		if ( 'ResizeObserver' in window ) {
			new window.ResizeObserver( function () {
				if ( root.isConnected ) {
					measure();
				}
			} ).observe( root );
		}

		if ( T.reducedMotion() || T.isEditMode() ) {
			root.classList.add( 'is-in' );
		} else {
			T.inView( root, function () {
				root.classList.add( 'is-in' );
			}, 0.2 );
		}
	} );
}() );
