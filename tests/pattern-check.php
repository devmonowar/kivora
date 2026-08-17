<?php
/**
 * Block pattern verification: headers, categories, markup validity, registration.
 *
 * Patterns are picked up by WordPress from their file headers, so a typo in a
 * header does not raise an error — the pattern simply never appears in the
 * inserter. This checks the headers directly and then confirms WordPress
 * actually registered every one of them.
 *
 * Usage: php tests/pattern-check.php
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

require_once __DIR__ . '/bootstrap.php';
require_once kivora_locate_wp_load();

$theme_dir    = dirname( __DIR__ );
$pattern_dir  = $theme_dir . '/patterns';
$pattern_files = glob( $pattern_dir . '/*.php' );

$failures = array();

/**
 * Categories registered by Kivora\Blocks\PatternRegistry.
 */
$known_categories = array( 'kivora-header', 'kivora-hero', 'kivora-content', 'kivora-cta', 'kivora-footer', 'kivora-pages' );

printf( "Block patterns — %d files in patterns/\n\n", count( $pattern_files ) );

$slugs = array();

foreach ( $pattern_files as $file ) {
	$relative = 'patterns/' . basename( $file );
	$contents = (string) file_get_contents( $file );
	$problems = array();

	// Headers live in the first docblock; core parses them with the same
	// "Key: value" shape used by plugin and theme headers.
	$header = array();

	foreach ( array( 'Title', 'Slug', 'Categories', 'Description', 'Keywords', 'Viewport Width', 'Block Types', 'Inserter' ) as $key ) {
		if ( preg_match( '/^\s*\*\s*' . preg_quote( $key, '/' ) . ':\s*(.+)$/mi', $contents, $match ) ) {
			$header[ $key ] = trim( $match[1] );
		}
	}

	foreach ( array( 'Title', 'Slug', 'Categories', 'Description' ) as $required ) {
		if ( empty( $header[ $required ] ) ) {
			$problems[] = "missing {$required} header";
		}
	}

	if ( isset( $header['Slug'] ) ) {
		if ( ! str_starts_with( $header['Slug'], 'kivora/' ) ) {
			$problems[] = sprintf( 'slug "%s" is not namespaced kivora/', $header['Slug'] );
		}

		if ( isset( $slugs[ $header['Slug'] ] ) ) {
			$problems[] = sprintf( 'slug "%s" duplicates %s', $header['Slug'], $slugs[ $header['Slug'] ] );
		}

		$slugs[ $header['Slug'] ] = $relative;
	}

	if ( isset( $header['Categories'] ) ) {
		foreach ( array_map( 'trim', explode( ',', $header['Categories'] ) ) as $category ) {
			if ( ! in_array( $category, $known_categories, true ) ) {
				$problems[] = sprintf( 'category "%s" is not registered by PatternRegistry', $category );
			}
		}
	}

	// Direct access guard, same as every other PHP file in the theme.
	if ( ! str_contains( $contents, "defined( 'ABSPATH' )" ) ) {
		$problems[] = 'no ABSPATH guard';
	}

	// Sample copy must be translatable, so a pattern's text is not frozen in English.
	if ( preg_match( '/<!--\s*wp:(heading|paragraph)/', $contents ) && ! preg_match( '/esc_html_e|esc_html__|_x\s*\(/', $contents ) ) {
		$problems[] = 'text content is not passed through a translation function';
	}

	// Block comments must balance, or the editor shows a block-recovery error.
	$opened = preg_match_all( '/<!--\s+wp:([a-z0-9\/-]+)(?![^>]*\/-->)/', $contents, $open_matches );
	$closed = preg_match_all( '/<!--\s+\/wp:([a-z0-9\/-]+)\s+-->/', $contents, $close_matches );

	if ( $opened !== $closed ) {
		$problems[] = sprintf( '%d block openings vs %d closings', $opened, $closed );
	}

	printf( "%s %s\n", empty( $problems ) ? 'PASS' : 'FAIL', $relative );

	foreach ( $problems as $problem ) {
		printf( "       %s\n", $problem );
		$failures[] = $relative . ': ' . $problem;
	}
}

/* ------------------------------------------------- Registration with core */

echo "\n";

// Theme patterns are registered on init; wp-load has already fired it.
$registry    = WP_Block_Patterns_Registry::get_instance();
$registered  = $registry->get_all_registered();
$registered_slugs = array_column( $registered, 'name' );

$unregistered = array_diff( array_keys( $slugs ), $registered_slugs );

printf( "%s %d/%d patterns registered with WordPress\n", empty( $unregistered ) ? 'PASS' : 'FAIL', count( $slugs ) - count( $unregistered ), count( $slugs ) );

foreach ( $unregistered as $slug ) {
	printf( "       %s (%s) never reached the inserter\n", $slug, $slugs[ $slug ] );
	$failures[] = 'unregistered: ' . $slug;
}

$category_registry   = WP_Block_Pattern_Categories_Registry::get_instance();
$missing_categories  = array();

foreach ( $known_categories as $category ) {
	if ( ! $category_registry->is_registered( $category ) ) {
		$missing_categories[] = $category;
	}
}

printf( "%s %d/%d pattern categories registered\n", empty( $missing_categories ) ? 'PASS' : 'FAIL', count( $known_categories ) - count( $missing_categories ), count( $known_categories ) );

foreach ( $missing_categories as $category ) {
	$failures[] = 'unregistered category: ' . $category;
}

/* ------------------------------------------------------------------ Summary */

echo "\n";

if ( $failures ) {
	printf( "%d failure(s).\n", count( $failures ) );
	exit( 1 );
}

printf( "%d patterns, %d categories, 0 failures.\n", count( $slugs ), count( $known_categories ) );
exit( 0 );
