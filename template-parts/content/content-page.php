<?php
/**
 * Post content fragment for the 'page' post type.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Per-page override (04-content-areas/07-page-system.md §4). The heading is
// dropped entirely rather than visually hidden: on a page built from patterns
// the pattern's own hero heading is the real page title, so keeping a second
// one for screen readers would announce the title twice.
$kivora_hide_title = (bool) \Kivora\Page\Settings::get( \Kivora\Page\Settings::META_HIDE_TITLE );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'kivora-entry' ); ?>>
	<?php if ( ! $kivora_hide_title ) : ?>
		<?php kivora_breadcrumbs(); ?>

		<header class="kivora-entry__header">
			<?php kivora_entry_title( '<h1 class="kivora-entry__title">', '</h1>' ); ?>
		</header>
	<?php endif; ?>

	<div class="kivora-entry__content">
		<?php the_content(); ?>
	</div>
</article>
