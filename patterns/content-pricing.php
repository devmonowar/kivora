<?php
/**
 * Title: Content: Pricing Plans
 * Slug: kivora/content-pricing
 * Categories: kivora-content
 * Description: Three plans side by side, with the middle one marked as the usual choice.
 * Keywords: pricing, plans, packages, tiers, cost
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_plans = array(
	array(
		'name'     => _x( 'Starter', 'Sample pricing plan name', 'kivora' ),
		'price'    => _x( '£950', 'Sample pricing plan price', 'kivora' ),
		'period'   => _x( 'one-off', 'Sample pricing plan period', 'kivora' ),
		'summary'  => _x( 'For a single site that needs to look after itself.', 'Sample pricing plan summary', 'kivora' ),
		'features' => array(
			_x( 'Half-day discovery call', 'Sample pricing plan feature', 'kivora' ),
			_x( 'Up to five pages', 'Sample pricing plan feature', 'kivora' ),
			_x( 'Contact form and analytics', 'Sample pricing plan feature', 'kivora' ),
			_x( 'Thirty days of fixes', 'Sample pricing plan feature', 'kivora' ),
		),
		'featured' => false,
	),
	array(
		'name'     => _x( 'Standard', 'Sample pricing plan name', 'kivora' ),
		'price'    => _x( '£2,400', 'Sample pricing plan price', 'kivora' ),
		'period'   => _x( 'one-off', 'Sample pricing plan period', 'kivora' ),
		'summary'  => _x( 'What most projects turn out to need.', 'Sample pricing plan summary', 'kivora' ),
		'features' => array(
			_x( 'Discovery week, fixed price after', 'Sample pricing plan feature', 'kivora' ),
			_x( 'Up to twenty pages', 'Sample pricing plan feature', 'kivora' ),
			_x( 'Content migration', 'Sample pricing plan feature', 'kivora' ),
			_x( 'Training session and handover notes', 'Sample pricing plan feature', 'kivora' ),
			_x( 'Ninety days of fixes', 'Sample pricing plan feature', 'kivora' ),
		),
		'featured' => true,
	),
	array(
		'name'     => _x( 'Ongoing', 'Sample pricing plan name', 'kivora' ),
		'price'    => _x( '£180', 'Sample pricing plan price', 'kivora' ),
		'period'   => _x( 'per month', 'Sample pricing plan period', 'kivora' ),
		'summary'  => _x( 'For a site somebody has to keep an eye on.', 'Sample pricing plan summary', 'kivora' ),
		'features' => array(
			_x( 'Core and plugin updates', 'Sample pricing plan feature', 'kivora' ),
			_x( 'Offsite backups, checked monthly', 'Sample pricing plan feature', 'kivora' ),
			_x( 'Uptime and performance reports', 'Sample pricing plan feature', 'kivora' ),
			_x( 'Two hours of changes a month', 'Sample pricing plan feature', 'kivora' ),
		),
		'featured' => false,
	),
);

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'What it costs', 'Sample section heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|sm"}}}} -->
	<p class="has-text-align-center" style="margin-top:var(--wp--preset--spacing--sm)"><?php echo esc_html_x( 'Every price below is the whole price. There is no separate licence, and nothing is billed by the hour without being agreed first.', 'Sample section text', 'kivora' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|xl"},"blockGap":"var:preset|spacing|lg"}},"layout":{"type":"grid","minimumColumnWidth":"18rem"}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--xl)">
		<?php
		foreach ( $kivora_plans as $kivora_plan ) :
			$kivora_border_width = $kivora_plan['featured'] ? '2px' : '1px';
			$kivora_border_color = $kivora_plan['featured'] ? 'primary' : 'border-muted';
			?>
		<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|lg","bottom":"var:preset|spacing|lg","left":"var:preset|spacing|lg","right":"var:preset|spacing|lg"},"blockGap":"var:preset|spacing|sm"},"border":{"width":"<?php echo esc_attr( $kivora_border_width ); ?>","radius":"var:custom|radius|md"}},"borderColor":"<?php echo esc_attr( $kivora_border_color ); ?>","layout":{"type":"constrained"}} -->
		<div class="wp-block-group has-border-color has-<?php echo esc_attr( $kivora_border_color ); ?>-border-color" style="border-width:<?php echo esc_attr( $kivora_border_width ); ?>;border-radius:var(--wp--custom--radius--md);padding-top:var(--wp--preset--spacing--lg);padding-right:var(--wp--preset--spacing--lg);padding-bottom:var(--wp--preset--spacing--lg);padding-left:var(--wp--preset--spacing--lg)">
			<?php if ( $kivora_plan['featured'] ) : ?>
			<!-- wp:paragraph {"textColor":"primary","fontSize":"small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"600"}}} -->
			<p class="has-primary-color has-text-color has-small-font-size" style="font-weight:600;letter-spacing:0.08em;text-transform:uppercase"><?php echo esc_html_x( 'Most projects', 'Sample pricing plan label', 'kivora' ); ?></p>
			<!-- /wp:paragraph -->
			<?php endif; ?>

			<!-- wp:heading {"level":3,"fontSize":"h5"} -->
			<h3 class="wp-block-heading has-h-5-font-size"><?php echo esc_html( $kivora_plan['name'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"h3","style":{"typography":{"fontWeight":"700","lineHeight":"1.1"}}} -->
			<p class="has-h-3-font-size" style="font-weight:700;line-height:1.1"><?php echo esc_html( $kivora_plan['price'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"textColor":"border-muted","fontSize":"small"} -->
			<p class="has-border-muted-color has-text-color has-small-font-size"><?php echo esc_html( $kivora_plan['period'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html( $kivora_plan['summary'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"style":{"spacing":{"margin":{"top":"var:preset|spacing|sm"}}},"fontSize":"small"} -->
			<ul class="wp-block-list has-small-font-size" style="margin-top:var(--wp--preset--spacing--sm)">
				<?php foreach ( $kivora_plan['features'] as $kivora_feature ) : ?>
				<!-- wp:list-item -->
				<li><?php echo esc_html( $kivora_feature ); ?></li>
				<!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->

			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|md"}}}} -->
			<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--md)">
				<!-- wp:button {"backgroundColor":"primary","textColor":"background"} -->
				<div class="wp-block-button"><a href="#" class="wp-block-button__link has-background-color has-primary-background-color has-text-color has-background wp-element-button"><?php echo esc_html_x( 'Ask about this', 'Sample button label', 'kivora' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
