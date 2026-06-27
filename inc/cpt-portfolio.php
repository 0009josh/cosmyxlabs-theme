<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'portfolio', [
		'labels' => [
			'name'               => esc_html__( 'Portfólio', 'cosmyxlabs' ),
			'singular_name'      => esc_html__( 'Projeto', 'cosmyxlabs' ),
			'add_new_item'       => esc_html__( 'Novo Projeto', 'cosmyxlabs' ),
			'edit_item'          => esc_html__( 'Editar Projeto', 'cosmyxlabs' ),
			'view_item'          => esc_html__( 'Ver Projeto', 'cosmyxlabs' ),
			'not_found'          => esc_html__( 'Nenhum projeto encontrado.', 'cosmyxlabs' ),
		],
		'public'       => true,
		'has_archive'  => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-portfolio',
		'supports'     => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
		'rewrite'      => [ 'slug' => 'portfolio' ],
	] );
} );
