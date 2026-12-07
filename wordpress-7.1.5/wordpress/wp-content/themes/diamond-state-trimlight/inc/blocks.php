<?php
/**
 * Register Diamond State blocks and shared assets.
 *
 * @package Diamond_State_Trimlight
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'block_categories_all', 'dsl_block_category' );
add_action( 'init', 'dsl_register_assets', 9 );
add_action( 'init', 'dsl_register_blocks', 10 );
add_action( 'wp_enqueue_scripts', 'dsl_enqueue_front' );
add_action( 'enqueue_block_editor_assets', 'dsl_enqueue_editor' );
add_filter( 'body_class', 'dsl_body_class' );
add_filter( 'document_title_parts', 'dsl_document_title' );
add_action( 'wp_head', 'dsl_meta_description', 1 );

/**
 * Put the site blocks at the top of the inserter.
 *
 * @param array<int, array<string, mixed>> $categories Block categories.
 * @return array<int, array<string, mixed>>
 */
function dsl_block_category( $categories ) {
	array_unshift(
		$categories,
		array(
			'slug'  => 'dsl',
			'title' => __( 'Diamond State', 'dsl' ),
		)
	);
	return $categories;
}

/**
 * Block definitions. Defaults come from assets/defaults.json.
 *
 * @return array<string, array<string, string>>
 */
function dsl_block_registry() {
	return array(
		'dsl/site-header' => array(
			'title'       => __( 'Site Header', 'dsl' ),
			'description' => __( 'Rainbow bar, logo, navigation, phone, and quote button.', 'dsl' ),
			'icon'        => 'menu',
			'defaults'    => 'header',
			'render'      => 'dsl_render_site_header',
		),
		'dsl/hero' => array(
			'title'       => __( 'Hero Slider', 'dsl' ),
			'description' => __( 'Homepage slideshow with headline, quote button, and phone.', 'dsl' ),
			'icon'        => 'images-alt2',
			'defaults'    => 'hero',
			'render'      => 'dsl_render_hero',
		),
		'dsl/points' => array(
			'title'       => __( 'Feature Points', 'dsl' ),
			'description' => __( 'Three reasons cards, such as What you get.', 'dsl' ),
			'icon'        => 'grid-view',
			'defaults'    => 'points',
			'render'      => 'dsl_render_points',
		),
		'dsl/split' => array(
			'title'       => __( 'Image and Text', 'dsl' ),
			'description' => __( 'Photo beside a heading and paragraphs.', 'dsl' ),
			'icon'        => 'columns',
			'defaults'    => 'split',
			'render'      => 'dsl_render_split',
		),
		'dsl/work-grid' => array(
			'title'       => __( 'Project Grid', 'dsl' ),
			'description' => __( 'A short grid of installs that links to the portfolio.', 'dsl' ),
			'icon'        => 'format-gallery',
			'defaults'    => 'work',
			'render'      => 'dsl_render_work_grid',
		),
		'dsl/quote-band' => array(
			'title'       => __( 'Testimonial', 'dsl' ),
			'description' => __( 'Quote over a full-width photo.', 'dsl' ),
			'icon'        => 'format-quote',
			'defaults'    => 'quote',
			'render'      => 'dsl_render_quote_band',
		),
		'dsl/faq' => array(
			'title'       => __( 'Questions', 'dsl' ),
			'description' => __( 'Intro, contact button, and a list of questions.', 'dsl' ),
			'icon'        => 'editor-help',
			'defaults'    => 'faq',
			'render'      => 'dsl_render_faq',
		),
		'dsl/cta' => array(
			'title'       => __( 'Call to Action', 'dsl' ),
			'description' => __( 'Green closing band with a quote button and phone.', 'dsl' ),
			'icon'        => 'megaphone',
			'defaults'    => 'cta',
			'render'      => 'dsl_render_cta',
		),
		'dsl/page-hero' => array(
			'title'       => __( 'Page Hero', 'dsl' ),
			'description' => __( 'Interior page photo with a title and short line.', 'dsl' ),
			'icon'        => 'cover-image',
			'defaults'    => 'pageHero',
			'render'      => 'dsl_render_page_hero',
		),
		'dsl/portfolio' => array(
			'title'       => __( 'Portfolio Gallery', 'dsl' ),
			'description' => __( 'Filterable installs with a large photo viewer.', 'dsl' ),
			'icon'        => 'portfolio',
			'defaults'    => 'portfolio',
			'render'      => 'dsl_render_portfolio',
		),
		'dsl/contact' => array(
			'title'       => __( 'Contact Section', 'dsl' ),
			'description' => __( 'Contact details and the message form.', 'dsl' ),
			'icon'        => 'email',
			'defaults'    => 'contact',
			'render'      => 'dsl_render_contact',
		),
		'dsl/site-footer' => array(
			'title'       => __( 'Site Footer', 'dsl' ),
			'description' => __( 'Logo, address, phone, links, and quote button.', 'dsl' ),
			'icon'        => 'admin-site-alt3',
			'defaults'    => 'footer',
			'render'      => 'dsl_render_site_footer',
		),
		'dsl/message' => array(
			'title'       => __( 'Message', 'dsl' ),
			'description' => __( 'A short note with a button, used for the missing-page screen.', 'dsl' ),
			'icon'        => 'info',
			'defaults'    => 'message',
			'render'      => 'dsl_render_message',
		),
	);
}

