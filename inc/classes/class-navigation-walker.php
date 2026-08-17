<?php
/**
 * Custom nav menu walker: adds an accessible submenu toggle button and
 * ARIA attributes to items with children, per
 * 04-content-areas/03-navigation-system.md §6-7.
 *
 * @package Kivora
 */

namespace Kivora\Navigation;

use Walker_Nav_Menu;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Walker
 *
 * Referenced as Kivora\Navigation\Walker, per the Kivora\{Area}\{Name}
 * namespace pattern (02-naming-conventions.md §12).
 */
class Walker extends Walker_Nav_Menu {

	/**
	 * Add a submenu toggle button and aria-haspopup/aria-expanded before
	 * closing each parent <li>'s opening tag output.
	 *
	 * @param string    $item_output The menu item's starting HTML output.
	 * @param \WP_Post  $item        Menu item data object.
	 * @param int       $depth       Depth of menu item.
	 * @param \stdClass $args        An object of wp_nav_menu() arguments.
	 * @param int       $id          Current item ID.
	 * @return void The parent method mutates $item_output by reference; core's
	 *              Walker_Nav_Menu::start_el() returns nothing, and so does this.
	 */
	public function start_el( &$item_output, $item, $depth = 0, $args = null, $id = 0 ) {
		parent::start_el( $item_output, $item, $depth, $args, $id );

		if ( in_array( 'menu-item-has-children', $item->classes, true ) ) {
			$toggle = sprintf(
				'<button type="button" class="kivora-submenu-toggle" aria-expanded="false" aria-haspopup="true"><span class="kivora-sr-only">%s</span></button>',
				esc_html__( 'Expand submenu', 'kivora' )
			);

			$item_output .= $toggle;
		}
	}
}
