<?php
/**
 * Single Post System, end to end (04-content-areas/06-single-post-system.md).
 *
 * Creates a real post with a category, tags, an author and a featured image,
 * renders it through the template hierarchy in a fresh process, and asserts on
 * the produced HTML. Markup assertions alone are not enough — several defects
 * (an empty author link, a header/content misalignment) passed string checks —
 * but they are the right tool for "is this feature present and populated".
 *
 * All content created here is deleted again, so the database is left as found.
 *
 * Usage: php tests/single-post-test.php
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

require_once __DIR__ . '/bootstrap.php';
require_once kivora_locate_wp_load();

$theme_dir = dirname( __DIR__ );
$failures  = array();
$created   = array();

/**
 * Asserts that a rendered page contains something.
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
 * Renders a post in a fresh PHP process and returns the HTML.
 *
 * @param string $script   Helper script name.
 * @param int    $id       Post ID.
 * @param string $constant Optional CONSTANT=value to define before load.
 * @return string
 */
function kivora_render( string $script, int $id, string $constant = '' ): string {
	$command = escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/' . $script ) . ' ' . (int) $id;

	if ( '' !== $constant ) {
		$command .= ' ' . escapeshellarg( $constant );
	}

	return (string) shell_exec( $command . ' 2>&1' );
}

/**
 * Deletes everything this script created.
 *
 * @param array $ids Post IDs.
 */
function kivora_teardown( array $ids ): void {
	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
	}
}

echo "Single Post System\n\n";

/* ------------------------------------------------------------- Test content */

// wp_create_category() lives in wp-admin, which is not loaded here.
$category = wp_insert_term( 'Kivora Test Category', 'category' );

if ( is_wp_error( $category ) ) {
	fwrite( STDERR, 'Could not create the test category: ' . $category->get_error_message() . "\n" );
	exit( 1 );
}

$category_id = (int) $category['term_id'];
$post_id     = wp_insert_post(
	array(
		'post_title'   => 'Kivora single post test',
		'post_content' => str_repeat( 'Sample body copy for the reading-time estimate. ', 60 ),
		'post_status'  => 'publish',
		'post_type'    => 'post',
		'post_author'  => 1,
		'post_category' => array( $category_id ),
	),
	true
);

if ( is_wp_error( $post_id ) ) {
	fwrite( STDERR, 'Could not create the test post: ' . $post_id->get_error_message() . "\n" );
	exit( 1 );
}

$created[] = $post_id;

wp_set_post_tags( $post_id, array( 'kivora-test-tag' ) );

// A related post needs a sibling in the same category.
$related_id = wp_insert_post(
	array(
		'post_title'    => 'Kivora related post',
		'post_content'  => 'Sibling post used to populate the related-posts block.',
		'post_status'   => 'publish',
		'post_type'     => 'post',
		'post_author'   => 1,
		'post_category' => array( $category_id ),
	),
	true
);

if ( ! is_wp_error( $related_id ) ) {
	$created[] = $related_id;
}

$html = kivora_render( 'render-single.php', $post_id );

if ( '' === trim( $html ) ) {
	fwrite( STDERR, "The renderer produced no output.\n" );
	kivora_teardown( $created );
	exit( 1 );
}

/* ----------------------------------------------------------------- Assertions */

kivora_assert( 'Post title renders in an h1', (bool) preg_match( '/<h1[^>]*kivora-entry__title[^>]*>.*Kivora single post test/s', $html ), '', $failures );
kivora_assert( 'Entry meta block present', str_contains( $html, 'kivora-entry__meta' ), '', $failures );
kivora_assert( 'Reading time shown', (bool) preg_match( '/\d+\s*(min|minute)/i', $html ), 'no reading-time estimate found', $failures );
kivora_assert( 'Author is linked and named', (bool) preg_match( '/kivora-entry__author[^>]*>.*?<a[^>]+href="[^"]+"[^>]*>\s*\S+/s', $html ), 'author link is empty or missing', $failures );
kivora_assert( 'Category shown', str_contains( $html, 'Kivora Test Category' ), '', $failures );
kivora_assert( 'Tags block populated', str_contains( $html, 'kivora-entry__tags' ) && str_contains( $html, 'kivora-test-tag' ), '', $failures );
// The bio box is conditional by design — §5 shows it only when the author has
// filled one in — so both branches are worth asserting. The author's real
// description is restored afterwards.
$original_bio = get_the_author_meta( 'description', 1 );

