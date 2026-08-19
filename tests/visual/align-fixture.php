<?php
/**
 * Creates and removes a throwaway page carrying wide- and full-aligned blocks,
 * for tests/visual/align-check.js.
 *
 * No install is guaranteed to have content that uses the Wide and Full width
 * buttons -- this one does not -- so the fixture makes some, prints the URL,
 * and deletes it again on the way out.
 *
 * Usage: php tests/visual/align-fixture.php create|delete
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

require_once dirname( __DIR__ ) . '/bootstrap.php';
require_once kivora_locate_wp_load();

const KIVORA_ALIGN_FIXTURE_SLUG = 'kivora-align-fixture';

$command = $argv[1] ?? '';

/**
 * Finds the fixture page, whatever its status.
 *
 * @return int Page ID, or 0.
 */
function kivora_align_fixture_id(): int {
	$found = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'any',
			'name'           => KIVORA_ALIGN_FIXTURE_SLUG,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	return $found ? (int) $found[0] : 0;
}

if ( 'delete' === $command ) {
	$id = kivora_align_fixture_id();

	if ( $id ) {
		wp_delete_post( $id, true );
	}

	echo "deleted\n";
	exit( 0 );
}

if ( 'create' !== $command ) {
	fwrite( STDERR, "Usage: php tests/visual/align-fixture.php create|delete\n" );
	exit( 1 );
}

$existing = kivora_align_fixture_id();

if ( $existing ) {
	wp_delete_post( $existing, true );
}

/*
 * A paragraph to measure the reading column against, then the same group at
 * each alignment. Groups rather than images, so nothing depends on an
 * attachment existing on the install under test.
 */
$content = <<<'HTML'
<!-- wp:paragraph -->
<p>Reading column.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph -->
<p>Wide.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:paragraph -->
<p>Full.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
HTML;

$id = wp_insert_post(
	array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Kivora alignment fixture',
		'post_name'    => KIVORA_ALIGN_FIXTURE_SLUG,
		'post_content' => $content,
	),
	true
);

if ( is_wp_error( $id ) ) {
	fwrite( STDERR, 'Could not create the fixture: ' . $id->get_error_message() . "\n" );
	exit( 1 );
}

/*
 * pagename, not page_id: a page created a second ago has no rewrite rule yet,
 * and ?page_id= answers with a 301 to the pretty permalink, which 404s. The
 * pagename form resolves without one.
 */
echo add_query_arg( 'pagename', KIVORA_ALIGN_FIXTURE_SLUG, home_url( '/' ) ), "\n";
