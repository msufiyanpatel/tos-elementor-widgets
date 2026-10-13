/**
 * TO Scrollable Tabs — frontend tab switching.
 */
( function ( $ ) {
	'use strict';

	var TOAEWScrollableTabs = function ( $scope ) {
		// Editor preview: nested containers handle their own layout.
		if ( typeof elementorFrontend !== 'undefined' && elementorFrontend.isEditMode && elementorFrontend.isEditMode() ) {
			return;
		}

		var $root = $scope.find( '.toaew-stabs' ).first();

		if ( ! $root.length || $root.data( 'toaewStabsInit' ) ) {
			return;
		}

		$root.data( 'toaewStabsInit', true );

		// Direct children only, so a Scrollable Tabs widget nested inside one
		// of this widget's panes keeps its own buttons and panes.
		var $buttons = $root.children( '.toaew-stabs__nav' ).children( '.toaew-stabs__btn' );
		var $panes   = $root.children( '.toaew-stabs__content' ).children( '.toaew-stabs__panes' ).children( '.toaew-stabs__pane' );

		var activate = function ( index ) {
			$buttons.removeClass( 'is-active' ).attr( 'aria-selected', 'false' ).attr( 'tabindex', '-1' );
			$panes.removeClass( 'is-active' ).attr( 'hidden', true );

			var $btn  = $buttons.filter( '[data-tab-index="' + index + '"]' );
			var $pane = $panes.filter( '[data-tab-index="' + index + '"]' );

			$btn.addClass( 'is-active' ).attr( 'aria-selected', 'true' ).attr( 'tabindex', '0' );
			$pane.addClass( 'is-active' ).removeAttr( 'hidden' );

			// Scroll only the tab strip; scrollIntoView() would also move the page.
			var nav = $btn.length ? $btn[0].parentNode : null;
			if ( nav ) {
				var navRect = nav.getBoundingClientRect();
				var btnRect = $btn[0].getBoundingClientRect();
				// Relative delta keeps this correct in RTL (negative scrollLeft).
				var target  = nav.scrollLeft + ( btnRect.left - navRect.left ) - ( nav.clientWidth - btnRect.width ) / 2;
				var reduce  = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

				if ( nav.scrollTo ) {
					nav.scrollTo( { left: target, behavior: reduce ? 'auto' : 'smooth' } );
				} else {
					nav.scrollLeft = target;
				}
			}
		};

		$buttons.on( 'click', function () {
			var index = $( this ).data( 'tab-index' );
			activate( index );
		} );

		$buttons.on( 'keydown', function ( event ) {
			var $current = $( this );
			var index    = parseInt( $current.data( 'tab-index' ), 10 );
			var last     = $buttons.length;
			var next     = index;

			if ( event.key === 'ArrowRight' ) {
				next = index >= last ? 1 : index + 1;
			} else if ( event.key === 'ArrowLeft' ) {
				next = index <= 1 ? last : index - 1;
			} else if ( event.key === 'Home' ) {
				next = 1;
			} else if ( event.key === 'End' ) {
				next = last;
			} else {
				return;
			}

			event.preventDefault();
			activate( next );
			$buttons.filter( '[data-tab-index="' + next + '"]' ).trigger( 'focus' );
		} );
	};

	$( window ).on( 'elementor/frontend/init', function () {
		elementorFrontend.hooks.addAction(
			'frontend/element_ready/toaew-scrollable-tabs.default',
			TOAEWScrollableTabs
		);
	} );
}( jQuery ) );
