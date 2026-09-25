<?php
/**
 * Blog layout and pagination style (04-content-areas/04-blog-system.md §8).
 *
 * Each case renders the posts index in a fresh process (tests/render-home.php)
 * with the setting forced by constant, so the install's own settings are
 * untouched and nothing is written.
 *
 * Usage: php tests/blog-layout-test.php
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

require_once __DIR__ . '/bootstrap.php';
require_once kivora_locate_wp_load();

$failures = array();

/**
 * Asserts a condition and prints the result.
 *
 * @param string  $label    What is being checked.
 * @param bool    $passed   Result.
 * @param string  $detail   Shown on failure.
 * @param array   $failures Accumulator, by reference.
 */
function kivora_blog_assert( string $label, bool $passed, string $detail, array &$failures ): void {
	printf( "%s %s\n", $passed ? 'PASS' : 'FAIL', $label );

	if ( ! $passed ) {
		$failures[] = $label;

		if ( '' !== $detail ) {
			printf( "       %s\n", $detail );
		}
	}
}

/**
 * Renders the posts index, optionally forcing theme settings by constant.
 *
 * @param string ...$constants CONSTANT=value pairs, see render-home.php.
 * @return string
 */
function kivora_blog_render_home( string ...$constants ): string {
	$command = escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/render-home.php' );

	foreach ( $constants as $constant ) {
		$command .= ' ' . escapeshellarg( $constant );
	}

	return (string) shell_exec( $command . ' 2>&1' );
}

echo "Blog layout and pagination\n\n";

$default = kivora_blog_render_home();

kivora_blog_assert(
	'Grid is the default layout',
	str_contains( $default, 'kivora-post-grid"' ) && ! str_contains( $default, 'kivora-post-grid--list' ),
	'the grid wrapper did not render as a plain grid',
	$failures
);

kivora_blog_assert(
	'Numbered pagination is the default',
	str_contains( $default, 'navigation pagination' ) && ! str_contains( $default, 'posts-navigation' ),
	'the numbered page links did not render',
	$failures
);

$list = kivora_blog_render_home( 'KIVORA_TEST_BLOG_LAYOUT=list' );

kivora_blog_assert(
	'List layout adds its modifier class',
	str_contains( $list, 'kivora-post-grid kivora-post-grid--list' ),
	'the list modifier class is missing',
	$failures
);

$simple = kivora_blog_render_home( 'KIVORA_TEST_BLOG_PAGINATION=simple' );

kivora_blog_assert(
	'Simple pagination renders the older/newer pair',
	str_contains( $simple, 'posts-navigation' ) && ! str_contains( $simple, 'navigation pagination' ),
	'the older/newer navigation did not render',
	$failures
);

$bogus = kivora_blog_render_home( 'KIVORA_TEST_BLOG_LAYOUT=sideways', 'KIVORA_TEST_BLOG_PAGINATION=sideways' );

kivora_blog_assert(
	'Unknown values fall back to grid and numbered',
	str_contains( $bogus, 'kivora-post-grid"' ) && str_contains( $bogus, 'navigation pagination' ),
	'an unknown value reached the markup',
	$failures
);

echo "\n";

if ( $failures ) {
	printf( "%d failure(s).\n", count( $failures ) );
	exit( 1 );
}

echo "0 failures.\n";
exit( 0 );
