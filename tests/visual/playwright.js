/**
 * Resolves Playwright and the set of URLs to visit.
 *
 * Playwright is a large dependency and the theme deliberately ships no build
 * step, so it is not a devDependency. This looks for it in three places, in
 * order: a local install, whatever $KIVORA_PLAYWRIGHT points at, and the shared
 * install this project has been using.
 */

const { execFileSync } = require( 'node:child_process' );
const path = require( 'node:path' );
const os = require( 'node:os' );

const CANDIDATES = [
	// A local `npm install --no-save playwright`.
	path.join( __dirname, '..', '..', 'node_modules', 'playwright' ),
	// An explicit override.
	process.env.KIVORA_PLAYWRIGHT,
	// The shared install.
	path.join( os.homedir(), 'playwright-tools', 'node_modules', 'playwright' ),
	'playwright',
].filter( Boolean );

function loadPlaywright() {
	const tried = [];

	for ( const candidate of CANDIDATES ) {
		try {
			return require( candidate );
		} catch ( error ) {
			tried.push( candidate );
		}
	}

	console.error( 'Could not load Playwright. Tried:' );
	tried.forEach( ( entry ) => console.error( `  ${ entry }` ) );
	console.error( '\nInstall it with:' );
	console.error( '  npm install --no-save playwright' );
	console.error( '  npx playwright install chromium' );
	process.exit( 1 );
}

/**
 * Asks WordPress for the URLs of every page type under test.
 *
 * @return {Object} Page type => URL.
 */
function siteUrls() {
	const script = path.join( __dirname, 'urls.php' );

	try {
		const json = execFileSync( 'php', [ script ], { encoding: 'utf8' } );
		return JSON.parse( json );
	} catch ( error ) {
		console.error( 'Could not resolve site URLs via tests/visual/urls.php' );
		console.error( error.stderr || error.message );
		process.exit( 1 );
	}
}

const VIEWPORTS = {
	desktop: { width: 1440, height: 900 },
	mobile: { width: 390, height: 844 },
};

/**
 * Collects console errors and page errors for a page.
 *
 * @param {import('playwright').Page} page Playwright page.
 * @return {string[]} Live array of error messages.
 */
function collectErrors( page ) {
	const errors = [];

	page.on( 'pageerror', ( error ) => errors.push( `pageerror: ${ error.message }` ) );
	page.on( 'console', ( message ) => {
		if ( message.type() !== 'error' ) {
			return;
		}

		// The URL matters: a 404 page logs a resource error for its own
		// document, which is the expected response, not a defect.
		const location = message.location();
		const where = location && location.url ? ` (${ location.url })` : '';

		errors.push( `console: ${ message.text() }${ where }` );
	} );

	return errors;
}

/**
 * True when the document scrolls horizontally.
 *
 * @param {import('playwright').Page} page Playwright page.
 * @return {Promise<number>} Overflow in pixels.
 */
async function horizontalOverflow( page ) {
	return page.evaluate( () => {
		const doc = document.documentElement;
		return doc.scrollWidth - doc.clientWidth;
	} );
}

module.exports = { loadPlaywright, siteUrls, VIEWPORTS, collectErrors, horizontalOverflow };
