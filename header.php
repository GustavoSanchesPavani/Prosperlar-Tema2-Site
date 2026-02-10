<?php
/**
 * Cabeçalho do tema.
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title><?php bloginfo( 'name' ); ?> | <?php bloginfo( 'description' ); ?></title>
	<?php wp_head(); ?>
	<script src="https://unpkg.com/lucide@latest"></script>
</head>
<body <?php body_class( 'site-body' ); ?>>
<?php wp_body_open(); ?>

<header id="barra-navegacao" class="barra-navegacao">
	<div class="container navegacao-interna">
		<a href="#inicio" class="marca nav-text-target">
			<i data-lucide="sun" class="icone-marca"></i>
			<span>Refugio do Litoral</span>
		</a>

		<nav class="links-navegacao">
			<a href="#lazer" class="link-navegacao nav-text-target">O Resort</a>
			<a href="#suites" class="link-navegacao nav-text-target">Suítes &amp; Acomodações</a>
			<a href="#local" class="link-navegacao nav-text-target">Localização e Conveniência</a>
			<a href="#contato" class="botao botao-pilula botao-escuro">Reservar Minha Data</a>
		</nav>

		<button id="botao-menu-mobile" class="botao-mobile nav-text-target" aria-label="Menu">
			<i data-lucide="menu" id="icone-menu" class="icone-24"></i>
		</button>
	</div>

	<div id="menu-mobile" class="menu-mobile">
		<div class="menu-mobile-conteudo">
			<a href="#lazer" class="link-mobile">O Resort</a>
			<a href="#suites" class="link-mobile">Suítes &amp; Acomodações</a>
			<a href="#local" class="link-mobile">Localização e Conveniência</a>
			<a href="#contato" class="cta-mobile">Reservar Minha Data</a>
		</div>
	</div>
</header>

<main class="site-main">
