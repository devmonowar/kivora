<?php
/**
 * Starter demos, offered through the One Click Demo Import plugin
 * (05-ux-and-quality/14-demo-system.md, 15-demo-import-system.md).
 *
 * Nothing here runs unless the user has installed and activated that plugin:
 * the theme bundles no importer, ships no demo files, and adds no admin screen
 * of its own. The demo library is hosted outside the theme so a demo can be
 * added or corrected without a theme release
 * (14-demo-system.md §5: "demo assets MUST be hosted externally or kept out of
 * the base theme package where practical").
 *
 * @package Kivora
 */

namespace Kivora\Demo;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Library
 */
class Library {

	/**
	 * Where the list of demos lives.
	 *
	 * A released URL is a frozen public API: existing installs keep asking for
	 * this exact address, so it must never move.
	 *
	 * @var string
	 */
	private const MANIFEST_URL = 'https://devmonowar.github.io/wp-theme-demo-library/kivora/demo-library.json';

	/**
	 * Transient holding the fetched library.
	 *
	 * @var string
	 */
	private const CACHE_KEY = 'kivora_demo_library';

	/**
	 * How long a fetched library is trusted.
	 *
	 * @var int
	 */
	private const CACHE_TTL = 6 * HOUR_IN_SECONDS;

	/**
	 * How long a failed fetch is remembered.
	 *
	 * Long enough that a library that is down does not mean a request on every
	 * load of the import screen, short enough that the screen stops claiming
	 * there are no demos once the host is back.
	 *
	 * @var int
	 */
	private const CACHE_TTL_FAILED = 15 * MINUTE_IN_SECONDS;

	/**
	 * Boot: only the plugin's own hooks, so a site without it is untouched.
	 */
	public function boot(): void {
		add_filter( 'ocdi/import_files', array( $this, 'filter_import_files' ) );
		add_action( 'ocdi/after_import', array( $this, 'after_import' ) );
	}

	/**
	 * Hand One Click Demo Import the demos this theme version can use.
	 *
	 * @param array<int, array<string, mixed>> $imports Demos collected so far.
	 * @return array<int, array<string, mixed>>
	 */
	public function filter_import_files( $imports ): array {
		$imports = is_array( $imports ) ? $imports : array();

		foreach ( $this->get_demos() as $demo ) {
			$imports[] = array(
				'import_file_name'           => $demo['name'],
				'categories'                 => array( $demo['category'] ),
				'import_file_url'            => $demo['files']['content'],
				'import_widget_file_url'     => $demo['files']['widgets'],
				'import_customizer_file_url' => $demo['files']['customizer'],
				'import_preview_image_url'   => $demo['preview'],
				'preview_url'                => $demo['preview_url'],
				'import_notice'              => $demo['notice'],
				// Carried through untouched by the plugin, and read back in
				// after_import() so each demo brings its own front page, menu
				// names and source URL rather than sharing one hard-coded set.
				'kivora_setup'               => $demo['setup'],
			);
		}

		return $imports;
	}

	/**
	 * Finish the job the content import cannot: the settings that make the
	 * imported pages behave like the demo they came from.
	 *
	 * @param array<string, mixed> $selected The demo that was imported.
	 */
	public function after_import( $selected ): void {
		$setup = is_array( $selected ) && isset( $selected['kivora_setup'] ) ? (array) $selected['kivora_setup'] : array();

		if ( ! $setup ) {
			return;
		}

		$this->assign_pages( $setup );
		$this->assign_menus( isset( $setup['menus'] ) ? (array) $setup['menus'] : array() );

		if ( ! empty( $setup['site_icon'] ) ) {
			$this->set_site_icon( (string) $setup['site_icon'] );
		}

		if ( ! empty( $setup['style_variation'] ) ) {
			$this->apply_style_variation( (string) $setup['style_variation'] );
		}

		if ( ! empty( $setup['source_url'] ) ) {
			$this->rewrite_urls( (string) $setup['source_url'] );
		}

		/**
		 * Fires once a Kivora demo has been imported and configured.
		 *
		 * @since 1.0.0
		 *
		 * @param array<string, mixed> $setup    The demo's setup block.
		 * @param array<string, mixed> $selected The demo that was imported.
		 */
		do_action( 'kivora/demo/imported', $setup, (array) $selected );
	}

