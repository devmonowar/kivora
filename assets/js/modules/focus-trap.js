/**
 * Minimal focus trap: keeps Tab/Shift+Tab cycling within `container`.
 * Shared by the mobile menu and search modal (both require focus trapping
 * per 02-development/05-javascript-architecture.md §5).
 */

const FOCUSABLE_SELECTOR =
	'a[href], button:not([disabled]), input:not([disabled]), textarea:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])';

export function trapFocus( container, event ) {
	if ( event.key !== 'Tab' ) {
		return;
	}

	const focusable = container.querySelectorAll( FOCUSABLE_SELECTOR );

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
