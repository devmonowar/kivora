<?php
/**
 * Title: Content: About with Image
 * Slug: kivora/content-about-media-text
 * Categories: kivora-content
 * Description: An image beside a short "about us" introduction.
 * Keywords: about, media, text, image, story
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
	<!-- wp:media-text {"align":"wide","mediaPosition":"right","mediaType":"image","imageFill":false,"className":"kivora-stack-tablet","style":{"spacing":{"padding":{"left":"var:preset|spacing|xl"}}}} -->
	<div class="wp-block-media-text alignwide has-media-on-the-right is-stacked-on-mobile kivora-stack-tablet">
		<div class="wp-block-media-text__content" style="padding-left:var(--wp--preset--spacing--xl)">
			<!-- wp:heading {"level":2,"fontSize":"h3"} -->
			<h2 class="wp-block-heading has-h-3-font-size"><?php echo esc_html_x( 'A small studio with a long memory', 'Sample section heading', 'kivora' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html_x( 'We have been building for the web since before responsive design had a name. That history shows up as restraint: fewer moving parts, clearer handover notes, and sites that survive their third redesign.', 'Sample section text', 'kivora' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html_x( 'Most of our work starts as a conversation. Tell us what is not working and we will tell you honestly whether we are the right people to fix it.', 'Sample section text', 'kivora' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<figure class="wp-block-media-text__media"><img src="<?php echo esc_url( $kivora_placeholder ); ?>" alt=""/></figure>
	</div>
	<!-- /wp:media-text -->
</div>
<!-- /wp:group -->
