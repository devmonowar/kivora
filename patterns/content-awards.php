<?php
/**
 * Title: Content: Awards Row
 * Slug: kivora/content-awards
 * Categories: kivora-content
 * Description: Four certifications and awards in bordered badges, for trust beside the pitch.
 * Keywords: awards, certifications, badges, trust, accreditation, recognition
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_awards = array(
	array(
		'mark'  => _x( 'ISO', 'Sample award badge mark', 'kivora' ),
		'title' => _x( 'ISO 27001 certified', 'Sample award title', 'kivora' ),
		'note'  => _x( 'Audited every year since 2021', 'Sample award note', 'kivora' ),
	),
	array(
		'mark'  => _x( 'TOP', 'Sample award badge mark', 'kivora' ),
		'title' => _x( 'Regional Business Awards', 'Sample award title', 'kivora' ),
		'note'  => _x( 'Finalist, professional services 2025', 'Sample award note', 'kivora' ),
	),
	array(
		'mark'  => _x( '5/5', 'Sample award badge mark', 'kivora' ),
		'title' => _x( 'Rated five stars', 'Sample award title', 'kivora' ),
		'note'  => _x( 'Across forty verified client reviews', 'Sample award note', 'kivora' ),
	),
	array(
		'mark'  => _x( '10+', 'Sample award badge mark', 'kivora' ),
		'title' => _x( 'Ten years in practice', 'Sample award title', 'kivora' ),
		'note'  => _x( 'Same partners since the first day', 'Sample award note', 'kivora' ),
	),
);

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Independently recognised', 'Sample section heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|sm"}}}} -->
	<p class="has-text-align-center" style="margin-top:var(--wp--preset--spacing--sm)"><?php echo esc_html_x( 'Do not take our word for any of this — these people checked.', 'Sample section text', 'kivora' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|xl"},"blockGap":"var:preset|spacing|md"}},"layout":{"type":"grid","minimumColumnWidth":"14rem"}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--xl)">
		<?php foreach ( $kivora_awards as $kivora_award ) : ?>
		<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|md","bottom":"var:preset|spacing|md","left":"var:preset|spacing|md","right":"var:preset|spacing|md"},"blockGap":"var:preset|spacing|xs"},"border":{"width":"1px","radius":"var:custom|radius|md"}},"borderColor":"border-muted","layout":{"type":"constrained"}} -->
		<div class="wp-block-group has-border-color has-border-muted-border-color" style="border-width:1px;border-radius:var(--wp--custom--radius--md);padding-top:var(--wp--preset--spacing--md);padding-right:var(--wp--preset--spacing--md);padding-bottom:var(--wp--preset--spacing--md);padding-left:var(--wp--preset--spacing--md)">
			<!-- wp:paragraph {"textColor":"primary","fontSize":"h3","style":{"typography":{"fontWeight":"700","lineHeight":"1.1"},"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
			<p class="has-primary-color has-text-color has-h-3-font-size" style="margin-top:0;margin-bottom:0;font-weight:700;line-height:1.1"><?php echo esc_html( $kivora_award['mark'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
			<p style="margin-top:0;margin-bottom:0;font-weight:600"><?php echo esc_html( $kivora_award['title'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
			<p class="has-small-font-size" style="margin-top:0;margin-bottom:0"><?php echo esc_html( $kivora_award['note'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
