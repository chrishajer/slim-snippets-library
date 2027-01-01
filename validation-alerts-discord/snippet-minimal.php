<?php
/**
 * Validation Alerts: Discord (minimal)
 *
 * Gravity Forms Validation Alerts posts its own JSON to a webhook, and Discord rejects it with a 400.
 * This snippet turns each alert into a short Discord message: the form, then each field that failed
 * with its message. A digest shows the number of failures.
 *
 * It only changes alerts sent to a Discord webhook URL, so alerts to other services are left alone.
 * Activate this snippet or the complex one, not both.
 */
add_filter( 'gform_validationalerts_webhook_payload', function ( $payload, $url ) {
	if ( false === strpos( $url, 'discord.com/api/webhooks/' ) && false === strpos( $url, 'discordapp.com/api/webhooks/' ) ) {
		return $payload;
	}

	$title = $payload['form']['title'] . ' (#' . $payload['form']['id'] . ')';

	if ( 'validation_digest' === $payload['event'] ) {
		return array( 'content' => sprintf( '**Validation digest: %s** — %d failures', $title, $payload['total_failures'] ) );
	}

	$lines = array( '**Validation failure: ' . $title . '**' );
	foreach ( $payload['failed_fields'] as $field ) {
		// With Privacy Mode enabled, there's no message, so only the label is shown.
		$lines[] = '- ' . $field['label'] . ( ! empty( $field['message'] ) ? ': ' . $field['message'] : '' );
	}

	return array( 'content' => mb_substr( implode( "\n", $lines ), 0, 2000 ) ); // Discord's limit for a message.
}, 10, 2 );
