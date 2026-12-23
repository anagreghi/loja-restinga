<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 800, 'single_image_width' => 800 ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'restinga', get_stylesheet_uri(), array(), $v );
	wp_enqueue_script( 'restinga', get_theme_file_uri( 'js/loja.js' ), is_singular( 'product' ) ? array( 'jquery' ) : array(), $v, true );
	wp_localize_script( 'restinga', 'RESTINGA', array( 'frete' => esc_url_raw( rest_url( 'restinga/v1/frete' ) ) ) );
	// O tema não usa blocos nem os selects do WooCommerce: menos CSS e JS para baixar.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wc-blocks-style' );
	wp_dequeue_style( 'select2' );
	wp_dequeue_script( 'selectWoo' );
	wp_deregister_script( 'selectWoo' );
}, 100 );
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/* ---------- Dados para os templates ---------- */

/** Cores de um produto: slug => [nome, hex, fotos, link]. */
function restinga_cores_do_produto( $produto ) {
	static $guardado = array();
	$id = $produto->get_id();
	if ( isset( $guardado[ $id ] ) ) {
		return $guardado[ $id ];
	}
	$hex    = function_exists( 'restinga_cores' ) ? restinga_cores() : array();
	$lista  = array();
	$termos = wc_get_product_terms( $id, 'pa_cor', array( 'fields' => 'all' ) );
	if ( ! $produto->is_type( 'variable' ) ) {
		return $lista;
	}
	$por_cor = array();
	foreach ( $produto->get_children() as $vid ) {
		$cor = get_post_meta( $vid, 'attribute_pa_cor', true );
		if ( $cor && ! isset( $por_cor[ $cor ] ) ) {
			$por_cor[ $cor ] = (int) get_post_thumbnail_id( $vid );
		}
	}
	// A foto de detalhe vem logo depois da foto principal de cada cor.
	$todas = array_merge( array( $produto->get_image_id() ), $produto->get_gallery_image_ids() );
	foreach ( $termos as $t ) {
		$foto = $por_cor[ $t->slug ] ?? 0;
		$pos  = array_search( $foto, array_map( 'intval', $todas ), true );
		$fim  = false === $pos ? 0 : (int) ( $todas[ $pos + 1 ] ?? 0 );
		$lista[ $t->slug ] = array(
			'nome'  => $t->name,
			'hex'   => $hex[ $t->slug ][1] ?? '#999',
			'fotos' => array_values( array_filter( array( $foto, in_array( $fim, $por_cor, true ) ? 0 : $fim ) ) ),
			'link'  => add_query_arg( 'attribute_pa_cor', $t->slug, $produto->get_permalink() ),
		);
	}
	// A cor da foto principal vem primeiro.
	uasort( $lista, function ( $a, $b ) use ( $produto ) {
		return ( $b['fotos'][0] === (int) $produto->get_image_id() ) <=> ( $a['fotos'][0] === (int) $produto->get_image_id() );
	} );
	return $guardado[ $id ] = $lista;
}

function restinga_no_pix( $produto ) {
	if ( function_exists( 'restinga_preco_pix' ) ) {
		echo '<p class="no-pix">' . wp_kses_post( wc_price( restinga_preco_pix( $produto->get_price() ) ) ) . ' no Pix</p>';
	}
}

function restinga_icone( $n ) {
	$d = array(
		'busca'  => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/>',
		'sacola' => '<path d="M5 8h14l1 12.5H4z"/><path d="M8.5 10.5V7a3.5 3.5 0 0 1 7 0v3.5"/>',
		'menu'   => '<path d="M3 7h18M3 12h18M3 17h18"/>',
	);
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d[ $n ] . '</svg>';
}

function restinga_sacola() {
	$n = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	return '<a class="sacola" href="' . esc_url( wc_get_cart_url() ) . '">' . restinga_icone( 'sacola' ) . '<span class="rotulo">Carrinho</span> <span class="conta-itens">' . (int) $n . '<span class="screen-reader-text"> itens</span></span></a>';
}

/* ---------- Ajustes do WooCommerce ---------- */

