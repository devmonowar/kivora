<?php
/**
 * Singular post template.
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
		<?php if ( \Kivora\Theme_Settings::get( 'reading_progress_enabled' ) ) : ?>
			<?php /* Purely decorative; screen readers get the article structure itself. */ ?>
			<div class="kivora-reading-progress" aria-hidden="true"><span class="kivora-reading-progress__bar"></span></div>
		<?php endif; ?>

		<?php kivora_widget_area( 'before-content' ); ?>

		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content/content-single' );

			the_post_navigation(
				array(
					'prev_text' => '<span class="kivora-post-nav__label">' . esc_html__( 'Previous', 'kivora' ) . '</span> <span class="kivora-post-nav__title">%title</span>',
					'next_text' => '<span class="kivora-post-nav__label">' . esc_html__( 'Next', 'kivora' ) . '</span> <span class="kivora-post-nav__title">%title</span>',
				)
			);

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
