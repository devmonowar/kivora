/**
 * Minimal focus trap: keeps Tab/Shift+Tab cycling within `container`.
 * Shared by the mobile menu and search modal (both require focus trapping
 * per 02-development/05-javascript-architecture.md A5).
 *
 * Collapsed submenus and hidden controls still match the selector below, but
 * the browser skips them when tabbing. Counting them made the last element
 * unreachable, so the wrap-around check never fired and Tab left the panel.
 * Only elements a user can actually reach are counted.
 */

const FOCUSABLE_SELECTOR =
	'a[href], button:not([disabled]), input:not([disabled]), textarea:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])';

function isReachable( element ) {
	if ( element.closest( '[inert]' ) ) {
		return false;
	}

	const style = window.getComputedStyle( element );

	if ( style.visibility === 'hidden' || style.display === 'none' ) {
		return false;
	}

	return element.getClientRects().length > 0;
}

export function trapFocus( container, event ) {
	if ( event.key !== 'Tab' ) {
		return;
	}

	const focusable = Array.from(
		container.querySelectorAll( FOCUSABLE_SELECTOR )
	).filter( isReachable );

	if ( focusable.length === 0 ) {
		return;
	}

	const first = focusable[ 0 ];
	const last = focusable[ focusable.length - 1 ];

	if ( event.shiftKey && document.activeElement === first ) {
		event.preventDefault();
		last.focus();
	} else if ( ! event.shiftKey && document.activeElement === last ) {
		event.preventDefault();
		first.focus();
	}
}
