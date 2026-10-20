<?php
/**
 * Default header layout: branding, primary navigation, and actions.
 *
 * Structural outline per 04-content-areas/01-header-system.md §8:
 * branding -> nav (primary menu) -> actions (search trigger, mobile menu trigger).
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="kivora-site-branding">
	<?php kivora_site_logo_or_name(); ?>
</div>

<nav id="kivora-primary-menu" class="kivora-primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'kivora' ); ?>">
	<?php
	/*
		Visible only inside the mobile overlay: the hamburger that opened it
		sits underneath the overlay, and touch screens have no Escape key.
	*/
	?>
	<button type="button" class="kivora-menu-close" aria-label="<?php esc_attr_e( 'Close menu', 'kivora' ); ?>">×</button>

	<?php
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'kivora-primary-nav__list',
			'fallback_cb'    => false,
			'walker'         => new \Kivora\Navigation\Walker(),
		)
	);
	?>
</nav>

<div class="kivora-header-actions">
	<?php get_template_part( 'template-parts/header/search-trigger' ); ?>

	<button
		type="button"
		class="kivora-menu-toggle"
		aria-expanded="false"
		aria-controls="kivora-primary-menu"
	>
		<span class="kivora-sr-only"><?php esc_html_e( 'Toggle menu', 'kivora' ); ?></span>
		<svg class="kivora-menu-toggle__icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false">
			<line x1="2" y1="5" x2="18" y2="5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			<line x1="2" y1="10" x2="18" y2="10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			<line x1="2" y1="15" x2="18" y2="15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
		</svg>
	</button>
</div>

<?php get_template_part( 'template-parts/header/search-modal' ); ?>
