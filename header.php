<?php
/**
 * Standard header template.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); // Prints the no-js/js class swap first, see Kivora\Assets\Manager::print_js_detection(). ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="kivora-skip-link" href="#kivora-content"><?php esc_html_e( 'Skip to content', 'kivora' ); ?></a>

<?php
if ( kivora_show_site_chrome() ) :
	// Sentinel element the sticky-header JS observes; leaving the viewport
	// is what triggers the .is-sticky class (04-content-areas/01-header-system.md §5).
	$kivora_header_sticky = (bool) \Kivora\Theme_Settings::get( 'header_sticky' );

	/*
	 * Transparent needs a hero-style backdrop underneath it, otherwise the nav
	 * text is illegible against a plain background. That is the front page by
	 * default, plus any individual page whose own setting opts in
	 * (04-content-areas/07-page-system.md §4).
	 */
	$kivora_header_transparent = ( (bool) \Kivora\Theme_Settings::get( 'header_transparent' ) && is_front_page() )
		|| (bool) \Kivora\Page\Settings::get( \Kivora\Page\Settings::META_TRANSPARENT_HEADER );

	$kivora_header_classes  = 'kivora-site-header';
	$kivora_header_classes .= $kivora_header_sticky ? ' kivora-site-header--sticky' : '';
	$kivora_header_classes .= $kivora_header_transparent ? ' kivora-site-header--transparent' : '';
	?>

	<?php if ( $kivora_header_sticky ) : ?>
		<div class="kivora-header-sentinel" aria-hidden="true"></div>
	<?php endif; ?>

	<header class="<?php echo esc_attr( $kivora_header_classes ); ?>">
		<div class="kivora-container">
			<?php get_template_part( 'template-parts/header/header', 'default' ); ?>
		</div>
	</header>
<?php endif; ?>
