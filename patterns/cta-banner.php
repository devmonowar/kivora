<?php
/**
 * Title: Call to Action: Banner
 * Slug: kivora/cta-banner
 * Categories: kivora-cta
 * Description: A full-width band with a closing message and a single button.
 * Keywords: cta, call to action, banner, contact, conversion
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<!-- wp:group {"align":"full","backgroundColor":"primary","textColor":"background","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Have a project in mind?', 'Sample call to action heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|sm"}}}} -->
	<p class="has-text-align-center" style="margin-top:var(--wp--preset--spacing--sm)"><?php echo esc_html_x( 'Tell us what you are working on. We reply to every message within two business days.', 'Sample call to action text', 'kivora' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|lg"}}}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--lg)">
		<!-- wp:button {"backgroundColor":"secondary","textColor":"foreground"} -->
		<div class="wp-block-button"><a href="#" class="wp-block-button__link has-foreground-color has-secondary-background-color has-text-color has-background wp-element-button"><?php echo esc_html_x( 'Get in touch', 'Sample button label', 'kivora' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
