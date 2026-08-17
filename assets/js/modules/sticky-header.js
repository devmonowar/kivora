/**
 * Sticky header: toggles .is-sticky via IntersectionObserver watching a
 * sentinel element, rather than a scroll listener
 * (04-content-areas/01-header-system.md §5, 02-development/05-javascript-architecture.md §4).
 */

export function initStickyHeader() {
	const header = document.querySelector( '.kivora-site-header--sticky' );
	const sentinel = document.querySelector( '.kivora-header-sentinel' );

	if ( ! header || ! sentinel || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	const observer = new IntersectionObserver( ( entries ) => {
		header.classList.toggle( 'is-sticky', ! entries[ 0 ].isIntersecting );
	} );

	observer.observe( sentinel );
}
