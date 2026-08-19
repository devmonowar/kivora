/**
 * Wide and Full alignment, measured in a browser.
 *
 * add_theme_support( 'align-wide' ) is what puts those two buttons in the
 * editor, and theme.json declares both widths, so the editor draws a wide block
 * breaking out of the text column. For a while the front end did not: nothing
 * styled .alignwide outside a pattern's own constrained group, so a block
 * anyone aligned by hand rendered at the reading width and the editor and the
 * site disagreed. Markup assertions cannot see that; only a measurement can.
 *
 * The first fix then broke the other case, which is why both are checked here:
 * beside a sidebar the column is all the width there is, and a block that
 * breaks out of it lands on top of the widgets.
 *
 * Usage: node tests/visual/align-check.js
 */

const { execFileSync } = require( 'node:child_process' );
const path = require( 'node:path' );
const { loadPlaywright, VIEWPORTS, horizontalOverflow } = require( './playwright.js' );

const FIXTURE = path.join( __dirname, 'align-fixture.php' );

function php( ...args ) {
	return execFileSync( 'php', [ FIXTURE, ...args ], {
		encoding: 'utf8',
		env: process.env,
	} ).trim();
}

async function widths( page, url, viewport ) {
	const context = await page.newContext( { viewport } );
	const tab = await context.newPage();
	await tab.goto( url, { waitUntil: 'networkidle' } );

	const measured = await tab.evaluate( () => {
		const width = ( selector ) => {
			const el = document.querySelector( selector );
			return el ? Math.round( el.getBoundingClientRect().width ) : null;
		};

		return {
			hasSidebar: !! document.querySelector( '[class*="kivora-layout--sidebar-"]' ),
			column: width( '.kivora-entry__content > p' ),
			wide: width( '.kivora-entry__content > .alignwide' ),
			full: width( '.kivora-entry__content > .alignfull' ),
		};
	} );

	measured.overflow = await horizontalOverflow( tab );
	await context.close();

	return measured;
}

( async () => {
	const url = php( 'create' );
	const failures = [];

	const report = ( label, passed, detail ) => {
		console.log( `${ passed ? 'PASS' : 'FAIL' } ${ label }` );

		if ( ! passed ) {
			failures.push( label );
			console.log( `       ${ detail }` );
		}
	};

	try {
		const { chromium } = loadPlaywright();
		const browser = await chromium.launch();

		for ( const [ name, viewport ] of Object.entries( VIEWPORTS ) ) {
			const m = await widths( browser, url, viewport );
			const shown = JSON.stringify( m );

			report(
				`${ name }: the page does not scroll sideways`,
				m.overflow === 0,
				shown
			);

			report(
				`${ name }: both alignments render`,
				m.column !== null && m.wide !== null && m.full !== null,
				`a block is missing from the fixture — ${ shown }`
			);

			if ( m.column === null || m.wide === null || m.full === null ) {
				continue;
			}

			if ( m.hasSidebar ) {
				// Nowhere to break out to; anything wider covers the widgets.
				report(
					`${ name }: beside a sidebar, wide stays inside the column`,
					m.wide <= m.column && m.full <= m.column,
					`column ${ m.column }, wide ${ m.wide }, full ${ m.full }`
				);
			} else if ( 'desktop' === name ) {
				report(
					'desktop: wide is wider than the reading column',
					m.wide > m.column,
					`column ${ m.column }, wide ${ m.wide } — the editor shows this block breaking out, the front end must too`
				);

				report(
					'desktop: full is at least as wide as wide',
					m.full >= m.wide,
					`wide ${ m.wide }, full ${ m.full }`
				);
			} else {
				// A phone has no room to break out into either.
				report(
					'mobile: wide does not exceed the column',
					m.wide <= m.column + 1 && m.full <= m.column + 1,
					`column ${ m.column }, wide ${ m.wide }, full ${ m.full }`
				);
			}
		}

		await browser.close();
	} finally {
		php( 'delete' );
	}

	console.log( `\n${ failures.length } failure(s)` );
	process.exit( failures.length ? 1 : 0 );
} )();
