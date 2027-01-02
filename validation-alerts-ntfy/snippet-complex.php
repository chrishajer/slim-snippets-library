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

	// The body is Markdown: characters that would format text or start an HTML tag (which the web
	// app removes, so "Email <work>" would show as "Email") are escaped with a backslash.
	$md = function ( $value ) {
		return preg_replace( '/([\\\\`*_\[\]<>#|~])/', '\\\\$1', (string) $value );
	};
	// Long messages are cut at 300 characters so more fields fit.
	$cut = function ( $value ) {
		$value = (string) $value;
		return mb_strlen( $value ) > 300 ? mb_substr( $value, 0, 299 ) . '…' : $value;
	};
	// ntfy can't show a time in each reader's timezone, so digest times use the site's timezone.
	$when = function ( $iso ) {
		$time = strtotime( $iso );
		return false === $time ? $iso : wp_date( 'M j, g:i A T', $time );
	};
	$no_message = empty( $payload['privacy_mode'] ) ? '_(no message)_' : '_(hidden by Privacy Mode)_';

	$is_digest = 'validation_digest' === $payload['event'];
	$source    = $is_digest ? ( $payload['last_source_url'] ?? '' ) : ( $payload['source_url'] ?? '' );
	$notes     = array();

	if ( $is_digest ) {
		$intro = sprintf( '**%d failures** between %s and %s', $payload['total_failures'], $when( $payload['period_start'] ), $when( $payload['period_end'] ) );
		$all   = $payload['fields'];
		if ( ! empty( $payload['overflow'] ) ) {
			$notes[] = sprintf( '_%d more were not recorded (queue full)._', $payload['overflow'] );
		}
	} else {
		$intro = sprintf( 'Page %d, %s', $payload['page'], $payload['context'] );
		$all   = $payload['failed_fields'];
		if ( ! empty( $payload['suppressed_since_last_alert'] ) ) {
			$notes[] = sprintf( '_%d similar alerts suppressed since the last one._', $payload['suppressed_since_last_alert'] );
		}
	}
	if ( $source ) {
		$notes[] = ( $is_digest ? 'Last submitted from: ' : 'Submitted from: ' ) . $md( $source );
	}

	$items = array();
	foreach ( $all as $field ) {
		$message = (string) ( $is_digest ? ( $field['last_message'] ?? '' ) : ( $field['message'] ?? '' ) );
		$label   = '' !== (string) $field['label'] ? $field['label'] : 'Field ' . $field['id'];
		$items[] = '- **' . $md( $cut( $label ) ) . '**' . ( $is_digest ? ' (' . (int) $field['count'] . ')' : '' )
			. ': ' . ( '' !== $message ? $md( $cut( $message ) ) : $no_message );
	}

	// Blank lines keep the notes out of the list. ntfy turns a message over 4,096 bytes into an
	// attachment, so fields that don't fit are left out and counted.
	$build = function ( $shown ) use ( $intro, $items, $notes ) {
		$parts = array( $intro );
		if ( $shown ) {
			$parts[] = implode( "\n", array_slice( $items, 0, $shown ) );
		}
		if ( count( $items ) > $shown ) {
			$parts[] = sprintf( '_%d more fields not shown._', count( $items ) - $shown );
		}
		return implode( "\n\n", array_merge( $parts, $notes ) );
	};
	$shown = count( $items );
	$body  = $build( $shown );
	while ( $shown > 0 && strlen( $body ) > 4096 ) {
		$body = $build( --$shown );
	}
	if ( strlen( $body ) > 4096 ) { // Only if the page URL alone is very long.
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
