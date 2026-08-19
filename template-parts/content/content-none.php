<?php
/**
 * Content fragment shown when no posts are found.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="kivora-entry kivora-entry--none">
	<?php
	/*
	 * h2, not h1: every template that reaches this fragment -- archive.php,
	 * search.php and index.php -- has already printed the page's one h1 above
	 * it, so a heading here made two of them on an accessibility-ready theme.
	 */
	?>
	<h2 class="kivora-entry__title"><?php esc_html_e( 'Nothing Found', 'kivora' ); ?></h2>
	<p><?php esc_html_e( 'No content was found. Try a different search.', 'kivora' ); ?></p>
	<?php get_search_form(); ?>
</section>
