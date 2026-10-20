<?php
/**
 * Single post features: reading time, related posts, privacy-first sharing
 * links, and BlogPosting structured data
 * (04-content-areas/06-single-post-system.md §2, §4, §6, §7).
 *
 * @package Kivora
 */

namespace Kivora\Post;

use WP_Post;
use WP_Query;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manager
 *
 * Referenced as Kivora\Post\Manager, per the Kivora\{Area}\{Name} namespace
 * pattern (02-naming-conventions.md §12).
 */
class Manager {

	/**
	 * Average adult reading speed, in words per minute.
	 *
	 * @var int
	 */
	private const WORDS_PER_MINUTE = 200;

	/**
	 * How many related posts to show (§4).
	 *
	 * @var int
	 */
	public const RELATED_COUNT = 3;

	/**
	 * Boot: print structured data in the document head.
	 */
	public function boot(): void {
		add_action( 'wp_head', array( $this, 'print_schema' ) );
	}

	/**
	 * Estimated reading time in whole minutes, minimum 1 (§2).
	 *
	 * Counts whitespace-separated tokens rather than using str_word_count(),
	 * which only recognises Latin word characters and would report 0 for
	 * non-Latin scripts.
	 *
	 * @param int|null $post_id Post ID, or null for the current post.
	 * @return int
	 */
	public static function get_reading_time( ?int $post_id = null ): int {
		$post = get_post( $post_id );

		if ( ! $post ) {
			return 1;
		}

		$text  = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
		$words = preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY );
		$count = is_array( $words ) ? count( $words ) : 0;

		/**
		 * Filters the words-per-minute figure used for reading time.
		 *
		 * @since 1.0.0
		 *
		 * @param int $wpm Words per minute.
		 */
		$wpm = (int) apply_filters( 'kivora/post/words_per_minute', self::WORDS_PER_MINUTE );

