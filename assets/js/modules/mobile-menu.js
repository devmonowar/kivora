/**
 * Mobile navigation: hamburger toggle, submenu expand/collapse, focus
 * trap, and Esc-to-close (04-content-areas/01-header-system.md §4,
 * 03-navigation-system.md §4 and §7).
 */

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

	function closeMenu() {
		nav.classList.remove( 'is-open' );
		toggle.setAttribute( 'aria-expanded', 'false' );
		document.removeEventListener( 'keydown', onKeydown );
		closeSubmenus();

		if ( lastFocused ) {
			lastFocused.focus();
		}
	}

	function openMenu() {
		lastFocused = document.activeElement;
		nav.classList.add( 'is-open' );
		toggle.setAttribute( 'aria-expanded', 'true' );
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

		const submenuToggle = closeSubmenus();

		if ( submenuToggle ) {
			submenuToggle.focus();
			event.stopPropagation();
		}
	} );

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
