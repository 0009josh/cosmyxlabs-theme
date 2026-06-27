<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	register_nav_menus( [
		'primary' => esc_html__( 'Menu Principal', 'cosmyxlabs' ),
	] );
} );
