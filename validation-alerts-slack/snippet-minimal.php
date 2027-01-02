<?php
/**
 * Validation Alerts: Slack (minimal)
 *
 * Gravity Forms Validation Alerts posts its own JSON to a webhook, which a Slack incoming webhook
 * doesn't understand. This snippet turns each alert into a one-line Slack message: the form, then
 * the labels of the fields that failed. A digest shows the number of failures.
 *
 * Use a Slack incoming webhook URL (https://hooks.slack.com/services/...). The snippet only changes
 * alerts sent to that kind of URL, so alerts to other services are left alone.
 * Activate this snippet or the complex one, not both.
 */
add_filter( 'gform_validationalerts_webhook_payload', function ( $payload, $url ) {
	if ( false === strpos( $url, 'hooks.slack.com/' ) ) {
		return $payload;
	}

	// Slack treats &, <, and > as formatting, so text from the form is escaped.
	$esc = function ( $value ) {
		return str_replace( array( '&', '<', '>' ), array( '&amp;', '&lt;', '&gt;' ), (string) $value );
	};

	if ( 'validation_digest' === $payload['event'] ) {
		$text = sprintf( '*Validation digest: %s* — %d failures', $esc( $payload['form']['title'] ), $payload['total_failures'] );
	} else {
		$labels = implode( ', ', array_column( $payload['failed_fields'], 'label' ) );
		$text   = '*Validation failure: ' . $esc( $payload['form']['title'] ) . '*' . ( '' !== $labels ? ' — ' . $esc( $labels ) : '' );
	}

	return array( 'text' => $text );
}, 10, 2 );
