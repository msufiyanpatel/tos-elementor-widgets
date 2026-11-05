/**
 * TOS Hover Color Section: a button under the mouse, finger or keyboard sets
 * the colours of this widget, a parent container or the page.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-hover-color-section', '.toaew-hcs', function ( root ) {
		var settings = T.data( root, 'data-settings' ) || {};
		var buttons = Array.prototype.slice.call( root.querySelectorAll( '.toaew-hcs__btn' ) );
		var layers = Array.prototype.slice.call( root.querySelectorAll( '.toaew-hcs__layer' ) );
		var hosts = [];
		var active = -1;
		var depth = 1;
		var cleanup = null;
		var timer = null;
		var home = settings.start >= 0 ? settings.start : -1;
		var pointer = null;
		var touchedActive = false;
		var lastTouch = 0;
		var title = root.querySelector( '.toaew-hcs__title' );
		var text = root.querySelector( '.toaew-hcs__text' );
		var titleHtml = title ? title.innerHTML : '';
		var textHtml = text ? text.innerHTML : '';
		var images = Array.prototype.slice.call( root.querySelectorAll( '.toaew-hcs__img' ) );
		var swapTimer = null;
		var starting = false;

		if ( 'page' === settings.target ) {
			hosts = [ document.body ];
		} else if ( 'parent' === settings.target ) {
			var widget = root.closest( '.elementor-widget' );
			var parent = widget && widget.parentElement ? widget.parentElement.closest( '.e-con, .elementor-section, .elementor-column' ) : null;
			hosts = parent ? [ parent ] : [];
		} else if ( 'top' === settings.target ) {
			var outer = null;
			for ( var node = root.parentElement; node && node !== document.body; node = node.parentElement ) {
				if ( node.matches( '.e-con, .elementor-section' ) ) {
					outer = node;
				}
			}
			hosts = outer ? [ outer ] : [];
		} else if ( 'custom' === settings.target && settings.selector ) {
			try {
				hosts = Array.prototype.slice.call( document.querySelectorAll( settings.selector ) );
			} catch ( error ) {
				hosts = [];
			}
		}

		// Nothing found to colour: the widget colours itself instead of nothing.
		if ( 'self' !== settings.target && ! hosts.length ) {
			root.classList.remove( 'toaew-hcs--to-' + settings.target );
			root.classList.add( 'toaew-hcs--to-self' );
		}

		hosts.forEach( function ( host ) {
			host.classList.add( 'toaew-hcs-host' );
			host.style.setProperty( '--toaew-hcs-host-ms', settings.ms + 'ms' );
		} );

		function colorsOf( index ) {
			var style = window.getComputedStyle( layers[ index ] );
			return {
				bg: style.getPropertyValue( '--toaew-hcs-item-bg' ).trim(),
				fg: style.getPropertyValue( '--toaew-hcs-item-fg' ).trim(),
			};
		}

		function placeOrigin( layer, button ) {
			var box = root.getBoundingClientRect();
			var rect = button.getBoundingClientRect();
			var x = rect.left + rect.width / 2 - box.left;
			var y = rect.top + rect.height / 2 - box.top;

			if ( 'center' === settings.origin ) {
				x = box.width / 2;
				y = box.height / 2;
			} else if ( 'pointer' === settings.origin && pointer ) {
				x = pointer.x - box.left;
				y = pointer.y - box.top;
			}

			var radius = Math.max(
				Math.hypot( x, y ),
				Math.hypot( box.width - x, y ),
				Math.hypot( x, box.height - y ),
				Math.hypot( box.width - x, box.height - y )
			);
			layer.style.setProperty( '--toaew-hcs-x', x + 'px' );
			layer.style.setProperty( '--toaew-hcs-y', y + 'px' );
			layer.style.setProperty( '--toaew-hcs-r', Math.ceil( radius ) + 'px' );
		}

		function setText( colors ) {
			[ [ '--toaew-hcs-now-bg', colors && colors.bg ], [ '--toaew-hcs-now-fg', colors && colors.fg ] ].forEach( function ( pair ) {
				if ( pair[ 1 ] ) {
					root.style.setProperty( pair[ 0 ], pair[ 1 ] );
				} else {
					root.style.removeProperty( pair[ 0 ] );
				}
			} );
		}

		function setHost( colors ) {
			hosts.forEach( function ( host ) {
				host.classList.toggle( 'is-themed', !! colors );
				if ( colors ) {
					host.style.setProperty( '--toaew-hcs-host-bg', colors.bg || 'transparent' );
					host.style.setProperty( '--toaew-hcs-host-fg', colors.fg || 'inherit' );
				}
			} );
		}

		/** Swap the title, text and image to those of a button (or back). */
		function swapContent( index ) {
			var button = index >= 0 ? buttons[ index ] : null;
			var newTitle = button ? button.getAttribute( 'data-title' ) : null;
			var newText = button ? button.getAttribute( 'data-text' ) : null;
			var hasImage = false;

			images.forEach( function ( image ) {
				var mine = button && image.getAttribute( 'data-index' ) === String( index );
				hasImage = hasImage || mine;
				image.classList.toggle( 'is-on', !! mine );
			} );
			images.forEach( function ( image ) {
				if ( image.classList.contains( 'is-default' ) && ! hasImage ) {
					image.classList.add( 'is-on' );
				}
			} );

			[ title, text ].forEach( function ( el ) {
				if ( el ) {
					el.classList.add( 'is-swapping' );
				}
			} );
			window.clearTimeout( swapTimer );
			swapTimer = window.setTimeout( function () {
				if ( title ) {
					if ( newTitle ) {
						title.textContent = newTitle;
					} else {
						title.innerHTML = titleHtml;
					}
					title.classList.remove( 'is-swapping' );
				}
				if ( text ) {
					if ( newText ) {
						text.textContent = newText;
					} else {
						text.innerHTML = textHtml;
					}
					text.classList.remove( 'is-swapping' );
				}
			}, 160 );
		}

		var swapping = buttons.some( function ( button ) {
			return button.hasAttribute( 'data-title' ) || button.hasAttribute( 'data-text' );
		} );

		/**
		 * Keep room for the longest title and text a button can bring. Otherwise
		 * shorter text would move the buttons out from under the mouse, which
		 * would make the colours flip back.
		 */
		function reserveRoom() {
			if ( ! swapping ) {
				return;
			}
			[ [ title, titleHtml, 'data-title' ], [ text, textHtml, 'data-text' ] ].forEach( function ( item ) {
				var el = item[ 0 ];
				if ( ! el ) {
					return;
				}
				var shown = el.innerHTML;
				var tallest;

				el.style.minHeight = '';
				el.innerHTML = item[ 1 ];
				tallest = el.offsetHeight;
				buttons.forEach( function ( button ) {
					var value = button.getAttribute( item[ 2 ] );
					if ( value ) {
						el.textContent = value;
						tallest = Math.max( tallest, el.offsetHeight );
					}
				} );
				el.innerHTML = shown;
				el.style.minHeight = tallest + 'px';
			} );
		}

		/**
		 * Show a button's colours, or the defaults with -1.
		 *
		 * @param {number} index Button index.
		 */
		function activate( index ) {
			window.clearTimeout( timer );
			if ( index === active ) {
				return;
			}
			var previous = active;
			active = index;

			buttons.forEach( function ( button, i ) {
				button.classList.toggle( 'is-active', i === index );
			} );

			var colors = index >= 0 ? colorsOf( index ) : null;
			setText( colors );
			setHost( colors );

			if ( images.length || swapping ) {
				swapContent( index );
			}

			if ( hosts.length ) {
				return;
			}

			if ( cleanup ) {
				window.clearTimeout( cleanup );
				cleanup = null;
			}

			if ( index < 0 ) {
				// Going back: the colour closes the way it came.
				layers.forEach( function ( layer ) {
					layer.classList.remove( 'is-on' );
				} );
				return;
			}

			var layer = layers[ index ];

			// Place the closed layer at the new origin before it opens.
			layer.classList.add( 'is-instant' );
			layer.classList.remove( 'is-on' );
			placeOrigin( layer, buttons[ index ] );
			layer.style.zIndex = ++depth;
			void layer.offsetWidth;
			if ( ! starting ) {
				layer.classList.remove( 'is-instant' );
			}
			layer.classList.add( 'is-on' );

			// Layers underneath are covered once this one has opened.
			cleanup = window.setTimeout( function () {
				layers.forEach( function ( other ) {
					if ( other !== layer && other.classList.contains( 'is-on' ) ) {
						other.classList.add( 'is-instant' );
						other.classList.remove( 'is-on' );
						void other.offsetWidth;
						other.classList.remove( 'is-instant' );
					}
				} );
			}, previous >= 0 ? settings.ms : 0 );
		}

		/** Change after a wait, cancelling any change still waiting. */
		function later( index, wait ) {
			window.clearTimeout( timer );
			if ( wait > 0 ) {
				timer = window.setTimeout( function () {
					activate( index );
				}, wait );
			} else {
				activate( index );
			}
		}

		var byHover = 'click' !== settings.trigger;

		buttons.forEach( function ( button, index ) {
			button.addEventListener( 'touchstart', function () {
				lastTouch = Date.now();
				touchedActive = active === index;
				if ( byHover ) {
					activate( index );
				}
			}, { passive: true } );

			button.addEventListener( 'click', function ( event ) {
				var touch = Date.now() - lastTouch < 800;
				var wasActive = touch ? touchedActive : active === index;

				if ( settings.preview && touch && ! wasActive && button.hasAttribute( 'href' ) ) {
					event.preventDefault();
				}
				// Click mode: a plain button clicked again goes back.
				if ( ! byHover && wasActive && ! button.hasAttribute( 'href' ) ) {
					activate( home );
					return;
				}
				activate( index );
			} );

			if ( ! byHover ) {
				return;
			}

			button.addEventListener( 'mouseenter', function ( event ) {
				pointer = { x: event.clientX, y: event.clientY };
				later( index, settings.enter );
			} );
			button.addEventListener( 'focus', function () {
				if ( button.matches( ':focus-visible' ) ) {
					pointer = null;
					activate( index );
				}
			} );
			button.addEventListener( 'blur', function ( event ) {
				if ( 'keep' !== settings.leave && ! buttons.includes( event.relatedTarget ) ) {
					later( home, settings.leaveDelay );
				}
			} );
			button.addEventListener( 'mouseleave', function () {
				if ( 'button' === settings.leave ) {
					later( home, settings.leaveDelay );
				} else if ( index !== active ) {
					window.clearTimeout( timer );
				}
			} );
		} );

		if ( byHover ) {
			root.addEventListener( 'mouseleave', function () {
				if ( 'section' === settings.leave ) {
					later( home, settings.leaveDelay );
				}
			} );

			// A tap outside the buttons puts the first colours back on touch screens.
			document.addEventListener( 'touchstart', function ( event ) {
				if ( 'keep' !== settings.leave && root.isConnected && ! event.target.closest( '.toaew-hcs__btn' ) ) {
					activate( home );
				}
			}, { passive: true } );
		}

		reserveRoom();

		if ( swapping ) {
			T.onFrame( root, function ( resized ) {
				if ( resized ) {
					reserveRoom();
				}
			} );
			if ( document.fonts && document.fonts.ready ) {
				document.fonts.ready.then( reserveRoom );
			}
		}

		// Start with a button's colours, already in place: no animation.
		if ( home >= 0 && buttons[ home ] ) {
			starting = true;
			root.style.transition = 'none';
			activate( home );
			void root.offsetWidth;
			root.style.transition = '';
			if ( layers[ home ] ) {
				layers[ home ].classList.remove( 'is-instant' );
			}
			starting = false;
		}
	} );
}() );
