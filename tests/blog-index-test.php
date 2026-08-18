<?php
/**
 * The posts index on a site that shows posts on the front page
 * (04-content-areas/04-blog-system.md §3).
 *
 * This install uses a static front page, so its own pages never exercise the
 * other configuration — and that is where the defect lived: WordPress picks
 * front-page.php for the front page whichever way the site is set up, so on a
 * posts-on-front site the blog index was rendering every post through
 * content-page.php, as a full page entry with its own h1. Twelve h1 elements on
 * one page, and every post's whole body on the index.
 *
 * The render happens in a fresh process (tests/render-home.php) with the option
 * forced by filter, so nothing about this install is changed.
 *
 * Usage: php tests/blog-index-test.php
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
function kivora_assert( string $label, bool $passed, string $detail, array &$failures ): void {
	printf( "%s %s\n", $passed ? 'PASS' : 'FAIL', $label );

	if ( ! $passed ) {
		$failures[] = $label;

		if ( '' !== $detail ) {
			printf( "       %s\n", $detail );
		}
	}
}

echo "Blog index with posts on the front page\n\n";

$html = (string) shell_exec(
	escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/render-home.php' ) . ' 2>&1'
);

$h1_count   = preg_match_all( '/<h1[\s>]/i', $html );
$card_count = substr_count( $html, 'kivora-post-card__title' );

kivora_assert( 'Front page renders', str_contains( $html, 'kivora-site-header' ), substr( $html, 0, 400 ), $failures );

kivora_assert(
	'Exactly one h1 on the index',
	1 === $h1_count,
	"found {$h1_count}",
	$failures
);

kivora_assert(
	'The h1 is the index heading, not a post title',
	str_contains( $html, 'kivora-archive-header__title' ),
	'no archive header rendered',
	$failures
);

kivora_assert(
	'Posts render as cards',
	$card_count > 0,
	'no post card titles found',
	$failures
);

kivora_assert(
	'No post renders its full singular body',
	! str_contains( $html, 'kivora-entry__content' ),
	'the loop fell through to a singular content template',
	$failures
);

echo "\n";

if ( $failures ) {
	printf( "%d failure(s).\n", count( $failures ) );
	exit( 1 );
}

echo "0 failures.\n";
exit( 0 );
