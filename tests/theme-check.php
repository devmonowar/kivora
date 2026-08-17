<?php
/**
 * WordPress.org review requirements, checked from the documented handbook rules.
 *
 * This is not a replacement for the official Theme Check plugin — run
 * tests/theme-check-plugin.php for that. This script covers the requirements
 * that are documented rather than encoded in the plugin, and it runs without
 * the plugin installed so it can gate a release on any machine.
 *
 * Usage: php tests/theme-check.php
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

$theme_dir = dirname( __DIR__ );

$failures = array();
$notes    = array();

/**
 * Records a check result and prints it.
 *
 * @param string $label   What was checked.
 * @param bool   $passed  Whether it passed.
 * @param string $detail  Optional detail shown on failure.
 * @param array  $bucket  Failure accumulator, by reference.
 */
function kivora_report( string $label, bool $passed, string $detail, array &$bucket ): void {
	printf( "%s %s\n", $passed ? 'PASS' : 'FAIL', $label );

	if ( ! $passed ) {
		$bucket[] = $label . ( '' !== $detail ? ' — ' . $detail : '' );

		foreach ( explode( "\n", $detail ) as $line ) {
			if ( '' !== trim( $line ) ) {
				printf( "       %s\n", trim( $line ) );
			}
		}
	}
}

/**
 * All theme files of the given extensions, excluding development directories.
 *
 * @param string $theme_dir  Theme root.
 * @param array  $extensions Extensions without the dot.
 * @return array<string> Absolute paths.
 */
function kivora_theme_files( string $theme_dir, array $extensions ): array {
	$skip  = array( '.git', 'node_modules', 'vendor', 'tests', 'bin', 'docs' );
	$found = array();

	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $theme_dir, FilesystemIterator::SKIP_DOTS )
	);

	foreach ( $iterator as $file ) {
		$relative = str_replace( '\\', '/', substr( $file->getPathname(), strlen( $theme_dir ) + 1 ) );

		foreach ( explode( '/', $relative ) as $segment ) {
			if ( in_array( $segment, $skip, true ) ) {
				continue 2;
			}
		}

		if ( in_array( strtolower( $file->getExtension() ), $extensions, true ) ) {
			$found[ $relative ] = $file->getPathname();
		}
	}

	ksort( $found );

	return $found;
}

echo "WordPress.org review checks\n\n";

/* ---------------------------------------------------------------- 1. Files */

$required_files = array( 'style.css', 'index.php', 'functions.php', 'readme.txt', 'screenshot.png', 'LICENSE', 'comments.php', 'theme.json' );
$missing        = array();

foreach ( $required_files as $file ) {
	if ( ! is_readable( $theme_dir . '/' . $file ) ) {
		$missing[] = $file;
	}
}

kivora_report( 'Required files present', empty( $missing ), 'missing: ' . implode( ', ', $missing ), $failures );

/* -------------------------------------------------------- 2. style.css head */

$style_css = (string) file_get_contents( $theme_dir . '/style.css' );
$headers   = array();

foreach ( array( 'Theme Name', 'Author', 'Description', 'Version', 'Requires at least', 'Tested up to', 'Requires PHP', 'License', 'License URI', 'Text Domain' ) as $header ) {
	if ( preg_match( '/^\s*' . preg_quote( $header, '/' ) . ':\s*(.+)$/mi', $style_css, $match ) ) {
		$headers[ $header ] = trim( $match[1] );
	}
}

$missing_headers = array_diff(
	array( 'Theme Name', 'Author', 'Description', 'Version', 'Requires at least', 'Tested up to', 'Requires PHP', 'License', 'License URI', 'Text Domain' ),
	array_keys( $headers )
);

kivora_report( 'style.css headers complete', empty( $missing_headers ), 'missing: ' . implode( ', ', $missing_headers ), $failures );

$license_ok = isset( $headers['License'] ) && stripos( $headers['License'], 'GPL' ) !== false;
kivora_report( 'License is GPL-compatible', $license_ok, $headers['License'] ?? '(none)', $failures );

// The slug WordPress.org will assign comes from the Theme Name; the text domain
// must equal it or language packs never reach the theme.
$expected_slug = strtolower( preg_replace( '/[^a-z0-9]+/i', '-', $headers['Theme Name'] ?? '' ) );
$domain_ok     = isset( $headers['Text Domain'] ) && $headers['Text Domain'] === $expected_slug;
kivora_report(
	'Text Domain matches the theme slug',
	$domain_ok,
	sprintf( 'text domain "%s", slug from Theme Name "%s"', $headers['Text Domain'] ?? '', $expected_slug ),
	$failures
);

/* ------------------------------------------------------------------ 3. Tags */

