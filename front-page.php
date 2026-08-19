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

/*
 * WordPress picks this template for the front page whichever way the site is
 * configured — a static page *or* the blog index. Only the static page belongs
 * here: on a site that shows posts on the front page, is_home() is true, and
 * every post would otherwise render through content-page.php as a full page
 * entry with its own h1. Hand those over to the posts index -- through
 * locate_template(), so a child theme's home.php is the one that answers.
 */
if ( is_home() ) {
	require locate_template( 'home.php' );
	return;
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
