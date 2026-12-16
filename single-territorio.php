<?php
/**
 * Página de um território: apresentação, projetos e acervo daquela comunidade.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$t        = get_post();
	$img      = athis_imagem_url( $t->ID, 'full' );
	$cor      = athis_cor_classe( $t );
	$projetos = athis_posts_do_territorio( 'projeto', $t->ID, 'ASC' );
	$acervo   = athis_posts_do_territorio( 'acervo', $t->ID, 'DESC' );
	$n_proj   = count( $projetos );
	$n_acervo = count( $acervo );
	$admin    = current_user_can( 'edit_posts' );

	// Texto completo: não repete se for igual ao resumo que já aparece na capa
	$texto_igual = trim( wp_strip_all_tags( $t->post_content ) ) === trim( wp_strip_all_tags( $t->post_excerpt ) );
	$tem_texto   = '' !== trim( $t->post_content ) && ! $texto_igual;

	// Ficha: dados rápidos do território
	$ficha = array();
	if ( athis_meta( $t->ID, 'localidade' ) ) {
		$ficha[] = array( 'Local', athis_meta( $t->ID, 'localidade' ), '' );
	}
	foreach ( array( 'destaque_1', 'destaque_2' ) as $chave ) {
		if ( athis_meta( $t->ID, $chave ) ) {
			$ficha[] = array( 'Destaque', athis_meta( $t->ID, $chave ), '' );
		}
	}
	if ( $n_proj ) {
		$ficha[] = array( 'Projetos', (string) $n_proj, '#projetos' );
	}
	if ( $n_acervo ) {
		$ficha[] = array( 'Acervo', (string) $n_acervo, '#acervo' );
	}
	?>

  <!-- APRESENTAÇÃO DO TERRITÓRIO -->
  <header class="terr-hero <?php echo esc_attr( $cor ); ?>">
    <div class="container terr-hero-grid">
      <div class="terr-hero-txt">
        <a class="terr-back" href="<?php echo esc_url( home_url( '/#territorios' ) ); ?>">← Atlas de Territórios</a>
        <?php if ( athis_meta( $t->ID, 'localidade' ) ) : ?>
          <div class="atlas-tag"><?php echo esc_html( athis_meta( $t->ID, 'localidade' ) ); ?></div>
        <?php endif; ?>
        <h1><?php echo esc_html( get_the_title( $t ) ); ?></h1>
        <?php if ( has_excerpt( $t ) ) : ?>
          <p class="terr-lead"><?php echo esc_html( get_the_excerpt( $t ) ); ?></p>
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
      <?php if ( $tem_texto ) : ?>
        <div class="post-layout">
          <article class="post-texto">
            <?php if ( athis_meta( $t->ID, 'titulo_texto' ) ) : ?>
              <h2 class="section-title"><?php echo esc_html( athis_meta( $t->ID, 'titulo_texto' ) ); ?></h2>
            <?php endif; ?>
            <?php if ( athis_meta( $t->ID, 'subtitulo_texto' ) ) : ?>
              <p class="post-subtitulo"><?php echo esc_html( athis_meta( $t->ID, 'subtitulo_texto' ) ); ?></p>
            <?php endif; ?>
            <div class="entry-content"><?php the_content(); ?></div>
          </article>
          <aside class="post-lateral" aria-label="Dados do território">
            <?php get_template_part( 'template-parts/ficha', null, array( 'ficha' => $ficha, 'lista' => true ) ); ?>
          </aside>
        </div>
      <?php else : ?>
        <?php get_template_part( 'template-parts/ficha', null, array( 'ficha' => $ficha ) ); ?>
      <?php endif; ?>
    </div>
  </section>

  <!-- PROJETOS DO TERRITÓRIO -->
  <section id="projetos" class="experiences">
    <div class="container">
      <span class="tag">Frentes e projetos</span>
      <h2 class="section-title">Projetos em <?php echo esc_html( get_the_title( $t ) ); ?></h2>

      <div class="exp-grid">
        <?php if ( $projetos ) : ?>
          <?php foreach ( $projetos as $p ) :
            get_template_part( 'template-parts/card', 'projeto', array(
              'post'      => $p,
              'terr'      => $t,
              'show_terr' => false,
            ) );
          endforeach; ?>
        <?php else : ?>
          <div class="empty-note">
            Ainda não há projetos cadastrados neste território.
            <?php if ( $admin ) : ?>
              Cadastre em <strong>Projetos &gt; Adicionar</strong>.
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php if ( $acervo || $admin ) : ?>
  <!-- ACERVO DO TERRITÓRIO -->
  <section id="acervo" class="library">
    <div class="container">
      <span class="tag">Hub de Documentos</span>
      <h2 class="section-title">Acervo de <?php echo esc_html( get_the_title( $t ) ); ?></h2>

      <div class="lib-grid">
        <?php if ( $acervo ) : ?>
          <?php foreach ( $acervo as $a ) :
            get_template_part( 'template-parts/card', 'acervo', array(
              'post'      => $a,
              'terr'      => $t,
              'show_terr' => false,
            ) );
          endforeach; ?>
        <?php else : ?>
          <div class="empty-note">Nenhum item no acervo deste território. Cadastre em <strong>Acervo &gt; Adicionar</strong>.</div>
        <?php endif; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

<?php
endwhile;

get_footer();
