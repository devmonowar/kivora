<?php
/**
 * Standard footer template.
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php if ( kivora_show_site_chrome() ) : ?>
	<footer class="kivora-site-footer">
		<div class="kivora-container">
			<?php get_template_part( 'template-parts/footer/footer', 'default' ); ?>
		</div>
	</footer>

	<?php
	/*
		Hidden until script reveals it past the first screen: without
		JavaScript it never appears, and its label is translated here in
		PHP so no script localization is needed.
	*/
	?>
	<button type="button" class="kivora-back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'kivora' ); ?>" hidden>↑</button>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
