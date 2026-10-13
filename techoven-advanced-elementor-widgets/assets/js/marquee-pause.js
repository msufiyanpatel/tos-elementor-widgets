/**
 * Pause / play button for the CSS-animated marquees (Text Ticker,
 * Testimonial Marquee). Toggles .is-paused on the widget root.
 */
( function () {
	'use strict';

	function bind( root ) {
		var button = root.parentNode && root.parentNode.querySelector( ':scope > .toaew-ticker__pause, :scope > .toaew-tmarquee__pause' );
		button = button || root.querySelector( '.toaew-ticker__pause, .toaew-tmarquee__pause' );

		if ( ! button ) {
			return;
		}

		button.addEventListener( 'click', function () {
			var paused = root.classList.toggle( 'is-paused' );
			button.textContent = paused ? button.getAttribute( 'data-play' ) : button.getAttribute( 'data-pause' );
		} );
	}

	window.TOAEW.register( 'toaew-text-ticker', '.toaew-ticker', bind );
	window.TOAEW.register( 'toaew-testimonial-marquee', '.toaew-tmarquee', bind );
}() );
