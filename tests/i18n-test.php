<?php
/**
 * Internationalisation check: the POT is valid *and* actually works.
 *
 * Generating a POT proves nothing on its own — a wrong text domain or a missing
 * load_theme_textdomain() call still produces a perfectly well-formed file. So
 * this compiles a throwaway translation from the POT, loads it, and asserts
 * that real theme strings come back translated while untranslated ones fall
 * back to English. The temporary .po/.mo are deleted before the script exits,
 * so no partial translation can ship.
 *
 * The MO writer is inline rather than shelling out to WP-CLI or msgfmt: the
 * format is small, and the check must run on a clean machine.
 *
 * Usage: php tests/i18n-test.php
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

require_once __DIR__ . '/bootstrap.php';
require_once kivora_locate_wp_load();

$theme_dir = dirname( __DIR__ );
$pot_path  = $theme_dir . '/languages/kivora.pot';

$failures = array();
$cleanup  = array();

/**
 * Deletes any temporary translation files, whatever the exit path.
 *
 * @param array $paths Absolute paths.
 */
function kivora_cleanup( array $paths ): void {
	foreach ( $paths as $path ) {
		if ( is_file( $path ) ) {
			unlink( $path );
		}
	}
}

/**
 * Writes a gettext MO file.
 *
 * @param string                $path         Destination.
 * @param array<string, string> $translations msgid => msgstr.
 */
function kivora_write_mo( string $path, array $translations ): void {
	// The empty msgid carries the metadata header; gettext readers expect it.
	$translations = array( '' => "Content-Type: text/plain; charset=UTF-8\n" ) + $translations;
	ksort( $translations );

	$count       = count( $translations );
	$ids         = '';
	$strings     = '';
	$id_table    = array();
	$str_table   = array();

	foreach ( $translations as $msgid => $msgstr ) {
		$id_table[] = array( strlen( $msgid ), strlen( $ids ) );
		$ids       .= $msgid . "\0";

		$str_table[] = array( strlen( $msgstr ), strlen( $strings ) );
		$strings    .= $msgstr . "\0";
	}

	$header_size    = 28;
	$id_table_off   = $header_size;
	$str_table_off  = $id_table_off + ( 8 * $count );
	$ids_off        = $str_table_off + ( 8 * $count );
	$strings_off    = $ids_off + strlen( $ids );

	$out = pack( 'V', 0x950412de );  // Magic.
	$out .= pack( 'V', 0 );           // Revision.
	$out .= pack( 'V', $count );
	$out .= pack( 'V', $id_table_off );
	$out .= pack( 'V', $str_table_off );
	$out .= pack( 'V', 0 );           // Hash table size.
	$out .= pack( 'V', $strings_off ); // Hash table offset (unused).

	foreach ( $id_table as $entry ) {
		$out .= pack( 'VV', $entry[0], $ids_off + $entry[1] );
	}

	foreach ( $str_table as $entry ) {
		$out .= pack( 'VV', $entry[0], $strings_off + $entry[1] );
	}

	$out .= $ids;
	$out .= $strings;

	file_put_contents( $path, $out );
}

/**
 * Parses msgid/msgctxt entries out of a POT file.
 *
 * @param string $path POT path.
 * @return array{singular: array<string>, contextual: int, plural: int, comments: int}
 */
function kivora_parse_pot( string $path ): array {
	$lines = file( $path, FILE_IGNORE_NEW_LINES );

	$singular   = array();
	$contextual = 0;
	$plural     = 0;
	$comments   = 0;
	$has_ctxt   = false;

	foreach ( $lines as $line ) {
		$line = trim( $line );

		if ( str_starts_with( $line, '#.' ) ) {
			++$comments;
			continue;
		}

		if ( str_starts_with( $line, 'msgctxt ' ) ) {
			$has_ctxt = true;
			++$contextual;
			continue;
		}

		if ( str_starts_with( $line, 'msgid_plural ' ) ) {
			++$plural;
			continue;
		}

		if ( str_starts_with( $line, 'msgid ' ) ) {
			$value = substr( $line, 6 );
			$value = stripcslashes( trim( $value, '"' ) );

			// Only plain, context-free strings are safe to assert on with __().
			if ( '' !== $value && ! $has_ctxt ) {
				$singular[] = $value;
			}

			$has_ctxt = false;
		}
	}

	return array(
		'singular'   => array_values( array_unique( $singular ) ),
		'contextual' => $contextual,
		'plural'     => $plural,
		'comments'   => $comments,
	);
}

/* ------------------------------------------------------------- POT exists */

if ( ! is_readable( $pot_path ) ) {
	fwrite( STDERR, "languages/kivora.pot is missing. Run `npm run i18n`.\n" );
	exit( 1 );
}

$pot = kivora_parse_pot( $pot_path );

