<?php
/**
 * Singular page template: contained width with an optional sidebar
 * (04-content-areas/07-page-system.md §2 "Default Template").
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="<?php echo esc_attr( kivora_layout_classes() ); ?>">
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

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
