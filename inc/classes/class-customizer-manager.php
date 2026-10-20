<?php
/**
 * WordPress Customizer registration: panel, sections, and controls for
 * every setting defined in Kivora\Theme_Settings (03-ui-system/03-theme-settings.md §5).
 *
 * @package Kivora
 */

namespace Kivora\Customizer;

use Kivora\Theme_Settings;
use WP_Customize_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manager
 *
 * Referenced as Kivora\Customizer\Manager, per the Kivora\{Area}\{Name}
 * namespace pattern (02-naming-conventions.md §12).
 */
class Manager {

	/**
	 * Boot: hook Customizer registration into WordPress.
	 */
	public function boot(): void {
		add_action( 'customize_register', array( $this, 'register' ) );
	}

	/**
	 * Register the Kivora panel, its sections, and every setting/control.
	 *
	 * Every setting is stored as a sub-key of the single kivora_theme_settings
	 * option (03-theme-settings.md §3), bound via the
	 * `kivora_theme_settings[key]` bracket-notation setting ID.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 */
	public function register( WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_panel(
			'kivora_options',
			array(
				'title'    => __( 'Kivora Options', 'kivora' ),
				'priority' => 160,
			)
		);

		$this->register_header_section( $wp_customize );
		$this->register_blog_section( $wp_customize );
		$this->register_search_section( $wp_customize );
		$this->register_single_section( $wp_customize );
		$this->register_sidebar_section( $wp_customize );
		$this->register_footer_section( $wp_customize );
	}

	/**
	 * Single Post section: which of the post-footer components render
	 * (04-content-areas/06-single-post-system.md §2, §4-6).
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 */
	private function register_single_section( WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_section(
			'kivora_single',
			array(
				'title' => __( 'Single Post', 'kivora' ),
				'panel' => 'kivora_options',
			)
		);

		$toggles = array(
			'single_show_reading_time'  => array(
				'label'       => __( 'Show Reading Time', 'kivora' ),
				'description' => __( 'Adds an estimated reading time to the post meta.', 'kivora' ),
			),
			'single_show_author_bio'    => array(
				'label'       => __( 'Show Author Bio', 'kivora' ),
				'description' => __( 'Only appears for authors who have filled in their profile biography.', 'kivora' ),
			),
			'single_show_related_posts' => array(
				'label'       => __( 'Show Related Posts', 'kivora' ),
				'description' => __( 'Up to three posts from the same category, topped up by shared tags.', 'kivora' ),
			),
			'single_show_share_links'   => array(
				'label'       => __( 'Show Share Links', 'kivora' ),
				'description' => __( 'Plain links with no third-party scripts or tracking.', 'kivora' ),
			),
			'reading_progress_enabled'  => array(
				'label'       => __( 'Show Reading Progress', 'kivora' ),
				'description' => __( 'A slim gold bar under the header showing how far through the post the reader is.', 'kivora' ),
			),
		);

		foreach ( $toggles as $key => $args ) {
			$this->add_setting(
				$wp_customize,
				$key,
				array(
					'section'           => 'kivora_single',
					'label'             => $args['label'],
					'description'       => $args['description'],
					'type'              => 'checkbox',
					'sanitize_callback' => 'rest_sanitize_boolean',
				)
			);
		}
	}

	/**
	 * Sanitize a select value against its own control choices.
	 *
	 * Calling sanitize_key() alone still saves arbitrary keys; an out-of-list
	 * value would silently fall back somewhere downstream instead of being
	 * rejected at the boundary where it was entered.
	 *
	 * @param string                $input   Raw submitted value.
	 * @param \WP_Customize_Setting $setting Setting being sanitized.
	 * @return string
	 */
	public static function sanitize_select( $input, $setting ): string {
		$input   = sanitize_key( $input );
		$control = $setting->manager->get_control( $setting->id );

		if ( $control instanceof \WP_Customize_Control && is_array( $control->choices ) && array_key_exists( $input, $control->choices ) ) {
			return $input;
		}

		return is_string( $setting->default ) ? $setting->default : '';
	}

	/**
	 * Sanitize the excerpt length into the range the number control offers.
	 *
	 * @param mixed $input Raw submitted value.
	 * @return int
	 */
	public static function sanitize_excerpt_length( $input ): int {
		return min( 100, max( 5, absint( $input ) ) );
	}

	/**
	 * Register a single setting/control pair bound to the settings option.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 * @param string               $key          Setting key (see Theme_Settings::defaults()).
	 * @param array                $control_args wp_customize->add_control() arguments (minus 'settings').
	 */
	private function add_setting( WP_Customize_Manager $wp_customize, string $key, array $control_args ): void {
		$defaults = Theme_Settings::defaults();

		$wp_customize->add_setting(
			"kivora_theme_settings[{$key}]",
			array(
				'type'              => 'option',
				'default'           => $defaults[ $key ] ?? '',
				'sanitize_callback' => $control_args['sanitize_callback'] ?? 'sanitize_text_field',
			)
		);

		unset( $control_args['sanitize_callback'] );

		$wp_customize->add_control(
			"kivora_theme_settings[{$key}]",
			$control_args
		);
	}

