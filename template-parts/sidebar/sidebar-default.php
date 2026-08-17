<?php
/**
 * Default sidebar layout: the Main Sidebar widget area
 * (04-content-areas/10-sidebar-system.md §7).
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_sidebar_classes = 'widget-area kivora-sidebar';

if ( \Kivora\Theme_Settings::get( 'sidebar_sticky' ) ) {
	$kivora_sidebar_classes .= ' kivora-sidebar--sticky';
}
?>
<aside id="secondary" class="<?php echo esc_attr( $kivora_sidebar_classes ); ?>" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'kivora' ); ?>">
	<?php dynamic_sidebar( 'main-sidebar' ); ?>
</aside>
