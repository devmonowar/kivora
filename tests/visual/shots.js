/**
 * Renders every page type at desktop and mobile, screenshots it, and fails on
 * horizontal overflow or JavaScript errors.
 *
 * The screenshots are the point, not a side effect: markup assertions passed
 * for a header that never lined up with its content and for search results that
 * rendered whole page bodies. Look at tests/visual/shots/ after a run.
 *
 * Usage: node tests/visual/shots.js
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

const OUT_DIR = path.join( __dirname, 'shots' );

async function main() {
	const { chromium } = loadPlaywright();
	const urls = siteUrls();

	fs.mkdirSync( OUT_DIR, { recursive: true } );

	const browser = await chromium.launch();
	const failures = [];

	for ( const [ name, url ] of Object.entries( urls ) ) {
		for ( const [ viewportName, viewport ] of Object.entries( VIEWPORTS ) ) {
			const context = await browser.newContext( { viewport } );
			const page = await context.newPage();
			const errors = collectErrors( page );

			const response = await page.goto( url, { waitUntil: 'networkidle' } );
			const status = response ? response.status() : 0;

			// The 404 page is supposed to 404; everything else must be 200.
			const expected = name === 'notfound' ? 404 : 200;

			if ( status !== expected ) {
				failures.push( `${ name } @ ${ viewportName }: HTTP ${ status }, expected ${ expected }` );
			}

			const overflow = await horizontalOverflow( page );

			if ( overflow > 0 ) {
				failures.push( `${ name } @ ${ viewportName }: ${ overflow }px of horizontal overflow` );
			}

			// An empty <main> means the template resolved but rendered nothing.
			const mainText = await page.evaluate( () => {
				const main = document.querySelector( 'main' );
				return main ? main.innerText.trim().length : -1;
			} );

			if ( mainText === -1 ) {
				failures.push( `${ name } @ ${ viewportName }: no <main> element` );
			} else if ( mainText === 0 ) {
				failures.push( `${ name } @ ${ viewportName }: <main> is empty` );
			}

			await page.screenshot( {
				path: path.join( OUT_DIR, `${ name }-${ viewportName }.png` ),
				fullPage: true,
			} );

			// The 404 page's own document load is reported as a resource error
			// by the browser. That is the response we asked for, so it is not
			// a defect — anything else on that page still is.
			const realErrors = errors.filter(
				( error ) => ! ( name === 'notfound' && error.includes( 'status of 404' ) && error.includes( url ) )
			);

			realErrors.forEach( ( error ) => failures.push( `${ name } @ ${ viewportName }: ${ error }` ) );

			const marker = overflow > 0 || realErrors.length ? 'FAIL' : 'PASS';
			console.log( `${ marker } ${ name.padEnd( 9 ) } ${ viewportName.padEnd( 7 ) } HTTP ${ status }  overflow ${ overflow }px` );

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
