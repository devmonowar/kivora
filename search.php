<?php
/**
 * Search results template.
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
		<header class="kivora-archive-header">
			<?php kivora_breadcrumbs(); ?>

			<h1 class="kivora-archive-header__title">
				<?php
				printf(
					/* translators: %s: search query. */
					esc_html__( 'Search Results for: %s', 'kivora' ),
					'<span>' . esc_html( get_search_query() ) . '</span>'
				);
				?>
			</h1>
		</header>

		<?php kivora_widget_area( 'before-content' ); ?>

		<?php if ( have_posts() ) : ?>
			<div class="<?php echo esc_attr( \Kivora\Blog\Manager::grid_classes() ); ?>">
				<?php
				while ( have_posts() ) :
					the_post();

					/*
					 * content.php is the Loop wrapper and renders the Post Card
					 * (04-content-areas/04-blog-system.md §8). The post type is
					 * deliberately not passed: results can include pages, and
					 * content-page.php is the singular page body, so passing it
					 * here would print whole pages inside the results grid.
					 */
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
