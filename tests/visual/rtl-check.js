/**
 * Renders every page type right-to-left and checks the layout mirrors cleanly.
 *
 * WordPress loads rtl.css automatically via locale_stylesheet() in an RTL
 * locale, which this install is not. Rather than switch the site language, the
 * page is flipped in the browser exactly the way WordPress would: dir="rtl" on
 * <html> plus rtl.css appended after the theme's own stylesheets.
 *
 * Usage: node tests/visual/rtl-check.js
 */

const fs = require( 'node:fs' );
const path = require( 'node:path' );
const {
	loadPlaywright,
	siteUrls,
	VIEWPORTS,
	collectErrors,
	horizontalOverflow,
} = require( './playwright.js' );

const OUT_DIR = path.join( __dirname, 'shots', 'rtl' );

/**
 * Applies the RTL state WordPress would produce in an RTL locale.
 *
 * @param {import('playwright').Page} page       Playwright page.
 * @param {string}                    rtlCssUrl  Absolute URL of rtl.css.
 */
async function applyRtl( page, rtlCssUrl ) {
	await page.evaluate( ( href ) => {
		document.documentElement.setAttribute( 'dir', 'rtl' );

		const link = document.createElement( 'link' );
		link.rel = 'stylesheet';
		link.href = href;

		return new Promise( ( resolve ) => {
			link.onload = resolve;
			link.onerror = resolve;
			document.head.appendChild( link );
		} );
	}, rtlCssUrl );

	// Let the new stylesheet settle before measuring.
	await page.waitForTimeout( 200 );
}

async function main() {
	const { chromium } = loadPlaywright();
	const urls = siteUrls();

	const themeBase = new URL( 'wp-content/themes/Kivora/', urls.home ).href;
	const rtlCssUrl = `${ themeBase }rtl.css`;

	fs.mkdirSync( OUT_DIR, { recursive: true } );

	const browser = await chromium.launch();
	const failures = [];

	for ( const [ name, url ] of Object.entries( urls ) ) {
		for ( const [ viewportName, viewport ] of Object.entries( VIEWPORTS ) ) {
			const context = await browser.newContext( { viewport } );
			const page = await context.newPage();
			const errors = collectErrors( page );

			await page.goto( url, { waitUntil: 'domcontentloaded' } );
			await applyRtl( page, rtlCssUrl );

			const overflow = await horizontalOverflow( page );

			if ( overflow > 0 ) {
				failures.push( `${ name } @ ${ viewportName }: ${ overflow }px of horizontal overflow in RTL` );
			}

			// Branding should sit on the right once mirrored.
			const brandingOnRight = await page.evaluate( () => {
				const branding = document.querySelector( '.kivora-site-header__branding, .kivora-site-branding, header a' );

				if ( ! branding ) {
					return null;
				}

				const rect = branding.getBoundingClientRect();
				return rect.left + rect.width / 2 > window.innerWidth / 2;
			} );

			if ( brandingOnRight === false ) {
				failures.push( `${ name } @ ${ viewportName }: branding did not move to the right` );
			}

			await page.screenshot( {
				path: path.join( OUT_DIR, `${ name }-${ viewportName }.png` ),
				fullPage: true,
			} );

			// The 404 page's own document load is reported as a resource error
			// by the browser. That is the response we asked for.
			const realErrors = errors.filter(
				( error ) => ! ( name === 'notfound' && error.includes( 'status of 404' ) && error.includes( url ) )
			);

			realErrors.forEach( ( error ) => failures.push( `${ name } @ ${ viewportName }: ${ error }` ) );

			const ok = overflow === 0 && brandingOnRight !== false && realErrors.length === 0;
			console.log(
				`${ ok ? 'PASS' : 'FAIL' } ${ name.padEnd( 9 ) } ${ viewportName.padEnd( 7 ) } overflow ${ overflow }px`
			);

			await context.close();
		}
	}

	await browser.close();

	console.log( `\nScreenshots in ${ path.relative( process.cwd(), OUT_DIR ) }` );

	if ( failures.length ) {
		console.error( '' );
		failures.forEach( ( failure ) => console.error( `  ${ failure }` ) );
		console.error( `\n${ failures.length } failure(s).` );
		process.exit( 1 );
	}

	console.log( '0 failures.' );
}

main().catch( ( error ) => {
	console.error( error );
	process.exit( 1 );
} );
