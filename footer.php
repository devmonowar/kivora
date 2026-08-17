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
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
