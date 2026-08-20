<?php
/**
 * Title: Content: Logo Row
 * Slug: kivora/content-logos
 * Categories: kivora-content
 * Description: A row of client or partner logos under a short introduction.
 * Keywords: logos, clients, partners, trusted by, brands
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_placeholder = get_theme_file_uri( 'assets/images/placeholder.svg' );

// Five slots. The alt text is the client's name: a logo carries the name as
// its only content, so an empty alt would drop it from the page entirely.
$kivora_clients = array(
	_x( 'Riverside Trust', 'Sample client name', 'kivora' ),
	_x( 'Harbour Press', 'Sample client name', 'kivora' ),
	_x( 'Meadow Lane School', 'Sample client name', 'kivora' ),
	_x( 'Kestrel Tools', 'Sample client name', 'kivora' ),
	_x( 'Ashgrove Clinic', 'Sample client name', 'kivora' ),
);

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:paragraph {"align":"center","textColor":"border-muted","fontSize":"small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.08em"}}} -->
	<p class="has-text-align-center has-border-muted-color has-text-color has-small-font-size" style="letter-spacing:0.08em;text-transform:uppercase"><?php echo esc_html_x( 'Working with', 'Sample section label', 'kivora' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|lg"},"blockGap":"var:preset|spacing|xl"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center","verticalAlignment":"center"}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--lg)">
		<?php foreach ( $kivora_clients as $kivora_client ) : ?>
		<!-- wp:image {"width":"140px","sizeSlug":"large","linkDestination":"none"} -->
		<figure class="wp-block-image size-large is-resized"><img src="<?php echo esc_url( $kivora_placeholder ); ?>" alt="<?php echo esc_attr( $kivora_client ); ?>" style="width:140px"/></figure>
		<!-- /wp:image -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
