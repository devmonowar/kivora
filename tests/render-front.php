<?php
/**
 * Renders the static front page through front-page.php and prints the HTML.
 *
 * A helper, not a standalone check — the caller points the site's front page
 * at a test page first (saving and restoring the reading options around it),
 * because is_front_page() is decided by the show_on_front/page_on_front
 * options rather than by query flags alone.
 *
 * Usage: php tests/render-front.php <page-id>
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

$page_id = (int) ( $argv[1] ?? 0 );

if ( ! $page_id ) {
	fwrite( STDERR, "Usage: php tests/render-front.php <page-id>\n" );
	exit( 1 );
}

require_once __DIR__ . '/bootstrap.php';
require_once kivora_locate_wp_load();

$page = get_post( $page_id );

if ( ! $page ) {
	fwrite( STDERR, "No page with ID {$page_id}\n" );
	exit( 1 );
}

$query = new WP_Query( array( 'page_id' => $page_id ) );

// What the template loader would have resolved for this front page: a single
// page query flagged as the front page, with the queried object in place so
// get_queried_object_id() answers the page.
$query->is_page        = true;
$query->is_singular    = true;
$query->is_front_page  = true;
$query->is_home        = false;
$query->queried_object = $page;
$query->queried_object_id = $page_id;

$GLOBALS['wp_the_query'] = $query;
$GLOBALS['wp_query']     = $query;
$GLOBALS['post']         = $page;

setup_postdata( $page );

include locate_template( 'front-page.php' );
