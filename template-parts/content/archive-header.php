<?php
/**
 * Archive Header component (04-content-areas/05-archive-system.md §2).
 *
 * Identifies the current archive context: category/tag term description,
 * or author bio + post count, in addition to the standard archive title.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<header class="kivora-archive-header">
	<?php kivora_breadcrumbs(); ?>

	<?php the_archive_title( '<h1 class="kivora-archive-header__title">', '</h1>' ); ?>
	<?php the_archive_description( '<div class="kivora-archive-header__description">', '</div>' ); ?>

	<?php if ( is_author() ) : ?>
		<?php $kivora_author = get_queried_object(); ?>
		<div class="kivora-archive-header__author">
			<?php echo get_avatar( $kivora_author->ID, 96 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_avatar() returns core-filtered markup. ?>

			<?php if ( get_the_author_meta( 'description', $kivora_author->ID ) ) : ?>
				<p class="kivora-archive-header__author-bio">
					<?php echo esc_html( get_the_author_meta( 'description', $kivora_author->ID ) ); ?>
				</p>
			<?php endif; ?>

			<p class="kivora-archive-header__author-count">
				<?php
				printf(
					/* translators: %s: number of posts by this author. */
					esc_html( _n( '%s post', '%s posts', count_user_posts( $kivora_author->ID ), 'kivora' ) ),
					esc_html( number_format_i18n( count_user_posts( $kivora_author->ID ) ) )
				);
				?>
			</p>
		</div>
	<?php endif; ?>
</header>
