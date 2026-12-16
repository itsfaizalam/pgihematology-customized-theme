<?php
/**
 * Custom Footer Quick Links Walker (Elementor Toggle style matching pgihematology.com).
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Pgi_Footer_Walker extends Walker_Nav_Menu {

	/**
	 * Starts the list before the elements are added.
	 *
	 * @param string   $output Used to append additional content.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$output .= "\n{$indent}<ul class=\"pgi-footer-accordion-panel hidden pl-[15px] pr-[15px] pt-2 pb-[15px] border-b border-[#d5d8dc] space-y-1\">\n";
	}

	/**
	 * Ends the list after the elements are added.
	 *
	 * @param string   $output Used to append additional content.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$output .= "{$indent}</ul>\n";
	}

	/**
	 * Starts the element output.
	 *
	 * @param string   $output Used to append additional content.
	 * @param WP_Post  $item   Menu item data object.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 * @param int      $id     Current item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$indent       = ( $depth ) ? str_repeat( "\t", $depth ) : '';
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$title        = apply_filters( 'the_title', $item->title, $item->ID );
		$url          = ! empty( $item->url ) ? $item->url : '#';

		if ( 0 === $depth ) {
			$output .= $indent . '<li class="pgi-footer-accordion-item mb-[5px]">';
			if ( $has_children ) {
				$output .= '<button type="button" class="pgi-footer-accordion-btn w-full flex items-center text-left font-nunito font-bold text-[14px] text-[#555555] hover:text-black transition-colors p-[10px] border-b border-[#d5d8dc] bg-transparent" aria-expanded="false">';
				$output .= '<span class="pgi-footer-caret inline-block w-[1em] mr-2 text-[#555555] transition-transform" aria-hidden="true">&#9656;</span>';
				$output .= '<span>' . esc_html( $title ) . '</span>';
				$output .= '</button>';
			} else {
				$output .= '<a href="' . esc_url( $url ) . '" class="flex items-center font-nunito font-bold text-[14px] text-[#555555] hover:text-black transition-colors p-[10px] border-b border-[#d5d8dc]">';
				$output .= '<span class="inline-block w-[1em] mr-2 text-[#555555]" aria-hidden="true">&#9656;</span>';
				$output .= '<span>' . esc_html( $title ) . '</span>';
				$output .= '</a>';
			}
		} else {
			$output .= $indent . '<li>';
			if ( '#' === $url ) {
				$output .= '<span class="block font-nunito font-semibold text-[13px] text-[#444444] leading-[20px]">' . esc_html( $title ) . '</span>';
			} else {
				$output .= '<a href="' . esc_url( $url ) . '" class="block font-nunito font-medium text-[13px] text-[#666666] hover:text-[#8A0303] leading-[20px] transition-colors">' . esc_html( $title ) . '</a>';
			}
		}
	}

	/**
	 * Ends the element output.
	 *
	 * @param string   $output Used to append additional content.
	 * @param WP_Post  $item   Menu item data object.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= "</li>\n";
	}
}
