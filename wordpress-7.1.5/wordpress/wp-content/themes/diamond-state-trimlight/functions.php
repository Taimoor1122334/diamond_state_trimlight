<?php
/**
 * Diamond State Trimlight.
 *
 * @package Diamond_State_Trimlight
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/render.php';
require get_template_directory() . '/inc/contact.php';
require get_template_directory() . '/inc/blocks.php';
require get_template_directory() . '/inc/seed.php';

add_action( 'after_setup_theme', 'dsl_setup' );

/**
 * Theme supports used by the block editor and the media library.
 */
function dsl_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/site.css' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
}
