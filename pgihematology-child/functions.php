<?php
/**
 * pgihematology Child theme functions and definitions.
 *
 * @package pgihematology-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue child theme stylesheet after parent main CSS.
 */
function pgihematology_child_enqueue_styles() {
	wp_enqueue_style(
		'pgihematology-child-style',
		get_stylesheet_directory_uri() . '/style.css',
		array( 'pgihematology-style', 'pgihematology-main-css' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'pgihematology_child_enqueue_styles', 20 );
