<?php get_header(); ?>

<!-- HERO -->
<section class="hero">
	<div class="container">
		<div class="hero-content">
			<span class="hero-badge">&#9889; Sites criados com IA</span>
			<h1>Sites profissionais,<br><span class="text-accent">entregues mais rápido</span></h1>
			<p>Criamos sites WordPress de alto desempenho para pequenas e médias empresas — com a velocidade dos agentes de IA e a qualidade de quem entende do negócio.</p>
			<div class="hero-actions">
				<a href="#contato" class="btn btn-primary">Solicitar orçamento</a>
				<a href="#portfolio" class="btn btn-outline">Ver projetos</a>
			</div>
		</div>
	</div>
</section>

<!-- SERVIÇOS -->
<section id="servicos">
	<div class="container">
		<span class="section-label">O que fazemos</span>
		<h2 class="section-title">Serviços</h2>
		<p class="section-desc">Desenvolvemos soluções digitais completas, do projeto ao ar, com agilidade e foco em resultados.</p>

		<div class="services-grid">
			<?php
			$servicos = [
				[ 'icon' => '&#127760;', 'titulo' => 'Sites WordPress',     'desc' => 'Institucionais, portfólio e blogs rápidos, seguros e prontos para o Google.' ],
				[ 'icon' => '&#128640;', 'titulo' => 'Landing Pages',       'desc' => 'Páginas de alta conversão para campanhas, lançamentos e captação de leads.' ],
				[ 'icon' => '&#129302;', 'titulo' => 'Sites com IA',        'desc' => 'Automações e integrações inteligentes que economizam tempo no dia a dia.' ],
				[ 'icon' => '&#128736;', 'titulo' => 'Manutenção WordPress','desc' => 'Atualizações, backups, suporte e monitoramento mensais.' ],
				[ 'icon' => '&#128269;', 'titulo' => 'SEO On-Page',         'desc' => 'Otimização técnica para o seu site aparecer no Google.' ],
				[ 'icon' => '&#128241;', 'titulo' => 'Design Responsivo',   'desc' => 'Layout impecável em qualquer dispositivo — celular, tablet ou desktop.' ],
			];
			foreach ( $servicos as $s ) :
			?>
			<div class="service-card">
				<div class="service-icon"><?php echo $s['icon']; ?></div>
				<h3><?php echo esc_html( $s['titulo'] ); ?></h3>
				<p><?php echo esc_html( $s['desc'] ); ?></p>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- PORTFÓLIO -->
<section id="portfolio">
	<div class="container">
		<span class="section-label">Projetos</span>
		<h2 class="section-title">Portfólio</h2>
		<p class="section-desc">Uma seleção dos projetos que criamos para nossos clientes.</p>

		<div class="portfolio-grid">
			<?php
			$projetos = new WP_Query( [
				'post_type'      => 'portfolio',
				'posts_per_page' => 6,
				'orderby'        => 'date',
				'order'          => 'DESC',
			] );

			if ( $projetos->have_posts() ) :
				while ( $projetos->have_posts() ) :
					$projetos->the_post();
					$tag = esc_html( get_post_meta( get_the_ID(), '_portfolio_tag', true ) ?: 'WordPress' );
					?>
					<article class="portfolio-card">
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>">
								<?php the_post_thumbnail( 'portfolio-thumb', [ 'alt' => get_the_title() ] ); ?>
							</a>
						<?php endif; ?>
						<div class="portfolio-card-body">
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( get_the_excerpt() ); ?></p>
							<span class="portfolio-tag"><?php echo $tag; ?></span>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			else : ?>
				<p class="text-muted">Em breve, nossos primeiros projetos aqui.</p>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- SOBRE -->
<section id="sobre">
	<div class="container">
		<div class="sobre-grid">
			<div>
				<span class="section-label">Sobre nós</span>
				<h2>Tecnologia e criatividade a serviço do seu negócio</h2>
				<p class="text-muted" style="margin-top:1rem;">A Cosmyxlabs nasce da combinação de experiência em desenvolvimento web com o poder dos agentes de inteligência artificial — para entregar sites de qualidade em menos tempo e com mais precisão.</p>
				<div class="stats-row">
					<div class="stat"><strong>+10</strong><span>Projetos entregues</span></div>
					<div class="stat"><strong>IA</strong><span>No processo de criação</span></div>
					<div class="stat"><strong>100%</strong><span>Foco no resultado</span></div>
				</div>
			</div>
			<div class="sobre-img">
				<?php echo get_avatar( get_option( 'admin_email' ), 400, '', 'Josué Alves — Cosmyxlabs' ); ?>
			</div>
		</div>
	</div>
</section>

<!-- CTA -->
<section id="contato">
	<div class="container">
		<div class="cta-banner">
			<h2>Pronto para ter um site profissional?</h2>
			<p>Entre em contato e receba um orçamento sem compromisso em até 24 horas.</p>
			<a href="mailto:santosjosuue@gmail.com" class="btn btn-primary">Falar com a gente</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
