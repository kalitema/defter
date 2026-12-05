<?php
/**
 * Header.
 *
 * @package Defter
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'defter' ); ?></a>
<?php if ( is_singular( 'post' ) && get_theme_mod( 'defter_progress', true ) ) : ?>
	<div class="defter-progress" aria-hidden="true"><span></span></div>
<?php endif; ?>
<header class="site-header">
	<div class="defter-wrap header-inner">
		<?php defter_site_branding(); ?>
		<?php if ( has_nav_menu( 'primary' ) ) : ?>
		<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary menu', 'defter' ); ?>">
			<div class="nav-search"><?php get_search_form(); ?></div>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => false,
					'depth'          => 2,
				)
			);
			?>
		</nav>
		<?php endif; ?>
		<div class="header-tools">
			<button type="button" class="defter-tool search-toggle" aria-expanded="false" aria-controls="defter-search">
				<?php echo defter_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Search', 'defter' ); ?></span>
			</button>
			<?php if ( get_theme_mod( 'defter_scheme_toggle', true ) ) : ?>
				<button type="button" class="defter-tool scheme-toggle" aria-label="<?php esc_attr_e( 'Switch to dark mode', 'defter' ); ?>">
					<?php echo defter_icon( 'moon' ) . defter_icon( 'sun' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG ?>
				</button>
			<?php endif; ?>
			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<button type="button" class="defter-tool menu-toggle" aria-expanded="false" aria-controls="site-navigation" aria-label="<?php esc_attr_e( 'Open menu', 'defter' ); ?>">
					<?php echo defter_icon( 'menu' ) . defter_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG ?>
				</button>
			<?php endif; ?>
		</div>
	</div>
	<div id="defter-search" class="header-search" hidden>
		<div class="defter-wrap"><?php get_search_form(); ?></div>
	</div>
</header>
<?php defter_ad( 'ad-header' ); ?>
