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

		<?php
		/*
			The links are written into the pattern. Left empty, the block falls back
			to listing every page, and core renders that fallback as a list nested
			directly in a list (ul > ul), which is invalid list markup.
		*/
		?>
		<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} -->
		<?php
		foreach ( array( _x( 'Home', 'Sample menu item', 'kivora' ), _x( 'About', 'Sample menu item', 'kivora' ), _x( 'Services', 'Sample menu item', 'kivora' ), _x( 'Contact', 'Sample menu item', 'kivora' ) ) as $kivora_nav_label ) :
			$kivora_nav_attributes = array(
				'label'          => $kivora_nav_label,
				'url'            => '#',
				'kind'           => 'custom',
				'isTopLevelLink' => true,
			);
			// Printed whole, so the block comment stays self-closing in the file.
			echo '<!-- wp:navigation-link ' . wp_json_encode( $kivora_nav_attributes ) . ' /-->' . PHP_EOL; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON block attributes; the label is escaped again when the block renders.
		endforeach;
		?>
		<!-- /wp:navigation -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
