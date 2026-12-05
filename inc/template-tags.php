<?php
/**
 * Template helpers.
 *
 * @package Defter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Reading time in minutes (about 200 words a minute; Turkish words are long, so this is a fair average).
 *
 * @param int|null $post_id Post ID.
 * @return int
 */
function defter_reading_minutes( $post_id = null ) {
	$text  = wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', $post_id ) ) );
	$words = count( preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Post meta line: date, optional updated date, reading time.
 *
 * @param bool $single Whether this is the single post header.
 */
function defter_post_meta( $single = false ) {
	$parts = array();
	$parts[] = sprintf(
		'<time class="published" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
	if ( $single && get_theme_mod( 'defter_updated_date', true ) && get_the_modified_time( 'U' ) - get_the_time( 'U' ) > DAY_IN_SECONDS ) {
		$parts[] = sprintf(
			/* translators: %s: date */
			esc_html__( 'Updated %s', 'defter' ),
			sprintf( '<time class="updated" datetime="%1$s">%2$s</time>', esc_attr( get_the_modified_date( DATE_W3C ) ), esc_html( get_the_modified_date() ) )
		);
	}
	if ( get_theme_mod( 'defter_reading_time', true ) && 'post' === get_post_type() ) {
		$minutes = defter_reading_minutes();
		/* translators: %d: minutes */
		$parts[] = esc_html( sprintf( _n( '%d min read', '%d min read', $minutes, 'defter' ), $minutes ) );
	}
	if ( $single ) {
		$parts[] = sprintf(
			'<span class="author vcard"><a class="url fn n" href="%1$s">%2$s</a></span>',
			esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ),
			esc_html( get_the_author() )
		);
	}
	echo '<div class="entry-meta"><span>' . implode( '</span><span>', $parts ) . '</span></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above
}

/**
 * First category as a bookmark ribbon.
 *
 * @param string $extra_class Extra class.
 */
function defter_category_ribbon( $extra_class = '' ) {
	$categories = get_the_category();
	if ( ! $categories || 'post' !== get_post_type() ) {
		return;
	}
	$category = $categories[0];
	printf(
		'<a class="defter-ribbon %1$s" href="%2$s">%3$s</a>',
		esc_attr( $extra_class ),
		esc_url( get_category_link( $category ) ),
		esc_html( $category->name )
	);
}

/**
 * Breadcrumbs: Rank Math or Yoast SEO when active (they add structured data), otherwise a plain trail.
 */
function defter_breadcrumbs() {
	if ( ! get_theme_mod( 'defter_breadcrumbs', true ) || is_front_page() ) {
		return;
	}
	if ( function_exists( 'rank_math_the_breadcrumbs' ) ) {
		echo '<nav class="defter-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumbs', 'defter' ) . '">';
		rank_math_the_breadcrumbs();
		echo '</nav>';
		return;
	}
	if ( function_exists( 'yoast_breadcrumb' ) ) {
		yoast_breadcrumb( '<nav class="defter-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumbs', 'defter' ) . '">', '</nav>' );
		return;
	}
	$items = array( '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'defter' ) . '</a>' );
	if ( is_single() ) {
		$categories = get_the_category();
		if ( $categories ) {
			$items[] = '<a href="' . esc_url( get_category_link( $categories[0] ) ) . '">' . esc_html( $categories[0]->name ) . '</a>';
		}
	} elseif ( is_page() && wp_get_post_parent_id() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$items[] = '<a href="' . esc_url( get_permalink( $ancestor ) ) . '">' . esc_html( get_the_title( $ancestor ) ) . '</a>';
		}
	}
	if ( is_singular() && '' !== get_the_title() ) {
		$items[] = '<span aria-current="page">' . esc_html( wp_strip_all_tags( get_the_title() ) ) . '</span>';
	}
	if ( count( $items ) < 2 ) {
		return;
	}
	echo '<nav class="defter-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumbs', 'defter' ) . '"><ol><li>' . implode( '</li><li>', $items ) . '</li></ol></nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above
}

/**
 * Prints an ad slot. Keeps its reserved height even before the ad loads; prints nothing when the slot is empty.
 *
 * @param string $slot Widget area id.
 */
function defter_ad( $slot ) {
	if ( ! is_active_sidebar( $slot ) ) {
		return;
	}
	$height = (int) get_theme_mod( 'defter_' . str_replace( '-', '_', $slot ) . '_height', defter_ad_default_height( $slot ) );
	printf( '<aside class="defter-ad defter-%1$s" style="--defter-ad-height:%2$dpx">', esc_attr( $slot ), absint( $height ) );
	if ( get_theme_mod( 'defter_ad_label', true ) ) {
		echo '<span class="defter-ad-label">' . esc_html__( 'Advertisement', 'defter' ) . '</span>';
	}
	echo '<div class="defter-ad-inner">';
	dynamic_sidebar( $slot );
	echo '</div></aside>';
}

/**
 * Numbered pagination with a "Page 2 of 14" note.
 */
function defter_pagination() {
	global $wp_query;
	if ( $wp_query->max_num_pages < 2 ) {
		return;
	}
	$current = max( 1, (int) get_query_var( 'paged' ) );
	echo '<nav class="defter-pagination" aria-label="' . esc_attr__( 'Posts', 'defter' ) . '">';
	echo '<p class="defter-page-count">' . esc_html( sprintf( /* translators: 1: current page, 2: total pages */ __( 'Page %1$d of %2$d', 'defter' ), $current, $wp_query->max_num_pages ) ) . '</p>';
	echo '<div class="defter-page-links">';
	echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core output
		array(
			'mid_size'  => 1,
			'prev_text' => defter_icon( 'prev' ) . '<span class="screen-reader-text">' . esc_html__( 'Previous page', 'defter' ) . '</span>',
			'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Next page', 'defter' ) . '</span>' . defter_icon( 'next' ),
		)
	);
	echo '</div></nav>';
}

/**
 * Site logo or title.
 */
function defter_site_branding() {
	echo '<div class="site-branding">';
	if ( has_custom_logo() ) {
		the_custom_logo();
	}
	$tag = is_front_page() && is_home() ? 'h1' : 'p';
	if ( ! has_custom_logo() || display_header_text() ) {
		printf( '<%1$s class="site-title"><a href="%2$s" rel="home">%3$s</a></%1$s>', tag_escape( $tag ), esc_url( home_url( '/' ) ), esc_html( get_bloginfo( 'name' ) ) );
	}
	$description = get_bloginfo( 'description', 'display' );
	if ( $description && display_header_text() ) {
		echo '<p class="site-description">' . esc_html( $description ) . '</p>';
	}
	echo '</div>';
}

/**
 * Footer credit: the theme name linking to the author site. Can be turned off in the Customizer.
 */
function defter_credit() {
	if ( ! get_theme_mod( 'defter_credit', true ) ) {
		return;
	}
	printf(
		/* translators: 1: theme name with link, 2: WordPress link */
		esc_html__( '%1$s theme, powered by %2$s', 'defter' ),
		'<a href="' . esc_url( 'https://kalitema.com/' ) . '">Defter</a>',
		'<a href="' . esc_url( __( 'https://wordpress.org/', 'defter' ) ) . '">WordPress</a>'
	);
}
