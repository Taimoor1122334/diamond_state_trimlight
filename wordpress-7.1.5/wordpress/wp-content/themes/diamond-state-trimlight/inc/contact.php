<?php
/**
 * Contact form delivery.
 *
 * @package Diamond_State_Trimlight
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_post_nopriv_dsl_contact', 'dsl_handle_contact' );
add_action( 'admin_post_dsl_contact', 'dsl_handle_contact' );
add_action( 'save_post', 'dsl_capture_contact_email' );

/**
 * Send the contact form to the address saved on the Contact block.
 */
function dsl_handle_contact() {
	$fallback = home_url( '/' );
	$redirect = isset( $_POST['redirect'] ) ? esc_url_raw( wp_unslash( $_POST['redirect'] ) ) : $fallback;
	$redirect = wp_validate_redirect( $redirect, $fallback );
	$redirect = remove_query_arg( array( 'dsl_sent', 'dsl_error' ), $redirect );

	$fail = function () use ( $redirect ) {
		wp_safe_redirect( add_query_arg( 'dsl_error', '1', $redirect ) );
		exit;
	};

	$nonce = isset( $_POST['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'dsl_contact' ) ) {
		$fail();
	}

	if ( ! empty( $_POST['company'] ) ) {
		wp_safe_redirect( add_query_arg( 'dsl_sent', '1', $redirect ) );
		exit;
	}

	$name  = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$msg   = isset( $_POST['msg'] ) ? sanitize_textarea_field( wp_unslash( $_POST['msg'] ) ) : '';

	if ( '' === $name || '' === $msg || ! is_email( $email ) ) {
		$fail();
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'dsl_mail_' . md5( $ip );
	if ( get_transient( $key ) ) {
		$fail();
	}

	$recipient = sanitize_email( (string) get_option( 'dsl_contact_recipient' ) );
	if ( ! is_email( $recipient ) ) {
		$recipient = sanitize_email( (string) get_option( 'admin_email' ) );
	}

	$body = "Name: {$name}\nPhone: {$phone}\nEmail: {$email}\n\n{$msg}\n";
	$sent = wp_mail(
		$recipient,
		'Website inquiry',
		$body,
		array(
			'Content-Type: text/plain; charset=UTF-8',
			'Reply-To: ' . $name . ' <' . $email . '>',
		)
	);

	if ( $sent ) {
		set_transient( $key, 1, 20 );
	}

	wp_safe_redirect( add_query_arg( $sent ? 'dsl_sent' : 'dsl_error', '1', $redirect ) );
	exit;
}

/**
 * Remember the public email from the Contact block when a page is saved.
 *
 * @param int $post_id Post ID.
 */
function dsl_capture_contact_email( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	$post = get_post( $post_id );
	if ( ! $post instanceof WP_Post || '' === $post->post_content ) {
		return;
	}
	if ( false === strpos( $post->post_content, 'dsl/contact' ) ) {
		return;
	}
	$email = dsl_find_block_attr( parse_blocks( $post->post_content ), 'dsl/contact', 'email' );
	if ( is_email( $email ) ) {
		update_option( 'dsl_contact_recipient', $email );
	}
}

/**
 * Find an attribute on the first matching block, including nested blocks.
 *
 * @param array<int, array<string, mixed>> $blocks    Parsed blocks.
 * @param string                           $name      Block name.
 * @param string                           $attribute Attribute key.
 */
function dsl_find_block_attr( $blocks, $name, $attribute ) {
	foreach ( $blocks as $block ) {
		if ( ! is_array( $block ) ) {
			continue;
		}
		if ( isset( $block['blockName'] ) && $name === $block['blockName'] ) {
			$attrs = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
			if ( isset( $attrs[ $attribute ] ) && is_string( $attrs[ $attribute ] ) && '' !== $attrs[ $attribute ] ) {
				return $attrs[ $attribute ];
			}
			$defaults = dsl_defaults();
			if ( isset( $defaults['contact'][ $attribute ] ) && is_string( $defaults['contact'][ $attribute ] ) ) {
				return $defaults['contact'][ $attribute ];
			}
		}
		if ( ! empty( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] ) ) {
			$found = dsl_find_block_attr( $block['innerBlocks'], $name, $attribute );
			if ( '' !== $found ) {
				return $found;
			}
		}
	}
	return '';
}
