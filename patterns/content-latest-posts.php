<?php
/**
 * Title: Content: Latest Posts
 * Slug: kivora/content-latest-posts
 * Categories: kivora-content
 * Description: The three most recent posts in a card grid, with a link to the full archive.
 * Keywords: posts, blog, latest, news, articles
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
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Latest writing', 'Sample section heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:latest-posts {"postsToShow":3,"displayPostContent":true,"excerptLength":22,"displayPostDate":true,"postLayout":"grid","columns":3,"displayFeaturedImage":true,"featuredImageSizeSlug":"medium","align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|lg"}}}} /-->
</div>
<!-- /wp:group -->
