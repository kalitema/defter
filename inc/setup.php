<?php
/**
 * Theme setup: supports, menus, widget areas, assets.
 *
 * @package Defter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports, menus and image sizes.
 */
function defter_setup() {
	load_theme_textdomain( 'defter', DEFTER_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );

	// 16:9 cards and a 1200 px wide image for large previews (Google Discover asks for at least 1200 px).
	add_image_size( 'defter-card', 720, 405, true );
	add_image_size( 'defter-wide', 1200, 675, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'defter' ),
			'footer'  => __( 'Footer menu', 'defter' ),
			'social'  => __( 'Social links', 'defter' ),
		)
	);
}
add_action( 'after_setup_theme', 'defter_setup' );

/**
 * Content width for embeds and images.
 */
function defter_content_width() {
	$GLOBALS['content_width'] = 720; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
}
add_action( 'after_setup_theme', 'defter_content_width', 0 );

/**
 * Widget areas: sidebar, ad slots and footer columns.
 */
function defter_widgets_init() {
	$common = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);
	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Sidebar', 'defter' ),
				'id'          => 'sidebar-1',
				'description' => __( 'Shown next to posts and archives.', 'defter' ),
			)
		)
	);
	foreach ( defter_ad_slots() as $id => $slot ) {
		register_sidebar(
			array(
				'name'          => $slot['name'],
				'id'            => $id,
				'description'   => $slot['description'],
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h2 class="screen-reader-text">',
				'after_title'   => '</h2>',
			)
		);
	}
	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array_merge(
				$common,
				array(
					/* translators: %d: footer column number */
					'name' => sprintf( __( 'Footer column %d', 'defter' ), $i ),
					'id'   => 'footer-' . $i,
				)
			)
		);
	}
}
add_action( 'widgets_init', 'defter_widgets_init' );

/**
 * Ad slots. Each is a widget area with a reserved height (Customizer) so a late ad does not push the page.
 *
 * @return array
 */
function defter_ad_slots() {
	return array(
		'ad-header' => array(
			'name'        => __( 'Ad: below header', 'defter' ),
			'description' => __( 'Full width, below the header on every page. Paste your ad code into a Custom HTML widget.', 'defter' ),
		),
		'ad-before' => array(
			'name'        => __( 'Ad: before post content', 'defter' ),
			'description' => __( 'Between the featured image and the first paragraph of a post.', 'defter' ),
		),
		'ad-after'  => array(
			'name'        => __( 'Ad: after post content', 'defter' ),
			'description' => __( 'After the post text, before the author box.', 'defter' ),
		),
		'ad-list'   => array(
			'name'        => __( 'Ad: between posts in lists', 'defter' ),
			'description' => __( 'Inside the post list on the blog, category and search pages. Frequency is set in the Customizer.', 'defter' ),
		),
		'ad-sidebar' => array(
			'name'        => __( 'Ad: sticky sidebar', 'defter' ),
			'description' => __( 'At the bottom of the sidebar; stays in view while scrolling on wide screens.', 'defter' ),
		),
	);
}

/**
 * Styles and scripts.
 */
function defter_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'defter-fonts', DEFTER_URI . '/assets/css/fonts.css', array(), $theme_version );
	wp_enqueue_style( 'defter', get_stylesheet_uri(), array( 'defter-fonts' ), $theme_version );
	wp_add_inline_style( 'defter', defter_color_css() );

	wp_enqueue_script(
		'defter',
		DEFTER_URI . '/assets/js/defter.js',
		array(),
		$theme_version,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'defter',
		'defterText',
		array(
			'menuOpen'  => __( 'Open menu', 'defter' ),
			'menuClose' => __( 'Close menu', 'defter' ),
			'toDark'    => __( 'Switch to dark mode', 'defter' ),
			'toLight'   => __( 'Switch to light mode', 'defter' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'defter_assets' );

/**
 * Preload the main text font (the only one needed for first paint).
 */
function defter_preload_font() {
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( DEFTER_URI . '/assets/fonts/open-sans.woff2' ) );
}
add_action( 'wp_head', 'defter_preload_font', 1 );

/**
 * Applies the saved light/dark choice before first paint, so the page does not flash.
 * The choice lives only in the visitor's browser (localStorage); nothing is sent anywhere.
 */
function defter_color_scheme_script() {
	$default = get_theme_mod( 'defter_scheme', 'auto' );
	?>
	<script>(function(){var d=document.documentElement,s=<?php echo wp_json_encode( $default ); ?>,v=null;try{v=localStorage.getItem('defter-scheme');}catch(e){}if(v!=='light'&&v!=='dark'){v=s==='auto'?(window.matchMedia&&matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light'):s;}d.setAttribute('data-scheme',v);})();</script>
	<?php
}
add_action( 'wp_head', 'defter_color_scheme_script', 0 );

/**
 * Body classes for layout choices.
 *
 * @param array $classes Body classes.
 * @return array
 */
function defter_body_classes( $classes ) {
	$classes[] = 'defter-sidebar-' . defter_sidebar_position();
	$classes[] = 'defter-header-' . sanitize_html_class( get_theme_mod( 'defter_header_layout', 'side' ) );
	$classes[] = 'defter-fonts-' . sanitize_html_class( get_theme_mod( 'defter_fonts', 'sans' ) );
	if ( get_theme_mod( 'defter_sticky_sidebar', true ) ) {
		$classes[] = 'defter-sticky-sidebar';
	}
	if ( ! get_option( 'show_avatars' ) ) {
		$classes[] = 'defter-no-avatars';
	}
	return $classes;
}
add_filter( 'body_class', 'defter_body_classes' );

/**
 * Sidebar position for the current view: none on pages and when the sidebar is empty.
 *
 * @return string right|left|none
 */
function defter_sidebar_position() {
	$position = get_theme_mod( 'defter_sidebar', 'right' );
	if ( is_page() || is_404() || ( ! is_active_sidebar( 'sidebar-1' ) && ! is_active_sidebar( 'ad-sidebar' ) ) ) {
		return 'none';
	}
	return in_array( $position, array( 'right', 'left', 'none' ), true ) ? $position : 'right';
}

/**
 * Shorter excerpts for cards.
 *
 * @return int
 */
function defter_excerpt_length() {
	return 28;
}
add_filter( 'excerpt_length', 'defter_excerpt_length' );

/**
 * Plain ellipsis after excerpts.
 *
 * @return string
 */
function defter_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'defter_excerpt_more' );
