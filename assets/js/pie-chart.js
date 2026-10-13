/**
 * TO Pie Chart — dependency-free SVG pie / doughnut renderer.
 *
 * Reads the JSON config printed by the widget (data-chart-config) and draws
 * slices, optional outside labels with leader lines, hover/focus tooltips,
 * click-to-explode and a sweep-in animation. Title, legend and an
 * accessible data table are rendered server-side.
 */
( function () {
	'use strict';

	var ROOT = '.toaew-pie';
	var CANVAS = '.toaew-pie__canvas';
	var PLOT = '.toaew-pie__plot';
	var TOOLTIP = '.toaew-pie__tooltip';
	var SVG_NS = 'http://www.w3.org/2000/svg';
	var TAU = Math.PI * 2;
	var ANIM_MS = 900;

	/**
	 * Format a number with a CanvasJS-style pattern ("#,##0.##",
	 * "#,##0,,.## Million"). Each comma directly before the decimal point
	 * divides by 1,000. Mirrors toaew_format_number() in the widget PHP.
	 *
	 * @param {number} value  Number.
	 * @param {string} format Pattern.
	 * @return {string}
	 */
	function formatNumber( value, format ) {
		format = ( 'string' === typeof format && format.trim() ) ? format : '#,##0.##';

		var match = /[#0][#0,.]*|\.[#0][#0,.]*/.exec( format );
		if ( ! match ) {
			return format;
		}

		var pattern = match[ 0 ];
		var prefix = format.slice( 0, match.index );
		var suffix = format.slice( match.index + pattern.length );
		var dot = pattern.indexOf( '.' );
		var intPat = dot === -1 ? pattern : pattern.slice( 0, dot );
		var decPat = dot === -1 ? '' : pattern.slice( dot + 1 ).replace( /,/g, '' );

		var scale = 0;
		while ( intPat && ',' === intPat.charAt( intPat.length - 1 ) ) {
			scale++;
			intPat = intPat.slice( 0, -1 );
		}

		var grouping = intPat.indexOf( ',' ) !== -1;
		var minInt = ( intPat.match( /0/g ) || [] ).length;
		var minDec = ( decPat.match( /0/g ) || [] ).length;
		var maxDec = decPat.length;

		var number = Number( value ) / Math.pow( 1000, scale );
		var negative = number < 0;
		var fixed = Math.abs( number ).toFixed( maxDec );
		var pieces = fixed.split( '.' );
		var intPart = pieces[ 0 ];
		var decPart = pieces[ 1 ] || '';

		while ( decPart.length > minDec && '0' === decPart.charAt( decPart.length - 1 ) ) {
			decPart = decPart.slice( 0, -1 );
		}

		intPart = intPart.replace( /^0+/, '' );
		while ( intPart.length < Math.max( 1, minInt ) ) {
			intPart = '0' + intPart;
		}

		if ( grouping ) {
			intPart = intPart.replace( /\B(?=(\d{3})+(?!\d))/g, ',' );
		}

		return prefix + ( negative ? '-' : '' ) + intPart + ( decPart ? '.' + decPart : '' ) + suffix;
	}

	/**
	 * Replace {y}, {indexLabel}, {label}, #percent and #total placeholders.
	 *
	 * @param {string} template Template.
	 * @param {Object} slice    Slice model.
	 * @param {Object} state    Chart state.
	 * @return {string}
	 */
	function fillTemplate( template, slice, state ) {
		return String( template || '' ).replace( /\{y\}|\{indexLabel\}|\{label\}|\{name\}|#percent|#total/g, function ( token ) {
			if ( '{y}' === token ) {
				return formatNumber( slice.y, state.valueFormat );
			}
			if ( '#percent' === token ) {
				return formatNumber( slice.percent, '#0.##' );
			}
			if ( '#total' === token ) {
				return formatNumber( state.total, state.valueFormat );
			}
			return slice.label;
		} );
	}

	/**
	 * @param {string} name  Tag.
	 * @param {Object} attrs Attributes.
	 * @return {SVGElement}
	 */
	function svgEl( name, attrs ) {
		var el = document.createElementNS( SVG_NS, name );
		Object.keys( attrs || {} ).forEach( function ( key ) {
			el.setAttribute( key, attrs[ key ] );
		} );
		return el;
	}

	/**
	 * @param {number} cx    Centre x.
	 * @param {number} cy    Centre y.
	 * @param {number} r     Radius.
	 * @param {number} angle Radians.
	 * @return {number[]}
	 */
	function polar( cx, cy, r, angle ) {
		return [ cx + r * Math.cos( angle ), cy + r * Math.sin( angle ) ];
	}

	/**
	 * SVG path for a pie or doughnut slice. A full turn is split in two
	 * arcs because a single SVG arc cannot start and end at the same point.
	 *
	 * @return {string}
	 */
	function slicePath( cx, cy, r, ri, a0, a1 ) {
		if ( a1 - a0 >= TAU - 1e-6 ) {
			var mid = a0 + Math.PI;
			return slicePath( cx, cy, r, ri, a0, mid ) + ' ' + slicePath( cx, cy, r, ri, mid, a1 );
		}

		var large = a1 - a0 > Math.PI ? 1 : 0;
		var o0 = polar( cx, cy, r, a0 );
		var o1 = polar( cx, cy, r, a1 );
		var d = '';

		if ( ri > 0 ) {
			var i0 = polar( cx, cy, ri, a0 );
			var i1 = polar( cx, cy, ri, a1 );
			d = 'M' + o0[ 0 ] + ' ' + o0[ 1 ] +
				' A' + r + ' ' + r + ' 0 ' + large + ' 1 ' + o1[ 0 ] + ' ' + o1[ 1 ] +
				' L' + i1[ 0 ] + ' ' + i1[ 1 ] +
				' A' + ri + ' ' + ri + ' 0 ' + large + ' 0 ' + i0[ 0 ] + ' ' + i0[ 1 ] + ' Z';
		} else {
			d = 'M' + cx + ' ' + cy +
				' L' + o0[ 0 ] + ' ' + o0[ 1 ] +
				' A' + r + ' ' + r + ' 0 ' + large + ' 1 ' + o1[ 0 ] + ' ' + o1[ 1 ] + ' Z';
		}

		return d;
	}

	/**
	 * Spread labels on one side so they do not overlap.
	 *
	 * @param {Object[]} labels Label models (y is adjusted in place).
	 * @param {number}   gap    Minimum vertical distance.
	 * @param {number}   height Plot height.
	 */
	function spreadLabels( labels, gap, height ) {
		labels.sort( function ( a, b ) {
			return a.y - b.y;
		} );

		var i;
		var n = labels.length;

		// Push down to remove overlaps…
		for ( i = 1; i < n; i++ ) {
			labels[ i ].y = Math.max( labels[ i ].y, labels[ i - 1 ].y + gap );
		}

		// …then pull back up from the bottom edge if the stack overflows.
		if ( n ) {
			labels[ n - 1 ].y = Math.min( labels[ n - 1 ].y, height - gap / 2 );
			for ( i = n - 2; i >= 0; i-- ) {
				labels[ i ].y = Math.min( labels[ i ].y, labels[ i + 1 ].y - gap );
			}
			labels[ 0 ].y = Math.max( labels[ 0 ].y, gap / 2 );
		}
	}

	/**
	 * Show the tooltip for a slice.
	 *
	 * @param {Object} state   Chart state.
	 * @param {Object} slice   Slice model.
	 * @param {number} x       X relative to the canvas.
	 * @param {number} y       Y relative to the canvas.
	 */
	function showTooltip( state, slice, x, y ) {
		var tip = state.tooltip;
		if ( ! tip || ! state.tooltipTemplate ) {
			return;
		}

		tip.textContent = fillTemplate( state.tooltipTemplate, slice, state );
		tip.style.setProperty( '--toaew-pie-tip-accent', slice.color );
		tip.hidden = false;

		var maxX = state.canvas.clientWidth - tip.offsetWidth - 4;
		var left = Math.max( 4, Math.min( maxX, x + 14 ) );
		var top = Math.max( 4, y - tip.offsetHeight - 10 );

		tip.style.left = left + 'px';
		tip.style.top = top + 'px';
	}

	/**
	 * @param {Object} state Chart state.
	 */
	function hideTooltip( state ) {
		if ( state.tooltip ) {
			state.tooltip.hidden = true;
		}
	}

	/**
	 * Measure the widest label and the label font size (labels are styled
	 * by the Legend typography control, so this must read real CSS).
	 *
	 * @param {Element}  plot  Plot container.
	 * @param {string[]} texts Label strings.
	 * @return {{width: number, fontSize: number}}
	 */
	function measureLabels( plot, texts ) {
		var svg = svgEl( 'svg', { width: '0', height: '0', style: 'position:absolute;visibility:hidden' } );
		var width = 0;
		var fontSize = 12;

		plot.appendChild( svg );

		texts.forEach( function ( text, i ) {
			var el = svgEl( 'text', { class: 'toaew-pie__label' } );
			el.textContent = text;
			svg.appendChild( el );
			if ( 0 === i ) {
				fontSize = parseFloat( window.getComputedStyle( el ).fontSize ) || 12;
			}
			width = Math.max( width, el.getComputedTextLength ? el.getComputedTextLength() : text.length * fontSize * 0.6 );
		} );

		plot.removeChild( svg );

		return { width: width, fontSize: fontSize };
	}

	/**
	 * Draw (or redraw) the chart at the current size and animation progress.
	 *
	 * @param {Object} state Chart state.
	 */
	function draw( state ) {
		var plot = state.plot;
		var w = plot.clientWidth;
		var h = plot.clientHeight;

		if ( ! w || ! h ) {
			return;
		}

		var series = state.series;
		var hasLabels = !! series.indexLabel;
		var explode = !! series.explodeOnClick;
		var labelTexts = [];
		var fontSize = 12;
		var r = Math.min( w, h ) / 2 - 6;

		if ( hasLabels ) {
			labelTexts = state.slices.map( function ( slice ) {
				return fillTemplate( series.indexLabel, slice, state );
			} );

			// Cache per size: draw() runs every animation frame.
			var key = w + 'x' + h;
			if ( ! state.labelMeasure || state.labelMeasure.key !== key ) {
				state.labelMeasure = measureLabels( plot, labelTexts );
				state.labelMeasure.key = key;
			}
			var measure = state.labelMeasure;
			fontSize = measure.fontSize;

			// Leader line (~26px) + widest label on each side of the pie.
			var labelled = Math.min( w / 2 - measure.width - 30, h / 2 - 24 );

			// Not enough room (narrow phones): drop outside labels and let the
			// legend + tooltips carry the information instead of clipping text.
			if ( labelled < Math.min( w, h ) * 0.2 ) {
				hasLabels = false;
			} else {
				r = labelled;
			}
		}

		var offset = explode ? r * 0.08 : 0;
		r = Math.max( 24, r - offset );

		var ri = r * Math.max( 0, Math.min( 90, Number( series.innerRadius ) || 0 ) ) / 100;
		var cx = w / 2;
		var cy = h / 2;
		var progress = state.progress;
		var angle = ( Number( series.startAngle ) || 0 ) * Math.PI / 180;

		var svg = svgEl( 'svg', {
			class: 'toaew-pie__svg',
			width: String( w ),
			height: String( h ),
			viewBox: '0 0 ' + w + ' ' + h,
			focusable: 'false',
		} );

		var slicesGroup = svgEl( 'g', { class: 'toaew-pie__slices' } );
		var labelsGroup = svgEl( 'g', { class: 'toaew-pie__labels', 'aria-hidden': 'true' } );
		var labelModels = [];

		svg.appendChild( slicesGroup );
		svg.appendChild( labelsGroup );

		state.slices.forEach( function ( slice, index ) {
			var sweep = ( slice.y / state.total ) * TAU * progress;
			var a0 = angle;
			var a1 = angle + sweep;
			var mid = ( a0 + a1 ) / 2;
			angle = a1;

			if ( sweep <= 0 ) {
				return;
			}

			var isOut = state.exploded[ index ];
			var dx = isOut ? Math.cos( mid ) * offset : 0;
			var dy = isOut ? Math.sin( mid ) * offset : 0;

			var path = svgEl( 'path', {
				class: 'toaew-pie__slice' + ( isOut ? ' is-exploded' : '' ),
				d: slicePath( cx, cy, r, ri, a0, a1 ),
				transform: 'translate(' + dx + ' ' + dy + ')',
			} );

			// style (not the fill attribute) so var(--e-global-color-…) works.
			path.style.fill = slice.color;

			if ( explode ) {
				path.setAttribute( 'tabindex', '0' );
				path.setAttribute( 'role', 'button' );
				path.setAttribute( 'aria-pressed', isOut ? 'true' : 'false' );
			} else {
				path.setAttribute( 'aria-hidden', 'true' );
			}

			path.setAttribute( 'aria-label', slice.label + ': ' + formatNumber( slice.y, state.valueFormat ) + ' (' + formatNumber( slice.percent, '#0.##' ) + '%)' );
			path.setAttribute( 'data-index', String( index ) );
			slicesGroup.appendChild( path );

			if ( hasLabels && progress >= 1 ) {
				var right = Math.cos( mid ) >= 0;
				var p1 = polar( cx + dx, cy + dy, r, mid );
				var p2 = polar( cx + dx, cy + dy, r + 12, mid );

				labelModels.push( {
					right: right,
					x1: p1[ 0 ],
					y1: p1[ 1 ],
					x2: p2[ 0 ],
					y2: p2[ 1 ],
					y: p2[ 1 ],
					text: labelTexts[ index ],
				} );
			}
		} );

		if ( labelModels.length ) {
			var gap = fontSize * 1.35;

			[ true, false ].forEach( function ( side ) {
				spreadLabels( labelModels.filter( function ( m ) {
					return m.right === side;
				} ), gap, h );
			} );

			labelModels.forEach( function ( m ) {
				var xEnd = m.right ? Math.max( m.x2, cx + r + 8 ) + 10 : Math.min( m.x2, cx - r - 8 ) - 10;

				labelsGroup.appendChild( svgEl( 'polyline', {
					class: 'toaew-pie__leader',
					points: m.x1 + ',' + m.y1 + ' ' + m.x2 + ',' + m.y + ' ' + xEnd + ',' + m.y,
					fill: 'none',
				} ) );

				var text = svgEl( 'text', {
					class: 'toaew-pie__label',
					x: String( xEnd + ( m.right ? 4 : -4 ) ),
					y: String( m.y ),
					'text-anchor': m.right ? 'start' : 'end',
					'dominant-baseline': 'middle',
				} );
				text.textContent = m.text;
				labelsGroup.appendChild( text );
			} );
		}

		plot.textContent = '';
		plot.appendChild( svg );
	}

	/**
	 * Run the sweep-in animation.
	 *
	 * @param {Object} state Chart state.
	 */
	function animate( state ) {
		var start = null;

		function frame( now ) {
			if ( ! state.plot.isConnected ) {
				return;
			}
			if ( null === start ) {
				start = now;
			}

			var t = Math.min( 1, ( now - start ) / ANIM_MS );
			state.progress = 1 - Math.pow( 1 - t, 3 );
			draw( state );

			if ( t < 1 ) {
				window.requestAnimationFrame( frame );
			}
		}

		window.requestAnimationFrame( frame );
	}

	/**
	 * Wire pointer / keyboard interaction (delegated on the plot).
	 *
	 * @param {Object} state Chart state.
	 */
	function bindEvents( state ) {
		var plot = state.plot;

		function sliceFrom( target ) {
			var path = target && target.closest ? target.closest( '.toaew-pie__slice' ) : null;
			if ( ! path ) {
				return null;
			}
			var index = parseInt( path.getAttribute( 'data-index' ), 10 );
			return isNaN( index ) ? null : { index: index, path: path };
		}

		function relative( clientX, clientY ) {
			var rect = state.canvas.getBoundingClientRect();
			return [ clientX - rect.left, clientY - rect.top ];
		}

		function toggle( index ) {
			if ( ! state.series.explodeOnClick ) {
				return;
			}
			state.exploded[ index ] = ! state.exploded[ index ];
			draw( state );
		}

		plot.addEventListener( 'pointermove', function ( e ) {
			var hit = sliceFrom( e.target );
			if ( ! hit ) {
				hideTooltip( state );
				return;
			}
			var pos = relative( e.clientX, e.clientY );
			showTooltip( state, state.slices[ hit.index ], pos[ 0 ], pos[ 1 ] );
		} );

		plot.addEventListener( 'pointerleave', function () {
			hideTooltip( state );
		} );

		plot.addEventListener( 'click', function ( e ) {
			var hit = sliceFrom( e.target );
			if ( ! hit ) {
				return;
			}
			toggle( hit.index );
			var pos = relative( e.clientX, e.clientY );
			showTooltip( state, state.slices[ hit.index ], pos[ 0 ], pos[ 1 ] );
		} );

		plot.addEventListener( 'keydown', function ( e ) {
			if ( 'Enter' !== e.key && ' ' !== e.key ) {
				return;
			}
			var hit = sliceFrom( e.target );
			if ( ! hit ) {
				return;
			}
			e.preventDefault();
			toggle( hit.index );
			var focusTarget = plot.querySelector( '.toaew-pie__slice[data-index="' + hit.index + '"]' );
			if ( focusTarget ) {
				focusTarget.focus();
			}
		} );

		plot.addEventListener( 'focusin', function ( e ) {
			var hit = sliceFrom( e.target );
			if ( ! hit ) {
				return;
			}
			var box = hit.path.getBoundingClientRect();
			var pos = relative( box.left + box.width / 2, box.top + box.height / 2 );
			showTooltip( state, state.slices[ hit.index ], pos[ 0 ], pos[ 1 ] );
		} );

		plot.addEventListener( 'focusout', function () {
			hideTooltip( state );
		} );
	}

	/**
	 * Initialise one widget instance (no-op when already initialised).
	 *
	 * @param {Element} root Widget root.
	 */
	function initRoot( root ) {
		var canvas = root.querySelector( CANVAS );
		var plot = root.querySelector( PLOT );

		if ( ! canvas || ! plot || root.getAttribute( 'data-toaew-pie-init' ) === '1' ) {
			return;
		}

		var config;
		try {
			config = JSON.parse( canvas.getAttribute( 'data-chart-config' ) || 'null' );
		} catch ( error ) {
			config = null;
		}

		var series = config && config.data && config.data[ 0 ];
		if ( ! series || ! series.dataPoints || ! series.dataPoints.length ) {
			return;
		}

		root.setAttribute( 'data-toaew-pie-init', '1' );

		var total = 0;
		series.dataPoints.forEach( function ( p ) {
			total += Math.max( 0, Number( p.y ) || 0 );
		} );

		if ( total <= 0 ) {
			return;
		}

		var state = {
			root: root,
			canvas: canvas,
			plot: plot,
			tooltip: root.querySelector( TOOLTIP ),
			series: series,
			total: total,
			valueFormat: series.yValueFormatString,
			tooltipTemplate: series.toolTipContent,
			exploded: {},
			progress: 1,
			slices: series.dataPoints.map( function ( p ) {
				var y = Math.max( 0, Number( p.y ) || 0 );
				return {
					y: y,
					label: String( p.indexLabel || '' ),
					color: p.color || '#6D78AD',
					percent: ( y / total ) * 100,
				};
			} ),
		};

		bindEvents( state );

		var reduced = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var shouldAnimate = config.animationEnabled && ! reduced;

		if ( shouldAnimate && 'IntersectionObserver' in window ) {
			state.progress = 0;
			draw( state );
			var io = new window.IntersectionObserver( function ( entries ) {
				if ( entries.some( function ( entry ) {
					return entry.isIntersecting;
				} ) ) {
					io.disconnect();
					animate( state );
				}
			}, { threshold: 0.2 } );
			io.observe( plot );
		} else if ( shouldAnimate ) {
			state.progress = 0;
			animate( state );
		} else {
			draw( state );
		}

		// Redraw when the plot box changes size (responsive height, legend
		// moving under the chart on phones, hidden tabs becoming visible…).
		var pending = false;
		var schedule = function () {
			if ( pending ) {
				return;
			}
			pending = true;
			window.requestAnimationFrame( function () {
				pending = false;
				if ( plot.isConnected ) {
					draw( state );
				}
			} );
		};

		if ( 'ResizeObserver' in window ) {
			var ro = new window.ResizeObserver( function () {
				if ( ! plot.isConnected ) {
					ro.disconnect();
					return;
				}
				schedule();
			} );
			ro.observe( plot );
		} else {
			window.addEventListener( 'resize', schedule );
		}
	}

	/**
	 * Scan and init all chart instances.
	 */
	function boot() {
		Array.prototype.forEach.call( document.querySelectorAll( ROOT ), initRoot );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}

	var elementorHookRegistered = false;

	/**
	 * Register Elementor frontend hook (editor preview re-renders).
	 *
	 * @return {boolean}
	 */
	function registerElementorHook() {
		if ( elementorHookRegistered ) {
			return true;
		}

		if ( typeof window.elementorFrontend === 'undefined' || ! window.elementorFrontend.hooks ) {
			return false;
		}

		window.elementorFrontend.hooks.addAction(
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

	if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/frontend/init', registerElementorHook );
	}

	registerElementorHook();
} )();
