<?php
/**
 * Post lists: blog, archives and search.
 *
 * @package Defter
 */

get_header();

$defter_layout = get_theme_mod( 'defter_home_layout', 'list' );
$defter_every  = max( 2, (int) get_theme_mod( 'defter_ad_list_every', '4' ) );
?>
<div class="defter-wrap defter-layout">
	<main id="primary" class="site-main">
		<?php if ( is_archive() || is_search() || ( is_home() && ! is_front_page() ) ) : ?>
			<header class="page-header">
				<?php
				if ( is_search() ) {
					/* translators: %s: search query */
					echo '<h1 class="page-title">' . esc_html( sprintf( __( 'Search results for "%s"', 'defter' ), get_search_query() ) ) . '</h1>';
				} elseif ( is_home() ) {
					echo '<h1 class="page-title">' . esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) ) . '</h1>';
				} else {
					the_archive_title( '<h1 class="page-title">', '</h1>' );
					the_archive_description( '<div class="archive-description">', '</div>' );
				}
				?>
			</header>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="defter-posts defter-posts-<?php echo esc_attr( $defter_layout ); ?>">
				<?php
				$defter_count = 0;
				while ( have_posts() ) {
					the_post();
					++$defter_count;
					$defter_lead = 'magazine' === $defter_layout && 1 === $defter_count && ! is_paged();
					get_template_part( 'template-parts/card', null, array( 'lead' => $defter_lead ) );
					if ( 0 === $defter_count % $defter_every && $defter_count < $wp_query->post_count ) {
						defter_ad( 'ad-list' );
					}
				}
				?>
			</div>
			<?php defter_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/none' ); ?>
		<?php endif; ?>
	</main>
	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