kivora_assert( 'Author bio box hidden when the author has no bio', ! str_contains( $html, 'kivora-author-bio' ) || '' !== $original_bio, 'bio box rendered for an author with no biography', $failures );

update_user_meta( 1, 'description', 'Test biography for the Kivora author box.' );
$html_with_bio = kivora_render( 'render-single.php', $post_id );
update_user_meta( 1, 'description', $original_bio );

kivora_assert(
	'Author bio box present when the author has a bio',
	str_contains( $html_with_bio, 'kivora-author-bio' ) && str_contains( $html_with_bio, 'Test biography for the Kivora author box.' ),
	'',
	$failures
);
kivora_assert( 'Related posts present', str_contains( $html, 'kivora-related' ) && str_contains( $html, 'Kivora related post' ), '', $failures );
kivora_assert( 'Share links present', str_contains( $html, 'kivora-share' ), '', $failures );

// Privacy first: share links must be plain hrefs, never third-party scripts.
$share_scripts = preg_match( '#<script[^>]+src="https?://(?!' . preg_quote( wp_parse_url( home_url(), PHP_URL_HOST ), '#' ) . ')#i', $html );
kivora_assert( 'Share links load no third-party script', ! $share_scripts, 'an external script was enqueued alongside the share links', $failures );

kivora_assert( 'Post navigation rendered', str_contains( $html, 'post-navigation' ) || str_contains( $html, 'kivora-post-nav__label' ), '', $failures );

/* ------------------------------------------------------------------- Schema */

// The theme may emit several JSON-LD blocks (BlogPosting, BreadcrumbList),
// so scan them all for the article block instead of grabbing the first.
$has_schema = (bool) preg_match_all( '#<script[^>]+type="application/ld\+json"[^>]*>(.*?)</script>#s', $html, $schema_matches );

kivora_assert( 'BlogPosting JSON-LD emitted', $has_schema, '', $failures );

if ( $has_schema ) {
	$schema = null;

	foreach ( $schema_matches[1] as $candidate ) {
		$decoded = json_decode( trim( $candidate ), true );

		if ( is_array( $decoded ) && ( $decoded['@type'] ?? '' ) === 'BlogPosting' ) {
			$schema = $decoded;
			break;
		}
	}

	kivora_assert( 'JSON-LD is valid JSON', null !== $schema, 'no BlogPosting block decoded', $failures );
	kivora_assert( 'JSON-LD @type is BlogPosting', ( $schema['@type'] ?? '' ) === 'BlogPosting', 'got: ' . ( $schema['@type'] ?? 'none' ), $failures );
	kivora_assert( 'JSON-LD carries the headline', ( $schema['headline'] ?? '' ) === 'Kivora single post test', 'got: ' . ( $schema['headline'] ?? 'none' ), $failures );
}

/* -------------------------------------------- Schema stands down for SEO plugins */

$html_with_seo = kivora_render( 'render-single.php', $post_id, 'WPSEO_VERSION=99.9' );
$seo_schema    = preg_match( '#type="application/ld\+json"#', $html_with_seo );

kivora_assert(
	'JSON-LD suppressed when an SEO plugin is active',
	! $seo_schema,
	'the theme emitted schema while WPSEO_VERSION was defined, so the page would be described twice',
	$failures
);

kivora_assert( 'Page still renders with an SEO plugin active', str_contains( $html_with_seo, 'kivora-entry__title' ), '', $failures );

/* ---------------------------------------------------------------- Teardown */

kivora_teardown( $created );

$still_there = array_filter(
	$created,
	static function ( $id ) {
		return null !== get_post( $id );
	}
);

// The category is shared test scaffolding; remove it too.
wp_delete_term( $category_id, 'category' );
wp_delete_term( (int) ( get_term_by( 'slug', 'kivora-test-tag', 'post_tag' )->term_id ?? 0 ), 'post_tag' );

kivora_assert( 'Test content removed', empty( $still_there ), 'left behind: ' . implode( ', ', $still_there ), $failures );

/* ----------------------------------------------------------------- Summary */

echo "\n";

if ( $failures ) {
	printf( "%d failure(s).\n", count( $failures ) );
	exit( 1 );
}

echo "0 failures.\n";
exit( 0 );
