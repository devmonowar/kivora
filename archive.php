<?php
/**
 * Archive template.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="<?php echo esc_attr( kivora_layout_classes( true ) ); ?>">
	<main id="kivora-content" class="kivora-layout__main" tabindex="-1">
		<?php get_template_part( 'template-parts/content/archive-header' ); ?>

		<?php kivora_widget_area( 'before-content' ); ?>

		<?php if ( have_posts() ) : ?>
			<div class="<?php echo esc_attr( \Kivora\Blog\Manager::grid_classes() ); ?>">
				<?php
				while ( have_posts() ) :
					the_post();
					// See search.php: content.php is the Loop wrapper; passing
					// the post type would pull in the singular page body.
					get_template_part( 'template-parts/content/content' );
				endwhile;
				?>
			</div>

			<?php \Kivora\Blog\Manager::render_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
		<?php endif; ?>

		<?php kivora_widget_area( 'after-content' ); ?>
	</main>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
