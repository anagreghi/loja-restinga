<?php
/** Catálogo de demonstração. Roda uma vez: `restinga_semear()` ou `wp eval 'restinga_semear();'`. */
defined( 'ABSPATH' ) || exit;

function restinga_cores() {
	return array(
		'areia'  => array( 'Areia', '#DDDCCB' ),
		'mato'   => array( 'Mato', '#1F4A3A' ),
		'flor'   => array( 'Flor', '#C8327A' ),
		'mar'    => array( 'Mar', '#8CC3CF' ),
		'sol'    => array( 'Sol', '#E8B93A' ),
		'preto'  => array( 'Preto', '#262B2D' ),
		'branco' => array( 'Branco', '#F5F6F2' ),
	);
}

function restinga_produtos() {
	$tee = 'Algodão de fio 26 com gola canelada e modelagem larga. Estampa em serigrafia à base de água.';
	$mol = 'Moletom flanelado por dentro, com capuz forrado, bolso canguru e punhos canelados.';
	$ber = 'Tecido de secagem rápida, cintura com elástico e cordão, forro de tela e dois bolsos.';
	$bon = 'Aba curva, copa de seis gomos e regulagem de tira. Estampa bordada.';
	$biq = 'Cortininha com bojo removível e calcinha de amarrar. Forro duplo e proteção contra o sol.';
	// slug, nome, categoria, estampa, cores, preço, promoção, texto, peso, esgotados.
	return array(
		array( 'camiseta-ipomeia', 'Camiseta Ipomeia', 'camisetas', 'ipomeia', array( 'areia', 'mato' ), 139.90, null, $tee, array( 'areia-p' ) ),
		array( 'bermuda-ipomeia', 'Bermuda Ipomeia', 'bermudas', 'ipomeia', array( 'mar', 'mato' ), 159.90, null, $ber, array() ),
		array( 'camiseta-buraqueira', 'Camiseta Buraqueira', 'camisetas', 'coruja', array( 'sol', 'preto' ), 149.90, 119.90, $tee, array( 'preto-gg' ) ),
		array( 'biquini-ipomeia', 'Biquíni Ipomeia', 'biquinis', 'ipomeia', array( 'flor', 'mato' ), 179.90, null, $biq, array( 'flor-g' ) ),
		array( 'moletom-terral', 'Moletom Terral', 'moletons', 'vento', array( 'mato', 'flor' ), 289.90, null, $mol, array() ),
		array( 'camiseta-maria-farinha', 'Camiseta Maria-farinha', 'camisetas', 'caranguejo', array( 'mar', 'branco' ), 139.90, null, $tee, array() ),
		array( 'bone-cardeiro', 'Boné Cardeiro', 'bones', 'cardeiro', array( 'mato', 'areia' ), 99.90, null, $bon, array() ),
		array( 'bermuda-maria-farinha', 'Bermuda Maria-farinha', 'bermudas', 'caranguejo', array( 'sol', 'preto' ), 129.90, null, $ber, array( 'sol-m' ) ),
		array( 'moletom-cardeiro', 'Moletom Cardeiro', 'moletons', 'cardeiro', array( 'areia', 'preto' ), 289.90, 249.90, $mol, array( 'areia-m' ) ),
		array( 'bone-maria-farinha', 'Boné Maria-farinha', 'bones', 'caranguejo', array( 'flor', 'mar' ), 99.90, null, $bon, array() ),
		array( 'biquini-liso', 'Biquíni Liso', 'biquinis', null, array( 'sol', 'preto' ), 159.90, null, $biq, array() ),
		array( 'camiseta-terral', 'Camiseta Terral', 'camisetas', 'vento', array( 'flor', 'branco' ), 129.90, null, $tee, array() ),
	);
}

