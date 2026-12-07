<?php
/**
 * Shared helpers for Diamond State blocks.
 *
 * @package Diamond_State_Trimlight
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default block content, shared by PHP and the block editor.
 *
 * @return array<string, mixed>
 */
function dsl_defaults() {
	static $data = null;
	if ( null !== $data ) {
		return $data;
	}
	$path = get_template_directory() . '/assets/defaults.json';
	$raw  = is_readable( $path ) ? file_get_contents( $path ) : false;
	$decoded = is_string( $raw ) ? json_decode( $raw, true ) : null;
	$data = is_array( $decoded ) ? $decoded : array();
	return $data;
}

/**
 * Cache-bust a theme asset.
 *
 * @param string $relative Path beginning with a slash.
 */
function dsl_asset_ver( $relative ) {
	$path = get_template_directory() . $relative;
	return file_exists( $path ) ? (string) filemtime( $path ) : '1.0.0';
}

/**
 * Build a block attribute schema from default values.
 *
 * @param array<string, mixed> $values Default values.
 * @return array<string, array<string, mixed>>
 */
function dsl_attribute_schema( $values ) {
	$schema = array();
	foreach ( $values as $key => $value ) {
		if ( is_array( $value ) ) {
			$schema[ $key ] = array(
				'type'    => 'array',
				'default' => $value,
			);
		} else {
			$schema[ $key ] = array(
				'type'    => 'string',
				'default' => (string) $value,
			);
		}
	}
	return $schema;
}

/**
 * Read a string attribute.
 *
 * @param array<string, mixed> $source Attributes or a repeater row.
 */
function dsl_str( $source, $key ) {
	if ( is_array( $source ) && isset( $source[ $key ] ) && ! is_array( $source[ $key ] ) ) {
		return (string) $source[ $key ];
	}
	return '';
}

/**
 * Read a repeater attribute.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return array<int, mixed>
 */
function dsl_items( $attributes, $key ) {
	if ( ! isset( $attributes[ $key ] ) || ! is_array( $attributes[ $key ] ) ) {
		return array();
	}
	return $attributes[ $key ];
}

/**
 * Resolve a stored link to a full URL. Root-relative paths stay inside this site.
 *
 * @param string $url Stored URL or path.
 */
function dsl_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( preg_match( '#^(https?:)?//#i', $url ) || 0 === strpos( $url, 'mailto:' ) || 0 === strpos( $url, 'tel:' ) || 0 === strpos( $url, '#' ) ) {
		return $url;
	}
	if ( '/' !== substr( $url, 0, 1 ) ) {
		$url = '/' . $url;
	}
	return home_url( $url );
}

/**
 * Whether a resolved URL leaves this site.
 *
 * @param string $href Resolved URL.
 */
function dsl_is_external( $href ) {
	if ( ! preg_match( '#^https?://#i', $href ) ) {
		return false;
	}
	$host = wp_parse_url( $href, PHP_URL_HOST );
	$home = wp_parse_url( home_url(), PHP_URL_HOST );
	return $host && $home && strcasecmp( (string) $host, (string) $home ) !== 0;
}

/**
 * Extra attributes for links that leave the site.
 *
 * @param string $href Resolved URL.
 */
function dsl_external_attrs( $href ) {
	return dsl_is_external( $href ) ? ' target="_blank" rel="noreferrer noopener"' : '';
}

/**
 * True when a stored path is the page being viewed.
 *
 * @param string $url Stored URL or path.
 */
function dsl_is_current( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url || '/' === $url ) {
		return is_front_page();
	}
	if ( preg_match( '#^(https?:)?//#i', $url ) || 0 === strpos( $url, 'mailto:' ) || 0 === strpos( $url, 'tel:' ) ) {
		return false;
	}

	$target  = (string) wp_parse_url( dsl_url( $url ), PHP_URL_PATH );
	$current = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
	$home    = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );

	$target  = untrailingslashit( $target );
	$current = untrailingslashit( $current );
	$home    = untrailingslashit( $home );

	if ( '' !== $home && 0 === strpos( $current, $home ) ) {
		$current = untrailingslashit( substr( $current, strlen( $home ) ) );
	}
	if ( '' !== $home && 0 === strpos( $target, $home ) ) {
		$target = untrailingslashit( substr( $target, strlen( $home ) ) );
	}

	$target  = trim( $target, '/' );
	$current = trim( $current, '/' );
	return '' !== $target && $target === $current;
}

