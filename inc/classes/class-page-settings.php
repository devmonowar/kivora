<?php
/**
 * Per-page layout overrides: hide title, sidebar, transparent header, and
 * background color (04-content-areas/07-page-system.md §4).
 *
 * @package Kivora
 */

namespace Kivora\Page;

use WP_Post;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings
 *
 * Referenced as Kivora\Page\Settings, per the Kivora\{Area}\{Name} namespace
 * pattern (02-naming-conventions.md §12). Meta keys use the `_kivora_` prefix
 * from §11 so they stay out of the custom-fields UI.
 */
class Settings {

	/**
	 * Meta key for the "hide page title" toggle.
	 *
	 * @var string
	 */
	public const META_HIDE_TITLE = '_kivora_hide_title';

	/**
	 * Meta key for the per-page sidebar override.
	 *
	 * @var string
	 */
	public const META_SIDEBAR = '_kivora_sidebar_layout';

	/**
	 * Meta key for the per-page transparent header toggle.
	 *
	 * @var string
	 */
	public const META_TRANSPARENT_HEADER = '_kivora_transparent_header';

	/**
	 * Meta key for the per-page background color.
	 *
	 * @var string
	 */
	public const META_BACKGROUND = '_kivora_background_color';

	/**
	 * Boot: register meta, the editor UI, and the front-end integrations.
	 */
	public function boot(): void {
		add_action( 'init', array( $this, 'register_meta' ) );
		add_action( 'add_meta_boxes_page', array( $this, 'add_meta_box' ) );
		add_action( 'save_post_page', array( $this, 'save' ) );

		// Front-end integrations.
		add_filter( 'kivora/sidebar/layout', array( $this, 'filter_sidebar_layout' ) );
		add_filter( 'body_class', array( $this, 'filter_body_class' ) );
	}

	/**
	 * Register each override as post meta so it is available over REST and
	 * cleaned up with the page.
	 */
	public function register_meta(): void {
		$auth = static fn( bool $allowed, string $meta_key, int $post_id ): bool => current_user_can( 'edit_post', $post_id );

		$definitions = array(
			self::META_HIDE_TITLE         => array( 'boolean', false ),
			self::META_TRANSPARENT_HEADER => array( 'boolean', false ),
			self::META_SIDEBAR            => array( 'string', 'inherit' ),
			self::META_BACKGROUND         => array( 'string', '' ),
		);

		foreach ( $definitions as $key => list( $type, $default ) ) {
			register_post_meta(
				'page',
				$key,
				array(
					'type'              => $type,
					'single'            => true,
					'default'           => $default,
					'show_in_rest'      => true,
					'sanitize_callback' => 'boolean' === $type ? 'rest_sanitize_boolean' : 'sanitize_text_field',
					'auth_callback'     => $auth,
				)
			);
		}
	}

	/**
	 * Add the "Kivora Page Layout" meta box to the page editor.
	 */
	public function add_meta_box(): void {
		add_meta_box(
			'kivora_page_layout',
			__( 'Kivora Page Layout', 'kivora' ),
			array( $this, 'render_meta_box' ),
			'page',
			'side',
			'default'
		);
	}

