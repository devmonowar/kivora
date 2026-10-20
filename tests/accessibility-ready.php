<?php
/**
 * Accessibility-ready check: the evidence a reviewer looks for, verified.
 *
 * The `accessibility-ready` tag is a promise made in style.css, and the review
 * for it is done by a person reading the code and the statement. These are the
 * claims that can be proved without a browser: the statement exists and fills
 * in every field, the class it names is really styled, the skip link is really
 * first and really lands on a focusable target, nothing carries a positive
 * tabindex, no link opens a new tab without saying so, and the slider's
 * autoplay really has a way to stop it.
 *
 * Behaviour that needs a browser — focus order, focus traps, zoom reflow — is
 * covered by tests/visual/keyboard-check.js and a11y-check.js, which need
 * Playwright and therefore do not run here.
 *
 * Usage: php tests/accessibility-ready.php
 *
 * @package Kivora
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

$theme_dir = dirname( __DIR__ );

$failures = array();

/**
 * Records a result and prints it.
 *
 * @param bool   $ok      Whether the check passed.
 * @param string $message Description of the check.
 * @param string $detail  Optional extra line printed on failure.
 */
function kivora_assert( bool $ok, string $message, string $detail = '' ): void {
	global $failures;

	printf( "%s %s\n", $ok ? 'PASS' : 'FAIL', $message );

	if ( ! $ok ) {
		$failures[] = $message;

		if ( '' !== $detail ) {
			printf( "       %s\n", $detail );
		}
	}
}

/**
 * Every PHP file that can output markup, relative to the theme root.
 *
 * Recursive on purpose: the first version used glob() with a `**` pattern,
 * which PHP does not expand, so the whole template-parts tree was skipped and
 * the new-tab check passed over nothing.
 *
 * @param string $theme_dir Theme root.
 * @return array<string, string> relative path => absolute path.
 */
function kivora_markup_files( string $theme_dir ): array {
	$files      = array();
	$directories = array( '', 'templates', 'template-parts', 'inc', 'patterns' );
	$skipped    = array( 'node_modules', 'vendor', 'docs', 'tests', 'bin', 'assets', 'languages' );

	foreach ( $directories as $directory ) {
		$root = '' === $directory ? $theme_dir : $theme_dir . '/' . $directory;

		if ( ! is_dir( $root ) ) {
			continue;
		}

		$iterator = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS )
		);

		foreach ( $iterator as $file ) {
			if ( 'php' !== strtolower( $file->getExtension() ) ) {
				continue;
			}

			$relative = str_replace( '\\', '/', substr( $file->getPathname(), strlen( $theme_dir ) + 1 ) );

			if ( array_filter( $skipped, static fn( $skip ) => str_starts_with( $relative, $skip . '/' ) ) ) {
				continue;
			}

			$files[ $relative ] = $file->getPathname();
		}
	}

	ksort( $files );

	return $files;
}

echo "Accessibility-ready — static evidence\n\n";

/* ============================================ 1. The accessibility statement */

$statement_path = $theme_dir . '/accessibility.txt';
$statement      = is_readable( $statement_path ) ? (string) file_get_contents( $statement_path ) : '';

kivora_assert( '' !== $statement, 'accessibility.txt exists', 'The guidelines require the file; without it the tag cannot be reviewed.' );

$required_sections = array(
	'=== Accessibility Statement ===',
	'== Quick Information ==',
	'== Testing Tools and Methodology ==',
	'== Screen Reader Text Class ==',
	'== Accessibility Features ==',
	'== Accessibility Help Contact ==',
	'== Where to Report Issues ==',
);

$missing_sections = array();

foreach ( $required_sections as $section ) {
	if ( ! str_contains( $statement, $section ) ) {
		$missing_sections[] = $section;
	}
}

kivora_assert( empty( $missing_sections ), 'accessibility.txt has every required section', implode( ', ', $missing_sections ) );

$required_fields = array(
	'Accessibility audit completed',
	'Most recent audit date',
	'Tested to standard and conformance level',
	'Audited by',
);

$empty_fields = array();

