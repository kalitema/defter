<?php
/**
 * Defter functions and definitions.
 *
 * @package Defter
 */

defined( 'ABSPATH' ) || exit;

define( 'DEFTER_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'DEFTER_DIR', get_template_directory() );
define( 'DEFTER_URI', get_template_directory_uri() );

require DEFTER_DIR . '/inc/setup.php';
require DEFTER_DIR . '/inc/colors.php';
require DEFTER_DIR . '/inc/customizer.php';
require DEFTER_DIR . '/inc/template-tags.php';
require DEFTER_DIR . '/inc/icons.php';
require DEFTER_DIR . '/inc/blocks.php';

if ( is_admin() ) {
	require DEFTER_DIR . '/inc/admin-info.php';
}
