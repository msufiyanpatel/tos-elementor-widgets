/**
 * TO Animated Gradient — pauses the CSS animation while off-screen or when
 * the tab is hidden (saves battery / GPU).
 */
( function () {
	'use strict';

	window.TOAEW.register( 'toaew-animated-gradient', '.toaew-agrad', function ( root ) {
		var visible = true;

		// "Fill parent container" relies on :has() to make the parent the
		// positioning / stacking context. Do it in JS where :has() is missing.
		var supportsHas = window.CSS && window.CSS.supports && window.CSS.supports( 'selector(:has(a))' );
		var widget = root.closest( '.toaew-agrad-fill-yes' );
		if ( widget && ! supportsHas && widget.parentElement ) {
			var parent = widget.parentElement;
			if ( 'static' === window.getComputedStyle( parent ).position ) {
				parent.style.position = 'relative';
			}
			parent.style.isolation = 'isolate';
		}

		function sync() {
			root.classList.toggle( 'is-paused', ! visible || document.hidden );
		}

		if ( 'IntersectionObserver' in window ) {
			new window.IntersectionObserver( function ( entries ) {
				visible = entries[ entries.length - 1 ].isIntersecting;
				sync();
			} ).observe( root );
		}

		document.addEventListener( 'visibilitychange', sync );
	} );
}() );
