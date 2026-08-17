<?php
/**
 * Title: Call to Action: Newsletter
 * Slug: kivora/cta-newsletter
 * Categories: kivora-cta
 * Description: A bordered sign-up invitation. Drop your mailing-list plugin's form block inside it.
 * Keywords: cta, newsletter, subscribe, email, signup
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl","left":"var:preset|spacing|lg","right":"var:preset|spacing|lg"}},"border":{"width":"1px","radius":"var:custom|radius|lg"}},"borderColor":"border-muted","layout":{"type":"constrained"}} -->
	<div class="wp-block-group has-border-color has-border-muted-border-color" style="border-width:1px;border-radius:var(--wp--custom--radius--lg);padding-top:var(--wp--preset--spacing--xl);padding-right:var(--wp--preset--spacing--lg);padding-bottom:var(--wp--preset--spacing--xl);padding-left:var(--wp--preset--spacing--lg)">
		<!-- wp:heading {"textAlign":"center","level":2,"fontSize":"h3"} -->
		<h2 class="wp-block-heading has-text-align-center has-h-3-font-size"><?php echo esc_html_x( 'One email, once a month', 'Sample newsletter heading', 'kivora' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|sm"}}}} -->
		<p class="has-text-align-center" style="margin-top:var(--wp--preset--spacing--sm)"><?php echo esc_html_x( 'New writing, useful links, and the occasional half-finished idea. Unsubscribe whenever you like.', 'Sample newsletter text', 'kivora' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"align":"center","textColor":"border-muted","fontSize":"small","style":{"spacing":{"margin":{"top":"var:preset|spacing|md"}}}} -->
		<p class="has-text-align-center has-border-muted-color has-text-color has-small-font-size" style="margin-top:var(--wp--preset--spacing--md)"><?php echo esc_html_x( 'Replace this line with the sign-up form block from your mailing-list plugin.', 'Sample newsletter placeholder note', 'kivora' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
