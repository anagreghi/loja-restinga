<?php
/** Cartão de produto. @version 9.4.0 */
defined( 'ABSPATH' ) || exit;
global $product;
if ( ! $product || ! $product->is_visible() ) {
	return;
}
$cores = restinga_cores_do_produto( $product );
$filtro = isset( $_GET['filter_cor'] ) ? explode( ',', wc_clean( wp_unslash( $_GET['filter_cor'] ) ) ) : array(); // phpcs:ignore
$cor   = current( array_intersect( array_keys( $cores ), $filtro ) );
$cor   = $cor ? $cor : key( $cores );
$foto  = $cor ? $cores[ $cor ]['fotos'][0] : $product->get_image_id();
$link  = $cor ? $cores[ $cor ]['link'] : $product->get_permalink();
$tag   = is_front_page() || is_product() ? 'h3' : 'h2';
?>
<li <?php wc_product_class( 'cartao', $product ); ?>>
	<a class="foto" href="<?php echo esc_url( $link ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo wp_get_attachment_image( $foto, 'full', false, array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
		<?php
		if ( $product->is_on_sale() ) {
			$de  = (float) $product->get_variation_regular_price( 'min' );
			$por = (float) $product->get_variation_sale_price( 'min' );
			echo '<span class="selo">' . (int) round( ( 1 - $por / $de ) * 100 ) . '% menos</span>';
		}
		?>
	</a>
	<<?php echo $tag; // phpcs:ignore ?>><a href="<?php echo esc_url( $link ); ?>"><?php the_title(); ?></a></<?php echo $tag; // phpcs:ignore ?>>
	<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
	<?php restinga_no_pix( $product ); ?>
	<?php if ( $cores ) : ?>
	<ul class="cores">
		<?php foreach ( $cores as $c ) : ?>
		<li><a href="<?php echo esc_url( $c['link'] ); ?>" data-foto="<?php echo esc_url( wp_get_attachment_image_url( $c['fotos'][0], 'full' ) ); ?>" title="<?php echo esc_attr( $c['nome'] ); ?>"><i style="--c:<?php echo esc_attr( $c['hex'] ); ?>"></i><span class="screen-reader-text"><?php echo esc_html( get_the_title() . ', cor ' . $c['nome'] ); ?></span></a></li>
		<?php endforeach; ?>
	</ul>
	<?php endif; ?>
</li>
