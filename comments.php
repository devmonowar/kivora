<?php
/**
 * Comment loop template.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="kivora-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="kivora-comments__title">
			<?php
			printf(
				/* translators: %s: comment count. */
				esc_html( _n( '%s Comment', '%s Comments', get_comments_number(), 'kivora' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>

		<ol class="kivora-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php the_comments_pagination(); ?>
	<?php endif; ?>

	<?php if ( comments_open() ) : ?>
		<?php
		// Core opens the form with an h3, which follows the page's h1
		// directly on pages and on posts that have no comments yet.
		comment_form(
			array(
				'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title">',
				'title_reply_after'  => '</h2>',
			)
		);
		?>
	<?php elseif ( get_comments_number() ) : ?>
		<p class="kivora-comments__closed"><?php esc_html_e( 'Comments are closed.', 'kivora' ); ?></p>
	<?php endif; ?>
</div>
