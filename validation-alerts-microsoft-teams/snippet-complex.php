<?php
/**
 * Validation Alerts: Microsoft Teams (complex)
 *
 * Gravity Forms Validation Alerts posts its own JSON to a webhook, which Teams doesn't understand.
 * This snippet turns each alert into an Adaptive Card: a colored title, a line with the page,
 * context, and time, a list of the failed fields with their messages and the page it was submitted
 * from, and an "Edit form" button.
 *
 * Microsoft is retiring Office 365 connectors in Teams, so create the webhook with the Workflows app
 * (template: "Send webhook alerts to a channel"). Its URL contains /workflows/. The snippet only
 * changes alerts sent to that kind of URL, so alerts to other services are left alone.
 * Activate this snippet or the minimal one, not both.
 */
add_filter( 'gform_validationalerts_webhook_payload', function ( $payload, $url ) {
	if ( false === strpos( $url, '/workflows/' ) ) {
		return $payload;
	}

	// Long alerts are kept readable: at most 10 fields, and messages cut at 300 characters.
	$cut = function ( $value ) {
		return mb_strlen( $value ) > 300 ? mb_substr( $value, 0, 299 ) . '…' : $value;
	};

	// Adaptive Card date and time functions: each reader sees the time in their own timezone.
	$when = function ( $iso ) {
		$time = strtotime( $iso );
		if ( false === $time ) {
			return $iso;
		}
		$utc = gmdate( 'Y-m-d\TH:i:s\Z', $time );
		return '{{DATE(' . $utc . ', SHORT)}} {{TIME(' . $utc . ')}}';
	};

	$is_digest  = 'validation_digest' === $payload['event'];
	$no_message = empty( $payload['privacy_mode'] ) ? '(no message)' : '(hidden by Privacy Mode)';
	$source     = $is_digest ? ( $payload['last_source_url'] ?? '' ) : ( $payload['source_url'] ?? '' );
	$facts      = array();

	if ( $source ) {
		$facts[] = array(
			'title' => $is_digest ? 'Last submitted from' : 'Submitted from',
			'value' => $source,
		);
	}

	$all = $is_digest ? $payload['fields'] : $payload['failed_fields'];
	foreach ( array_slice( $all, 0, 10 ) as $field ) {
		$facts[] = array(
			'title' => $is_digest ? sprintf( '%s (%d)', $field['label'], $field['count'] ) : $field['label'],
			'value' => $cut( ( $is_digest ? ( $field['last_message'] ?? '' ) : ( $field['message'] ?? '' ) ) ?: $no_message ),
		);
	}

	$body = array(
		array(
			'type'   => 'TextBlock',
			'text'   => ( $is_digest ? 'Validation digest: ' : 'Validation failure: ' ) . $payload['form']['title'],
			'size'   => 'Large',
			'weight' => 'Bolder',
			'color'  => $is_digest ? 'Warning' : 'Attention',
			'wrap'   => true,
		),
		array(
			'type'     => 'TextBlock',
			'text'     => $is_digest
				? sprintf( '%d failures, %s to %s', $payload['total_failures'], $when( $payload['period_start'] ), $when( $payload['period_end'] ) )
					. ( ! empty( $payload['overflow'] ) ? sprintf( '. %d more were not recorded (queue full).', $payload['overflow'] ) : '' )
				: sprintf( 'Page %d · %s · %s', $payload['page'], $payload['context'], $when( $payload['timestamp'] ) ),
			'isSubtle' => true,
			'wrap'     => true,
		),
	);

	// An empty fact list isn't valid. There are no facts when another plugin failed the form without
	// flagging a field and there's no source page, such as an API submission.
	if ( $facts ) {
		$body[] = array( 'type' => 'FactSet', 'facts' => $facts );
	}
	if ( count( $all ) > 10 ) {
		$body[] = array( 'type' => 'TextBlock', 'text' => sprintf( '%d more fields not shown.', count( $all ) - 10 ), 'isSubtle' => true, 'wrap' => true );
	}

	return array(
		'type'        => 'message',
		'attachments' => array(
			array(
				'contentType' => 'application/vnd.microsoft.card.adaptive',
				'content'     => array(
					'$schema' => 'http://adaptivecards.io/schemas/adaptive-card.json',
					'type'    => 'AdaptiveCard',
					'version' => '1.4',
					'body'    => $body,
					'actions' => array(
						array(
							'type'  => 'Action.OpenUrl',
							'title' => 'Edit form',
							'url'   => admin_url( 'admin.php?page=gf_edit_forms&id=' . $payload['form']['id'] ),
						),
					),
				),
			),
		),
	);
}, 10, 2 );
