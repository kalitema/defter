<?php
/**
 * Colour palettes and the accent colour. One accent drives links, buttons, category ribbons and the reading line;
 * it is adjusted automatically so text stays readable (WCAG AA) in light and dark mode.
 *
 * @package Defter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ready-made palettes.
 *
 * @return array slug => array( name, accent )
 */
function defter_palettes() {
	return array(
		'ink'      => array( __( 'Ink blue', 'defter' ), '#2148C0' ),
		'emerald'  => array( __( 'Emerald', 'defter' ), '#13795B' ),
		'plum'     => array( __( 'Plum', 'defter' ), '#7A3E9D' ),
		'graphite' => array( __( 'Graphite', 'defter' ), '#3A4150' ),
	);
}

/**
 * Accent colour: the custom colour if set, otherwise the palette's.
 *
 * @return string Hex colour.
 */
function defter_accent() {
	$custom = sanitize_hex_color( get_theme_mod( 'defter_accent', '' ) );
	if ( $custom ) {
		return $custom;
	}
	$palettes = defter_palettes();
	$slug     = get_theme_mod( 'defter_palette', 'ink' );
	return isset( $palettes[ $slug ] ) ? $palettes[ $slug ][1] : $palettes['ink'][1];
}

/**
 * Hex to RGB.
 *
 * @param string $hex Colour.
 * @return int[]
 */
function defter_rgb( $hex ) {
	$hex = ltrim( $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	return array( hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) );
}

/**
 * Mixes two colours.
 *
 * @param string $a      Colour.
 * @param string $b      Colour.
 * @param float  $amount Share of $b (0-1).
 * @return string Hex colour.
 */
function defter_mix( $a, $b, $amount ) {
	$x = defter_rgb( $a );
	$y = defter_rgb( $b );
	$o = '#';
	for ( $i = 0; $i < 3; $i++ ) {
		$o .= sprintf( '%02x', (int) round( $x[ $i ] + ( $y[ $i ] - $x[ $i ] ) * $amount ) );
	}
	return $o;
}

/**
 * Relative luminance.
 *
 * @param string $hex Colour.
 * @return float
 */
function defter_luminance( $hex ) {
	$l = 0;
	foreach ( defter_rgb( $hex ) as $i => $c ) {
		$c  = $c / 255;
		$c  = $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
		$l += array( 0.2126, 0.7152, 0.0722 )[ $i ] * $c;
	}
	return $l;
}

/**
 * Contrast ratio between two colours.
 *
 * @param string $a Colour.
 * @param string $b Colour.
 * @return float
 */
function defter_contrast( $a, $b ) {
	$x = defter_luminance( $a );
	$y = defter_luminance( $b );
	return ( max( $x, $y ) + 0.05 ) / ( min( $x, $y ) + 0.05 );
}

/**
 * Moves a colour towards $toward until it reaches 4.5:1 against $background.
 *
 * @param string $color      Colour.
 * @param string $background Background colour.
 * @param string $toward     Black or white.
 * @return string
 */
function defter_readable( $color, $background, $toward ) {
	for ( $i = 0; $i < 12 && defter_contrast( $color, $background ) < 4.5; $i++ ) {
		$color = defter_mix( $color, $toward, 0.12 );
	}
	return $color;
}

/**
 * CSS custom properties for the accent in light and dark mode.
 *
 * @return string
 */
function defter_color_css() {
	$paper      = '#fbfbf9';
	$night      = '#10151c';
	$accent     = defter_readable( defter_accent(), $paper, '#000000' );
	$accent_dk  = defter_readable( defter_mix( defter_accent(), '#ffffff', 0.25 ), $night, '#ffffff' );
	$on_accent  = defter_contrast( $accent, '#ffffff' ) >= 4.5 ? '#ffffff' : '#10151c';
	$on_dark    = defter_contrast( $accent_dk, '#10151c' ) >= 4.5 ? '#10151c' : '#ffffff';
	$light_vars = sprintf(
		'--defter-accent:%1$s;--defter-accent-hover:%2$s;--defter-accent-soft:%3$s;--defter-on-accent:%4$s;',
		$accent,
		defter_mix( $accent, '#000000', 0.18 ),
		defter_mix( $accent, '#ffffff', 0.9 ),
		$on_accent
	);
	$dark_vars  = sprintf(
		'--defter-accent:%1$s;--defter-accent-hover:%2$s;--defter-accent-soft:%3$s;--defter-on-accent:%4$s;',
		$accent_dk,
		defter_mix( $accent_dk, '#ffffff', 0.2 ),
		defter_mix( $accent_dk, $night, 0.84 ),
		$on_dark
	);
	return ':root{' . $light_vars . '}[data-scheme="dark"]{' . $dark_vars . '}';
}
