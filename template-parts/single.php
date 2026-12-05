<?php
/**
 * Single post body.
 *
 * @package Defter
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'defter-entry' ); ?>>
	<header class="entry-header">
		<?php defter_breadcrumbs(); ?>
		<?php defter_category_ribbon(); ?>
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
		<?php defter_post_meta( true ); ?>
	</header>
	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="entry-media">
			<?php the_post_thumbnail( 'defter-wide' ); ?>
			<?php if ( get_the_post_thumbnail_caption() ) : ?>
				<figcaption><?php the_post_thumbnail_caption(); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endif; ?>
	<?php defter_ad( 'ad-before' ); ?>
	<div class="entry-content">
		<?php
		the_content();
		wp_link_pages( array( 'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'defter' ), 'after' => '</nav>' ) );
		?>
	</div>
	<?php
	$defter_tags = get_the_tag_list( '<ul class="entry-tags"><li>', '</li><li>', '</li></ul>' );
	if ( $defter_tags && ! is_wp_error( $defter_tags ) ) {
		echo '<footer class="entry-footer"><h2 class="screen-reader-text">' . esc_html__( 'Tags', 'defter' ) . '</h2>' . $defter_tags . '</footer>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core output
	}
	defter_ad( 'ad-after' );
	if ( get_theme_mod( 'defter_author_box', true ) ) {
		get_template_part( 'template-parts/author' );
	}
	the_post_navigation(
		array(
			'prev_text' => '<span class="nav-label">' . esc_html__( 'Previous post', 'defter' ) . '</span><span class="nav-title">%title</span>',
			'next_text' => '<span class="nav-label">' . esc_html__( 'Next post', 'defter' ) . '</span><span class="nav-title">%title</span>',
		)
	);
	?>
</article>
<?php
if ( get_theme_mod( 'defter_related', true ) ) {
	get_template_part( 'template-parts/related' );
}
if ( comments_open() || get_comments_number() ) {
	comments_template();
}