/**
 * Register scripts and styles before the blocks that use them.
 */
function dsl_register_assets() {
	$uri = get_template_directory_uri();
	wp_register_style( 'dsl-site', $uri . '/assets/css/site.css', array(), dsl_asset_ver( '/assets/css/site.css' ) );
	wp_register_style( 'dsl-editor-ui', $uri . '/assets/css/editor.css', array(), dsl_asset_ver( '/assets/css/editor.css' ) );
	wp_register_script( 'dsl-view', $uri . '/assets/js/site.js', array(), dsl_asset_ver( '/assets/js/site.js' ), true );
	wp_register_script(
		'dsl-editor',
		$uri . '/assets/js/editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ),
		dsl_asset_ver( '/assets/js/editor.js' ),
		true
	);
	$json = wp_json_encode( dsl_defaults() );
	if ( ! is_string( $json ) ) {
		$json = '{}';
	}
	wp_add_inline_script( 'dsl-editor', 'window.dslDefaults = ' . str_replace( '<', '\u003c', $json ) . ';', 'before' );
}

/**
 * Register every Diamond State block.
 */
function dsl_register_blocks() {
	$defs = dsl_defaults();
	foreach ( dsl_block_registry() as $name => $config ) {
		$key    = $config['defaults'];
		$values = isset( $defs[ $key ] ) && is_array( $defs[ $key ] ) ? $defs[ $key ] : array();
		register_block_type(
			$name,
			array(
				'api_version'     => 3,
				'title'           => $config['title'],
				'description'     => $config['description'],
				'category'        => 'dsl',
				'icon'            => $config['icon'],
				'attributes'      => dsl_attribute_schema( $values ),
				'supports'        => array(
					'html'   => false,
					'anchor' => true,
					'align'  => array( 'full' ),
				),
				'editor_script'   => 'dsl-editor',
				'style'           => 'dsl-site',
				'view_script'     => 'dsl-view',
				'render_callback' => $config['render'],
			)
		);
	}
}

/**
 * Front-end assets. Header and footer always need the shared stylesheet and behavior.
 */
function dsl_enqueue_front() {
	wp_enqueue_style( 'dsl-site' );
	wp_enqueue_script( 'dsl-view' );
}

/**
 * Sidebar controls for the block editor.
 */
function dsl_enqueue_editor() {
	wp_enqueue_style( 'dsl-editor-ui' );
	wp_enqueue_script( 'dsl-editor' );
}

/**
 * Mark the front-end body so theme CSS does not restyle wp-admin.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function dsl_body_class( $classes ) {
	$classes[] = 'dsl-theme';
	return $classes;
}

/**
 * Match the original homepage title.
 *
 * @param array<string, string> $parts Title parts.
 * @return array<string, string>
 */
function dsl_document_title( $parts ) {
	if ( is_front_page() ) {
		$parts['title'] = 'Diamond State Trimlight';
		$parts['site']  = 'Permanent Lighting in Arkansas';
		unset( $parts['tagline'] );
	}
	return $parts;
}

/**
 * Short descriptions for the three public pages.
 */
function dsl_meta_description() {
	$description = '';
	if ( is_front_page() ) {
		$description = 'Locally owned Trimlight dealer serving Arkansas. Permanent lighting for homes and commercial buildings.';
	} elseif ( is_page( 'portfolio' ) ) {
		$description = 'Trimlight installs around Arkansas for homes and commercial buildings.';
	} elseif ( is_page( 'contact' ) ) {
		$description = 'Contact Diamond State Trimlight in Hot Springs, Arkansas.';
	}
	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}
}
