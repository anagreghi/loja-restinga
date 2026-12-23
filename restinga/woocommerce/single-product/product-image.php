<?php
/** Fotos do produto, trocadas pela cor escolhida. @version 10.5.0 */
defined( 'ABSPATH' ) || exit;
global $product;
$cores = restinga_cores_do_produto( $product );
$pedida = isset( $_GET['attribute_pa_cor'] ) ? sanitize_title( wp_unslash( $_GET['attribute_pa_cor'] ) ) : ''; // phpcs:ignore
$cor   = isset( $cores[ $pedida ] ) ? $pedida : key( $cores );
$fotos = $cor ? $cores[ $cor ]['fotos'] : array( $product->get_image_id() );
$mapa  = array_map( function ( $c ) {
	return array_map( function ( $id ) {
		return array( 'src' => wp_get_attachment_image_url( $id, 'full' ), 'alt' => get_post_meta( $id, '_wp_attachment_image_alt', true ) );
	}, $c['fotos'] );
}, $cores );
$hex   = array_map( function ( $c ) { return $c['hex']; }, $cores );
?>
<div class="fotos<?php echo count( $fotos ) < 2 ? ' uma' : ''; ?>" data-cores="<?php echo esc_attr( wp_json_encode( $mapa ) ); ?>" data-hex="<?php echo esc_attr( wp_json_encode( $hex ) ); ?>">
	<?php foreach ( $fotos as $i => $id ) { echo wp_get_attachment_image( $id, 'full', false, array( 'loading' => $i ? 'lazy' : 'eager', 'fetchpriority' => $i ? 'auto' : 'high' ) ); } ?>
</div>
