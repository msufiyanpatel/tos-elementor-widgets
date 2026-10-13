/**
 * TO Vertical Image Tabs — tab switching + keyboard nav.
 */
( function () {
	'use strict';

	var ROOT = '.toaew-vit';
	var TAB = '.toaew-vit__tab';
	var PANEL = '.toaew-vit__panel';
	var ACTIVE = 'is-active';

	/**
	 * Activate a tab by index.
	 *
	 * @param {Element} root  Widget root.
	 * @param {number}  index Zero-based index.
	 */
	function setActive( root, index ) {
		var tabs = root.querySelectorAll( TAB );
		var panels = root.querySelectorAll( PANEL );

		if ( ! tabs.length || index < 0 || index >= tabs.length ) {
			return;
		}

		Array.prototype.forEach.call( tabs, function ( tab, i ) {
			var on = i === index;
			tab.classList.toggle( ACTIVE, on );
			tab.setAttribute( 'aria-selected', on ? 'true' : 'false' );
			tab.setAttribute( 'tabindex', on ? '0' : '-1' );
		} );

		Array.prototype.forEach.call( panels, function ( panel, i ) {
			var on = i === index;
			panel.classList.toggle( ACTIVE, on );
			panel.setAttribute( 'aria-hidden', on ? 'false' : 'true' );
			if ( on ) {
				panel.removeAttribute( 'hidden' );
			} else {
				panel.setAttribute( 'hidden', 'hidden' );
			}
		} );

		root.setAttribute( 'data-active', String( index ) );
	}

	/**
	 * Initialize one instance.
	 *
	 * @param {Element} root Widget root.
	 */
	function initRoot( root ) {
		if ( root.getAttribute( 'data-toaew-vit-ready' ) === '1' ) {
			return;
		}

		root.setAttribute( 'data-toaew-vit-ready', '1' );

		var start = parseInt( root.getAttribute( 'data-active' ) || '0', 10 );
		if ( isNaN( start ) ) {
			start = 0;
		}

		setActive( root, start );
	}

	/**
	 * Boot all instances.
	 */
	function boot() {
		Array.prototype.forEach.call( document.querySelectorAll( ROOT ), initRoot );
	}

	document.addEventListener( 'click', function ( e ) {
		var tab = e.target.closest( TAB );
		if ( ! tab ) {
			return;
		}

		var root = tab.closest( ROOT );
		if ( ! root ) {
			return;
		}

		var index = parseInt( tab.getAttribute( 'data-index' ) || '-1', 10 );
		if ( index < 0 ) {
			return;
		}

		e.preventDefault();
		setActive( root, index );
	} );

	document.addEventListener( 'keydown', function ( e ) {
		var tab = e.target.closest( TAB );
		if ( ! tab ) {
			return;
		}

		var root = tab.closest( ROOT );
		if ( ! root ) {
			return;
		}

		var tabs = Array.prototype.slice.call( root.querySelectorAll( TAB ) );
		var index = tabs.indexOf( tab );
		var next = index;

		if ( e.key === 'ArrowDown' || e.key === 'ArrowRight' ) {
			next = ( index + 1 ) % tabs.length;
			e.preventDefault();
		} else if ( e.key === 'ArrowUp' || e.key === 'ArrowLeft' ) {
			next = ( index - 1 + tabs.length ) % tabs.length;
			e.preventDefault();
		} else if ( e.key === 'Home' ) {
			next = 0;
			e.preventDefault();
		} else if ( e.key === 'End' ) {
			next = tabs.length - 1;
			e.preventDefault();
		} else {
			return;
		}

		setActive( root, next );
		tabs[ next ].focus();
	} );

	window.addEventListener( 'load', boot );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}

	var elementorHookRegistered = false;

	/**
	 * Register Elementor frontend hook.
	 *
	 * @return {boolean}
	 */
	function registerElementorHook() {
		if ( elementorHookRegistered ) {
			return true;
		}

		if ( typeof window.elementorFrontend === 'undefined' || ! elementorFrontend.hooks ) {
			return false;
		}

		elementorFrontend.hooks.addAction(
			'frontend/element_ready/toaew-vertical-image-tabs.default',
			function ( $scope ) {
				var el = $scope[ 0 ];
				if ( ! el ) {
					return;
				}

				var root = el.querySelector( ROOT ) || el.closest( ROOT );
				if ( root ) {
					root.removeAttribute( 'data-toaew-vit-ready' );
					initRoot( root );
				}
			}
		);

		elementorHookRegistered = true;
		return true;
	}

	function initElementorIntegration() {
		var $ = window.jQuery;
		if ( ! $ ) {
			return;
		}

		$( window ).on( 'elementor/frontend/init', function () {
			registerElementorHook();
		} );

		registerElementorHook();
	}

	initElementorIntegration();
} )();
