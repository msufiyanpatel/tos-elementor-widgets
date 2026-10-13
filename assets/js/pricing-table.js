/**
 * TO Pricing Comparison Table — tooltips + plan-card switcher + collapse.
 *
 * Vanilla JS, no dependencies. Uses event delegation so it survives
 * Elementor editor re-renders without re-initialization.
 *
 * - Tooltips: click/keyboard disclosure on the "i" button.
 * - Collapse: "View all features" / circular X close.
 * - Plan cards: clicking a card sets it active and (depending on switch
 *   mode) highlights the column or filters to that plan's values.
 */
( function () {
	'use strict';

	var OPEN_CLASS = 'is-open';
	var TIP_SELECTOR = '.toaew-pct__tip';
	var BTN_SELECTOR = '.toaew-pct__tip-btn';

	var EXPANDED_CLASS = 'is-expanded';
	var MORE_SELECTOR = '.toaew-pct__more-btn';

	var ACTIVE_CLASS = 'is-active';
	var ACTIVE_COL = 'is-active-col';
	var CARD_SELECTOR = '.toaew-pct__plan-card--switchable';
	var CTA_SELECTOR = '.toaew-pct__cta';

	/**
	 * Toggle a "View all features" button's collapsed/expanded state.
	 *
	 * @param {Element} btn The clicked toggle button.
	 */
	function toggleMore( btn ) {
		var wrap = btn.closest( '.toaew-pct' );
		if ( ! wrap ) {
			return;
		}

		var expanded = wrap.classList.toggle( EXPANDED_CLASS );
		btn.setAttribute( 'aria-expanded', expanded ? 'true' : 'false' );

		var openLabel = btn.getAttribute( 'data-open-label' );
		var closeLabel = btn.getAttribute( 'data-close-label' );
		if ( closeLabel && openLabel ) {
			btn.setAttribute( 'aria-label', expanded ? closeLabel : openLabel );
		}

		var extras = wrap.querySelectorAll( '.toaew-pct__row--extra' );
		Array.prototype.forEach.call( extras, function ( row ) {
			if ( expanded ) {
				row.removeAttribute( 'aria-hidden' );
			} else {
				row.setAttribute( 'aria-hidden', 'true' );
			}
		} );
	}

	/**
	 * Activate a plan card and sync column emphasis / filter mode.
	 *
	 * @param {Element} wrap     Widget root (.toaew-pct).
	 * @param {string}  planNum  Plan index as string (1-based).
	 */
	function setActivePlan( wrap, planNum ) {
		if ( ! wrap || ! planNum ) {
			return;
		}

		wrap.setAttribute( 'data-active-plan', planNum );

		var cards = wrap.querySelectorAll( CARD_SELECTOR );
		Array.prototype.forEach.call( cards, function ( card ) {
			var active = card.getAttribute( 'data-plan' ) === planNum;
			card.classList.toggle( ACTIVE_CLASS, active );
			card.setAttribute( 'aria-selected', active ? 'true' : 'false' );
			card.setAttribute( 'tabindex', active ? '0' : '-1' );
		} );

		var cells = wrap.querySelectorAll( '.toaew-pct__cell[data-plan]' );
		Array.prototype.forEach.call( cells, function ( cell ) {
			cell.classList.toggle( ACTIVE_COL, cell.getAttribute( 'data-plan' ) === planNum );
		} );
	}

	/**
	 * Close all open tooltips, optionally keeping one open.
	 *
	 * @param {Element|null} except Tooltip wrapper to leave untouched.
	 */
	function closeAll( except ) {
		var open = document.querySelectorAll( TIP_SELECTOR + '.' + OPEN_CLASS );

		Array.prototype.forEach.call( open, function ( tip ) {
			if ( tip === except ) {
				return;
			}

			tip.classList.remove( OPEN_CLASS );

			var btn = tip.querySelector( BTN_SELECTOR );
			if ( btn ) {
				btn.setAttribute( 'aria-expanded', 'false' );
			}
		} );
	}

	document.addEventListener( 'click', function ( event ) {
		if ( ! event.target.closest ) {
			return;
		}

		// CTA links inside switchable cards must navigate, not switch.
		if ( event.target.closest( CTA_SELECTOR ) ) {
			return;
		}

		// Plan card switcher.
		var card = event.target.closest( CARD_SELECTOR );
		if ( card ) {
			var wrap = card.closest( '.toaew-pct--switchable' );
			if ( wrap ) {
				setActivePlan( wrap, card.getAttribute( 'data-plan' ) );
			}
			return;
		}

		// "View all features" toggle.
		var moreBtn = event.target.closest( MORE_SELECTOR );
		if ( moreBtn ) {
			toggleMore( moreBtn );
			return;
		}

		var btn = event.target.closest( BTN_SELECTOR );

		if ( btn ) {
			var tip = btn.closest( TIP_SELECTOR );
			var isOpen = tip.classList.toggle( OPEN_CLASS );

			btn.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
			closeAll( tip );
			return;
		}

		if ( ! ( event.target.closest && event.target.closest( TIP_SELECTOR ) ) ) {
			closeAll( null );
		}
	} );

	/**
	 * The switchable card itself when it has focus — not a link/button
	 * nested inside it (e.g. the CTA), which must keep its native keys.
	 *
	 * @return {Element|null}
	 */
	function focusedCardItself() {
		var el = document.activeElement;
		if ( ! el || ! el.closest ) {
			return null;
		}
		var card = el.closest( CARD_SELECTOR );
		return card && card === el ? card : null;
	}

	document.addEventListener( 'keydown', function ( event ) {
		var key = event.key;

		// Arrow / Home / End navigation between switchable plan cards.
		if ( 'ArrowLeft' === key || 'ArrowRight' === key || 'Home' === key || 'End' === key ) {
			var focusedCard = focusedCardItself();
			if ( ! focusedCard ) {
				return;
			}

			var wrap = focusedCard.closest( '.toaew-pct--switchable' );
			if ( ! wrap ) {
				return;
			}

			var cards = Array.prototype.slice.call( wrap.querySelectorAll( CARD_SELECTOR ) );
			var index = cards.indexOf( focusedCard );
			if ( index < 0 ) {
				return;
			}

			var next = index;
			if ( 'ArrowRight' === key ) {
				next = ( index + 1 ) % cards.length;
			} else if ( 'ArrowLeft' === key ) {
				next = ( index - 1 + cards.length ) % cards.length;
			} else if ( 'Home' === key ) {
				next = 0;
			} else if ( 'End' === key ) {
				next = cards.length - 1;
			}

			event.preventDefault();
			setActivePlan( wrap, cards[ next ].getAttribute( 'data-plan' ) );
			cards[ next ].focus();
			return;
		}

		if ( 'Enter' === key || ' ' === key || 'Spacebar' === key ) {
			var cardKey = focusedCardItself();
			if ( cardKey ) {
				event.preventDefault();
				var w = cardKey.closest( '.toaew-pct--switchable' );
				if ( w ) {
					setActivePlan( w, cardKey.getAttribute( 'data-plan' ) );
				}
				return;
			}
		}

		if ( 'Escape' !== key && 'Esc' !== key ) {
			return;
		}

		var openTip = document.querySelector( TIP_SELECTOR + '.' + OPEN_CLASS );
		if ( ! openTip ) {
			return;
		}

		closeAll( null );

		var tipBtn = openTip.querySelector( BTN_SELECTOR );
		if ( tipBtn ) {
			tipBtn.focus();
		}
	} );

	// Sticky plan header: undo theme overflow-x: hidden that blocks sticky.
	function checkSticky() {
		var sticky = document.querySelector( '.toaew-pct--sticky-head' );
		if ( sticky && window.TOAEW && window.TOAEW.ensureSticky ) {
			window.TOAEW.ensureSticky( sticky );
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', checkSticky );
	} else {
		checkSticky();
	}

	document.addEventListener( 'focusin', function ( event ) {
		if ( ! ( event.target.closest && event.target.closest( TIP_SELECTOR ) ) ) {
			closeAll( null );
		}
	} );
}() );
