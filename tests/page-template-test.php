<?php
/**
 * Page templates and per-page overrides (04-content-areas/07-page-system.md).
 *
 * Each case renders a real page in a fresh process and asserts on the HTML. The
 * per-page overrides are stored as `_kivora_` post meta, so they are exercised
 * by setting the meta directly rather than by driving the editor UI.
 *
 * All content created here is deleted again.
 *
 * Usage: php tests/page-template-test.php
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
function kivora_assert( string $label, bool $passed, string $detail, array &$failures ): void {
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
 * @param int    $id       Page ID.
 * @param string $constant Optional CONSTANT=value defined before load.
 * @return string
 */
function kivora_render_page( int $id, string $constant = '' ): string {
	$command = escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/render-page.php' ) . ' ' . $id;

	if ( '' !== $constant ) {
		$command .= ' ' . escapeshellarg( $constant );
	}

	return (string) shell_exec( $command . ' 2>&1' );
}

/**
 * Creates a published test page.
 *
 * @param string $title   Page title.
 * @param array  $meta    Meta key => value.
 * @param string $template Optional page template file.
 * @return int
 */
function kivora_make_page( string $title, array $meta = array(), string $template = '' ): int {
	$id = wp_insert_post(
		array(
			'post_title'   => $title,
			'post_content' => '<!-- wp:paragraph --><p>Kivora page body copy.</p><!-- /wp:paragraph -->',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_author'  => 1,
		),
		true
	);

	if ( is_wp_error( $id ) ) {
		fwrite( STDERR, 'Could not create page: ' . $id->get_error_message() . "\n" );
		exit( 1 );
	}

	if ( '' !== $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}

	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, $key, $value );
	}

	return (int) $id;
}

echo "Page templates and per-page overrides\n\n";

/* -------------------------------------------------------- Default template */

$default_id = kivora_make_page( 'Kivora default page' );
$created[]  = $default_id;
$default    = kivora_render_page( $default_id );

kivora_assert( 'Default page renders its title', str_contains( $default, 'Kivora default page' ), '', $failures );
kivora_assert( 'Default page uses the contained layout', str_contains( $default, 'kivora-layout' ), '', $failures );
kivora_assert( 'Default page is not stretched', ! str_contains( $default, 'kivora-layout--stretched' ), '', $failures );

/* ------------------------------------------------------- Registered templates */

$templates = wp_get_theme()->get_page_templates( null, 'page' );

foreach ( array( 'templates/full-width.php', 'templates/full-width-stretched.php', 'templates/landing-page.php' ) as $file ) {
	kivora_assert( sprintf( 'Template registered: %s', $file ), isset( $templates[ $file ] ), 'not offered in the page-template dropdown', $failures );
}

kivora_assert( 'Exactly three page templates offered', count( $templates ) === 3, sprintf( '%d found: %s', count( $templates ), implode( ', ', array_keys( $templates ) ) ), $failures );

/* ------------------------------------------------------------- Full Width */

$full_id   = kivora_make_page( 'Kivora full width', array(), 'templates/full-width.php' );
$created[] = $full_id;
$full      = kivora_render_page( $full_id );

kivora_assert( 'Full Width renders', str_contains( $full, 'Kivora full width' ), '', $failures );
// Assert on the sidebar <aside>, not the bare 'kivora-sidebar' string: the
// kivora-sidebar stylesheet legitimately loads whenever any widget area
// (footer columns, before/after-content) renders, even on sidebar-less pages.
kivora_assert( 'Full Width drops the sidebar', ! str_contains( $full, '<aside id="secondary"' ), 'a sidebar was rendered on a full-width page', $failures );

/* -------------------------------------------------- Full Width (Stretched) */

$stretched_id = kivora_make_page( 'Kivora stretched', array(), 'templates/full-width-stretched.php' );
$created[]    = $stretched_id;
$stretched    = kivora_render_page( $stretched_id );

kivora_assert( 'Stretched renders', str_contains( $stretched, 'Kivora stretched' ), '', $failures );
kivora_assert( 'Stretched uses the stretched layout class', str_contains( $stretched, 'kivora-layout--stretched' ), '', $failures );

/* ----------------------------------------------------------- Landing Page */

$landing_id = kivora_make_page( 'Kivora landing', array(), 'templates/landing-page.php' );
$created[]  = $landing_id;
$landing    = kivora_render_page( $landing_id );

kivora_assert( 'Landing renders', str_contains( $landing, 'Kivora landing' ), '', $failures );
kivora_assert( 'Landing hides the site header', ! str_contains( $landing, 'kivora-site-header' ), 'the site header rendered on a landing page', $failures );
kivora_assert( 'Landing hides the site footer widgets', ! str_contains( $landing, 'kivora-site-footer__widgets' ), '', $failures );

/* ------------------------------------------- Static front page templates */

/*
 * WordPress checks front-page.php before the page's own template, so a static
 * front page with an assigned template used to render the wide markup and box
 * its full-bleed sections. front-page.php now hands off to the assigned
 * template. The reading options are pointed at a throwaway page for the
 * duration and restored afterwards.
 */
$front_id = kivora_make_page( 'Kivora front page', array(), 'templates/landing-page.php' );
$created[] = $front_id;

$orig_show  = get_option( 'show_on_front' );
$orig_front = get_option( 'page_on_front' );
$orig_posts = get_option( 'page_for_posts' );

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $front_id );
update_option( 'page_for_posts', 0 );

