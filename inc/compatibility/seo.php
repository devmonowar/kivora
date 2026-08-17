<?php
/**
 * SEO plugin compatibility (Yoast, Rank Math, All in One SEO, SEOPress, Slim SEO).
 *
 * Loaded by Kivora\Compatibility\Manager only when one of those plugins is
 * active (05-ux-and-quality/12-plugin-compatibility.md §5).
 *
 * These plugins own the page's metadata and emit their own Article/BlogPosting
 * graph. The theme stands down so the page does not describe itself twice,
 * which 05-ux-and-quality/08-seo.md §10 lists as an anti-pattern.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'kivora/post/print_schema', '__return_false' );
