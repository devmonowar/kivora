<?php
/**
 * Category archive template.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * locate_template(), not __DIR__: a child theme that overrides archive.php but
 * not this file would otherwise be skipped, because WordPress picks the parent's
 * template first and a hard-coded path never looks back at the stylesheet
 * directory.
 */
require locate_template( 'archive.php' );
