<?php
/**
 * Renders the posts index as the site's front page and prints the HTML.
 *
 * A helper, not a standalone check — see render-single.php for why each case
 * gets its own process.
 *
 * The point is the configuration this install does not use: a site that shows
 * posts on the front page rather than a static page. WordPress picks
 * front-page.php for the front page either way, so that template has to hand
 * the blog case over to the posts index. The option is forced through a filter
 * rather than written, so the install's own settings are untouched.
 *
 * Usage: php tests/render-home.php
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

require_once __DIR__ . '/bootstrap.php';
require_once kivora_locate_wp_load();

add_filter( 'pre_option_show_on_front', static fn() => 'posts' );
add_filter( 'pre_option_page_on_front', static fn() => 0 );
add_filter( 'pre_option_page_for_posts', static fn() => 0 );

$query = new WP_Query(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 5,
	)
);

// The loop above is a plain post query; these are what make it the home query,
// which is what front-page.php branches on.
$query->is_home                  = true;
$query->is_singular              = false;
$query->is_page                  = false;
$GLOBALS['wp_the_query']         = $query;
$GLOBALS['wp_query']             = $query;

if ( $query->have_posts() ) {
	$GLOBALS['post'] = $query->posts[0];
}

include locate_template( 'front-page.php' );