foreach ( $required_fields as $field ) {
	if ( ! preg_match( '/^' . preg_quote( $field, '/' ) . ':\s*(\S.*)$/mi', $statement, $match ) ) {
		$empty_fields[] = $field;
	}
}

kivora_assert( empty( $empty_fields ), 'accessibility.txt fills in the audit details', implode( ', ', $empty_fields ) );

kivora_assert(
	(bool) preg_match( '/^Accessibility audit completed:\s*Yes$/mi', $statement ),
	'accessibility.txt states the audit was completed'
);

kivora_assert(
	(bool) preg_match( '/== Accessibility Help Contact ==\s*\n(.*?)(?=\n==|\z)/s', $statement, $match )
		&& (bool) preg_match( '#https?://\S+#', $match[1] ),
	'accessibility.txt gives a help contact URL'
);

/* ================================================= 2. Screen reader utility */

if ( preg_match( '/== Screen Reader Text Class ==\s*\n+\s*`?(\.[a-z0-9_-]+)`?/i', $statement, $match ) ) {
	$screen_reader_class = $match[1];
} else {
	$screen_reader_class = '';
}

kivora_assert( '' !== $screen_reader_class, 'accessibility.txt names the screen-reader class', 'Expected a class such as `.kivora-sr-only` under that heading.' );

if ( '' !== $screen_reader_class ) {
	$global_css = (string) file_get_contents( $theme_dir . '/assets/css/global.css' );

	// The rule that hides the class, from its selector to the closing brace.
	$rule = '';

	if ( preg_match( '/' . preg_quote( $screen_reader_class, '/' ) . '[^{]*\{([^}]*)\}/', $global_css, $match ) ) {
		$rule = $match[1];
	}

	kivora_assert( '' !== $rule, sprintf( 'global.css styles the declared class (%s)', $screen_reader_class ) );

	foreach ( array( 'position: absolute', 'clip-path', 'width: 1px', 'white-space: nowrap' ) as $declaration ) {
		kivora_assert(
			str_contains( $rule, $declaration ),
			sprintf( '%s rule contains "%s"', $screen_reader_class, $declaration )
		);
	}
}

/* ============================================================ 3. Skip link */

$header = (string) file_get_contents( $theme_dir . '/header.php' );

kivora_assert(
	(bool) preg_match( '/<a class="kivora-skip-link" href="#kivora-content">/i', $header ),
	'header.php prints a skip link pointing at #kivora-content'
);

// First focusable: the anchor the reader reaches first must be the skip link.
preg_match( '/<(a|button|input|select|textarea)\b[^>]*>/i', $header, $first_focusable, PREG_OFFSET_CAPTURE );

kivora_assert(
	! empty( $first_focusable ) && str_contains( $first_focusable[0][0], 'kivora-skip-link' ),
	'the skip link is the first focusable element in header.php',
	$first_focusable[0][0] ?? 'no focusable element found'
);

/* ============================================= 4. Focusable skip-link target */

$main_templates = array(
	'404.php',
	'archive.php',
	'front-page.php',
	'index.php',
	'page.php',
	'search.php',
	'single.php',
	'templates/full-width.php',
	'templates/full-width-stretched.php',
	'templates/landing-page.php',
);

$bad_targets = array();
$no_target   = array();

foreach ( $main_templates as $relative ) {
	$path = $theme_dir . '/' . $relative;

	if ( ! is_readable( $path ) ) {
		$no_target[] = $relative . ' (missing)';
		continue;
	}

	$contents = (string) file_get_contents( $path );

	if ( ! preg_match( '/<main\b[^>]*\bid="kivora-content"[^>]*>/i', $contents, $match ) ) {
		$no_target[] = $relative;
		continue;
	}

	if ( ! preg_match( '/\btabindex="-1"/i', $match[0] ) ) {
		$bad_targets[] = $relative;
	}
}

kivora_assert( empty( $no_target ), sprintf( 'all %d templates print <main id="kivora-content">', count( $main_templates ) ), implode( ', ', $no_target ) );
kivora_assert( empty( $bad_targets ), 'every skip-link target carries tabindex="-1" so focus moves, not just the scroll', implode( ', ', $bad_targets ) );

/* ============================================== 5. No positive tabindex */

