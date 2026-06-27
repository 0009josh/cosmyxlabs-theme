<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" role="banner">
	<div class="container">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
			Cosmyx<span>Labs</span>
		</a>

		<button class="menu-toggle" aria-controls="primary-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Abrir menu', 'cosmyxlabs' ); ?>">
			<span></span><span></span><span></span>
		</button>

		<nav id="primary-nav" class="primary-nav" role="navigation" aria-label="<?php esc_attr_e( 'Menu principal', 'cosmyxlabs' ); ?>">
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/#servicos' ) ); ?>">Serviços</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#portfolio' ) ); ?>">Portfólio</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#sobre' ) ); ?>">Sobre</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#contato' ) ); ?>" class="btn btn-primary nav-cta">Orçamento</a></li>
			</ul>
		</nav>
	</div>
</header>

<main id="content" role="main">
