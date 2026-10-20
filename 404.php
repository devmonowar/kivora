<?php
/**
 * Not-found template.
 *
 * No sidebar: the 404 page's job is to route the visitor back to real
 * content, so it stays free of secondary columns.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="kivora-layout">
	<main id="kivora-content" class="kivora-layout__main" tabindex="-1">
		<section class="kivora-entry kivora-entry--none">
			<h1 class="kivora-entry__title"><?php esc_html_e( 'Page Not Found', 'kivora' ); ?></h1>
			<p><?php esc_html_e( 'The page you are looking for does not exist. Try a search instead.', 'kivora' ); ?></p>
			<?php get_search_form(); ?>
		</section>
	</main>
</div>

<?php
get_footer();
