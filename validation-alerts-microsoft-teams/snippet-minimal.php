<?php
/**
 * Validation Alerts: Microsoft Teams (minimal)
 *
 * Gravity Forms Validation Alerts posts its own JSON to a webhook, which Teams doesn't understand.
 * This snippet turns each alert into a one-line Adaptive Card: the form, then the labels of the
 * fields that failed. A digest shows the number of failures.
 *
 * Microsoft is retiring Office 365 connectors in Teams, so create the webhook with the Workflows app
 * (template: "Send webhook alerts to a channel"). Its URL contains /workflows/. The snippet only
 * changes alerts sent to that kind of URL, so alerts to other services are left alone.
 * Activate this snippet or the complex one, not both.
 */
add_filter( 'gform_validationalerts_webhook_payload', function ( $payload, $url ) {
	if ( false === strpos( $url, '/workflows/' ) ) {
		return $payload;
	}

	if ( 'validation_digest' === $payload['event'] ) {
		$text = sprintf( '**Validation digest: %s** — %d failures', $payload['form']['title'], $payload['total_failures'] );
	} else {
		$labels = implode( ', ', array_column( $payload['failed_fields'], 'label' ) );
		$text   = '**Validation failure: ' . $payload['form']['title'] . '**' . ( '' !== $labels ? ' — ' . $labels : '' );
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
					'body'    => array( array( 'type' => 'TextBlock', 'text' => $text, 'wrap' => true ) ),
				),
			),
		),
	);
}, 10, 2 );
