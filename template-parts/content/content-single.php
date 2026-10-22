<?php
/**
 * Full single-post display, following the composition in
 * 04-content-areas/06-single-post-system.md §2: post header (title + full
 * meta), featured image, content area, then the post footer (tags, sharing,
 * author bio) and related posts.
 *
 * Not tied to get_post_type() naming: content.php is now the loop wrapper
 * (04-content-areas/04-blog-system.md §8), so single.php calls this
 * template part directly instead.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_show_meta = (bool) \Kivora\Theme_Settings::get( 'blog_show_meta' );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'kivora-entry' ); ?>>
	<?php kivora_breadcrumbs(); ?>

	<header class="kivora-entry__header">
		<?php
		// A hero pattern inserted into a post brings its own h1; the title
		// then keeps the h1's look without its level, as on pages.
		if ( kivora_content_has_h1( (string) get_post_field( 'post_content', get_the_ID() ) ) ) {
			kivora_entry_title( '<p class="kivora-entry__title kivora-entry__title--plain">', '</p>' );
		} else {
			kivora_entry_title( '<h1 class="kivora-entry__title">', '</h1>' );
		}
		?>

		<?php if ( $kivora_show_meta ) : ?>
			<div class="kivora-entry__meta">
				<?php kivora_posted_by(); ?>

				<?php kivora_posted_on(); ?>

				<?php kivora_entry_categories(); ?>

				<?php if ( \Kivora\Theme_Settings::get( 'single_show_reading_time' ) ) : ?>
					<?php kivora_reading_time(); ?>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="kivora-entry__thumbnail">
			<?php the_post_thumbnail( 'large' ); ?>

			<?php if ( get_the_post_thumbnail_caption() ) : ?>
				<figcaption><?php the_post_thumbnail_caption(); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endif; ?>

	<div class="kivora-entry__content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<nav class="kivora-entry__pagination" aria-label="' . esc_attr__( 'Post pages', 'kivora' ) . '"><span>' . esc_html__( 'Pages:', 'kivora' ) . '</span>',
				'after'  => '</nav>',
			)
		);
		?>
	</div>

	<footer class="kivora-entry__footer">
		<?php
		the_tags(
			'<div class="kivora-entry__tags"><span class="kivora-sr-only">' . esc_html__( 'Tags:', 'kivora' ) . '</span>',
			'',
			'</div>'
		);
		?>

		<?php if ( \Kivora\Theme_Settings::get( 'single_show_share_links' ) ) : ?>
			<?php get_template_part( 'template-parts/components/share-links' ); ?>
		<?php endif; ?>
	</footer>
</article>

<?php if ( \Kivora\Theme_Settings::get( 'single_show_author_bio' ) ) : ?>
	<?php get_template_part( 'template-parts/components/author-bio' ); ?>
<?php endif; ?>

<?php if ( \Kivora\Theme_Settings::get( 'single_show_related_posts' ) ) : ?>
	<?php get_template_part( 'template-parts/components/related-posts' ); ?>
<?php endif; ?>
