<?php
/**
 * Fallback template (required by WordPress).
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$kivora_featured_id = ( is_home() && ! is_paged() ) ? \Kivora\Blog\Manager::get_featured_post_id() : 0;
?>

<div class="<?php echo esc_attr( kivora_layout_classes( true ) ); ?>">
	<main id="kivora-content" class="kivora-layout__main" tabindex="-1">
		<?php
		/*
		 * Every page needs exactly one h1. The blog index has no archive title
		 * of its own, so it takes the posts page's title (or a sensible
		 * fallback when posts are shown on the front page).
		 */
		if ( is_home() ) :
			$kivora_posts_page  = (int) get_option( 'page_for_posts' );
			$kivora_index_title = $kivora_posts_page ? get_the_title( $kivora_posts_page ) : __( 'Latest posts', 'kivora' );
			?>
			<header class="kivora-archive-header">
				<h1 class="kivora-archive-header__title"><?php echo esc_html( $kivora_index_title ); ?></h1>
			</header>
		<?php endif; ?>

		<?php kivora_widget_area( 'before-content' ); ?>

		<?php if ( $kivora_featured_id ) : ?>
			<?php get_template_part( 'template-parts/components/post-card-featured', null, array( 'post_id' => $kivora_featured_id ) ); ?>
		<?php endif; ?>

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
		<?php elseif ( ! $kivora_featured_id ) : ?>
			<?php
			/*
			 * Only when the page really is empty. On a site with one published
			 * post that post is the Featured Post, so it renders as the card
			 * above and is excluded from this loop -- which used to print
			 * "Nothing Found" directly underneath it.
			 */
			get_template_part( 'template-parts/content/content', 'none' );
			?>
		<?php endif; ?>

		<?php kivora_widget_area( 'after-content' ); ?>
	</main>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
