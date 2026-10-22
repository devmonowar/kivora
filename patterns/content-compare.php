<?php
/**
 * Title: Content: Comparison Table
 * Slug: kivora/content-compare
 * Categories: kivora-content
 * Description: A feature-by-feature table comparing three plans, with the middle column highlighted.
 * Keywords: compare, comparison, table, versus, features, plans
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_compare_columns = array(
	_x( 'Starter', 'Sample comparison column name', 'kivora' ),
	_x( 'Standard', 'Sample comparison column name', 'kivora' ),
	_x( 'Ongoing', 'Sample comparison column name', 'kivora' ),
);

// true = included, false = not included. Keep every row the same length
// as $kivora_compare_columns.
$kivora_compare_rows = array(
	array(
		'feature' => _x( 'Discovery call', 'Sample comparison row label', 'kivora' ),
		'marks'   => array( true, true, true ),
	),
	array(
		'feature' => _x( 'Up to five pages', 'Sample comparison row label', 'kivora' ),
		'marks'   => array( true, true, false ),
	),
	array(
		'feature' => _x( 'Up to twenty pages', 'Sample comparison row label', 'kivora' ),
		'marks'   => array( false, true, false ),
	),
	array(
		'feature' => _x( 'Content migration', 'Sample comparison row label', 'kivora' ),
		'marks'   => array( false, true, false ),
	),
	array(
		'feature' => _x( 'Updates and backups', 'Sample comparison row label', 'kivora' ),
		'marks'   => array( false, false, true ),
	),
	array(
		'feature' => _x( 'Monthly change allowance', 'Sample comparison row label', 'kivora' ),
		'marks'   => array( false, false, true ),
	),
	array(
		'feature' => _x( 'Fixes included', 'Sample comparison row label', 'kivora' ),
		'marks'   => array( true, true, true ),
	),
);

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Compare the plans side by side', 'Sample section heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|sm"}}}} -->
	<p class="has-text-align-center" style="margin-top:var(--wp--preset--spacing--sm)"><?php echo esc_html_x( 'One glance is enough: every row says whether a plan includes it.', 'Sample section text', 'kivora' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:table {"hasFixedLayout":false,"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|xl"}}}} -->
	<figure class="wp-block-table alignwide" style="margin-top:var(--wp--preset--spacing--xl)"><table><thead><tr><th><?php echo esc_html_x( 'What you get', 'Sample table header', 'kivora' ); ?></th>
	<?php
	// Table cells take no colour classes in the block format: a highlighted
	// column header made the whole table block invalid in the editor.
	foreach ( $kivora_compare_columns as $kivora_column ) :
		?>
		<th><?php echo esc_html( $kivora_column ); ?></th><?php endforeach; ?></tr></thead><tbody>
		<?php
		foreach ( $kivora_compare_rows as $kivora_row ) :
			?>
		<tr><td><?php echo esc_html( $kivora_row['feature'] ); ?></td>
			<?php
			foreach ( $kivora_row['marks'] as $kivora_mark ) :
				?>
	<td><?php echo $kivora_mark ? esc_html_x( 'Included', 'Sample comparison mark', 'kivora' ) : esc_html_x( 'Not included', 'Sample comparison mark', 'kivora' ); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></figure>
	<!-- /wp:table -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|lg"}}}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--lg)">
		<!-- wp:button {"backgroundColor":"primary","textColor":"background"} -->
		<div class="wp-block-button"><a href="#" class="wp-block-button__link has-background-color has-primary-background-color has-text-color has-background wp-element-button"><?php echo esc_html_x( 'Choose Standard', 'Sample button label', 'kivora' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
