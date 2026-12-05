<?php
/**
 * Single post.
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
			get_template_part( 'template-parts/single' );
		}
		?>
	</main>
	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