	/**
	 * The demos on offer, version-gated and cached.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function get_demos(): array {
		$cached = get_transient( self::CACHE_KEY );

		if ( is_array( $cached ) ) {
			return $this->gate( $cached );
		}

		$manifest = $this->fetch( self::MANIFEST_URL );

		if ( ! $manifest ) {
			set_transient( self::CACHE_KEY, array(), self::CACHE_TTL_FAILED );

			return array();
		}

		$demos = array();

		foreach ( (array) ( $manifest['demos'] ?? array() ) as $entry ) {
			if ( empty( $entry['file'] ) || empty( $entry['name'] ) ) {
				continue;
			}

			$descriptor = $this->fetch( (string) $entry['file'] );

			// A manifest entry without a readable descriptor would show as a
			// card that fails on click, which is worse than not offering it.
			if ( empty( $descriptor['files']['content'] ) ) {
				continue;
			}

			$demos[] = array(
				'id'          => (string) ( $entry['id'] ?? '' ),
				'name'        => (string) $entry['name'],
				'category'    => (string) ( $entry['category'] ?? __( 'Demos', 'kivora' ) ),
				'requires'    => (string) ( $entry['requires'] ?? '0' ),
				'preview'     => (string) ( $entry['preview'] ?? '' ),
				'preview_url' => (string) ( $entry['preview_url'] ?? '' ),
				'notice'      => (string) ( $descriptor['notice'] ?? '' ),
				'files'       => array(
					'content'    => (string) $descriptor['files']['content'],
					'widgets'    => (string) ( $descriptor['files']['widgets'] ?? '' ),
					'customizer' => (string) ( $descriptor['files']['customizer'] ?? '' ),
				),
				'setup'       => (array) ( $descriptor['setup'] ?? array() ),
			);
		}

		set_transient( self::CACHE_KEY, $demos, $demos ? self::CACHE_TTL : self::CACHE_TTL_FAILED );

		return $this->gate( $demos );
	}

	/**
	 * Drop demos that need a newer theme than the one running.
	 *
	 * @param array<int, array<string, mixed>> $demos Demos from the library.
	 * @return array<int, array<string, mixed>>
	 */
	private function gate( array $demos ): array {
		$version = (string) wp_get_theme( get_template() )->get( 'Version' );

		return array_values(
			array_filter(
				$demos,
				static function ( array $demo ) use ( $version ): bool {
					return version_compare( $version, (string) $demo['requires'], '>=' );
				}
			)
		);
	}

	/**
	 * Fetch and decode one JSON document from the library.
	 *
	 * @param string $url Absolute URL.
	 * @return array<string, mixed>
	 */
	private function fetch( string $url ): array {
		$response = wp_remote_get( $url, array( 'timeout' => 15 ) );

		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			return array();
		}

		$decoded = json_decode( wp_remote_retrieve_body( $response ), true );

