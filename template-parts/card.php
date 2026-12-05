<?php
/**
 * Post card for lists. $args['lead'] makes it the large first card of the magazine layout.
 *
 * @package Defter
 */

$defter_lead = ! empty( $args['lead'] );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $defter_lead ? 'defter-card defter-card-lead' : 'defter-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="defter-card-media">
			<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
				<?php the_post_thumbnail( $defter_lead ? 'defter-wide' : 'defter-card', array( 'alt' => '' ) ); ?>
			</a>
			<?php defter_category_ribbon( 'on-media' ); ?>
		</div>
	<?php endif; ?>
	<div class="defter-card-body">
		<?php
		if ( ! has_post_thumbnail() ) {
			defter_category_ribbon();
		}
		if ( is_sticky() && ! is_paged() ) {
			echo '<span class="defter-sticky-note">' . esc_html__( 'Featured', 'defter' ) . '</span>';
		}
		the_title( sprintf( '<h2 class="defter-card-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' );
		defter_post_meta();
		?>
		<div class="defter-card-excerpt"><?php the_excerpt(); ?></div>
	</div>
</article>
