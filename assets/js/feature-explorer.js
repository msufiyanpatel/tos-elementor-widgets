/**
 * TO Feature Explorer — accordion + media sync + autoplay (progress bar via
 * CSS animation; animationend advances). Pauses on hover/focus, stops when
 * the visitor selects a feature.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-feature-explorer', '.toaew-fx', function ( root ) {
		var items = Array.prototype.slice.call( root.querySelectorAll( ':scope > .toaew-fx__list > .toaew-fx__item' ) );
		var frames = Array.prototype.slice.call( root.querySelectorAll( ':scope > .toaew-fx__media > .toaew-fx__frame' ) );
		var autoplay = parseInt( root.getAttribute( 'data-autoplay' ), 10 ) > 0 && ! T.reducedMotion() && ! T.isEditMode();
		var active = 0;

		function setActive( index ) {
			active = index;
			items.forEach( function ( item, i ) {
				var on = i === index;
				item.classList.toggle( 'is-active', on );
				item.querySelector( '.toaew-fx__head' ).setAttribute( 'aria-expanded', on ? 'true' : 'false' );
				// Restart the progress animation on the newly active bar.
				var bar = item.querySelector( '.toaew-fx__bar' );
				bar.style.animation = 'none';
				void bar.offsetWidth;
				bar.style.animation = '';
			} );
			frames.forEach( function ( frame, i ) {
				frame.classList.toggle( 'is-active', i === index );
			} );
		}

		function stopAutoplay() {
			autoplay = false;
			root.classList.remove( 'is-autoplay' );
		}

		items.forEach( function ( item, index ) {
			item.querySelector( '.toaew-fx__head' ).addEventListener( 'click', function () {
				stopAutoplay();
				setActive( index );
			} );

			item.querySelector( '.toaew-fx__bar' ).addEventListener( 'animationend', function () {
				if ( autoplay && index === active ) {
					setActive( ( active + 1 ) % items.length );
				}
			} );
		} );

		if ( autoplay ) {
			root.classList.add( 'is-autoplay' );

			[ 'mouseenter', 'focusin' ].forEach( function ( type ) {
				root.addEventListener( type, function () {
					root.classList.add( 'is-paused' );
				} );
			} );
			root.addEventListener( 'mouseleave', function () {
				if ( ! root.contains( document.activeElement ) ) {
					root.classList.remove( 'is-paused' );
				}
			} );
			root.addEventListener( 'focusout', function ( e ) {
				if ( ! e.relatedTarget || ! root.contains( e.relatedTarget ) ) {
					root.classList.remove( 'is-paused' );
				}
			} );

			// Start counting only once the widget is on screen.
			root.classList.add( 'is-paused' );
			T.inView( root, function () {
				root.classList.remove( 'is-paused' );
			}, 0.3 );
		}
	} );
}() );
