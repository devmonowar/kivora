/**
 * Keyboard operability of the interactive components.
 *
 * Every widget that opens over the page has the same three obligations: open
 * from the keyboard, keep focus inside while open, and return focus to whatever
 * opened it when dismissed. A component can look perfect and still trap a
 * keyboard user permanently, so this drives it with real key presses.
 *
 * Covers the search modal (desktop) and the mobile navigation.
 *
 * Usage: node tests/visual/keyboard-check.js
 */

const { loadPlaywright, siteUrls, collectErrors } = require( './playwright.js' );

const results = [];

/**
 * Records a check result.
 *
 * @param {string}  label  What was checked.
 * @param {boolean} passed Result.
 * @param {string}  detail Shown on failure.
 */
function check( label, passed, detail = '' ) {
	results.push( { label, passed, detail } );
	console.log( `${ passed ? 'PASS' : 'FAIL' } ${ label }` );

	if ( ! passed && detail ) {
		console.log( `       ${ detail }` );
	}
}

/**
 * Describes the currently focused element.
 *
 * @param {import('playwright').Page} page Playwright page.
 * @return {Promise<string>}
 */
function focusedDescription( page ) {
	return page.evaluate( () => {
		const el = document.activeElement;

		if ( ! el || el === document.body ) {
			return 'body';
		}

		const classes = typeof el.className === 'string' ? el.className.trim().split( /\s+/ ).join( '.' ) : '';
		return `${ el.tagName.toLowerCase() }${ classes ? '.' + classes : '' }`;
	} );
}

/**
 * True when focus is inside the given selector.
 *
 * @param {import('playwright').Page} page     Playwright page.
 * @param {string}                    selector Container selector.
 * @return {Promise<boolean>}
 */
function focusInside( page, selector ) {
	return page.evaluate( ( sel ) => {
		const container = document.querySelector( sel );
		return Boolean( container && document.activeElement && container.contains( document.activeElement ) );
	}, selector );
}

async function testSearchModal( browser, url ) {
	const context = await browser.newContext( { viewport: { width: 1440, height: 900 } } );
	const page = await context.newPage();
	collectErrors( page );

	await page.goto( url, { waitUntil: 'networkidle' } );

	const trigger = page.locator( '.kivora-search-trigger' ).first();

	if ( ( await trigger.count() ) === 0 ) {
		check( 'search modal: trigger exists', false, 'no .kivora-search-trigger in the header' );
		await context.close();
		return;
	}

	check( 'search modal: trigger exists', true );

	// Reach the trigger by keyboard, not by clicking it.
	await trigger.focus();
	await page.keyboard.press( 'Enter' );
	await page.waitForTimeout( 300 );

	const modalOpen = await page.evaluate( () => {
		const modal = document.querySelector( '.kivora-search-modal' );

		if ( ! modal ) {
			return false;
		}

		const style = window.getComputedStyle( modal );
		return style.display !== 'none' && style.visibility !== 'hidden' && Number( style.opacity ) > 0;
	} );

	check( 'search modal: opens on Enter', modalOpen );

	const focusMovedIn = await focusInside( page, '.kivora-search-modal' );
	check( 'search modal: focus moves into the modal', focusMovedIn, `focus is on ${ await focusedDescription( page ) }` );

	// Tab all the way round; focus must never leave the modal.
	let escaped = false;

	for ( let i = 0; i < 12; i++ ) {
		await page.keyboard.press( 'Tab' );

		if ( ! ( await focusInside( page, '.kivora-search-modal' ) ) ) {
			escaped = true;
			break;
		}
	}

	check( 'search modal: focus stays trapped over 12 tabs', ! escaped, escaped ? `focus escaped to ${ await focusedDescription( page ) }` : '' );

	await page.keyboard.press( 'Escape' );
	await page.waitForTimeout( 300 );

	const modalClosed = await page.evaluate( () => {
		const modal = document.querySelector( '.kivora-search-modal' );

		if ( ! modal ) {
			return true;
		}

		const style = window.getComputedStyle( modal );
		return style.display === 'none' || style.visibility === 'hidden' || Number( style.opacity ) === 0;
	} );

	check( 'search modal: closes on Escape', modalClosed );

	const focusRestored = await page.evaluate( () =>
		Boolean( document.activeElement && document.activeElement.closest( '.kivora-search-trigger' ) )
	);

	check( 'search modal: focus returns to the trigger', focusRestored, `focus is on ${ await focusedDescription( page ) }` );

	await context.close();
}

