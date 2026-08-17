<?php
/**
 * Footer logic: the footer widget columns and the copyright string
 * (04-content-areas/02-footer-system.md §2-4).
 *
 * @package Kivora
 */

namespace Kivora\Footer;

use Kivora\Sidebar\Manager as Sidebar_Manager;
use Kivora\Theme_Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manager
 *
 * Referenced as Kivora\Footer\Manager, per the Kivora\{Area}\{Name}
 * namespace pattern (02-naming-conventions.md §12). The spec names this file
 * class-footer-manager.php (02-footer-system.md §7).
 */
class Manager {

	/**
	 * How many footer widget columns the theme registers
	 * (11-widget-system.md §4: footer-column-1 .. footer-column-4).
	 *
	 * @var int
	 */
	public const COLUMN_COUNT = 4;

	/**
	 * Boot: register the footer widget columns.
	 */
	public function boot(): void {
		add_action( 'widgets_init', array( $this, 'register_widget_areas' ) );
	}

	/**
	 * Register footer-column-1 through footer-column-4.
	 *
	 * All four are always registered; the rendered column count follows how
	 * many the user actually fills, so the layout is never forced
	 * (02-footer-system.md §8).
	 */
	public function register_widget_areas(): void {
		for ( $index = 1; $index <= self::COLUMN_COUNT; $index++ ) {
			register_sidebar(
				array(
					'name'        => sprintf(
						/* translators: %d: footer column number. */
						__( 'Footer Column %d', 'kivora' ),
						$index
					),
					'id'          => 'footer-column-' . $index,
					'description' => __( 'Footer widget column. Empty columns are skipped, so the footer grid adapts to how many you use.', 'kivora' ),
				) + Sidebar_Manager::widget_args()
			);
		}
	}

	/**
	 * The footer widget area IDs that currently hold at least one widget.
	 *
	 * @return string[]
	 */
	public static function get_active_columns(): array {
		$active = array();

		for ( $index = 1; $index <= self::COLUMN_COUNT; $index++ ) {
			$id = 'footer-column-' . $index;

			if ( is_active_sidebar( $id ) ) {
				$active[] = $id;
			}
		}

		return $active;
	}

	/**
	 * The rendered copyright line.
	 *
	 * `{year}` and `{site_name}` are substituted so the string stays correct
	 * without the user editing it every January (02-footer-system.md §4).
	 * The text is stored raw and escaped by the caller.
	 *
	 * @return string
	 */
	public static function get_copyright_text(): string {
		$text = (string) Theme_Settings::get( 'footer_copyright_text' );

		if ( '' === trim( $text ) ) {
			/* translators: 1: current year placeholder, 2: site name placeholder. Keep {year} and {site_name} untranslated. */
			$text = __( '&copy; {year} {site_name}. All rights reserved.', 'kivora' );
		}

		return strtr(
			$text,
			array(
				'{year}'      => wp_date( 'Y' ),
				'{site_name}' => get_bloginfo( 'name', 'display' ),
			)
		);
	}
}
