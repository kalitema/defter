<?php
/**
 * Three more posts from the same category.
 *
 * @package Defter
 */

$defter_categories = wp_get_post_categories( get_the_ID() );
if ( ! $defter_categories ) {
	return;
}
$defter_related = new WP_Query(
	array(
		'category__in'        => $defter_categories,
		'post__not_in'        => array( get_the_ID() ),
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $defter_related->have_posts() ) {
	return;
}
?>
<section class="defter-related" aria-labelledby="defter-related-title">
	<h2 id="defter-related-title" class="defter-section-title"><?php esc_html_e( 'More to read', 'defter' ); ?></h2>
	<div class="defter-posts defter-posts-grid defter-posts-three">
		<?php
		while ( $defter_related->have_posts() ) {
			$defter_related->the_post();
			get_template_part( 'template-parts/card' );
		}
		wp_reset_postdata();
		?>
	</div>
</section>
