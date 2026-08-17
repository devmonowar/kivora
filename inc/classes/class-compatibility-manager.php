<?php
/**
 * Third-party plugin detection and integration loading
 * (05-ux-and-quality/12-plugin-compatibility.md).
 *
 * Detection lives here because it is cross-cutting; each integration's actual
 * behaviour lives in inc/compatibility/{key}.php and is only loaded when the
 * relevant plugin is present (§5 "guarded by feature checks", §11 "lightweight
 * and conditional").
 *
 * @package Kivora
 */

namespace Kivora\Compatibility;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manager
 *
 * Referenced as Kivora\Compatibility\Manager, per the Kivora\{Area}\{Name}
 * namespace pattern (02-naming-conventions.md §12).
 */
class Manager {

	/**
	 * Cache of resolved detection results, keyed by integration.
	 *
	 * @var array<string, bool>
	 */
	private static array $cache = array();

	/**
	 * Boot: load the integrations whose plugins are actually active.
	 *
	 * Runs late on after_setup_theme so plugin constants are defined.
	 */
	public function boot(): void {
		add_action( 'after_setup_theme', array( $this, 'load_integrations' ), 20 );
	}

	/**
	 * Integration key => the constants that signal each plugin's presence.
	 *
	 * Constants are used rather than plugin paths so detection keeps working
	 * when a plugin is installed somewhere non-standard or loaded as an mu-plugin.
	 *
	 * @return array<string, string[]>
	 */
	public static function integrations(): array {
		return array(
			// Yoast SEO, Rank Math, All in One SEO, SEOPress, Slim SEO.
			'seo'          => array( 'WPSEO_VERSION', 'RANK_MATH_VERSION', 'AIOSEO_VERSION', 'SEOPRESS_VERSION', 'SLIM_SEO_VER' ),
			// Elementor, Beaver Builder.
			'page-builder' => array( 'ELEMENTOR_VERSION', 'FL_BUILDER_VERSION' ),
		);
	}

	/**
	 * Whether any plugin behind the given integration is active.
	 *
	 * @param string $key Integration key from self::integrations().
	 * @return bool
	 */
	public static function is_active( string $key ): bool {
		if ( isset( self::$cache[ $key ] ) ) {
			return self::$cache[ $key ];
		}

		$constants = self::integrations()[ $key ] ?? array();
		$active    = false;

		foreach ( $constants as $constant ) {
			if ( defined( $constant ) ) {
				$active = true;
				break;
			}
		}

		/**
		 * Filters whether a compatibility integration is considered active.
		 *
		 * @since 1.0.0
		 *
		 * @param bool   $active Whether the integration applies.
		 * @param string $key    Integration key.
		 */
		self::$cache[ $key ] = (bool) apply_filters( 'kivora/compatibility/is_active', $active, $key );

		return self::$cache[ $key ];
	}

	/**
	 * Require the integration file for every active integration.
	 */
	public function load_integrations(): void {
		foreach ( array_keys( self::integrations() ) as $key ) {
			if ( ! self::is_active( $key ) ) {
				continue;
			}

			$file = KIVORA_THEME_DIR . '/inc/compatibility/' . $key . '.php';

			if ( is_readable( $file ) ) {
				require_once $file;
			}
		}
	}
}
