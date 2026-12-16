<?php
/**
 * Front page template.
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_page() ) {
	$template = get_page_template_slug();
	if ( $template ) {
		$located = locate_template( $template );
		if ( $located ) {
			include $located;
			return;
		}
	}
}

get_header();
get_template_part( 'template-parts/home-sections' );
get_footer();