		return is_array( $decoded ) ? $decoded : array();
	}

	/**
	 * Point the front page, posts page, and privacy page at the pages the
	 * demo just created.
	 *
	 * @param array<string, mixed> $setup The demo's setup block.
	 */
	private function assign_pages( array $setup ): void {
		$front = ! empty( $setup['front_page'] ) ? $this->find_page( (string) $setup['front_page'] ) : 0;
		$posts = ! empty( $setup['posts_page'] ) ? $this->find_page( (string) $setup['posts_page'] ) : 0;

		if ( $front ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $front );
		}

		if ( $posts ) {
			update_option( 'page_for_posts', $posts );
		}

		if ( ! empty( $setup['privacy_page'] ) ) {
			$privacy = $this->find_page( (string) $setup['privacy_page'] );

			if ( $privacy ) {
				update_option( 'wp_page_for_privacy_policy', $privacy );
			}
		}
	}

	/**
	 * Put each imported menu in the location the demo used it in.
	 *
	 * @param array<string, string> $menus Location => menu name.
	 */
	private function assign_menus( array $menus ): void {
		if ( ! $menus ) {
			return;
		}

		$locations = get_theme_mod( 'nav_menu_locations', array() );
		$locations = is_array( $locations ) ? $locations : array();

		foreach ( $menus as $location => $name ) {
			$menu = wp_get_nav_menu_object( (string) $name );

			if ( $menu ) {
				$locations[ (string) $location ] = (int) $menu->term_id;
			}
		}

		set_theme_mod( 'nav_menu_locations', $locations );
	}

	/**
	 * Sideload the demo's site icon and set it.
	 *
	 * @param string $url Image URL in the demo library.
	 */
	private function set_site_icon( string $url ): void {
		if ( get_option( 'site_icon' ) ) {
			return;
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$id = media_sideload_image( $url, 0, null, 'id' );

		if ( ! is_wp_error( $id ) ) {
			update_option( 'site_icon', (int) $id );
		}
	}

	/**
	 * Switch the site to one of the theme's own style variations.
	 *
	 * A demo is a colour scheme as much as it is content, and the palette lives
	 * in styles/<slug>.json rather than in anything the content import carries.
	 *
	 * The name arrives from a remote manifest, so it is reduced to a key and
	 * matched against the files this theme actually ships — nothing outside
	 * styles/ can be reached, and an unknown name is ignored rather than
	 * guessed at. Global styles already edited by hand are left alone: the
	 * demo is a starting point, not a licence to overwrite somebody's work.
	 *
	 * @param string $variation Variation slug, matching a file in styles/.
	 */
	private function apply_style_variation( string $variation ): void {
		$slug = sanitize_key( str_replace( '_', '-', $variation ) );

		if ( '' === $slug || ! class_exists( 'WP_Theme_JSON_Resolver' ) ) {
			return;
		}

		$file = get_theme_file_path( "styles/{$slug}.json" );

		if ( ! is_readable( $file ) ) {
			return;
		}

		$json = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Reading a file that ships with the theme.

		if ( ! is_array( $json ) ) {
			return;
		}

		$post_id = \WP_Theme_JSON_Resolver::get_user_global_styles_post_id();
		$post    = get_post( $post_id );

		if ( ! $post ) {
			return;
		}

		$existing = json_decode( (string) $post->post_content, true );

		// Anything beyond the marker keys means somebody has already styled
		// this site.
		if ( is_array( $existing ) && array_diff_key( $existing, array_flip( array( 'version', 'isGlobalStylesUserThemeJSON' ) ) ) ) {
			return;
		}

		unset( $json['title'], $json['slug'], $json['description'] );

		$json['version']                     = \WP_Theme_JSON::LATEST_SCHEMA;
		$json['isGlobalStylesUserThemeJSON'] = true;

		/*
		 * kses filters global styles on save for anyone who cannot post
		 * unfiltered HTML, and reduces this file to its two marker keys — so an
		 * import run from WP-CLI, which has no current user at all, would store
		 * an empty palette and nothing would change colour. These styles are
		 * the theme's own shipped file, not user input, so the filter is lifted
		 * for this one write and put back exactly as it was found.
		 */
		$filtered = has_filter( 'content_save_pre', 'wp_filter_global_styles_post' );

		if ( false !== $filtered ) {
			remove_filter( 'content_save_pre', 'wp_filter_global_styles_post', (int) $filtered );
		}

		wp_update_post(
			array(
				'ID'           => $post_id,
				'post_content' => wp_slash( (string) wp_json_encode( $json ) ),
			)
		);

		if ( false !== $filtered ) {
			add_filter( 'content_save_pre', 'wp_filter_global_styles_post', (int) $filtered );
		}

		/*
		 * Core attaches the theme term when it creates the post, but only when
		 * the current user may assign terms — an import run from WP-CLI has no
		 * user, and the post is left orphaned, which makes the next lookup
		 * create a second one and the styles never load.
		 */
		wp_set_object_terms( $post_id, get_stylesheet(), 'wp_theme' );

		\WP_Theme_JSON_Resolver::clean_cached_data();
	}

	/**
	 * Repoint the demo's internal links at this site.
	 *
	 * The export carries the address the demo was built on, so a button reading
	 * "Start a project" would otherwise send visitors to the machine it was
	 * authored on. Only imported content is touched, and only this one string.
	 *
	 * @param string $source_url The address the demo was exported from.
	 */
	private function rewrite_urls( string $source_url ): void {
		$source = untrailingslashit( $source_url );
		$target = untrailingslashit( home_url() );

		if ( '' === $source || $source === $target ) {
			return;
		}

		$posts = get_posts(
			array(
				'post_type'      => array( 'post', 'page' ),
				'post_status'    => 'any',
				'posts_per_page' => -1,
				's'              => $source,
			)
		);

		/*
		 * Without this, every page keeps a revision of itself still carrying the
		 * demo's own address, which is a strange thing to restore later.
		 *
		 * Both hooks have to go. WordPress has saved revisions from
		 * wp_after_insert_post since 6.4, and that is the one that fires for
		 * wp_update_post() now -- removing only the older post_updated hook
		 * looked right and changed nothing.
		 */
		remove_action( 'post_updated', 'wp_save_post_revision', 10 );
		remove_action( 'wp_after_insert_post', 'wp_save_post_revision_on_insert', 9 );

		foreach ( $posts as $post ) {
			/*
			 * The trailing slash is part of the needle on purpose: without
			 * it, a site whose address starts with the build address (say,
			 * localhost/kivora-import-test importing from localhost/kivora)
			 * gets its own freshly rewritten URLs rewritten a second time.
			 * Every URL embedded in content continues with a path, so nothing
			 * legitimate is missed by requiring the slash.
			 */
			$content = str_replace( trailingslashit( $source ), trailingslashit( $target ), $post->post_content );

			if ( $content !== $post->post_content ) {
				// wp_update_post() unslashes what it is given, so content that
				// legitimately contains a backslash -- a Windows path in a code
				// block, a regex in a snippet -- would lose it on every import.
				wp_update_post(
					array(
						'ID'           => $post->ID,
						'post_content' => wp_slash( $content ),
					)
				);
			}

			$this->drop_stale_revisions( $post->ID, $source );
		}

		add_action( 'post_updated', 'wp_save_post_revision', 10 );
		add_action( 'wp_after_insert_post', 'wp_save_post_revision_on_insert', 9, 3 );
	}

	/**
	 * Delete any revision of a post that still carries the demo's own address.
	 *
	 * Suppressing revisions around the rewrite is not enough: the content
	 * importer creates them itself, before this class is given a turn, and each
	 * one holds the page as it arrived -- pointing at the machine the demo was
	 * built on. Restoring one would quietly put those links back. Only revisions
	 * that actually contain that address are touched.
	 *
	 * @param int    $post_id Post whose revisions to check.
	 * @param string $source  The address the demo was exported from.
	 */
	private function drop_stale_revisions( int $post_id, string $source ): void {
		foreach ( (array) wp_get_post_revisions( $post_id ) as $revision ) {
			if ( str_contains( (string) $revision->post_content, $source ) ) {
				wp_delete_post_revision( $revision->ID );
			}
		}
	}

	/**
	 * A published page by title.
	 *
	 * @param string $title Page title as the demo created it.
	 * @return int Page ID, or 0.
	 */
	private function find_page( string $title ): int {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'title'          => $title,
			)
		);

		return $pages ? (int) $pages[0]->ID : 0;
	}
}
