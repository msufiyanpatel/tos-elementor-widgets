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

		var $buttons = $root.find( '.toaew-stabs__btn' );
		var $panes   = $root.find( '.toaew-stabs__panes > .toaew-stabs__pane, .toaew-stabs__panes > .e-con.toaew-stabs__pane' );

		var activate = function ( index ) {
			$buttons.removeClass( 'is-active' ).attr( 'aria-selected', 'false' ).attr( 'tabindex', '-1' );
			$panes.removeClass( 'is-active' ).attr( 'hidden', true );

			var $btn  = $buttons.filter( '[data-tab-index="' + index + '"]' );
			var $pane = $panes.filter( '[data-tab-index="' + index + '"]' );

			$btn.addClass( 'is-active' ).attr( 'aria-selected', 'true' ).attr( 'tabindex', '0' );
			$pane.addClass( 'is-active' ).removeAttr( 'hidden' );

			if ( $btn.length && $btn[0].scrollIntoView ) {
				$btn[0].scrollIntoView( {
					behavior: 'smooth',
					inline: 'center',
					block: 'nearest',
				} );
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
