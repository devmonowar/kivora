/**
 * Scrollable regions: tables and code blocks that scroll sideways.
 *
 * Core's table block and the theme's code blocks scroll horizontally when
 * their content is wider than the column (a four-column table on a phone, a
 * long line of code). A mouse or touch user can scroll them; a keyboard user
 * cannot reach a scroll container that holds nothing focusable, so the rest
 * of the content is out of reach (WCAG 2.1.1).
 *
 * Only while a block actually overflows does it become a named, focusable
 * group, so arrow keys scroll it; otherwise it is left exactly as it was. A
 * group, not a region: several of them on one page must not add unnamed or
 * same-named landmarks.
 */

const SELECTOR = '.wp-block-table, .wp-block-code, .wp-block-preformatted, .kivora-entry__content pre, .kivora-comments pre';
const MARK = 'data-kivora-scroll-region';

function readLabel() {
	const node = document.getElementById( 'kivora-ui-config' );

	if ( ! node ) {
		return '';
	}

	try {
		return JSON.parse( node.textContent ).scrollRegion || '';
	} catch ( error ) {
		return '';
	}
}

export function initScrollableRegions() {
	// The selectors overlap (a code block is also a pre), so de-duplicate.
	const regions = Array.from( new Set( document.querySelectorAll( SELECTOR ) ) );

	if ( ! regions.length ) {
		return;
	}

	const fallbackLabel = readLabel();

	const update = ( element ) => {
		const overflows = element.scrollWidth > element.clientWidth + 1;
		const managed = element.hasAttribute( MARK );

		if ( overflows && ! managed ) {
			// Never take over a block an author already made focusable.
			if ( element.hasAttribute( 'tabindex' ) ) {
				return;
			}

			const caption = element.querySelector( 'figcaption' );
			const label = caption ? caption.textContent.trim() : fallbackLabel;

			element.setAttribute( MARK, '' );
			element.setAttribute( 'tabindex', '0' );
			element.setAttribute( 'role', 'group' );

			if ( label ) {
				element.setAttribute( 'aria-label', label );
			}
		} else if ( ! overflows && managed ) {
			element.removeAttribute( MARK );
			element.removeAttribute( 'tabindex' );
			element.removeAttribute( 'role' );
			element.removeAttribute( 'aria-label' );
		}
	};

	regions.forEach( update );

	if ( 'ResizeObserver' in window ) {
		const observer = new ResizeObserver( ( entries ) => {
			entries.forEach( ( entry ) => update( entry.target ) );
		} );

		regions.forEach( ( element ) => observer.observe( element ) );
	}
}
