<?php
/**
 * Custom Primary Navigation Walker for multi-level dropdown menus.
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Pgi_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Starts the list before the elements are added.
	 *
	 * @param string   $output Used to append additional content.
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$indent = str_repeat( "\t", $depth );
		if ( 0 === $depth ) {
			$classes = 'pgi-submenu pgi-submenu-level-1';
		} else {
			$classes = 'pgi-submenu pgi-submenu-level-2';
		}
		$output .= "\n{$indent}<ul class=\"{$classes}\">\n";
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
		$is_active    = in_array( 'current-menu-item', $classes, true )
			|| in_array( 'current-menu-parent', $classes, true )
			|| in_array( 'current-menu-ancestor', $classes, true );

		$li_classes = array( 'pgi-menu-item', 'relative' );
		if ( $has_children ) {
			$li_classes[] = 'has-children';
		}
		if ( $is_active ) {
			$li_classes[] = 'is-active';
		}
		if ( $depth > 0 ) {
			$li_classes[] = 'pgi-dropdown-item';
		}

		$class_names = implode( ' ', array_map( 'sanitize_html_class', array_merge( $li_classes, $classes ) ) );
		$output     .= $indent . '<li class="' . esc_attr( $class_names ) . '">';

		$atts           = array();
		$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
		$atts['target'] = ! empty( $item->target ) ? $item->target : '';
		$atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
		$atts['href']   = ! empty( $item->url ) ? $item->url : '#';

		$link_class = ( 0 === $depth )
			? 'pgi-nav-link'
			: 'pgi-dropdown-link';

		if ( $is_active ) {
			$link_class .= ' is-active';
		}

		$atts['class'] = $link_class;

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );

		$caret = '';
		if ( $has_children ) {
			if ( 0 === $depth ) {
				$caret = ' <span class="pgi-caret" aria-hidden="true">&#9662;</span>';
			} else {
				$caret = ' <span class="pgi-caret-right" aria-hidden="true">&#9656;</span>';
			}
		}

		$item_output  = $args->before ?? '';
		$item_output .= '<a' . $attributes . ' itemprop="url">';
		$item_output .= ( $args->link_before ?? '' ) . esc_html( $title ) . ( $args->link_after ?? '' );
		$item_output .= $caret;
		$item_output .= '</a>';
		if ( $has_children ) {
			$item_output .= '<button type="button" class="pgi-mobile-submenu-toggle" aria-expanded="false" aria-label="' . esc_attr__( 'Toggle submenu', 'pgihematology' ) . '">&#9662;</button>';
		}
		$item_output .= $args->after ?? '';

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}
}
