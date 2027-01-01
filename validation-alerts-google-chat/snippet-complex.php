<?php
/**
 * Validation Alerts: Google Chat (complex)
 *
 * Gravity Forms Validation Alerts posts its own JSON to a webhook, which a Google Chat space doesn't
 * understand. This snippet turns each alert into a card: a header with the form, page, and time, one
 * line per failed field with its message, the page it was submitted from, and an "Edit form" button.
 *
 * Use the space's incoming webhook URL (https://chat.googleapis.com/v1/spaces/...). The snippet only
 * changes alerts sent to that kind of URL, so alerts to other services are left alone.
 * Activate this snippet or the minimal one, not both.
 */
add_filter( 'gform_validationalerts_webhook_payload', function ( $payload, $url ) {
	if ( false === strpos( $url, 'chat.googleapis.com/' ) ) {
		return $payload;
	}

	$is_digest  = 'validation_digest' === $payload['event'];
	$no_message = empty( $payload['privacy_mode'] ) ? '(no message)' : '(hidden by Privacy Mode)';
	$source     = $is_digest ? ( $payload['last_source_url'] ?? '' ) : ( $payload['source_url'] ?? '' );
	$widgets    = array();

	if ( $source ) {
		$widgets[] = array(
			'decoratedText' => array(
				'topLabel' => $is_digest ? 'Last submitted from' : 'Submitted from',
				'text'     => $source,
				'wrapText' => true,
			),
		);
	}

	foreach ( $is_digest ? $payload['fields'] : $payload['failed_fields'] as $field ) {
		$widgets[] = array(
			'decoratedText' => array(
				'topLabel' => $is_digest ? sprintf( '%s (%d)', $field['label'], $field['count'] ) : $field['label'],
				// Google Chat rejects empty text, so a missing message gets a placeholder.
				'text'     => ( $is_digest ? ( $field['last_message'] ?? '' ) : ( $field['message'] ?? '' ) ) ?: $no_message,
				'wrapText' => true,
			),
		);
	}

	$widgets[] = array(
		'buttonList' => array(
			'buttons' => array(
				array(
					'text'    => 'Edit form',
					'onClick' => array( 'openLink' => array( 'url' => admin_url( 'admin.php?page=gf_edit_forms&id=' . $payload['form']['id'] ) ) ),
				),
			),
		),
	);

	return array(
		'cardsV2' => array(
			array(
				'cardId' => 'validation-alert',
				'card'   => array(
					'header'   => array(
						'title'    => ( $is_digest ? 'Validation digest: ' : 'Validation failure: ' ) . $payload['form']['title'],
						'subtitle' => $is_digest
							? sprintf( '%d failures, %s to %s', $payload['total_failures'], $payload['period_start'], $payload['period_end'] )
							: sprintf( 'Page %d · %s', $payload['page'], $payload['timestamp'] ),
					),
					'sections' => array( array( 'widgets' => $widgets ) ),
				),
			),
		),
	);
}, 10, 2 );
