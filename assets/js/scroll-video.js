/**
 * TOS Scroll Video.
 *
 * Writes the eased expansion (--toaew-svid-e) and overlay fade
 * (--toaew-svid-o); scroll-video.css turns them into the card geometry.
 * Loads the video only near the viewport, plays it only while visible,
 * optionally scrubs it with scroll, and handles sound / pause / lightbox.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	var EASE = {
		linear: function ( t ) {
			return t;
		},
		out: function ( t ) {
			return 1 - Math.pow( 1 - t, 3 );
		},
		inout: function ( t ) {
			return t < 0.5 ? 4 * t * t * t : 1 - Math.pow( -2 * t + 2, 3 ) / 2;
		},
	};

	T.register( 'toaew-scroll-video', '.toaew-svid', function ( root ) {
		var sticky = root.querySelector( '.toaew-svid__sticky' );
		var video = root.querySelector( 'video.toaew-svid__media' );
		var playBtn = root.querySelector( '.toaew-svid__play' );
		var soundBtn = root.querySelector( '.toaew-svid__sound' );
		var watchBtn = root.querySelector( '.toaew-svid__watch' );
		var dialog = root.querySelector( '.toaew-svid__dialog' );
		var cfg = {};

		try {
			cfg = JSON.parse( root.getAttribute( 'data-config' ) || '{}' ) || {};
		} catch ( e ) {
			cfg = {};
		}

		var ease = EASE[ cfg.ease ] || EASE.out;
		var mode = '';
		var device = '';
		var visible = false;
		var near = false;
		var userPaused = T.reducedMotion();
		var scrub = false;
		var loadedSrc = '';
		var lastE = -1;
		var lastO = -1;

		T.ensureSticky( root );

		/* ---- Mode ------------------------------------------------------ */

		function currentDevice() {
			var w = window.innerWidth;
			if ( w <= T.breakpoint( 'mobile' ) ) {
				return 'mobile';
			}
			return w <= T.breakpoint( 'tablet' ) ? 'tablet' : 'desktop';
		}

		function resolveMode( dev ) {
			var tablet = cfg.tablet && 'inherit' !== cfg.tablet ? cfg.tablet : 'full';
			var out = 'full';
			if ( 'tablet' === dev ) {
				out = tablet;
			} else if ( 'mobile' === dev ) {
				out = cfg.mobile && 'inherit' !== cfg.mobile ? cfg.mobile : tablet;
			}
			return T.reducedMotion() ? 'static' : out;
		}

		/* ---- Video ----------------------------------------------------- */

		function wantedSrc() {
			if ( 'mobile' === device ) {
				if ( cfg.posterMobile ) {
					return '';
				}
				return cfg.srcMobile || cfg.src || '';
			}
			return cfg.src || '';
		}

		function syncVideo() {
			if ( ! video ) {
				return;
			}

			var src = near ? wantedSrc() : loadedSrc;
			if ( src !== loadedSrc ) {
				loadedSrc = src;
				if ( src ) {
					video.src = src;
					video.load();
				} else {
					video.removeAttribute( 'src' );
					video.load();
				}
			}

			scrub = !! cfg.scrub && ( 'mobile' !== device || !! cfg.mobileScrub ) && 'static' !== mode && !! loadedSrc;
			root.classList.toggle( 'is-scrub', scrub );

			var shouldPlay = !! loadedSrc && visible && ! userPaused && ! scrub && ! document.hidden;
			if ( shouldPlay && video.paused ) {
				var promise = video.play();
				if ( promise && promise.catch ) {
					promise.catch( function () {} );
				}
			} else if ( ! shouldPlay && ! video.paused ) {
				video.pause();
			}

			root.classList.toggle( 'is-video-paused', userPaused );
			if ( playBtn ) {
				playBtn.setAttribute( 'aria-label', userPaused ? playBtn.getAttribute( 'data-play' ) : playBtn.getAttribute( 'data-pause' ) );
			}
		}

		/* ---- Progress -------------------------------------------------- */

		function progress() {
			var rect = root.getBoundingClientRect();
			var vh = window.innerHeight || 1;

			if ( 'simple' === mode ) {
				return T.clamp( ( vh - rect.top ) / vh, 0, 1 );
			}

			var total = root.offsetHeight - sticky.offsetHeight;
			return total > 0 ? T.clamp( -rect.top / total, 0, 1 ) : 0;
		}

		function update() {
			if ( 'static' === mode ) {
				return;
			}

			var p = progress();
			var e;
			var o;

			if ( 'shrink' === cfg.end ) {
				e = p < 0.4 ? p / 0.4 : ( p > 0.6 ? ( 1 - p ) / 0.4 : 1 );
				e = ease( T.clamp( e, 0, 1 ) );
				o = T.clamp( ( e - 0.8 ) / 0.2, 0, 1 );
			} else {
				e = ease( T.clamp( p / 0.75, 0, 1 ) );
				o = T.clamp( ( p - ( cfg.overlayAt || 0.7 ) ) / 0.12, 0, 1 );
			}

			if ( Math.abs( e - lastE ) > 0.0005 ) {
				lastE = e;
				root.style.setProperty( '--toaew-svid-e', e.toFixed( 4 ) );
			}
			if ( Math.abs( o - lastO ) > 0.002 ) {
				lastO = o;
				root.style.setProperty( '--toaew-svid-o', o.toFixed( 3 ) );
				root.classList.toggle( 'is-overlay-on', o > 0.5 );
			}

			if ( scrub && video && video.duration && isFinite( video.duration ) ) {
				var t = p * video.duration;
				if ( Math.abs( video.currentTime - t ) > 0.04 ) {
					video.currentTime = t;
				}
			}
		}

		function apply() {
			var dev = currentDevice();
			var next = resolveMode( dev );
			if ( next === mode && dev === device ) {
				return;
			}
			mode = next;
			device = dev;
			root.setAttribute( 'data-mode', mode );
			root.classList.add( 'is-ready' );
			if ( 'static' === mode ) {
				root.style.removeProperty( '--toaew-svid-e' );
				root.style.removeProperty( '--toaew-svid-o' );
				root.classList.add( 'is-overlay-on' );
				lastE = -1;
				lastO = -1;
			}
			syncVideo();
			update();
		}

		/* ---- Events ---------------------------------------------------- */

		if ( playBtn ) {
			playBtn.addEventListener( 'click', function () {
				userPaused = ! userPaused;
				syncVideo();
			} );
		}

		if ( soundBtn && video ) {
			soundBtn.addEventListener( 'click', function () {
				video.muted = ! video.muted;
				root.classList.toggle( 'is-sound', ! video.muted );
				soundBtn.setAttribute( 'aria-pressed', video.muted ? 'false' : 'true' );
				if ( ! video.muted && userPaused ) {
					userPaused = false;
					syncVideo();
				}
			} );
		}

		if ( watchBtn && dialog && dialog.showModal ) {
			var player = dialog.querySelector( '.toaew-svid__player' );
			var closeBtn = dialog.querySelector( '.toaew-svid__close' );

			watchBtn.addEventListener( 'click', function () {
				var src = watchBtn.getAttribute( 'data-src' );
				var type = watchBtn.getAttribute( 'data-type' );
				var el;
				if ( 'iframe' === type ) {
					el = document.createElement( 'iframe' );
					el.setAttribute( 'allow', 'autoplay; fullscreen; picture-in-picture' );
					el.setAttribute( 'allowfullscreen', '' );
					el.title = watchBtn.textContent.trim();
				} else {
					el = document.createElement( 'video' );
					el.controls = true;
					el.autoplay = true;
					el.playsInline = true;
				}
				el.src = src;
				player.innerHTML = '';
				player.appendChild( el );
				if ( video && ! video.paused ) {
					video.pause();
				}
				dialog.showModal();
			} );

			closeBtn.addEventListener( 'click', function () {
				dialog.close();
			} );

			dialog.addEventListener( 'click', function ( event ) {
				if ( event.target === dialog ) {
					dialog.close();
				}
			} );

			dialog.addEventListener( 'close', function () {
				player.innerHTML = '';
				watchBtn.focus();
				syncVideo();
			} );
		}

		if ( 'IntersectionObserver' in window ) {
			new window.IntersectionObserver( function ( entries ) {
				near = near || entries.some( function ( entry ) {
					return entry.isIntersecting;
				} );
				syncVideo();
			}, { rootMargin: '400px 0px' } ).observe( root );

			new window.IntersectionObserver( function ( entries ) {
				visible = entries.some( function ( entry ) {
					return entry.isIntersecting;
				} );
				syncVideo();
			} ).observe( sticky );
		} else {
			near = true;
			visible = true;
		}

		document.addEventListener( 'visibilitychange', syncVideo );

		apply();

		T.onFrame( root, function ( resized ) {
			if ( resized ) {
				apply();
			}
			update();
		} );
	} );
}() );
