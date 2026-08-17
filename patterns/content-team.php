<?php
/**
 * Title: Content: Team Members
 * Slug: kivora/content-team
 * Categories: kivora-content
 * Description: Three team members with a photo, name, and role.
 * Keywords: team, people, staff, about
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_placeholder = get_theme_file_uri( 'assets/images/placeholder.svg' );

$kivora_team = array(
	array(
		'name' => _x( 'A. Rahman', 'Sample team member name', 'kivora' ),
		'role' => _x( 'Principal, strategy', 'Sample team member role', 'kivora' ),
	),
	array(
		'name' => _x( 'J. Okonkwo', 'Sample team member name', 'kivora' ),
		'role' => _x( 'Design lead', 'Sample team member role', 'kivora' ),
	),
	array(
		'name' => _x( 'M. Lindqvist', 'Sample team member name', 'kivora' ),
		'role' => _x( 'Front-end engineering', 'Sample team member role', 'kivora' ),
	),
);

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html_x( 'The people you will work with', 'Sample section heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|xl"},"blockGap":{"top":"var:preset|spacing|lg","left":"var:preset|spacing|lg"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--xl)">
		<?php foreach ( $kivora_team as $kivora_member ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"var:custom|radius|md"}}} -->
			<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( $kivora_placeholder ); ?>" alt="" style="border-radius:var(--wp--custom--radius--md)"/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3,"fontSize":"h5","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|xxs"}}}} -->
			<h3 class="wp-block-heading has-h-5-font-size" style="margin-bottom:var(--wp--preset--spacing--xxs)"><?php echo esc_html( $kivora_member['name'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"border-muted","fontSize":"small"} -->
			<p class="has-border-muted-color has-text-color has-small-font-size"><?php echo esc_html( $kivora_member['role'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
