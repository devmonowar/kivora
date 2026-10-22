<?php
/**
 * Title: Hero: Minimal Introduction
 * Slug: kivora/hero-minimal
 * Categories: kivora-hero
 * Description: A quiet, typography-led introduction for a blog, portfolio, or personal site.
 * Keywords: hero, blog, portfolio, intro, minimal
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:paragraph {"textColor":"border-muted","fontSize":"small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.08em"}}} -->
	<p class="has-border-muted-color has-text-color has-small-font-size" style="letter-spacing:0.08em;text-transform:uppercase"><?php echo esc_html_x( 'Writing &amp; notes', 'Sample eyebrow label', 'kivora' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"fontSize":"h1"} -->
	<h2 class="wp-block-heading has-h-1-font-size"><?php echo esc_html_x( 'Notes on craft, tools, and the work in between', 'Sample hero heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"var:preset|spacing|md"}}}} -->
	<p style="margin-top:var(--wp--preset--spacing--md)"><?php echo esc_html_x( 'Short essays published most weeks. No newsletter pop-ups, no tracking — just the writing.', 'Sample hero text', 'kivora' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|lg"}}}} -->
	<hr class="wp-block-separator has-alpha-channel-opacity" style="margin-top:var(--wp--preset--spacing--lg)"/>
	<!-- /wp:separator -->
</div>
<!-- /wp:group -->
