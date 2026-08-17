<?php
/**
 * Standard sidebar template.
 *
 * Business logic (which layout applies, whether the area holds widgets) lives
 * in Kivora\Sidebar\Manager; this file only dispatches to the template part
 * (01-foundation/03-folder-structure.md §10 "logic placed in header.php or
 * footer.php" anti-pattern).
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! \Kivora\Sidebar\Manager::is_active() ) {
	return;
}

get_template_part( 'template-parts/sidebar/sidebar', 'default' );
