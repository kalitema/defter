<?php
/**
 * Customizer: colours, layout, post details, ad slots, footer credit.
 *
 * @package Defter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitizes a choice against the control's choices.
 *
 * @param string               $value   Value.
 * @param WP_Customize_Setting $setting Setting.
 * @return string
 */
function defter_sanitize_choice( $value, $setting ) {
	$choices = $setting->manager->get_control( $setting->id )->choices;
	return array_key_exists( $value, $choices ) ? $value : $setting->default;
}

/**
 * Sanitizes a checkbox.
 *
 * @param mixed $value Value.
 * @return bool
 */
function defter_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Registers the Customizer panel.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function defter_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'defter',
		array(
			'title'    => __( 'Defter settings', 'defter' ),
			'priority' => 30,
		)
	);
	$sections = array(
		'defter_colors' => __( 'Colours and dark mode', 'defter' ),
		'defter_layout' => __( 'Layout and fonts', 'defter' ),
		'defter_posts'  => __( 'Post details', 'defter' ),
		'defter_ads'    => __( 'Ad slots', 'defter' ),
		'defter_footer' => __( 'Footer', 'defter' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title' => $title,
				'panel' => 'defter',
			)
		);
	}

	$palettes = array();
	foreach ( defter_palettes() as $slug => $palette ) {
		$palettes[ $slug ] = $palette[0];
	}
	$choices = array(
		'defter_palette'        => array( 'defter_colors', __( 'Palette', 'defter' ), 'ink', $palettes ),
		'defter_scheme'         => array(
			'defter_colors',
			__( 'Default colour scheme', 'defter' ),
			'auto',
			array(
				'auto'  => __( 'Follow the visitor\'s device', 'defter' ),
				'light' => __( 'Light', 'defter' ),
				'dark'  => __( 'Dark', 'defter' ),
			),
		),
		'defter_header_layout'  => array(
			'defter_layout',
			__( 'Header', 'defter' ),
			'side',
			array(
				'side'   => __( 'Logo left, menu right', 'defter' ),
				'center' => __( 'Logo centred, menu below', 'defter' ),
			),
		),
		'defter_home_layout'    => array(
			'defter_layout',
			__( 'Post list', 'defter' ),
			'list',
			array(
				'list'     => __( 'List: image beside the text', 'defter' ),
				'grid'     => __( 'Grid: cards in two columns', 'defter' ),
				'magazine' => __( 'Magazine: one large post, then a grid', 'defter' ),
			),
		),
		'defter_sidebar'        => array(
			'defter_layout',
			__( 'Sidebar', 'defter' ),
			'right',
			array(
				'right' => __( 'Right', 'defter' ),
				'left'  => __( 'Left', 'defter' ),
				'none'  => __( 'No sidebar', 'defter' ),
			),
		),
		'defter_fonts'          => array(
			'defter_layout',
			__( 'Fonts', 'defter' ),
			'sans',
			array(
				'sans'  => __( 'Plain: Open Sans everywhere', 'defter' ),
				'serif' => __( 'Classic: serif headings (Source Serif)', 'defter' ),
			),
		),
		'defter_ad_list_every'  => array(
			'defter_ads',
			__( 'Ad between posts: after every', 'defter' ),
			'4',
			array(
				'2' => __( '2 posts', 'defter' ),
				'3' => __( '3 posts', 'defter' ),
				'4' => __( '4 posts', 'defter' ),
				'6' => __( '6 posts', 'defter' ),
			),
		),
	);
	foreach ( $choices as $id => $c ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $c[2],
				'sanitize_callback' => 'defter_sanitize_choice',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $c[1],
				'section' => $c[0],
				'type'    => 'radio',
				'choices' => $c[3],
			)
		);
	}

	$wp_customize->add_setting(
		'defter_accent',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'defter_accent',
			array(
				'label'       => __( 'Custom accent colour', 'defter' ),
				'description' => __( 'Overrides the palette. Very light or very dark colours are adjusted so links stay readable.', 'defter' ),
				'section'     => 'defter_colors',
			)
		)
	);

	$toggles = array(
		'defter_scheme_toggle'  => array( 'defter_colors', __( 'Show the light/dark switch in the header', 'defter' ), true ),
		'defter_sticky_sidebar' => array( 'defter_layout', __( 'Keep the sidebar in view while scrolling', 'defter' ), true ),
		'defter_reading_time'   => array( 'defter_posts', __( 'Reading time', 'defter' ), true ),
		'defter_updated_date'   => array( 'defter_posts', __( 'Show "Updated" date when a post was edited later', 'defter' ), true ),
		'defter_progress'       => array( 'defter_posts', __( 'Reading progress line', 'defter' ), true ),
		'defter_author_box'     => array( 'defter_posts', __( 'Author box', 'defter' ), true ),
		'defter_related'        => array( 'defter_posts', __( 'Related posts (same category)', 'defter' ), true ),
		'defter_breadcrumbs'    => array( 'defter_posts', __( 'Breadcrumbs (uses Rank Math or Yoast SEO when active)', 'defter' ), true ),
		'defter_ad_label'       => array( 'defter_ads', __( 'Show a small "Advertisement" label above ads', 'defter' ), true ),
		'defter_credit'         => array( 'defter_footer', __( 'Show the theme credit link', 'defter' ), true ),
	);
	foreach ( $toggles as $id => $t ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $t[2],
				'sanitize_callback' => 'defter_sanitize_checkbox',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $t[1],
				'section' => $t[0],
				'type'    => 'checkbox',
			)
		);
	}

	$heights = array(
		'0'   => __( 'None (collapses when empty)', 'defter' ),
		'90'  => __( '90 px (banner)', 'defter' ),
		'250' => __( '250 px (rectangle)', 'defter' ),
		'280' => __( '280 px (large rectangle)', 'defter' ),
		'600' => __( '600 px (tall sidebar)', 'defter' ),
	);
	$wp_customize->add_setting(
		'defter_ads_note',
		array( 'sanitize_callback' => 'sanitize_text_field' )
	);
	$wp_customize->add_control(
		'defter_ads_note',
		array(
			'section'     => 'defter_ads',
			'type'        => 'hidden',
			'description' => __( 'Put ad code into the "Ad:" widget areas (Appearance > Widgets, Custom HTML widget). Reserve the height your ad usually has: the space is kept while the ad loads, so the text does not jump (better Core Web Vitals).', 'defter' ),
		)
	);
	foreach ( defter_ad_slots() as $id => $slot ) {
		$setting = 'defter_' . str_replace( '-', '_', $id ) . '_height';
		$wp_customize->add_setting(
			$setting,
			array(
				'default'           => defter_ad_default_height( $id ),
				'sanitize_callback' => 'defter_sanitize_choice',
			)
		);
		$wp_customize->add_control(
			$setting,
			array(
				/* translators: %s: ad slot name */
				'label'   => sprintf( __( 'Reserved height: %s', 'defter' ), $slot['name'] ),
				'section' => 'defter_ads',
				'type'    => 'select',
				'choices' => $heights,
			)
		);
	}
}
add_action( 'customize_register', 'defter_customize_register' );

/**
 * Default reserved height per ad slot.
 *
 * @param string $slot Slot id.
 * @return string
 */
function defter_ad_default_height( $slot ) {
	$defaults = array(
		'ad-header'  => '90',
		'ad-before'  => '280',
		'ad-after'   => '280',
		'ad-list'    => '250',
		'ad-sidebar' => '600',
	);
	return isset( $defaults[ $slot ] ) ? $defaults[ $slot ] : '0';
}
