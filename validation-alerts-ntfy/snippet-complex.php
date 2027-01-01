<?php
/**
 * Validation Alerts: ntfy (complex)
 *
 * Gravity Forms Validation Alerts posts its own JSON to a webhook, but ntfy takes a plain-text message
 * with its options in headers. This snippet sends a Markdown push notification with the form as the
 * title, each failed field with its message, and the page it was submitted from. Failures are
 * priority 4 with a warning icon, digests priority 3. Tapping it opens the form in the editor.
 *
 * It only changes alerts sent to ntfy.sh, so alerts to other services are left alone. If you run your
 * own ntfy server, change 'ntfy.sh/' below to your server's host, for example 'ntfy.example.com/'.
 * To publish to a topic that needs a login, add 'Authorization' => 'Bearer tk_...' (an ntfy access
 * token) to the headers. Keep the token in wp-config.php, not in the snippet.
 * Activate this snippet or the minimal one, not both.
 */
add_filter( 'gform_validationalerts_webhook_args', function ( $args, $url, $payload ) {
	if ( false === strpos( $url, 'ntfy.sh/' ) ) {
		return $args;
	}

	// Header values must be plain ASCII. ntfy reads RFC 2047 encoded values, so a form title with
	// other characters (é, —, emoji) is encoded instead of arriving as question marks.
	$header = function ( $value ) {
		$value = str_replace( array( "\r", "\n" ), ' ', (string) $value );
		return preg_match( '/[^\x20-\x7E]/', $value ) ? '=?UTF-8?B?' . base64_encode( $value ) . '?=' : $value;
	};

	$is_digest = 'validation_digest' === $payload['event'];
	$source    = $is_digest ? ( $payload['last_source_url'] ?? '' ) : ( $payload['source_url'] ?? '' );
	$lines     = array();

	if ( $is_digest ) {
		$lines[] = sprintf( '**%d failures** between %s and %s', $payload['total_failures'], $payload['period_start'], $payload['period_end'] );
		foreach ( $payload['fields'] as $field ) {
			$lines[] = sprintf( '- **%s** (%d)', $field['label'], $field['count'] ) . ( ! empty( $field['last_message'] ) ? ': ' . $field['last_message'] : '' );
		}
	} else {
		$lines[] = sprintf( 'Page %d, %s', $payload['page'], $payload['context'] );
		foreach ( $payload['failed_fields'] as $field ) {
			$lines[] = sprintf( '- **%s**', $field['label'] ) . ( ! empty( $field['message'] ) ? ': ' . $field['message'] : '' );
		}
		if ( ! empty( $payload['suppressed_since_last_alert'] ) ) {
			$lines[] = sprintf( '_%d similar alerts suppressed since the last one._', $payload['suppressed_since_last_alert'] );
		}
	}

	if ( $source ) {
		$lines[] = ( $is_digest ? 'Last submitted from: ' : 'Submitted from: ' ) . $source;
	}

	// ntfy turns a message over 4,096 bytes into an attachment, so a long one is shortened.
	$body = implode( "\n", $lines );
	if ( strlen( $body ) > 4096 ) {
		$body = mb_strcut( $body, 0, 4090 ) . '…';
	}

	$args['body']    = $body;
	$args['headers'] = array(
		'Content-Type' => 'text/markdown', // Renders Markdown in the ntfy web app.
		'Title'        => $header( ( $is_digest ? 'Validation digest: ' : 'Validation failure: ' ) . $payload['form']['title'] ),
		'Priority'     => $is_digest ? '3' : '4', // 1 (min) to 5 (max).
		'Tags'         => $is_digest ? 'clipboard' : 'warning',
		'Click'        => admin_url( 'admin.php?page=gf_edit_forms&id=' . $payload['form']['id'] ),
	);

	return $args;
}, 10, 3 );
