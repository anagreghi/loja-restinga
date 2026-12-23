<?php defined( 'ABSPATH' ) || exit; ?>
<footer class="rodape">
	<div>
		<span class="marca">restinga</span>
		<p>Restinga é a vegetação que cresce entre a praia e a mata e segura a areia no lugar.</p>
	</div>
	<ul>
		<?php foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true ) ) as $c ) : ?>
			<li><a href="<?php echo esc_url( get_term_link( $c ) ); ?>"><?php echo esc_html( $c->name ); ?></a></li>
		<?php endforeach; ?>
	</ul>
	<ul>
		<li><a href="<?php echo esc_url( home_url( '/acompanhar-pedido/' ) ); ?>">Acompanhar pedido</a></li>
		<li><a href="<?php echo esc_url( home_url( '/medidas/' ) ); ?>">Guia de medidas</a></li>
		<li><a href="<?php echo esc_url( home_url( '/trocas/' ) ); ?>">Trocas e devoluções</a></li>
		<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">Minha conta</a></li>
	</ul>
	<small>Projeto de demonstração em WordPress e WooCommerce, por Ana Paula Mourão Greghi. Marca, produtos e preços são fictícios.</small>
</footer>
<?php wp_footer(); ?>
</body>
</html>
