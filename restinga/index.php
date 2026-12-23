<?php get_header(); ?>
<main id="conteudo" class="miolo"><article class="pagina">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
	<h1><?php the_title(); ?></h1>
	<?php the_content(); ?>
<?php endwhile; else : ?>
	<h1>Página não encontrada</h1>
	<p>O endereço mudou ou foi digitado errado.</p>
	<p><a class="button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Ver a coleção</a></p>
<?php endif; ?>
</article></main>
<?php get_footer(); ?>
