/**
 * TO Scrollable Tabs — Elementor editor: nested model + tab repeater add/remove.
 *
 * Elementor 4.x (e.g. 4.1.4): register via ES6 classes extending
 * NestedElementBase / NestedView — same pattern as core nested-tabs.
 * Legacy Backbone .extend() is not available on those bases.
 */
( function ( $ ) {
	'use strict';

	var WIDGET_TYPE = 'toaew-scrollable-tabs';
	var isRegistered = false;
	var bootAttempts = 0;
	var MAX_BOOT_ATTEMPTS = 120;
	var elementTypeInstance = null;

	var FALLBACK_DEFAULTS = {
		elements: [],
		elements_title: 'Tab #%d',
		elements_placeholder_selector: '.toaew-stabs__panes',
		child_container_placeholder_selector: '',
		repeater_title_setting: 'tab_title',
	};

	function isEditMode() {
		if ( typeof elementorFrontend !== 'undefined' && elementorFrontend.isEditMode ) {
			return elementorFrontend.isEditMode();
		}

		return typeof elementor !== 'undefined' && !! elementor.config;
	}

	function getNestedElementBase() {
		var types = elementor && elementor.modules && elementor.modules.elements && elementor.modules.elements.types;

		if ( ! types || typeof types.NestedElementBase !== 'function' ) {
			return null;
		}

		return types.NestedElementBase;
	}

	function getNestedView() {
		if ( typeof $e === 'undefined' || ! $e.components ) {
			return null;
		}

		var nestedElements = $e.components.get( 'nested-elements' );

		if ( ! nestedElements || ! nestedElements.exports || typeof nestedElements.exports.NestedView !== 'function' ) {
			return null;
		}

		return nestedElements.exports.NestedView;
	}

	function isNestedElementsReady() {
		var nestedRepeater = typeof $e !== 'undefined' && $e.components
			? $e.components.get( 'nested-elements/nested-repeater' )
			: null;

		return !! (
			typeof elementor !== 'undefined' &&
			elementor.elementsManager &&
			getNestedElementBase() &&
			getNestedView() &&
			nestedRepeater &&
			nestedRepeater.exports &&
			nestedRepeater.exports.NestedModelBase
		);
	}

	function ensureWidgetsCacheDefaults() {
		if ( typeof elementor === 'undefined' ) {
			return;
		}

		elementor.widgetsCache = elementor.widgetsCache || {};

		if ( ! elementor.widgetsCache[ WIDGET_TYPE ] ) {
			elementor.widgetsCache[ WIDGET_TYPE ] = {
				support_nesting: true,
				support_improved_repeaters: false,
				defaults: $.extend( {}, FALLBACK_DEFAULTS ),
				target_container: [ '.toaew-stabs__nav' ],
				node: 'button',
			};
			return;
		}

		var entry = elementor.widgetsCache[ WIDGET_TYPE ];

		entry.support_nesting = true;

		if ( ! entry.defaults ) {
			entry.defaults = $.extend( {}, FALLBACK_DEFAULTS );
		} else {
			entry.defaults = $.extend( {}, FALLBACK_DEFAULTS, entry.defaults );
		}
	}

	function patchWidgetModel( model ) {
		if ( ! model || WIDGET_TYPE !== model.get( 'widgetType' ) ) {
			return;
		}

		ensureWidgetsCacheDefaults();

		var config = elementor.widgetsCache[ WIDGET_TYPE ];

		if ( ! model.config ) {
			model.config = config;
		} else if ( ! model.config.defaults ) {
			model.config.defaults = config.defaults;
		}
	}

	/**
	 * Ensure each tabs repeater row has a matching locked child container.
	 *
	 * NestedRepeaterDuplicate/MoveContainer calls findChildContainerOrFail() which
	 * throws when settings.tabs count exceeds container children count.
	 *
	 * @param {Object} container Elementor editor container.
	 */
	function syncNestedChildContainers( container ) {
		if ( ! container || ! container.model || WIDGET_TYPE !== container.model.get( 'widgetType' ) ) {
			return;
		}

		if ( typeof $e === 'undefined' ) {
			return;
		}

		ensureWidgetsCacheDefaults();

		var tabsSetting = container.settings.get( 'tabs' );

		if ( ! tabsSetting || ! tabsSetting.models ) {
			return;
		}

		var tabCount = tabsSetting.models.length;
		var children = container.model.get( 'elements' );
		var childCount = children ? children.length : 0;

		if ( childCount >= tabCount ) {
			return;
		}

		var defaults = elementor.widgetsCache[ WIDGET_TYPE ].defaults;
		var titleFormat = defaults.elements_title || 'Tab #%d';

		for ( var i = childCount; i < tabCount; i++ ) {
			var index = i + 1;
			var title = titleFormat;

			if ( title.indexOf( '%d' ) !== -1 ) {
				title = title.replace( '%d', String( index ) );
			} else {
				title = title + ' ' + index;
			}

			$e.run( 'document/elements/create', {
				container: container,
				model: {
					elType: 'container',
					isLocked: true,
					_title: title,
				},
				options: {
					edit: false,
				},
			} );
		}
	}

	function patchExistingWidgetModels() {
		if ( typeof $e === 'undefined' || ! $e.components || ! $e.components.get( 'document' ) ) {
			return;
		}

		var documentComponent = $e.components.get( 'document' );

		if ( ! documentComponent.document || ! documentComponent.document.container ) {
			return;
		}

		function walkContainer( container ) {
			if ( ! container ) {
				return;
			}

			if ( container.model ) {
				patchWidgetModel( container.model );
			}

			if ( container.model && WIDGET_TYPE === container.model.get( 'widgetType' ) ) {
				syncNestedChildContainers( container );
			}

			if ( container.children && container.children.length ) {
				container.children.forEach( walkContainer );
			}
		}

		walkContainer( documentComponent.document.container );
	}

	function patchNestedRepeaterControl() {
		if ( typeof elementor === 'undefined' || typeof elementor.getControlView !== 'function' ) {
			return;
		}

		var Control = elementor.getControlView( 'nested-elements-repeater' );

		if ( ! Control || Control.prototype.__toaewPatched ) {
			return;
		}

		var originalGetDefaults = Control.prototype.getDefaults;
		var originalDuplicate = Control.prototype.onChildviewClickDuplicate;

		Control.prototype.getDefaults = function () {
			var widgetContainer = this.options.container;

			if ( widgetContainer && widgetContainer.model ) {
				patchWidgetModel( widgetContainer.model );
				syncNestedChildContainers( widgetContainer );
			}

			return originalGetDefaults.apply( this, arguments );
		};

		if ( originalDuplicate ) {
			Control.prototype.onChildviewClickDuplicate = function ( childView ) {
				if ( this.options.container ) {
					syncNestedChildContainers( this.options.container );
				}

				return originalDuplicate.apply( this, arguments );
			};
		}

		Control.prototype.__toaewPatched = true;
	}

	/**
	 * Sync child containers before nested repeater duplicate/move commands run.
	 */
	function installRepeaterCommandSync() {
		if ( typeof $e === 'undefined' || $e.__toaewStabsRepeaterSync ) {
			return;
		}

		var originalRun = $e.run;

		$e.run = function ( command, args ) {
			// Our sync must never break Elementor: any error is logged and the
			// original command still runs with every argument it was given.
			try {
				if (
					args &&
					args.container &&
					args.container.model &&
					WIDGET_TYPE === args.container.model.get( 'widgetType' )
				) {
					if ( 'document/repeater/duplicate' === command || 'document/repeater/move' === command ) {
						syncNestedChildContainers( args.container );
					}

					if ( 'document/repeater/select' === command && 'number' === typeof args.index ) {
						syncEditorTabFromRepeater( args.container, args.index );
					}
				}
			} catch ( error ) {
				if ( window.console && window.console.warn ) {
					window.console.warn( '[TOS Design] Scrollable Tabs sync skipped:', error );
				}
			}

			return originalRun.apply( $e, arguments );
		};

		$e.__toaewStabsRepeaterSync = true;
	}

	/**
	 * When a tab row is selected in the panel, show that tab pane in the preview.
	 *
	 * @param {Object} widgetContainer Widget container.
	 * @param {number} index           Repeater row index (0-based).
	 */
	function syncEditorTabFromRepeater( widgetContainer, index ) {
		if ( ! widgetContainer || ! widgetContainer.view || ! widgetContainer.view.activateEditorTab ) {
			return;
		}

		widgetContainer.view.activateEditorTab( index, { syncRepeater: false } );
	}

	/**
	 * Build element + view classes once NestedElementBase / NestedView are ready.
	 *
	 * @return {boolean}
	 */
	function buildElementTypeInstance() {
		if ( elementTypeInstance ) {
			return true;
		}

		var NestedElementBase = getNestedElementBase();
		var NestedView = getNestedView();

		if ( ! NestedElementBase || ! NestedView ) {
			return false;
		}

		/**
		 * Editor view — extends core NestedView (NestedViewBase + click handling).
		 */
		class ScrollableTabsView extends NestedView {
			getChildViewContainer( containerView, childView ) {
				var $panes = containerView.$el.find( '.toaew-stabs__panes' );

				if ( ! $panes.length ) {
					var $content = containerView.$el.find( '.toaew-stabs__content' );
					if ( $content.length ) {
						$content.append( '<div class="toaew-stabs__panes"></div>' );
						$panes = $content.find( '.toaew-stabs__panes' );
					}
				}

				if ( $panes.length ) {
					return $panes;
				}

				return super.getChildViewContainer( containerView, childView );
			}

			filter( child, index ) {
				child.attributes.dataIndex = index + 1;
				return true;
			}

			onRender() {
				super.onRender();

				if ( isEditMode() ) {
					this.$el.addClass( 'toaew-stabs--edit' );
					// Re-renders (e.g. after editing a setting) must only restore
					// the visible pane, not change the panel selection — selecting
					// the child container here would yank the user out of the
					// widget's own settings mid-edit.
					this.activateEditorTab( this.getActiveEditorTabIndex(), { select: false, syncRepeater: false } );
				}
			}

			getActiveEditorTabIndex() {
				var $active = this.$el.find( '.toaew-stabs' ).first().children( '.toaew-stabs__nav' ).children( '.toaew-stabs__btn.is-active' ).first();

				if ( $active.length ) {
					return parseInt( $active.data( 'tab-index' ), 10 ) || 1;
				}

				return 1;
			}

			activateEditorTab( index, options ) {
				options = options || {};

				if ( ! index ) {
					index = 1;
				}

				var $root = this.$el.find( '.toaew-stabs' ).first();
				var $buttons = $root.children( '.toaew-stabs__nav' ).children( '.toaew-stabs__btn' );
				var $panes = $root.children( '.toaew-stabs__content' ).children( '.toaew-stabs__panes' ).children( '.e-con, .toaew-stabs__pane' );

				$buttons.removeClass( 'is-active' ).attr( 'aria-selected', 'false' ).attr( 'tabindex', '-1' );
				$panes.removeClass( 'is-active' ).attr( 'hidden', 'hidden' );

				$buttons.filter( '[data-tab-index="' + index + '"]' )
					.addClass( 'is-active' )
					.attr( 'aria-selected', 'true' )
					.attr( 'tabindex', '0' );

				$panes.filter( '[data-tab-index="' + index + '"]' )
					.addClass( 'is-active' )
					.removeAttr( 'hidden' );

				var widgetContainer = this.getContainer();

				if ( false !== options.select && widgetContainer && widgetContainer.children && widgetContainer.children[ index - 1 ] ) {
					$e.run( 'document/elements/select', {
						container: widgetContainer.children[ index - 1 ],
						options: { scrollIntoView: true },
					} );
				}

				if ( false !== options.syncRepeater && widgetContainer ) {
					$e.run( 'document/repeater/select', {
						container: widgetContainer,
						index: index,
						options: { useHistory: false },
					} );
				}
			}

			events() {
				var events = super.events();

				events[ 'click .toaew-stabs__btn' ] = 'onTabClick';
				return events;
			}

			onTabClick( event ) {
				if ( ! isEditMode() ) {
					return;
				}

				event.preventDefault();
				event.stopPropagation();

				var index = parseInt( $( event.currentTarget ).data( 'tab-index' ), 10 );

				this.activateEditorTab( index );
			}

			onAddChild( childView ) {
				var index = childView.model.attributes.dataIndex || ( childView._index + 1 );
				var widgetNumber = this.getIDInt();
				var tabTitle = 'Tab ' + index;
				var settings = this.model.get( 'settings' );

				if ( settings && settings.get( 'tabs' ) && settings.get( 'tabs' ).models ) {
					var tabModel = settings.get( 'tabs' ).models[ index - 1 ];
					if ( tabModel && tabModel.get( 'tab_title' ) ) {
						tabTitle = tabModel.get( 'tab_title' );
					}
				}

				childView.$el.addClass( 'toaew-stabs__pane' );
				childView.$el.attr( {
					id: 'toaew-stab-pane-' + widgetNumber + '-' + index,
					role: 'tabpanel',
					'aria-labelledby': 'toaew-stab-title-' + widgetNumber + '-' + index,
					'data-tab-index': index,
					'data-tab-label': tabTitle,
				} );

				if ( isEditMode() ) {
					if ( 1 === index ) {
						childView.$el.addClass( 'is-active' ).removeAttr( 'hidden' );
					} else {
						childView.$el.removeClass( 'is-active' ).attr( 'hidden', 'hidden' );
					}
					return;
				}

				if ( 1 === index ) {
					childView.$el.addClass( 'is-active' );
				} else {
					childView.$el.attr( 'hidden', 'hidden' );
				}
			}
		}

		/**
		 * Element type — NestedElementBase supplies NestedModelBase via getModel().
		 */
		class ScrollableTabsElementType extends NestedElementBase {
			getType() {
				return WIDGET_TYPE;
			}

			getView() {
				return ScrollableTabsView;
			}
		}

		elementTypeInstance = new ScrollableTabsElementType();
		return true;
	}

	function registerElementType() {
		if ( isRegistered ) {
			patchExistingWidgetModels();
			return true;
		}

		if ( ! isNestedElementsReady() ) {
			return false;
		}

		if ( ! buildElementTypeInstance() ) {
			return false;
		}

		ensureWidgetsCacheDefaults();
		patchNestedRepeaterControl();
		installRepeaterCommandSync();

		elementor.elementsManager.registerElementType( elementTypeInstance );
		isRegistered = true;
		patchExistingWidgetModels();

		return true;
	}

	window.toaewScrollableTabsRegister = registerElementType;

	function scheduleBoot() {
		if ( registerElementType() ) {
			return;
		}

		if ( bootAttempts >= MAX_BOOT_ATTEMPTS ) {
			return;
		}

		bootAttempts += 1;
		setTimeout( scheduleBoot, 50 );
	}

	function boot() {
		scheduleBoot();
	}

	/**
	 * Elementor 4.x nested-elements boot (modules/nested-elements/assets/js/editor/index.js):
	 *
	 * 1. elementor:init-components runs
	 * 2. elementor.modules.nestedElements = import( module )  — briefly a Promise (internal)
	 * 3. Promise resolves → elementor.modules.nestedElements = NestedElementsModule instance
	 * 4. NestedElementBase + NestedView load; $e.components.get( 'nested-elements' ).exports is set
	 * 5. elementor/nested-element-type-loaded fires on elementorCommon.elements.$window
	 *
	 * Do NOT call elementor.modules.nestedElements.then() from third-party code. After step 3 it is
	 * a module instance, not a Promise — .then() throws. Use the event below or poll isNestedElementsReady().
	 */
	function getElementorEditorWindow() {
		if ( window.elementorCommon && elementorCommon.elements && elementorCommon.elements.$window ) {
			return elementorCommon.elements.$window;
		}

		return $( window );
	}

	function initBootListeners() {
		var $editorWindow = getElementorEditorWindow();

		// Primary signal: NestedElementBase + NestedView are ready (Elementor 4.1.4+).
		$editorWindow.on( 'elementor/nested-element-type-loaded', boot );

		// Retry while Elementor is still loading nested modules.
		$editorWindow.on( 'elementor/init-components', boot );

		$( window ).on( 'elementor:init elementor:loaded elementor/preview:loaded', boot );
	}

	initBootListeners();
	boot();
}( jQuery ) );
