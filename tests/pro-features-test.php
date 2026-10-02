<?php
/**
 * Pro features: announcement bar, breadcrumbs (+ schema), back-to-top,
 * and reading progress.
 *
 * Settings are written and restored around the run (like
 * header-layout-test.php); all content created here is deleted again.
 *
 * Usage: php tests/pro-features-test.php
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
 * @param string  $label    What is being checked.
 * @param bool    $passed   Result.
 * @param string  $detail   Shown on failure.
 * @param array   $failures Accumulator, by reference.
 */
function kivora_pro_assert( string $label, bool $passed, string $detail, array &$failures ): void {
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
function kivora_pro_render_page( int $id ): string {
	$command = escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/render-page.php' ) . ' ' . $id;

	return (string) shell_exec( $command . ' 2>&1' );
}

/**
 * Renders a post in a fresh PHP process.
 *
 * @param int $id Post ID.
 * @return string
 */
function kivora_pro_render_single( int $id ): string {
	$command = escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/render-single.php' ) . ' ' . $id;

	return (string) shell_exec( $command . ' 2>&1' );
}

echo "Pro features\n\n";

$previous = get_option( 'kivora_theme_settings', array() );
$saved    = is_array( $previous ) ? $previous : array();

update_option(
	'kivora_theme_settings',
	array_merge(
		$saved,
		array(
			'announcement_enabled'     => true,
			'announcement_text'        => 'Kivora probe announcement',
			'announcement_link'        => home_url( '/contact/' ),
			'breadcrumbs_enabled'      => true,
			'reading_progress_enabled' => true,
		)
	)
);

$page_id = wp_insert_post(
	array(
		'post_title'   => 'Kivora pro probe',
		'post_content' => '<!-- wp:paragraph --><p>Pro probe body.</p><!-- /wp:paragraph -->',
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

$posts = get_posts(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	)
);

if ( ! $posts ) {
	fwrite( STDERR, "No published post to render\n" );
	exit( 1 );
}

$page_html   = kivora_pro_render_page( $page_id );
$single_html = kivora_pro_render_single( $posts[0] );

kivora_pro_assert(
	'Announcement bar renders with its text',
	str_contains( $page_html, 'kivora-announcement' ) && str_contains( $page_html, 'Kivora probe announcement' ),
	'the announcement bar is missing',
	$failures
);

kivora_pro_assert(
	'Announcement links when a URL is set',
	str_contains( $page_html, 'kivora-announcement__link' ),
	'the announcement link is missing',
	$failures
);

kivora_pro_assert(
	'Page shows Home plus its own title in the trail',
	str_contains( $page_html, 'aria-label="Breadcrumb"' ) && str_contains( $page_html, 'aria-current="page">Kivora pro probe<' ),
	'the page trail is missing or malformed',
	$failures
);

kivora_pro_assert(
	'Single post carries the reading progress bar',
	str_contains( $single_html, 'kivora-reading-progress' ),
	'the progress markup is missing',
	$failures
);

kivora_pro_assert(
	'Back-to-top button renders with its label',
	str_contains( $single_html, 'kivora-back-to-top' ) && str_contains( $single_html, 'aria-label="Back to top"' ),
	'the back-to-top button is missing',
	$failures
);

kivora_pro_assert(
	'BreadcrumbList schema is printed',
	str_contains( $single_html, '"@type":"BreadcrumbList"' ) && str_contains( $single_html, '"position":1' ),
	'the breadcrumb schema is missing',
	$failures
);

// Switching breadcrumbs off removes both the trail and its schema.
update_option(
	'kivora_theme_settings',
	array_merge(
		$saved,
		array(
			'announcement_enabled'     => true,
			'announcement_text'        => 'Kivora probe announcement',
			'breadcrumbs_enabled'      => false,
			'reading_progress_enabled' => true,
		)
	)
);

$off_html = kivora_pro_render_single( $posts[0] );

kivora_pro_assert(
	'Disabling breadcrumbs removes trail and schema',
	! str_contains( $off_html, 'kivora-breadcrumbs' ) && ! str_contains( $off_html, 'BreadcrumbList' ),
	'the trail or schema survived the toggle',
	$failures
);

// Restore and clean up.
update_option( 'kivora_theme_settings', $saved );

foreach ( $created as $id ) {
	wp_delete_post( $id, true );
}

kivora_pro_assert( 'Test page removed', null === get_post( $page_id ), 'the probe page survived', $failures );

echo "\n";

if ( $failures ) {
	printf( "%d failure(s).\n", count( $failures ) );
	exit( 1 );
}

echo "0 failures.\n";
exit( 0 );
