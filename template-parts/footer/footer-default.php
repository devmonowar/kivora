<?php
/**
 * Default footer layout: widget columns, footer navigation, and the
 * copyright bottom bar (04-content-areas/02-footer-system.md §2).
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_footer_columns = \Kivora\Footer\Manager::get_active_columns();
?>

<?php if ( $kivora_footer_columns ) : ?>
	<?php // The grid is auto-fit, so the column count follows the active areas without a hardcoded value (02-footer-system.md §3, §8). ?>
	<div class="kivora-footer-widgets">
		<?php foreach ( $kivora_footer_columns as $kivora_footer_column ) : ?>
			<div class="kivora-footer-widgets__column">
				<?php dynamic_sidebar( $kivora_footer_column ); ?>
			</div>
		<?php endforeach; ?>
	</div>
<?php endif; ?>

<div class="kivora-footer-bottom">
	<?php if ( has_nav_menu( 'footer' ) ) : ?>
		<nav class="kivora-footer-nav" aria-label="<?php esc_attr_e( 'Footer', 'kivora' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'kivora-footer-nav__list',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>
	<?php endif; ?>

	<p class="kivora-copyright">
		<?php echo esc_html( \Kivora\Footer\Manager::get_copyright_text() ); ?>
	</p>
</div>

<?php
/**
 * Fires after the footer copyright markup, allowing child themes and plugins
 * to append additional footer content.
 *
 * @since 1.0.0
 */
do_action( 'kivora/footer/after_copyright' );
