<?php
/**
 * Not found.
 *
 * @package Defter
 */

get_header();
?>
<div class="defter-wrap defter-layout">
	<main id="primary" class="site-main">
		<section class="defter-sheet-note error-404">
			<p class="defter-404-code">404</p>
			<h1 class="page-title"><?php esc_html_e( 'This page is not in the notebook', 'defter' ); ?></h1>
			<p><?php esc_html_e( 'The address may be mistyped or the post may have moved. Search for it or start from the home page.', 'defter' ); ?></p>
			<?php get_search_form(); ?>
			<p><a class="defter-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'defter' ); ?></a></p>
		</section>
	</main>
</div>
<?php
get_footer();
