<?php
/**
 * Builds the WordPress.org release ZIP.
 *
 * Deliberately dependency-free — it uses PHP's bundled ZipArchive rather than a
 * Node or Composer package, so a release can be cut on a clean checkout without
 * installing anything (06-release-and-ops/07-build-system.md).
 *
 * Usage: php bin/package.php   (or npm run package)
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

if ( ! class_exists( 'ZipArchive' ) ) {
	fwrite( STDERR, "PHP's zip extension is required to build the release.\n" );
	exit( 1 );
}

$theme_dir = dirname( __DIR__ );

/*
 * The folder name inside the ZIP becomes the theme slug on WordPress.org.
 *
 * It MUST equal sanitize_title_with_dashes( 'Kivora' ) — the Theme Name header
 * — because the official Theme Check plugin derives the expected slug that way
 * and warns on any mismatch, and because WordPress.org language packs key on
 * slug == text domain (`kivora`). It is not taken from the working directory
 * name, which is `Kivora` locally and would produce a capitalised slug.
 */
$slug = 'kivora';

/**
 * Paths excluded from the release ZIP.
 *
 * Everything here is development-only: source control, dependency trees,
 * tooling configuration, working notes, and the docs/ folder
 * (05-ux-and-quality/21-documentation.md §7 keeps source docs in the repo, not
 * in the shipped theme). Matching is by exact path segment, relative to the
 * theme root, so `tests` excludes `tests/` at any depth but never a file that
 * merely contains the word.
 */
$excluded_segments = array(
	'.git',
	'.github',
	'node_modules',
	'vendor',
	'bin',
	'tests',
	'docs',
	'src',
	'.wp-env',
);

/**
 * Root-level files excluded from the release ZIP.
 */
$excluded_files = array(
	'.editorconfig',
	'.gitattributes',
	'.gitignore',
	'.wp-env.json',
	'CLAUDE.md',
	'composer.json',
	'composer.lock',
	'package.json',
	'package-lock.json',
	'phpcs.xml',
	'phpcs.xml.dist',
	'.stylelintrc.json',
	'.eslintrc.json',
	'.prettierrc',
);

/**
 * Directories that ship empty on purpose, and why.
 *
 * An empty folder is fine; an unannotated empty folder is a defect, because it
 * cannot be told apart from work that was started and abandoned. Anything that
 * ends up empty in the archive and is not named here stops the build rather
 * than travelling to a reviewer -- inc/customizer/ did exactly that. It was
 * dropped from the spec as unused, but git does not track empty directories
 * and this script walks the filesystem, so it kept shipping unnoticed.
 */
$intentionally_empty = array(
	'assets/fonts'           => 'system font stack, no bundled fonts',
	'parts'                  => 'classic/hybrid theme, no block templates',
	'template-parts/layouts' => 'reserved by the spec, unused in v1',
);

/**
 * Files WordPress or the review process requires. A missing one is a hard fail
 * rather than a warning: shipping without any of them fails review outright.
 */
$required_files = array(
	'style.css',
	'index.php',
	'functions.php',
	'theme.json',
	'readme.txt',
	'screenshot.png',
	'LICENSE',
	'comments.php',
);

/**
 * Reads the theme version from the style.css header.
 *
 * @param string $style_css Path to style.css.
 * @return string
 */
function kivora_read_version( string $style_css ): string {
	$contents = (string) file_get_contents( $style_css );

	if ( preg_match( '/^\s*Version:\s*(.+)$/mi', $contents, $matches ) ) {
		return trim( $matches[1] );
	}

	fwrite( STDERR, "Could not read Version from style.css\n" );
	exit( 1 );
}

/**
 * Decides whether a path relative to the theme root belongs in the release.
 *
 * @param string $relative          Relative path, forward-slashed.
 * @param array  $excluded_segments Directory names excluded at any depth.
 * @param array  $excluded_files    Root-level filenames excluded.
 * @return bool
 */
function kivora_is_excluded( string $relative, array $excluded_segments, array $excluded_files ): bool {
	$segments = explode( '/', $relative );

	foreach ( $segments as $segment ) {
		if ( in_array( $segment, $excluded_segments, true ) ) {
			return true;
		}
	}

	if ( count( $segments ) === 1 && in_array( $segments[0], $excluded_files, true ) ) {
		return true;
	}

	// Build output, editor leftovers, and OS cruft.
	$basename = end( $segments );

	if ( str_ends_with( $basename, '.zip' ) || str_ends_with( $basename, '.log' ) ) {
		return true;
	}

	if ( in_array( $basename, array( '.DS_Store', 'Thumbs.db' ), true ) ) {
		return true;
	}

	return false;
}