	/**
	 * Render the meta box controls.
	 *
	 * @param WP_Post $post The page being edited.
	 */
	public function render_meta_box( WP_Post $post ): void {
		wp_nonce_field( 'kivora_page_layout_save', 'kivora_page_layout_nonce' );

		$hide_title  = (bool) get_post_meta( $post->ID, self::META_HIDE_TITLE, true );
		$transparent = (bool) get_post_meta( $post->ID, self::META_TRANSPARENT_HEADER, true );
		$sidebar     = (string) get_post_meta( $post->ID, self::META_SIDEBAR, true );
		$background  = (string) get_post_meta( $post->ID, self::META_BACKGROUND, true );

		$sidebar_choices = array(
			'inherit' => __( 'Use the Customizer setting', 'kivora' ),
			'right'   => __( 'Right', 'kivora' ),
			'left'    => __( 'Left', 'kivora' ),
			'none'    => __( 'No sidebar', 'kivora' ),
		);
		?>
		<p>
			<label>
				<input type="checkbox" name="kivora_hide_title" value="1" <?php checked( $hide_title ); ?>>
				<?php esc_html_e( 'Hide the page title', 'kivora' ); ?>
			</label>
		</p>

		<p>
			<label for="kivora_sidebar_layout"><strong><?php esc_html_e( 'Sidebar', 'kivora' ); ?></strong></label><br>
			<select name="kivora_sidebar_layout" id="kivora_sidebar_layout" class="widefat">
				<?php foreach ( $sidebar_choices as $kivora_value => $kivora_label ) : ?>
					<option value="<?php echo esc_attr( $kivora_value ); ?>" <?php selected( $sidebar, $kivora_value ); ?>>
						<?php echo esc_html( $kivora_label ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</p>

		<p>
			<label>
				<input type="checkbox" name="kivora_transparent_header" value="1" <?php checked( $transparent ); ?>>
				<?php esc_html_e( 'Transparent header', 'kivora' ); ?>
			</label>
		</p>

		<p>
			<label for="kivora_background_color"><strong><?php esc_html_e( 'Background color', 'kivora' ); ?></strong></label><br>
			<input type="color" name="kivora_background_color" id="kivora_background_color" value="<?php echo esc_attr( '' !== $background ? $background : '#ffffff' ); ?>">
			<label>
				<input type="checkbox" name="kivora_background_color_clear" value="1">
				<?php esc_html_e( 'Reset to theme default', 'kivora' ); ?>
			</label>
		</p>
		<?php
	}

	/**
	 * Persist the meta box values.
	 *
	 * @param int $post_id Page ID.
	 */
	public function save( int $post_id ): void {
		// The meta box is not rendered during autosave or REST-only saves, so
		// a missing nonce means "this request did not come from the meta box"
		// rather than a failure — bail without touching the stored values.
		if ( ! isset( $_POST['kivora_page_layout_nonce'] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST['kivora_page_layout_nonce'] ) );

		if ( ! wp_verify_nonce( $nonce, 'kivora_page_layout_save' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, self::META_HIDE_TITLE, isset( $_POST['kivora_hide_title'] ) );
		update_post_meta( $post_id, self::META_TRANSPARENT_HEADER, isset( $_POST['kivora_transparent_header'] ) );

		$sidebar = isset( $_POST['kivora_sidebar_layout'] )
			? sanitize_key( wp_unslash( $_POST['kivora_sidebar_layout'] ) )
			: 'inherit';

		if ( ! in_array( $sidebar, array( 'inherit', 'left', 'right', 'none' ), true ) ) {
			$sidebar = 'inherit';
		}

		update_post_meta( $post_id, self::META_SIDEBAR, $sidebar );

		if ( isset( $_POST['kivora_background_color_clear'] ) ) {
			update_post_meta( $post_id, self::META_BACKGROUND, '' );
		} elseif ( isset( $_POST['kivora_background_color'] ) ) {
			$color = sanitize_hex_color( wp_unslash( $_POST['kivora_background_color'] ) );
			update_post_meta( $post_id, self::META_BACKGROUND, $color ?? '' );
		}
	}

	/**
	 * Read one of this page's overrides on the front end.
	 *
	 * @param string $key      One of the META_* constants.
	 * @param mixed  $fallback Value to return when not on a page or unset.
	 * @return mixed
	 */
	public static function get( string $key, mixed $fallback = null ): mixed {
		if ( ! is_page() ) {
			return $fallback;
		}

		$value = get_post_meta( get_queried_object_id(), $key, true );

		return ( '' === $value || null === $value ) ? $fallback : $value;
	}

	/**
	 * Apply the per-page sidebar override on top of the Customizer value.
	 *
	 * @param string $layout Layout resolved so far.
	 * @return string
	 */
	public function filter_sidebar_layout( string $layout ): string {
		// Page templates that declare their own layout win outright: a
		// stretched or landing page has no column to put a sidebar in.
		if ( is_page_template( 'templates/full-width.php' )
			|| is_page_template( 'templates/full-width-stretched.php' )
			|| is_page_template( 'templates/landing-page.php' ) ) {
			return 'none';
		}

		$override = (string) self::get( self::META_SIDEBAR, 'inherit' );

		return 'inherit' === $override ? $layout : $override;
	}

	/**
	 * Flag pages carrying a background override so the inline style has
	 * something to hook onto, and pages the header overlays so the layout can
	 * reserve room for it.
	 *
	 * The transparent-header flag deliberately goes through
	 * \kivora_has_transparent_header(), the same function header.php uses to
	 * decide whether the header is transparent at all. Reading the per-page
	 * meta directly here left the Customizer's front-page route with a
	 * transparent header and no body class, so the CSS that compensates for
	 * the overlay never matched and the header sat on top of the page title.
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	public function filter_body_class( array $classes ): array {
		if ( self::get( self::META_BACKGROUND ) ) {
			$classes[] = 'kivora-has-page-background';
		}

		/*
		 * Header layout on the body (not just the <header>) so the CSS can
		 * reserve the right height for a transparent header, which leaves
		 * the flow: centered and stacked are two rows tall, standard is one.
		 */
		$kivora_header_layout = (string) \Kivora\Theme_Settings::get( 'header_layout' );

		if ( ! in_array( $kivora_header_layout, array( 'standard', 'centered', 'stacked' ), true ) ) {
			$kivora_header_layout = 'standard';
		}

		$classes[] = 'kivora-header-layout-' . $kivora_header_layout;

		if ( \kivora_has_transparent_header() ) {
			$classes[] = 'kivora-has-transparent-header';

			/*
			 * The overlay only has something to overlay when the layout is
			 * stretched and the page title is out of the way: that is the one
			 * combination whose first block runs edge to edge, directly under
			 * the header. Only then may the header paint its text in the
			 * background color — over an ordinary page it would be invisible.
			 */
			if ( is_page_template( 'templates/full-width-stretched.php' )
				&& self::get( self::META_HIDE_TITLE ) ) {
				$classes[] = 'kivora-header-over-hero';
			}
		}

		return $classes;
	}
}
