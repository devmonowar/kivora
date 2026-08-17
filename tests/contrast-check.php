<?php
/**
 * WCAG AA contrast check for theme.json and every style variation.
 *
 * Needs no WordPress bootstrap — it reads the JSON palettes directly, so it can
 * run in CI or on a clean checkout.
 *
 * Only pairs the theme actually renders are checked. A palette entry that never
 * appears as text on another entry (secondary is an accent and border colour,
 * never body text) would fail a naive all-pairs sweep for no real reason, and a
 * check that has to be ignored is worse than no check.
 *
 * Usage: php tests/contrast-check.php
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

$theme_dir = dirname( __DIR__ );

/**
 * Foreground/background slug pairs the stylesheets actually produce.
 *
 * Derived from assets/css: `color:` and `background:` declarations that read a
 * --kivora-color-* token. Update this list when a stylesheet introduces a new
 * combination.
 */
const KIVORA_RENDERED_PAIRS = array(
	array( 'foreground', 'background' ),
	array( 'primary', 'background' ),
	array( 'border-muted', 'background' ),
	array( 'success', 'background' ),
	array( 'error', 'background' ),
	array( 'warning', 'background' ),
	array( 'background', 'primary' ),
	array( 'background', 'foreground' ),
);

const KIVORA_AA_RATIO = 4.5;

/**
 * Relative luminance of an sRGB hex colour, per WCAG 2.1.
 *
 * @param string $hex Hex colour, with or without a leading #.
 * @return float
 */
function kivora_luminance( string $hex ): float {
	$hex = ltrim( trim( $hex ), '#' );

	if ( strlen( $hex ) === 3 ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	$channels = array(
		hexdec( substr( $hex, 0, 2 ) ),
		hexdec( substr( $hex, 2, 2 ) ),
		hexdec( substr( $hex, 4, 2 ) ),
	);

	$linear = array();

	foreach ( $channels as $channel ) {
		$value    = $channel / 255;
		$linear[] = $value <= 0.04045 ? $value / 12.92 : pow( ( $value + 0.055 ) / 1.055, 2.4 );
	}

	return 0.2126 * $linear[0] + 0.7152 * $linear[1] + 0.0722 * $linear[2];
}

/**
 * Contrast ratio between two hex colours.
 *
 * @param string $foreground Hex colour.
 * @param string $background Hex colour.
 * @return float
 */
function kivora_contrast( string $foreground, string $background ): float {
	$a = kivora_luminance( $foreground );
	$b = kivora_luminance( $background );

	$lighter = max( $a, $b );
	$darker  = min( $a, $b );

	return ( $lighter + 0.05 ) / ( $darker + 0.05 );
}

/**
 * Extracts a slug => hex map from a theme.json-format file.
 *
 * @param string $path Path to the JSON file.
 * @return array<string, string>
 */
function kivora_read_palette( string $path ): array {
	$data = json_decode( (string) file_get_contents( $path ), true );

	if ( ! is_array( $data ) ) {
		fwrite( STDERR, "Could not parse {$path}\n" );
		exit( 1 );
	}

	$palette = $data['settings']['color']['palette'] ?? array();
	$map     = array();

	foreach ( $palette as $entry ) {
		if ( isset( $entry['slug'], $entry['color'] ) ) {
			$map[ $entry['slug'] ] = $entry['color'];
		}
	}

	return $map;
}

$palettes = array( 'theme' => kivora_read_palette( $theme_dir . '/theme.json' ) );
$base     = $palettes['theme'];

foreach ( glob( $theme_dir . '/styles/*.json' ) as $variation ) {
	$name = basename( $variation, '.json' );

	// A variation may override only some slugs; the rest fall through to
	// theme.json exactly as WordPress resolves them at render time.
	$palettes[ $name ] = array_merge( $base, kivora_read_palette( $variation ) );
}

ksort( $palettes );

$failures = array();

foreach ( $palettes as $name => $palette ) {
	$worst = INF;

	foreach ( KIVORA_RENDERED_PAIRS as $pair ) {
		list( $foreground_slug, $background_slug ) = $pair;

		if ( ! isset( $palette[ $foreground_slug ], $palette[ $background_slug ] ) ) {
			$failures[] = sprintf( '%s: palette is missing %s or %s', $name, $foreground_slug, $background_slug );
			continue;
		}

		$ratio = kivora_contrast( $palette[ $foreground_slug ], $palette[ $background_slug ] );
		$worst = min( $worst, $ratio );

		if ( $ratio < KIVORA_AA_RATIO ) {
			$failures[] = sprintf(
				'%s: %s (%s) on %s (%s) is %.2f:1, below %.1f:1',
				$name,
				$foreground_slug,
				$palette[ $foreground_slug ],
				$background_slug,
				$palette[ $background_slug ],
				$ratio,
				KIVORA_AA_RATIO
			);
		}
	}

	printf(
		"%-16s worst pair %5.2f:1  %s\n",
		$name,
		$worst,
		$worst >= KIVORA_AA_RATIO ? 'all pairs pass AA' : 'FAILS AA'
	);
}

echo "\n";

if ( $failures ) {
	foreach ( $failures as $failure ) {
		printf( "  %s\n", $failure );
	}

	printf( "\n%d contrast failure(s).\n", count( $failures ) );
	exit( 1 );
}

echo "All variations pass WCAG AA on every rendered pair.\n";
exit( 0 );
