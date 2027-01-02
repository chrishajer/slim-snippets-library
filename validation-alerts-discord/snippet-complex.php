<?php
/**
 * Validation Alerts: Discord (complex)
 *
 * Gravity Forms Validation Alerts posts its own JSON to a webhook, and Discord rejects it with a 400.
 * This snippet turns each alert into a Discord embed: a red title for a failure or an amber one for a
 * digest, linked to the form's editor, with one field per failed form field, the page it was
 * submitted from, and the submitted values you opted in to on the form's settings.
 *
 * Personal data: submitted values can include names, emails, or anything else visitors typed. Only
 * use this snippet with a private channel, or remove the "submitted values" loop below.
 *
 * It only changes alerts sent to a Discord webhook URL, so alerts to other services are left alone.
 * Activate this snippet or the minimal one, not both.
 */
add_filter( 'gform_validationalerts_webhook_payload', function ( $payload, $url ) {
	if ( false === strpos( $url, 'discord.com/api/webhooks/' ) && false === strpos( $url, 'discordapp.com/api/webhooks/' ) ) {
		return $payload;
	}

	// Discord rejects an embed field with an empty name or value, so each one gets a fallback.
	$text = function ( $value, $fallback, $max ) {
		$value = trim( (string) $value );
		return mb_substr( '' !== $value ? $value : $fallback, 0, $max );
	};

	$is_digest  = 'validation_digest' === $payload['event'];
	$no_message = empty( $payload['privacy_mode'] ) ? '(no message)' : '(hidden by Privacy Mode)';
	$source     = $is_digest ? ( $payload['last_source_url'] ?? '' ) : ( $payload['source_url'] ?? '' );
	$fields     = array();

	if ( $source ) {
		$fields[] = array(
			'name'  => $is_digest ? 'Last submitted from' : 'Submitted from',
			'value' => $text( $source, '-', 1024 ),
		);
	}

	if ( $is_digest ) {
		foreach ( $payload['fields'] as $field ) {
			$fields[] = array(
				'name'  => $text( $field['label'], 'Field ' . $field['id'], 200 ) . ' — ' . $field['count'] . ' failures',
				'value' => $text( $field['last_message'] ?? '', $no_message, 1024 ),
			);
		}
		// <t:…:f> is a Discord timestamp: each reader sees the date and time in their own timezone.
		$when = function ( $iso ) {
			$time = strtotime( $iso );
			return false === $time ? $iso : '<t:' . $time . ':f>';
		};
		$description = sprintf( '%d failures from %s to %s.', $payload['total_failures'], $when( $payload['period_start'] ), $when( $payload['period_end'] ) );
		if ( ! empty( $payload['overflow'] ) ) {
			$description .= sprintf( ' %d more were not recorded (queue full).', $payload['overflow'] );
		}
	} else {
		foreach ( $payload['failed_fields'] as $field ) {
			$fields[] = array(
				'name'  => '❌ ' . $text( $field['label'], 'Field ' . $field['id'], 250 ),
				'value' => $text( $field['message'] ?? '', $no_message, 1024 ),
			);
		}
		// Personal data: only keep this loop if the channel is private.
		foreach ( $payload['submitted_values'] ?? array() as $value ) {
			$fields[] = array(
				'name'   => $text( $value['label'], 'Field ' . $value['id'], 256 ),
				'value'  => $text( $value['value'], '(empty)', 1024 ),
				'inline' => true,
			);
		}
		$description = sprintf( 'Page %d, %s.', $payload['page'], $payload['context'] );
		if ( ! empty( $payload['suppressed_since_last_alert'] ) ) {
			$description .= sprintf( ' %d similar alerts were suppressed since the last one.', $payload['suppressed_since_last_alert'] );
		}
	}

	$embed = array(
		'title'       => mb_substr( ( $is_digest ? 'Validation digest: ' : 'Validation failure: ' ) . $payload['form']['title'], 0, 256 ),
		'url'         => admin_url( 'admin.php?page=gf_edit_forms&id=' . $payload['form']['id'] ),
		'description' => mb_substr( $description, 0, 4096 ),
		'color'       => $is_digest ? 0xF59E0B : 0xDC2626, // Amber for digests, red for single failures.
		'footer'      => array( 'text' => mb_substr( $payload['site_url'], 0, 2048 ) ),
		'timestamp'   => $is_digest ? $payload['period_end'] : $payload['timestamp'],
		'fields'      => array(),
	);

	// Discord allows 25 fields, and 6,000 characters in the whole embed. Fields that don't fit are left
	// out, and the description says how many. 60 characters are kept free for that note.
	$used = mb_strlen( $embed['title'] ) + mb_strlen( $embed['description'] ) + mb_strlen( $embed['footer']['text'] ) + 60;
	foreach ( array_slice( $fields, 0, 25 ) as $field ) {
		$size = mb_strlen( $field['name'] ) + mb_strlen( $field['value'] );
		if ( $used + $size > 6000 ) {
			break;
		}
		$used             += $size;
		$embed['fields'][] = $field;
	}
	$left_out = count( $fields ) - count( $embed['fields'] );
	if ( $left_out > 0 ) {
		$embed['description'] = mb_substr( $embed['description'], 0, 4030 ) . sprintf( ' %d more fields not shown.', $left_out );
	}

	return array( 'embeds' => array( $embed ) );
}, 10, 2 );
