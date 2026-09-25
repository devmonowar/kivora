<?php
/**
 * Related Posts (04-content-areas/06-single-post-system.md §4).
 *
 * Renders up to three smaller cards below the post. The query lives in
 * Kivora\Post\Manager so no secondary WP_Query is built inside a template
 * (03-ui-system/02-template-system.md §8).
 *
 * Expected $args: none — reads the current post.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_related = \Kivora\Post\Manager::get_related_posts( get_the_ID() );

if ( ! $kivora_related ) {
	return;
}
?>
<section class="kivora-related" aria-labelledby="kivora-related-title">
	<h2 id="kivora-related-title" class="kivora-related__title"><?php esc_html_e( 'Related posts', 'kivora' ); ?></h2>

	<div class="kivora-related__grid">
		<?php foreach ( $kivora_related as $kivora_related_post ) : ?>
			<article class="kivora-related__item">
				<a class="kivora-related__thumbnail" href="<?php echo esc_url( get_permalink( $kivora_related_post ) ); ?>" tabindex="-1" aria-hidden="true">
					<?php
					if ( has_post_thumbnail( $kivora_related_post ) ) :
						echo get_the_post_thumbnail( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core-filtered markup with hardcoded size and empty alt.
							$kivora_related_post,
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

				<h3 class="kivora-related__item-title">
					<a href="<?php echo esc_url( get_permalink( $kivora_related_post ) ); ?>">
						<?php echo esc_html( get_the_title( $kivora_related_post ) ); ?>
					</a>
				</h3>

				<time class="kivora-related__date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $kivora_related_post ) ); ?>">
					<?php echo esc_html( get_the_date( '', $kivora_related_post ) ); ?>
				</time>
			</article>
		<?php endforeach; ?>
	</div>
</section>
