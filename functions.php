<?php
/**
 * Kivora theme entry point: constants, autoloader, and service bootstrap.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KIVORA_VERSION', '1.0.1' );
define( 'KIVORA_THEME_DIR', get_template_directory() );
define( 'KIVORA_THEME_URI', get_template_directory_uri() );

/**
 * Lightweight PSR-4-style autoloader for the Kivora\ namespace.
 *
 * WordPress.org themes ship without a vendor/ directory and must not
 * require end users to run `composer install`, so classes are resolved
 * directly instead of through Composer's generated autoloader
 * (03-php-standards.md §2, 01-core-principles.md "no unnecessary
 * dependency"). Files still follow the class-{name}.php convention from
 * 02-naming-conventions.md §7, flattened into inc/classes/: each
 * namespace segment after `Kivora\` is hyphenated and lowercased, e.g.
 * `Kivora\Assets\Manager` resolves to inc/classes/class-assets-manager.php.
 */
spl_autoload_register(
	function ( string $class_name ): void {
		$prefix = 'Kivora\\';

		if ( ! str_starts_with( $class_name, $prefix ) ) {
			return;
		}

		$relative = substr( $class_name, strlen( $prefix ) );
		$segments = explode( '\\', $relative );

		$slug = implode(
			'-',
			array_map(
				static function ( string $segment ): string {
					// Interior capitals and underscores both become hyphen
						// boundaries, e.g. `Theme_Settings` and `Assets\Manager`
						// both flatten predictably.
						$hyphenated = preg_replace( '/(?<!^)[A-Z]/', '-$0', $segment );
						$hyphenated = str_replace( '_', '-', $hyphenated );
						$hyphenated = preg_replace( '/-+/', '-', $hyphenated );

						return strtolower( $hyphenated );
				},
				$segments
			)
		);

		$path = KIVORA_THEME_DIR . '/inc/classes/class-' . $slug . '.php';

		if ( is_readable( $path ) ) {
			require $path;
		}
	}
);

require KIVORA_THEME_DIR . '/inc/helpers/template-tags.php';

/**
 * Boot every service. Add new services to this array as they are created;
 * each one must expose a boot() method (03-php-standards.md core architecture).
 */
$kivora_services = array(
	// First: it flushes its own request cache when the Customizer preview or an
	// import changes the option underneath it.
	'\\Kivora\\Theme_Settings',
	'\\Kivora\\Theme\\Manager',
	'\\Kivora\\Assets\\Manager',
	'\\Kivora\\Customizer\\Manager',
	'\\Kivora\\Blog\\Manager',
	'\\Kivora\\Search\\Manager',
	'\\Kivora\\Sidebar\\Manager',
	'\\Kivora\\Footer\\Manager',
	'\\Kivora\\Blocks\\PatternRegistry',
	'\\Kivora\\Blocks\\StyleRegistry',
	'\\Kivora\\Page\\Settings',
	'\\Kivora\\Post\\Manager',
	'\\Kivora\\Compatibility\\Manager',
	'\\Kivora\\Demo\\Library',
);

foreach ( $kivora_services as $kivora_service_class ) {
	( new $kivora_service_class() )->boot();
}

unset( $kivora_services, $kivora_service_class );
