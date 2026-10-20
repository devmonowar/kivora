<?php
/**
 * Template Name: Landing Page
 * Template Post Type: page
 *
 * Edge-to-edge, with the site header and footer suppressed so a conversion
 * page offers no competing exits (04-content-areas/07-page-system.md §2).
 * wp_head() and wp_footer() still run, so plugins and scripts are unaffected.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="kivora-content" class="kivora-layout--stretched" tabindex="-1">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content/content', 'page' );
	endwhile;
	?>
</main>

<?php
get_footer();
