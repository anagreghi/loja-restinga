<?php defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="<?php echo esc_url( get_theme_file_uri( 'img/bicho-ipomeia.svg' ) ); ?>" type="image/svg+xml">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text pular" href="#conteudo">Ir para o conteúdo</a>
<div class="demo"><p>Loja de demonstração. A marca é fictícia e nenhum pedido é cobrado.</p></div>
<header class="topo">
	<a class="marca" href="<?php echo esc_url( home_url( '/' ) ); ?>">restinga</a>
	<nav class="menu" id="menu" aria-label="Categorias">
		<?php foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true ) ) as $c ) : ?>
			<a href="<?php echo esc_url( get_term_link( $c ) ); ?>"<?php echo is_product_category( $c->slug ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $c->name ); ?></a>
		<?php endforeach; ?>
	</nav>
	<div class="acoes">
		<button type="button" data-alterna="busca" aria-expanded="false" aria-controls="busca"><?php echo restinga_icone( 'busca' ); // phpcs:ignore ?><span class="rotulo">Buscar</span></button>
		<?php echo restinga_sacola(); // phpcs:ignore ?>
		<button type="button" class="abre-menu" data-alterna="menu" aria-expanded="false" aria-controls="menu"><?php echo restinga_icone( 'menu' ); // phpcs:ignore ?><span class="rotulo">Menu</span></button>
	</div>
</header>
<div class="busca" id="busca">
	<form role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="q">Buscar produtos</label>
		<input id="q" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Camiseta, boné, ipomeia">
		<input type="hidden" name="post_type" value="product">
		<button class="button">Buscar</button>
	</form>
</div>
