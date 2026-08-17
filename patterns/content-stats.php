<?php
/**
 * Title: Content: Statistics Row
 * Slug: kivora/content-stats
 * Categories: kivora-content
 * Description: Four headline numbers with short labels.
 * Keywords: stats, numbers, metrics, results
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_stats = array(
	array(
		'value' => _x( '12 yrs', 'Sample statistic value', 'kivora' ),
		'label' => _x( 'Building for the web', 'Sample statistic label', 'kivora' ),
	),
	array(
		'value' => _x( '240+', 'Sample statistic value', 'kivora' ),
		'label' => _x( 'Projects delivered', 'Sample statistic label', 'kivora' ),
	),
	array(
		'value' => _x( '<50 KB', 'Sample statistic value', 'kivora' ),
		'label' => _x( 'Typical page weight', 'Sample statistic label', 'kivora' ),
	),
	array(
		'value' => _x( '100/100', 'Sample statistic value', 'kivora' ),
		'label' => _x( 'Average performance score', 'Sample statistic label', 'kivora' ),
	),
);

?>
<!-- wp:group {"align":"full","backgroundColor":"primary","textColor":"background","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|lg","left":"var:preset|spacing|lg"}}}} -->
	<div class="wp-block-columns alignwide">
		<?php foreach ( $kivora_stats as $kivora_stat ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"align":"center","fontSize":"h3","style":{"typography":{"fontWeight":"700","lineHeight":"1.2"},"spacing":{"margin":{"bottom":"var:preset|spacing|xxs"}}}} -->
			<p class="has-text-align-center has-h-3-font-size" style="margin-bottom:var(--wp--preset--spacing--xxs);font-weight:700;line-height:1.2"><?php echo esc_html( $kivora_stat['value'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
			<p class="has-text-align-center has-small-font-size"><?php echo esc_html( $kivora_stat['label'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
