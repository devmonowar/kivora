<?php
/**
 * Title: Content: Work Grid
 * Slug: kivora/content-work-grid
 * Categories: kivora-content
 * Description: Six recent pieces of work in an image grid, each with a short caption.
 * Keywords: work, portfolio, projects, case studies, gallery, grid
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_placeholder = get_theme_file_uri( 'assets/images/placeholder.svg' );

$kivora_work = array(
	array(
		'title' => _x( 'Riverside Trust', 'Sample project title', 'kivora' ),
		'text'  => _x( 'A grant-funded charity, and the twelve documents nobody could find.', 'Sample project text', 'kivora' ),
	),
	array(
		'title' => _x( 'Harbour Press', 'Sample project title', 'kivora' ),
		'text'  => _x( 'Twelve stories a day, filed by editors who had stopped fighting the editor.', 'Sample project text', 'kivora' ),
	),
	array(
		'title' => _x( 'Meadow Lane School', 'Sample project title', 'kivora' ),
		'text'  => _x( 'One term to replace a site that only worked on the office computer.', 'Sample project text', 'kivora' ),
	),
	array(
		'title' => _x( 'Kestrel Tools', 'Sample project title', 'kivora' ),
		'text'  => _x( 'A product catalogue that had lived in a spreadsheet since 2009.', 'Sample project text', 'kivora' ),
	),
	array(
		'title' => _x( 'Ashgrove Clinic', 'Sample project title', 'kivora' ),
		'text'  => _x( 'Appointments, directions, and nothing else competing for attention.', 'Sample project text', 'kivora' ),
	),
	array(
		'title' => _x( 'Fell & Field', 'Sample project title', 'kivora' ),
		'text'  => _x( 'A small producer who needed the shop to look like the packaging.', 'Sample project text', 'kivora' ),
	),
);

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html_x( 'Recent work', 'Sample section heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|xl"},"blockGap":"var:preset|spacing|lg"}},"layout":{"type":"grid","minimumColumnWidth":"18rem"}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--xl)">
		<?php foreach ( $kivora_work as $kivora_project ) : ?>
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"var:custom|radius|md"}}} -->
			<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( $kivora_placeholder ); ?>" alt="" style="border-radius:var(--wp--custom--radius--md)"/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3,"fontSize":"h5","style":{"spacing":{"margin":{"top":"var:preset|spacing|sm","bottom":"var:preset|spacing|xxs"}}}} -->
			<h3 class="wp-block-heading has-h-5-font-size" style="margin-top:var(--wp--preset--spacing--sm);margin-bottom:var(--wp--preset--spacing--xxs)"><?php echo esc_html( $kivora_project['title'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php echo esc_html( $kivora_project['text'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
