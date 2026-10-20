<?php
/**
 * Renders one post through the template hierarchy and prints the HTML.
 *
 * A helper, not a standalone check. It exists so each case can run in a *fresh*
 * process: enqueue state, `wp_head` output and the compatibility layer's
 * constant detection are all global, and reusing one process lets an earlier
 * case change what a later one sees.
 *
 * Usage: php tests/render-single.php <post-id> [CONSTANT_TO_DEFINE=value]
 *
 * The optional constant is defined *before* WordPress loads, which is how the
 * compatibility layer is tested — it detects plugins by constant, so defining
 * ELEMENTOR_VERSION simulates an active Elementor without installing it.
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

$post_id = (int) ( $argv[1] ?? 0 );

if ( ! $post_id ) {
	fwrite( STDERR, "Usage: php tests/render-single.php <post-id> [CONSTANT=value]\n" );
	exit( 1 );
}

if ( isset( $argv[2] ) && str_contains( $argv[2], '=' ) ) {
	list( $constant_name, $constant_value ) = explode( '=', $argv[2], 2 );
	define( $constant_name, $constant_value );
}

require_once __DIR__ . '/bootstrap.php';
require_once kivora_locate_wp_load();

$post = get_post( $post_id );

if ( ! $post ) {
	fwrite( STDERR, "No post with ID {$post_id}\n" );
	exit( 1 );
}

/*
 * Both globals matter. Template tags and the loop read $wp_query, but
 * conditional tags such as is_front_page() and the comments template consult
 * $wp_the_query — set only one and the page renders in a subtly wrong state.
 */
$query = new WP_Query(
	array(
		'p'         => $post_id,
		'post_type' => $post->post_type,
	)
);

$GLOBALS['wp_the_query'] = $query;
$GLOBALS['wp_query']     = $query;
$GLOBALS['post']         = $post;

setup_postdata( $post );

$template = get_single_template();

if ( ! $template ) {
	$template = locate_template( 'single.php' );
}

include $template;
