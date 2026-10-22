<?php
/**
 * Title: Hero: Split with Image
 * Slug: kivora/hero-split
 * Categories: kivora-hero
 * Description: A two-column hero pairing an introduction with a supporting image.
 * Keywords: hero, image, split, intro
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_placeholder = get_theme_file_uri( 'assets/images/placeholder.svg' );

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|xl","left":"var:preset|spacing|xl"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:heading {"fontSize":"h1"} -->
			<h2 class="wp-block-heading has-h-1-font-size"><?php echo esc_html_x( 'Design work that earns its keep', 'Sample hero heading', 'kivora' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html_x( 'We help small teams ship clear, fast websites — and keep them that way long after launch day.', 'Sample hero text', 'kivora' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|lg"}}}} -->
			<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--lg)">
				<!-- wp:button -->
				<div class="wp-block-button"><a href="#" class="wp-block-button__link wp-element-button"><?php echo esc_html_x( 'Start a project', 'Sample button label', 'kivora' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"var:custom|radius|md"}}} -->
			<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( $kivora_placeholder ); ?>" alt="" style="border-radius:var(--wp--custom--radius--md)"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
