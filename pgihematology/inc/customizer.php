<?php
/**
 * WordPress Customizer settings for pgihematology.
 *
 * @package pgihematology
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme Customizer panels, sections, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function pgihematology_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'pgi_theme_options',
		array(
			'title'    => __( 'PGI Hematology Settings', 'pgihematology' ),
			'priority' => 30,
		)
	);

	// 1. Header Banner Section.
	$wp_customize->add_section(
		'pgi_header_section',
		array(
			'title' => __( 'Header Banner', 'pgihematology' ),
			'panel' => 'pgi_theme_options',
		)
	);

	$header_defaults = array(
		'pgi_header_line_1' => array(
			'label'   => __( 'Header Title Line 1', 'pgihematology' ),
			'default' => 'Department of Hematology and',
		),
		'pgi_header_line_2' => array(
			'label'   => __( 'Header Title Line 2', 'pgihematology' ),
			'default' => 'Department of Clinical Hematology & Medical Oncology',
		),
		'pgi_header_line_3' => array(
			'label'   => __( 'Header Title Line 3', 'pgihematology' ),
			'default' => 'Postgraduate Institute of Medical Education and Research, Chandigarh',
		),
	);

	foreach ( $header_defaults as $key => $cfg ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $cfg['default'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $cfg['label'],
				'section' => 'pgi_header_section',
				'type'    => 'text',
			)
		);
	}

	// 2. Footer & Social Section.
	$wp_customize->add_section(
		'pgi_footer_section',
		array(
			'title' => __( 'Footer & Social Links', 'pgihematology' ),
			'panel' => 'pgi_theme_options',
		)
	);

	$footer_text_fields = array(
		'pgi_footer_title'        => array(
			'label'   => __( 'Footer Brand Title', 'pgihematology' ),
			'default' => 'PGI HEMATOLOGY & CHMO',
			'type'    => 'text',
		),
		'pgi_footer_desc'         => array(
			'label'   => __( 'Footer Description', 'pgihematology' ),
			'default' => "Department of Hematology and\nDepartment of Clinical Hematology & Medical Oncology PGIMER, Chandigarh",
			'type'    => 'textarea',
		),
		'pgi_footer_links_heading' => array(
			'label'   => __( 'Footer Links Column Heading', 'pgihematology' ),
			'default' => 'Quick Links',
			'type'    => 'text',
		),
		'pgi_footer_copyright'    => array(
			'label'   => __( 'Copyright Text', 'pgihematology' ),
			'default' => 'Copyright © ' . gmdate( 'Y' ) . ' | PGI HEMATOLOGY & CHMO',
			'type'    => 'text',
		),
	);

	foreach ( $footer_text_fields as $key => $cfg ) {
		$sanitize = ( 'textarea' === $cfg['type'] ) ? 'sanitize_textarea_field' : 'sanitize_text_field';
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $cfg['default'],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $cfg['label'],
				'section' => 'pgi_footer_section',
				'type'    => $cfg['type'],
			)
		);
	}

	$social_fields = array(
		'pgi_social_facebook'  => array(
			'label'   => __( 'Facebook URL', 'pgihematology' ),
			'default' => '',
		),
		'pgi_social_instagram' => array(
			'label'   => __( 'Instagram URL', 'pgihematology' ),
			'default' => '',
		),
		'pgi_social_twitter'   => array(
			'label'   => __( 'Twitter / X URL', 'pgihematology' ),
			'default' => 'https://twitter.com/pgi_hematonc?s=11&t=9XBi4b28Mjkdp13c8-Mu9g',
		),
		'pgi_social_youtube'   => array(
			'label'   => __( 'YouTube URL', 'pgihematology' ),
			'default' => '',
		),
	);

	foreach ( $social_fields as $key => $cfg ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $cfg['default'],
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $cfg['label'],
				'section' => 'pgi_footer_section',
				'type'    => 'url',
			)
		);
	}

	// 3. Homepage Media Overrides (optional image uploaders).
	$wp_customize->add_section(
		'pgi_homepage_media',
		array(
			'title' => __( 'Homepage & Event Media', 'pgihematology' ),
			'panel' => 'pgi_theme_options',
		)
	);

	$image_fields = array(
		'pgi_hero_image_1'      => __( 'Hero Slide 1 Background Image', 'pgihematology' ),
		'pgi_hero_image_2'      => __( 'Hero Slide 2 Background Image', 'pgihematology' ),
		'pgi_hero_image_3'      => __( 'Hero Slide 3 Background Image', 'pgihematology' ),
		'pgi_team_hematology'   => __( 'Our Team: Hematology Image', 'pgihematology' ),
		'pgi_team_chmo'         => __( 'Our Team: CHMO Image', 'pgihematology' ),
		'pgi_event_banner_bg'   => __( 'Conference Banner Background Image', 'pgihematology' ),
		'pgi_chandigarh_logo'   => __( 'Chandigarh Emblem Logo', 'pgihematology' ),
		'pgi_footer_blood_icon' => __( 'Footer Blood Drop Icon', 'pgihematology' ),
	);

	foreach ( $image_fields as $key => $label ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				$key,
				array(
					'label'   => $label,
					'section' => 'pgi_homepage_media',
				)
			)
		);
	}
}
add_action( 'customize_register', 'pgihematology_customize_register' );
