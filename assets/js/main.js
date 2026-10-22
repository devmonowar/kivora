/**
 * Frontend entry point, enqueued as a native ES module (02-development/
 * 05-javascript-architecture.md §3, §6).
 */

import { initHeroSlider } from './modules/hero-slider.js';
import { initLiveSearch } from './modules/live-search.js';
import { initMobileMenu } from './modules/mobile-menu.js';
import { initScrollChrome } from './modules/scroll-chrome.js';
import { initScrollableRegions } from './modules/scrollable-regions.js';
import { initSearchModal } from './modules/search-modal.js';
import { initStickyHeader } from './modules/sticky-header.js';

/*
 * Reaching this line means every module imported: tell the fallback in
 * Kivora\Assets\Manager::print_js_detection() not to revert to the no-js
 * styles at the load event.
 */
document.documentElement.classList.add( 'kivora-js-ready' );

/*
 * Each feature starts on its own: one that throws (an unexpected plugin
 * markup change, an old browser missing an API) must not leave the ones
 * after it uninitialised — the mobile menu above all, whose panel is hidden
 * by CSS and only opens through script.
 */
[
	initHeroSlider,
	initMobileMenu,
	initScrollChrome,
	initSearchModal,
	initStickyHeader,
	initLiveSearch,
	initScrollableRegions,
].forEach( ( init ) => {
	try {
		init();
	} catch ( error ) {
		// eslint-disable-next-line no-console
		console.error( error );
	}
} );
