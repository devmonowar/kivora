<?php
/**
 * Custom template tags: global kivora_-prefixed functions callable directly
 * from theme templates (02-naming-conventions.md §2-3).
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kivora_site_logo_or_name' ) ) {
	/**
	 * Output the custom logo if set, otherwise the linked site title.
	 */
	function kivora_site_logo_or_name(): void {
		if ( has_custom_logo() ) {
			the_custom_logo();
			return;
		}

		printf(
			'<p class="kivora-site-title"><a href="%1$s" rel="home">%2$s</a></p>',
			esc_url( home_url( '/' ) ),
			esc_html( get_bloginfo( 'name' ) )
		);
	}
}

if ( ! function_exists( 'kivora_layout_classes' ) ) {
	/**
	 * Build the wrapper classes for a content template's layout row.
	 *
	 * The wrapper doubles as the page container, so it also carries the width:
	 * reading width by default, wide when the template shows a grid or a
	 * sidebar column (03-ui-system/02-template-system.md §5).
	 *
	 * @param bool $wide Force the wide container even without a sidebar, for
	 *                   templates whose main column holds a multi-column grid.
	 * @return string Space-separated class list, ready for esc_attr().
	 */
	function kivora_layout_classes( bool $wide = false ): string {
		$classes = array( 'kivora-layout' );

		$has_sidebar = \Kivora\Sidebar\Manager::is_active();

		if ( $wide || $has_sidebar ) {
			$classes[] = 'kivora-layout--wide';
		}

		if ( $has_sidebar ) {
			$classes[] = 'kivora-layout--sidebar-' . \Kivora\Sidebar\Manager::get_layout();
		}

		return implode( ' ', $classes );
	}
}

if ( ! function_exists( 'kivora_show_site_chrome' ) ) {
	/**
	 * Whether the site header and footer chrome should render.
	 *
	 * The Landing Page template drops both to keep a conversion page free of
	 * exits (04-content-areas/07-page-system.md §2). wp_head() and wp_footer()
	 * still run either way — only the theme's own markup is skipped.
	 *
	 * @return bool
	 */
	function kivora_show_site_chrome(): bool {
		$show = ! is_page_template( 'templates/landing-page.php' );

		/**
		 * Filters whether the site header and footer chrome renders.
		 *
		 * @since 1.0.0
		 *
		 * @param bool $show Whether to render the header and footer markup.
		 */
		return (bool) apply_filters( 'kivora/layout/show_chrome', $show );
	}
}

if ( ! function_exists( 'kivora_has_transparent_header' ) ) {
	/**
	 * Whether the site header overlays the content instead of sitting above it.
	 *
	 * A transparent header needs a hero-style backdrop underneath it, otherwise
	 * the navigation text is illegible against a plain background. That is the
	 * front page when the Customizer opts in, plus any individual page carrying
	 * the per-page override (04-content-areas/01-header-system.md §4 and
	 * 07-page-system.md §4).
	 *
	 * Both the header's own class and the compensating `body` class come from
	 * this one function on purpose: when the two conditions were written out
	 * separately they drifted, the body class stopped being added on the
	 * Customizer route, and every rule reserving space for the overlay silently
	 * stopped matching.
	 *
	 * @return bool
	 */
	function kivora_has_transparent_header(): bool {
		// No header rendered at all — the Landing Page template — means there
		// is no overlay, whatever the settings say.
		if ( ! kivora_show_site_chrome() ) {
			return false;
		}

		if ( (bool) \Kivora\Theme_Settings::get( 'header_transparent' ) && is_front_page() ) {
			return true;
		}

		return (bool) \Kivora\Page\Settings::get( \Kivora\Page\Settings::META_TRANSPARENT_HEADER );
	}
}

if ( ! function_exists( 'kivora_widget_area' ) ) {
	/**
	 * Render one of the optional content widget areas, if it holds widgets
	 * (04-content-areas/11-widget-system.md §4).
	 *
	 * @param string $id Widget area ID, e.g. 'before-content'.
	 */
	function kivora_widget_area( string $id ): void {
		if ( ! is_active_sidebar( $id ) ) {
			return;
		}

		printf( '<div class="widget-area kivora-widget-area kivora-widget-area--%s">', esc_attr( $id ) );
		dynamic_sidebar( $id );
		echo '</div>';
	}
}

if ( ! function_exists( 'kivora_posted_on' ) ) {
	/**
	 * Output the publish date for the current post in a <time> element.
	 */
	function kivora_posted_on(): void {
		printf(
			'<time class="kivora-posted-on" datetime="%1$s">%2$s</time>',
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() )
		);
	}
}

if ( ! function_exists( 'kivora_posted_by' ) ) {
	/**
	 * Output the current post's author as a link.
	 *
	 * Renders nothing when the post has no resolvable author — imported
	 * content and posts whose author account was deleted carry post_author 0,
	 * and linking an empty string would emit a link with no accessible name
	 * (WCAG 2.1 SC 2.4.4).
	 *
	 * @param string $css_class Wrapper class name.
	 * @param bool   $with_by    Whether to prefix the name with "By".
	 */
	function kivora_posted_by( string $css_class = 'kivora-entry__author', bool $with_by = true ): void {
		$author_id = (int) get_post_field( 'post_author', get_the_ID() );
		$name      = $author_id ? (string) get_the_author_meta( 'display_name', $author_id ) : '';

		if ( '' === trim( $name ) ) {
			return;
		}

		$link = sprintf(
			'<a href="%1$s" rel="author">%2$s</a>',
			esc_url( get_author_posts_url( $author_id ) ),
			esc_html( $name )
		);

		printf(
			'<span class="%1$s">%2$s</span>',
			esc_attr( $css_class ),
			$with_by
				/* translators: %s: post author name. */
				? sprintf( esc_html__( 'By %s', 'kivora' ), $link ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $link is built from esc_url()/esc_html() above.
				: $link // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- as above.
		);
	}
}

if ( ! function_exists( 'kivora_reading_time' ) ) {
	/**
	 * Output the estimated reading time for the current post
	 * (04-content-areas/06-single-post-system.md §2).
	 */
	function kivora_reading_time(): void {
		$minutes = \Kivora\Post\Manager::get_reading_time( get_the_ID() );

		printf(
			'<span class="kivora-reading-time">%s</span>',
			esc_html(
				sprintf(
					/* translators: %s: number of minutes. */
					_n( '%s min read', '%s min read', $minutes, 'kivora' ),
					number_format_i18n( $minutes )
				)
			)
		);
	}
}

if ( ! function_exists( 'kivora_entry_categories' ) ) {
	/**
	 * Output the current post's categories as links.
	 */
	function kivora_entry_categories(): void {
		$categories = get_the_category();

		if ( ! $categories ) {
			return;
		}

		echo '<span class="kivora-entry__categories">';

		foreach ( $categories as $index => $category ) {
			printf(
				'%1$s<a href="%2$s" rel="category tag">%3$s</a>',
				$index ? ', ' : '',
				esc_url( get_category_link( $category ) ),
				esc_html( $category->name )
			);
		}

		echo '</span>';
	}
}
