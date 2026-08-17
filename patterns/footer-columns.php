<?php
/**
 * Title: Footer: Four Columns
 * Slug: kivora/footer-columns
 * Categories: kivora-footer
 * Description: A four-column footer with link lists and a copyright line.
 * Keywords: footer, columns, links, sitemap
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_footer_groups = array(
	array(
		'title' => _x( 'Services', 'Sample footer column title', 'kivora' ),
		'links' => array(
			_x( 'Strategy', 'Sample footer link', 'kivora' ),
			_x( 'Design', 'Sample footer link', 'kivora' ),
			_x( 'Development', 'Sample footer link', 'kivora' ),
		),
	),
	array(
		'title' => _x( 'Company', 'Sample footer column title', 'kivora' ),
		'links' => array(
			_x( 'About', 'Sample footer link', 'kivora' ),
			_x( 'Careers', 'Sample footer link', 'kivora' ),
			_x( 'Contact', 'Sample footer link', 'kivora' ),
		),
	),
	array(
		'title' => _x( 'Resources', 'Sample footer column title', 'kivora' ),
		'links' => array(
			_x( 'Blog', 'Sample footer link', 'kivora' ),
			_x( 'Documentation', 'Sample footer link', 'kivora' ),
			_x( 'Support', 'Sample footer link', 'kivora' ),
		),
	),
	array(
		'title' => _x( 'Legal', 'Sample footer column title', 'kivora' ),
		'links' => array(
			_x( 'Privacy policy', 'Sample footer link', 'kivora' ),
			_x( 'Terms of service', 'Sample footer link', 'kivora' ),
			_x( 'Accessibility', 'Sample footer link', 'kivora' ),
		),
	),
);

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}},"border":{"top":{"width":"1px"}}},"borderColor":"border-muted","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-border-color has-border-muted-border-color" style="border-top-width:1px;padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|lg","left":"var:preset|spacing|lg"}}}} -->
	<div class="wp-block-columns alignwide">
		<?php foreach ( $kivora_footer_groups as $kivora_group ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":2,"fontSize":"base","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.05em"}}} -->
			<h2 class="wp-block-heading has-base-font-size" style="letter-spacing:0.05em;text-transform:uppercase"><?php echo esc_html( $kivora_group['title'] ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"is-style-kivora-plain","style":{"spacing":{"margin":{"top":"var:preset|spacing|sm"}}}} -->
			<ul class="wp-block-list is-style-kivora-plain" style="margin-top:var(--wp--preset--spacing--sm)">
				<?php foreach ( $kivora_group['links'] as $kivora_link ) : ?>
				<!-- wp:list-item -->
				<li><?php echo esc_html( $kivora_link ); ?></li>
				<!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->

	<!-- wp:separator {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|md"}}}} -->
	<hr class="wp-block-separator alignwide has-alpha-channel-opacity" style="margin-top:var(--wp--preset--spacing--xl);margin-bottom:var(--wp--preset--spacing--md)"/>
	<!-- /wp:separator -->

	<!-- wp:paragraph {"align":"center","textColor":"border-muted","fontSize":"small"} -->
	<p class="has-text-align-center has-border-muted-color has-text-color has-small-font-size"><?php echo esc_html( sprintf( /* translators: 1: current year, 2: site name. */ _x( '&copy; %1$s %2$s. All rights reserved.', 'Sample footer copyright', 'kivora' ), wp_date( 'Y' ), get_bloginfo( 'name', 'display' ) ) ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
