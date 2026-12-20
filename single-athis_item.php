<?php
/**
 * Página de um item de seção (/conteudo/nome-do-item/): apresentação, texto completo e, se for documento, o arquivo.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$p     = get_post();
	$s     = athis_ix_secao_do_item( $p->ID );
	$cor   = $s ? $s['cor'] : 'cor-azul';
	$img   = athis_imagem_url( $p->ID, 'full' );
	list( $url, $rotulo ) = $s ? athis_ix_destino( $p, array_merge( $s, array( 'formato' => 'documentos' ) ) ) : array( '', '' );
	$e_doc = $s && 'documentos' === $s['formato'];
	$tem_texto = '' !== trim( $p->post_content );
	?>

  <header class="terr-hero <?php echo esc_attr( $cor ); ?>">
    <div class="container terr-hero-grid">
      <div class="terr-hero-txt">
        <?php if ( $s ) : ?>
          <a class="terr-back" href="<?php echo esc_url( athis_sx_link( $s ) ); ?>">← <?php echo esc_html( $s['titulo'] ); ?></a>
          <?php if ( $s['etiqueta'] ) : ?>
            <div class="atlas-tag"><?php echo esc_html( $s['etiqueta'] ); ?></div>
          <?php endif; ?>
        <?php endif; ?>
        <h1><?php echo esc_html( get_the_title( $p ) ); ?></h1>
        <?php if ( has_excerpt( $p ) ) : ?>
          <p class="terr-lead"><?php echo esc_html( get_the_excerpt( $p ) ); ?></p>
        <?php endif; ?>
      </div>
      <?php if ( $img ) : ?>
        <div class="terr-foto" aria-hidden="true"><img src="<?php echo esc_url( $img ); ?>" alt="" decoding="async"></div>
      <?php else : ?>
        <div class="terr-casa" aria-hidden="true"><?php echo athis_casa_svg( $cor ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
      <?php endif; ?>
    </div>
    <div class="hero-telhado" aria-hidden="true"></div>
  </header>

  <section class="post-corpo <?php echo esc_attr( $cor ); ?>">
    <div class="container">
      <?php if ( $tem_texto ) : ?>
        <article class="post-texto">
          <div class="entry-content"><?php the_content(); ?></div>
        </article>
      <?php endif; ?>
      <?php if ( $e_doc && $url ) : ?>
        <p><a class="btn btn-ghost" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $rotulo ); ?> →</a></p>
      <?php endif; ?>
      <div class="post-nav">
        <?php if ( $s ) : ?>
          <a class="btn btn-ghost" href="<?php echo esc_url( athis_sx_link( $s ) ); ?>">← Voltar para <?php echo esc_html( $s['titulo'] ); ?></a>
        <?php endif; ?>
        <a class="btn btn-ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>">Página inicial</a>
      </div>
    </div>
  </section>

<?php
endwhile;

get_footer();
