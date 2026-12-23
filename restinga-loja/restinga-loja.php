<?php
/**
 * Plugin Name: Restinga Loja
 * Description: Regras da loja: frete por CEP, Pix com desconto, CPF e bairro no checkout, tabela de medidas e catálogo de demonstração.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * Author: Ana Paula Mourão Greghi
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

const RESTINGA_FRETE_GRATIS  = 250;
const RESTINGA_DESCONTO_PIX = 0.05;

require __DIR__ . '/inc/frete.php';
require __DIR__ . '/inc/pagamento.php';
require __DIR__ . '/inc/checkout.php';
require __DIR__ . '/inc/medidas.php';
require __DIR__ . '/inc/catalogo.php';

add_action( 'before_woocommerce_init', function () {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
} );
