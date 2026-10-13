/**
 * TO Scroll Image Sequence — canvas frame scrubber.
 *
 * Loading strategy: start when the widget is within ~1.5 screens, load the
 * first and last frames, then progressively finer strides (every 16th, 8th,
 * … frame) with limited concurrency. Drawing always uses the nearest frame
 * that has finished loading, so scrubbing works immediately.
 */
( function () {
	'use strict';

	var CONCURRENCY = 6;
	var T = window.TOAEW;

	function isPhone() {
		return T.isMobile();
	}

	/**
	 * Indices in progressive order: ends first, then halving strides.
	 *
	 * @param {number} count Frame count.
	 * @return {number[]}
	 */
	function loadOrder( count ) {
		var order = [ 0 ];
		var seen = { 0: true };

		if ( count > 1 ) {
			order.push( count - 1 );
			seen[ count - 1 ] = true;
		}

		for ( var stride = 16; stride >= 1; stride = stride / 2 ) {
			for ( var i = 0; i < count; i += stride ) {
				if ( ! seen[ i ] ) {
					seen[ i ] = true;
					order.push( i );
				}
			}
		}

		return order;
	}

	T.register( 'toaew-image-sequence', '.toaew-iseq', function ( root ) {
		var config = T.data( root, 'data-config' );
		var stage = root.querySelector( '.toaew-iseq__stage' );
		var canvas = root.querySelector( '.toaew-iseq__canvas' );
		var ctx = canvas && canvas.getContext ? canvas.getContext( '2d' ) : null;

		if ( ! config || ! config.frames || ! config.frames.length || ! ctx ) {
			return;
		}

		var step = isPhone() ? config.mobileStep : ( config.desktopStep || 1 );
		var urls = config.frames;
		if ( step > 1 ) {
			urls = urls.filter( function ( url, i ) {
				return i % step === 0 || i === config.frames.length - 1;
			} );
		}

		var count = urls.length;
		var images = new Array( count );
		var loaded = new Array( count );
		var loadedCount = 0;
		var current = -1;
		var captions = Array.prototype.slice.call( root.querySelectorAll( '.toaew-iseq__caption' ) );
		var reduced = T.reducedMotion();

		function sizeCanvas() {
			var ratio = Math.min( window.devicePixelRatio || 1, isPhone() ? 1.5 : 2 );
			var w = Math.max( 1, Math.round( stage.clientWidth * ratio ) );
			var h = Math.max( 1, Math.round( stage.clientHeight * ratio ) );

			if ( canvas.width !== w || canvas.height !== h ) {
				canvas.width = w;
				canvas.height = h;
				current = -1;
			}
		}

		function nearestLoaded( index ) {
			for ( var d = 0; d < count; d++ ) {
				if ( index - d >= 0 && loaded[ index - d ] ) {
					return index - d;
				}
				if ( index + d < count && loaded[ index + d ] ) {
					return index + d;
				}
			}
			return -1;
		}

		function draw( index ) {
			var use = nearestLoaded( index );
			if ( use < 0 || use === current ) {
				return;
			}

			var img = images[ use ];
			var cw = canvas.width;
			var ch = canvas.height;
			var scale = 'contain' === config.fit
				? Math.min( cw / img.naturalWidth, ch / img.naturalHeight )
				: Math.max( cw / img.naturalWidth, ch / img.naturalHeight );
			var w = img.naturalWidth * scale;
			var h = img.naturalHeight * scale;

			ctx.clearRect( 0, 0, cw, ch );
			ctx.drawImage( img, ( cw - w ) / 2, ( ch - h ) / 2, w, h );
			current = use;
		}

		function progress() {
			// How far the sticky stage has travelled inside the tall root:
			// 0 before it pins, 1 when it un-pins at the end.
			var travel = root.offsetHeight - stage.offsetHeight;
			var offset = stage.getBoundingClientRect().top - root.getBoundingClientRect().top;

			return travel > 0 ? T.clamp( offset / travel, 0, 1 ) : 0;
		}

		function targetIndex() {
			if ( reduced ) {
				return 'first' === config.reduced ? 0 : count - 1;
			}
			return Math.round( progress() * ( count - 1 ) );
		}

		function updateCaptions( p ) {
			captions.forEach( function ( caption ) {
				var start = parseFloat( caption.getAttribute( 'data-start' ) ) || 0;
				var end = parseFloat( caption.getAttribute( 'data-end' ) );
				caption.classList.toggle( 'is-visible', p >= start && p <= ( isNaN( end ) ? 1 : end ) );
			} );
		}

		function update( resized ) {
			if ( resized ) {
				sizeCanvas();
			}
			draw( targetIndex() );
			if ( ! reduced ) {
				updateCaptions( progress() );
			}
		}

		function onLoaded( index ) {
			loaded[ index ] = true;
			loadedCount++;
			root.style.setProperty( '--toaew-iseq-loaded', ( loadedCount / count * 100 ).toFixed( 1 ) + '%' );
			if ( loadedCount >= count ) {
				root.classList.add( 'is-loaded' );
			}
			// Redraw if this frame is closer to the target than what is shown.
			current = -1;
			draw( targetIndex() );
		}

		function startLoading() {
			var queue = reduced ? [ targetIndex() ] : loadOrder( count );
			var active = 0;

			function next() {
				while ( active < CONCURRENCY && queue.length ) {
					( function ( index ) {
						var img = new window.Image();
						active++;
						img.decoding = 'async';
						img.onload = function () {
							active--;
							images[ index ] = img;
							onLoaded( index );
							next();
						};
						img.onerror = function () {
							active--;
							loadedCount++;
							next();
						};
						img.src = urls[ index ];
					}( queue.shift() ) );
				}
			}

			next();
		}

		if ( reduced ) {
			root.classList.add( 'toaew-iseq--static', 'is-loaded' );
		} else {
			T.ensureSticky( root );
		}

		sizeCanvas();
		T.onFrame( root, update );

		if ( 'IntersectionObserver' in window ) {
			var io = new window.IntersectionObserver( function ( entries ) {
				if ( entries.some( function ( e ) {
					return e.isIntersecting;
				} ) ) {
					io.disconnect();
					startLoading();
				}
			}, { rootMargin: '150% 0px' } );
			io.observe( root );
		} else {
			startLoading();
		}

		if ( 'ResizeObserver' in window ) {
			new window.ResizeObserver( function () {
				if ( root.isConnected ) {
					sizeCanvas();
					draw( targetIndex() );
				}
			} ).observe( stage );
		}
	} );
}() );
