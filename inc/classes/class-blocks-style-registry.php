<?php
/**
 * Custom block styles for core blocks
 * (03-ui-system/01-blocks-and-patterns.md §5).
 *
 * @package Kivora
 */

namespace Kivora\Blocks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * StyleRegistry
 *
 * Referenced as Kivora\Blocks\StyleRegistry, per the Kivora\{Area}\{Name}
 * namespace pattern (02-naming-conventions.md §12).
 */
class StyleRegistry {

	/**
	 * Boot: register block styles once blocks are available.
	 */
	public function boot(): void {
		add_action( 'init', array( $this, 'register_styles' ) );
	}

	/**
	 * Register the theme's core-block style variations and their CSS.
	 *
	 * Note that wp_enqueue_block_style() prints the rules only on pages where
	 * the block is actually rendered, which is the per-block form of the conditional
	 * loading rule in 04-css-architecture.md §5 — a separate stylesheet in
	 * assets/css/components/ would have to be enqueued on every page instead.
	 */
	public function register_styles(): void {
		register_block_style(
			'core/list',
			array(
				'name'  => 'kivora-plain',
				'label' => __( 'Plain', 'kivora' ),
			)
		);

		wp_enqueue_block_style(
			'core/list',
			array(
				'handle' => 'kivora-list-plain',
				'src'    => KIVORA_THEME_URI . '/assets/css/blocks/list-plain.css',
				'ver'    => KIVORA_VERSION,
				'path'   => KIVORA_THEME_DIR . '/assets/css/blocks/list-plain.css',
			)
		);

		register_block_style(
			'core/group',
			array(
				'name'  => 'kivora-card',
				'label' => __( 'Card', 'kivora' ),
			)
		);

		wp_enqueue_block_style(
			'core/group',
			array(
				'handle' => 'kivora-group-card',
				'src'    => KIVORA_THEME_URI . '/assets/css/blocks/group-card.css',
				'ver'    => KIVORA_VERSION,
				'path'   => KIVORA_THEME_DIR . '/assets/css/blocks/group-card.css',
			)
		);

		// The hero slider is built from core covers, so its CSS rides on
		// that block and prints only where a cover renders. Every rule is
		// scoped to .kivora-hero-slider, leaving other covers untouched.
		wp_enqueue_block_style(
			'core/cover',
			array(
				'handle' => 'kivora-cover-hero-slider',
				'src'    => KIVORA_THEME_URI . '/assets/css/blocks/cover-hero-slider.css',
				'ver'    => KIVORA_VERSION,
				'path'   => KIVORA_THEME_DIR . '/assets/css/blocks/cover-hero-slider.css',
			)
		);

		// Latest Posts grids get card-grade titles; plain lists (sidebar,
		// footer) keep core's quiet look.
		wp_enqueue_block_style(
			'core/latest-posts',
			array(
				'handle' => 'kivora-latest-posts',
				'src'    => KIVORA_THEME_URI . '/assets/css/blocks/latest-posts.css',
				'ver'    => KIVORA_VERSION,
				'path'   => KIVORA_THEME_DIR . '/assets/css/blocks/latest-posts.css',
			)
		);
	}
}
