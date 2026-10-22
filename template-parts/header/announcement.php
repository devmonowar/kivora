<?php
/**
 * Announcement bar: a one-line notice above the site header
 * (04-content-areas/01-header-system.md §9).
 *
 * Rendered only when kivora_has_announcement() passes, so this file holds
 * no logic beyond output and escaping.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_announcement_text = (string) \Kivora\Theme_Settings::get( 'announcement_text' );
$kivora_announcement_link = (string) \Kivora\Theme_Settings::get( 'announcement_link' );
?>
<?php // A named section is a region landmark, so the notice is not stray content outside every landmark. ?>
<section class="kivora-announcement" aria-label="<?php esc_attr_e( 'Announcement', 'kivora' ); ?>">
	<p class="kivora-announcement__text">
		<?php if ( '' !== trim( $kivora_announcement_link ) ) : ?>
			<a class="kivora-announcement__link" href="<?php echo esc_url( $kivora_announcement_link ); ?>"><?php echo esc_html( $kivora_announcement_text ); ?></a>
		<?php else : ?>
			<?php echo esc_html( $kivora_announcement_text ); ?>
		<?php endif; ?>
	</p>
</section>
