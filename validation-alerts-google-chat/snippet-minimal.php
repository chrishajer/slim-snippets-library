<?php
/**
 * Validation Alerts: Google Chat (minimal)
 *
 * Gravity Forms Validation Alerts posts its own JSON to a webhook, which a Google Chat space doesn't
 * understand. This snippet turns each alert into a one-line message: the form, then the labels of
 * the fields that failed. A digest shows the number of failures.
 *
 * Use the space's incoming webhook URL (https://chat.googleapis.com/v1/spaces/...). The snippet only
 * changes alerts sent to that kind of URL, so alerts to other services are left alone.
 * Activate this snippet or the complex one, not both.
 */
add_filter( 'gform_validationalerts_webhook_payload', function ( $payload, $url ) {
	if ( false === strpos( $url, 'chat.googleapis.com/' ) ) {
		return $payload;
	}

	if ( 'validation_digest' === $payload['event'] ) {
		$text = sprintf( '*Validation digest: %s* — %d failures', $payload['form']['title'], $payload['total_failures'] );
	} else {
		$labels = implode( ', ', array_column( $payload['failed_fields'], 'label' ) );
		$text   = '*Validation failure: ' . $payload['form']['title'] . '*' . ( '' !== $labels ? ' — ' . $labels : '' );
	}

	return array( 'text' => mb_substr( $text, 0, 4096 ) ); // Google Chat's limit for a message.
}, 10, 2 );
