<?php
/**
 * Validation Alerts: Slack (complex)
 *
 * Gravity Forms Validation Alerts posts its own JSON to a webhook, which a Slack incoming webhook
 * doesn't understand. This snippet turns each alert into a Block Kit message: a header, one field
 * per failed form field with its message (up to 10), and a line with the page, the time in each
 * reader's timezone, the page it was submitted from, and an "Edit form" link.
 *
 * Use a Slack incoming webhook URL (https://hooks.slack.com/services/...). The snippet only changes
 * alerts sent to that kind of URL, so alerts to other services are left alone.
 * Activate this snippet or the minimal one, not both.
 */
add_filter( 'gform_validationalerts_webhook_payload', function ( $payload, $url ) {
	if ( false === strpos( $url, 'hooks.slack.com/' ) ) {
		return $payload;
	}

	// Slack treats &, <, and > as formatting, so text from the form is escaped.
	$esc = function ( $value ) {
		return str_replace( array( '&', '<', '>' ), array( '&amp;', '&lt;', '&gt;' ), (string) $value );
	};

	// Long messages are cut at 300 characters so a big alert stays readable.
	$cut = function ( $value ) {
		$value = (string) $value;
		return mb_strlen( $value ) > 300 ? mb_substr( $value, 0, 299 ) . '…' : $value;
	};
	// A Slack date token: each reader sees the date and time in their own timezone.
	$when = function ( $iso ) {
		$time = strtotime( $iso );
		return false === $time ? $iso : '<!date^' . $time . '^{date_short_pretty} at {time}|' . $iso . '>';
	};
	$no_message = empty( $payload['privacy_mode'] ) ? '_(no message)_' : '_(hidden by Privacy Mode)_';

	$is_digest = 'validation_digest' === $payload['event'];
	$source    = $is_digest ? ( $payload['last_source_url'] ?? '' ) : ( $payload['source_url'] ?? '' );
	$title     = ( $is_digest ? 'Validation digest: ' : 'Validation failure: ' ) . $payload['form']['title'];
	$fields    = array();

	if ( $is_digest ) {
		$all = $payload['fields'];
		foreach ( array_slice( $all, 0, 10 ) as $field ) { // Slack allows 10 fields per section.
			$message  = '' !== (string) ( $field['last_message'] ?? '' ) ? $esc( $cut( $field['last_message'] ) ) : $no_message;
			$fields[] = array( 'type' => 'mrkdwn', 'text' => sprintf( "*%s* (%d)\n%s", $esc( $cut( $field['label'] ) ), $field['count'], $message ) );
		}
		$context = sprintf( '%d failures, %s to %s', $payload['total_failures'], $when( $payload['period_start'] ), $when( $payload['period_end'] ) );
		if ( ! empty( $payload['overflow'] ) ) {
			$context .= sprintf( ' · %d more were not recorded (queue full)', $payload['overflow'] );
		}
	} else {
		$all = $payload['failed_fields'];
		foreach ( array_slice( $all, 0, 10 ) as $field ) { // Slack allows 10 fields per section.
			$message  = '' !== (string) ( $field['message'] ?? '' ) ? $esc( $cut( $field['message'] ) ) : $no_message;
			$fields[] = array( 'type' => 'mrkdwn', 'text' => sprintf( "*%s*\n%s", $esc( $cut( $field['label'] ) ), $message ) );
		}
		$context = sprintf( 'Page %d · %s · %s', $payload['page'], $payload['context'], $when( $payload['timestamp'] ) );
	}

	if ( count( $all ) > 10 ) {
		$context .= sprintf( ' · %d more fields not shown', count( $all ) - 10 );
	}

	if ( $source ) {
		$context .= ( $is_digest ? ' · Last submitted from ' : ' · Submitted from ' ) . '<' . $esc( $source ) . '>';
	}

	// The header is plain text, so it isn't escaped. Slack allows 150 characters.
	$blocks = array( array( 'type' => 'header', 'text' => array( 'type' => 'plain_text', 'text' => mb_substr( $title, 0, 150 ) ) ) );

	if ( $fields ) { // Slack rejects an empty section. There are no fields when another plugin failed the form without flagging one.
		$blocks[] = array( 'type' => 'section', 'fields' => $fields );
	}

	$blocks[] = array(
		'type'     => 'context',
		'elements' => array(
			array( 'type' => 'mrkdwn', 'text' => $context . ' · <' . $esc( admin_url( 'admin.php?page=gf_edit_forms&id=' . $payload['form']['id'] ) ) . '|Edit form>' ),
		),
	);

	return array(
		'text'   => $esc( $title ), // Shown in notifications.
		'blocks' => $blocks,
	);
}, 10, 2 );
