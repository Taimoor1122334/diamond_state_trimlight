<?php
/**
 * Create the Home, Our Work, and Contact pages when the theme is activated.
 *
 * @package Diamond_State_Trimlight
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_switch_theme', 'dsl_seed_site' );
add_action( 'admin_notices', 'dsl_activation_notice' );

/**
 * Publish the three marketing pages and point the front page at Home.
 */
function dsl_seed_site() {
	$defaults = dsl_defaults();
	$contact_hero = isset( $defaults['contactPage'] ) && is_array( $defaults['contactPage'] ) ? $defaults['contactPage'] : array();

	$home_id = dsl_ensure_page(
		'home',
		'Home',
		dsl_block_markup( 'dsl/hero' )
		. dsl_block_markup( 'dsl/points' )
		. dsl_block_markup( 'dsl/split' )
		. dsl_block_markup( 'dsl/work-grid' )
		. dsl_block_markup( 'dsl/quote-band' )
		. dsl_block_markup( 'dsl/faq' )
		. dsl_block_markup( 'dsl/cta' )
	);
	dsl_ensure_page(
		'portfolio',
		'Our Work',
		dsl_block_markup( 'dsl/page-hero' ) . dsl_block_markup( 'dsl/portfolio' )
	);
	dsl_ensure_page(
		'contact',
		'Contact',
		dsl_block_markup(
			'dsl/page-hero',
			array(
				'imageUrl' => isset( $contact_hero['imageUrl'] ) ? (string) $contact_hero['imageUrl'] : '',
				'title'    => isset( $contact_hero['title'] ) ? (string) $contact_hero['title'] : '',
				'subtitle' => isset( $contact_hero['subtitle'] ) ? (string) $contact_hero['subtitle'] : '',
			)
		) . dsl_block_markup( 'dsl/contact' )
	);

	if ( $home_id && ( 'page' !== get_option( 'show_on_front' ) || ! (int) get_option( 'page_on_front' ) ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}

	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();

	if ( 'Just another WordPress site' === (string) get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Permanent lighting across Arkansas.' );
	}

	$email = isset( $defaults['contact']['email'] ) ? (string) $defaults['contact']['email'] : '';
	if ( is_email( $email ) && ! is_email( (string) get_option( 'dsl_contact_recipient' ) ) ) {
		update_option( 'dsl_contact_recipient', $email );
	}

	set_transient( 'dsl_activation_notice', 1, DAY_IN_SECONDS );
}

/**
 * Create a page when its slug is missing, or fill it when the content is empty.
 *
 * @param string $slug    Page slug.
 * @param string $title   Page title.
 * @param string $content Block markup.
 */
function dsl_ensure_page( $slug, $title, $content ) {
	$existing = get_page_by_path( $slug );
	if ( $existing instanceof WP_Post ) {
		if ( '' === trim( $existing->post_content ) ) {
			wp_update_post(
				array(
					'ID'           => $existing->ID,
					'post_content' => $content,
				)
			);
		}
		return (int) $existing->ID;
	}

	$page_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
		),
		true
	);

	return is_wp_error( $page_id ) ? 0 : (int) $page_id;
}

/**
 * Tell the editor where to change the new pages.
 */
function dsl_activation_notice() {
	if ( ! get_transient( 'dsl_activation_notice' ) || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$home = (int) get_option( 'page_on_front' );
	$link = $home ? get_edit_post_link( $home, 'raw' ) : admin_url( 'edit.php?post_type=page' );
	if ( ! $link ) {
		$link = admin_url( 'edit.php?post_type=page' );
	}
	echo '<div class="notice notice-success is-dismissible"><p>'
		. esc_html__( 'Diamond State pages are ready. Edit Home, Our Work, and Contact with the Diamond State blocks. Header and footer are edited in Appearance → Editor.', 'dsl' )
		. ' <a href="' . esc_url( $link ) . '">' . esc_html__( 'Edit the home page', 'dsl' ) . '</a></p></div>';
}
