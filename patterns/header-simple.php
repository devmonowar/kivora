<?php
/**
 * Title: Header: Site Title and Navigation
 * Slug: kivora/header-simple
 * Categories: kivora-header
 * Description: Site title on the left, navigation on the right.
 * Keywords: header, navigation, menu, branding
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|sm","bottom":"var:preset|spacing|sm","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"},"blockGap":"var:preset|spacing|md"},"border":{"bottom":{"width":"1px"}}},"borderColor":"border-muted","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-border-color has-border-muted-border-color" style="border-bottom-width:1px;padding-top:var(--wp--preset--spacing--sm);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--sm);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:site-title {"level":0} /-->

		<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
