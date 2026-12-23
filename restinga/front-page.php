<?php
get_header();
$loja  = wc_get_page_permalink( 'shop' );
$varal = array( // slug, cor, altura da corda, atraso do vento, posição do pregador, largura
	array( 'camiseta-buraqueira', 'sol', 'Camiseta Buraqueira', '.36', '-1s', '31%' ),
	array( 'bermuda-ipomeia', 'mato', 'Bermuda Ipomeia', '.62', '-3.2s', '20%' ),
	array( 'moletom-terral', 'flor', 'Moletom Terral', '.68', '-2.1s', '34%' ),
	array( 'biquini-ipomeia', 'mato', 'Biquíni Ipomeia', '.62', '-4.4s', '44%' ),
	array( 'camiseta-maria-farinha', 'branco', 'Camiseta Maria-farinha', '.36', '-.4s', '31%' ),
);
$moradores = array(
	array( 'ipomeia', '#DDDCCB', 'Ipomeia', 'Rasteira que cresce na duna e ajuda a segurar a areia. A flor abre de manhã e a folha lembra um casco de cabra.' ),
	array( 'caranguejo', '#F5F6F2', 'Maria-farinha', 'Caranguejo claro que cava tocas na areia. Corre de lado e some no buraco quando alguém chega perto.' ),
	array( 'coruja', '#E8B93A', 'Buraqueira', 'Coruja que mora em buracos no chão. Fica de pé na entrada, inclusive de dia, de olho em quem passa.' ),
	array( 'cardeiro', '#DDDCCB', 'Cardeiro', 'Cacto que resiste ao sal e ao sol. A flor branca abre à noite e vira um fruto rosado.' ),
);
?>
<main id="conteudo">
<section class="varal">
	<svg class="corda" viewBox="0 0 1000 100" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 Q500,124 1000,18" fill="none" stroke="#F7F1DC" stroke-width="3" vector-effect="non-scaling-stroke"/></svg>
	<ul class="pecas">
		<?php foreach ( $varal as $v ) : $p = get_page_by_path( $v[0], OBJECT, 'product' ); if ( ! $p ) { continue; } ?>
		<li style="--y:calc(clamp(6rem,12vw,10rem)*<?php echo esc_attr( $v[3] ); ?>);--t:<?php echo esc_attr( $v[4] ); ?>;--p:<?php echo esc_attr( $v[5] ); ?>">
			<a href="<?php echo esc_url( add_query_arg( 'attribute_pa_cor', $v[1], get_permalink( $p ) ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( "img/varal-{$v[0]}.webp" ) ); ?>" alt="<?php echo esc_attr( $v[2] ); ?>"></a>
		</li>
		<?php endforeach; ?>
	</ul>
	<div class="chamada">
		<h1>Roupa para areia, asfalto e o caminho entre os dois</h1>
		<div><p>Peças estampadas com o que cresce e corre na restinga.</p><a class="button" href="<?php echo esc_url( $loja ); ?>">Ver a coleção</a></div>
	</div>
	<svg class="duna" viewBox="0 0 1200 160" preserveAspectRatio="none" aria-hidden="true"><path d="M0,70 C180,20 330,40 520,84 S900,120 1200,40 V160 H0Z" fill="#CFDCC4"/><path d="M0,124 C240,70 420,150 700,118 S1040,84 1200,112 V160 H0Z" fill="#E8EDE4"/></svg>
</section>

<section class="faixa" style="padding-top:1.5rem">
	<div class="cabeca"><h2>Acabou de sair do varal</h2><a href="<?php echo esc_url( $loja ); ?>">Ver todas as peças</a></div>
	<ul class="products">
	<?php
	$q = new WP_Query( array( 'post_type' => 'product', 'posts_per_page' => 8, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
	while ( $q->have_posts() ) {
		$q->the_post();
		wc_get_template_part( 'content', 'product' );
	}
	wp_reset_postdata();
	?>
	</ul>
</section>

<section class="faixa moradores">
	<h2>Quem mora nas estampas</h2>
	<p>Cada estampa sai de uma planta ou de um bicho que vive entre a praia e a mata.</p>
	<ul>
	<?php foreach ( $moradores as $m ) : $t = get_term_by( 'name', $m[2], 'product_tag' ); ?>
		<li><img class="bicho" style="--b:<?php echo esc_attr( $m[1] ); ?>" src="<?php echo esc_url( get_theme_file_uri( "img/bicho-{$m[0]}.svg" ) ); ?>" alt="" width="300" height="300" loading="lazy">
			<div><h3><?php echo esc_html( $m[2] ); ?></h3><p><?php echo esc_html( $m[3] ); ?></p>
			<?php if ( $t ) : ?><a href="<?php echo esc_url( get_term_link( $t ) ); ?>">Peças com <?php echo esc_html( mb_strtolower( $m[2] ) ); ?></a><?php endif; ?></div></li>
	<?php endforeach; ?>
	</ul>
</section>

<section class="faixa praticas">
	<div><h3>Entrega</h3><p>Econômica grátis a partir de R$ 250. O prazo aparece na página da peça, pelo CEP.</p></div>
	<div><h3>Pagamento</h3><p>5% de desconto no Pix, aplicado no fechamento do pedido.</p></div>
	<div><h3>Troca</h3><p>Não serviu? Troque o tamanho em até 30 dias. <a href="<?php echo esc_url( home_url( '/trocas/' ) ); ?>">Como trocar</a></p></div>
</section>
</main>
<?php get_footer(); ?>
