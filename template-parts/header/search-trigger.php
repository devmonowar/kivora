<?php
/**
 * Header search trigger: opens the search modal (search-modal.php).
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<button
	type="button"
	class="kivora-search-trigger"
	aria-haspopup="dialog"
	aria-expanded="false"
	aria-controls="kivora-search-modal"
>
	<span class="kivora-sr-only"><?php esc_html_e( 'Open search', 'kivora' ); ?></span>
	<svg class="kivora-search-trigger__icon" viewBox="0 0 20 20" fill="none" aria-hidden="true" focusable="false">
		<circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="2"/>
		<line x1="13.5" y1="13.5" x2="18" y2="18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
	</svg>
</button>
