<?php
/**
 * Blog feed logic: Featured Post query filtering
 * (04-content-areas/04-blog-system.md §4, §8).
 *
 * @package Kivora
 */

namespace Kivora\Blog;

use WP_Query;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manager
 *
 * Referenced as Kivora\Blog\Manager, per the Kivora\{Area}\{Name}
 * namespace pattern (02-naming-conventions.md §12).
 */
class Manager {

	/**
	 * Boot: hook the Featured Post exclusion into the main query.
	 */
	public function boot(): void {
		add_action( 'pre_get_posts', array( $this, 'exclude_featured_post' ) );
	}

	/**
	 * Exclude the Featured Post from the main blog loop via post__not_in,
	 * per §8 ("excluded from the main loop via post__not_in rather than
	 * a second query").
	 *
	 * @param WP_Query $query The query being filtered.
	 */
	public function exclude_featured_post( WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() ) {
			return;
		}

		// Excluded on every page of the blog index, not just page 1, so the
		// Featured Post (rendered separately above the grid) never appears
		// a second time inside the paginated loop.
		$featured_id = self::get_featured_post_id();

		if ( $featured_id ) {
			// Merged, not assigned: a plugin or a child theme filtering the same
			// query earlier may already be excluding posts, and overwriting the
			// list would quietly put them back.
			$excluded = (array) $query->get( 'post__not_in', array() );

			$query->set( 'post__not_in', array_values( array_unique( array_merge( $excluded, array( $featured_id ) ) ) ) );
		}
	}

	/**
	 * Valid post-grid layouts.
	 */
	private const LAYOUTS = array( 'grid', 'list' );

	/**
	 * Valid pagination types.
	 */
	private const PAGINATION_TYPES = array( 'numbered', 'simple' );

	/**
	 * Resolve the post-grid layout for index, archive, and search views.
	 *
	 * @return string One of self::LAYOUTS.
	 */
	public static function get_layout(): string {
		$layout = (string) \Kivora\Theme_Settings::get( 'blog_layout' );

		return in_array( $layout, self::LAYOUTS, true ) ? $layout : 'grid';
	}

	/**
	 * Resolve the pagination type for index, archive, and search views.
	 *
	 * @return string One of self::PAGINATION_TYPES.
	 */
	public static function get_pagination_type(): string {
		$type = (string) \Kivora\Theme_Settings::get( 'blog_pagination_type' );

		return in_array( $type, self::PAGINATION_TYPES, true ) ? $type : 'numbered';
	}

	/**
	 * CSS classes for the post-grid wrapper.
	 *
	 * @return string
	 */
	public static function grid_classes(): string {
		$classes = 'kivora-post-grid';

		if ( 'list' === self::get_layout() ) {
			$classes .= ' kivora-post-grid--list';
		}

		return $classes;
	}

	/**
	 * Print pagination for the current loop: numbered page links, or a
	 * simple older/newer pair.
	 */
	public static function render_pagination(): void {
		if ( 'simple' === self::get_pagination_type() ) {
			// Core's prev_text is the link to the next page of the archive,
			// which holds the older posts; next_text leads back to the newer.
			// The labels were the other way round, so each link named the
			// page the other one went to.
			the_posts_navigation(
				array(
					'prev_text' => __( 'Older posts', 'kivora' ),
					'next_text' => __( 'Newer posts', 'kivora' ),
				)
			);

			return;
		}

		the_posts_pagination();
	}

	/**
	 * The Featured Post is the latest published post (§4).
	 *
	 * @return int Post ID, or 0 if there is no eligible post.
	 */
	public static function get_featured_post_id(): int {
		static $featured_id = null;

		if ( null !== $featured_id ) {
			return $featured_id;
		}

		$latest = get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);

		$featured_id = $latest ? (int) $latest[0] : 0;

		return $featured_id;
	}
}
