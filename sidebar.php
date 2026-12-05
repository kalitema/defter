<?php
/**
 * Sidebar with the sticky ad slot at the bottom.
 *
 * @package Defter
 */

if ( 'none' === defter_sidebar_position() ) {
	return;
}
?>
<aside id="secondary" class="widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'defter' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php if ( is_active_sidebar( 'ad-sidebar' ) ) : ?>
		<div class="defter-sidebar-sticky"><?php defter_ad( 'ad-sidebar' ); ?></div>
	<?php endif; ?>
</aside>
