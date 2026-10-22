<?php
/**
 * Frontend asset registration and conditional enqueueing.
 *
 * @package Kivora
 */

namespace Kivora\Assets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manager
 *
 * Referenced as Kivora\Assets\Manager, per the Kivora\{Area}\{Name}
 * namespace pattern (02-naming-conventions.md §12).
 */
class Manager {

	/**
	 * Boot: hook asset registration into WordPress.
	 */
	public function boot(): void {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_global_assets' ) );
		add_action( 'wp_head', array( $this, 'print_js_detection' ), 0 );
		add_action( 'wp_footer', array( $this, 'print_slider_config' ) );
		add_action( 'wp_footer', array( $this, 'print_ui_config' ) );
	}

	/**
	 * Swap the <html> no-js class for js, before anything renders.
	 *
	 * Printed through wp_head rather than written into header.php so a child
	 * theme or plugin can remove it with remove_action(); the WordPress.org
	 * review flags literal <script> tags in template files for exactly that
	 * reason. It must stay inline and un-deferred — the class has to be correct
	 * before the first paint, so an external file would flash the no-js state.
	 *
	 * Having JavaScript is not the same as having the theme's script: if
	 * main.js or one of its modules fails to load or parse, the module graph
	 * never runs, and the .js styles would keep the mobile menu hidden behind
	 * a toggle that does nothing. Module scripts run before the load event,
	 * so if main.js has not marked the page by then, the page falls back to
	 * the no-js styles, where the menu is a plain, reachable list.
	 */
	public function print_js_detection(): void {
		wp_print_inline_script_tag(
			"document.documentElement.classList.replace( 'no-js', 'js' );"
			. "window.addEventListener( 'load', function () {"
			. ' var root = document.documentElement;'
			. " if ( ! root.classList.contains( 'kivora-js-ready' ) ) { root.classList.replace( 'js', 'no-js' ); }"
			. ' } );'
		);
	}

	/**
	 * Enqueue global and conditional front-end assets.
	 *
	 * Component CSS is enqueued here — rather than from inside the
	 * template part itself — because template parts render in the body
	 * after wp_head() has already printed the style queue; gating each
	 * wp_enqueue_style() call behind the relevant conditional tag still
	 * satisfies "load only when the component is present on the current
	 * page" (04-css-architecture.md §5) while keeping styles reliably in
	 * <head>.
	 */
	public function enqueue_global_assets(): void {
		wp_enqueue_style(
			'kivora-global',
			KIVORA_THEME_URI . '/assets/css/global.css',
			array(),
			KIVORA_VERSION
		);

		// The header (branding, nav, search trigger) renders on every
		// page, so it is enqueued unconditionally.
		wp_enqueue_style(
			'kivora-header',
			KIVORA_THEME_URI . '/assets/css/components/header.css',
			array( 'kivora-global' ),
			KIVORA_VERSION
		);

		// The footer also renders on every page.
		wp_enqueue_style(
			'kivora-footer',
			KIVORA_THEME_URI . '/assets/css/components/footer.css',
			array( 'kivora-global' ),
			KIVORA_VERSION
		);

		// Entry body, pagination, comments, and form controls: every template
		// except the pure blog grid renders at least one of these.
		wp_enqueue_style(
			'kivora-content',
			KIVORA_THEME_URI . '/assets/css/components/content.css',
			array( 'kivora-global' ),
			KIVORA_VERSION
		);

		// The Post Card grid only renders on the blog index, archives,
		// and search results (04-content-areas/04-blog-system.md §3).
		if ( is_home() || is_archive() || is_search() ) {
			wp_enqueue_style(
				'kivora-post-card',
				KIVORA_THEME_URI . '/assets/css/components/post-card.css',
				array( 'kivora-global' ),
				KIVORA_VERSION
			);
		}

		// Tags, sharing, author bio, and related posts only render on a
		// single post (04-content-areas/06-single-post-system.md §2).
		if ( is_singular( 'post' ) ) {
			wp_enqueue_style(
				'kivora-single',
				KIVORA_THEME_URI . '/assets/css/components/single.css',
				array( 'kivora-global' ),
				KIVORA_VERSION
			);
		}

		// Widget styling is only needed when a widget area actually renders:
		// the main sidebar, the optional content areas, or a footer column
		// (04-content-areas/11-widget-system.md §7 "Conditional Enqueue").
		if ( $this->has_widgets() ) {
			wp_enqueue_style(
				'kivora-sidebar',
				KIVORA_THEME_URI . '/assets/css/components/sidebar.css',
				array( 'kivora-global' ),
				KIVORA_VERSION
			);
		}

		/*
		 * Threaded replies need core's comment-reply script to move the form
		 * under the comment being answered; without it the "Reply" links are
		 * inert and the threaded-comments tag in style.css is not honoured.
		 */
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}

		/*
		 * A child theme's style.css, last so its rules win.
		 *
		 * Kivora's own style.css carries nothing but the theme header, so it is
		 * not worth a request on its own -- but get_stylesheet_uri() resolves to
		 * the child's file when one is active, and without this the only
		 * stylesheet a child theme author is told to edit never loads at all.
		 */
		if ( is_child_theme() ) {
			wp_enqueue_style(
				'kivora-child',
				get_stylesheet_uri(),
				array( 'kivora-global', 'kivora-header', 'kivora-footer', 'kivora-content' ),
				wp_get_theme()->get( 'Version' )
			);
		}

