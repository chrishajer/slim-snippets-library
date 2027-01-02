<?php
/**
 * Validation Alerts: ntfy (minimal)
 *
 * Gravity Forms Validation Alerts posts its own JSON to a webhook, but ntfy takes a plain-text message
 * with its options in headers. This snippet sends a one-line push notification: the form, then the
 * labels of the fields that failed. A digest shows the number of failures.
 *
 * It only changes alerts sent to ntfy.sh, so alerts to other services are left alone. If you run your
 * own ntfy server, change 'ntfy.sh/' below to your server's host, for example 'ntfy.example.com/'.
 * Activate this snippet or the complex one, not both.
 */
add_filter( 'gform_validationalerts_webhook_args', function ( $args, $url, $payload ) {
	if ( false === strpos( $url, 'ntfy.sh/' ) ) {
		return $args;
	}

	if ( 'validation_digest' === $payload['event'] ) {
		$args['body'] = sprintf( '%s: %d failures', $payload['form']['title'], $payload['total_failures'] );
	} else {
		$labels       = implode( '; ', array_column( $payload['failed_fields'], 'label' ) );
		$args['body'] = $payload['form']['title'] . ( '' !== $labels ? ': ' . $labels : '' );
	}

	$args['headers'] = array(
		'Content-Type' => 'text/plain',
		'Title'        => 'Validation alert',
	);

	return $args;
}, 10, 3 );
