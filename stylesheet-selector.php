<?php
/**
 * Plugin Name: Stylesheet Selector
 * Description: Lets editors choose a predefined stylesheet (Classic, Dark, Bold) for each artist page.
 * Version: 0.1.0
 * Author: Lauren A. Ball
 * Requires at least: 6.3
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', 'ssel_enqueue_style', 40 );

function ssel_enqueue_style() {
	if ( ! is_singular( 'artist' ) ) {
		return;
	}

	$allowed = array( 'classic', 'dark', 'bold' );
	$style   = function_exists( 'get_field' ) ? get_field( 'artist_style' ) : 'classic';

	if ( ! in_array( $style, $allowed, true ) ) {
		$style = 'classic';
	}

	$file = plugin_dir_path( __FILE__ ) . "styles/{$style}.css";

	if ( ! file_exists( $file ) ) {
		return;
	}

	wp_enqueue_style(
		'ssel-style',
		plugin_dir_url( __FILE__ ) . "styles/{$style}.css",
		array( 'audaci-artist' ),
		filemtime( $file )
	);
}
