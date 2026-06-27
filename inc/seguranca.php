<?php
defined( 'ABSPATH' ) || exit;

// Remove versão do WordPress do HTML
remove_action( 'wp_head', 'wp_generator' );

// Remove RSD e wlwmanifest
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

// Remove shortlink
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

// Desabilita XML-RPC
add_filter( 'xmlrpc_enabled', '__return_false' );

// Remove X-Pingback do header
add_filter( 'wp_headers', function ( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
} );

// Oculta erros de login (não revelar se usuário existe)
add_filter( 'login_errors', function () {
	return esc_html__( 'Credenciais inválidas.', 'cosmyxlabs' );
} );
