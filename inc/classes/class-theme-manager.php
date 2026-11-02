<?php
/**
 * Central service manager: registers and boots every service class.
 *
 * @package Kivora
 */

namespace Kivora\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manager
 *
 * Central theme manager referenced as Kivora\Theme\Manager, per the
 * Kivora\{Area}\{Name} namespace pattern (02-naming-conventions.md §12).
 */
class Manager {

	/**
	 * Boot the theme: hook into WordPress lifecycle events.
	 */
	public function boot(): void {
		add_action( 'after_setup_theme', array( $this, 'setup' ) );
		add_filter( 'excerpt_length', array( $this, 'excerpt_length' ) );
	}

	/**
	 * Core theme setup (supports, menus).
	 */
	public function setup(): void {
		load_theme_textdomain( 'kivora', KIVORA_THEME_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );

		/*
		 * kivora_site_logo_or_name() calls the_custom_logo(), and style.css
		 * advertises the custom-logo tag — without this support declaration the
		 * Customizer never offers a logo control and the feature is unreachable.
		 * Flexible dimensions so uploads are not silently cropped.
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 60,
				'width'       => 220,
				'flex-height' => true,
				'flex-width'  => true,
				'header-text' => array( 'kivora-site-title' ),
			)
		);
		add_theme_support( 'editor-styles' );

		// editor-styles only opts in; the stylesheet still has to be named,
		// otherwise the editor canvas silently falls back to core defaults.
		add_editor_style( 'assets/css/editor.css' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'align-wide' );

		// Blog/archive post-card thumbnail (04-content-areas/04-blog-system.md §6
		// "register specific image sizes for blog thumbnails").
		add_image_size( 'kivora-post-card', 640, 400, true );

		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'kivora' ),
				'footer'  => __( 'Footer Menu', 'kivora' ),
			)
		);

		/**
		 * Fires after Kivora's core theme setup has run.
		 *
		 * @since 1.0.0
		 */
		do_action( 'kivora/theme/after_setup' );
	}

	/**
	 * Override the default excerpt word count from Theme_Settings
	 * (04-content-areas/04-blog-system.md §7-8).
	 *
	 * Clamped to the Customizer range: values saved before the range
	 * existed (or written straight into the option) still render sanely.
	 *
	 * Admin requests keep core's length: the setting styles the front end,
	 * and the excerpt filter also runs in the admin (list tables, AJAX).
	 *
	 * @param int $length Excerpt length passed by the filter.
	 * @return int
	 */
	public function excerpt_length( $length = 0 ): int {
		if ( is_admin() ) {
			return (int) $length;
		}

		return min( 100, max( 5, (int) \Kivora\Theme_Settings::get( 'blog_excerpt_length' ) ) );
	}
}
