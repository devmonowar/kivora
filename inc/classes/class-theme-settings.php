<?php
/**
 * Centralized theme settings storage: single serialized option, in-memory
 * cache, and safe defaults (03-ui-system/03-theme-settings.md §2-4).
 *
 * @package Kivora
 */

namespace Kivora;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme_Settings
 *
 * Named to match the exact class referenced in
 * 03-ui-system/03-theme-settings.md §3 ("Theme_Settings::get('setting_name')"),
 * flat under the Kivora\ root namespace.
 */
class Theme_Settings {

	/**
	 * In-memory cache of the merged (defaults + saved) settings array.
	 *
	 * @var array<string, mixed>|null
	 */
	private static ?array $cache = null;

	/**
	 * Option key: a single serialized array (03-theme-settings.md §3).
	 *
	 * @var string
	 */
	private const OPTION_KEY = 'kivora_theme_settings';

	/**
	 * Boot: keep the request cache honest.
	 *
	 * The cache exists so a page render does not re-read the option for every
	 * setting, but it is only safe while nothing changes underneath it. Two
	 * things do: the Customizer preview installs its own option filters at
	 * customize_preview_init, long after the theme has loaded, and an import or
	 * a save writes the option mid-request. Either one leaves a primed cache
	 * answering with values that are no longer true.
	 */
	public function boot(): void {
		add_action( 'customize_preview_init', array( __CLASS__, 'flush' ) );
		add_action( 'add_option_' . self::OPTION_KEY, array( __CLASS__, 'flush' ) );
		add_action( 'update_option_' . self::OPTION_KEY, array( __CLASS__, 'flush' ) );
	}

	/**
	 * Drop the cached settings so the next read goes back to the option.
	 */
	public static function flush(): void {
		self::$cache = null;
	}

	/**
	 * Retrieve a single setting, falling back to its default when unset.
	 *
	 * The theme remains functional and visually correct with no saved
	 * settings at all (03-theme-settings.md §4).
	 *
	 * @param string $key Setting key (snake_case, no kivora_ prefix; see §6).
	 * @return mixed
	 */
	public static function get( string $key ): mixed {
		if ( null === self::$cache ) {
			$saved       = get_option( self::OPTION_KEY, array() );
			self::$cache = array_merge( self::defaults(), is_array( $saved ) ? $saved : array() );
		}

		return self::$cache[ $key ] ?? null;
	}

	/**
	 * Default values for every registered setting.
	 *
	 * @return array<string, mixed>
	 */
	public static function defaults(): array {
		return array(
			// Header (04-content-areas/01-header-system.md §8).
			'header_layout'             => 'standard',
			'header_sticky'             => false,
			'header_transparent'        => false,
			'announcement_enabled'      => false,
			'announcement_text'         => '',
			'announcement_link'         => '',
			// Navigation (04-content-areas/03-navigation.md §5).
			'breadcrumbs_enabled'       => true,
			// Single post extras (04-content-areas/06-single-post-system.md §7).
			'reading_progress_enabled'  => true,
			// Search (04-content-areas/08-search-system.md §7).
			'search_trigger_style'      => 'modal',
			'live_search_enabled'       => false,
			// Blog (04-content-areas/04-blog-system.md §8).
			'blog_layout'               => 'grid',
			'blog_pagination_type'      => 'numbered',
			'blog_show_excerpt'         => true,
			'blog_excerpt_length'       => 30,
			'blog_show_meta'            => true,
			// Single post (04-content-areas/06-single-post-system.md §2, §4-6).
			'single_show_reading_time'  => true,
			'single_show_author_bio'    => true,
			'single_show_related_posts' => true,
			'single_show_share_links'   => true,
			// Sidebar (04-content-areas/10-sidebar-system.md §7).
			'sidebar_layout'            => 'right',
			'sidebar_layout_singular'   => 'inherit',
			'sidebar_sticky'            => false,
			// Widgets (04-content-areas/11-widget-system.md §8).
			'widget_title_visibility'   => true,
			// Footer (04-content-areas/02-footer-system.md §4).
			// Empty means "use the translated default string" so the default
			// follows the site language instead of being frozen at install.
			'footer_copyright_text'     => '',
		);
	}
}
