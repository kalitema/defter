<?php
/**
 * Block style and pattern: a lined "notebook sheet" box, used for summaries and notes inside posts.
 *
 * @package Defter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the sheet style and the summary pattern.
 */
function defter_register_blocks() {
	register_block_style(
		'core/group',
		array(
			'name'  => 'defter-sheet',
			'label' => __( 'Notebook sheet', 'defter' ),
		)
	);
	register_block_pattern_category( 'defter', array( 'label' => __( 'Defter', 'defter' ) ) );
	register_block_pattern(
		'defter/summary',
		array(
			'title'       => __( 'Summary box', 'defter' ),
			'description' => __( 'A lined box with a heading and a short list: the key points of a post.', 'defter' ),
			'categories'  => array( 'defter', 'text' ),
			'content'     => '<!-- wp:group {"className":"is-style-defter-sheet"} --><div class="wp-block-group is-style-defter-sheet"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html__( 'In short', 'defter' ) . '</h3><!-- /wp:heading --><!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>' . esc_html__( 'First key point', 'defter' ) . '</li><!-- /wp:list-item --><!-- wp:list-item --><li>' . esc_html__( 'Second key point', 'defter' ) . '</li><!-- /wp:list-item --><!-- wp:list-item --><li>' . esc_html__( 'Third key point', 'defter' ) . '</li><!-- /wp:list-item --></ul><!-- /wp:list --></div><!-- /wp:group -->',
		)
	);
}
add_action( 'init', 'defter_register_blocks' );
