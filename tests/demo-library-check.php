<?php
/**
 * The public demo library, as the shipped theme actually reads it
 * (05-ux-and-quality/14-demo-system.md, 15-demo-import-system.md).
 *
 * The manifest URL is a frozen public API: released installs ask for that exact
 * address, and everything below it is fetched at import time on someone else's
 * site. Nothing in the theme package can catch a demo asset that has moved, a
 * manifest field the theme reads but the library never writes, or a source_url
 * that no longer matches the URLs inside the export -- which is the quiet one,
 * because it leaves the demo importing cleanly with every internal link still
 * pointing at the machine the demo was authored on.
 *
 * This check goes over the network, so it is deliberately not part of
 * `npm run check`. Run it before publishing a demo, and after any change to the
 * library. Nothing on this install is modified beyond the library transient.
 *
 * Usage: php tests/demo-library-check.php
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
 * Fetches a URL and returns the status code and body.
 *
 * @param string $url    Absolute URL.
 * @param bool   $body   Whether the body is wanted.
 * @return array{code:int, body:string}
 */
function kivora_get( string $url, bool $body = false ): array {
	$response = $body
		? wp_remote_get( $url, array( 'timeout' => 30 ) )
		: wp_remote_head( $url, array( 'timeout' => 30 ) );

	if ( is_wp_error( $response ) ) {
		return array(
			'code' => 0,
			'body' => $response->get_error_message(),
		);
	}

	return array(
		'code' => (int) wp_remote_retrieve_response_code( $response ),
		'body' => (string) wp_remote_retrieve_body( $response ),
	);
}

echo "Demo library, over the network\n\n";

delete_transient( 'kivora_demo_library' );

$library = new \Kivora\Demo\Library();
$demos   = $library->filter_import_files( array() );

kivora_assert( 'The library offers at least one demo', (bool) $demos, 'filter_import_files returned nothing -- manifest unreachable, or every demo gated out by version.', $failures );

foreach ( $demos as $demo ) {
	$name = (string) $demo['import_file_name'];

	printf( "\n%s\n", $name );

	// Every URL the plugin will hand a user's site. An empty one is as bad as a
	// dead one: OCDI silently drops the widgets, the settings or the Preview
	// button rather than reporting anything.
	$urls = array(
		'content'    => (string) $demo['import_file_url'],
		'widgets'    => (string) $demo['import_widget_file_url'],
		'customizer' => (string) $demo['import_customizer_file_url'],
		'preview'    => (string) $demo['import_preview_image_url'],
		'preview_url' => (string) $demo['preview_url'],
	);

	foreach ( $urls as $key => $url ) {
		if ( '' === $url ) {
			kivora_assert( "  $key is set", false, 'The library never writes this field, or writes it under another name.', $failures );
			continue;
		}

		$result = kivora_get( $url );
		kivora_assert( "  $key resolves", 200 === $result['code'], sprintf( '%s -> %s %s', $url, $result['code'], $result['body'] ), $failures );
	}

	// Without these the import finishes and leaves the site on the default
	// front page, with the menus unassigned.
	$setup = (array) $demo['kivora_setup'];

	foreach ( array( 'front_page', 'menus', 'source_url' ) as $key ) {
		kivora_assert( "  setup.$key is present", ! empty( $setup[ $key ] ), 'setup block: ' . wp_json_encode( $setup ), $failures );
	}

	$content = kivora_get( (string) $demo['import_file_url'], true );

	kivora_assert( '  content is well-formed XML', (bool) @simplexml_load_string( $content['body'] ), 'The WordPress importer will refuse the file outright.', $failures );

	// The one that fails quietly: if the export stops carrying the address in
	// source_url, rewrite_urls() matches nothing and every internal link in the
	// demo keeps pointing at the machine it was built on.
	if ( ! empty( $setup['source_url'] ) ) {
		$source = untrailingslashit( (string) $setup['source_url'] );

		kivora_assert(
			'  source_url appears in the content',
			str_contains( $content['body'], $source ),
			sprintf( '%s is not in content.xml, so the post-import rewrite would do nothing.', $source ),
			$failures
		);
	}
}

printf( "\n%s\n", $failures ? count( $failures ) . ' failure(s): ' . implode( ', ', $failures ) : 'Demo library OK.' );

exit( $failures ? 1 : 0 );
