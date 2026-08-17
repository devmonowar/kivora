<?php
/**
 * Shared bootstrap for the theme's verification scripts.
 *
 * Walks up from the theme directory to find wp-load.php, so the scripts run on
 * any install without hardcoded paths.
 *
 * @package Kivora
 */

if ( ! function_exists( 'kivora_locate_wp_load' ) ) {
	/**
	 * Absolute path to the WordPress bootstrap file.
	 *
	 * @return string
	 */
	function kivora_locate_wp_load(): string {
		$dir = __DIR__;

		for ( $i = 0; $i < 8; $i++ ) {
			$dir = dirname( $dir );

			if ( is_readable( $dir . '/wp-load.php' ) ) {
				return $dir . '/wp-load.php';
			}
		}

		fwrite( STDERR, 'Could not locate wp-load.php above ' . __DIR__ . "\n" );
		exit( 1 );
	}
}
