<?php
/**
 * Title: Content: Three Feature Columns
 * Slug: kivora/content-features-3col
 * Categories: kivora-content
 * Description: Three short feature descriptions side by side.
 * Keywords: features, columns, services, benefits
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_features = array(
	array(
		'title' => _x( 'Fast by default', 'Sample feature title', 'kivora' ),
		'text'  => _x( 'No frameworks, no bundled libraries. Pages ship the markup they need and nothing more.', 'Sample feature text', 'kivora' ),
	),
	array(
		'title' => _x( 'Accessible from day one', 'Sample feature title', 'kivora' ),
		'text'  => _x( 'Keyboard navigation, visible focus, and semantic landmarks are built in rather than bolted on.', 'Sample feature text', 'kivora' ),
	),
	array(
		'title' => _x( 'Yours to change', 'Sample feature title', 'kivora' ),
		'text'  => _x( 'Every color, size, and spacing step is a design token you can edit in one place.', 'Sample feature text', 'kivora' ),
	),
);

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Everything you need, nothing you don&#8217;t', 'Sample section heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|xl"},"blockGap":{"top":"var:preset|spacing|lg","left":"var:preset|spacing|lg"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--xl)">
		<?php foreach ( $kivora_features as $kivora_feature ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3,"fontSize":"h5"} -->
			<h3 class="wp-block-heading has-h-5-font-size"><?php echo esc_html( $kivora_feature['title'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html( $kivora_feature['text'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
