<?php
/**
 * Author box on a lined notebook sheet.
 *
 * @package Defter
 */

$defter_author = (int) get_the_author_meta( 'ID' );
?>
<?php $defter_avatar = get_avatar( $defter_author, 72, '', '', array( 'class' => 'defter-author-avatar' ) ); ?>
<section class="defter-author<?php echo $defter_avatar ? '' : ' no-avatar'; ?>" aria-label="<?php esc_attr_e( 'About the author', 'defter' ); ?>">
	<?php echo $defter_avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core output ?>
	<div class="defter-author-text">
		<h2 class="defter-author-name">
			<a href="<?php echo esc_url( get_author_posts_url( $defter_author ) ); ?>"><?php the_author(); ?></a>
		</h2>
		<?php if ( get_the_author_meta( 'description' ) ) : ?>
			<p><?php echo wp_kses_post( get_the_author_meta( 'description' ) ); ?></p>
		<?php endif; ?>
		<a class="defter-author-more" href="<?php echo esc_url( get_author_posts_url( $defter_author ) ); ?>">
			<?php
			/* translators: %s: author name */
			echo esc_html( sprintf( __( 'All posts by %s', 'defter' ), get_the_author() ) );
			?>
		</a>
	</div>
</section>