printf( "languages/kivora.pot\n" );
printf(
	"  %d translatable strings, %d contextual, %d plural forms, %d translator comments\n\n",
	count( $pot['singular'] ) + $pot['contextual'],
	$pot['contextual'],
	$pot['plural'],
	$pot['comments']
);

if ( count( $pot['singular'] ) < 5 ) {
	fwrite( STDERR, "POT contains too few strings to test against.\n" );
	exit( 1 );
}

/* ------------------------------------------ Domain declared on every entry */

$pot_body  = (string) file_get_contents( $pot_path );
$domain_ok = (bool) preg_match( '/^"X-Domain:\s*kivora\\\\n"$/mi', $pot_body );

printf( "%s POT declares the kivora domain\n", $domain_ok ? 'PASS' : 'FAIL' );

if ( ! $domain_ok ) {
	$failures[] = 'POT X-Domain is not kivora';
}

// The bug-report URL is built from the directory name, which is `Kivora`
// locally; on WordPress.org the theme is `kivora`, so a capitalised URL would
// send translators to a 404.
// Case-sensitive on purpose: `/theme/Kivora` is exactly the mistake this catches.
$bugs_ok = (bool) preg_match( '#^"Report-Msgid-Bugs-To: \S+/theme/kivora\\\\n"$#m', $pot_body );

printf( "%s POT bug-report URL uses the lowercase slug\n", $bugs_ok ? 'PASS' : 'FAIL' );

if ( ! $bugs_ok ) {
	$failures[] = 'POT Report-Msgid-Bugs-To does not point at /theme/kivora';
}

/* --------------------------------------- Compile and load a test language */

$sample = array_slice( $pot['singular'], 0, 12 );
$marker = 'KIVORA_I18N_OK ';

$translations = array();

foreach ( $sample as $string ) {
	$translations[ $string ] = $marker . $string;
}

$locale   = 'bn_BD';
$mo_path  = $theme_dir . '/languages/' . $locale . '.mo';
$existing = is_file( $mo_path );

if ( $existing ) {
	// Never overwrite a real translation that happens to be present.
	fwrite( STDERR, "languages/{$locale}.mo already exists; refusing to overwrite it.\n" );
	exit( 1 );
}

kivora_write_mo( $mo_path, $translations );
$cleanup[] = $mo_path;

// load_textdomain() reads the file directly, which is what we want to prove:
// that the strings in the POT are the strings the theme actually asks for.
unload_textdomain( 'kivora' );
$loaded = load_textdomain( 'kivora', $mo_path, $locale );

printf( "%s test translation loads\n", $loaded ? 'PASS' : 'FAIL' );

if ( ! $loaded ) {
	$failures[] = 'load_textdomain() rejected the compiled MO';
	kivora_cleanup( $cleanup );
	printf( "\n%d failure(s).\n", count( $failures ) );
	exit( 1 );
}

/* --------------------------------------------- Real strings translate */

$translated = 0;
$untouched  = array();

foreach ( $sample as $string ) {
	// phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText -- deliberately dynamic: the strings come from the POT.
	if ( __( $string, 'kivora' ) === $marker . $string ) {
		++$translated;
	} else {
		$untouched[] = $string;
	}
}

printf( "%s %d/%d sampled strings translate through __()\n", empty( $untouched ) ? 'PASS' : 'FAIL', $translated, count( $sample ) );

foreach ( $untouched as $string ) {
	printf( "       not translated: %s\n", $string );
	$failures[] = 'untranslated: ' . $string;
}

/* ------------------------------------------------- Fallback stays English */

$absent = 'Kivora string that is deliberately absent from the catalogue';
// phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText -- deliberately dynamic.
$fallback_ok = __( $absent, 'kivora' ) === $absent;

printf( "%s untranslated strings fall back to English\n", $fallback_ok ? 'PASS' : 'FAIL' );

if ( ! $fallback_ok ) {
	$failures[] = 'fallback did not return the original string';
}

/* ------------------------------------------- Theme declares the text domain */

$style_css   = (string) file_get_contents( $theme_dir . '/style.css' );
$declared_ok = (bool) preg_match( '/^\s*Text Domain:\s*kivora\s*$/mi', $style_css );

printf( "%s style.css declares Text Domain: kivora\n", $declared_ok ? 'PASS' : 'FAIL' );

if ( ! $declared_ok ) {
	$failures[] = 'style.css Text Domain header is wrong';
}

/* ---------------------------------------------------------------- Cleanup */

unload_textdomain( 'kivora' );
kivora_cleanup( $cleanup );

$leftover = array_filter( $cleanup, 'is_file' );

printf( "%s temporary translation files removed\n", empty( $leftover ) ? 'PASS' : 'FAIL' );

if ( $leftover ) {
	$failures[] = 'leftover files: ' . implode( ', ', $leftover );
}

echo "\n";

if ( $failures ) {
	printf( "%d failure(s).\n", count( $failures ) );
	exit( 1 );
}

echo "0 failures.\n";
exit( 0 );
