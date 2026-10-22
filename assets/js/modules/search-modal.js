/**
 * Header search modal: open/close, focus trap, Esc-to-close, and
 * screen-reader-announced state (04-content-areas/08-search-system.md §5).
 */

import { inertBackground, restoreBackground } from './background-inert.js';
import { trapFocus } from './focus-trap.js';

export function initSearchModal() {
	const trigger = document.querySelector( '.kivora-search-trigger' );
	const modal = document.getElementById( 'kivora-search-modal' );

	if ( ! trigger || ! modal ) {
		return;
	}

	const closeButton = modal.querySelector( '.kivora-search-modal__close' );
	const input = modal.querySelector( 'input[type="search"]' );
	let lastFocused = null;

	function closeModal() {
		modal.hidden = true;
		trigger.setAttribute( 'aria-expanded', 'false' );
		document.removeEventListener( 'keydown', onKeydown );
		restoreBackground( modal );

		// Back to whatever opened the dialog; failing that, the trigger. Safari
		// does not focus a tapped button, so lastFocused can be <body>, which
		// would leave focus inside the dialog that has just been hidden.
		( lastFocused && lastFocused !== document.body && ! modal.contains( lastFocused ) ? lastFocused : trigger ).focus();
	}

	function openModal() {
		lastFocused = document.activeElement;
		modal.hidden = false;
		trigger.setAttribute( 'aria-expanded', 'true' );
		inertBackground( modal );
		document.addEventListener( 'keydown', onKeydown );

		if ( input ) {
			input.focus();
		}
	}

	function onKeydown( event ) {
		if ( event.key === 'Escape' ) {
			closeModal();
			return;
		}

		trapFocus( modal, event );
	}

	trigger.addEventListener( 'click', openModal );
	closeButton?.addEventListener( 'click', closeModal );

	modal.addEventListener( 'click', ( event ) => {
		if ( event.target === modal ) {
			closeModal();
		}
	} );
}
