<?php
/**
 * Page builder compatibility (Elementor, Beaver Builder).
 *
 * Loaded by Kivora\Compatibility\Manager only when one of those plugins is
 * active (05-ux-and-quality/12-plugin-compatibility.md §5).
 *
 * A builder-edited page manages its own sections, widths, and background, so
 * the theme steps back rather than imposing a second layout on top: no sidebar
 * column, and a body class so builder content is not boxed by the reading
 * width. The base experience is untouched for every other page (§4).
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kivora_is_page_builder_content' ) ) {
	/**
	 * Whether the queried post was actually built with a page builder.
	 *
	 * Checks the builders' own per-post flags rather than merely whether the
	 * plugin is installed — a site can run Elementor while most of its pages
	 * remain plain block content, and those pages must keep the theme layout.
	 *
	 * @param int|null $post_id Post ID, or null for the queried object.
	 * @return bool
	 */
	function kivora_is_page_builder_content( ?int $post_id = null ): bool {
		$post_id = $post_id ?? get_queried_object_id();

		if ( ! $post_id ) {
			return false;
		}

		// Elementor marks pages it owns with _elementor_edit_mode = 'builder'.
		if ( 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true ) ) {
			return true;
		}

		// Beaver Builder marks published layouts with _fl_builder_enabled.
		if ( get_post_meta( $post_id, '_fl_builder_enabled', true ) ) {
			return true;
		}

		return false;
	}
}

/**
 * Drop the sidebar on builder-edited content.
 */
add_filter(
	'kivora/sidebar/layout',
	static function ( string $layout ): string {
		if ( is_singular() && kivora_is_page_builder_content() ) {
			return 'none';
		}

		return $layout;
	}
);

/**
 * Flag builder-edited content so its sections are not capped at reading width.
 */
add_filter(
	'body_class',
	static function ( array $classes ): array {
		if ( is_singular() && kivora_is_page_builder_content() ) {
			$classes[] = 'kivora-has-page-builder';
		}

		return $classes;
	}
);
