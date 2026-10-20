<?php
/**
 * Featured Post Card: full-width variant of the Post Card component
 * (04-content-areas/04-blog-system.md §4).
 *
 * Expects $args['post_id'] (int). Sets up global post data via setup_postdata()
 * and restores it afterward so the caller's loop state is unaffected.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_post_id = $args['post_id'] ?? 0;
$kivora_post    = $kivora_post_id ? get_post( $kivora_post_id ) : null;

if ( ! $kivora_post ) {
	return;
}

global $post;
$post = $kivora_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
setup_postdata( $post );

$kivora_categories = get_the_category();
$kivora_category   = $kivora_categories ? $kivora_categories[0] : null;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'kivora-post-card kivora-post-card--featured' ); ?>>
	<?php // Decorative duplicate of the title link below (see post-card.php). ?>
	<a class="kivora-post-card__thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) :
			the_post_thumbnail(
				'large',
				array(
					'loading' => 'eager',
					'alt'     => '',
				)
			);
		else :
			?>
			<img
				src="<?php echo esc_url( KIVORA_THEME_URI . '/assets/images/placeholder.svg' ); ?>"
				alt=""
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

		<h2 class="kivora-post-card__title"><a href="<?php the_permalink(); ?>"><?php kivora_entry_title(); ?></a></h2>

		<?php if ( \Kivora\Theme_Settings::get( 'blog_show_meta' ) ) : ?>
			<div class="kivora-post-card__meta">
				<?php kivora_posted_on(); ?>
				<?php kivora_posted_by( 'kivora-post-card__author', false ); ?>
			</div>
		<?php endif; ?>

		<div class="kivora-post-card__excerpt">
			<?php the_excerpt(); ?>
		</div>
	</div>
</article>
<?php wp_reset_postdata(); ?>