	/**
	 * Header section: layout, sticky, transparent
	 * (04-content-areas/01-header-system.md §7-8).
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 */
	private function register_header_section( WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_section(
			'kivora_header',
			array(
				'title' => __( 'Header', 'kivora' ),
				'panel' => 'kivora_options',
			)
		);

		$this->add_setting(
			$wp_customize,
			'header_layout',
			array(
				'section'           => 'kivora_header',
				'label'             => __( 'Header Layout', 'kivora' ),
				'description'       => __( 'Standard keeps everything on one row; Centered puts the logo over a centered menu; Stacked gives the menu its own divided row.', 'kivora' ),
				'type'              => 'select',
				'choices'           => array(
					'standard' => __( 'Standard (Logo Left, Menu Right)', 'kivora' ),
					'centered' => __( 'Centered', 'kivora' ),
					'stacked'  => __( 'Stacked', 'kivora' ),
				),
				'sanitize_callback' => array( __CLASS__, 'sanitize_select' ),
			)
		);

		$this->add_setting(
			$wp_customize,
			'header_sticky',
			array(
				'section'           => 'kivora_header',
				'label'             => __( 'Sticky Header', 'kivora' ),
				'type'              => 'checkbox',
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);

		$this->add_setting(
			$wp_customize,
			'header_transparent',
			array(
				'section'           => 'kivora_header',
				'label'             => __( 'Transparent Header', 'kivora' ),
				'description'       => __( 'Overlays the header on top of the content below it, e.g. a hero image; text/icon colors flip for legibility.', 'kivora' ),
				'type'              => 'checkbox',
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);

		$this->add_setting(
			$wp_customize,
			'announcement_enabled',
			array(
				'section'           => 'kivora_header',
				'label'             => __( 'Show Announcement Bar', 'kivora' ),
				'description'       => __( 'A one-line notice above the header. While it shows, the transparent header stands down.', 'kivora' ),
				'type'              => 'checkbox',
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);

		$this->add_setting(
			$wp_customize,
			'announcement_text',
			array(
				'section'           => 'kivora_header',
				'label'             => __( 'Announcement Text', 'kivora' ),
				'type'              => 'text',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$this->add_setting(
			$wp_customize,
			'announcement_link',
			array(
				'section'           => 'kivora_header',
				'label'             => __( 'Announcement Link', 'kivora' ),
				'description'       => __( 'Optional: the whole notice links here.', 'kivora' ),
				'type'              => 'url',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
	}

	/**
	 * Blog section: excerpt and meta toggles
	 * (04-content-areas/04-blog-system.md §7-8).
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 */
	private function register_blog_section( WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_section(
			'kivora_blog',
			array(
				'title' => __( 'Blog', 'kivora' ),
				'panel' => 'kivora_options',
			)
		);

		$this->add_setting(
			$wp_customize,
			'blog_layout',
			array(
				'section'           => 'kivora_blog',
				'label'             => __( 'Blog Layout', 'kivora' ),
				'description'       => __( 'Grid shows three cards per row; List shows one full-width row per post with the image on the left.', 'kivora' ),
				'type'              => 'select',
				'choices'           => array(
					'grid' => __( 'Grid', 'kivora' ),
					'list' => __( 'List', 'kivora' ),
				),
				'sanitize_callback' => array( __CLASS__, 'sanitize_select' ),
			)
		);

		$this->add_setting(
			$wp_customize,
			'blog_pagination_type',
			array(
				'section'           => 'kivora_blog',
				'label'             => __( 'Pagination Style', 'kivora' ),
				'description'       => __( 'Numbered page links, or a simple older/newer pair.', 'kivora' ),
				'type'              => 'select',
				'choices'           => array(
					'numbered' => __( 'Numbered', 'kivora' ),
					'simple'   => __( 'Older / Newer', 'kivora' ),
				),
				'sanitize_callback' => array( __CLASS__, 'sanitize_select' ),
			)
		);

		$this->add_setting(
			$wp_customize,
			'blog_show_excerpt',
			array(
				'section'           => 'kivora_blog',
				'label'             => __( 'Show Excerpt', 'kivora' ),
				'type'              => 'checkbox',
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);

		$this->add_setting(
			$wp_customize,
			'blog_excerpt_length',
			array(
				'section'           => 'kivora_blog',
				'label'             => __( 'Excerpt Length (words)', 'kivora' ),
				'type'              => 'number',
				'input_attrs'       => array(
					'min' => 5,
					'max' => 100,
				),
				'sanitize_callback' => array( __CLASS__, 'sanitize_excerpt_length' ),
			)
		);

		$this->add_setting(
			$wp_customize,
			'blog_show_meta',
			array(
				'section'           => 'kivora_blog',
				'label'             => __( 'Show Post Meta (date, author)', 'kivora' ),
				'type'              => 'checkbox',
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);

		$this->add_setting(
			$wp_customize,
			'breadcrumbs_enabled',
			array(
				'section'           => 'kivora_blog',
				'label'             => __( 'Show Breadcrumbs', 'kivora' ),
				'description'       => __( 'A Home-link trail above titles on posts, pages, and archives, with matching structured data.', 'kivora' ),
				'type'              => 'checkbox',
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
	}

	/**
	 * Search section: trigger style and live search
	 * (04-content-areas/08-search-system.md §7).
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 */
	private function register_search_section( WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_section(
			'kivora_search',
			array(
				'title' => __( 'Search', 'kivora' ),
				'panel' => 'kivora_options',
			)
		);

		$this->add_setting(
			$wp_customize,
			'search_trigger_style',
			array(
				'section'           => 'kivora_search',
				'label'             => __( 'Search Trigger Style', 'kivora' ),
				'description'       => __( 'Only "Modal" is implemented in v1.', 'kivora' ),
				'type'              => 'select',
				'choices'           => array(
					'modal'  => __( 'Modal', 'kivora' ),
					'inline' => __( 'Inline', 'kivora' ),
				),
				'sanitize_callback' => array( __CLASS__, 'sanitize_select' ),
			)
		);

		$this->add_setting(
			$wp_customize,
			'live_search_enabled',
			array(
				'section'           => 'kivora_search',
				'label'             => __( 'Enable Live Search (Ajax)', 'kivora' ),
				'description'       => __( 'Shows matching posts in the search modal as you type, via a REST endpoint.', 'kivora' ),
				'type'              => 'checkbox',
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
	}

	/**
	 * Sidebar section: layout, singular override, sticky, and the global
	 * widget-title toggle (04-content-areas/10-sidebar-system.md §7,
	 * 04-content-areas/11-widget-system.md §8).
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 */
	private function register_sidebar_section( WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_section(
			'kivora_sidebar',
			array(
				'title' => __( 'Sidebar & Widgets', 'kivora' ),
				'panel' => 'kivora_options',
			)
		);

		$this->add_setting(
			$wp_customize,
			'sidebar_layout',
			array(
				'section'           => 'kivora_sidebar',
				'label'             => __( 'Sidebar Layout', 'kivora' ),
				'description'       => __( 'Where the Main Sidebar appears on posts, archives, and search results.', 'kivora' ),
				'type'              => 'select',
				'choices'           => array(
					'right' => __( 'Right', 'kivora' ),
					'left'  => __( 'Left', 'kivora' ),
					'none'  => __( 'No Sidebar', 'kivora' ),
				),
				'sanitize_callback' => array( __CLASS__, 'sanitize_select' ),
			)
		);

		$this->add_setting(
			$wp_customize,
			'sidebar_layout_singular',
			array(
				'section'           => 'kivora_sidebar',
				'label'             => __( 'Sidebar Layout on Single Posts & Pages', 'kivora' ),
				'type'              => 'select',
				'choices'           => array(
					'inherit' => __( 'Same as above', 'kivora' ),
					'right'   => __( 'Right', 'kivora' ),
					'left'    => __( 'Left', 'kivora' ),
					'none'    => __( 'No Sidebar', 'kivora' ),
				),
				'sanitize_callback' => array( __CLASS__, 'sanitize_select' ),
			)
		);

		$this->add_setting(
			$wp_customize,
			'sidebar_sticky',
			array(
				'section'           => 'kivora_sidebar',
				'label'             => __( 'Sticky Sidebar', 'kivora' ),
				'description'       => __( 'Keeps the sidebar in view while the content scrolls, on screens wide enough to show both columns.', 'kivora' ),
				'type'              => 'checkbox',
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);

		$this->add_setting(
			$wp_customize,
			'widget_title_visibility',
			array(
				'section'           => 'kivora_sidebar',
				'label'             => __( 'Show Widget Titles', 'kivora' ),
				'description'       => __( 'When off, widget titles are hidden visually but stay available to screen readers.', 'kivora' ),
				'type'              => 'checkbox',
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
	}

	/**
	 * Footer section: copyright text (04-content-areas/02-footer-system.md §4).
	 *
	 * The footer column count is deliberately not a setting — the grid follows
	 * how many footer widget areas the user fills (§8 "Do not force a specific
	 * number of columns").
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 */
	private function register_footer_section( WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_section(
			'kivora_footer',
			array(
				'title' => __( 'Footer', 'kivora' ),
				'panel' => 'kivora_options',
			)
		);

		$this->add_setting(
			$wp_customize,
			'footer_copyright_text',
			array(
				'section'           => 'kivora_footer',
				'label'             => __( 'Copyright Text', 'kivora' ),
				'description'       => __( 'Leave empty for the default. {year} is replaced with the current year and {site_name} with your site title.', 'kivora' ),
				'type'              => 'text',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
	}
}
