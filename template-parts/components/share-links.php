<?php
/**
 * Social sharing links (04-content-areas/06-single-post-system.md §6).
 *
 * Privacy-first: plain anchors to each network's share endpoint, with no
 * third-party scripts, iframes, or tracking pixels. Nothing loads until the
 * reader actually clicks.
 *
 * Expected $args: none — reads the current post.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_share_links = \Kivora\Post\Manager::get_share_links( get_the_ID() );

if ( ! $kivora_share_links ) {
	return;
}
?>
<nav class="kivora-share" aria-label="<?php esc_attr_e( 'Share this post', 'kivora' ); ?>">
	<h2 class="kivora-share__title"><?php esc_html_e( 'Share', 'kivora' ); ?></h2>

	<ul class="kivora-share__list">
		<?php foreach ( $kivora_share_links as $kivora_link ) : ?>
			<li class="kivora-share__item">
				<a
					class="kivora-share__link"
					href="<?php echo esc_url( $kivora_link['url'] ); ?>"
					rel="noopener noreferrer nofollow"
					target="_blank"
				>
					<?php echo esc_html( $kivora_link['label'] ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
