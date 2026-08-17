<?php
/**
 * Title: Content: Testimonials
 * Slug: kivora/content-testimonials
 * Categories: kivora-content
 * Description: Three short client quotes in a row.
 * Keywords: testimonials, quotes, reviews, social proof
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_testimonials = array(
	array(
		'quote'  => _x( 'They cut our page weight by two thirds and our bounce rate followed it down.', 'Sample testimonial', 'kivora' ),
		'source' => _x( 'Operations lead, logistics company', 'Sample testimonial attribution', 'kivora' ),
	),
	array(
		'quote'  => _x( 'The handover documentation was better than what our previous agency shipped as a product.', 'Sample testimonial', 'kivora' ),
		'source' => _x( 'Founder, design studio', 'Sample testimonial attribution', 'kivora' ),
	),
	array(
		'quote'  => _x( 'Our editors stopped filing tickets. That is the highest praise I can give a redesign.', 'Sample testimonial', 'kivora' ),
		'source' => _x( 'Managing editor, trade publication', 'Sample testimonial attribution', 'kivora' ),
	),
);

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'What clients say', 'Sample section heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|xl"},"blockGap":{"top":"var:preset|spacing|lg","left":"var:preset|spacing|lg"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--xl)">
		<?php foreach ( $kivora_testimonials as $kivora_testimonial ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:quote -->
			<blockquote class="wp-block-quote">
				<!-- wp:paragraph -->
				<p><?php echo esc_html( $kivora_testimonial['quote'] ); ?></p>
				<!-- /wp:paragraph -->
				<cite><?php echo esc_html( $kivora_testimonial['source'] ); ?></cite>
			</blockquote>
			<!-- /wp:quote -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
