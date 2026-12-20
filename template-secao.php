<?php
/**
 * Página pública de uma seção extra (/s/nome-da-secao/): apresentação e todos os itens publicados.
 * Carregada por athis_ix_secao_da_pagina() / template_include em inc/itens.php.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$d     = athis_ix_secao_da_pagina();
$itens = $d ? athis_ix_itens( $d['id'] ) : array();

get_header();
?>

  <!-- APRESENTAÇÃO DA SEÇÃO -->
  <header class="terr-hero <?php echo esc_attr( $d['cor'] ); ?>">
    <div class="container terr-hero-grid">
      <div class="terr-hero-txt">
        <a class="terr-back" href="<?php echo esc_url( home_url( '/' ) ); ?>">← Página inicial</a>
        <?php if ( $d['etiqueta'] ) : ?>
          <div class="atlas-tag"><?php echo esc_html( $d['etiqueta'] ); ?></div>
        <?php endif; ?>
        <h1><?php echo esc_html( $d['titulo'] ); ?></h1>
        <?php if ( $d['texto'] ) : ?>
          <p class="terr-lead"><?php echo esc_html( $d['texto'] ); ?></p>
        <?php endif; ?>
        <?php if ( '1' !== $d['ativo'] ) : ?>
          <p class="terr-lead"><strong>Seção desativada:</strong> só quem edita o site vê esta página.</p>
        <?php endif; ?>
      </div>
      <div class="terr-casa" aria-hidden="true"><?php echo athis_casa_svg( $d['cor'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
    </div>
    <div class="hero-telhado" aria-hidden="true"></div>
  </header>

  <section class="secao-extra secao-itens <?php echo esc_attr( $d['cor'] ); ?>">
    <div class="container">
      <?php if ( $itens ) : ?>
        <?php echo athis_ix_lista_html( $itens, $d ); // phpcs:ignore WordPress.Security.EscapeOutput -- montado com esc_* ?>
      <?php else : ?>
        <p class="eco-vazio">Nenhum item publicado nesta seção ainda.</p>
      <?php endif; ?>
    </div>
  </section>

<?php get_footer(); ?>
