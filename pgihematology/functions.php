<?php
/**
 * pgihematology theme functions and definitions.
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PGIHEMATOLOGY_VERSION', '1.0.0' );

/**
 * Theme setup: supports, menus, and image sizes.
 * Note: No pages or menus are auto-created on activation;
 * menus and pages appear only when created by the site administrator.
 */
function pgihematology_setup() {
	load_theme_textdomain( 'pgihematology', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 150,
			'width'       => 150,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Register menus — rendered only when assigned by the user in WP Admin.
	register_nav_menus(
		array(
			'primary'            => __( 'Primary Navigation Menu', 'pgihematology' ),
			'footer_quick_links' => __( 'Footer Quick Links Menu', 'pgihematology' ),
		)
	);
}
add_action( 'after_setup_theme', 'pgihematology_setup' );

/**
 * Enqueue fonts, Tailwind CSS, theme CSS, and JavaScript.
 */
function pgihematology_scripts() {
	// Google Fonts: Lato, Nunito, Goldman.
	wp_enqueue_style(
		'pgihematology-google-fonts',
		'https://fonts.googleapis.com/css2?family=Goldman:wght@400;700&family=Lato:wght@400;600;700;900&family=Nunito:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	// Tailwind CSS Play CDN for immediate utility support without a build step.
	wp_enqueue_script(
		'pgihematology-tailwind',
		'https://cdn.tailwindcss.com',
		array(),
		null,
		false
	);

	$tailwind_config = "
		tailwind.config = {
			theme: {
				extend: {
					colors: {
						'pgi-crimson': '#8A0303',
						'pgi-red': '#C43131',
						'pgi-pink': '#FDECEC',
						'pgi-rose': '#FFB8B8',
						'pgi-gray': '#F8F8F8',
						'pgi-copyright': '#E0E0E0',
					},
					fontFamily: {
						helvetica: ['Helvetica', 'Verdana', 'Arial', 'sans-serif'],
						lato: ['Lato', 'sans-serif'],
						nunito: ['Nunito', 'sans-serif'],
						goldman: ['Goldman', 'sans-serif'],
					}
				}
			}
		};
	";
	wp_add_inline_script( 'pgihematology-tailwind', $tailwind_config, 'after' );

	// Parent stylesheet.
	wp_enqueue_style(
		'pgihematology-style',
		get_template_directory_uri() . '/style.css',
		array(),
		PGIHEMATOLOGY_VERSION
	);

	// Custom theme CSS.
	wp_enqueue_style(
		'pgihematology-main-css',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'pgihematology-style' ),
		PGIHEMATOLOGY_VERSION
	);

	// Theme JS.
	wp_enqueue_script(
		'pgihematology-main-js',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		PGIHEMATOLOGY_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'pgihematology_scripts' );

/**
 * Helper to get theme asset URL safely (supports child theme overrides if present).
 *
 * @param string $relative_path Relative path inside theme root.
 * @return string
 */
function pgihematology_asset_url( $relative_path ) {
	$relative_path = ltrim( $relative_path, '/' );
	if ( file_exists( get_stylesheet_directory() . '/' . $relative_path ) ) {
		return get_stylesheet_directory_uri() . '/' . $relative_path;
	}
	return get_template_directory_uri() . '/' . $relative_path;
}

/**
 * Helper to get the site logo URL (Custom Logo or live PGIMER logo PNG).
 *
 * @return string
 */
function pgihematology_get_logo_url() {
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id ) {
		$logo = wp_get_attachment_image_src( $custom_logo_id, 'full' );
		if ( ! empty( $logo[0] ) ) {
			return $logo[0];
		}
	}
	return 'https://pgihematology.com/wp-content/uploads/2023/04/mod-PGI.png';
}

/**
 * Check if current page has non-empty WordPress editor content.
 *
 * @return bool
 */
function pgihematology_has_editor_content() {
	$content = get_post_field( 'post_content', get_the_ID() );
	return '' !== trim( wp_strip_all_tags( (string) $content ) );
}

// Include Nav Walkers and Customizer.
require_once get_template_directory() . '/inc/class-pgi-nav-walker.php';
require_once get_template_directory() . '/inc/class-pgi-footer-walker.php';
require_once get_template_directory() . '/inc/customizer.php';

/**
 * Automatically map known PGI Hematology page slugs to their page-template files
 * when the page uses WordPress's Default Template.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function pgihematology_slug_template_fallback( $template ) {
	if ( ! is_page() || '' !== get_page_template_slug() ) {
		return $template;
	}

	$slug     = get_post_field( 'post_name', get_queried_object_id() );
	$slug_map = array(
		'home'                                                                          => 'page-template/template-home.php',
		'about-department-of-hematology'                                                => 'page-template/template-about-hematology.php',
		'about-department-of-clinical-hematology-and-medical-oncology'                  => 'page-template/template-about-chmo.php',
		'faculty-and-staff'                                                             => 'page-template/template-faculty-staff-main.php',
		'faculty-and-staff-department-of-hematology'                                    => 'page-template/template-faculty-hematology.php',
		'faculty-and-staff-department-of-clinical-hematology'                           => 'page-template/template-faculty-chmo.php',
		'services-offered-department-of-hematology'                                     => 'page-template/template-services-hematology.php',
		'services-offered-department-of-hematology-and-medical-oncology'                => 'page-template/template-services-chmo.php',
		'in-patient-services-of-department-of-clinical-hematology-and-medical-oncology' => 'page-template/template-services-chmo.php',
		'in-patient-services'                                                           => 'page-template/template-in-patient-services.php',
		'out-patient-services'                                                          => 'page-template/template-out-patient-services.php',
		'upcoming-events'                                                               => 'page-template/template-upcoming-events.php',
		'abstract-guidelines'                                                           => 'page-template/template-abstract-guidelines.php',
		'department-of-hematology-training-and-courses'                                 => 'page-template/template-training-hematology.php',
		'department-of-clinical-hematology-and-medical-oncology-training-and-courses'   => 'page-template/template-training-chmo.php',
		'published-papers-department-of-hematology'                                     => 'page-template/template-publications-hematology.php',
		'published-papers-department-of-clinical-hematology-and-medical-oncology'       => 'page-template/template-publications-chmo.php',
		'teaching-materials'                                                            => 'page-template/template-teaching-materials.php',
		'gallery'                                                                       => 'page-template/template-gallery.php',
		'contact'                                                                       => 'page-template/template-contact-main.php',
		'contact-department-of-hematology'                                              => 'page-template/template-contact-hematology.php',
		'contact-department-of-clinical-hematology-and-medical-oncology'                => 'page-template/template-contact-chmo.php',
	);

	if ( isset( $slug_map[ $slug ] ) ) {
		$candidate = get_theme_file_path( $slug_map[ $slug ] );
		if ( file_exists( $candidate ) ) {
			return $candidate;
		}
	}

	return $template;
}
add_filter( 'template_include', 'pgihematology_slug_template_fallback' );
