/**
 * Background inertness for overlays.
 *
 * Both the mobile menu and the search modal cover the page without removing
 * it from the accessibility tree: a screen reader could still read (and a
 * pointer could still click) the dimmed content behind them. `inert` removes
 * everything outside the overlay from focus, hit testing and assistive tech,
 * and is restored exactly where this module set it.
 */

const RELEVANT = [ 'SCRIPT', 'STYLE', 'LINK', 'META', 'TEMPLATE' ];

/** @type {WeakMap<Element, Element[]>} */
const applied = new WeakMap();

/*
 * Overlays currently holding the page. `inert` stops focus and clicks but not
 * the wheel or a touch drag, so the page behind kept scrolling under an open
 * panel; the root class (global.css) locks it until the last overlay closes.
 */
const open = new Set();
const LOCK_CLASS = 'kivora-overlay-open';

export function inertBackground( overlay ) {
	const targets = new Set();

	/*
	 * Everything beside the overlay's ancestor chain: for the search modal
	 * that is the page around the header (the modal itself lives in the
	 * header), for the mobile panel the branding, actions and modal beside
	 * the nav.
	 */
	Array.from( document.body.children ).forEach( ( child ) => {
		if ( child.contains( overlay ) || RELEVANT.includes( child.tagName ) ) {
			return;
		}

		targets.add( child );
	} );

	let node = overlay;

	while ( node && node !== document.body ) {
		const parent = node.parentElement;

		if ( ! parent ) {
			break;
		}

		Array.from( parent.children ).forEach( ( sibling ) => {
			if ( sibling === node || RELEVANT.includes( sibling.tagName ) ) {
				return;
			}

			targets.add( sibling );
		} );

		node = parent;
	}

	const changed = [];

	targets.forEach( ( element ) => {
		if ( ! element.inert ) {
			element.inert = true;
			changed.push( element );
		}
	} );

	applied.set( overlay, changed );

	open.add( overlay );
	document.documentElement.classList.add( LOCK_CLASS );
}

export function restoreBackground( overlay ) {
	( applied.get( overlay ) || [] ).forEach( ( element ) => {
		element.inert = false;
	} );

	applied.delete( overlay );

	open.delete( overlay );

	if ( open.size === 0 ) {
		document.documentElement.classList.remove( LOCK_CLASS );
	}
}
