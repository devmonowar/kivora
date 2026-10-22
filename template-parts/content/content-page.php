<?php
/**
 * Post content fragment for the 'page' post type.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Per-page override (04-content-areas/07-page-system.md §4). A visible title
// is dropped on pages built from patterns because the pattern's hero heading
// is the real page title, and a second one would announce it twice.
//
// Hiding it outright left some pages with no h1 at all (a hero pattern that
// opens with h2). Those get a screen-reader-only title instead; pages whose
// content already carries an h1 keep exactly the one heading they wrote.
//
// The same holds when the title is shown: a hero pattern brings its own h1,
// so a visible title above it is printed with the h1's look but not its
// level, and the page still has a single h1.
$kivora_hide_title = (bool) \Kivora\Page\Settings::get( \Kivora\Page\Settings::META_HIDE_TITLE );
$kivora_content_h1 = kivora_content_has_h1( (string) get_post_field( 'post_content', get_the_ID() ) );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'kivora-entry' ); ?>>
	<?php if ( ! $kivora_hide_title ) : ?>
		<?php kivora_breadcrumbs(); ?>

		<header class="kivora-entry__header">
			<?php if ( $kivora_content_h1 ) : ?>
				<?php kivora_entry_title( '<p class="kivora-entry__title kivora-entry__title--plain">', '</p>' ); ?>
			<?php else : ?>
				<?php kivora_entry_title( '<h1 class="kivora-entry__title">', '</h1>' ); ?>
			<?php endif; ?>
		</header>
	<?php elseif ( ! $kivora_content_h1 ) : ?>
		<header class="kivora-entry__header">
			<?php kivora_entry_title( '<h1 class="kivora-entry__title kivora-sr-only">', '</h1>' ); ?>
		</header>
	<?php endif; ?>

	<div class="kivora-entry__content">
		<?php the_content(); ?>
	</div>
</article>
