<?php
/**
 * Comments.
 *
 * @package Defter
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="defter-section-title">
			<?php
			$defter_count = get_comments_number();
			/* translators: %s: number of comments */
			echo esc_html( sprintf( _n( '%s comment', '%s comments', $defter_count, 'defter' ), number_format_i18n( $defter_count ) ) );
			?>
		</h2>
		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
		<?php if ( ! comments_open() ) : ?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'defter' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>
	<?php
	comment_form(
		array(
			'title_reply_before' => '<h2 id="reply-title" class="defter-section-title">',
			'title_reply_after'  => '</h2>',
		)
	);
	?>
</section>
