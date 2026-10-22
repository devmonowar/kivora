<?php
/**
 * Title: Content: Guarantee
 * Slug: kivora/content-guarantee
 * Categories: kivora-content
 * Description: A gold-ruled promise card with three reassurances and a call to action.
 * Keywords: guarantee, promise, reassurance, risk, trust, commitment
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_promises = array(
	_x( 'A fixed price agreed before any work starts — it moves only if the brief moves.', 'Sample guarantee text', 'kivora' ),
	_x( 'Thirty days of fixes after launch, answered within one working day.', 'Sample guarantee text', 'kivora' ),
	_x( 'Everything we make is yours: code, content, accounts and documentation.', 'Sample guarantee text', 'kivora' ),
);

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|lg","bottom":"var:preset|spacing|lg","left":"var:preset|spacing|lg","right":"var:preset|spacing|lg"},"blockGap":"var:preset|spacing|sm"},"border":{"top":{"color":"var:preset|color|secondary","width":"4px"},"radius":"var:custom|radius|md"}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignwide has-background-background-color has-background" style="border-top-color:var(--wp--preset--color--secondary);border-top-width:4px;border-radius:var(--wp--custom--radius--md);padding-top:var(--wp--preset--spacing--lg);padding-right:var(--wp--preset--spacing--lg);padding-bottom:var(--wp--preset--spacing--lg);padding-left:var(--wp--preset--spacing--lg)">
		<!-- wp:paragraph {"textColor":"secondary","fontSize":"small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"600"}}} -->
		<p class="has-secondary-color has-text-color has-small-font-size" style="font-weight:600;letter-spacing:0.08em;text-transform:uppercase"><?php echo esc_html_x( 'Our promise', 'Sample section eyebrow', 'kivora' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading"><?php echo esc_html_x( 'If it is not right, we put it right', 'Sample section heading', 'kivora' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:list {"style":{"spacing":{"margin":{"top":"var:preset|spacing|sm"}}}} -->
		<ul class="wp-block-list" style="margin-top:var(--wp--preset--spacing--sm)">
			<?php foreach ( $kivora_promises as $kivora_promise ) : ?>
			<!-- wp:list-item -->
			<li><?php echo esc_html( $kivora_promise ); ?></li>
			<!-- /wp:list-item -->
			<?php endforeach; ?>
		</ul>
		<!-- /wp:list -->

		<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|md"}}}} -->
		<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--md)">
			<!-- wp:button {"backgroundColor":"primary","textColor":"background"} -->
			<div class="wp-block-button"><a href="#" class="wp-block-button__link has-background-color has-primary-background-color has-text-color has-background wp-element-button"><?php echo esc_html_x( 'Start with a conversation', 'Sample button label', 'kivora' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
