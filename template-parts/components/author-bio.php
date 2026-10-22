<?php
/**
 * Author Bio box (04-content-areas/06-single-post-system.md §5).
 *
 * Renders nothing unless the author has filled in their biography, per §5
 * ("Automatically displayed if the author has a bio set in their profile").
 *
 * Expected $args: none — reads the current post's author.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_author_id  = (int) get_post_field( 'post_author', get_the_ID() );
$kivora_author_bio = get_the_author_meta( 'description', $kivora_author_id );

if ( ! $kivora_author_bio ) {
	return;
}

$kivora_author_name = get_the_author_meta( 'display_name', $kivora_author_id );
?>
<aside class="kivora-author-bio" aria-label="<?php esc_attr_e( 'About the author', 'kivora' ); ?>">
	<div class="kivora-author-bio__avatar">
		<?php echo get_avatar( $kivora_author_id, 72, '', '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_avatar() returns core-filtered markup. ?>
	</div>

	<div class="kivora-author-bio__body">
		<h2 class="kivora-author-bio__name"><?php echo esc_html( $kivora_author_name ); ?></h2>

		<p class="kivora-author-bio__text"><?php echo esc_html( $kivora_author_bio ); ?></p>

		<a class="kivora-author-bio__link" href="<?php echo esc_url( get_author_posts_url( $kivora_author_id ) ); ?>">
			<?php
			printf(
				/* translators: %s: author display name. */
				esc_html__( 'View all posts by %s', 'kivora' ),
				esc_html( $kivora_author_name )
			);
			?>
		</a>
	</div>
</aside>
