<?php
/** Coleção com filtros. @version 8.6.0 */
defined( 'ABSPATH' ) || exit;
get_header( 'shop' );
do_action( 'woocommerce_before_main_content' );

$base    = is_product_taxonomy() ? get_term_link( get_queried_object() ) : wc_get_page_permalink( 'shop' );
$cor     = isset( $_GET['filter_cor'] ) ? sanitize_title( wp_unslash( $_GET['filter_cor'] ) ) : ''; // phpcs:ignore
$tam     = isset( $_GET['filter_tamanho'] ) ? sanitize_title( wp_unslash( $_GET['filter_tamanho'] ) ) : ''; // phpcs:ignore
$ordem   = isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : ''; // phpcs:ignore
$monta   = function ( $troca ) use ( $base, $cor, $tam, $ordem ) {
	$q = array_filter( array_merge( array( 'filter_cor' => $cor, 'filter_tamanho' => $tam, 'orderby' => $ordem ), $troca ) );
	if ( is_search() ) {
		$q += array( 's' => get_search_query( false ), 'post_type' => 'product' );
	}
	return esc_url( add_query_arg( array_map( 'rawurlencode', $q ), is_search() ? home_url( '/' ) : $base ) );
};
$hex     = function_exists( 'restinga_cores' ) ? restinga_cores() : array();
?>
<div class="titulo-pagina"><h1><?php woocommerce_page_title(); ?></h1></div>
<?php woocommerce_output_all_notices(); ?>
<div class="colecao">
	<details class="filtros" open>
		<summary>Filtrar por peça, cor e tamanho</summary>
		<h2>Peça</h2>
		<ul>
			<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"<?php echo is_shop() && ! is_search() ? ' aria-current="page"' : ''; ?>>Todas</a></li>
			<?php foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true ) ) as $c ) : ?>
			<li><a href="<?php echo esc_url( get_term_link( $c ) ); ?>"<?php echo is_product_category( $c->slug ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $c->name ); ?></a></li>
			<?php endforeach; ?>
		</ul>
		<h2>Cor</h2>
		<ul>
			<?php foreach ( get_terms( array( 'taxonomy' => 'pa_cor', 'hide_empty' => true ) ) as $t ) : $on = $t->slug === $cor; ?>
			<li><a rel="nofollow" class="<?php echo $on ? 'ativo' : ''; ?>" href="<?php echo $monta( array( 'filter_cor' => $on ? '' : $t->slug ) ); // phpcs:ignore ?>"><i style="--c:<?php echo esc_attr( $hex[ $t->slug ][1] ?? '#999' ); ?>"></i><?php echo $on ? '<span class="screen-reader-text">Remover filtro </span>' : ''; ?><?php echo esc_html( $t->name ); ?></a></li>
			<?php endforeach; ?>
		</ul>
		<h2>Tamanho</h2>
		<ul class="tams">
			<?php foreach ( get_terms( array( 'taxonomy' => 'pa_tamanho', 'hide_empty' => true ) ) as $t ) : $on = $t->slug === $tam; ?>
			<li><a rel="nofollow" class="<?php echo $on ? 'ativo' : ''; ?>" href="<?php echo $monta( array( 'filter_tamanho' => $on ? '' : $t->slug ) ); // phpcs:ignore ?>"><?php echo $on ? '<span class="screen-reader-text">Remover filtro </span>' : ''; ?><?php echo esc_html( $t->name ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</details>
	<div>
		<?php if ( woocommerce_product_loop() && have_posts() ) : ?>
			<div class="barra"><p><?php $n = (int) wc_get_loop_prop( 'total' ); echo esc_html( 1 === $n ? '1 peça' : "$n peças" ); ?></p><?php woocommerce_catalog_ordering(); ?></div>
			<ul class="products"><?php while ( have_posts() ) { the_post(); wc_get_template_part( 'content', 'product' ); } ?></ul>
			<?php woocommerce_pagination(); ?>
		<?php else : ?>
			<div class="vazio"><p>Nenhuma peça com essa combinação.</p><a class="button" href="<?php echo esc_url( $cor || $tam ? $base : wc_get_page_permalink( 'shop' ) ); ?>"><?php echo $cor || $tam ? 'Limpar filtros' : 'Ver a coleção'; ?></a></div>
		<?php endif; ?>
	</div>
</div>
<?php
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
