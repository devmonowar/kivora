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

	const reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	document.querySelectorAll( '.kivora-hero-slider' ).forEach( ( slider ) => {
		const track = slider.querySelector( ':scope > .kivora-hero-slider__track' );
		const slides = track ? Array.from( track.querySelectorAll( ':scope > .kivora-hero-slider__slide' ) ) : [];

		if ( ! track || slides.length < 2 ) {
			return;
		}

		slider.setAttribute( 'role', 'region' );
		slider.setAttribute( 'aria-roledescription', 'carousel' );
		slider.setAttribute( 'aria-label', config.region );

		slides.forEach( ( slide, index ) => {
			slide.setAttribute( 'role', 'group' );
			slide.setAttribute( 'aria-roledescription', 'slide' );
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

		const stop = () => {
			if ( timer ) {
				window.clearInterval( timer );
				timer = null;
			}
		};
		const start = () => {
			if ( ! playing || timer || document.hidden ) {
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
				start();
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

		slider.addEventListener( 'pointerenter', stop );
		slider.addEventListener( 'pointerleave', start );
		slider.addEventListener( 'focusin', stop );
		slider.addEventListener( 'focusout', start );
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
