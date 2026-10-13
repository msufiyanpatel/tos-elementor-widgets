/**
 * TO Chart — SVG bar / line / area renderer.
 */
( function () {
	'use strict';

	var T = window.TOAEW;
	var NS = 'http://www.w3.org/2000/svg';
	var ANIM_MS = 900;

	function el( name, attrs ) {
		var node = document.createElementNS( NS, name );
		Object.keys( attrs || {} ).forEach( function ( k ) {
			node.setAttribute( k, attrs[ k ] );
		} );
		return node;
	}

	/**
	 * "Nice" axis: rounded step so ticks land on 1/2/2.5/5 × 10^n.
	 */
	function niceScale( min, max, ticks ) {
		if ( min === max ) {
			max = min + 1;
		}
		var raw = ( max - min ) / Math.max( 1, ticks );
		var mag = Math.pow( 10, Math.floor( Math.log10( raw ) ) );
		var norm = raw / mag;
		var step = ( norm <= 1 ? 1 : norm <= 2 ? 2 : norm <= 2.5 ? 2.5 : norm <= 5 ? 5 : 10 ) * mag;
		return {
			min: Math.floor( min / step ) * step,
			max: Math.ceil( max / step ) * step,
			step: step,
		};
	}

	/**
	 * Smooth path through points (Catmull-Rom converted to cubic Béziers,
	 * tension 0.5) or a straight polyline.
	 */
	function linePath( pts, smooth ) {
		if ( ! pts.length ) {
			return '';
		}
		var d = 'M' + pts[ 0 ][ 0 ] + ' ' + pts[ 0 ][ 1 ];
		for ( var i = 1; i < pts.length; i++ ) {
			if ( ! smooth ) {
				d += ' L' + pts[ i ][ 0 ] + ' ' + pts[ i ][ 1 ];
				continue;
			}
			var p0 = pts[ i - 2 ] || pts[ i - 1 ];
			var p1 = pts[ i - 1 ];
			var p2 = pts[ i ];
			var p3 = pts[ i + 1 ] || p2;
			var c1x = p1[ 0 ] + ( p2[ 0 ] - p0[ 0 ] ) / 6;
			var c1y = p1[ 1 ] + ( p2[ 1 ] - p0[ 1 ] ) / 6;
			var c2x = p2[ 0 ] - ( p3[ 0 ] - p1[ 0 ] ) / 6;
			var c2y = p2[ 1 ] - ( p3[ 1 ] - p1[ 1 ] ) / 6;
			d += ' C' + c1x + ' ' + c1y + ' ' + c2x + ' ' + c2y + ' ' + p2[ 0 ] + ' ' + p2[ 1 ];
		}
		return d;
	}

	function roundedBar( x, y, w, h, r ) {
		r = Math.max( 0, Math.min( r, w / 2, Math.abs( h ) ) );
		if ( h <= 0 || r === 0 ) {
			return 'M' + x + ' ' + y + 'h' + w + 'v' + h + 'h' + -w + 'Z';
		}
		return 'M' + x + ' ' + ( y + h ) +
			'V' + ( y + r ) + 'Q' + x + ' ' + y + ' ' + ( x + r ) + ' ' + y +
			'H' + ( x + w - r ) + 'Q' + ( x + w ) + ' ' + y + ' ' + ( x + w ) + ' ' + ( y + r ) +
			'V' + ( y + h ) + 'Z';
	}

	T.register( 'toaew-chart', '.toaew-chart', function ( root ) {
		var cfg = T.data( root, 'data-config' );
		var plot = root.querySelector( '.toaew-chart__plot' );
		var tip = root.querySelector( '.toaew-chart__tooltip' );

		if ( ! cfg || ! cfg.series || ! cfg.series.length || ! plot ) {
			return;
		}

		var n = cfg.labels.length;
		var progress = cfg.animate && ! T.reducedMotion() ? 0 : 1;
		var hoverIndex = -1;
		var geom = null;

		function value( s, i ) {
			var v = cfg.series[ s ].values[ i ];
			return 'number' === typeof v ? v : 0;
		}

		function extent() {
			var min = Infinity;
			var max = -Infinity;
			for ( var i = 0; i < n; i++ ) {
				var pos = 0;
				var neg = 0;
				for ( var s = 0; s < cfg.series.length; s++ ) {
					var v = value( s, i );
					if ( cfg.stacked ) {
						if ( v >= 0 ) {
							pos += v;
						} else {
							neg += v;
						}
					} else {
						min = Math.min( min, v );
						max = Math.max( max, v );
					}
				}
				if ( cfg.stacked ) {
					min = Math.min( min, neg );
					max = Math.max( max, pos );
				}
			}
			if ( cfg.zero ) {
				min = Math.min( 0, min );
				max = Math.max( 0, max );
			}
			return [ min, max ];
		}

		function draw() {
			var w = plot.clientWidth;
			var h = plot.clientHeight;
			if ( ! w || ! h ) {
				return;
			}

			var font = parseFloat( window.getComputedStyle( plot ).fontSize ) || 12;
			var ext = extent();
			var scale = niceScale( ext[ 0 ], ext[ 1 ], Math.max( 3, Math.round( h / 70 ) ) );
			var tickLabels = [];
			for ( var t = scale.min; t <= scale.max + scale.step / 2; t += scale.step ) {
				tickLabels.push( { v: t, text: T.formatNumber( t, cfg.format ) } );
			}

			var longest = tickLabels.reduce( function ( m, tk ) {
				return Math.max( m, tk.text.length );
			}, 1 );
			var left = Math.ceil( longest * font * 0.62 ) + 10;
			var top = font;
			var bottom = font * 2.2;
			var right = 8;
			var pw = Math.max( 10, w - left - right );
			var ph = Math.max( 10, h - top - bottom );
			var band = pw / n;

			function y( v ) {
				return top + ph - ( v - scale.min ) / ( scale.max - scale.min ) * ph;
			}

			geom = { left: left, top: top, pw: pw, ph: ph, band: band, y: y };

			var svg = el( 'svg', { class: 'toaew-chart__svg', width: w, height: h, viewBox: '0 0 ' + w + ' ' + h, focusable: 'false', 'aria-hidden': 'true' } );

			// Grid + Y labels.
			tickLabels.forEach( function ( tk ) {
				var yy = Math.round( y( tk.v ) ) + 0.5;
				if ( cfg.grid ) {
					svg.appendChild( el( 'line', { class: 'toaew-chart__grid-line', x1: left, x2: left + pw, y1: yy, y2: yy } ) );
				}
				var label = el( 'text', { class: 'toaew-chart__axis-label', x: left - 8, y: yy, 'text-anchor': 'end', 'dominant-baseline': 'middle' } );
				label.textContent = tk.text;
				svg.appendChild( label );
			} );

			var zeroY = Math.round( y( Math.max( scale.min, Math.min( scale.max, 0 ) ) ) ) + 0.5;
			svg.appendChild( el( 'line', { class: 'toaew-chart__baseline', x1: left, x2: left + pw, y1: zeroY, y2: zeroY } ) );

			// X labels (thinned when crowded).
			var maxLabel = cfg.labels.reduce( function ( m, l ) {
				return Math.max( m, String( l ).length );
			}, 1 ) * font * 0.62 + 8;
			var every = Math.max( 1, Math.ceil( maxLabel / band ) );
			cfg.labels.forEach( function ( l, i ) {
				if ( i % every ) {
					return;
				}
				var label = el( 'text', { class: 'toaew-chart__axis-label', x: left + band * ( i + 0.5 ), y: top + ph + font * 1.4, 'text-anchor': 'middle' } );
				label.textContent = l;
				svg.appendChild( label );
			} );

			if ( hoverIndex >= 0 ) {
				if ( 'bar' === cfg.type ) {
					svg.appendChild( el( 'rect', { class: 'toaew-chart__band', x: left + band * hoverIndex, y: top, width: band, height: ph } ) );
				} else {
					var gx = left + band * ( hoverIndex + 0.5 );
					svg.appendChild( el( 'line', { class: 'toaew-chart__guide', x1: gx, x2: gx, y1: top, y2: top + ph } ) );
				}
			}

			var count = cfg.series.length;

			if ( 'bar' === cfg.type ) {
				var inner = band * 0.72;
				var barW = cfg.stacked ? inner : inner / count;
				for ( var i = 0; i < n; i++ ) {
					var posBase = 0;
					var negBase = 0;
					for ( var s = 0; s < count; s++ ) {
						var v = value( s, i ) * progress;
						var x = left + band * i + ( band - inner ) / 2 + ( cfg.stacked ? 0 : s * barW );
						var from = cfg.stacked ? ( v >= 0 ? posBase : negBase ) : 0;
						var to = from + v;
						if ( cfg.stacked ) {
							if ( v >= 0 ) {
								posBase = to;
							} else {
								negBase = to;
							}
						}
						var y1 = y( Math.max( from, to ) );
						var y2 = y( Math.min( from, to ) );
						var isTop = ! cfg.stacked || s === count - 1;
						svg.appendChild( el( 'path', {
							d: roundedBar( x + ( cfg.stacked ? 0 : 1 ), y1, Math.max( 1, barW - ( cfg.stacked ? 0 : 2 ) ), Math.max( 0, y2 - y1 ), isTop && v >= 0 ? cfg.radius : 0 ),
							fill: cfg.series[ s ].color,
							style: 'fill:' + cfg.series[ s ].color,
						} ) );
					}
				}
			} else {
				var stackBase = new Array( n ).fill( 0 );
				var clipId = 'toaew-chart-clip-' + Math.random().toString( 36 ).slice( 2 );
				var defs = el( 'defs' );
				var clip = el( 'clipPath', { id: clipId } );
				clip.appendChild( el( 'rect', { x: left - 10, y: 0, width: ( pw + 20 ) * progress, height: h } ) );
				defs.appendChild( clip );
				svg.appendChild( defs );
				var group = el( 'g', { 'clip-path': 'url(#' + clipId + ')' } );
				var layers = [];

				for ( var s2 = 0; s2 < count; s2++ ) {
					var pts = [];
					var basePts = [];
					for ( var j = 0; j < n; j++ ) {
						var base = cfg.stacked ? stackBase[ j ] : 0;
						var top2 = base + value( s2, j );
						pts.push( [ left + band * ( j + 0.5 ), y( top2 ) ] );
						basePts.push( [ left + band * ( j + 0.5 ), y( cfg.stacked ? base : Math.max( scale.min, 0 ) ) ] );
						if ( cfg.stacked ) {
							stackBase[ j ] = top2;
						}
					}
					layers.push( { pts: pts, base: basePts, color: cfg.series[ s2 ].color } );
				}

				layers.forEach( function ( layer ) {
					if ( 'area' === cfg.type ) {
						var back = layer.base.slice().reverse();
						var d = linePath( layer.pts, cfg.smooth ) + ' L' + back[ 0 ][ 0 ] + ' ' + back[ 0 ][ 1 ] + linePath( back, cfg.smooth ).replace( /^M[^A-Z]*/, '' ) + ' Z';
						group.appendChild( el( 'path', { d: d, style: 'fill:' + layer.color + ';fill-opacity:0.18' } ) );
					}
					group.appendChild( el( 'path', { d: linePath( layer.pts, cfg.smooth ), fill: 'none', style: 'stroke:' + layer.color + ';stroke-width:' + cfg.lineWidth + 'px;stroke-linejoin:round;stroke-linecap:round' } ) );
					if ( cfg.points ) {
						layer.pts.forEach( function ( p, k ) {
							group.appendChild( el( 'circle', { class: 'toaew-chart__point', cx: p[ 0 ], cy: p[ 1 ], r: k === hoverIndex ? 5 : 3.5, style: 'fill:' + layer.color } ) );
						} );
					}
				} );
				svg.appendChild( group );
			}

			var old = plot.querySelector( '.toaew-chart__svg' );
			if ( old ) {
				plot.replaceChild( svg, old );
			} else {
				plot.insertBefore( svg, tip );
			}
		}

		function showTip( index, clientX ) {
			if ( ! tip || ! geom ) {
				return;
			}
			var html = document.createDocumentFragment();
			var head = document.createElement( 'strong' );
			head.textContent = cfg.labels[ index ];
			html.appendChild( head );
			cfg.series.forEach( function ( s, k ) {
				var row = document.createElement( 'div' );
				row.className = 'toaew-chart__tooltip-row';
				var sw = document.createElement( 'span' );
				sw.className = 'toaew-chart__swatch';
				sw.style.background = s.color;
				var name = document.createElement( 'span' );
				name.textContent = s.name;
				var val = document.createElement( 'b' );
				val.textContent = T.formatNumber( value( k, index ), cfg.format );
				row.appendChild( sw );
				row.appendChild( name );
				row.appendChild( val );
				html.appendChild( row );
			} );
			tip.textContent = '';
			tip.appendChild( html );
			tip.hidden = false;
			var rect = plot.getBoundingClientRect();
			var x = clientX - rect.left;
			var left = x + 14 + tip.offsetWidth > plot.clientWidth ? x - 14 - tip.offsetWidth : x + 14;
			tip.style.left = Math.max( 0, left ) + 'px';
			tip.style.top = geom.top + 'px';
		}

		plot.addEventListener( 'pointermove', function ( e ) {
			if ( ! geom ) {
				return;
			}
			var rect = plot.getBoundingClientRect();
			var x = e.clientX - rect.left - geom.left;
			var index = Math.floor( x / geom.band );
			if ( index < 0 || index >= n ) {
				plot.dispatchEvent( new window.Event( 'pointerleave' ) );
				return;
			}
			if ( index !== hoverIndex ) {
				hoverIndex = index;
				draw();
			}
			showTip( index, e.clientX );
		} );

		plot.addEventListener( 'pointerleave', function () {
			hoverIndex = -1;
			if ( tip ) {
				tip.hidden = true;
			}
			draw();
		} );

		draw();

		if ( 'ResizeObserver' in window ) {
			new window.ResizeObserver( function () {
				if ( plot.isConnected ) {
					draw();
				}
			} ).observe( plot );
		}

		if ( progress < 1 ) {
			T.inView( plot, function () {
				var t0 = null;
				function frame( now ) {
					if ( ! plot.isConnected ) {
						return;
					}
					if ( null === t0 ) {
						t0 = now;
					}
					var t = Math.min( 1, ( now - t0 ) / ANIM_MS );
					progress = 1 - Math.pow( 1 - t, 3 );
					draw();
					if ( t < 1 ) {
						window.requestAnimationFrame( frame );
					}
				}
				window.requestAnimationFrame( frame );
			}, 0.25 );
		}
	} );
}() );