		$this->add_page_background_style();

		wp_enqueue_script_module(
			'kivora-main',
			KIVORA_THEME_URI . '/assets/js/main.js',
			array(),
			KIVORA_VERSION
		);
	}

	/**
	 * Apply a page's background-color override
	 * (04-content-areas/07-page-system.md §4).
	 *
	 * Printed through wp_add_inline_style() rather than a style attribute on
	 * <body> so the value stays in the stylesheet layer and no inline styles
	 * appear in the markup (12-design-system.md §12).
	 */
	private function add_page_background_style(): void {
		$color = \Kivora\Page\Settings::get( \Kivora\Page\Settings::META_BACKGROUND );

		if ( ! $color ) {
			return;
		}

		$color = sanitize_hex_color( (string) $color );

		if ( ! $color ) {
			return;
		}

		wp_add_inline_style(
			'kivora-global',
			sprintf( 'body.kivora-has-page-background{background-color:%s;}', $color )
		);
	}

	/**
	 * Print translated labels shared by the front-end modules, as a JSON data
	 * block (main.js is a native ES module, so wp_localize_script() does not
	 * apply). Currently the name a sideways-scrolling table or code block
	 * gets when assets/js/modules/scrollable-regions.js makes it focusable.
	 */
	public function print_ui_config(): void {
		wp_print_inline_script_tag(
			wp_json_encode(
				array(
					'scrollRegion' => __( 'Scrollable content', 'kivora' ),
				)
			),
			array(
				'type' => 'application/json',
				'id'   => 'kivora-ui-config',
			)
		);
	}

	/**
	 * Print the hero slider's translated control labels as a JSON data
	 * block the slider module reads via getElementById() — main.js is a
	 * native ES module, so wp_localize_script() doesn't apply. Printed
	 * only where a slider is present, like the slider's own stylesheet.
	 */
	public function print_slider_config(): void {
		if ( ! $this->has_slider() ) {
			return;
		}

		wp_print_inline_script_tag(
			wp_json_encode(
				array(
					'region'     => __( 'Featured', 'kivora' ),
					// aria-roledescription values are read aloud, so they are
					// translated like any other label.
					'carousel'   => _x( 'carousel', 'aria-roledescription of the hero slider', 'kivora' ),
					'slide'      => _x( 'slide', 'aria-roledescription of one hero slide', 'kivora' ),
					'prev'       => __( 'Previous slide', 'kivora' ),
					'next'       => __( 'Next slide', 'kivora' ),
					/* translators: %d: slide number. */
					'goTo'       => __( 'Go to slide %d', 'kivora' ),
					/* translators: 1: current slide number, 2: total slides. */
					'slideOf'    => __( 'Slide %1$d of %2$d', 'kivora' ),

					/*
					 * The pause control pairs short visible text with a longer
					 * accessible name: WCAG requires the accessible name to
					 * contain the visible label, and a lone "Pause" in a button
					 * list says nothing about what is being paused.
					 */
					'pause'      => __( 'Pause', 'kivora' ),
					'pauseLabel' => __( 'Pause slideshow', 'kivora' ),
					'play'       => __( 'Play', 'kivora' ),
					'playLabel'  => __( 'Play slideshow', 'kivora' ),
				)
			),
			array(
				'type' => 'application/json',
				'id'   => 'kivora-hero-slider-config',
			)
		);
	}

	/**
	 * Whether the current view contains the hero slider.
	 *
	 * Singular views and the static front/posts pages carry it in their own
	 * post content; anywhere else the config stays unprinted.
	 *
	 * The marker is the wrapper class, not the pattern slug. The pattern is
	 * built from core groups, so what it leaves in post_content is
	 * `kivora-hero-slider`; `kivora/hero-slider` only ever exists in the
	 * pattern registry. Matching the slug here meant the configuration block
	 * was never printed, so the script bailed out and the slider shipped with
	 * no arrows, no dots, no autoplay and nothing to pause.
	 *
	 * @return bool
	 */
	private function has_slider(): bool {
		if ( is_singular() ) {
			$post = get_post();
			return $post instanceof \WP_Post && str_contains( $post->post_content, 'kivora-hero-slider' );
		}

		if ( is_front_page() || ( is_home() && ! is_front_page() ) ) {
			$id = (int) get_option( is_front_page() ? 'page_on_front' : 'page_for_posts' );

			if ( $id > 0 ) {
				$content = get_post_field( 'post_content', $id );
				return is_string( $content ) && str_contains( $content, 'kivora-hero-slider' );
			}
		}

		return false;
	}

	/**
	 * Whether any widget area renders on the current request.
	 *
	 * @return bool
	 */
	private function has_widgets(): bool {
		if ( \Kivora\Sidebar\Manager::is_active() ) {
			return true;
		}

		if ( is_active_sidebar( 'before-content' ) || is_active_sidebar( 'after-content' ) ) {
			return true;
		}

		return (bool) \Kivora\Footer\Manager::get_active_columns();
	}
}
