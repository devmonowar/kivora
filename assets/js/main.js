/**
 * Frontend entry point, enqueued as a native ES module (02-development/
 * 05-javascript-architecture.md §3, §6).
 */

import { initLiveSearch } from './modules/live-search.js';
import { initMobileMenu } from './modules/mobile-menu.js';
import { initSearchModal } from './modules/search-modal.js';
import { initStickyHeader } from './modules/sticky-header.js';

initMobileMenu();
initSearchModal();
initStickyHeader();
initLiveSearch();
