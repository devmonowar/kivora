/**
 * Hero slider: arrows, dots, and autoplay over a natively scrolling track.
 *
 * The track (assets/css/blocks/cover-hero-slider.css) scrolls with
 * scroll-snap, so touch and keyboard scrolling work with no script at all;
 * this module only adds controls on top and returns early where there is
 * nothing to enhance. Positions use offsetLeft, which stays correct in
 * right-to-left languages where scrollLeft does not.
 */

const AUTOPLAY_MS = 7000;

function readConfig() {
	const node = document.getElementById( 'kivora-hero-slider-config' );

	if ( ! node ) {
		return null;
	}

	try {
		return JSON.parse( node.textContent );
	} catch ( error ) {
		return null;
	}
}

function goTo( track, slides, index, smooth ) {
	const target = ( index + slides.length ) % slides.length;
	track.scrollTo( {
		left: slides[ target ].offsetLeft,
		behavior: smooth ? 'smooth' : 'auto',
	} );
	return target;
}

function currentIndex( track, slides ) {
	let best = 0;
	let bestDistance = Math.abs( slides[ 0 ].offsetLeft - track.scrollLeft );

	for ( let i = 1; i < slides.length; i++ ) {
		const distance = Math.abs( slides[ i ].offsetLeft - track.scrollLeft );
		if ( distance < bestDistance ) {
			best = i;
			bestDistance = distance;
		}
	}

	return best;
}

function format( template, first, second ) {
	return template.replace( '%1$d', first ).replace( '%2$d', second ).replace( '%d', first );
}

