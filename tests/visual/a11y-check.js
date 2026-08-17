/**
 * Structural accessibility checks across every page type.
 *
 * Landmarks, heading order, accessible names, form labels, alt attributes, tab
 * order, and the skip link. Running this is what found the blog index having no
 * h1 at all, and thumbnail links with no accessible name — both of which read
 * as fine in the markup.
 *
 * It does not replace a screen-reader pass: it verifies structure, not how a
 * page sounds.
 *
 * Usage: node tests/visual/a11y-check.js
 */

const { loadPlaywright, siteUrls, collectErrors } = require( './playwright.js' );

/**
 * Runs every structural check inside the page and returns problems found.
 *
 * @return {Promise<string[]>}
 */
function audit() {
	return {
		// Serialised into the browser by page.evaluate.
		fn: () => {
			const problems = [];

			/**
			 * Approximates the accessible name of an element, covering the
			 * sources the theme actually uses.
			 *
			 * @param {Element} el Element.
			 * @return {string}
			 */
			const accessibleName = ( el ) => {
				const labelledby = el.getAttribute( 'aria-labelledby' );

				if ( labelledby ) {
					const parts = labelledby
						.split( /\s+/ )
						.map( ( id ) => document.getElementById( id ) )
						.filter( Boolean )
						.map( ( node ) => node.textContent.trim() );

					if ( parts.join( ' ' ).trim() ) {
						return parts.join( ' ' ).trim();
					}
				}

				const label = el.getAttribute( 'aria-label' );
				if ( label && label.trim() ) {
					return label.trim();
				}

				if ( el.textContent && el.textContent.trim() ) {
					return el.textContent.trim();
				}

				const img = el.querySelector( 'img[alt]' );
				if ( img && img.getAttribute( 'alt' ).trim() ) {
					return img.getAttribute( 'alt' ).trim();
				}

				const title = el.getAttribute( 'title' );
				return title ? title.trim() : '';
			};

			/* --------------------------------------------------- Landmarks */

			const mains = document.querySelectorAll( 'main, [role="main"]' );

			if ( mains.length !== 1 ) {
				problems.push( `landmarks: expected exactly one main, found ${ mains.length }` );
			}

			if ( ! document.querySelector( 'header, [role="banner"]' ) ) {
				problems.push( 'landmarks: no banner (header) landmark' );
			}

			if ( ! document.querySelector( 'footer, [role="contentinfo"]' ) ) {
				problems.push( 'landmarks: no contentinfo (footer) landmark' );
			}

			/* ------------------------------------------------ Heading order */

			const headings = Array.from( document.querySelectorAll( 'h1, h2, h3, h4, h5, h6' ) );
			const h1s = headings.filter( ( h ) => h.tagName === 'H1' );

			if ( h1s.length === 0 ) {
				problems.push( 'headings: the page has no h1' );
			} else if ( h1s.length > 1 ) {
				problems.push( `headings: ${ h1s.length } h1 elements` );
			}

			let previous = 0;

			headings.forEach( ( heading ) => {
				const level = Number( heading.tagName.slice( 1 ) );

				if ( previous && level > previous + 1 ) {
					problems.push(
						`headings: jumped from h${ previous } to h${ level } at "${ heading.textContent.trim().slice( 0, 40 ) }"`
					);
				}

				previous = level;
			} );

			/* -------------------------------------------- Accessible names */

			document.querySelectorAll( 'a[href], button' ).forEach( ( el ) => {
				if ( el.getAttribute( 'aria-hidden' ) === 'true' || el.hidden ) {
					return;
				}

				if ( ! accessibleName( el ) ) {
					problems.push(
						`accessible name: <${ el.tagName.toLowerCase() }> has none — ${ el.outerHTML.slice( 0, 90 ) }`
					);
				}
			} );

			/* ---------------------------------------------------- Form labels */

			document.querySelectorAll( 'input, select, textarea' ).forEach( ( field ) => {
				const type = ( field.getAttribute( 'type' ) || '' ).toLowerCase();

				if ( [ 'hidden', 'submit', 'button', 'image', 'reset' ].includes( type ) ) {
					return;
				}

				const hasLabel =
					( field.id && document.querySelector( `label[for="${ CSS.escape( field.id ) }"]` ) ) ||
					field.closest( 'label' ) ||
					field.getAttribute( 'aria-label' ) ||
					field.getAttribute( 'aria-labelledby' );

				if ( ! hasLabel ) {
					problems.push( `form label: ${ field.outerHTML.slice( 0, 90 ) }` );
				}
			} );

			/* ------------------------------------------------------------ alt */

			document.querySelectorAll( 'img' ).forEach( ( img ) => {
				if ( ! img.hasAttribute( 'alt' ) ) {
					problems.push( `alt: <img> without an alt attribute — ${ img.getAttribute( 'src' ) }` );
				}
			} );

			/* ----------------------------------------------------- Tab order */

			document.querySelectorAll( '[tabindex]' ).forEach( ( el ) => {
				if ( Number( el.getAttribute( 'tabindex' ) ) > 0 ) {
					problems.push(
						`tab order: positive tabindex overrides document order — ${ el.outerHTML.slice( 0, 80 ) }`
					);
				}
			} );

			/* ---------------------------------------------------- Skip link */

			const focusable = document.querySelector(
				'a[href], button, input:not([type="hidden"]), select, textarea, [tabindex]:not([tabindex="-1"])'
			);

			if ( ! focusable ) {
				problems.push( 'skip link: the page has no focusable element' );
			} else {
				const href = focusable.getAttribute( 'href' ) || '';

				if ( ! href.startsWith( '#' ) ) {
					problems.push( `skip link: first focusable element is not a skip link (${ focusable.outerHTML.slice( 0, 80 ) })` );
				} else if ( ! document.querySelector( href ) ) {
					problems.push( `skip link: points at ${ href }, which does not exist` );
				}
			}

			return problems;
		},
	};
}

async function main() {
	const { chromium } = loadPlaywright();
	const urls = siteUrls();

	const browser = await chromium.launch();
	const context = await browser.newContext( { viewport: { width: 1440, height: 900 } } );

	const failures = [];

	for ( const [ name, url ] of Object.entries( urls ) ) {
		const page = await context.newPage();
		collectErrors( page );

		await page.goto( url, { waitUntil: 'networkidle' } );

		const problems = await page.evaluate( audit().fn );

		problems.forEach( ( problem ) => failures.push( `${ name }: ${ problem }` ) );

		console.log( `${ problems.length ? 'FAIL' : 'PASS' } ${ name.padEnd( 9 ) } ${ problems.length } problem(s)` );

		await page.close();
	}

	await browser.close();

	if ( failures.length ) {
		console.error( '' );
		failures.forEach( ( failure ) => console.error( `  ${ failure }` ) );
		console.error( `\n${ failures.length } accessibility problem(s).` );
		process.exit( 1 );
	}

	console.log( '\n0 accessibility problems across every page type.' );
}

main().catch( ( error ) => {
	console.error( error );
	process.exit( 1 );
} );