$front_command = escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/render-front.php' ) . ' ' . $front_id;
$front         = (string) shell_exec( $front_command . ' 2>&1' );

update_option( 'show_on_front', $orig_show );
update_option( 'page_on_front', $orig_front );
update_option( 'page_for_posts', $orig_posts );

kivora_assert( 'Front page honours its landing template', str_contains( $front, 'kivora-layout--stretched' ), 'the assigned template was ignored and the wide container rendered', $failures );
kivora_assert( 'Front page landing hides the site header', ! str_contains( $front, 'kivora-site-header' ), 'the site header rendered on a landing front page', $failures );

// A front page with no template assigned keeps the wide landing-surface markup.
$plain_front_id = kivora_make_page( 'Kivora plain front page' );
$created[]      = $plain_front_id;

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $plain_front_id );
update_option( 'page_for_posts', 0 );

$plain_front_command = escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/render-front.php' ) . ' ' . $plain_front_id;
$plain_front         = (string) shell_exec( $plain_front_command . ' 2>&1' );

update_option( 'show_on_front', $orig_show );
update_option( 'page_on_front', $orig_front );
update_option( 'page_for_posts', $orig_posts );

kivora_assert( 'Front page without a template stays wide', str_contains( $plain_front, 'kivora-layout--wide' ), 'the default front-page markup changed', $failures );

/* ------------------------------------------------------ Per-page overrides */

$hide_title_id = kivora_make_page( 'Kivora hidden title', array( '_kivora_hide_title' => '1' ) );
$created[]     = $hide_title_id;
$hide_title    = kivora_render_page( $hide_title_id );

kivora_assert(
	'Override: hide title hides the heading but leaves one h1',
	! preg_match( '/<h1[^>]*kivora-entry__title(?! kivora-sr-only)/', $hide_title )
		&& preg_match( '/<h1[^>]*kivora-entry__title kivora-sr-only[^>]*>Kivora hidden title<\/h1>/', $hide_title )
		&& str_contains( $hide_title, 'Kivora page body copy.' ),
	'',
	$failures
);

/*
 * A body that already opens with an h1 (a hero pattern) is the page's one
 * heading: the hidden title must not add a second, even a screen-reader-only
 * one.
 */
$hero_page_id = kivora_make_page( 'Kivora hero page', array( '_kivora_hide_title' => '1' ) );
$created[]    = $hero_page_id;
wp_update_post(
	array(
		'ID'           => $hero_page_id,
		'post_content' => '<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Hero title</h1><!-- /wp:heading -->',
	)
);
$hero_page = kivora_render_page( $hero_page_id );

kivora_assert(
	'Override: hide title does not duplicate an h1 in the body',
	1 === preg_match_all( '/<h1[\s>]/', $hero_page ) && str_contains( $hero_page, 'Hero title' ),
	'',
	$failures
);

$no_sidebar_id = kivora_make_page( 'Kivora no sidebar', array( '_kivora_sidebar_layout' => 'none' ) );
$created[]     = $no_sidebar_id;
$no_sidebar    = kivora_render_page( $no_sidebar_id );

kivora_assert( 'Override: sidebar none removes the sidebar', ! str_contains( $no_sidebar, '<aside id="secondary"' ), '', $failures );

$transparent_id = kivora_make_page( 'Kivora transparent header', array( '_kivora_transparent_header' => '1' ) );
$created[]      = $transparent_id;
$transparent    = kivora_render_page( $transparent_id );

kivora_assert( 'Override: transparent header adds its class', str_contains( $transparent, 'transparent' ), '', $failures );

$background_id = kivora_make_page( 'Kivora background', array( '_kivora_background_color' => '#123456' ) );
$created[]     = $background_id;
$background    = kivora_render_page( $background_id );

kivora_assert( 'Override: background colour reaches the page', str_contains( $background, '#123456' ), 'the custom background colour was not printed', $failures );

/* --------------------------------------------- Page builder compatibility */

$builder_id = kivora_make_page( 'Kivora builder page', array( '_elementor_edit_mode' => 'builder' ) );
$created[]  = $builder_id;
$builder    = kivora_render_page( $builder_id, 'ELEMENTOR_VERSION=3.99' );

kivora_assert( 'Page builder content drops the theme container', str_contains( $builder, 'kivora-has-page-builder' ), '', $failures );

$plain_with_builder = kivora_render_page( $default_id, 'ELEMENTOR_VERSION=3.99' );

kivora_assert(
	'Ordinary pages keep the theme layout on a builder-equipped site',
	! str_contains( $plain_with_builder, 'kivora-has-page-builder' ),
	'the builder shim applied to a page the builder does not own',
	$failures
);

/* ---------------------------------------------------------------- Teardown */

foreach ( $created as $id ) {
	wp_delete_post( $id, true );
}

$left = array_filter(
	$created,
	static function ( $id ) {
		return null !== get_post( $id );
	}
);

kivora_assert( 'Test pages removed', empty( $left ), 'left behind: ' . implode( ', ', $left ), $failures );

/* ----------------------------------------------------------------- Summary */

echo "\n";

if ( $failures ) {
	printf( "%d failure(s).\n", count( $failures ) );
	exit( 1 );
}

echo "0 failures.\n";
exit( 0 );
