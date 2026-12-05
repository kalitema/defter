<?php
/**
 * Page (no sidebar).
 *
 * @package Defter
 */

get_header();
?>
<div class="defter-wrap defter-layout">
	<main id="primary" class="site-main">
		<?php
		while ( have_posts() ) {
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'defter-entry' ); ?>>
				<header class="entry-header">
					<?php defter_breadcrumbs(); ?>
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="entry-media"><?php the_post_thumbnail( 'defter-wide' ); ?></figure>
				<?php endif; ?>
				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages( array( 'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'defter' ), 'after' => '</nav>' ) );
					?>
				</div>
			</article>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		}
		?>
	</main>
</div>
<?php
get_footer();
