<?php
/**
 * Title: Content: Process Steps
 * Slug: kivora/content-process
 * Categories: kivora-content
 * Description: Four numbered stages explaining how a piece of work runs from start to finish.
 * Keywords: process, steps, how it works, stages, method
 * Viewport Width: 1200
 *
 * @package Kivora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kivora_steps = array(
	array(
		'title' => _x( 'Ask', 'Sample process step title', 'kivora' ),
		'text'  => _x( 'A conversation about what is not working. No proposal yet, and no obligation either way.', 'Sample process step text', 'kivora' ),
	),
	array(
		'title' => _x( 'Plan', 'Sample process step title', 'kivora' ),
		'text'  => _x( 'We write down what is being built, what it costs, and when it is finished. You agree to that, not to an estimate.', 'Sample process step text', 'kivora' ),
	),
	array(
		'title' => _x( 'Build', 'Sample process step title', 'kivora' ),
		'text'  => _x( 'You see the work every week, at real sizes, with your own words in it rather than placeholder text.', 'Sample process step text', 'kivora' ),
	),
	array(
		'title' => _x( 'Hand over', 'Sample process step title', 'kivora' ),
		'text'  => _x( 'Training, notes, and the source. Nothing is locked to us, and there is no licence to renew.', 'Sample process step text', 'kivora' ),
	),
);

?>
<!-- wp:group {"align":"full","backgroundColor":"background","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-background-color has-background" style="padding-top:var(--wp--preset--spacing--xxl);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xxl);padding-left:var(--wp--preset--spacing--sm)">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html_x( 'How the work runs', 'Sample section heading', 'kivora' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|xl"},"blockGap":"var:preset|spacing|lg"}},"layout":{"type":"grid","minimumColumnWidth":"15rem"}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--xl)">
		<?php
		$kivora_step_number = 0;

		foreach ( $kivora_steps as $kivora_step ) :
			++$kivora_step_number;
			?>
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs","padding":{"top":"var:preset|spacing|md"}},"border":{"top":{"color":"var:preset|color|primary","width":"3px"}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--primary);border-top-width:3px;padding-top:var(--wp--preset--spacing--md)">
			<!-- wp:paragraph {"textColor":"primary","fontSize":"small","style":{"typography":{"fontWeight":"700","letterSpacing":"0.08em"}}} -->
			<p class="has-primary-color has-text-color has-small-font-size" style="font-weight:700;letter-spacing:0.08em"><?php echo esc_html( sprintf( /* translators: %d: step number in a numbered list of process stages. */ _x( 'Step %d', 'Sample process step number', 'kivora' ), $kivora_step_number ) ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"fontSize":"h5"} -->
			<h3 class="wp-block-heading has-h-5-font-size"><?php echo esc_html( $kivora_step['title'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><?php echo esc_html( $kivora_step['text'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