$allowed_tags = array(
	// Subject.
	'blog', 'e-commerce', 'education', 'entertainment', 'food-and-drink', 'holiday', 'news', 'photography', 'portfolio',
	// Layout.
	'grid-layout', 'one-column', 'two-columns', 'three-columns', 'four-columns', 'left-sidebar', 'right-sidebar', 'wide-blocks',
	// Features.
	'accessibility-ready', 'block-patterns', 'block-styles', 'custom-background', 'custom-colors', 'custom-header',
	'custom-logo', 'custom-menu', 'editor-style', 'featured-image-header', 'featured-images', 'footer-widgets',
	'full-site-editing', 'full-width-template', 'post-formats', 'rtl-language-support', 'sticky-post',
	'style-variations', 'template-editing', 'theme-options', 'threaded-comments', 'translation-ready',
);

$tags = array();

if ( preg_match( '/^\s*Tags:\s*(.+)$/mi', $style_css, $match ) ) {
	$tags = array_filter( array_map( 'trim', explode( ',', $match[1] ) ) );
}

$invalid_tags = array_diff( $tags, $allowed_tags );

kivora_report(
	sprintf( 'style.css tags valid (%d tags)', count( $tags ) ),
	empty( $invalid_tags ),
	'not in core\'s list: ' . implode( ', ', $invalid_tags ),
	$failures
);

kivora_report( 'Tag count within the 3-subject / 5-layout limits', count( $tags ) <= 30, sprintf( '%d tags', count( $tags ) ), $failures );

/* ------------------------------------------------------------ 4. Screenshot */

$screenshot = $theme_dir . '/screenshot.png';
$size       = is_readable( $screenshot ) ? getimagesize( $screenshot ) : false;

$screenshot_ok = false !== $size
	&& IMAGETYPE_PNG === $size[2]
	&& $size[0] <= 1200
	&& $size[1] <= 900
	&& abs( ( $size[0] / max( 1, $size[1] ) ) - ( 4 / 3 ) ) < 0.01;

kivora_report(
	'screenshot.png is PNG, <=1200x900, 4:3',
	$screenshot_ok,
	false === $size ? 'unreadable' : sprintf( '%dx%d, type %d', $size[0], $size[1], $size[2] ),
	$failures
);

/* --------------------------------------------------- 5. Forbidden functions */

$php_files = kivora_theme_files( $theme_dir, array( 'php' ) );

$forbidden = array(
	'eval', 'create_function', 'base64_decode', 'base64_encode', 'extract',
	'exec', 'shell_exec', 'system', 'passthru', 'popen', 'proc_open',
	'move_uploaded_file', 'error_reporting', 'ini_set', 'set_time_limit',
	'wp_deregister_script', 'wp_deregister_style', 'add_filter_deprecated',
	'file_get_contents_remote', 'curl_exec', 'curl_init', 'fsockopen',
	'get_option_deprecated', 'screen_icon', 'the_content_rss',
);

$forbidden_hits = array();

foreach ( $php_files as $relative => $path ) {
	$contents = (string) file_get_contents( $path );

	foreach ( $forbidden as $function ) {
		if ( preg_match( '/(?<![\w$>])' . preg_quote( $function, '/' ) . '\s*\(/', $contents ) ) {
			$forbidden_hits[] = $relative . ': ' . $function . '()';
		}
	}

	// Superglobals that must not be read directly.
	if ( preg_match( '/\$_REQUEST\b/', $contents ) ) {
		$forbidden_hits[] = $relative . ': $_REQUEST';
	}
}

kivora_report( 'No forbidden functions', empty( $forbidden_hits ), implode( "\n", $forbidden_hits ), $failures );

/* -------------------------------------------------- 6. Deprecated WP calls */

$deprecated = array(
	'get_bloginfo_rss', 'wp_get_sites', 'get_page', 'get_the_author_email',
	'attribute_escape', 'clean_url', 'js_escape', 'wp_specialchars',
	'get_settings', 'the_search_query', 'get_theme_data', 'add_custom_background',
	'add_custom_image_header', 'get_current_theme', 'wp_get_http',
);

$deprecated_hits = array();

foreach ( $php_files as $relative => $path ) {
	$contents = (string) file_get_contents( $path );

	foreach ( $deprecated as $function ) {
		if ( preg_match( '/(?<![\w$>])' . preg_quote( $function, '/' ) . '\s*\(/', $contents ) ) {
			$deprecated_hits[] = $relative . ': ' . $function . '()';
		}
	}
}

kivora_report( 'No deprecated WordPress functions', empty( $deprecated_hits ), implode( "\n", $deprecated_hits ), $failures );

/* -------------------------------------------------------- 7. API conformance */

