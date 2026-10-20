<?php
/**
 * Post Card component (04-content-areas/04-blog-system.md §3).
 *
 * Renders the current post in the loop (the_post() must already have been
 * called by the caller). Elements: featured image, category badge, title,
 * excerpt, post meta (date, author).
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_categories = get_the_category();
$kivora_category   = $kivora_categories ? $kivora_categories[0] : null;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'kivora-post-card' ); ?>>
	<?php
	/*
	 * The thumbnail repeats the destination of the title link below it, so it
	 * is hidden from assistive technology and removed from the tab order rather
	 * than given a duplicate accessible name. Without this, a card with no
	 * featured image exposes a link whose only content is an empty-alt
	 * placeholder — a link with no accessible name (WCAG 2.1 SC 2.4.4).
	 */
	?>
	<a class="kivora-post-card__thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) :
			the_post_thumbnail(
				'kivora-post-card',
				array(
					'loading' => 'lazy',
					'alt'     => '',
				)
			);
		else :
			?>
			<img
				src="<?php echo esc_url( KIVORA_THEME_URI . '/assets/images/placeholder.svg' ); ?>"
				alt=""
				loading="lazy"
				width="640"
				height="360"
			>
			<?php
		endif;
		?>
	</a>

	<div class="kivora-post-card__body">
		<?php if ( $kivora_category ) : ?>
			<a class="kivora-post-card__badge" href="<?php echo esc_url( get_category_link( $kivora_category ) ); ?>">
				<?php echo esc_html( $kivora_category->name ); ?>
			</a>
		<?php endif; ?>

		<h2 class="kivora-post-card__title">
			<a href="<?php the_permalink(); ?>"><?php kivora_entry_title(); ?></a>
		</h2>

		<?php if ( \Kivora\Theme_Settings::get( 'blog_show_meta' ) ) : ?>
			<div class="kivora-post-card__meta">
				<?php kivora_posted_on(); ?>
				<?php kivora_posted_by( 'kivora-post-card__author', false ); ?>
			</div>
		<?php endif; ?>

		<?php if ( \Kivora\Theme_Settings::get( 'blog_show_excerpt' ) ) : ?>
			<div class="kivora-post-card__excerpt">
				<?php the_excerpt(); ?>
			</div>
		<?php endif; ?>
	</div>
</article>
