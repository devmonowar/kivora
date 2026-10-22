<?php
/**
 * Title: Content: Contact Section
 * Slug: kivora/content-contact
 * Categories: kivora-content
 * Description: Contact details beside a navy call-to-action card, for contact and office pages.
 * Keywords: contact, office, address, phone, email, hours
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_contact_rows = array(
	array(
		'label' => _x( 'Visit', 'Sample contact detail label', 'kivora' ),
		'value' => _x( '14 Harbour Lane, Suite 300, Bristol BS1 5UH', 'Sample contact detail value', 'kivora' ),
	),
	array(
		'label' => _x( 'Call', 'Sample contact detail label', 'kivora' ),
		'value' => _x( '+44 117 496 0210, Monday to Friday', 'Sample contact detail value', 'kivora' ),
	),
	array(
		'label' => _x( 'Write', 'Sample contact detail label', 'kivora' ),
		'value' => _x( 'hello@example.com — we reply within one working day', 'Sample contact detail value', 'kivora' ),
	),
	array(
		'label' => _x( 'Hours', 'Sample contact detail label', 'kivora' ),
		'value' => _x( 'Monday to Friday, 9:00 to 17:30', 'Sample contact detail value', 'kivora' ),
	),
);

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Talk to a person, not a form queue', 'Sample section heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|sm"}}}} -->
	<p class="has-text-align-center" style="margin-top:var(--wp--preset--spacing--sm)"><?php echo esc_html_x( 'Every enquiry below reaches the people who will actually do the work.', 'Sample section text', 'kivora' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|xl"},"blockGap":{"left":"var:preset|spacing|lg"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--xl)">
		<!-- wp:column -->
		<div class="wp-block-column">
			<?php foreach ( $kivora_contact_rows as $kivora_row ) : ?>
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs","padding":{"top":"var:preset|spacing|sm","bottom":"var:preset|spacing|sm"},"margin":{"top":"0","bottom":"0"}},"border":{"bottom":{"color":"var:preset|color|border-muted","width":"1px"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--border-muted);border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--sm)">
				<!-- wp:paragraph {"textColor":"secondary","fontSize":"small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
				<p class="has-secondary-color has-text-color has-small-font-size" style="margin-top:0;margin-bottom:0;font-weight:600;letter-spacing:0.08em;text-transform:uppercase"><?php echo esc_html( $kivora_row['label'] ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
				<p style="margin-top:0;margin-bottom:0"><?php echo esc_html( $kivora_row['value'] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|lg","bottom":"var:preset|spacing|lg","left":"var:preset|spacing|lg","right":"var:preset|spacing|lg"},"blockGap":"var:preset|spacing|sm"},"border":{"radius":"var:custom|radius|md"}},"backgroundColor":"primary","textColor":"background","layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-background-color has-primary-background-color has-text-color has-background" style="border-radius:var(--wp--custom--radius--md);padding-top:var(--wp--preset--spacing--lg);padding-right:var(--wp--preset--spacing--lg);padding-bottom:var(--wp--preset--spacing--lg);padding-left:var(--wp--preset--spacing--lg)">
				<!-- wp:heading {"level":3,"textColor":"secondary"} -->
				<h3 class="wp-block-heading has-secondary-color has-text-color"><?php echo esc_html_x( 'Request a call back', 'Sample section heading', 'kivora' ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html_x( 'Tell us when suits you and a partner of the firm will call — not a sales rep, and never more than once unless you ask.', 'Sample section text', 'kivora' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"fontSize":"h4","style":{"typography":{"fontWeight":"700"}}} -->
				<p class="has-h-4-font-size" style="font-weight:700"><?php echo esc_html_x( '+44 117 496 0210', 'Sample phone number', 'kivora' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|md"}}}} -->
				<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--md)">
					<!-- wp:button {"backgroundColor":"secondary","textColor":"foreground"} -->
					<div class="wp-block-button"><a href="#" class="wp-block-button__link has-foreground-color has-secondary-background-color has-text-color has-background wp-element-button"><?php echo esc_html_x( 'Book a visit', 'Sample button label', 'kivora' ); ?></a></div>
					<!-- /wp:button -->

					<!-- wp:button {"className":"is-style-outline","textColor":"background"} -->
					<div class="wp-block-button is-style-outline"><a href="#" class="wp-block-button__link has-background-color has-text-color has-background wp-element-button"><?php echo esc_html_x( 'Email us instead', 'Sample button label', 'kivora' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
