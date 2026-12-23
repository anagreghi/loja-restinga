<?php
/** Checkout no formato brasileiro: CPF validado, bairro e só os campos necessários. */
defined( 'ABSPATH' ) || exit;

function restinga_cpf_valido( $cpf ) {
	$cpf = preg_replace( '/\D/', '', (string) $cpf );
	if ( 11 !== strlen( $cpf ) || preg_match( '/^(\d)\1{10}$/', $cpf ) ) {
		return false;
	}
	for ( $t = 9; $t < 11; $t++ ) {
		for ( $soma = 0, $i = 0; $i < $t; $i++ ) {
			$soma += (int) $cpf[ $i ] * ( $t + 1 - $i );
		}
		if ( (int) $cpf[ $t ] !== ( $soma * 10 ) % 11 % 10 ) {
			return false;
		}
	}
	return true;
}

add_filter( 'woocommerce_default_address_fields', function ( $c ) {
	unset( $c['company'] );
	$c['address_1']['label']       = 'Rua e número';
	$c['address_1']['placeholder'] = '';
	$c['address_2']['label']       = 'Complemento';
	$c['address_2']['label_class'] = array();
	$c['address_2']['placeholder'] = '';
	$c['postcode']['priority']     = 45;
	$c['state']['priority']        = 46;
	return $c;
}, 20 );

// O WooCommerce reaplica rótulos por país no navegador; mantém os nossos no Brasil.
add_filter( 'woocommerce_get_country_locale', function ( $l ) {
	$l['BR']['postcode']  = array( 'priority' => 45, 'label' => 'CEP' );
	$l['BR']['address_1'] = array( 'label' => 'Rua e número', 'placeholder' => '' );
	$l['BR']['address_2'] = array( 'label' => 'Complemento', 'placeholder' => '' );
	$l['BR']['state']     = array( 'priority' => 46 );
	return $l;
} );

add_filter( 'woocommerce_checkout_fields', function ( $campos ) {
	$campos['billing']['billing_cpf'] = array(
		'label' => 'CPF', 'required' => true, 'priority' => 25, 'class' => array( 'form-row-wide' ),
		'custom_attributes' => array( 'inputmode' => 'numeric', 'maxlength' => 14 ),
	);
	$campos['billing']['billing_bairro'] = array(
		'label' => 'Bairro', 'required' => true, 'priority' => 65, 'class' => array( 'form-row-wide' ),
	);
	$campos['order']['order_comments']['label']       = 'Observações';
	$campos['order']['order_comments']['placeholder'] = '';
	return $campos;
} );

add_action( 'woocommerce_after_checkout_validation', function ( $dados, $erros ) {
	if ( ! empty( $dados['billing_cpf'] ) && ! restinga_cpf_valido( $dados['billing_cpf'] ) ) {
		$erros->add( 'billing_cpf_validation', 'O <strong>CPF</strong> não confere. Revise os números.', array( 'id' => 'billing_cpf' ) );
	}
}, 10, 2 );

add_action( 'woocommerce_checkout_create_order', function ( $pedido, $dados ) {
	foreach ( array( 'cpf', 'bairro' ) as $c ) {
		$pedido->update_meta_data( "_billing_$c", sanitize_text_field( $dados[ "billing_$c" ] ?? '' ) );
	}
}, 10, 2 );

add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $pedido ) {
	printf( '<p><strong>CPF:</strong> %s<br><strong>Bairro:</strong> %s</p>', esc_html( $pedido->get_meta( '_billing_cpf' ) ), esc_html( $pedido->get_meta( '_billing_bairro' ) ) );
} );

// O bairro aparece no endereço do pedido e dos e-mails.
add_filter( 'woocommerce_order_formatted_billing_address', function ( $e, $pedido ) {
	$bairro = $pedido->get_meta( '_billing_bairro' );
	if ( $bairro && is_array( $e ) ) {
		$e['address_2'] = trim( ( $e['address_2'] ?? '' ) . "\n" . $bairro );
	}
	return $e;
}, 10, 2 );