export function initHeroSlider() {
	const config = readConfig();

	if ( ! config ) {
		return;
	}

	const motionQuery = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	const reducedMotion = motionQuery.matches;

	document.querySelectorAll( '.kivora-hero-slider' ).forEach( ( slider ) => {
		const track = slider.querySelector( ':scope > .kivora-hero-slider__track' );
		const slides = track ? Array.from( track.querySelectorAll( ':scope > .kivora-hero-slider__slide' ) ) : [];

		if ( ! track || slides.length < 2 ) {
			return;
		}

		slider.setAttribute( 'role', 'region' );
		slider.setAttribute( 'aria-roledescription', config.carousel || 'carousel' );
		slider.setAttribute( 'aria-label', config.region );

		slides.forEach( ( slide, index ) => {
			slide.setAttribute( 'role', 'group' );
			slide.setAttribute( 'aria-roledescription', config.slide || 'slide' );
			slide.setAttribute( 'aria-label', format( config.slideOf, index + 1, slides.length ) );
		} );

		const prev = document.createElement( 'button' );
		prev.type = 'button';
		prev.className = 'kivora-hero-slider__prev';
		prev.setAttribute( 'aria-label', config.prev );
		prev.textContent = '‹';

		const next = document.createElement( 'button' );
		next.type = 'button';
		next.className = 'kivora-hero-slider__next';
		next.setAttribute( 'aria-label', config.next );
		next.textContent = '›';

		const dots = document.createElement( 'ol' );
		dots.className = 'kivora-hero-slider__dots';
		const dotButtons = slides.map( ( slide, index ) => {
			const item = document.createElement( 'li' );
			const dot = document.createElement( 'button' );
			dot.type = 'button';
			dot.setAttribute( 'aria-label', format( config.goTo, index + 1, slides.length ) );
			item.appendChild( dot );
			dots.appendChild( item );
			return dot;
		} );

		slider.appendChild( prev );
		slider.appendChild( next );
		slider.appendChild( dots );

		let active = -1;

		const paint = () => {
			const index = currentIndex( track, slides );
			if ( index === active ) {
				return;
			}
			active = index;
			dotButtons.forEach( ( dot, i ) => {
				if ( i === index ) {
					dot.setAttribute( 'aria-current', 'true' );
				} else {
					dot.removeAttribute( 'aria-current' );
				}
			} );

			/*
			 * Slides scrolled out of view are hidden content: Tab must not
			 * land on their buttons and a screen reader must not read them
			 * as if they were on screen. The controls move between slides;
			 * inert takes the others out of focus and the accessibility tree
			 * while still letting a touch swipe scroll the track.
			 */
			slides.forEach( ( slide, i ) => {
				slide.inert = i !== index;
			} );
		};

		let ticking = false;
		track.addEventListener( 'scroll', () => {
			if ( ticking ) {
				return;
			}
			ticking = true;
			window.requestAnimationFrame( () => {
				paint();
				ticking = false;
			} );
		}, { passive: true } );

		const smooth = ! reducedMotion;
		prev.addEventListener( 'click', () => goTo( track, slides, currentIndex( track, slides ) - 1, smooth ) );
		next.addEventListener( 'click', () => goTo( track, slides, currentIndex( track, slides ) + 1, smooth ) );
		dotButtons.forEach( ( dot, index ) => {
			dot.addEventListener( 'click', () => goTo( track, slides, index, smooth ) );
		} );

		paint();

		if ( reducedMotion ) {
			return;
		}

		let timer = null;
		let playing = true;

		/*
		 * Hover and focus pause the slider independently: resuming when the
		 * pointer left, while keyboard focus was still on a slide, scrolled
		 * the focused slide out of view (and the reverse on focusout).
		 */
		let hovered = false;
		let focused = false;

		const stop = () => {
			if ( timer ) {
				window.clearInterval( timer );
				timer = null;
			}
		};
		// `force` is the Play button: an explicit request to move, even with
		// focus on that very button inside the slider.
		const start = ( force = false ) => {
			if ( ! playing || timer || document.hidden || motionQuery.matches ) {
				return;
			}

			if ( ! force && ( hovered || focused ) ) {
				return;
			}
			timer = window.setInterval( () => {
				goTo( track, slides, currentIndex( track, slides ) + 1, true );
			}, AUTOPLAY_MS );
		};

		/*
		 * Anything that moves on its own for more than five seconds has to be
		 * stoppable, so the slider has a control that stops it for good rather
		 * than only while the pointer or focus happens to be inside.
		 */
		const pause = document.createElement( 'button' );
		pause.type = 'button';
		pause.className = 'kivora-hero-slider__pause';
		pause.setAttribute( 'aria-label', config.pauseLabel );
		pause.textContent = config.pause;

		pause.addEventListener( 'click', () => {
			playing = ! playing;

			if ( playing ) {
				start( true );
			} else {
				stop();
			}

			pause.textContent = playing ? config.pause : config.play;
			pause.setAttribute( 'aria-label', playing ? config.pauseLabel : config.playLabel );
		} );

		/*
		 * First in the DOM as well as first in reading order: the control that
		 * stops the movement should be reachable before the slides it moves
		 * (appended last, a keyboard user met it only after every slide link).
		 */
		slider.prepend( pause );

		slider.addEventListener( 'pointerenter', () => {
			hovered = true;
			stop();
		} );
		slider.addEventListener( 'pointerleave', () => {
			hovered = false;
			start();
		} );
		slider.addEventListener( 'focusin', () => {
			focused = true;
			stop();
		} );
		slider.addEventListener( 'focusout', ( event ) => {
			if ( slider.contains( event.relatedTarget ) ) {
				return;
			}

			focused = false;
			start();
		} );

		// Turning on "reduce motion" mid-visit stops the slider for good,
		// as it would have been stopped had the setting been on at load.
		const onMotionChange = ( event ) => {
			if ( event.matches ) {
				stop();
			}
		};

		if ( motionQuery.addEventListener ) {
			motionQuery.addEventListener( 'change', onMotionChange );
		} else {
			motionQuery.addListener( onMotionChange );
		}
		document.addEventListener( 'visibilitychange', () => {
			if ( document.hidden ) {
				stop();
			} else {
				start();
			}
		} );

		start();
	} );
}
