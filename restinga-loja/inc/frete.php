<?php
/** Frete por região do CEP. Sem consulta externa: a tabela fica aqui e é fácil de trocar por uma API. */
defined( 'ABSPATH' ) || exit;

/** Primeiro dígito do CEP => [preço econômico, prazo em dias úteis]. Origem: São Paulo. */
function restinga_tabela_frete() {
	return apply_filters( 'restinga_tabela_frete', array(
		0 => array( 14.90, 3 ),
		1 => array( 14.90, 4 ),
		2 => array( 19.90, 5 ),
		3 => array( 19.90, 5 ),
		4 => array( 27.90, 8 ),
		5 => array( 29.90, 9 ),
		6 => array( 34.90, 12 ),
		7 => array( 26.90, 8 ),
		8 => array( 19.90, 5 ),
		9 => array( 22.90, 6 ),
	) );
}

/**
 * Opções de entrega para um CEP.
 *
 * @param string $cep   CEP com ou sem hífen.
 * @param float  $total Total dos produtos, já com descontos.
 * @return array|WP_Error
 */
function restinga_opcoes_frete( $cep, $total ) {
	$cep = preg_replace( '/\D/', '', (string) $cep );
	if ( 8 !== strlen( $cep ) || '00000000' === $cep ) {
		return new WP_Error( 'cep', 'Digite o CEP com 8 números.' );
	}
	list( $preco, $dias ) = restinga_tabela_frete()[ (int) $cep[0] ];
	$gratis = $total >= RESTINGA_FRETE_GRATIS;

	return array(
		array( 'id' => 'economica', 'nome' => 'Econômica', 'preco' => $gratis ? 0.0 : $preco, 'dias' => $dias ),
		array( 'id' => 'expressa', 'nome' => 'Expressa', 'preco' => $preco + 14, 'dias' => max( 1, (int) ceil( $dias / 2 ) ) ),
	);
}

function restinga_prazo( $dias ) {
	return 1 === $dias ? 'até 1 dia útil' : "até $dias dias úteis";
}

add_action( 'woocommerce_shipping_init', function () {
	class Restinga_Frete extends WC_Shipping_Method {
		public function __construct( $instance_id = 0 ) {
			parent::__construct( $instance_id );
			$this->id                 = 'restinga_frete';
			$this->instance_id        = absint( $instance_id );
			$this->method_title       = 'Frete por CEP';
			$this->method_description = 'Preço e prazo pela região do CEP, com entrega econômica grátis a partir de R$ ' . RESTINGA_FRETE_GRATIS . '.';
			$this->title              = 'Frete por CEP';
			$this->enabled            = 'yes';
			$this->supports           = array( 'shipping-zones' );
		}

		public function calculate_shipping( $package = array() ) {
			$opcoes = restinga_opcoes_frete( $package['destination']['postcode'] ?? '', (float) $package['contents_cost'] );
			if ( is_wp_error( $opcoes ) ) {
				return;
			}
			foreach ( $opcoes as $o ) {
				$this->add_rate( array(
					'id'    => $this->get_rate_id( $o['id'] ),
					'label' => $o['nome'] . ', ' . restinga_prazo( $o['dias'] ),
					'cost'  => $o['preco'],
				) );
			}
		}
	}
} );

add_filter( 'woocommerce_shipping_methods', function ( $m ) {
	$m['restinga_frete'] = 'Restinga_Frete';
	return $m;
} );

// Mostra "grátis" em vez de esconder o preço quando o frete é zero.
add_filter( 'woocommerce_cart_shipping_method_full_label', function ( $label, $rate ) {
	return 'restinga_frete' === $rate->method_id && 0.0 === (float) $rate->cost ? $label . ': <strong>grátis</strong>' : $label;
}, 10, 2 );

/** Simulador da página do produto: /wp-json/restinga/v1/frete?cep=01001000&produto=12&qtd=1 */
add_action( 'rest_api_init', function () {
	register_rest_route( 'restinga/v1', '/frete', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'args'                => array(
			'cep'     => array( 'required' => true, 'sanitize_callback' => 'sanitize_text_field' ),
			'produto' => array( 'required' => true, 'sanitize_callback' => 'absint' ),
			'qtd'     => array( 'default' => 1, 'sanitize_callback' => 'absint' ),
		),
		'callback'            => function ( WP_REST_Request $r ) {
			$p = wc_get_product( $r['produto'] );
			if ( ! $p || 'publish' !== $p->get_status() ) {
				return new WP_Error( 'produto', 'Produto não encontrado.', array( 'status' => 404 ) );
			}
			// O preço vem do banco, nunca do navegador.
			$opcoes = restinga_opcoes_frete( $r['cep'], (float) $p->get_price() * max( 1, $r['qtd'] ) );
			if ( is_wp_error( $opcoes ) ) {
				$opcoes->add_data( array( 'status' => 400 ) );
				return $opcoes;
			}
			return array_map( function ( $o ) {
				return array(
					'nome'  => $o['nome'],
					'prazo' => restinga_prazo( $o['dias'] ),
					'preco' => $o['preco'] ? html_entity_decode( wp_strip_all_tags( wc_price( $o['preco'] ) ), ENT_QUOTES, 'UTF-8' ) : 'grátis',
				);
			}, $opcoes );
		},
	) );
} );

/** Quanto falta para o frete grátis, no carrinho. */
add_action( 'woocommerce_before_cart_table', function () {
	$total = WC()->cart->get_cart_contents_total();
	$falta = RESTINGA_FRETE_GRATIS - $total;
	$pct   = min( 100, round( $total / RESTINGA_FRETE_GRATIS * 100 ) );
	echo '<div class="frete-gratis"><p>';
	echo $falta > 0
		? 'Faltam <strong>' . wp_kses_post( wc_price( $falta ) ) . '</strong> para a entrega econômica grátis.'
		: '<strong>Entrega econômica grátis</strong> neste pedido.';
	echo '</p><progress max="100" value="' . esc_attr( $pct ) . '">' . esc_html( $pct ) . '%</progress></div>';
} );
