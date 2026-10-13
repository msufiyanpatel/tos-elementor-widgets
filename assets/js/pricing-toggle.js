/**
 * TO Pricing Toggle — sets data-toaew-{group} on <html> (CSS shows/hides
 * .toaew-{group}-monthly / -yearly), keeps every toggle of the same group
 * in sync and fires a "toaew:toggle" event for custom integrations.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	function apply( group, state ) {
		document.documentElement.setAttribute( 'data-toaew-' + group, state );

		Array.prototype.forEach.call( document.querySelectorAll( '.toaew-ptog[data-group="' + group + '"]' ), function ( toggle ) {
			toggle.setAttribute( 'data-state', state );

			var sw = toggle.querySelector( '.toaew-ptog__switch' );
			if ( sw ) {
				sw.setAttribute( 'aria-checked', 'yearly' === state ? 'true' : 'false' );
			}

			Array.prototype.forEach.call( toggle.querySelectorAll( '.toaew-ptog__seg' ), function ( seg ) {
				var on = seg.getAttribute( 'data-value' ) === state;
				seg.setAttribute( 'aria-checked', on ? 'true' : 'false' );
				seg.setAttribute( 'tabindex', on ? '0' : '-1' );
			} );
		} );

		document.dispatchEvent( new window.CustomEvent( 'toaew:toggle', { detail: { group: group, state: state } } ) );
	}

	T.register( 'toaew-pricing-toggle', '.toaew-ptog', function ( root ) {
		var group = root.getAttribute( 'data-group' );

		root.addEventListener( 'click', function ( e ) {
			var target = e.target.closest( '.toaew-ptog__switch, .toaew-ptog__label, .toaew-ptog__seg' );
			if ( ! target ) {
				return;
			}

			var current = root.getAttribute( 'data-state' );
			var next = target.classList.contains( 'toaew-ptog__switch' )
				? ( 'yearly' === current ? 'monthly' : 'yearly' )
				: target.getAttribute( 'data-value' );

			apply( group, next );
		} );

		// Arrow keys move between segmented options (radio group pattern).
		root.addEventListener( 'keydown', function ( e ) {
			var seg = e.target.closest( '.toaew-ptog__seg' );
			if ( ! seg || [ 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown' ].indexOf( e.key ) === -1 ) {
				return;
			}
			e.preventDefault();
			var next = 'monthly' === seg.getAttribute( 'data-value' ) ? 'yearly' : 'monthly';
			apply( group, next );
			root.querySelector( '.toaew-ptog__seg[data-value="' + next + '"]' ).focus();
		} );
	} );
}() );
