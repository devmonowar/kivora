<?php
/**
 * Loop wrapper: renders the Post Card component for the current post
 * (04-content-areas/04-blog-system.md §3, §8 — "content.php (the Loop
 * wrapper), post-card.php (Post Card component)").
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'template-parts/components/post-card' );
