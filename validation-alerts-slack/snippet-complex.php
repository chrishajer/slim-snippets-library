<?php
/**
 * Validation Alerts: Slack (complex)
 *
 * Gravity Forms Validation Alerts posts its own JSON to a webhook, which a Slack incoming webhook
 * doesn't understand. This snippet turns each alert into a Block Kit message: a header, one field
 * per failed form field with its message, and a line with the page, time, the page it was
 * submitted from, and an "Edit form" link.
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

	$is_digest = 'validation_digest' === $payload['event'];
	$source    = $is_digest ? ( $payload['last_source_url'] ?? '' ) : ( $payload['source_url'] ?? '' );
	$title     = ( $is_digest ? 'Validation digest: ' : 'Validation failure: ' ) . $payload['form']['title'];
	$fields    = array();

	if ( $is_digest ) {
		foreach ( $payload['fields'] as $field ) {
			$fields[] = array( 'type' => 'mrkdwn', 'text' => mb_substr( sprintf( "*%s* (%d)\n%s", $esc( $field['label'] ), $field['count'], $esc( $field['last_message'] ?? '' ) ), 0, 2000 ) );
		}
		$context = sprintf( '%d failures, %s to %s', $payload['total_failures'], $payload['period_start'], $payload['period_end'] );
	} else {
		foreach ( $payload['failed_fields'] as $field ) {
			$fields[] = array( 'type' => 'mrkdwn', 'text' => mb_substr( sprintf( "*%s*\n%s", $esc( $field['label'] ), $esc( $field['message'] ?? '' ) ), 0, 2000 ) );
		}
		$context = sprintf( 'Page %d · %s · %s', $payload['page'], $payload['context'], $payload['timestamp'] );
	}

	if ( $source ) {
		$context .= ( $is_digest ? ' · Last submitted from ' : ' · Submitted from ' ) . '<' . $esc( $source ) . '>';
	}

	// The header is plain text, so it isn't escaped. Slack allows 150 characters.
	$blocks = array( array( 'type' => 'header', 'text' => array( 'type' => 'plain_text', 'text' => mb_substr( $title, 0, 150 ) ) ) );

	if ( $fields ) { // Slack rejects an empty section. There are no fields when another plugin failed the form without flagging one.
		$blocks[] = array( 'type' => 'section', 'fields' => array_slice( $fields, 0, 10 ) ); // Slack allows 10 fields per section.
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
