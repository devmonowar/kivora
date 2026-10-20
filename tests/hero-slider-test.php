<?php
/**
 * Hero slider: the pattern renders, and the configuration that makes its
 * controls exist is actually printed.
 *
 * This exists because the slider shipped silently broken for weeks. The
 * configuration block that the module reads was gated on the *pattern slug*
 * appearing in post content, but a pattern built from core groups only leaves
 * its class name behind, so `has_slider()` always returned false: the JSON was
 * never printed, `initHeroSlider()` bailed out at its first line, and the
 * pattern fell back to a bare scroll-snap track with no arrows, no dots, no
 * autoplay and therefore no pause control.
 *
 * No markup assertion on the pattern file could have caught that — the pattern
 * was perfect. What was missing was the join between the pattern and the
 * script, so this renders a real page carrying the pattern and looks at the
 * finished HTML.
 *
 * Usage: php tests/hero-slider-test.php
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
 * Records a result.
 *
 * @param string $label   What is being checked.
 * @param bool   $passed  Result.
 * @param array  $failures Failure list, by reference.
 * @param string $detail  Printed on failure.
 */
function kivora_slider_assert( string $label, bool $passed, array &$failures, string $detail = '' ): void {
	printf( "%s %s\n", $passed ? 'PASS' : 'FAIL', $label );

	if ( ! $passed ) {
		$failures[] = $label;

		if ( '' !== $detail ) {
			printf( "       %s\n", $detail );
		}
	}
}

echo "Hero slider\n\n";

$registry = WP_Block_Patterns_Registry::get_instance();
$pattern  = $registry->get_registered( 'kivora/hero-slider' );

kivora_slider_assert( 'The hero slider pattern is registered', is_array( $pattern ), $failures );

if ( ! is_array( $pattern ) ) {
	printf( "\n%d failure(s).\n", count( $failures ) );
	exit( 1 );
}

$content = (string) $pattern['content'];

kivora_slider_assert(
	'The pattern leaves its wrapper class in post content',
	str_contains( $content, 'kivora-hero-slider' ),
	$failures
);

kivora_slider_assert(
	'The pattern has at least two slides',
	substr_count( $content, 'kivora-hero-slider__slide' ) >= 2,
	$failures,
	sprintf( '%d slide(s) found', substr_count( $content, 'kivora-hero-slider__slide' ) )
);

/* ------------------------------------------- Render a page carrying it */

$page_id = wp_insert_post(
	array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Kivora slider test page',
		'post_content' => $content,
		'post_author'  => 1,
	),
	true
);

if ( is_wp_error( $page_id ) ) {
	fwrite( STDERR, 'Could not create the test page: ' . $page_id->get_error_message() . "\n" );
	exit( 1 );
}

$page_id = (int) $page_id;

$command = escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/render-page.php' ) . ' ' . $page_id;
$html    = (string) shell_exec( $command . ' 2>&1' );

$html_ok = '' !== trim( $html ) && str_contains( $html, 'kivora-hero-slider__track' );

kivora_slider_assert( 'The page renders the slider track', $html_ok, $failures, substr( $html, 0, 200 ) );

kivora_slider_assert(
	'The slider configuration is printed',
	str_contains( $html, 'id="kivora-hero-slider-config"' ),
	$failures,
	'Without it the module returns early and the slider has no controls.'
);

kivora_slider_assert(
	'The configuration is valid JSON',
	(bool) preg_match( '#<script id="kivora-hero-slider-config"[^>]*>(.*?)</script>#s', $html, $match )
		&& null !== json_decode( trim( $match[1] ), true ),
	$failures
);

$config = isset( $match[1] ) ? json_decode( trim( $match[1] ), true ) : null;

if ( is_array( $config ) ) {
	foreach ( array( 'region', 'prev', 'next', 'goTo', 'slideOf', 'pause', 'pauseLabel', 'play', 'playLabel' ) as $key ) {
		kivora_slider_assert(
			sprintf( 'Configuration carries "%s"', $key ),
			isset( $config[ $key ] ) && '' !== $config[ $key ],
			$failures
		);
	}

	kivora_slider_assert(
		'The pause control names the thing it pauses',
		isset( $config['pauseLabel'] ) && str_contains( (string) $config['pauseLabel'], (string) $config['pause'] ),
		$failures,
		'The visible label has to be part of the accessible name (WCAG 2.5.3).'
	);
}

/* --------------------------------------------- The pieces around the join */

kivora_slider_assert(
	'The slider stylesheet is enqueued',
	str_contains( $html, 'kivora-cover-hero-slider' ),
	$failures
);

$module = (string) file_get_contents( dirname( __DIR__ ) . '/assets/js/modules/hero-slider.js' );

kivora_slider_assert(
	'The module stops autoplay when reduced motion is requested',
	str_contains( $module, 'prefers-reduced-motion' ),
	$failures
);

kivora_slider_assert(
	'The module creates the pause control',
	str_contains( $module, 'kivora-hero-slider__pause' ),
	$failures
);

/* ---------------------------------------------------------------- Cleanup */

wp_delete_post( $page_id, true );

kivora_slider_assert(
	'The test page was removed',
	null === get_post( $page_id ),
	$failures
);

echo "\n";

if ( $failures ) {
	printf( "%d failure(s).\n", count( $failures ) );
	exit( 1 );
}

echo "0 failures.\n";
exit( 0 );
