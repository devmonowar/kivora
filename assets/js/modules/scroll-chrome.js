/**
 * Scroll chrome: back-to-top visibility and the reading progress bar.
 *
 * Both are passive scroll readers (02-development/05-javascript-architecture.md
 * §4): a single rAF-throttled listener updates both, and both respect
 * prefers-reduced-motion — the button jumps instead of smooth-scrolling,
 * and both stay inert where their markup is absent.
 */

const REVEAL_AFTER_PX = 600;

export function initScrollChrome() {
	const toTop = document.querySelector( '.kivora-back-to-top' );
	const progress = document.querySelector( '.kivora-reading-progress__bar' );

	if ( ! toTop && ! progress ) {
		return;
	}

	const reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	const paint = () => {
		const y = window.scrollY;

		// Never hide the button out from under keyboard focus: scrolling up
		// with the arrow keys would otherwise drop focus onto <body>.
		if ( toTop && document.activeElement !== toTop ) {
			toTop.hidden = y < REVEAL_AFTER_PX;
		}

		if ( progress ) {
			const max = document.documentElement.scrollHeight - window.innerHeight;
			const ratio = max > 0 ? Math.min( 1, Math.max( 0, y / max ) ) : 0;
			progress.style.transform = `scaleX(${ ratio })`;
		}
	};

	let ticking = false;
	window.addEventListener( 'scroll', () => {
		if ( ticking ) {
			return;
		}
		ticking = true;
		window.requestAnimationFrame( () => {
			paint();
			ticking = false;
		} );
	}, { passive: true } );

	if ( toTop ) {
		toTop.addEventListener( 'click', () => {
			window.scrollTo( { top: 0, behavior: reducedMotion ? 'auto' : 'smooth' } );

			/*
			 * The button hides itself above 600px, so the click would drop a
			 * keyboard user's focus onto <body>. Hand focus to the main
			 * region instead, which is where the scroll is taking them.
			 */
			const main = document.getElementById( 'kivora-content' );

			if ( main ) {
				main.focus( { preventScroll: true } );
			}
		} );

		// paint() keeps the button while it has focus; once focus moves on,
		// apply the scroll position it skipped instead of waiting for the
		// next scroll event.
		toTop.addEventListener( 'blur', paint );
	}

	paint();
}
