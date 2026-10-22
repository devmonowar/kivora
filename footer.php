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
		<?php
		/*
			The footer is a section the theme defines, and an unnamed landmark,
			so it opens with a heading as the accessibility-ready guidelines ask;
			hidden visually because the footer's own design makes it obvious.
		*/
		?>
		<h2 class="kivora-sr-only"><?php esc_html_e( 'Footer', 'kivora' ); ?></h2>

		<div class="kivora-container">
			<?php get_template_part( 'template-parts/footer/footer', 'default' ); ?>
		</div>

		<?php
		/*
			Hidden until script reveals it past the first screen: without
			JavaScript it never appears, and its label is translated here in
			PHP so no script localization is needed. It is fixed-position, so
			it sits inside the footer landmark only to belong to one.
		*/
		?>
		<button type="button" class="kivora-back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'kivora' ); ?>" hidden>↑</button>
	</footer>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
