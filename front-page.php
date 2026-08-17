<?php
/**
 * Static front page template.
 *
 * No sidebar: the front page is a landing surface built from patterns
 * (04-content-areas/10-sidebar-system.md §9).
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="kivora-layout kivora-layout--wide">
	<main id="kivora-content" class="kivora-layout__main">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content/content', 'page' );
			endwhile;
		endif;
		?>
	</main>
</div>

<?php
get_footer();
