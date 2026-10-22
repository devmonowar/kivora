<?php
/**
 * Title: Content: Case Results
 * Slug: kivora/content-results
 * Categories: kivora-content
 * Description: A navy results band with a client quote and three gold outcome figures.
 * Keywords: results, case study, quote, outcomes, numbers, proof
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_result_figures = array(
	array(
		'number' => _x( '38%', 'Sample result figure', 'kivora' ),
		'label'  => _x( 'More enquiries in the first quarter after launch', 'Sample result label', 'kivora' ),
	),
	array(
		'number' => _x( '1.9s', 'Sample result figure', 'kivora' ),
		'label'  => _x( 'Median page load, measured on a mid-range phone', 'Sample result label', 'kivora' ),
	),
	array(
		'number' => _x( '6 wks', 'Sample result figure', 'kivora' ),
		'label'  => _x( 'From first call to a site the client could edit', 'Sample result label', 'kivora' ),
	),
);

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"backgroundColor":"primary","textColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:paragraph {"align":"center","textColor":"secondary","fontSize":"small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"600"}}} -->
	<p class="has-text-align-center has-secondary-color has-text-color has-small-font-size" style="font-weight:600;letter-spacing:0.08em;text-transform:uppercase"><?php echo esc_html_x( 'Client results', 'Sample section eyebrow', 'kivora' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:quote {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|md"}}}} -->
	<blockquote class="wp-block-quote has-text-align-center" style="margin-top:var(--wp--preset--spacing--md)">
		<!-- wp:paragraph {"fontSize":"h4"} -->
		<p class="has-h-4-font-size"><?php echo esc_html_x( 'They rebuilt the site without rebuilding our team. Editors publish on their own now, and the phone rings more than it did.', 'Sample testimonial quote', 'kivora' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"fontSize":"small"} -->
		<cite class="has-small-font-size"><?php echo esc_html_x( 'Operations Director, regional law firm', 'Sample testimonial attribution', 'kivora' ); ?></cite>
		<!-- /wp:paragraph -->
	</blockquote>
	<!-- /wp:quote -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|xl"},"blockGap":"var:preset|spacing|lg"}},"layout":{"type":"grid","minimumColumnWidth":"14rem"}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--xl)">
		<?php foreach ( $kivora_result_figures as $kivora_figure ) : ?>
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"align":"center","textColor":"secondary","fontSize":"h2","style":{"typography":{"fontWeight":"700","lineHeight":"1.1"}}} -->
			<p class="has-text-align-center has-secondary-color has-text-color has-h-2-font-size" style="font-weight:700;line-height:1.1"><?php echo esc_html( $kivora_figure['number'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
			<p class="has-text-align-center has-small-font-size"><?php echo esc_html( $kivora_figure['label'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|lg"}}}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--lg)">
		<!-- wp:button {"backgroundColor":"secondary","textColor":"foreground"} -->
		<div class="wp-block-button"><a href="#" class="wp-block-button__link has-foreground-color has-secondary-background-color has-text-color has-background wp-element-button"><?php echo esc_html_x( 'Read the case study', 'Sample button label', 'kivora' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
