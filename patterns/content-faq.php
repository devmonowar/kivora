<?php
/**
 * Title: Content: Frequently Asked Questions
 * Slug: kivora/content-faq
 * Categories: kivora-content
 * Description: Collapsible question-and-answer pairs built on the core Details block.
 * Keywords: faq, questions, answers, accordion, details
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_faqs = array(
	array(
		'question' => _x( 'Do I need a page builder plugin?', 'Sample FAQ question', 'kivora' ),
		'answer'   => _x( 'No. Every layout in this theme is built from core WordPress blocks, so the block editor is the only tool you need.', 'Sample FAQ answer', 'kivora' ),
	),
	array(
		'question' => _x( 'Can I change the colors and fonts?', 'Sample FAQ question', 'kivora' ),
		'answer'   => _x( 'Yes. Colors, spacing, and type sizes are design tokens you can edit in the Styles panel — every pattern picks the change up automatically.', 'Sample FAQ answer', 'kivora' ),
	),
	array(
		'question' => _x( 'Will this work with my existing content?', 'Sample FAQ question', 'kivora' ),
		'answer'   => _x( 'It should. The theme follows the standard WordPress template hierarchy and styles core blocks, classic content, and widgets alike.', 'Sample FAQ answer', 'kivora' ),
	),
	array(
		'question' => _x( 'Is anything held back for a paid version?', 'Sample FAQ question', 'kivora' ),
		'answer'   => _x( 'No. There is no pro tier and no upgrade prompts — the whole theme is free and GPL-licensed.', 'Sample FAQ answer', 'kivora' ),
	),
);

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Questions we hear often', 'Sample section heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|xl"},"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--xl)">
		<?php foreach ( $kivora_faqs as $kivora_faq ) : ?>
		<!-- wp:details {"style":{"spacing":{"padding":{"top":"var:preset|spacing|sm","bottom":"var:preset|spacing|sm","left":"var:preset|spacing|md","right":"var:preset|spacing|md"}},"border":{"width":"1px","radius":"var:custom|radius|sm"}},"borderColor":"border-muted"} -->
		<details class="wp-block-details has-border-color has-border-muted-border-color" style="border-width:1px;border-radius:var(--wp--custom--radius--sm);padding-top:var(--wp--preset--spacing--sm);padding-right:var(--wp--preset--spacing--md);padding-bottom:var(--wp--preset--spacing--sm);padding-left:var(--wp--preset--spacing--md)"><summary><?php echo esc_html( $kivora_faq['question'] ); ?></summary>
			<!-- wp:paragraph -->
			<p><?php echo esc_html( $kivora_faq['answer'] ); ?></p>
			<!-- /wp:paragraph -->
		</details>
		<!-- /wp:details -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