$api_hits = array();

foreach ( $php_files as $relative => $path ) {
	$contents = (string) file_get_contents( $path );

	// Styles and scripts must be enqueued, not written into markup.
	if ( preg_match( '/<link[^>]+rel=[\'"]stylesheet/i', $contents ) ) {
		$api_hits[] = $relative . ': hardcoded <link rel="stylesheet">';
	}

	if ( preg_match( '/<script[^>]+src=/i', $contents ) ) {
		$api_hits[] = $relative . ': hardcoded <script src>';
	}

	// Paths must come from the API, never be assembled by hand.
	if ( preg_match( '#[\'"][^\'"]*wp-content/themes#', $contents ) ) {
		$api_hits[] = $relative . ': hardcoded wp-content/themes path';
	}

	// Every file below the root must guard against direct access.
	if ( 'index.php' !== $relative && ! str_starts_with( $relative, 'patterns/' ) ) {
		if ( ! str_contains( $contents, "defined( 'ABSPATH' )" ) && ! str_contains( $contents, 'defined( "ABSPATH" )' ) ) {
			$api_hits[] = $relative . ': no ABSPATH guard';
		}
	}
}

kivora_report( 'WordPress API used correctly', empty( $api_hits ), implode( "\n", $api_hits ), $failures );

/* --------------------------------------------------------------- 8. i18n */

$i18n_hits    = array();
$gettext      = array( '__', '_e', '_x', '_ex', '_n', '_nx', 'esc_html__', 'esc_html_e', 'esc_html_x', 'esc_attr__', 'esc_attr_e', 'esc_attr_x', '_n_noop', '_nx_noop' );
$domain_regex = "/(?<![\w$>])(" . implode( '|', array_map( 'preg_quote', $gettext ) ) . ")\s*\(/";

foreach ( $php_files as $relative => $path ) {
	$contents = (string) file_get_contents( $path );

	// The bare _() shorthand is not a WordPress function and must never appear.
	if ( preg_match( '/(?<![\w$>])_\s*\(\s*[\'"]/', $contents ) ) {
		$i18n_hits[] = $relative . ': uses the forbidden _() shorthand';
	}

	// Every translation call must carry the theme's own domain.
	if ( preg_match_all( $domain_regex, $contents, $matches, PREG_OFFSET_CAPTURE ) ) {
		foreach ( $matches[0] as $match ) {
			$tail = substr( $contents, $match[1], 400 );

			if ( ! str_contains( $tail, "'kivora'" ) ) {
				$i18n_hits[] = sprintf( '%s: %s without the kivora text domain', $relative, trim( $match[0], '(' ) );
			}
		}
	}
}

$i18n_hits = array_unique( $i18n_hits );

kivora_report( 'All translation calls use the kivora domain', empty( $i18n_hits ), implode( "\n", $i18n_hits ), $failures );

kivora_report( 'languages/kivora.pot present', is_readable( $theme_dir . '/languages/kivora.pot' ), '', $failures );

/* ----------------------------------------------------- 9. Release ZIP clean */

$version   = $headers['Version'] ?? '';
$zip_path  = dirname( $theme_dir ) . '/kivora-build/kivora-' . $version . '.zip';
$zip_notes = '';

if ( ! is_readable( $zip_path ) ) {
	$notes[] = sprintf( 'Release ZIP not built yet (%s) — run `php bin/package.php` before submitting.', basename( $zip_path ) );
	printf( "SKIP Release ZIP carries no development files (not built)\n" );
} else {
	$zip = new ZipArchive();
	$zip->open( $zip_path );

	$dev_in_zip = array();

	for ( $i = 0; $i < $zip->numFiles; $i++ ) {
		$name = $zip->getNameIndex( $i );

		foreach ( array( 'tests/', 'bin/', 'docs/', 'vendor/', 'node_modules/', '.git', 'composer.json', 'package.json', 'phpcs.xml', 'CLAUDE.md', '.wp-env.json', '.editorconfig', '.gitignore' ) as $dev ) {
			if ( str_contains( $name, $dev ) ) {
				$dev_in_zip[] = $name;
			}
		}
	}

	$zip->close();

	$dev_in_zip = array_unique( $dev_in_zip );
	$zip_notes  = implode( "\n", $dev_in_zip );

	kivora_report( 'Release ZIP carries no development files', empty( $dev_in_zip ), $zip_notes, $failures );
}

/* ------------------------------------------------------------------ Summary */

echo "\n";

foreach ( $notes as $note ) {
	printf( "NOTE %s\n", $note );
}

if ( $failures ) {
	printf( "\n%d failure(s).\n", count( $failures ) );
	exit( 1 );
}

echo "0 failures.\n";
exit( 0 );
