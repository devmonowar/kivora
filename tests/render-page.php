<?php
/**
 * Renders one page through the template hierarchy and prints the HTML.
 *
 * A helper, not a standalone check — see render-single.php for why each case
 * gets its own process.
 *
 * Resolution goes through get_page_template() rather than a hardcoded page.php
 * so a page carrying a `_wp_page_template` meta value renders with the custom
 * template it was actually assigned.
 *
 * Usage: php tests/render-page.php <page-id> [CONSTANT_TO_DEFINE=value]
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

$page_id = (int) ( $argv[1] ?? 0 );

if ( ! $page_id ) {
	fwrite( STDERR, "Usage: php tests/render-page.php <page-id> [CONSTANT=value]\n" );
	exit( 1 );
}

if ( isset( $argv[2] ) && str_contains( $argv[2], '=' ) ) {
	list( $constant_name, $constant_value ) = explode( '=', $argv[2], 2 );
	define( $constant_name, $constant_value );
}

require_once __DIR__ . '/bootstrap.php';
require_once kivora_locate_wp_load();

$page = get_post( $page_id );

if ( ! $page ) {
	fwrite( STDERR, "No page with ID {$page_id}\n" );
	exit( 1 );
}

$query = new WP_Query( array( 'page_id' => $page_id ) );

$GLOBALS['wp_the_query'] = $query;
$GLOBALS['wp_query']     = $query;
$GLOBALS['post']         = $page;

setup_postdata( $page );

$template = get_page_template();

if ( ! $template ) {
	$template = locate_template( 'page.php' );
}

include $template;
