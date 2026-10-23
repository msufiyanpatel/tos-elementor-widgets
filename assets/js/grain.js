/**
 * TOS Grain — adds the texture layer to containers / sections that switched
 * TOS Grain on (class toaew-grain-host-yes). The site-wide layer is printed
 * by PHP and needs no script.
 */
( function () {
	'use strict';

	function addLayer( host ) {
		for ( var i = 0; i < host.children.length; i++ ) {
			if ( host.children[ i ].classList.contains( 'toaew-grain--host' ) ) {
				return;
			}
		}
		var layer = document.createElement( 'div' );
		layer.className = 'toaew-grain toaew-grain--host';
		layer.setAttribute( 'aria-hidden', 'true' );
		host.appendChild( layer );
	}

	function scan( scope ) {
		if ( scope.classList && scope.classList.contains( 'toaew-grain-host-yes' ) ) {
			addLayer( scope );
		}
		Array.prototype.forEach.call( ( scope.querySelectorAll ? scope : document ).querySelectorAll( '.toaew-grain-host-yes' ), addLayer );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', function () {
			scan( document );
		} );
	} else {
		scan( document );
	}

	// Editor preview: elements re-render individually.
	function hook() {
		if ( ! window.elementorFrontend || ! window.elementorFrontend.hooks ) {
			return;
		}
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/global', function ( $scope ) {
			if ( $scope && $scope[ 0 ] ) {
				scan( $scope[ 0 ] );
			}
		} );
	}

	if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
		hook();
	} else if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/frontend/init', hook );
	}
}() );
