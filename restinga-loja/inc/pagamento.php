<?php
/**
 * Pagamentos de demonstração. Nenhum dado de cartão é pedido e nada é cobrado.
 * Em uma loja real, entra aqui o plugin oficial do meio de pagamento (Mercado Pago, por exemplo).
 */
defined( 'ABSPATH' ) || exit;

add_action( 'plugins_loaded', function () {
	if ( ! class_exists( 'WC_Payment_Gateway' ) ) {
		return;
	}

	abstract class Restinga_Pagamento extends WC_Payment_Gateway {
		public $aviso = '';
		public $status_inicial = 'processing';

		public function __construct() {
			$this->has_fields         = false;
			$this->enabled            = 'yes';
			$this->method_description = 'Pagamento de demonstração, sem cobrança.';
			$this->method_title       = $this->title;
			add_action( 'woocommerce_thankyou_' . $this->id, function () {
				echo '<p class="aviso-demo">' . esc_html( $this->aviso ) . '</p>';
			} );
		}

		public function process_payment( $order_id ) {
			$pedido = wc_get_order( $order_id );
			wc_reduce_stock_levels( $order_id );
			$pedido->update_status( $this->status_inicial, 'Pagamento simulado (loja de demonstração).' );
			WC()->cart->empty_cart();
			return array( 'result' => 'success', 'redirect' => $this->get_return_url( $pedido ) );
		}
	}

	class Restinga_Pix extends Restinga_Pagamento {
		public function __construct() {
			$this->id             = 'restinga_pix';
			$this->title          = 'Pix com 5% de desconto';
			$this->description    = 'O desconto já entra no total. Nesta demonstração, nenhum código Pix é gerado.';
			$this->status_inicial = 'on-hold';
			$this->aviso          = 'Pedido de demonstração: nenhum Pix foi gerado. Em uma loja real, o QR Code apareceria aqui.';
			parent::__construct();
		}
	}

	class Restinga_Cartao extends Restinga_Pagamento {
		public function __construct() {
			$this->id          = 'restinga_cartao';
			$this->title       = 'Cartão de crédito';
			$this->description = 'Nesta demonstração, nenhum dado de cartão é pedido.';
			$this->aviso       = 'Pedido de demonstração: nada foi cobrado.';
			parent::__construct();
		}
	}

	add_filter( 'woocommerce_payment_gateways', function ( $g ) {
		return array_merge( $g, array( 'Restinga_Pix', 'Restinga_Cartao' ) );
	} );
}, 20 );

function restinga_preco_pix( $preco ) {
	return round( (float) $preco * ( 1 - RESTINGA_DESCONTO_PIX ), 2 );
}

// Aplica o desconto quando o Pix está escolhido.
add_action( 'woocommerce_cart_calculate_fees', function ( $cart ) {
	if ( ! is_checkout() || ! WC()->session || 'restinga_pix' !== WC()->session->get( 'chosen_payment_method' ) ) {
		return;
	}
	$desconto = round( (float) $cart->get_cart_contents_total() * RESTINGA_DESCONTO_PIX, 2 );
	if ( $desconto > 0 ) {
		$cart->add_fee( 'Desconto no Pix', -$desconto, false );
	}
} );

// Recalcula o total ao trocar o pagamento.
add_action( 'wp_enqueue_scripts', function () {
	if ( is_checkout() ) {
		wp_add_inline_script( 'wc-checkout', 'jQuery(document.body).on("change","input[name=payment_method]",function(){jQuery(document.body).trigger("update_checkout")});' );
	}
}, 20 );
