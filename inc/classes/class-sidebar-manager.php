<?php
/**
 * Sidebar and content widget areas: registration plus the layout resolver
 * used by the content templates (04-content-areas/10-sidebar-system.md §2-3,
 * 04-content-areas/11-widget-system.md §4).
 *
 * @package Kivora
 */

namespace Kivora\Sidebar;

use Kivora\Theme_Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manager
 *
 * Referenced as Kivora\Sidebar\Manager, per the Kivora\{Area}\{Name}
 * namespace pattern (02-naming-conventions.md §12). The spec names this file
 * class-sidebar-manager.php (10-sidebar-system.md §2), which is what the
 * autoloader resolves this namespace to.
 */
class Manager {

	/**
	 * The layout values the theme understands (10-sidebar-system.md §3).
	 *
	 * @var string[]
	 */
	public const LAYOUTS = array( 'left', 'right', 'none' );

	/**
	 * Boot: register widget areas on widgets_init.
	 */
	public function boot(): void {
		add_action( 'widgets_init', array( $this, 'register_widget_areas' ) );
		add_filter( 'widget_tag_cloud_args', array( $this, 'tag_cloud_args' ) );
	}

	/**
	 * Keep the tag cloud legible: core sizes tags from 8pt to 22pt by count,
	 * so two posts sharing a tag makes it shout beside whispering siblings.
	 * A narrow rem range keeps the count signal without the shouting.
	 *
	 * @param array<string, mixed> $args Widget tag cloud arguments.
	 * @return array<string, mixed>
	 */
	public function tag_cloud_args( array $args ): array {
		$args['smallest'] = 0.8;
		$args['largest']  = 1.05;
		$args['unit']     = 'rem';

		return $args;
	}

	/**
	 * Register the main sidebar and the optional content widget areas
	 * (11-widget-system.md §4).
	 *
	 * `before-content` and `after-content` are always registered rather than
	 * gated on a setting: they hold no markup until a user drops a widget in,
	 * so an empty area costs nothing on the front end, and hiding the drop
	 * target would make them undiscoverable in the widget editor.
	 */
	public function register_widget_areas(): void {
		register_sidebar(
			array(
				'name'        => __( 'Main Sidebar', 'kivora' ),
				'id'          => 'main-sidebar',
				'description' => __( 'Appears beside the content on posts, archives, and search results.', 'kivora' ),
			) + self::widget_args()
		);

		register_sidebar(
			array(
				'name'        => __( 'Before Content', 'kivora' ),
				'id'          => 'before-content',
				'description' => __( 'Renders above the content area — useful for notices or announcements.', 'kivora' ),
			) + self::widget_args()
		);

		register_sidebar(
			array(
				'name'        => __( 'After Content', 'kivora' ),
				'id'          => 'after-content',
				'description' => __( 'Renders below the content area.', 'kivora' ),
			) + self::widget_args()
		);
	}

	/**
	 * Shared widget wrapper markup for every registered area.
	 *
	 * Widgets are wrapped in <section class="widget kivora-widget"> per
	 * 10-sidebar-system.md §4; the core `widget` class is kept so classic
	 * and third-party widget styles keep working (11-widget-system.md §2).
	 * A section without a name is not a landmark, so the sidebar stays one
	 * complementary region instead of gaining one per widget. When widget
	 * titles are hidden globally the heading is still emitted, only visually
	 * hidden (11-widget-system.md §6).
	 *
	 * @return array<string, string>
	 */
	public static function widget_args(): array {
		$title_class = Theme_Settings::get( 'widget_title_visibility' )
			? 'kivora-widget__title'
			: 'kivora-widget__title kivora-sr-only';

		return array(
			'before_widget' => '<section id="%1$s" class="widget kivora-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="' . esc_attr( $title_class ) . '">',
			'after_title'   => '</h2>',
		);
	}

	/**
	 * Resolve the sidebar layout for the current request.
	 *
	 * Singular views may override the global layout; `inherit` (the default)
	 * means "use the global value" (10-sidebar-system.md §7).
	 *
	 * @return string One of self::LAYOUTS.
	 */
	public static function get_layout(): string {
		$layout = (string) Theme_Settings::get( 'sidebar_layout' );

		if ( is_singular() ) {
			$singular = (string) Theme_Settings::get( 'sidebar_layout_singular' );

			if ( in_array( $singular, self::LAYOUTS, true ) ) {
				$layout = $singular;
			}
		}

		/**
		 * Filters the resolved sidebar layout, so a child theme or plugin can
		 * vary it by post type or category (10-sidebar-system.md §3).
		 *
		 * @since 1.0.0
		 *
		 * @param string $layout One of 'left', 'right', 'none'.
		 */
		$layout = (string) apply_filters( 'kivora/sidebar/layout', $layout );

		return in_array( $layout, self::LAYOUTS, true ) ? $layout : 'right';
	}

	/**
	 * Whether the main sidebar should render on the current request: the
	 * layout allows it and the user has actually placed widgets in it.
	 */
	public static function is_active(): bool {
		return 'none' !== self::get_layout() && is_active_sidebar( 'main-sidebar' );
	}
}
