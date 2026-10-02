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

	// Shared with the body class that reserves space for the overlay — see
	// kivora_has_transparent_header().
	$kivora_header_transparent = kivora_has_transparent_header();

	// Header layout (standard, centered, stacked): clamped to the known list
	// so a hand-edited option can never emit an unknown class.
	$kivora_header_layout = (string) \Kivora\Theme_Settings::get( 'header_layout' );

	if ( ! in_array( $kivora_header_layout, array( 'standard', 'centered', 'stacked' ), true ) ) {
		$kivora_header_layout = 'standard';
	}

	$kivora_header_classes  = 'kivora-site-header';
	$kivora_header_classes .= ' kivora-site-header--layout-' . $kivora_header_layout;
	$kivora_header_classes .= $kivora_header_sticky ? ' kivora-site-header--sticky' : '';
	$kivora_header_classes .= $kivora_header_transparent ? ' kivora-site-header--transparent' : '';
	?>

	<?php if ( kivora_has_announcement() ) : ?>
		<?php get_template_part( 'template-parts/header/announcement' ); ?>
	<?php endif; ?>

	<?php if ( $kivora_header_sticky ) : ?>
		<div class="kivora-header-sentinel" aria-hidden="true"></div>
	<?php endif; ?>

	<header class="<?php echo esc_attr( $kivora_header_classes ); ?>">
		<div class="kivora-container">
			<?php get_template_part( 'template-parts/header/header', 'default' ); ?>
		</div>
	</header>
<?php endif; ?>
