<?php
/**
 * Header search modal (04-content-areas/08-search-system.md §2, §5).
 *
 * Hidden by default; the JS-disabled fallback below keeps search reachable
 * for users without JavaScript, since the trigger button above requires JS
 * to open this dialog (04-content-areas/01-header-system.md §10 "Don't
 * break the navigation menu for users without JavaScript" — search itself
 * is progressive enhancement per 08-search-system.md §4, so a <noscript>
 * fallback is sufficient here rather than a no-js CSS reveal).
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div
	id="kivora-search-modal"
	class="kivora-search-modal"
	role="dialog"
	aria-modal="true"
	aria-label="<?php esc_attr_e( 'Search this site', 'kivora' ); ?>"
	hidden
>
	<div class="kivora-search-modal__panel">
		<button type="button" class="kivora-search-modal__close">
			<span class="kivora-sr-only"><?php esc_html_e( 'Close search', 'kivora' ); ?></span>
			<span aria-hidden="true">&times;</span>
		</button>

		<?php get_search_form(); ?>

		<?php if ( \Kivora\Theme_Settings::get( 'live_search_enabled' ) ) : ?>
			<p class="kivora-search-modal__status kivora-sr-only" role="status"></p>
			<div class="kivora-search-modal__results"></div>
		<?php endif; ?>
	</div>
</div>

<noscript>
	<div class="kivora-search-modal kivora-search-modal--noscript">
		<div class="kivora-search-modal__panel">
			<?php get_search_form(); ?>
		</div>
	</div>
</noscript>
