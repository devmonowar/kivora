<?php
/**
 * Template Name: Full Width (Stretched)
 * Template Post Type: page
 *
 * Edge-to-edge browser width with no container, for page-builder content and
 * full-bleed block layouts (04-content-areas/07-page-system.md §2).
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

		if ( comments_open() || get_comments_number() ) :
			comments_template();
		endif;
	endwhile;
	?>
</main>

<?php
get_footer();
