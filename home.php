<?php
/**
 * Posts index template.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// See category.php: locate_template() so a child theme's index.php still wins.
require locate_template( 'index.php' );
