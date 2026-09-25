<?php
/**
 * Header layouts: every offered layout reaches the markup.
 *
 * Each case sets the header_layout option, renders a real page in a fresh
 * process, and asserts on the header and body classes. The saved option is
 * restored afterwards, so a demo's theme settings survive the run.
 *
 * All content created here is deleted again.
 *
 * Usage: php tests/header-layout-test.php
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

require_once __DIR__ . '/bootstrap.php';
require_once kivora_locate_wp_load();

$failures = array();
$created  = array();

/**
 * Asserts a condition and prints the result.
 *
 * @param string $label    What is being checked.
 * @param bool   $passed   Result.
 * @param string $detail   Shown on failure.
 * @param array  $failures Accumulator, by reference.
 */
function kivora_header_assert( string $label, bool $passed, string $detail, array &$failures ): void {
	printf( "%s %s\n", $passed ? 'PASS' : 'FAIL', $label );

	if ( ! $passed ) {
		$failures[] = $label;

		if ( '' !== $detail ) {
			printf( "       %s\n", $detail );
		}
	}
}

/**
 * Renders a page in a fresh PHP process.
 *
 * @param int $id Page ID.
 * @return string
 */
function kivora_header_render_page( int $id ): string {
	$command = escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/render-page.php' ) . ' ' . $id;

	return (string) shell_exec( $command . ' 2>&1' );
}

echo "Header layouts\n\n";

$previous = get_option( 'kivora_theme_settings', array() );
$saved    = is_array( $previous ) ? $previous : array();

$page_id = wp_insert_post(
	array(
		'post_title'   => 'Kivora header layout probe',
		'post_content' => '<!-- wp:paragraph --><p>Header layout probe body.</p><!-- /wp:paragraph -->',
		'post_status'  => 'publish',
		'post_type'    => 'page',
		'post_author'  => 1,
	),
	true
);

if ( is_wp_error( $page_id ) ) {
	fwrite( STDERR, 'Could not create page: ' . $page_id->get_error_message() . "\n" );
	exit( 1 );
}

$created[] = $page_id;

foreach ( array( 'standard', 'centered', 'stacked' ) as $layout ) {
	update_option( 'kivora_theme_settings', array_merge( $saved, array( 'header_layout' => $layout ) ) );

	$html = kivora_header_render_page( $page_id );

	kivora_header_assert(
		sprintf( '%s header class', ucfirst( $layout ) ),
		str_contains( $html, 'kivora-site-header--layout-' . $layout ),
		'the header did not carry its layout class',
		$failures
	);

	kivora_header_assert(
		sprintf( '%s body class', ucfirst( $layout ) ),
		str_contains( $html, 'kivora-header-layout-' . $layout ),
		'the body did not carry its layout class',
		$failures
	);
}

// A hand-edited unknown value must fall back to standard, never an unknown class.
update_option( 'kivora_theme_settings', array_merge( $saved, array( 'header_layout' => 'sideways' ) ) );

$fallback = kivora_header_render_page( $page_id );

kivora_header_assert(
	'Unknown layout falls back to standard',
	str_contains( $fallback, 'kivora-site-header--layout-standard' ) && ! str_contains( $fallback, 'layout-sideways' ),
	'an unknown layout value reached the markup',
	$failures
);

// Restore and clean up.
update_option( 'kivora_theme_settings', $saved );

foreach ( $created as $id ) {
	wp_delete_post( $id, true );
}

kivora_header_assert( 'Test page removed', null === get_post( $page_id ), 'the probe page survived', $failures );

echo "\n";

if ( $failures ) {
	printf( "%d failure(s).\n", count( $failures ) );
	exit( 1 );
}

echo "0 failures.\n";
exit( 0 );
