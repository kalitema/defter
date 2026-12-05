<?php
/**
 * Appearance > Defter: a short setup guide.
 *
 * @package Defter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adds the guide page.
 */
function defter_info_menu() {
	add_theme_page( __( 'Defter guide', 'defter' ), __( 'Defter guide', 'defter' ), 'edit_theme_options', 'defter-guide', 'defter_info_page' );
}
add_action( 'admin_menu', 'defter_info_menu' );

/**
 * Customizer link to a section.
 *
 * @param string $section Section id.
 * @return string
 */
function defter_customizer_link( $section ) {
	return add_query_arg( 'autofocus[section]', $section, admin_url( 'customize.php' ) );
}

/**
 * Renders the guide page.
 */
function defter_info_page() {
	$steps = array(
		array( __( 'Logo and site title', 'defter' ), __( 'Upload a logo or keep the site title as text.', 'defter' ), add_query_arg( 'autofocus[section]', 'title_tagline', admin_url( 'customize.php' ) ) ),
		array( __( 'Colours and dark mode', 'defter' ), __( 'Pick one of four palettes or any accent colour. Choose whether the site follows the visitor\'s device or starts light or dark.', 'defter' ), defter_customizer_link( 'defter_colors' ) ),
		array( __( 'Layout and fonts', 'defter' ), __( 'List, grid or magazine post lists; sidebar right, left or off; plain or serif headings.', 'defter' ), defter_customizer_link( 'defter_layout' ) ),
		array( __( 'Menus', 'defter' ), __( 'Primary menu in the header, footer menu, and a social links menu: add your profile addresses as custom links and the icons appear by themselves.', 'defter' ), admin_url( 'nav-menus.php' ) ),
		array( __( 'Ads', 'defter' ), __( 'Paste ad code into the "Ad:" widget areas with a Custom HTML widget, then set each slot\'s reserved height so the page does not jump while ads load.', 'defter' ), admin_url( 'widgets.php' ) ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Defter guide', 'defter' ); ?></h1>
		<p><?php esc_html_e( 'Five steps to a finished blog. Each link opens the right screen.', 'defter' ); ?></p>
		<table class="widefat striped" style="max-width:900px">
			<tbody>
				<?php foreach ( $steps as $step ) : ?>
					<tr>
						<td style="width:28%"><strong><?php echo esc_html( $step[0] ); ?></strong></td>
						<td><?php echo esc_html( $step[1] ); ?></td>
						<td style="width:120px"><a class="button" href="<?php echo esc_url( $step[2] ); ?>"><?php esc_html_e( 'Open', 'defter' ); ?></a></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<h2><?php esc_html_e( 'Recommended plugins', 'defter' ); ?></h2>
		<p><?php esc_html_e( 'Defter leaves SEO, analytics and forms to plugins. Rank Math or Yoast SEO adds structured data and breadcrumbs that Defter shows; Site Kit by Google connects Search Console and Analytics.', 'defter' ); ?></p>
		<h2><?php esc_html_e( 'Building sites for local businesses?', 'defter' ); ?></h2>
		<p>
			<?php esc_html_e( 'Defter is made by kalitema, which also makes Turkish themes for barbers, hair and beauty salons, restaurants, clinics, estate agents, removal firms and more: each with live demos, WhatsApp buttons and KVKK cookie consent built in.', 'defter' ); ?>
			<a href="<?php echo esc_url( 'https://kalitema.com/' ); ?>"><?php esc_html_e( 'See the themes on kalitema.com', 'defter' ); ?></a>
		</p>
	</div>
	<?php
}
