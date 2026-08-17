<?php
/**
 * Title: Content: Services Grid
 * Slug: kivora/content-services-grid
 * Categories: kivora-content
 * Description: A four-card grid describing what a business offers.
 * Keywords: services, grid, cards, business, offering
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_services = array(
	array(
		'title' => _x( 'Strategy', 'Sample service title', 'kivora' ),
		'text'  => _x( 'We start with the question behind the project, then decide what is actually worth building.', 'Sample service text', 'kivora' ),
	),
	array(
		'title' => _x( 'Design', 'Sample service title', 'kivora' ),
		'text'  => _x( 'Interfaces that stay legible at every size, on every connection, for every visitor.', 'Sample service text', 'kivora' ),
	),
	array(
		'title' => _x( 'Development', 'Sample service title', 'kivora' ),
		'text'  => _x( 'Standards-based front-end work you can hand to any developer a year from now.', 'Sample service text', 'kivora' ),
	),
	array(
		'title' => _x( 'Support', 'Sample service title', 'kivora' ),
		'text'  => _x( 'Updates, monitoring, and a person who answers when something needs attention.', 'Sample service text', 'kivora' ),
	),
);

?>
<!-- wp:group {"align":"full","backgroundColor":"background","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-background-color has-background" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html_x( 'What we do', 'Sample section heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|xl"},"blockGap":"var:preset|spacing|lg"}},"layout":{"type":"grid","minimumColumnWidth":"16rem"}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--xl)">
		<?php foreach ( $kivora_services as $kivora_service ) : ?>
		<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|md","bottom":"var:preset|spacing|md","left":"var:preset|spacing|md","right":"var:preset|spacing|md"}},"border":{"width":"1px","radius":"var:custom|radius|md"}},"borderColor":"border-muted","layout":{"type":"constrained"}} -->
		<div class="wp-block-group has-border-color has-border-muted-border-color" style="border-width:1px;border-radius:var(--wp--custom--radius--md);padding-top:var(--wp--preset--spacing--md);padding-right:var(--wp--preset--spacing--md);padding-bottom:var(--wp--preset--spacing--md);padding-left:var(--wp--preset--spacing--md)">
			<!-- wp:heading {"level":3,"fontSize":"h5"} -->
			<h3 class="wp-block-heading has-h-5-font-size"><?php echo esc_html( $kivora_service['title'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php echo esc_html( $kivora_service['text'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