$markup_files  = kivora_markup_files( $theme_dir );
$positive_hits = array();

foreach ( $markup_files as $relative => $path ) {
	$contents = (string) file_get_contents( $path );

	if ( preg_match( '/\btabindex\s*=\s*["\']?[1-9]/i', $contents ) ) {
		$positive_hits[] = $relative;
	}
}

kivora_assert( empty( $positive_hits ), 'no file uses a positive tabindex', implode( ', ', $positive_hits ) );

/* ==================================== 6. Every new-tab link says so */

$new_tab_problems = array();
$new_tab_links    = 0;

foreach ( $markup_files as $relative => $path ) {
	$contents = (string) file_get_contents( $path );

	if ( ! preg_match_all( '/\btarget\s*=\s*["\']_blank["\']/i', $contents, $targets, PREG_OFFSET_CAPTURE ) ) {
		continue;
	}

	foreach ( $targets[0] as $target ) {
		$offset = $target[1];

		// Walking outwards from the attribute rather than matching the anchor
		// in one regex: the opening tag contains inline PHP, and a `[^>]*`
		// stops at the PHP closing tag's `>`, cutting the attribute off the
		// tag it belongs to.
		$open = strrpos( substr( $contents, 0, $offset ), '<a' );

		if ( false === $open ) {
			continue;
		}

		$close  = strpos( $contents, '</a>', $offset );
		$anchor = false === $close ? substr( $contents, $open ) : substr( $contents, $open, $close - $open + 4 );

		++$new_tab_links;

		$announces = str_contains( $anchor, 'kivora-sr-only' )
			|| str_contains( $anchor, 'screen-reader-text' )
			|| (bool) preg_match( '/\baria-label\s*=\s*["\'][^"\']*new\s+(tab|window)/i', $anchor );

		if ( ! $announces ) {
			$new_tab_problems[] = $relative;
		}
	}
}

kivora_assert(
	0 === count( $new_tab_problems ),
	sprintf( 'all %d new-tab links announce the change of context', $new_tab_links ),
	implode( ', ', array_unique( $new_tab_problems ) )
);

kivora_assert( $new_tab_links > 0, 'the share links were actually found (the check is not vacuous)' );

/* =========================================== 7. Autoplay can be stopped */

$slider_js = (string) file_get_contents( $theme_dir . '/assets/js/modules/hero-slider.js' );

kivora_assert(
	str_contains( $slider_js, 'prefers-reduced-motion' ),
	'hero slider honours prefers-reduced-motion'
);

kivora_assert(
	str_contains( $slider_js, 'kivora-hero-slider__pause' ),
	'hero slider renders a pause control for its autoplay'
);

kivora_assert(
	(bool) preg_match( '/pauseLabel/', $slider_js ) && (bool) preg_match( '/playLabel/', $slider_js ),
	'the pause control rewrites its accessible name when the state flips'
);

$slider_css = (string) file_get_contents( $theme_dir . '/assets/css/blocks/cover-hero-slider.css' );

kivora_assert(
	str_contains( $slider_css, '.kivora-hero-slider__pause' ),
	'the pause control is styled'
);

$assets_manager = (string) file_get_contents( $theme_dir . '/inc/classes/class-assets-manager.php' );

kivora_assert(
	str_contains( $assets_manager, "'pauseLabel'" ) || str_contains( $assets_manager, '"pauseLabel"' ),
	'the pause labels are translatable strings passed to the script'
);

/* ============================== 8. Hover content is reachable by keyboard */

$header_css = (string) file_get_contents( $theme_dir . '/assets/css/components/header.css' );

kivora_assert(
	str_contains( $header_css, ':focus-within' ),
	'dropdowns open on keyboard focus, not hover alone'
);

$menu_js = (string) file_get_contents( $theme_dir . '/assets/js/modules/mobile-menu.js' );

kivora_assert(
	str_contains( $menu_js, "'Escape'" ),
	'Escape closes an open menu or submenu'
);

echo "\n";

if ( $failures ) {
	printf( "%d failure(s).\n", count( $failures ) );
	exit( 1 );
}

echo "0 failures.\n";
exit( 0 );
