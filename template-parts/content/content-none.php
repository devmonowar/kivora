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
	<h1 class="kivora-entry__title"><?php esc_html_e( 'Nothing Found', 'kivora' ); ?></h1>
	<p><?php esc_html_e( 'No content was found. Try a different search.', 'kivora' ); ?></p>
	<?php get_search_form(); ?>
</section>
