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
			<?php
			// A mailto: link opens the mail client, not a tab, so it gets
			// neither target="_blank" nor the new-tab warning.
			$kivora_is_mail = 0 === strpos( $kivora_link['url'], 'mailto:' );
			?>
			<li class="kivora-share__item">
				<?php if ( $kivora_is_mail ) : ?>
				<a class="kivora-share__link" href="<?php echo esc_url( $kivora_link['url'] ); ?>">
					<?php echo esc_html( $kivora_link['label'] ); ?>
				</a>
				<?php else : ?>
				<a
					class="kivora-share__link"
					href="<?php echo esc_url( $kivora_link['url'] ); ?>"
					rel="noopener noreferrer nofollow"
					target="_blank"
				>
					<?php echo esc_html( $kivora_link['label'] ); ?>
					<?php
					/*
					 * These links leave the site in a new tab. The guidelines
					 * require the change of behaviour to be announced to both
					 * sighted and assistive-technology users: the arrow is the
					 * visible warning, and the screen-reader text spells it out
					 * so the accessible name reads
					 * "Twitter (opens in a new tab)".
					 */
					?>
					<span class="kivora-share__external" aria-hidden="true">&#8599;</span>
					<span class="kivora-sr-only"><?php esc_html_e( '(opens in a new tab)', 'kivora' ); ?></span>
				</a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
