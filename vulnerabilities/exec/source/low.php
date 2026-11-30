<?php

if( isset( $_POST[ 'Submit' ]  ) ) {
	// Get input
	$target = $_REQUEST[ 'ip' ];

	$valid_ip = filter_var( $target, FILTER_VALIDATE_IP );
	$valid_host = preg_match( '/^[a-zA-Z0-9.-]+$/', $target );

	if ( ! $valid_ip && ! $valid_host ) {
	  $html .= '<pre>Entrada invalida: se esperaba una direccion IP o un nombre de host.</pre>';
	} else {
	  $safe_target = escapeshellarg( $target );

	if( stristr( php_uname( 's' ), 'Windows NT' ) ) {
	  $cmd = shell_exec( 'ping  ' . $safe_target );
	}
	else {
	  $cmd = shell_exec( 'ping  -c 4 ' . $safe_target );
	}
	// Feedback for the end user
	$html .= "<pre>{$cmd}</pre>";
        }
}

?>
