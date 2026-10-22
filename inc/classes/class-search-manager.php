<?php
/**
 * Live search: REST endpoint + config data for the header search modal
 * (04-content-areas/08-search-system.md §7).
 *
 * @package Kivora
 */

namespace Kivora\Search;

use WP_Query;
use WP_REST_Request;
use WP_REST_Response;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manager
 *
 * Referenced as Kivora\Search\Manager, per the Kivora\{Area}\{Name}
 * namespace pattern (02-naming-conventions.md §12).
 */
class Manager {

	const MAX_RESULTS = 5;

	/**
	 * Boot: register the REST route and the JS config, both gated on the
	 * "Enable Live Search (Ajax)" Customizer setting.
	 *
	 * The gate is inside each callback rather than here. boot() runs while the
	 * theme loads, and reading a setting that early fills Theme_Settings's
	 * request cache before the Customizer has installed the option filters its
	 * preview works through -- which froze the saved values into the preview
	 * frame and left every Kivora control in the Customizer doing nothing.
	 */
	public function boot(): void {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
		add_action( 'wp_footer', array( $this, 'print_config' ) );
	}

	/**
	 * Whether live search is switched on.
	 */
	private function is_enabled(): bool {
		return (bool) \Kivora\Theme_Settings::get( 'live_search_enabled' );
	}

	/**
	 * Register the `kivora/v1/search` REST route.
	 */
	public function register_routes(): void {
		if ( ! $this->is_enabled() ) {
			return;
		}

		register_rest_route(
			'kivora/v1',
			'/search',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'handle_search' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					's' => array(
						'type'              => 'string',
						'required'          => true,
						'sanitize_callback' => 'sanitize_text_field',
					),
				),
			)
		);
	}

	/**
	 * Search callback: returns up to MAX_RESULTS published posts matching
	 * the query, shaped for the live-search results list.
	 *
	 * @param WP_REST_Request $request The REST request.
	 * @return WP_REST_Response
	 */
	public function handle_search( WP_REST_Request $request ): WP_REST_Response {
		$search_term = trim( (string) $request->get_param( 's' ) );

		if ( '' === $search_term ) {
			return new WP_REST_Response( array( 'results' => array() ) );
		}

		$query = new WP_Query(
			array(
				's'              => $search_term,
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => self::MAX_RESULTS,
				'no_found_rows'  => true,
			)
		);

		$results = array();

		foreach ( $query->posts as $post ) {
			$title = get_the_title( $post );

			$results[] = array(
				'title'     => '' !== trim( $title ) ? $title : __( 'Untitled', 'kivora' ),
				'permalink' => get_permalink( $post ),
				'excerpt'   => wp_trim_words( wp_strip_all_tags( get_the_excerpt( $post ) ), 12 ),
			);
		}

		return new WP_REST_Response( array( 'results' => $results ) );
	}

	/**
	 * Print the REST URL as a JSON data block the live-search JS module
	 * reads via document.getElementById() - main.js is a native ES module
	 * (wp_enqueue_script_module()), so wp_localize_script() doesn't apply
	 * and there is no existing localization pattern in this theme to
	 * follow instead.
	 */
	public function print_config(): void {
		if ( ! $this->is_enabled() ) {
			return;
		}

		// One ready-made status string per possible count: the route never
		// returns more than MAX_RESULTS, and _n() here gets every language
		// its own plural form, which a single "%d results" string in script
		// could not.
		$counts = array();

		for ( $count = 1; $count <= self::MAX_RESULTS; $count++ ) {
			$counts[ $count ] = sprintf(
				/* translators: %s: number of search results. */
				_n( '%s result found', '%s results found', $count, 'kivora' ),
				number_format_i18n( $count )
			);
		}

		wp_print_inline_script_tag(
			wp_json_encode(
				array(
					'endpoint'  => esc_url_raw( rest_url( 'kivora/v1/search' ) ),
					'noResults' => __( 'No results found', 'kivora' ),
					'counts'    => $counts,
				)
			),
			array(
				'type' => 'application/json',
				'id'   => 'kivora-live-search-config',
			)
		);
	}
}
