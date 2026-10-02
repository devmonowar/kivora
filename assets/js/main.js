/**
 * Frontend entry point, enqueued as a native ES module (02-development/
 * 05-javascript-architecture.md §3, §6).
 */

import { initHeroSlider } from './modules/hero-slider.js';
import { initLiveSearch } from './modules/live-search.js';
import { initMobileMenu } from './modules/mobile-menu.js';
import { initScrollChrome } from './modules/scroll-chrome.js';
import { initSearchModal } from './modules/search-modal.js';
import { initStickyHeader } from './modules/sticky-header.js';

initHeroSlider();
initMobileMenu();
initScrollChrome();
initSearchModal();
initStickyHeader();
initLiveSearch();
