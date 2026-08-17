<?php
/**
 * Block pattern categories.
 *
 * The patterns themselves live in patterns/ and are picked up automatically by
 * WordPress from their file headers (05-ux-and-quality/01-block-patterns.md §3);
 * only the categories they are filed under need registering, so their labels
 * read properly in the inserter.
 *
 * @package Kivora
 */

namespace Kivora\Blocks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * PatternRegistry
 *
 * Referenced as Kivora\Blocks\PatternRegistry, the exact class named in
 * 02-development/02-naming-conventions.md §2.
 */
class PatternRegistry {

	/**
	 * Boot: register categories before WordPress registers theme patterns.
	 *
	 * Core hooks _register_theme_block_patterns() to `init` at the default
	 * priority, so this runs at 9 to guarantee the categories already exist
	 * when the patterns referencing them are read.
	 */
	public function boot(): void {
		add_action( 'init', array( $this, 'register_categories' ), 9 );
	}

	/**
	 * Register the six pattern categories from
	 * 05-ux-and-quality/01-block-patterns.md §2.
	 */
	public function register_categories(): void {
		$categories = array(
			'kivora-header'  => __( 'Kivora: Headers', 'kivora' ),
			'kivora-hero'    => __( 'Kivora: Hero Sections', 'kivora' ),
			'kivora-content' => __( 'Kivora: Content', 'kivora' ),
			'kivora-cta'     => __( 'Kivora: Call to Action', 'kivora' ),
			'kivora-footer'  => __( 'Kivora: Footers', 'kivora' ),
			'kivora-pages'   => __( 'Kivora: Full Pages', 'kivora' ),
		);

		foreach ( $categories as $slug => $label ) {
			register_block_pattern_category( $slug, array( 'label' => $label ) );
		}
	}
}
