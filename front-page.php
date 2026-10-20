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

/*
 * A static front page with an assigned page template (Full Width, Full Width
 * (Stretched), Landing Page) renders through that template. WordPress checks
 * front-page.php before the page's own template, so without this handoff the
 * assignment is silently ignored and full-bleed landing content gets boxed
 * inside the wide container below. Through locate_template(), so a child
 * theme's override is the one that answers -- the same delegation as the
 * is_home() handoff above. A page with no template assigned, or whose
 * template file is gone, falls through to the wide markup underneath.
 */
$kivora_front_template = get_page_template_slug( get_queried_object_id() );

if ( $kivora_front_template ) {
	$kivora_located = locate_template( $kivora_front_template );

	if ( '' !== $kivora_located ) {
		require $kivora_located;
		return;
	}
}

get_header();
?>

<div class="kivora-layout kivora-layout--wide">
	<main id="kivora-content" class="kivora-layout__main" tabindex="-1">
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
