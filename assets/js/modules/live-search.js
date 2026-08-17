/**
 * Live search: debounced fetch of the kivora/v1/search REST route,
 * rendered into the results list inside the search modal
 * (04-content-areas/08-search-system.md §7).
 *
 * Only runs when the "Enable Live Search (Ajax)" Customizer setting is on
 * - Kivora\Search\Manager only prints the #kivora-live-search-config data
 * block and only renders .kivora-search-modal__results in that case, so
 * this module is a no-op everywhere else.
 */

const DEBOUNCE_MS = 250;
const MIN_QUERY_LENGTH = 2;

export function initLiveSearch() {
	const configEl = document.getElementById( 'kivora-live-search-config' );
	const modal = document.getElementById( 'kivora-search-modal' );
	const resultsEl = modal?.querySelector( '.kivora-search-modal__results' );
	const input = modal?.querySelector( 'input[type="search"]' );

	if ( ! configEl || ! modal || ! resultsEl || ! input ) {
		return;
	}

	const { endpoint } = JSON.parse( configEl.textContent );
	let debounceTimer = null;
	let activeController = null;

	input.addEventListener( 'input', () => {
		const query = input.value.trim();

		clearTimeout( debounceTimer );

		if ( query.length < MIN_QUERY_LENGTH ) {
			renderResults( [] );
			return;
		}

		debounceTimer = setTimeout( () => fetchResults( query ), DEBOUNCE_MS );
	} );

	function fetchResults( query ) {
		activeController?.abort();
		activeController = new AbortController();

		const url = `${ endpoint }?s=${ encodeURIComponent( query ) }`;

		fetch( url, { signal: activeController.signal } )
			.then( ( response ) => ( response.ok ? response.json() : { results: [] } ) )
			.then( ( data ) => renderResults( data.results || [] ) )
			.catch( ( error ) => {
				if ( error.name !== 'AbortError' ) {
					renderResults( [] );
				}
			} );
	}

	function renderResults( results ) {
		resultsEl.replaceChildren();

		if ( ! results.length ) {
			return;
		}

		const list = document.createElement( 'ul' );
		list.className = 'kivora-search-modal__results-list';

		results.forEach( ( result ) => {
			const item = document.createElement( 'li' );
			item.className = 'kivora-search-modal__result';

			const link = document.createElement( 'a' );
			link.href = result.permalink;
			link.className = 'kivora-search-modal__result-title';
			link.textContent = result.title;
			item.appendChild( link );

			if ( result.excerpt ) {
				const excerpt = document.createElement( 'p' );
				excerpt.className = 'kivora-search-modal__result-excerpt';
				excerpt.textContent = result.excerpt;
				item.appendChild( excerpt );
			}

			list.appendChild( item );
		} );

		resultsEl.appendChild( list );
	}
}