add_action( 'init', function () {
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
} );
add_action( 'woocommerce_before_main_content', function () { echo '<main id="conteudo" class="miolo">'; }, 5 );
add_action( 'woocommerce_after_main_content', function () { echo '</main>'; }, 50 );
add_action( 'woocommerce_before_single_product_summary', function () { echo '<div class="ficha">'; }, 1 );
add_action( 'woocommerce_after_single_product_summary', function () { echo '</div>'; }, 1 );
add_action( 'woocommerce_single_product_summary', function () { global $product; restinga_no_pix( $product ); }, 11 );

add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	$cat    = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'slugs' ) )[0] ?? '';
	$tabela = function_exists( 'restinga_tabela_medidas' ) ? restinga_tabela_medidas( $cat ) : '';
	if ( $tabela ) {
		echo '<button type="button" class="abre-medidas" data-abre="medidas">Ver tabela de medidas</button>';
		echo '<dialog id="medidas" aria-labelledby="medidas-t"><header><h2 id="medidas-t">Medidas</h2><button type="button" class="fecha" aria-label="Fechar">×</button></header>' . wp_kses_post( $tabela ) . '</dialog>';
	}
	?>
	<form class="calcula" data-produto="<?php echo (int) $product->get_id(); ?>" novalidate>
		<label for="cep">Calcular entrega</label>
		<div class="linha"><input id="cep" name="cep" inputmode="numeric" autocomplete="postal-code" maxlength="9" placeholder="CEP"><button class="button vazado">Calcular</button></div>
		<div aria-live="polite"></div>
	</form>
	<div class="descricao"><?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?>
		<p><a href="<?php echo esc_url( home_url( '/trocas/' ) ); ?>">Troca de tamanho em até 30 dias</a></p></div>
	<?php
}, 35 );

add_filter( 'woocommerce_available_variation', function ( $d, $p, $v ) {
	$d['esgotado'] = ! $v->is_in_stock();
	return $d;
}, 10, 3 );
add_filter( 'woocommerce_get_availability_text', function ( $t, $p ) {
	if ( ! $p->is_in_stock() ) {
		return 'Esgotado nesta cor e tamanho';
	}
	$q = $p->get_stock_quantity();
	return null !== $q && $q <= 3 ? "Últimas $q unidades" : 'Em estoque';
}, 10, 2 );
add_filter( 'woocommerce_product_single_add_to_cart_text', function () { return 'Adicionar ao carrinho'; } );
add_filter( 'woocommerce_output_related_products_args', function ( $a ) { return array( 'posts_per_page' => 4, 'columns' => 4 ) + $a; } );
add_filter( 'woocommerce_product_related_products_heading', function () { return 'Combina com'; } );
add_filter( 'loop_shop_per_page', function () { return 24; } );
add_filter( 'woocommerce_breadcrumb_defaults', function ( $d ) { $d['delimiter'] = ' / '; return $d; } );
add_filter( 'woocommerce_product_variation_title_include_attributes', '__return_true' );
add_filter( 'woocommerce_order_button_text', function () { return 'Finalizar pedido'; } );
add_filter( 'woocommerce_catalog_orderby', function ( $o ) {
	return array( 'menu_order' => 'Ordem da coleção', 'date' => 'Mais novos', 'price' => 'Menor preço', 'price-desc' => 'Maior preço' );
} );

/* ---------- Descrição para buscadores e redes ---------- */
add_action( 'wp_head', function () {
	$img = '';
	if ( is_singular( 'product' ) ) {
		$p   = wc_get_product( get_the_ID() );
		$txt = $p->get_name() . '. ' . wp_strip_all_tags( $p->get_short_description() );
		$img = wp_get_attachment_image_url( $p->get_image_id(), 'full' );
	} elseif ( is_front_page() ) {
		$txt = 'Camisetas, bermudas, biquínis, moletons e bonés com estampas de plantas e bichos da restinga. Loja de demonstração.';
	} elseif ( is_product_category() ) {
		$txt = single_term_title( '', false ) . ' da Restinga: veja cores, tamanhos e preços.';
	} else {
		return;
	}
	printf( '<meta name="description" content="%s"><meta property="og:description" content="%1$s"><meta property="og:title" content="%s">', esc_attr( $txt ), esc_attr( wp_get_document_title() ) );
	if ( $img ) {
		printf( '<meta property="og:image" content="%s">', esc_url( $img ) );
	}
}, 5 );
