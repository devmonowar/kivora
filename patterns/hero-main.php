<?php
/**
 * Title: Hero: Centered Headline
 * Slug: kivora/hero-main
 * Categories: kivora-hero
 * Description: A centered hero with a headline, supporting text, and two calls to action.
 * Keywords: hero, banner, header, intro
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|huge","bottom":"var:preset|spacing|huge","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--huge);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--huge);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:heading {"textAlign":"center","fontSize":"h1"} -->
	<h2 class="wp-block-heading has-text-align-center has-h-1-font-size"><?php echo esc_html_x( 'Build a site that feels effortless', 'Sample hero heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|md"}}}} -->
	<p class="has-text-align-center" style="margin-top:var(--wp--preset--spacing--md)"><?php echo esc_html_x( 'A fast, accessible foundation for your business, portfolio, or publication — with nothing to configure before you start writing.', 'Sample hero text', 'kivora' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|lg"}}}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--lg)">
		<!-- wp:button -->
		<div class="wp-block-button"><a href="#" class="wp-block-button__link wp-element-button"><?php echo esc_html_x( 'Get started', 'Sample button label', 'kivora' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a href="#" class="wp-block-button__link wp-element-button"><?php echo esc_html_x( 'See how it works', 'Sample button label', 'kivora' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