/**
 * tel: href from a display phone number.
 *
 * @param string $phone Display phone.
 */
function dsl_tel( $phone ) {
	$digits = preg_replace( '/\D+/', '', (string) $phone );
	return $digits ? 'tel:' . $digits : '';
}

/**
 * Phone link.
 *
 * @param string $phone Display phone.
 * @param string $class CSS class.
 */
function dsl_phone_link( $phone, $class = 'dsl-phone' ) {
	$phone = trim( (string) $phone );
	$tel   = dsl_tel( $phone );
	if ( '' === $phone || '' === $tel ) {
		return '';
	}
	return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $tel ) . '">' . esc_html( $phone ) . '</a>';
}

/**
 * Brand button.
 *
 * @param string $label   Button label.
 * @param string $url     Stored URL.
 * @param string $variant Optional modifier, without the prefix.
 */
function dsl_btn( $label, $url, $variant = '' ) {
	$label = trim( (string) $label );
	$url   = trim( (string) $url );
	if ( '' === $label || '' === $url ) {
		return '';
	}
	$href  = dsl_url( $url );
	$class = 'dsl-btn' . ( '' !== $variant ? ' dsl-btn--' . $variant : '' );
	return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $href ) . '"' . dsl_external_attrs( $href ) . '>' . esc_html( $label ) . '</a>';
}

/**
 * Navigation anchors.
 *
 * @param array<int, mixed> $links Repeater rows.
 * @param string            $class CSS class.
 */
function dsl_nav_anchors( $links, $class ) {
	$html = '';
	foreach ( $links as $link ) {
		if ( ! is_array( $link ) ) {
			continue;
		}
		$label = dsl_str( $link, 'label' );
		$url   = dsl_str( $link, 'url' );
		if ( '' === $label || '' === $url ) {
			continue;
		}
		$href    = dsl_url( $url );
		$current = dsl_is_current( $url );
		$html   .= '<a class="' . esc_attr( $class . ( $current ? ' is-current' : '' ) ) . '" href="' . esc_url( $href ) . '"' . ( $current ? ' aria-current="page"' : '' ) . dsl_external_attrs( $href ) . '>' . esc_html( $label ) . '</a>';
	}
	return $html;
}

/**
 * Rainbow stripe used by the header and footer.
 */
function dsl_rainbow() {
	$colors = array( '#e23d3d', '#f08c1a', '#f2c230', '#38b157', '#2f80ed', '#7a3ff2' );
	$html   = '<div class="dsl-rainbow" aria-hidden="true">';
	foreach ( $colors as $color ) {
		$html .= '<span style="background-color:' . esc_attr( $color ) . '"></span>';
	}
	$html .= '</div>';
	return $html;
}

/**
 * Plain text split into paragraphs. The first paragraph can take an extra class.
 *
 * @param string $text        Stored text. Blank lines separate paragraphs.
 * @param string $first_class Class for the first paragraph.
 */
function dsl_paragraphs( $text, $first_class = '' ) {
	$text = trim( (string) $text );
	if ( '' === $text ) {
		return '';
	}
	$parts = preg_split( "/\r?\n\s*\r?\n/", $text );
	if ( ! is_array( $parts ) ) {
		return '';
	}
	$html = '';
	$index = 0;
	foreach ( $parts as $part ) {
		$part = trim( $part );
		if ( '' === $part ) {
			continue;
		}
		$class = ( 0 === $index && '' !== $first_class ) ? ' class="' . esc_attr( $first_class ) . '"' : '';
		$html .= '<p' . $class . '>' . nl2br( esc_html( $part ) ) . '</p>';
		++$index;
	}
	return $html;
}

/**
 * Serialized self-closing block comment.
 *
 * @param string               $name  Block name.
 * @param array<string, mixed> $attrs Attributes saved with the block.
 */
function dsl_block_markup( $name, $attrs = array() ) {
	$json = empty( $attrs ) ? '' : ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	return '<!-- wp:' . $name . $json . " /-->\n\n";
}
