/**
 * TOS Color Pop Sections.
 *
 * The next section sits on top of the current one, cut down by a clip-path to
 * the size and position of the shape, so the "dot" is the next section seen
 * through a small hole. Growing the hole until it covers the stage is the pop.
 *
 * Scroll modes tie the change to the scroll position (a tap on the shape just
 * scrolls to the next section); tap and hover modes play it on a timer.
 *
 * The shape can sit at a set position, or on an element in the section, such
 * as the placeholder printed after the title so it reads as the full stop.
 */
( function () {
	'use strict';

	var T = window.TOAEW;
	var INTERACTIVE = 'a, button, input, select, textarea, label, summary, [role="button"]';

	/**
	 * Smallest distance from the centre of a 0–100 polygon to its outline, as a
	 * share of half the box: once half the box × this ratio exceeds the distance
	 * to the stage's farthest corner, the polygon covers the stage.
	 *
	 * @param {Array} points Polygon points.
	 * @return {number}
	 */
	function innerRatio( points ) {
		var least = 50;
		points.forEach( function ( a, i ) {
			var b = points[ ( i + 1 ) % points.length ];
			var dx = b[ 0 ] - a[ 0 ];
			var dy = b[ 1 ] - a[ 1 ];
			var along = T.clamp( ( ( 50 - a[ 0 ] ) * dx + ( 50 - a[ 1 ] ) * dy ) / ( dx * dx + dy * dy || 1 ), 0, 1 );
			least = Math.min( least, Math.hypot( 50 - ( a[ 0 ] + along * dx ), 50 - ( a[ 1 ] + along * dy ) ) );
		} );
		return Math.max( least / 50, 0.05 );
	}

	T.register( 'toaew-color-pop', '.toaew-cpop', function ( root ) {
		if ( T.reducedMotion() ) {
			return;
		}

		var settings = T.data( root, 'data-settings' ) || {};
		var stage = root.querySelector( '.toaew-cpop__stage' );
		var panels = Array.prototype.slice.call( stage.querySelectorAll( ':scope > .toaew-cpop__panel' ) );
		var inners = panels.map( function ( panel ) {
			return panel.querySelector( '.toaew-cpop__inner' );
		} );
		var parts = inners.map( function ( inner, i ) {
			var title = inner.querySelector( '.toaew-cpop__title' );
			var rest = [];
			var eyebrow = inner.querySelector( '.toaew-cpop__eyebrow' );

			if ( title ) {
				Array.prototype.forEach.call( title.parentElement.children, function ( child ) {
					if ( child !== title && child !== eyebrow ) {
						rest.push( child );
					}
				} );
				if ( inner.querySelector( '.toaew-cpop__media' ) ) {
					rest.push( inner.querySelector( '.toaew-cpop__media' ) );
				}
			}

			return {
				inner: inner,
				title: title,
				eyebrow: eyebrow,
				rest: rest,
				lines: [],
				hint: panels[ i ].querySelector( '.toaew-cpop__hint' ),
				html: title ? title.innerHTML : '',
			};
		} );
		var dots = Array.prototype.slice.call( stage.querySelectorAll( '.toaew-cpop__dot' ) );
		var count = panels.length;
		var scrolls = root.classList.contains( 'toaew-cpop--scroll' );
		var forced = T.isEditMode() && settings.editor > 0 ? Math.min( settings.editor, count ) - 1 : -1;
		var metrics = [];
		var width = 0;
		var height = 0;
		var current = 0;
		var target = 0;
		var playing = false;
		var armed = true;
		var view = null;
		var pinTop = 0;
		var splitWidth = -1;
		var shown = null;
		var wanted = 0;
		var gliding = false;
		var nav = Array.prototype.slice.call( stage.querySelectorAll( '.toaew-cpop__nav-item' ) );
		var stacked = false;
		var peek = 0;
		var peekTo = 0;
		var peeking = false;
		var autoTimer = null;
		var pointerInside = false;
		var inScreen = true;

		root.classList.add( 'is-ready' );

		if ( scrolls ) {
			T.ensureSticky( root );
		}

		function next( index ) {
			if ( index + 1 < count ) {
				return index + 1;
			}
			return settings.loop && count > 1 ? 0 : -1;
		}

		/**
		 * Wrap each visual line of a title in a mask, for the line-by-line
		 * reveal. Runs again when the width changes, as the lines change too.
		 *
		 * @param {Object} part Section parts.
		 */
		function splitTitle( part ) {
			var title = part.title;

			part.lines = [];
			if ( ! title || 'lines' !== settings.anim ) {
				return;
			}

			title.innerHTML = part.html;

			var stop = title.querySelector( '.toaew-cpop__stop' );
			var words = title.textContent.trim().split( /\s+/ ).filter( Boolean );
			var spans = [];

			title.textContent = '';
			words.forEach( function ( word, i ) {
				var span = document.createElement( 'span' );
				span.textContent = word;
				if ( stop && i === words.length - 1 ) {
					span.style.whiteSpace = 'nowrap';
					span.appendChild( stop );
				}
				spans.push( span );
				title.appendChild( span );
				title.appendChild( document.createTextNode( ' ' ) );
			} );

			var groups = [];
			var lastTop = null;
			spans.forEach( function ( span ) {
				var top = span.offsetTop;
				if ( null === lastTop || top > lastTop + span.offsetHeight / 2 ) {
					groups.push( [] );
					lastTop = top;
				}
				groups[ groups.length - 1 ].push( span );
			} );

			title.textContent = '';
			groups.forEach( function ( group ) {
				var line = document.createElement( 'span' );
				var slide = document.createElement( 'span' );
				line.className = 'toaew-cpop__line';
				slide.className = 'toaew-cpop__slide';
				group.forEach( function ( span, i ) {
					slide.appendChild( span );
					if ( i < group.length - 1 ) {
						slide.appendChild( document.createTextNode( ' ' ) );
					}
				} );
				line.appendChild( slide );
				title.appendChild( line );
				part.lines.push( slide );
			} );
		}

		function clearReveal( part ) {
			part.inner.style.visibility = '';
			part.inner.style.opacity = '';
			part.inner.style.transform = '';
			part.lines.forEach( function ( line ) {
				line.style.transform = '';
			} );
			part.rest.concat( part.eyebrow || [] ).forEach( function ( el ) {
				el.style.opacity = '';
			} );
		}

		function measure() {
			var box = stage.getBoundingClientRect();
			width = box.width;
			height = box.height;
			pinTop = parseFloat( window.getComputedStyle( root ).getPropertyValue( '--toaew-cpop-top' ) ) || 0;

			parts.forEach( clearReveal );

			if ( splitWidth !== width ) {
				splitWidth = width;
				parts.forEach( splitTitle );
			}

			// A shape that sits on an element takes that element's place and size.
			dots.forEach( function ( dot, i ) {
				var anchor = dot.hasAttribute( 'data-anchored' ) ? panels[ i ].querySelector( '.toaew-cpop__stop, .toaew-cpop-dot' ) : null;
				var rect = anchor ? anchor.getBoundingClientRect() : null;

				dot.classList.toggle( 'is-anchored', !! rect );
				dot.style.left = rect ? ( rect.left + rect.width / 2 - box.left ) + 'px' : '';
				dot.style.top = rect ? ( rect.top + rect.height / 2 - box.top ) + 'px' : '';
				dot.style.width = rect ? rect.width + 'px' : '';
				dot.style.height = rect ? rect.height + 'px' : '';
			} );

			metrics = dots.map( function ( dot, i ) {
				var rect = dot.getBoundingClientRect();
				var points = T.data( dot, 'data-points' );
				var cx = rect.left + rect.width / 2 - box.left;
				var cy = rect.top + rect.height / 2 - box.top;
				var half = Math.max( rect.width / 2, 1 );
				var far = Math.max(
					Math.hypot( cx, cy ),
					Math.hypot( width - cx, cy ),
					Math.hypot( cx, height - cy ),
					Math.hypot( width - cx, height - cy )
				);
				var leadsTo = panels[ next( i ) ];
				var style = leadsTo ? window.getComputedStyle( leadsTo ) : null;

				if ( style ) {
					dot.style.setProperty( '--toaew-cpop-dot-color', style.backgroundColor );
					dot.style.setProperty( '--toaew-cpop-dot-ring', window.getComputedStyle( panels[ i ] ).color );
				}

				return {
					cx: cx,
					cy: cy,
					half: half,
					shape: dot.getAttribute( 'data-shape' ),
					points: points,
					cover: Math.max( 1, ( far / ( half * ( points ? innerRatio( points ) : 1 ) ) ) * 1.02 ),
				};
			} );

			view = null;
		}

		/**
		 * clip-path for a shape grown by a factor.
		 *
		 * @param {Object} m     Shape metrics.
		 * @param {number} scale Growth factor (1 = the shape's own size).
		 * @param {number} angle Rotation in radians (polygon shapes).
		 * @return {string}
		 */
		function clipFor( m, scale, angle ) {
			var half = m.half * scale;

			if ( m.points ) {
				var cos = Math.cos( angle );
				var sin = Math.sin( angle );
				return 'polygon(' + m.points.map( function ( point ) {
					var x = ( ( point[ 0 ] - 50 ) / 50 ) * half;
					var y = ( ( point[ 1 ] - 50 ) / 50 ) * half;
					return ( m.cx + x * cos - y * sin ).toFixed( 1 ) + 'px ' + ( m.cy + x * sin + y * cos ).toFixed( 1 ) + 'px';
				} ).join( ',' ) + ')';
			}

			if ( 'circle' === m.shape ) {
				return 'circle(' + half.toFixed( 1 ) + 'px at ' + m.cx.toFixed( 1 ) + 'px ' + m.cy.toFixed( 1 ) + 'px)';
			}

			return 'inset(' + ( m.cy - half ).toFixed( 1 ) + 'px ' + ( width - m.cx - half ).toFixed( 1 ) + 'px ' + ( height - m.cy - half ).toFixed( 1 ) + 'px ' + ( m.cx - half ).toFixed( 1 ) + 'px round ' + ( 'rounded' === m.shape ? half * 0.28 : 0 ).toFixed( 1 ) + 'px)';
		}

		/**
		 * Bring a section's content in.
		 *
		 * @param {number} index  Section.
		 * @param {number} amount 0 (nothing shown) to 1 (all shown).
		 */
		function showContent( index, amount ) {
			var part = parts[ index ];
			var inner = part.inner;

			inner.style.visibility = amount > 0 ? '' : 'hidden';

			if ( part.lines.length ) {
				var gap = Math.min( 0.14, 0.45 / part.lines.length );
				part.lines.forEach( function ( line, i ) {
					var t = T.clamp( ( amount - i * gap ) / 0.55, 0, 1 );
					var eased = 1 - Math.pow( 1 - t, 3 );
					line.style.transform = eased < 1 ? 'translateY(' + ( ( 1 - eased ) * 115 ).toFixed( 1 ) + '%)' : '';
				} );
				if ( part.eyebrow ) {
					part.eyebrow.style.opacity = amount < 1 ? T.clamp( amount / 0.25, 0, 1 ).toFixed( 3 ) : '';
				}
				part.rest.forEach( function ( el ) {
					el.style.opacity = amount < 1 ? T.clamp( ( amount - 0.6 ) / 0.4, 0, 1 ).toFixed( 3 ) : '';
				} );
				inner.style.opacity = '';
				return;
			}

			if ( 'none' === settings.anim && amount > 0 ) {
				amount = 1;
			}
			inner.style.opacity = amount < 1 ? amount.toFixed( 3 ) : '';
			inner.style.transform = 'fade-up' === settings.anim && amount < 1 ? 'translateY(' + ( ( 1 - amount ) * 32 ).toFixed( 1 ) + 'px)' : '';
		}

		/**
		 * Draw the change from one section to another.
		 *
		 * @param {number} from Section underneath.
		 * @param {number} to   Section growing on top (-1: none).
		 * @param {number} p    Progress, 0 (only the shape shows) to 1.
		 */
		function draw( from, to, p ) {
			if ( stacked || ( view && view.from === from && view.to === to && view.p === p ) ) {
				return;
			}
			var hadFocus = view && dots[ view.from ] && dots[ view.from ] === document.activeElement;
			view = { from: from, to: to, p: p };

			panels.forEach( function ( panel, i ) {
				panel.classList.toggle( 'is-on', i === from || i === to );
				panel.style.zIndex = i === to ? 2 : ( i === from ? 1 : '' );
				if ( i !== to ) {
					panel.style.clipPath = '';
				}
			} );

			showContent( from, 1 );

			if ( settings.fade && p > 0 ) {
				parts[ from ].inner.style.opacity = ( 1 - T.clamp( p / 0.6, 0, 1 ) ).toFixed( 3 );
			}
			if ( parts[ from ].hint ) {
				parts[ from ].hint.style.opacity = p > 0 ? ( 1 - T.clamp( p / 0.15, 0, 1 ) ).toFixed( 3 ) : '';
			}

			if ( to >= 0 ) {
				clipNext( from, to, p );
				showContent( to, T.clamp( ( p - settings.reveal ) / ( 1 - settings.reveal ), 0, 1 ) );
			}

			showProgress( p < 0.5 || to < 0 ? from : to );

			dots.forEach( function ( dot, i ) {
				// Stays "on" while the colour grows, so it keeps keyboard focus.
				dot.classList.toggle( 'is-on', i === from );
				dot.classList.toggle( 'is-busy', i === from && p > 0 );
			} );

			// The focused shape is gone: keep keyboard users on the next one.
			if ( hadFocus && dots[ from ] && dots[ from ] !== document.activeElement ) {
				dots[ from ].focus( { preventScroll: true } );
			}
		}

		/** Metrics of the shape on a section; one without a shape opens from the centre. */
		function metricsOf( from ) {
			if ( metrics[ from ] ) {
				return metrics[ from ];
			}
			return {
				cx: width / 2,
				cy: height / 2,
				half: 1,
				shape: 'circle',
				points: null,
				cover: Math.hypot( width, height ) / 2 * 1.02,
			};
		}

		function clipNext( from, to, p ) {
			var m = metricsOf( from );
			var eased = Math.pow( p, settings.curve );
			var scale = ( 1 + ( m.cover - 1 ) * eased ) * ( 1 + settings.grow * peek * ( 1 - T.clamp( p / 0.05, 0, 1 ) ) );
			panels[ to ].style.clipPath = clipFor( m, scale, ( settings.spin * Math.PI / 180 ) * eased );
		}

		function showProgress( index ) {
			nav.forEach( function ( item, i ) {
				var on = i === index;
				if ( item.classList.contains( 'is-current' ) !== on ) {
					item.classList.toggle( 'is-current', on );
					if ( on ) {
						item.parentElement.style.setProperty( '--toaew-cpop-nav-color', window.getComputedStyle( panels[ index ] ).color );
					}
				}
			} );
		}

		/** Small growth of the shape under the mouse. */
		function animatePeek( goal ) {
			peekTo = goal;
			if ( peeking || ! settings.grow ) {
				return;
			}
			peeking = true;

			function step() {
				peek += ( peekTo - peek ) * 0.25;
				if ( Math.abs( peekTo - peek ) < 0.01 ) {
					peek = peekTo;
				}
				if ( view && view.to >= 0 && ! view.p ) {
					clipNext( view.from, view.to, 0 );
				}
				if ( view && dots[ view.from ] ) {
					dots[ view.from ].style.setProperty( '--toaew-cpop-peek', ( 1 + settings.grow * peek ).toFixed( 3 ) );
				}
				if ( peek !== peekTo ) {
					window.requestAnimationFrame( step );
				} else {
					peeking = false;
				}
			}
			window.requestAnimationFrame( step );
		}

		function rest( index ) {
			current = index;
			draw( index, next( index ), 0 );
		}

		/** Tap and hover modes: the optional change by itself. */
		function scheduleAuto() {
			window.clearTimeout( autoTimer );
			if ( ! settings.autoplay || forced >= 0 || stacked || next( current ) < 0 ) {
				return;
			}
			autoTimer = window.setTimeout( function () {
				if ( ! root.isConnected ) {
					return;
				}
				if ( pointerInside || ! inScreen || document.hidden || playing ) {
					scheduleAuto();
					return;
				}
				advance();
			}, settings.autoplay * 1000 );
		}

		function play( from, to, direction ) {
			var started = null;
			// Several sections behind after a fast scroll: catch up quicker.
			var length = settings.duration * ( scrolls && Math.abs( target - current ) > 1 ? 0.5 : 1 );

			playing = true;
			armed = false;

			function step( now ) {
				if ( ! root.isConnected ) {
					return;
				}
				started = null === started ? now : started;
				var t = T.clamp( ( now - started ) / length, 0, 1 );

				if ( t < 1 ) {
					draw( from, to, direction > 0 ? t : 1 - t );
					window.requestAnimationFrame( step );
					return;
				}

				playing = false;
				if ( view && dots[ view.from ] ) {
					dots[ view.from ].style.removeProperty( '--toaew-cpop-peek' );
				}
				peek = 0;
				peekTo = 0;
				rest( direction > 0 ? to : from );
				settle();
				scheduleAuto();
			}

			window.requestAnimationFrame( step );
		}

		/** Pop scroll behaviour: walk one change at a time towards the target. */
		function settle() {
			if ( playing || ! scrolls ) {
				return;
			}
			if ( current < target ) {
				play( current, current + 1, 1 );
			} else if ( current > target ) {
				play( current - 1, current, -1 );
			}
		}

		function scrollStep() {
			var end = root.querySelector( '.toaew-cpop__end' );
			return ( root.offsetHeight - stage.offsetHeight - ( end ? end.offsetHeight : 0 ) ) / Math.max( count - 1, 1 );
		}

		function update() {
			if ( stacked ) {
				return;
			}
			if ( forced >= 0 ) {
				rest( forced );
				return;
			}
			if ( ! scrolls ) {
				if ( ! playing ) {
					rest( current );
				}
				return;
			}

			var step = scrollStep();
			var t = step > 0 ? T.clamp( ( pinTop - root.getBoundingClientRect().top ) / step, 0, count - 1 ) : 0;

			// A jump to a section can land a fraction of a pixel short of it.
			if ( Math.abs( t - Math.round( t ) ) < 0.002 ) {
				t = Math.round( t );
			}

			if ( 'pop' === settings.style ) {
				target = T.clamp( Math.floor( t + 1 - Math.max( settings.hold, 0.05 ) ), 0, count - 1 );
				if ( playing ) {
					return;
				}
				if ( current === target ) {
					rest( current );
				} else {
					settle();
				}
				return;
			}

			wanted = t;
			if ( null === shown || ! settings.smooth ) {
				shown = t;
				paint( t );
			} else if ( ! gliding && shown !== t ) {
				gliding = true;
				glide( null, null );
			} else if ( ! gliding ) {
				paint( t );
			}
		}

		/** Let the drawn position catch up with the scroll position. */
		function glide( now, last ) {
			if ( ! root.isConnected ) {
				return;
			}
			if ( null !== now && null !== last ) {
				shown += ( wanted - shown ) * ( 1 - Math.exp( -( now - last ) / ( settings.smooth / 3 ) ) );
				if ( Math.abs( wanted - shown ) < 0.0008 ) {
					shown = wanted;
				}
				paint( shown );
			}
			if ( shown === wanted ) {
				gliding = false;
				return;
			}
			window.requestAnimationFrame( function ( next ) {
				glide( next, null === now ? next - 16 : now );
			} );
		}

		function paint( t ) {
			var index = Math.min( Math.floor( t ), count - 1 );
			var part = t - index;

			current = index;
			if ( index + 1 >= count ) {
				draw( index, -1, 0 );
				return;
			}
			draw( index, index + 1, T.clamp( ( part - settings.hold ) / ( 1 - settings.hold ), 0, 1 ) );
		}

		/** Move on to the next section, the way this widget's mode does it. */
		function advance() {
			if ( playing || forced >= 0 ) {
				return;
			}
			var to = next( current );
			if ( to < 0 ) {
				return;
			}
			goTo( to );
		}

		/**
		 * Go to any section.
		 *
		 * @param {number} index Section.
		 */
		function goTo( index ) {
			if ( scrolls ) {
				window.scrollTo( {
					top: root.getBoundingClientRect().top + window.pageYOffset - pinTop + index * scrollStep(),
					behavior: 'smooth',
				} );
				return;
			}
			if ( ! playing && index !== current ) {
				play( current, index, 1 );
			}
		}

		nav.forEach( function ( item ) {
			if ( 'BUTTON' === item.tagName ) {
				item.addEventListener( 'click', function () {
					window.clearTimeout( autoTimer );
					goTo( parseInt( item.getAttribute( 'data-index' ), 10 ) || 0 );
				} );
			}
		} );

		dots.forEach( function ( dot ) {
			dot.addEventListener( 'mouseenter', function () {
				animatePeek( 1 );
			} );
			dot.addEventListener( 'mouseleave', function () {
				animatePeek( 0 );
			} );
		} );

		if ( settings.autoplay ) {
			stage.addEventListener( 'mouseenter', function () {
				pointerInside = true;
			} );
			stage.addEventListener( 'mouseleave', function () {
				pointerInside = false;
			} );
			if ( 'IntersectionObserver' in window ) {
				new window.IntersectionObserver( function ( entries ) {
					inScreen = entries[ entries.length - 1 ].isIntersecting;
				} ).observe( stage );
			}
		}

		/** The phone option: plain sections, nothing drawn. */
		function applyStacking() {
			var should = !! settings.stack && T.isMobile();

			if ( should === stacked ) {
				return;
			}
			stacked = should;
			root.classList.toggle( 'is-stacked', should );

			if ( should ) {
				window.clearTimeout( autoTimer );
				parts.forEach( clearReveal );
				panels.forEach( function ( panel ) {
					panel.classList.remove( 'is-on' );
					panel.style.clipPath = '';
					panel.style.zIndex = '';
				} );
			}
			view = null;
			shown = null;
		}

		if ( 'scroll' !== settings.trigger ) {
			stage.addEventListener( 'click', function ( event ) {
				var onDot = event.target.closest( '.toaew-cpop__dot' );
				if ( onDot || ( settings.anywhere && ! event.target.closest( INTERACTIVE ) ) ) {
					advance();
				}
			} );
		}

		if ( 'hover' === settings.trigger ) {
			dots.forEach( function ( dot ) {
				dot.addEventListener( 'mouseenter', function () {
					if ( armed ) {
						advance();
					}
				} );
			} );
			// The next shape may appear under a still pointer: it only pops
			// after the pointer has moved away from the shape first.
			stage.addEventListener( 'mousemove', function ( event ) {
				if ( ! armed && ! playing && ! event.target.closest( '.toaew-cpop__dot' ) ) {
					armed = true;
				}
			} );
		}

		function refresh() {
			applyStacking();
			if ( ! stacked ) {
				measure();
				update();
			}
		}

		T.onFrame( root, function ( resized ) {
			if ( resized ) {
				refresh();
				return;
			}
			update();
		} );

		scheduleAuto();

		if ( 'ResizeObserver' in window ) {
			new window.ResizeObserver( refresh ).observe( stage );
		}

		// An image that loads late can move the title, and the full stop with it.
		stage.addEventListener( 'load', function ( event ) {
			if ( 'IMG' === event.target.tagName ) {
				refresh();
			}
		}, true );

		// Web fonts change where the title's lines break and where its end is.
		if ( document.fonts && document.fonts.ready ) {
			document.fonts.ready.then( function () {
				splitWidth = -1;
				refresh();
			} );
		}
	} );
}() );