$version   = kivora_read_version( $theme_dir . '/style.css' );
$build_dir = dirname( $theme_dir ) . '/kivora-build';
$zip_path  = $build_dir . '/' . $slug . '-' . $version . '.zip';

if ( ! is_dir( $build_dir ) && ! mkdir( $build_dir, 0777, true ) && ! is_dir( $build_dir ) ) {
	fwrite( STDERR, "Could not create {$build_dir}\n" );
	exit( 1 );
}

if ( file_exists( $zip_path ) && ! unlink( $zip_path ) ) {
	fwrite( STDERR, "Could not replace {$zip_path}\n" );
	exit( 1 );
}

$zip = new ZipArchive();

if ( true !== $zip->open( $zip_path, ZipArchive::CREATE ) ) {
	fwrite( STDERR, "Could not open {$zip_path} for writing\n" );
	exit( 1 );
}

$iterator = new RecursiveIteratorIterator(
	new RecursiveDirectoryIterator( $theme_dir, FilesystemIterator::SKIP_DOTS ),
	RecursiveIteratorIterator::SELF_FIRST
);

$file_count    = 0;
$dir_count     = 0;
$excluded      = 0;
$uncompressed  = 0;
$shipped_files = array();
$shipped_dirs  = array();

foreach ( $iterator as $item ) {
	$relative = str_replace( '\\', '/', substr( $item->getPathname(), strlen( $theme_dir ) + 1 ) );

	if ( kivora_is_excluded( $relative, $excluded_segments, $excluded_files ) ) {
		++$excluded;
		continue;
	}

	if ( $item->isDir() ) {
		$zip->addEmptyDir( $slug . '/' . $relative );
		$shipped_dirs[] = $relative;
		++$dir_count;
		continue;
	}

	$zip->addFile( $item->getPathname(), $slug . '/' . $relative );
	$shipped_files[] = $relative;
	$uncompressed   += $item->getSize();
	++$file_count;
}

$zip->close();

$missing = array();

foreach ( $required_files as $required ) {
	if ( ! in_array( $required, $shipped_files, true ) ) {
		$missing[] = $required;
	}
}

/*
 * Directories that made it into the archive holding nothing. A folder whose
 * only contents were excluded counts too: what matters is what the reviewer
 * unzips, not what sits on this machine.
 */
$stray_empty = array();

foreach ( $shipped_dirs as $shipped_dir ) {
	if ( isset( $intentionally_empty[ $shipped_dir ] ) ) {
		continue;
	}

	$prefix = $shipped_dir . '/';
	$holds  = false;

	foreach ( $shipped_files as $shipped_file ) {
		if ( str_starts_with( $shipped_file, $prefix ) ) {
			$holds = true;
			break;
		}
	}

	if ( ! $holds ) {
		$stray_empty[] = $shipped_dir;
	}
}

printf( "Packaged %s %s\n", $slug, $version );
printf( "  %s\n", $zip_path );
printf(
	"  %d files (%d KB uncompressed), %d KB zipped\n",
	$file_count,
	(int) round( $uncompressed / 1024 ),
	(int) round( filesize( $zip_path ) / 1024 )
);
printf( "  %d dev paths excluded, %d entries in archive\n", $excluded, $file_count + $dir_count );

if ( $missing ) {
	printf( "  MISSING REQUIRED FILES: %s\n", implode( ', ', $missing ) );
	exit( 1 );
}

if ( $stray_empty ) {
	printf( "  EMPTY AND UNDECLARED: %s\n", implode( ', ', $stray_empty ) );
	echo "  Delete them, or list them in \$intentionally_empty with a reason.\n";
	exit( 1 );
}

/*
 * Any other archive left in the build directory. Nothing here deletes it --
 * that is the packager's business only to the extent of saying so -- but an old
 * ZIP sitting beside the current one is how the wrong file reaches a reviewer,
 * and one under the theme's previous slug went unnoticed for four days.
 */
$stale = array_diff( (array) glob( $build_dir . '/*.zip' ), array( $zip_path ) );

if ( $stale ) {
	printf( "  Other archives here, delete before uploading: %s\n", implode( ', ', array_map( 'basename', $stale ) ) );
}

echo "  All required theme files present.\n";
exit( 0 );
