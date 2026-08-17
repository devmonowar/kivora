<?php
/**
 * Title: Footer: Simple Centered
 * Slug: kivora/footer-simple
 * Categories: kivora-footer
 * Description: A compact centered footer with the site title and a copyright line.
 * Keywords: footer, simple, centered, minimal, copyright
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"},"blockGap":"var:preset|spacing|xs"},"border":{"top":{"width":"1px"}}},"borderColor":"border-muted","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-border-color has-border-muted-border-color" style="border-top-width:1px;padding-top:var(--wp--preset--spacing--xl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:site-title {"textAlign":"center","level":2,"isLink":true,"fontSize":"h5"} /-->

	<!-- wp:paragraph {"align":"center","textColor":"border-muted","fontSize":"small"} -->
	<p class="has-text-align-center has-border-muted-color has-text-color has-small-font-size"><?php echo esc_html( sprintf( /* translators: 1: current year, 2: site name. */ _x( '&copy; %1$s %2$s. All rights reserved.', 'Sample footer copyright', 'kivora' ), wp_date( 'Y' ), get_bloginfo( 'name', 'display' ) ) ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
