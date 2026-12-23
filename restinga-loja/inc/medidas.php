<?php
/** Tabelas de medidas por categoria, em centímetros. */
defined( 'ABSPATH' ) || exit;

function restinga_medidas() {
	return array(
		'camisetas' => array(
			'dica' => 'Medidas da peça esticada na mesa. A modelagem é larga: para um caimento justo, escolha um número menor.',
			'cols' => array( 'Tamanho', 'Largura', 'Comprimento', 'Manga' ),
			'rows' => array( array( 'P', 56, 70, 22 ), array( 'M', 59, 73, 23 ), array( 'G', 62, 76, 24 ), array( 'GG', 66, 79, 25 ) ),
		),
		'moletons'  => array(
			'dica' => 'Medidas da peça esticada na mesa.',
			'cols' => array( 'Tamanho', 'Largura', 'Comprimento', 'Manga' ),
			'rows' => array( array( 'P', 57, 67, 60 ), array( 'M', 60, 70, 62 ), array( 'G', 63, 73, 64 ), array( 'GG', 67, 76, 65 ) ),
		),
		'bermudas'  => array(
			'dica' => 'A cintura tem elástico e cordão; a medida é da peça sem esticar.',
			'cols' => array( 'Tamanho', 'Cintura', 'Quadril', 'Comprimento' ),
			'rows' => array( array( 'P', 72, 104, 45 ), array( 'M', 78, 110, 46 ), array( 'G', 84, 116, 47 ), array( 'GG', 92, 124, 48 ) ),
		),
		'biquinis'  => array(
			'dica' => 'Medidas do corpo. As laterais são de amarrar e ajustam alguns centímetros.',
			'cols' => array( 'Tamanho', 'Busto', 'Quadril' ),
			'rows' => array( array( 'P', '82 a 88', '90 a 96' ), array( 'M', '88 a 94', '96 a 102' ), array( 'G', '94 a 102', '102 a 110' ) ),
		),
	);
}

function restinga_tabela_medidas( $cat ) {
	$t = restinga_medidas()[ $cat ] ?? null;
	if ( ! $t ) {
		return '';
	}
	$h = '<div class="rolagem"><table class="medidas"><thead><tr>';
	foreach ( $t['cols'] as $c ) {
		$h .= '<th scope="col">' . esc_html( $c ) . '</th>';
	}
	$h .= '</tr></thead><tbody>';
	foreach ( $t['rows'] as $r ) {
		$h .= '<tr><th scope="row">' . esc_html( array_shift( $r ) ) . '</th>';
		foreach ( $r as $v ) {
			$h .= '<td>' . esc_html( $v ) . ' cm</td>';
		}
		$h .= '</tr>';
	}
	return $h . '</tbody></table></div><p>' . esc_html( $t['dica'] ) . '</p>';
}

add_shortcode( 'restinga_medidas', function () {
	$h = '';
	foreach ( array_keys( restinga_medidas() ) as $slug ) {
		$termo = get_term_by( 'slug', $slug, 'product_cat' );
		$h    .= '<h2>' . esc_html( $termo ? $termo->name : $slug ) . '</h2>' . restinga_tabela_medidas( $slug );
	}
	return $h;
} );