		return max( 1, (int) ceil( $count / max( 1, $wpm ) ) );
	}

	/**
	 * Related posts: the same primary category first, falling back to shared
	 * tags when the category does not yield enough posts (§4).
	 *
	 * @param int|null $post_id Post ID, or null for the current post.
	 * @return WP_Post[]
	 */
	public static function get_related_posts( ?int $post_id = null ): array {
		$post = get_post( $post_id );

		if ( ! $post ) {
			return array();
		}

		$categories = get_the_category( $post->ID );
		$related    = array();

		if ( $categories ) {
			$related = self::query_related( $post->ID, 'category__in', array( $categories[0]->term_id ), self::RELATED_COUNT );
		}

		// Top up from shared tags when the primary category is too thin.
		if ( count( $related ) < self::RELATED_COUNT ) {
			$tags = wp_get_post_tags( $post->ID, array( 'fields' => 'ids' ) );

			if ( $tags ) {
				$exclude = array_merge( array( $post->ID ), wp_list_pluck( $related, 'ID' ) );
				$fill    = self::query_related( $exclude, 'tag__in', $tags, self::RELATED_COUNT - count( $related ) );
				$related = array_merge( $related, $fill );
			}
		}

		return $related;
	}

	/**
	 * Run one related-posts query.
	 *
	 * @param int|int[] $exclude  Post ID(s) to exclude.
	 * @param string    $tax_key  Query var: 'category__in' or 'tag__in'.
	 * @param int[]     $term_ids Term IDs to match.
	 * @param int       $limit    How many posts to return.
	 * @return WP_Post[]
	 */
	private static function query_related( int|array $exclude, string $tax_key, array $term_ids, int $limit ): array {
		if ( $limit < 1 ) {
			return array();
		}

		$query = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => $limit,
				'post__not_in'        => (array) $exclude,
				$tax_key              => $term_ids,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'orderby'             => 'date',
				'order'               => 'DESC',
			)
		);

		return $query->posts;
	}

	/**
	 * Privacy-first share targets: plain links, no third-party scripts and no
	 * tracking pixels (§6).
	 *
	 * @param int|null $post_id Post ID, or null for the current post.
	 * @return array<int, array{label: string, url: string}>
	 */
	public static function get_share_links( ?int $post_id = null ): array {
		$post = get_post( $post_id );

		if ( ! $post ) {
			return array();
		}

		$url   = get_permalink( $post );
		$title = get_the_title( $post );

		$links = array(
			array(
				'label' => __( 'Share on Facebook', 'kivora' ),
				'url'   => 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ),
			),
			array(
				'label' => __( 'Share on X', 'kivora' ),
				'url'   => 'https://x.com/intent/tweet?url=' . rawurlencode( $url ) . '&text=' . rawurlencode( $title ),
			),
			array(
				'label' => __( 'Share on LinkedIn', 'kivora' ),
				'url'   => 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( $url ),
			),
			array(
				'label' => __( 'Share by email', 'kivora' ),
				'url'   => 'mailto:?subject=' . rawurlencode( $title ) . '&body=' . rawurlencode( $url ),
			),
		);

		/**
		 * Filters the share targets shown under a single post.
		 *
		 * @since 1.0.0
		 *
		 * @param array   $links Share links, each with 'label' and 'url'.
		 * @param WP_Post $post  The post being shared.
		 */
		return (array) apply_filters( 'kivora/post/share_links', $links, $post );
	}

	/**
	 * Print BlogPosting JSON-LD for single posts (§7).
	 *
	 * Skipped when an SEO plugin is active, because those plugins emit their
	 * own Article graph and two competing descriptions of the same page is
	 * exactly the "unnecessary duplicate metadata output" that
	 * 05-ux-and-quality/08-seo.md §10 lists as an anti-pattern.
	 */
	public function print_schema(): void {
		if ( ! is_singular( 'post' ) || ! self::should_print_schema() ) {
			return;
		}

		$post = get_queried_object();

		if ( ! $post instanceof WP_Post ) {
			return;
		}

		$headline = wp_strip_all_tags( get_the_title( $post ) );

		$schema = array(
			'@context'         => 'https://schema.org',
			'@type'            => 'BlogPosting',
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id'   => get_permalink( $post ),
			),
			'headline'         => '' !== trim( $headline ) ? $headline : __( 'Untitled', 'kivora' ),
			'datePublished'    => get_the_date( DATE_W3C, $post ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $post ),
			'publisher'        => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name', 'display' ),
			),
		);

		/*
		 * Imported content often carries post_author 0, which resolves to no
		 * display name and to an author URL ending in a bare slash. A Person
		 * with an empty name is worse than no author at all, so the property is
		 * left out -- the same call kivora_posted_by() already makes for the
		 * visible byline.
		 */
		$author_id   = (int) $post->post_author;
		$author_name = $author_id ? (string) get_the_author_meta( 'display_name', $author_id ) : '';

		if ( '' !== trim( $author_name ) ) {
			$schema['author'] = array(
				'@type' => 'Person',
				'name'  => $author_name,
				'url'   => get_author_posts_url( $author_id ),
			);
		}

		$description = wp_strip_all_tags( get_the_excerpt( $post ) );

		if ( $description ) {
			$schema['description'] = $description;
		}

		$thumbnail = get_the_post_thumbnail_url( $post, 'full' );

		if ( $thumbnail ) {
			$schema['image'] = $thumbnail;
		}

		/**
		 * Filters the BlogPosting structured data before output.
		 *
		 * @since 1.0.0
		 *
		 * @param array   $schema The schema graph.
		 * @param WP_Post $post   The post being described.
		 */
		$schema = (array) apply_filters( 'kivora/post/schema', $schema, $post );

		wp_print_inline_script_tag(
			wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ),
			array( 'type' => 'application/ld+json' )
		);
	}

	/**
	 * Whether the theme should emit its own structured data.
	 *
	 * Plugin detection is not repeated here: inc/compatibility/seo.php disables
	 * this filter when an SEO plugin is active, keeping plugin-specific logic in
	 * one place (12-plugin-compatibility.md §7).
	 *
	 * @return bool
	 */
	private static function should_print_schema(): bool {
		/**
		 * Filters whether Kivora prints its BlogPosting structured data.
		 *
		 * @since 1.0.0
		 *
		 * @param bool $print Whether to print the schema.
		 */
		return (bool) apply_filters( 'kivora/post/print_schema', true );
	}
}
