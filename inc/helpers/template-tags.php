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

if ( ! function_exists( 'kivora_get_breadcrumb_trail' ) ) {
	/**
	 * Breadcrumb trail for the current view: ordered name/URL pairs.
	 *
	 * The last item has no URL — it is the current page, rendered with
	 * aria-current="page". Empty on the front page and on 404s, where a trail
	 * says nothing useful.
	 *
	 * @return array<int, array{name: string, url: string}>
	 */
	function kivora_get_breadcrumb_trail(): array {
		if ( is_front_page() || is_404() ) {
			return array();
		}

		$trail = array(
			array(
				'name' => get_bloginfo( 'name' ),
				'url'  => home_url( '/' ),
			),
		);

		if ( is_singular( 'post' ) ) {
			$categories = get_the_category();

			if ( $categories ) {
				$primary = $categories[0];

				foreach ( array_reverse( get_ancestors( $primary->term_id, 'category' ) ) as $ancestor_id ) {
					$ancestor = get_category( $ancestor_id );

					if ( $ancestor && ! is_wp_error( $ancestor ) ) {
						$trail[] = array(
							'name' => $ancestor->name,
							'url'  => get_category_link( $ancestor ),
						);
					}
				}

				$trail[] = array(
					'name' => $primary->name,
					'url'  => get_category_link( $primary ),
				);
			}
		} elseif ( is_page() && ! is_front_page() ) {
			foreach ( array_reverse( get_post_ancestors( get_queried_object_id() ) ) as $ancestor_id ) {
				$ancestor_title = get_the_title( $ancestor_id );

				if ( '' === trim( (string) $ancestor_title ) ) {
					continue;
				}

				$trail[] = array(
					'name' => $ancestor_title,
					'url'  => get_permalink( $ancestor_id ),
				);
			}
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$term = get_queried_object();

			if ( $term instanceof WP_Term ) {
				$trail[] = array(
					'name' => $term->name,
					'url'  => '',
				);
				return $trail;
			}
		} elseif ( is_search() ) {
			$trail[] = array(
				/* translators: %s: search query. */
				'name' => sprintf( __( 'Search: %s', 'kivora' ), get_search_query() ),
				'url'  => '',
			);
			return $trail;
		} elseif ( is_archive() ) {
			// Archive titles carry markup of their own ("Author: <span
			// class="vcard">…</span>"): strip it like singular titles below,
			// or the trail prints the tags as text.
			$trail[] = array(
				'name' => wp_strip_all_tags( get_the_archive_title() ),
				'url'  => '',
			);
			return $trail;
		}

		if ( is_singular() ) {
			// Titles may carry markup ("Title <em>With</em> markup"): the h1
			// keeps it as formatting, but a trail is navigation, not content
			// — core strips tags in the same spots (document title, feeds).
			// An untitled post still gets its crumb, named the way its heading
			// is (kivora_entry_title()). Without one, the parent or category
			// before it became the last crumb and was marked as the current
			// page, with its link removed.
			$singular_title = wp_strip_all_tags( get_the_title() );

			if ( '' === trim( $singular_title ) ) {
				$singular_title = __( 'Untitled', 'kivora' );
			}

			$trail[] = array(
				'name' => $singular_title,
				'url'  => '',
			);
		}

		return $trail;
	}
}

if ( ! function_exists( 'kivora_breadcrumbs' ) ) {
	/**
	 * Output the breadcrumb trail, when the setting allows and the view
	 * has one worth showing.
	 */
	function kivora_breadcrumbs(): void {
		if ( ! \Kivora\Theme_Settings::get( 'breadcrumbs_enabled' ) ) {
			return;
		}

		$trail = kivora_get_breadcrumb_trail();

		if ( count( $trail ) < 2 ) {
			return;
		}

		echo '<nav class="kivora-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'kivora' ) . '"><ol>';

		$last = count( $trail ) - 1;

		foreach ( $trail as $index => $crumb ) {
			if ( $index === $last ) {
				printf(
					'<li aria-current="page">%s</li>',
					esc_html( $crumb['name'] )
				);
			} else {
				printf(
					'<li><a href="%1$s">%2$s</a></li>',
					esc_url( $crumb['url'] ),
					esc_html( $crumb['name'] )
				);
			}
		}

		echo '</ol></nav>';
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

if ( ! function_exists( 'kivora_has_announcement' ) ) {
	/**
	 * Whether the announcement bar renders: switched on and given text.
	 *
	 * @return bool
	 */
	function kivora_has_announcement(): bool {
		return (bool) \Kivora\Theme_Settings::get( 'announcement_enabled' )
			&& '' !== trim( (string) \Kivora\Theme_Settings::get( 'announcement_text' ) );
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

		// An announcement bar sits above the header, so there is no hero at
		// the viewport top for the header to overlay.
		if ( kivora_has_announcement() ) {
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

if ( ! function_exists( 'kivora_entry_title' ) ) {
	/**
	 * Output the current post title, falling back when the title is empty.
	 *
	 * WordPress lets a post be saved with no title, and the Theme Unit Test
	 * data ships one on purpose. Printing nothing would leave the page without
	 * its only h1 and, inside a card, leave the title link with no accessible
	 * name (WCAG 2.1 SC 2.4.4).
	 *
	 * @param string $before Markup before the title.
	 * @param string $after  Markup after the title.
	 */
	function kivora_entry_title( string $before = '', string $after = '' ): void {
		if ( '' !== trim( wp_strip_all_tags( (string) get_the_title() ) ) ) {
			the_title( $before, $after );

			return;
		}

		printf(
			'%1$s%2$s%3$s',
			$before, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- template markup, as in the_title().
			esc_html__( 'Untitled', 'kivora' ),
			$after // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- as above.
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

if ( ! function_exists( 'kivora_content_has_h1' ) ) {
	/**
	 * Whether block content carries an h1 of its own.
	 *
	 * Used when a page hides its title: the theme adds a screen-reader-only
	 * h1 only if the content has none. A heading inside a synced pattern
	 * (core/block) or a registered pattern (core/pattern) is not in the
	 * page's own post_content, so those references are followed — reading
	 * only the raw content gave such pages a second h1.
	 *
	 * @param string $content Block markup.
	 * @param int    $depth   Reference depth, capped so a pattern that
	 *                        includes itself cannot recurse forever.
	 * @return bool
	 */
	function kivora_content_has_h1( string $content, int $depth = 0 ): bool {
		if ( preg_match( '/<!--\s+wp:heading\s+\{[^}]*"level"\s*:\s*1\b/', $content )
			|| preg_match( '/<h1[\s>]/i', $content ) ) {
			return true;
		}

		if ( $depth >= 3 ) {
			return false;
		}

		if ( preg_match_all( '/<!--\s+wp:block\s+\{[^}]*"ref"\s*:\s*(\d+)/', $content, $refs ) ) {
			foreach ( $refs[1] as $ref ) {
				if ( 'wp_block' === get_post_type( (int) $ref )
					&& kivora_content_has_h1( (string) get_post_field( 'post_content', (int) $ref ), $depth + 1 ) ) {
					return true;
				}
			}
		}

		if ( preg_match_all( '/<!--\s+wp:pattern\s+\{[^}]*"slug"\s*:\s*"([^"]+)"/', $content, $slugs ) ) {
			$registry = WP_Block_Patterns_Registry::get_instance();

			foreach ( $slugs[1] as $slug ) {
				$pattern = $registry->get_registered( $slug );

				if ( $pattern && kivora_content_has_h1( (string) $pattern['content'], $depth + 1 ) ) {
					return true;
				}
			}
		}

		return false;
	}
}
