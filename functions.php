<?php
defined( 'ABSPATH' ) || exit;

require_once get_stylesheet_directory() . '/inc/enqueue.php';
require_once get_stylesheet_directory() . '/inc/seguranca.php';
require_once get_stylesheet_directory() . '/inc/menus.php';
require_once get_stylesheet_directory() . '/inc/cpt-portfolio.php';

add_action( 'after_setup_theme', function () {
	load_child_theme_textdomain( 'cosmyxlabs', get_stylesheet_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'gallery', 'caption' ] );
	add_theme_support( 'responsive-embeds' );

	add_image_size( 'portfolio-thumb', 720, 480, true );
} );
