<?php
/**
 * Página de um projeto: apresentação, ficha, texto completo, acervo relacionado e outros projetos do território.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$p      = get_post();
	$img    = athis_imagem_url( $p->ID, 'full' );
	$status = athis_meta( $p->ID, 'status' );
	$admin  = current_user_can( 'edit_posts' );

	// Território do projeto (se ainda existir e for mesmo um território)
	$terr = null;
	$tid  = absint( athis_meta( $p->ID, 'territorio_id' ) );
	// Só usa o território se estiver publicado (quem edita o vê também em rascunho)
	if ( $tid && 'territorio' === get_post_type( $tid ) && ( 'publish' === get_post_status( $tid ) || current_user_can( 'edit_post', $tid ) ) ) {
		$terr = get_post( $tid );
	}
	$cor = athis_cor_classe( $terr );

	$acervo = athis_posts_do_projeto( $p->ID );

	// Outros projetos do mesmo território (sem repetir este)
	$outros = array();
	if ( $terr ) {
		foreach ( athis_posts_do_territorio( 'projeto', $terr->ID, 'ASC' ) as $o ) {
			if ( $o->ID !== $p->ID ) {
				$outros[] = $o;
			}
		}
	}

	// Texto completo: não repete se for igual ao resumo que já aparece na capa
	$texto_igual = trim( wp_strip_all_tags( $p->post_content ) ) === trim( wp_strip_all_tags( $p->post_excerpt ) );
	$tem_texto   = '' !== trim( $p->post_content ) && ! $texto_igual;

	// Ficha: dados rápidos do projeto
	$ficha = array();
	if ( $terr ) {
		$ficha[] = array( 'Comunidade', get_the_title( $terr ), get_permalink( $terr ) );
	}
	if ( $status ) {
		$ficha[] = array( 'Fase', $status, '' );
	}
	if ( $acervo ) {
		$ficha[] = array( 'Documentos', (string) count( $acervo ), '#acervo' );
	}
	if ( $terr ) {
		if ( $outros ) {
			$ficha[] = array( 'Outros projetos', (string) count( $outros ), '#outros' );
		}
	}
	?>

  <!-- APRESENTAÇÃO DO PROJETO -->
  <header class="terr-hero <?php echo esc_attr( $cor ); ?>">
    <div class="container terr-hero-grid">
      <div class="terr-hero-txt">
        <?php if ( $terr ) : ?>
          <a class="terr-back" href="<?php echo esc_url( get_permalink( $terr ) ); ?>">← <?php echo esc_html( get_the_title( $terr ) ); ?></a>
        <?php else : ?>
          <a class="terr-back" href="<?php echo esc_url( home_url( '/#experiencias' ) ); ?>">← Projetos</a>
        <?php endif; ?>
        <?php if ( $status ) : ?>
          <div class="atlas-tag"><?php echo esc_html( $status ); ?></div>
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

  <!-- FICHA E TEXTO -->
  <section class="post-corpo <?php echo esc_attr( $cor ); ?>">
    <div class="container">
      <?php
      $navegacao = function () use ( $terr ) {
      	?>
        <div class="post-nav">
          <?php if ( $terr ) : ?>
            <a class="btn btn-ghost" href="<?php echo esc_url( get_permalink( $terr ) ); ?>">← Voltar para <?php echo esc_html( get_the_title( $terr ) ); ?></a>
          <?php endif; ?>
          <a class="btn btn-ghost" href="<?php echo esc_url( home_url( '/#experiencias' ) ); ?>">Ver todos os projetos</a>
        </div>
      	<?php
      };
      ?>
      <?php if ( $tem_texto ) : ?>
        <div class="post-layout">
          <article class="post-texto">
            <div class="entry-content"><?php the_content(); ?></div>
          </article>
          <aside class="post-lateral" aria-label="Dados do projeto">
            <?php get_template_part( 'template-parts/ficha', null, array( 'ficha' => $ficha, 'lista' => true ) ); ?>
            <?php $navegacao(); ?>
          </aside>
        </div>
      <?php else : ?>
        <?php get_template_part( 'template-parts/ficha', null, array( 'ficha' => $ficha ) ); ?>
        <?php $navegacao(); ?>
      <?php endif; ?>
    </div>
  </section>

  <?php if ( $acervo || $admin ) : ?>
  <!-- ACERVO DO PROJETO -->
  <section id="acervo" class="library">
    <div class="container">
      <span class="tag">Materiais</span>
      <h2 class="section-title">Documentos deste projeto</h2>

      <div class="lib-grid">
        <?php if ( $acervo ) : ?>
          <?php foreach ( $acervo as $a ) :
            get_template_part( 'template-parts/card', 'acervo', array(
              'post'      => $a,
              'terr'      => $terr,
              'show_terr' => false,
            ) );
          endforeach; ?>
        <?php else : ?>
          <div class="empty-note">Nenhum documento ligado a este projeto. Em <strong>Biblioteca &gt; editar documento</strong>, escolha este projeto no campo "Projeto relacionado".</div>
        <?php endif; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( $outros ) : ?>
  <!-- OUTROS PROJETOS DO TERRITÓRIO -->
  <section id="outros" class="experiences">
    <div class="container">
      <span class="tag">Mais da comunidade</span>
      <h2 class="section-title">Outros projetos em <?php echo esc_html( get_the_title( $terr ) ); ?></h2>

      <div class="exp-grid">
        <?php foreach ( $outros as $o ) :
          get_template_part( 'template-parts/card', 'projeto', array(
            'post'      => $o,
            'terr'      => $terr,
            'show_terr' => false,
          ) );
        endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

<?php
endwhile;

get_footer();
