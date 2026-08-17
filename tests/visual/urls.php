<?php
/**
 * Emits the set of page types the browser checks visit, as JSON.
 *
 * The browser scripts must not guess URLs. This install uses the PATHINFO
 * permalink structure and a static front page, and a different install will
 * differ again — so the URLs are resolved through WordPress itself and handed
 * to Node. Query-string forms are used where they are equivalent, because they
 * work even when rewrite rules have not been flushed.
 *
 * Usage: php tests/visual/urls.php
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

require_once dirname( __DIR__ ) . '/bootstrap.php';
require_once kivora_locate_wp_load();

$urls = array();

$urls['home'] = home_url( '/' );

$posts_page = (int) get_option( 'page_for_posts' );
$urls['blog'] = $posts_page ? add_query_arg( 'page_id', $posts_page, home_url( '/' ) ) : home_url( '/' );

$latest = get_posts(
	array(
		'numberposts' => 1,
		'post_status' => 'publish',
	)
);

if ( $latest ) {
	$urls['single']  = add_query_arg( 'p', $latest[0]->ID, home_url( '/' ) );
	$categories      = get_the_category( $latest[0]->ID );
	$urls['archive'] = $categories ? add_query_arg( 'cat', $categories[0]->term_id, home_url( '/' ) ) : null;
}

$page = get_posts(
	array(
		'numberposts' => 1,
		'post_type'   => 'page',
		'post_status' => 'publish',
		'exclude'     => array( (int) get_option( 'page_on_front' ), $posts_page ),
	)
);

if ( $page ) {
	$urls['page'] = add_query_arg( 'page_id', $page[0]->ID, home_url( '/' ) );
}

$urls['search'] = add_query_arg( 's', 'a', home_url( '/' ) );

// A post ID that cannot exist, so the 404 template is what renders.
$urls['notfound'] = add_query_arg( 'p', 99999999, home_url( '/' ) );

$urls = array_filter( $urls );

$missing = array_diff( array( 'home', 'blog', 'single', 'page', 'archive', 'search', 'notfound' ), array_keys( $urls ) );

if ( $missing ) {
	fwrite( STDERR, 'Cannot resolve: ' . implode( ', ', $missing ) . ". The site needs at least one published post (with a category) and one page.\n" );
	exit( 1 );
}

echo wp_json_encode( $urls, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . "\n";
