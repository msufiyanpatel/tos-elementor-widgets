/**
 * TO Pie Chart — CanvasJS pie / doughnut renderer.
 */
( function () {
	'use strict';

	var ROOT = '.toaew-pie';
	var CANVAS = '.toaew-pie__canvas';

	/** @type {WeakMap<Element, function(): void>} */
	var resizeHandlers = new WeakMap();

	/**
	 * Destroy an existing chart instance on a canvas node.
	 *
	 * @param {HTMLElement} canvas Canvas container.
	 */
	function destroyChart( canvas ) {
		if ( canvas && canvas._toaewPieChart && typeof canvas._toaewPieChart.destroy === 'function' ) {
			canvas._toaewPieChart.destroy();
		}

		canvas._toaewPieChart = null;

		if ( resizeHandlers.has( canvas ) ) {
			window.removeEventListener( 'resize', resizeHandlers.get( canvas ) );
			resizeHandlers.delete( canvas );
		}
	}

	/**
	 * Parse chart config from the canvas data attribute.
	 *
	 * @param {HTMLElement} canvas Canvas container.
	 * @return {Object|null}
	 */
	function parseConfig( canvas ) {
		var raw = canvas.getAttribute( 'data-chart-config' );

		if ( ! raw ) {
			return null;
		}

		try {
			return JSON.parse( raw );
		} catch ( error ) {
			return null;
		}
	}

	/**
	 * Resolve a CSS color value (including var()) to a concrete color for canvas.
	 *
	 * @param {string}     value Color string.
	 * @param {HTMLElement} root Widget root for computed-style context.
	 * @return {string}
	 */
	function resolveCanvasColor( value, root ) {
		if ( ! value || 'string' !== typeof value ) {
			return value;
		}

		if ( value.indexOf( 'var(' ) === -1 ) {
			return value;
		}

		var probe = document.createElement( 'span' );
		probe.style.setProperty( 'color', value );
		probe.style.display = 'none';
		root.appendChild( probe );
		var resolved = window.getComputedStyle( probe ).color;
		root.removeChild( probe );

		return resolved || value;
	}

	/**
	 * Deep-clone config and resolve any CSS variable colors for CanvasJS.
	 *
	 * @param {Object}      config Chart config.
	 * @param {HTMLElement} root   Widget root.
	 * @return {Object}
	 */
	function resolveConfigColors( config, root ) {
		config = JSON.parse( JSON.stringify( config ) );

		if ( config.title && config.title.fontColor ) {
			config.title.fontColor = resolveCanvasColor( config.title.fontColor, root );
		}

		if ( config.legend && config.legend.fontColor ) {
			config.legend.fontColor = resolveCanvasColor( config.legend.fontColor, root );
		}

		if ( config.data && config.data[ 0 ] && config.data[ 0 ].dataPoints ) {
			config.data[ 0 ].dataPoints.forEach( function ( point ) {
				if ( point.color ) {
					point.color = resolveCanvasColor( point.color, root );
				}
			} );
		}

		return config;
	}

	/**
	 * Deep-clone chart config before render-specific tweaks.
	 *
	 * @param {Object} config Chart config.
	 * @return {Object}
	 */
	function cloneConfig( config ) {
		return JSON.parse( JSON.stringify( config ) );
	}

	/**
	 * Force left/right legends under the chart on small screens.
	 *
	 * @param {Object}      config Chart config.
	 * @param {HTMLElement} root   Widget root.
	 * @return {Object}
	 */
	function applyResponsiveLegend( config, root ) {
		var pos = root.getAttribute( 'data-legend-position' ) || 'bottom';

		if ( ( pos === 'left' || pos === 'right' ) && window.matchMedia( '(max-width: 767px)' ).matches ) {
			if ( ! config.legend ) {
				config.legend = {};
			}
			config.legend.verticalAlign = 'bottom';
			config.legend.horizontalAlign = 'center';
		}

		return config;
	}

	/**
	 * Render or re-render one chart instance.
	 *
	 * @param {Element} root Widget root.
	 */
	function initRoot( root ) {
		var canvas = root.querySelector( CANVAS );

		if ( ! canvas || ! canvas.id ) {
			return;
		}

		var config = parseConfig( canvas );

		destroyChart( canvas );

		if ( ! config || typeof window.CanvasJS === 'undefined' ) {
			return;
		}

		if (
			! config.data ||
			! config.data[ 0 ] ||
			! config.data[ 0 ].dataPoints ||
			! config.data[ 0 ].dataPoints.length
		) {
			return;
		}

		var prefersReducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		if ( prefersReducedMotion ) {
			config.animationEnabled = false;
		}

		config = resolveConfigColors( cloneConfig( config ), root );
		config = applyResponsiveLegend( config, root );

		var chart = new window.CanvasJS.Chart( canvas.id, config );
		chart.render();
		canvas._toaewPieChart = chart;

		var legendPos = root.getAttribute( 'data-legend-position' ) || 'bottom';
		var lastMobile = window.matchMedia( '(max-width: 767px)' ).matches;

		var onResize = function () {
			var isMobile = window.matchMedia( '(max-width: 767px)' ).matches;
			var needsRelayout = ( legendPos === 'left' || legendPos === 'right' ) && lastMobile !== isMobile;

			lastMobile = isMobile;

			if ( needsRelayout ) {
				initRoot( root );
				return;
			}

			if ( canvas._toaewPieChart ) {
				canvas._toaewPieChart.render();
			}
		};

		resizeHandlers.set( canvas, onResize );
		window.addEventListener( 'resize', onResize );
	}

	/**
	 * Scan and init all chart instances.
	 */
	function boot() {
		var roots = document.querySelectorAll( ROOT );
		Array.prototype.forEach.call( roots, initRoot );
	}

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
			'frontend/element_ready/toaew-pie-chart.default',
			function ( $scope ) {
				var el = $scope[ 0 ];

				if ( ! el ) {
					return;
				}

				var root = el.querySelector( ROOT ) || el.closest( ROOT );

				if ( root ) {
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
