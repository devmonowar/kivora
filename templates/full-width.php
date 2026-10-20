<?php
/**
 * Template Name: Full Width
 * Template Post Type: page
 *
 * Contained width, no sidebar — the whole reading column belongs to the page
 * (04-content-areas/07-page-system.md §2).
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="kivora-layout kivora-layout--wide">
	<main id="kivora-content" class="kivora-layout__main" tabindex="-1">
		<?php kivora_widget_area( 'before-content' ); ?>

		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content/content', 'page' );

			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;
		endwhile;
		?>

		<?php kivora_widget_area( 'after-content' ); ?>
	</main>
</div>

<?php
get_footer();
