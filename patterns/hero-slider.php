<?php
/**
 * Title: Hero: Fullwidth Slider
 * Slug: kivora/hero-slider
 * Categories: kivora-hero
 * Description: A fullwidth three-slide hero over photographs, with a navy overlay and gold calls to action.
 * Keywords: hero, slider, carousel, banner, slideshow, fullwidth
 * Viewport Width: 1440
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Bundled CC0 photographs (see readme.txt): a gradient primary scrim
// (cover-hero-slider.css) carries the text contrast, so the images stay
// decorative and interchangeable.
$kivora_slides = array(
	array(
		'image'   => 'assets/images/hero-slide-office.jpg',
		'eyebrow' => _x( 'Design and build', 'Sample hero eyebrow', 'kivora' ),
		'heading' => _x( 'Websites that win the work', 'Sample hero heading', 'kivora' ),
		'text'    => _x( 'Clear, fast sites for small teams — designed, built, and handed over with notes your editors will actually read.', 'Sample hero text', 'kivora' ),
		'primary' => _x( 'Start a project', 'Sample button label', 'kivora' ),
		'second'  => _x( 'See our work', 'Sample button label', 'kivora' ),
	),
	array(
		'image'   => 'assets/images/hero-slide-desk.jpg',
		'eyebrow' => _x( 'How we work', 'Sample hero eyebrow', 'kivora' ),
		'heading' => _x( 'Fixed price, fixed scope', 'Sample hero heading', 'kivora' ),
		'text'    => _x( 'We quote after the discovery week, when we both know what is being built. The number does not move afterwards.', 'Sample hero text', 'kivora' ),
		'primary' => _x( 'How we price', 'Sample button label', 'kivora' ),
		'second'  => _x( 'Read the FAQ', 'Sample button label', 'kivora' ),
	),
	array(
		'image'   => 'assets/images/hero-slide-city.jpg',
		'eyebrow' => _x( 'After launch', 'Sample hero eyebrow', 'kivora' ),
		'heading' => _x( 'Kept fast, month after month', 'Sample hero heading', 'kivora' ),
		'text'    => _x( 'Updates, backups, and a person who answers — the site stays as quick as the day it launched.', 'Sample hero text', 'kivora' ),
		'primary' => _x( 'Ask about care', 'Sample button label', 'kivora' ),
		'second'  => _x( 'Read client results', 'Sample button label', 'kivora' ),
	),
);

?>
<!-- wp:group {"align":"full","className":"kivora-hero-slider","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull kivora-hero-slider">
	<!-- wp:group {"align":"full","className":"kivora-hero-slider__track","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignfull kivora-hero-slider__track">
		<?php
		foreach ( $kivora_slides as $kivora_index => $kivora_slide ) :
			$kivora_photo = get_theme_file_uri( $kivora_slide['image'] );
			// One h1 per page: the opening slide carries it, the rest use h2.
			$kivora_level = 0 === $kivora_index ? 1 : 2;
			$kivora_tag   = 0 === $kivora_index ? 'h1' : 'h2';
			?>
		<!-- wp:cover {"url":"<?php echo esc_url( $kivora_photo ); ?>","dimRatio":80,"overlayColor":"primary","isUserOverlayColor":true,"minHeight":92,"minHeightUnit":"vh","contentPosition":"center center","className":"kivora-hero-slider__slide","layout":{"type":"constrained"}} -->
		<div class="wp-block-cover kivora-hero-slider__slide" style="min-height:92vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( $kivora_photo ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-primary-background-color has-background-dim-80 has-background-dim"></span><div class="wp-block-cover__inner-container">
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"small","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"600"}}} -->
			<p class="has-secondary-color has-text-color has-small-font-size" style="font-weight:600;letter-spacing:0.08em;text-transform:uppercase"><?php echo esc_html( $kivora_slide['eyebrow'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":<?php echo (int) $kivora_level; ?>,"textColor":"background"} -->
			<<?php echo esc_attr( $kivora_tag ); ?> class="wp-block-heading has-background-color has-text-color"><?php echo esc_html( $kivora_slide['heading'] ); ?></<?php echo esc_attr( $kivora_tag ); ?>>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"background"} -->
			<p class="has-background-color has-text-color"><?php echo esc_html( $kivora_slide['text'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|md"}}}} -->
			<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--md)">
				<!-- wp:button {"backgroundColor":"secondary","textColor":"foreground"} -->
				<div class="wp-block-button"><a href="#" class="wp-block-button__link has-foreground-color has-secondary-background-color has-text-color has-background wp-element-button"><?php echo esc_html( $kivora_slide['primary'] ); ?></a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-outline","textColor":"background"} -->
				<div class="wp-block-button is-style-outline"><a href="#" class="wp-block-button__link has-background-color has-text-color has-background wp-element-button"><?php echo esc_html( $kivora_slide['second'] ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div></div>
		<!-- /wp:cover -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
