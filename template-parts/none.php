<?php
/**
 * Nothing found.
 *
 * @package Defter
 */

?>
<section class="defter-sheet-note no-results">
	<h2 class="page-title"><?php esc_html_e( 'Nothing here yet', 'defter' ); ?></h2>
	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'No posts match your search. Try fewer or different words.', 'defter' ); ?></p>
		<?php get_search_form(); ?>
	<?php elseif ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
		<p>
			<?php
			printf(
				/* translators: %s: link to the new post screen */
				esc_html__( 'Write your first post: %s', 'defter' ),
				'<a href="' . esc_url( admin_url( 'post-new.php' ) ) . '">' . esc_html__( 'New post', 'defter' ) . '</a>'
			);
			?>
		</p>
	<?php else : ?>
		<p><?php esc_html_e( 'This page has no posts. Search might help.', 'defter' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</section>