async function testMobileNavigation( browser, url ) {
	const context = await browser.newContext( { viewport: { width: 390, height: 844 } } );
	const page = await context.newPage();
	collectErrors( page );

	await page.goto( url, { waitUntil: 'networkidle' } );

	const toggle = page.locator( '.kivora-menu-toggle' ).first();

	if ( ( await toggle.count() ) === 0 ) {
		check( 'mobile nav: toggle exists', false, 'no .kivora-menu-toggle at mobile width' );
		await context.close();
		return;
	}

	check( 'mobile nav: toggle exists', true );

	const expandedBefore = await toggle.getAttribute( 'aria-expanded' );
	check( 'mobile nav: toggle reports collapsed state', expandedBefore === 'false', `aria-expanded="${ expandedBefore }"` );

	await toggle.focus();
	await page.keyboard.press( 'Enter' );
	await page.waitForTimeout( 300 );

	const expandedAfter = await toggle.getAttribute( 'aria-expanded' );
	check( 'mobile nav: opens on Enter and updates aria-expanded', expandedAfter === 'true', `aria-expanded="${ expandedAfter }"` );

	await page.keyboard.press( 'Escape' );
	await page.waitForTimeout( 300 );

	const expandedClosed = await toggle.getAttribute( 'aria-expanded' );
	check( 'mobile nav: closes on Escape', expandedClosed === 'false', `aria-expanded="${ expandedClosed }"` );

	const focusRestored = await page.evaluate( () =>
		Boolean( document.activeElement && document.activeElement.closest( '.kivora-menu-toggle' ) )
	);

	check( 'mobile nav: focus returns to the toggle', focusRestored, `focus is on ${ await focusedDescription( page ) }` );

	await context.close();
}

async function testSkipLink( browser, url ) {
	const context = await browser.newContext( { viewport: { width: 1440, height: 900 } } );
	const page = await context.newPage();
	collectErrors( page );

	await page.goto( url, { waitUntil: 'networkidle' } );

	// First Tab from the top of the document must land on the skip link.
	await page.keyboard.press( 'Tab' );

	const onSkipLink = await page.evaluate( () =>
		Boolean( document.activeElement && document.activeElement.classList.contains( 'kivora-skip-link' ) )
	);

	check( 'skip link: is the first thing Tab reaches', onSkipLink, `focus is on ${ await focusedDescription( page ) }` );

	const visibleWhenFocused = await page.evaluate( () => {
		const link = document.querySelector( '.kivora-skip-link' );

		if ( ! link ) {
			return false;
		}

		const rect = link.getBoundingClientRect();
		return rect.top >= 0 && rect.height > 0;
	} );

	check( 'skip link: becomes visible when focused', visibleWhenFocused );

	await page.keyboard.press( 'Enter' );
	await page.waitForTimeout( 200 );

	const target = await page.evaluate( () => Boolean( document.querySelector( '#kivora-content' ) ) );
	check( 'skip link: its target exists', target );

	await context.close();
}

async function main() {
	const { chromium } = loadPlaywright();
	const urls = siteUrls();

	const browser = await chromium.launch();

	await testSearchModal( browser, urls.home );
	await testMobileNavigation( browser, urls.home );
	await testSkipLink( browser, urls.home );

	await browser.close();

	const failed = results.filter( ( result ) => ! result.passed );

	console.log( `\n${ results.length - failed.length }/${ results.length } keyboard checks passed.` );

	if ( failed.length ) {
		process.exit( 1 );
	}
}

main().catch( ( error ) => {
	console.error( error );
	process.exit( 1 );
} );