function restinga_anexar( $arquivo, $alt ) {
	$origem = dirname( __DIR__ ) . "/fotos/$arquivo";
	if ( ! file_exists( $origem ) ) {
		return 0;
	}
	$up      = wp_upload_dir();
	$destino = trailingslashit( $up['path'] ) . $arquivo;
	copy( $origem, $destino );
	$rel = ltrim( trailingslashit( $up['subdir'] ) . $arquivo, '/' );
	$id  = wp_insert_attachment( array( 'post_mime_type' => 'image/webp', 'post_title' => $alt, 'post_status' => 'inherit' ), $destino );
	// As fotos já saem no tamanho de uso, então não geramos miniaturas.
	update_post_meta( $id, '_wp_attachment_metadata', array( 'width' => 800, 'height' => 1000, 'file' => $rel, 'sizes' => array(), 'filesize' => filesize( $destino ) ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return $id;
}

function restinga_atributo( $slug, $nome, $termos ) {
	$id  = wc_attribute_taxonomy_id_by_name( $slug );
	$id  = $id ? $id : wc_create_attribute( array( 'name' => $nome, 'slug' => $slug, 'order_by' => 'menu_order' ) );
	$tax = "pa_$slug";
	if ( ! taxonomy_exists( $tax ) ) {
		register_taxonomy( $tax, array( 'product', 'product_variation' ), array( 'hierarchical' => false ) );
	}
	$i = 0;
	foreach ( $termos as $s => $n ) {
		$t = term_exists( $s, $tax );
		$t = $t ? $t : wp_insert_term( $n, $tax, array( 'slug' => $s ) );
		update_term_meta( (int) $t['term_id'], 'order', $i++ );
	}
	return $id;
}

function restinga_pagina( $slug, $titulo, $conteudo, $opcao = null ) {
	$p  = get_page_by_path( $slug );
	$id = wp_insert_post( array(
		'ID' => $p ? $p->ID : 0, 'post_type' => 'page', 'post_status' => 'publish',
		'post_name' => $slug, 'post_title' => $titulo, 'post_content' => $conteudo, 'comment_status' => 'closed',
	) );
	if ( $opcao ) {
		update_option( $opcao, $id );
	}
	return $id;
}

function restinga_semear() {
	if ( get_option( 'restinga_semeado' ) || ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	foreach ( array(
		'blogname' => 'Restinga', 'blogdescription' => 'Roupa para areia, asfalto e o caminho entre os dois',
		'timezone_string' => 'America/Sao_Paulo', 'date_format' => 'd/m/Y',
		'woocommerce_currency' => 'BRL', 'woocommerce_currency_pos' => 'left_space', 'woocommerce_price_thousand_sep' => '.',
		'woocommerce_price_decimal_sep' => ',', 'woocommerce_price_num_decimals' => 2,
		'woocommerce_default_country' => 'BR:SP', 'woocommerce_allowed_countries' => 'specific', 'woocommerce_specific_allowed_countries' => array( 'BR' ),
		'woocommerce_ship_to_destination' => 'billing_only', 'woocommerce_enable_signup_and_login_from_checkout' => 'no',
		'woocommerce_coming_soon' => 'no', 'woocommerce_store_pages_only' => 'no', 'woocommerce_attribute_lookup_enabled' => 'no',
		'woocommerce_onboarding_profile' => array( 'skipped' => true ), 'woocommerce_enable_reviews' => 'no',
		'woocommerce_weight_unit' => 'kg', 'woocommerce_dimension_unit' => 'cm', 'woocommerce_calc_taxes' => 'no',
		'woocommerce_checkout_privacy_policy_text' => 'Loja de demonstração: use dados inventados. Veja a [privacy_policy].',
		'woocommerce_registration_privacy_policy_text' => 'Loja de demonstração: use dados inventados. Veja a [privacy_policy].',
		'woocommerce_cart_redirect_after_add' => 'no', 'woocommerce_enable_ajax_add_to_cart' => 'no',
	) as $k => $v ) {
		update_option( $k, $v );
	}

	$cores = array();
	foreach ( restinga_cores() as $s => $c ) {
		$cores[ $s ] = $c[0];
	}
	$id_cor = restinga_atributo( 'cor', 'Cor', $cores );
	$id_tam = restinga_atributo( 'tamanho', 'Tamanho', array( 'p' => 'P', 'm' => 'M', 'g' => 'G', 'gg' => 'GG', 'unico' => 'Único' ) );

	$cats = array();
	$i    = 0;
	foreach ( array( 'camisetas' => 'Camisetas', 'bermudas' => 'Bermudas', 'biquinis' => 'Biquínis', 'moletons' => 'Moletons', 'bones' => 'Bonés' ) as $s => $n ) {
		$t          = wp_insert_term( $n, 'product_cat', array( 'slug' => $s ) );
		$cats[ $s ] = is_wp_error( $t ) ? (int) $t->get_error_data() : $t['term_id'];
		update_term_meta( $cats[ $s ], 'order', $i++ );
	}
	$estampas = array( 'ipomeia' => 'Ipomeia', 'caranguejo' => 'Maria-farinha', 'coruja' => 'Buraqueira', 'cardeiro' => 'Cardeiro', 'vento' => 'Terral' );

	foreach ( restinga_produtos() as $ordem => $d ) {
		list( $slug, $nome, $cat, $estampa, $cs, $preco, $promo, $texto, $esgotados ) = $d;
		$tams  = 'bones' === $cat ? array( 'unico' ) : ( 'biquinis' === $cat ? array( 'p', 'm', 'g' ) : array( 'p', 'm', 'g', 'gg' ) );
		$fotos = array();
		foreach ( $cs as $c ) {
			$fotos[ $c ] = array_values( array_filter( array(
				restinga_anexar( "$slug-$c.webp", "$nome, cor {$cores[$c]}" ),
				restinga_anexar( "$slug-$c-detalhe.webp", "Detalhe da estampa: $nome, cor {$cores[$c]}" ),
			) ) );
		}
		$atrs = array();
		foreach ( array( array( $id_cor, 'pa_cor', $cs ), array( $id_tam, 'pa_tamanho', $tams ) ) as $pos => $a ) {
			$x = new WC_Product_Attribute();
			$x->set_id( $a[0] );
			$x->set_name( $a[1] );
			$x->set_options( array_map( function ( $s ) use ( $a ) {
				return get_term_by( 'slug', $s, $a[1] )->term_id;
			}, $a[2] ) );
			$x->set_position( $pos );
			$x->set_visible( true );
			$x->set_variation( true );
			$atrs[] = $x;
		}
		$p = new WC_Product_Variable();
		$p->set_name( $nome );
		$p->set_slug( $slug );
		$p->set_sku( strtoupper( $slug ) );
		$p->set_menu_order( $ordem );
		$p->set_short_description( $texto );
		$p->set_category_ids( array( $cats[ $cat ] ) );
		$p->set_attributes( $atrs );
		$p->set_default_attributes( array( 'pa_cor' => $cs[0] ) + ( array( 'unico' ) === $tams ? array( 'pa_tamanho' => 'unico' ) : array() ) );
		$p->set_image_id( $fotos[ $cs[0] ][0] );
		$p->set_gallery_image_ids( array_slice( array_merge( ...array_values( $fotos ) ), 1 ) );
		$pid = $p->save();
		if ( $estampa ) {
			wp_set_object_terms( $pid, $estampas[ $estampa ], 'product_tag' );
		}
		foreach ( $cs as $c ) {
			foreach ( $tams as $t ) {
				$v = new WC_Product_Variation();
				$v->set_parent_id( $pid );
				$v->set_attributes( array( 'pa_cor' => $c, 'pa_tamanho' => $t ) );
				$v->set_regular_price( (string) $preco );
				if ( $promo ) {
					$v->set_sale_price( (string) $promo );
				}
				$v->set_sku( strtoupper( "$slug-$c-$t" ) );
				$v->set_image_id( $fotos[ $c ][0] );
				$v->set_manage_stock( true );
				$v->set_stock_quantity( in_array( "$c-$t", $esgotados, true ) ? 0 : 8 );
				$v->save();
			}
		}
		WC_Product_Variable::sync( $pid );
	}

	restinga_pagina( 'loja', 'Coleção', '', 'woocommerce_shop_page_id' );
	restinga_pagina( 'carrinho', 'Carrinho', '[woocommerce_cart]', 'woocommerce_cart_page_id' );
	restinga_pagina( 'finalizar-compra', 'Finalizar compra', '[woocommerce_checkout]', 'woocommerce_checkout_page_id' );
	restinga_pagina( 'minha-conta', 'Minha conta', '[woocommerce_my_account]', 'woocommerce_myaccount_page_id' );
	restinga_pagina( 'acompanhar-pedido', 'Acompanhar pedido', '[woocommerce_order_tracking]' );
	restinga_pagina( 'medidas', 'Guia de medidas', '[restinga_medidas]' );
	restinga_pagina( 'trocas', 'Trocas e devoluções', '<h2>Mudou de ideia</h2><p>Você tem 7 dias corridos depois de receber para desistir da compra e ter o dinheiro de volta, como garante o Código de Defesa do Consumidor.</p><h2>Não serviu</h2><p>Peça a troca de tamanho em até 30 dias. A peça precisa estar sem uso, com a etiqueta.</p><h2>Veio com defeito</h2><p>Escreva em até 90 dias com uma foto do problema. O frete da devolução é por nossa conta.</p>' );
	restinga_pagina( 'privacidade', 'Política de privacidade', '<p>Esta é uma loja de demonstração. Use dados inventados ao testar a compra.</p><p>O que você digita no checkout fica só no banco de dados desta demonstração e não é usado para nenhum contato.</p>', 'wp_page_for_privacy_policy' );
	$inicio = restinga_pagina( 'inicio', 'Início', '' );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $inicio );
	foreach ( array( 'sample-page', 'pagina-exemplo', 'cart', 'checkout', 'shop', 'my-account' ) as $s ) {
		$x = get_page_by_path( $s );
		if ( $x ) {
			wp_delete_post( $x->ID, true );
		}
	}

	$zona = new WC_Shipping_Zone();
	$zona->set_zone_name( 'Brasil' );
	$zona->add_location( 'BR', 'country' );
	$zona->save();
	$zona->add_shipping_method( 'restinga_frete' );

	$cupom = new WC_Coupon();
	$cupom->set_code( 'primeiraonda' );
	$cupom->set_discount_type( 'percent' );
	$cupom->set_amount( 10 );
	$cupom->save();

	update_option( 'woocommerce_permalinks', array( 'product_base' => '/produto', 'category_base' => 'categoria', 'tag_base' => 'estampa', 'use_verbose_page_rules' => false ) );
	update_option( 'permalink_structure', '/%postname%/' );
	update_option( 'restinga_semeado', 1 );
	update_user_meta( 1, 'show_admin_bar_front', 'false' );
	delete_option( 'rewrite_rules' );
	update_option( 'restinga_rotas', 1 );
}

// As rotas da loja só existem depois que a página "Coleção" está definida, então são geradas no acesso seguinte.
add_action( 'wp_loaded', function () {
	if ( get_option( 'restinga_rotas' ) ) {
		delete_option( 'restinga_rotas' );
		flush_rewrite_rules( false );
	}
} );
