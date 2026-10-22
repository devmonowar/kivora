/**
 * Mobile navigation: hamburger toggle, submenu expand/collapse, focus
 * trap, and Esc-to-close (04-content-areas/01-header-system.md §4,
 * 03-navigation-system.md §4 and §7).
 */

import { inertBackground, restoreBackground } from './background-inert.js';
import { trapFocus } from './focus-trap.js';

export function initMobileMenu() {
	const toggle = document.querySelector( '.kivora-menu-toggle' );
	const nav = document.getElementById( 'kivora-primary-menu' );

	if ( ! toggle || ! nav ) {
		return;
	}

	let lastFocused = null;

	/**
	 * Closes every submenu the toggle button opened.
	 *
	 * @return {HTMLElement|null} The first toggle that was closed, so the
	 *                           caller can put focus back on it.
	 */
	function closeSubmenus() {
		const open = nav.querySelectorAll( '.menu-item-has-children[data-kivora-submenu-open="true"]' );
		let firstToggle = null;

		open.forEach( ( item ) => {
			item.setAttribute( 'data-kivora-submenu-open', 'false' );

			const submenuToggle = item.querySelector( '.kivora-submenu-toggle' );

			if ( submenuToggle ) {
				submenuToggle.setAttribute( 'aria-expanded', 'false' );

				if ( ! firstToggle ) {
					firstToggle = submenuToggle;
				}
			}
		} );

		return firstToggle;
	}

	function closeMenu( restoreFocus = true ) {
		nav.classList.remove( 'is-open' );
		toggle.setAttribute( 'aria-expanded', 'false' );
		document.removeEventListener( 'keydown', onKeydown );
		closeSubmenus();
		restoreBackground( nav );

		// Back to whatever opened the panel; failing that, the toggle. Safari
		// does not focus a tapped button, so lastFocused can be <body>, which
		// would leave focus inside the panel that has just been hidden.
		if ( restoreFocus ) {
			( lastFocused && lastFocused !== document.body && ! nav.contains( lastFocused ) ? lastFocused : toggle ).focus();
		}
	}

	// Widening past the mobile breakpoint (a rotated tablet, a resized
	// window) turns the panel back into the inline nav, but left it flagged
	// open: the page stayed inert and Escape still belonged to the panel.
	// The hamburger that held focus is hidden at that width, so focus is
	// left where it is rather than sent to a control that no longer shows.
	const mobileQuery = window.matchMedia( '(max-width: 782px)' );

	const onBreakpoint = ( event ) => {
		if ( ! event.matches && nav.classList.contains( 'is-open' ) ) {
			closeMenu( false );
		}
	};

	// Safari before 14 only has the older addListener() on MediaQueryList.
	if ( mobileQuery.addEventListener ) {
		mobileQuery.addEventListener( 'change', onBreakpoint );
	} else {
		mobileQuery.addListener( onBreakpoint );
	}

	function openMenu() {
		lastFocused = document.activeElement;
		nav.classList.add( 'is-open' );
		toggle.setAttribute( 'aria-expanded', 'true' );
		inertBackground( nav );
		document.addEventListener( 'keydown', onKeydown );

		const firstFocus = nav.querySelector( '.kivora-menu-close' ) || nav.querySelector( 'a' );

		if ( firstFocus ) {
			firstFocus.focus();
		}
	}

	function onKeydown( event ) {
		if ( event.key === 'Escape' ) {
			closeMenu();
			return;
		}

		trapFocus( nav, event );
	}

	// Esc closes an open submenu and hands focus back to the button that
	// opened it. On the wide layout that button is the only way in, and a
	// submenu left open with no Escape route traps the pointer-and-keyboard
	// user together. Registered on the nav rather than on the document so it
	// works whether or not the mobile panel is open, and its
	// stopPropagation() keeps a first Esc from also closing the panel: the
	// panel is the second Esc.
	nav.addEventListener( 'keydown', ( event ) => {
		if ( event.key !== 'Escape' ) {
			return;
		}

		dismissHoveredSubmenu();

		const submenuToggle = closeSubmenus();

		if ( submenuToggle ) {
			submenuToggle.focus();
			event.stopPropagation();
		}
	} );

	/*
	 * A submenu opened by hovering is CSS-only (li:hover), so Escape has no
	 * state to toggle. Remember the dismissal on the item itself until the
	 * pointer leaves it: hovering again without moving away keeps it closed,
	 * which is the only way to express "closed" against a :hover rule.
	 */
	function dismissHoveredSubmenu() {
		const item = Array.from( nav.querySelectorAll( '.menu-item-has-children' ) ).find(
			( candidate ) => candidate.matches( ':hover' ) && candidate.querySelector( ':scope > ul' )
		);

		if ( item ) {
			item.setAttribute( 'data-kivora-hover-dismissed', 'true' );
		}
	}

	document.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'Escape' ) {
			dismissHoveredSubmenu();
		}
	} );

	document.addEventListener(
		'pointermove',
		( event ) => {
			nav.querySelectorAll( '[data-kivora-hover-dismissed="true"]' ).forEach( ( item ) => {
				if ( ! item.contains( event.target ) ) {
					item.removeAttribute( 'data-kivora-hover-dismissed' );
				}
			} );
		},
		{ passive: true }
	);

	toggle.addEventListener( 'click', () => {
		if ( nav.classList.contains( 'is-open' ) ) {
			closeMenu();
		} else {
			openMenu();
		}
	} );

	const close = nav.querySelector( '.kivora-menu-close' );

	if ( close ) {
		close.addEventListener( 'click', closeMenu );
	}

	// Click-to-expand submenus via the walker-rendered toggle button
	// (dropdown behavior is hover-driven on desktop via CSS
	// :hover/:focus-within; touch/mobile needs an explicit trigger since
	// there is no hover, per 03-navigation-system.md §3).
	nav.addEventListener( 'click', ( event ) => {
		const submenuToggle = event.target.closest( '.kivora-submenu-toggle' );

		if ( ! submenuToggle ) {
			return;
		}

		const parentItem = submenuToggle.closest( '.menu-item-has-children' );
		const isOpen = submenuToggle.getAttribute( 'aria-expanded' ) === 'true';

		submenuToggle.setAttribute( 'aria-expanded', isOpen ? 'false' : 'true' );
		parentItem.setAttribute( 'data-kivora-submenu-open', isOpen ? 'false' : 'true' );
	} );

	// Tabbing out of the navigation closes any submenu a toggle opened:
	// left open, a dropdown covered whatever took focus next, and Escape
	// no longer reached it once focus had left the nav. Inside the mobile
	// panel focus cannot leave, so this only acts on the wide layout.
	//
	// Only a move to another element counts. A tap or click on a blank part
	// of an open dropdown sends focus to nothing (relatedTarget is null),
	// and closing then shut the submenu under a touch user's finger; a click
	// that really lands outside the nav is handled by the listener below.
	nav.addEventListener( 'focusout', ( event ) => {
		if (
			nav.classList.contains( 'is-open' ) ||
			! event.relatedTarget ||
			nav.contains( event.relatedTarget )
		) {
			return;
		}

		closeSubmenus();
	} );

	// A toggle-opened submenu stays open until its toggle is pressed again —
	// on desktop that reads as "the menu won't close". Clicking anywhere
	// outside the navigation puts every submenu back.
	document.addEventListener( 'click', ( event ) => {
		if ( nav.contains( event.target ) ) {
			return;
		}

		closeSubmenus();
	} );
}
