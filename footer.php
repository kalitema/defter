<?php
/**
 * Footer.
 *
 * @package Defter
 */

?>
<footer class="site-footer">
	<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) ) : ?>
		<div class="defter-wrap footer-widgets">
			<?php
			for ( $defter_i = 1; $defter_i <= 3; $defter_i++ ) {
				echo '<div class="footer-column">';
				dynamic_sidebar( 'footer-' . $defter_i );
				echo '</div>';
			}
			?>
		</div>
	<?php endif; ?>
	<div class="defter-wrap footer-bottom">
		<p class="footer-copy">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'container'      => 'nav',
				'container_class' => 'footer-navigation',
				'container_aria_label' => __( 'Footer menu', 'defter' ),
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		wp_nav_menu(
			array(
				'theme_location' => 'social',
				'container'      => 'nav',
				'container_class' => 'social-navigation',
				'container_aria_label' => __( 'Social links', 'defter' ),
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		?>
		<p class="footer-credit"><?php defter_credit(); ?></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
