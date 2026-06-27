<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'generatepress-parent',
		get_template_directory_uri() . '/style.css',
		[],
		wp_get_theme( 'generatepress' )->get( 'Version' )
	);

	wp_enqueue_style(
		'cosmyxlabs-main',
		get_stylesheet_directory_uri() . '/assets/css/main.css',
		[ 'generatepress-parent' ],
		filemtime( get_stylesheet_directory() . '/assets/css/main.css' )
	);

	wp_enqueue_script(
		'cosmyxlabs-main',
		get_stylesheet_directory_uri() . '/assets/js/main.js',
		[],
		filemtime( get_stylesheet_directory() . '/assets/js/main.js' ),
		true
	);
} );
