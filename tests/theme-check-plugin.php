<?php
/**
 * Runs the official Theme Check plugin headlessly against a theme directory.
 *
 * The plugin only exposes its results through a wp-admin screen. This driver
 * loads its check engine directly and prints the same findings to the terminal,
 * so the check reviewers actually run can be part of `npm run check`.
 *
 * Requires the plugin to be installed (it need not be activated):
 *   wp plugin install theme-check
 *
 * **It checks the release ZIP, not the working directory.** That distinction is
 * the whole point: reviewers receive the ZIP, and the working directory also
 * holds tests/ and bin/, whose shell_exec() and fwrite() calls the plugin
 * (correctly) rejects in theme code. Checking the working directory produces a
 * page of findings about files that never ship.
 *
 * The ZIP is extracted to a temporary theme root and removed afterwards. It
 * cannot be unpacked next to the working directory, because Windows paths are
 * case-insensitive and `kivora` would land inside `Kivora`.
 *
 * Usage:
 *   php tests/theme-check-plugin.php              # the built release ZIP
 *   php tests/theme-check-plugin.php --working    # the working directory
 *
 * Exits non-zero on REQUIRED or WARNING findings.
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

require_once __DIR__ . '/bootstrap.php';
require_once kivora_locate_wp_load();

/**
 * Recursively deletes a directory.
 *
 * @param string $dir Directory path.
 */
function kivora_rmdir( string $dir ): void {
	if ( ! is_dir( $dir ) ) {
		return;
	}

	$items = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $dir, FilesystemIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::CHILD_FIRST
	);

	foreach ( $items as $item ) {
		if ( $item->isDir() ) {
			rmdir( $item->getPathname() );
		} else {
			unlink( $item->getPathname() );
		}
	}

	rmdir( $dir );
}

$kivora_theme_dir = dirname( __DIR__ );
$kivora_temp_root = '';

if ( in_array( '--working', $argv, true ) ) {
	$kivora_slug  = basename( $kivora_theme_dir );
	$kivora_theme = wp_get_theme( $kivora_slug );
} else {
	$kivora_version = '';

	if ( preg_match( '/^\s*Version:\s*(.+)$/mi', (string) file_get_contents( $kivora_theme_dir . '/style.css' ), $kivora_match ) ) {
		$kivora_version = trim( $kivora_match[1] );
	}

	$kivora_zip_path = dirname( $kivora_theme_dir ) . '/kivora-build/kivora-' . $kivora_version . '.zip';

	if ( ! is_readable( $kivora_zip_path ) ) {
		fwrite( STDERR, "Release ZIP not found: {$kivora_zip_path}\n" );
		fwrite( STDERR, "Build it first with: php bin/package.php\n" );
		exit( 1 );
	}

	$kivora_temp_root = rtrim( sys_get_temp_dir(), '/\\' ) . '/kivora-themecheck-' . wp_generate_password( 8, false );

	if ( ! mkdir( $kivora_temp_root, 0777, true ) ) {
		fwrite( STDERR, "Could not create {$kivora_temp_root}\n" );
		exit( 1 );
	}

	$kivora_zip = new ZipArchive();

	if ( true !== $kivora_zip->open( $kivora_zip_path ) ) {
		fwrite( STDERR, "Could not open {$kivora_zip_path}\n" );
		exit( 1 );
	}

	$kivora_zip->extractTo( $kivora_temp_root );
	$kivora_zip->close();

	printf( "Checking %s\n", basename( $kivora_zip_path ) );

	$kivora_slug  = 'kivora';
	$kivora_theme = wp_get_theme( $kivora_slug, $kivora_temp_root );
}

if ( ! $kivora_theme->exists() ) {
	fwrite( STDERR, "Theme not found: {$kivora_slug}\n" );
	kivora_rmdir( $kivora_temp_root );
	exit( 1 );
}

$kivora_plugin_dir = WP_PLUGIN_DIR . '/theme-check';

if ( ! is_readable( $kivora_plugin_dir . '/checkbase.php' ) ) {
	fwrite( STDERR, "Theme Check plugin not installed at {$kivora_plugin_dir}\n" );
	fwrite( STDERR, "Install it with: wp plugin install theme-check\n" );
	exit( 1 );
}

// The plugin reads these headers during its checks; wp-admin adds them via the
// same filter before including checkbase.php.
add_filter(
	'extra_theme_headers',
	static function () {
		return array( 'License', 'License URI', 'Template Version' );
	}
);

require_once $kivora_plugin_dir . '/checkbase.php';

wp_raise_memory_limit();

run_themechecks_against_theme( $kivora_theme, $kivora_slug );

// display_themechecks() echoes wp-admin markup, so collect the raw errors instead.
global $themechecks;

$kivora_errors = array();

foreach ( $themechecks as $kivora_check ) {
	if ( $kivora_check instanceof themecheck ) {
		$kivora_errors = array_merge( $kivora_errors, (array) $kivora_check->getError() );
	}
}

$kivora_errors = array_unique( $kivora_errors );
rsort( $kivora_errors );

$kivora_buckets = array(
	'REQUIRED'    => array(),
	'WARNING'     => array(),
	'RECOMMENDED' => array(),
	'INFO'        => array(),
	'OTHER'       => array(),
);

foreach ( $kivora_errors as $kivora_error ) {
	$kivora_text = trim( html_entity_decode( wp_strip_all_tags( $kivora_error ), ENT_QUOTES ) );
	$kivora_text = preg_replace( '/\s+/', ' ', $kivora_text );

	$kivora_level = 'OTHER';

	foreach ( array( 'REQUIRED', 'WARNING', 'RECOMMENDED', 'INFO' ) as $kivora_candidate ) {
		if ( stripos( $kivora_text, $kivora_candidate ) === 0 ) {
			$kivora_level = $kivora_candidate;
			$kivora_text  = ltrim( substr( $kivora_text, strlen( $kivora_candidate ) ), ": \t" );
			break;
		}
	}

	$kivora_buckets[ $kivora_level ][] = $kivora_text;
}

printf( "Theme Check (official plugin) — %s\n\n", $kivora_slug );

foreach ( $kivora_buckets as $kivora_level => $kivora_list ) {
	if ( empty( $kivora_list ) ) {
		continue;
	}

	printf( "%s (%d)\n", $kivora_level, count( $kivora_list ) );

	foreach ( $kivora_list as $kivora_text ) {
		printf( "  - %s\n", $kivora_text );
	}

	echo "\n";
}

$kivora_blocking = count( $kivora_buckets['REQUIRED'] ) + count( $kivora_buckets['WARNING'] ) + count( $kivora_buckets['OTHER'] );

printf(
	"%d required, %d warning, %d recommended, %d info\n",
	count( $kivora_buckets['REQUIRED'] ),
	count( $kivora_buckets['WARNING'] ),
	count( $kivora_buckets['RECOMMENDED'] ),
	count( $kivora_buckets['INFO'] )
);

kivora_rmdir( $kivora_temp_root );

if ( $kivora_blocking > 0 ) {
	echo "\nFAIL — the plugin reports blocking findings.\n";
	exit( 1 );
}

echo "\nPASS — no required or warning findings.\n";
exit( 0 );
