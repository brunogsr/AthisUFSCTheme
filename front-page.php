<?php
/**
 * Página inicial.
 * Seções fixas: Hero, "O que é ATHIS", Expansão.
 * Seções dinâmicas (vêm dos tipos de conteúdo): Atlas, Ecossistema, Projetos, Acervo.
 *
 * Estrutura visual: a página é um fundo contínuo e as seções são "casas empilhadas" (blocos de cor
 * desencontrados, com telhados inclinados). Algumas casas do logo atravessam as divisas
 * (athis_casa_peca) e os elementos com a classe "sobe" aparecem ao rolar (assets/js/construcao.js).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$territorios = get_posts( array(
	'post_type'      => 'territorio',
	'posts_per_page' => -1,
	'orderby'        => 'date',
	'order'          => 'ASC',
) );

$projetos = get_posts( array(
	'post_type'      => 'projeto',
	'posts_per_page' => -1,
	'orderby'        => 'date',
	'order'          => 'ASC',
) );

$acervo = get_posts( array(
	'post_type'      => 'acervo',
	'posts_per_page' => -1,
	'orderby'        => 'date',
	'order'          => 'DESC',
) );

// Vitrine da Home: só os mais recentes (os demais ficam em "Todos os nossos projetos")
$vitrine = array_slice( array_reverse( $projetos ), 0, ATHIS_VITRINE_MAXIMO );

// Mapa id => território, para achar nome e slug a partir do ID guardado no campo
$terr_por_id = array();
foreach ( $territorios as $t ) {
	$terr_por_id[ $t->ID ] = $t;
}

$demo_url = admin_url( 'tools.php?page=athis-demo' );
?>

  <!-- HERO -->
  <header class="hero">
    <!-- Fundo: ilustração "Capa Site" (moradores caminhando), espelhada, à esquerda. Decorativa; o escurecimento sob o texto o mantém legível e o lado direito é azul sólido (onde ficam as casas). -->
    <img class="hero-bg" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/capa-inicio.jpg' ); ?>" width="1800" height="1058" alt="" fetchpriority="high">
    <div class="container">
      <div class="hero-content">
        <div class="hero-tag"><?php echo esc_html( athis_texto( 'hero_tag' ) ); ?></div>
        <h1><span class="linha"><?php echo esc_html( athis_texto( 'hero_l1' ) ); ?></span><br><?php echo esc_html( athis_texto( 'hero_l2a' ) ); ?> <span><?php echo esc_html( athis_texto( 'hero_l2b' ) ); ?></span></h1>
        <p><?php echo athis_texto_html( 'hero_texto' ); ?></p>
        <div class="hero-btns">
          <a href="#territorios" class="btn btn-primary"><?php echo esc_html( athis_texto( 'hero_btn1' ) ); ?></a>
          <a href="#sobre" class="btn btn-outline"><?php echo esc_html( athis_texto( 'hero_btn2' ) ); ?></a>
        </div>
      </div>
      <div class="hero-art"><?php echo athis_casas_svg(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
    </div>
    <!-- Telhado: o fundo claro "morde" o canto inferior do hero; uma casa do logo desce e pisa no bloco seguinte -->
    <div class="hero-telhado" aria-hidden="true"></div>
    <?php echo athis_casa_peca( 5, 'a1' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
  </header>

  <!-- CONCEITO: bloco amarelo recuado à direita; cada card é uma casa de formato diferente, com janela vazada -->
  <section id="sobre" class="bloco conceito">
    <div class="conceito-grid">
      <div class="conceito-txt sobe">
        <span class="tag"><?php echo esc_html( athis_texto( 'con_tag' ) ); ?></span>
        <h2 class="section-title"><?php echo esc_html( athis_texto( 'con_titulo' ) ); ?></h2>
        <p class="section-sub"><?php echo esc_html( athis_texto( 'con_sub' ) ); ?></p>
      </div>

      <div class="about-grid">
        <div class="about-card k1 vaza sobe">
          <h3><?php echo esc_html( athis_texto( 'k1_titulo' ) ); ?></h3>
          <p><?php echo esc_html( athis_texto( 'k1_texto' ) ); ?></p>
        </div>
        <div class="about-card k2 vaza sobe">
          <span class="about-marca" aria-hidden="true"></span>
          <h3><?php echo esc_html( athis_texto( 'k2_titulo' ) ); ?></h3>
          <p><?php echo esc_html( athis_texto( 'k2_texto' ) ); ?></p>
        </div>
        <div class="about-card k3 vaza sobe">
          <h3><?php echo esc_html( athis_texto( 'k3_titulo' ) ); ?></h3>
          <p><?php echo esc_html( athis_texto( 'k3_texto' ) ); ?></p>
        </div>
      </div>
    </div>
  </section>

  <!-- ATLAS DE TERRITÓRIOS (vem do tipo "Território"): cada território é uma casa no chão; o formato depende da cor -->
  <section id="territorios" class="atlas">
    <?php echo athis_casa_peca( 3, 'a2' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    <div class="container">
      <div class="sobe">
        <span class="tag tag-blue"><?php echo esc_html( athis_texto( 'atlas_tag' ) ); ?></span>
        <h2 class="section-title"><?php echo esc_html( athis_texto( 'atlas_titulo' ) ); ?></h2>
        <p class="section-sub"><?php echo esc_html( athis_texto( 'atlas_sub' ) ); ?></p>
      </div>

      <div class="atlas-grid">
        <?php if ( $territorios ) : ?>
          <?php foreach ( $territorios as $t ) :
            $img   = athis_imagem_url( $t->ID, 'large' );
            $cor   = athis_cor_classe( $t );
            $botao = athis_meta( $t->ID, 'texto_botao', 'Conhecer a comunidade' );
            ?>
            <div class="casa-w sobe">
              <article class="atlas-card vaza <?php echo esc_attr( $cor ); ?>">
                <div class="atlas-img<?php echo $img ? '' : ' no-img'; ?>"<?php echo athis_bg_style( $img ); // phpcs:ignore WordPress.Security.EscapeOutput ?>></div>
                <div class="atlas-content">
                  <div class="atlas-tag"><?php echo esc_html( athis_meta( $t->ID, 'localidade' ) ); ?></div>
                  <h3><?php echo esc_html( get_the_title( $t ) ); ?></h3>
                  <p><?php echo esc_html( get_the_excerpt( $t ) ); ?></p>
                  <div class="atlas-meta">
                    <?php foreach ( array( 'destaque_1', 'destaque_2' ) as $chave ) :
                      $texto = athis_meta( $t->ID, $chave );
                      if ( $texto ) : ?>
                        <span><?php echo esc_html( $texto ); ?></span>
                      <?php endif;
                    endforeach; ?>
                  </div>
                </div>
              </article>
              <!-- O botão fica fora da casa (que é recortada) e cai exatamente no vão da "porta" -->
              <a class="porta-cta" href="<?php echo esc_url( get_permalink( $t ) ); ?>"><span class="porta-txt"><?php echo esc_html( $botao ); ?></span><span class="porta-seta" aria-hidden="true">→</span></a>
            </div>
          <?php endforeach; ?>
        <?php elseif ( current_user_can( 'manage_options' ) ) : ?>
          <div class="empty-note">Nenhuma comunidade cadastrada ainda. Cadastre em <strong>Comunidades &gt; Adicionar</strong> ou carregue exemplos em <a href="<?php echo esc_url( $demo_url ); ?>">Ferramentas &gt; Dados de exemplo ATHIS</a>.</div>
        <?php endif; ?>

      </div>
    </div>
  </section>

  <!-- MAPA DE ATUAÇÃO: árvore em colunas. A Residência no topo, uma linha para cada comunidade e, abaixo dela, os projetos ligados por ramais -->
  <section class="eco">
    <div class="container">
      <div class="eco-cab sobe">
        <h2 class="section-title"><?php echo esc_html( athis_texto( 'eco_titulo' ) ); ?></h2>
        <p class="section-sub"><?php echo esc_html( athis_texto( 'eco_sub' ) ); ?></p>
        <p class="eco-legenda"><?php echo esc_html( athis_texto( 'eco_legenda' ) ); ?></p>
        <?php if ( $territorios ) :
          $n_com  = count( $territorios );
          $n_proj = 0;
          foreach ( $projetos as $p ) {
            if ( in_array( (int) athis_meta( $p->ID, 'territorio_id' ), wp_list_pluck( $territorios, 'ID' ), true ) ) {
              $n_proj++;
            }
          }
          ?>
          <p class="eco-resumo"><?php echo esc_html( $n_com . ( 1 === $n_com ? ' comunidade' : ' comunidades' ) . ' · ' . $n_proj . ( 1 === $n_proj ? ' projeto' : ' projetos' ) ); ?></p>
        <?php endif; ?>
      </div>

      <?php if ( $territorios ) : ?>
      <div class="arvore-wrap">
        <div class="arvore">
          <div class="arv-raiz"><?php echo esc_html( athis_texto( 'eco_raiz' ) ); ?></div>
          <div class="arv-cols">
            <?php foreach ( $territorios as $t ) :
              $meus = array();
              foreach ( $projetos as $p ) {
                if ( (int) athis_meta( $p->ID, 'territorio_id' ) === $t->ID ) {
                  $meus[] = $p;
                }
              }
              $cidade = athis_meta( $t->ID, 'localidade' );
              ?>
              <div class="arv-col sobe <?php echo esc_attr( athis_cor_classe( $t ) ); ?>">
                <div class="arv-com">
                  <h3><a href="<?php echo esc_url( get_permalink( $t ) ); ?>"><?php echo esc_html( get_the_title( $t ) ); ?></a></h3>
                  <?php if ( $cidade ) : ?><small><?php echo esc_html( $cidade ); ?></small><?php endif; ?>
                  <small class="arv-qtd"><?php echo esc_html( count( $meus ) . ( 1 === count( $meus ) ? ' projeto' : ' projetos' ) ); ?></small>
                </div>
                <?php if ( $meus ) : ?>
                  <ul class="arv-projs">
                    <?php foreach ( $meus as $p ) : ?>
                      <li><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a><span><?php echo esc_html( athis_meta( $p->ID, 'status' ) ); ?></span></li>
                    <?php endforeach; ?>
                  </ul>
                <?php else : ?>
                  <p class="eco-vazio">Nenhum projeto ainda.</p>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <?php athis_sx_exibir( 'mapa' ); // seções extras criadas no painel ?>

  <!-- VITRINE DE EXPERIÊNCIAS (vem do tipo "Projeto"): cards de alturas diferentes, apoiados no chão -->
  <section id="experiencias" class="experiences">
    <div class="container">
      <div class="sobe">
        <span class="tag"><?php echo esc_html( athis_texto( 'vit_tag' ) ); ?></span>
        <h2 class="section-title"><?php echo esc_html( athis_texto( 'vit_titulo' ) ); ?></h2>
        <p class="section-sub"><?php echo esc_html( athis_texto( 'vit_sub' ) ); ?></p>
      </div>

      <div class="filter-bar" id="exp-filters">
        <button class="filter-btn active" data-filter="all">Todas as comunidades</button>
        <?php foreach ( $territorios as $t ) : ?>
          <button class="filter-btn <?php echo esc_attr( athis_cor_classe( $t ) ); ?>" data-filter="<?php echo esc_attr( $t->post_name ); ?>"><?php echo esc_html( get_the_title( $t ) ); ?></button>
        <?php endforeach; ?>
      </div>

      <div class="exp-carrossel">
      <button type="button" class="exp-seta exp-seta-ant" id="exp-ant" aria-label="Projetos anteriores" hidden><svg viewBox="0 0 24 48" width="22" height="44" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="17,14 7,24 17,34"/></svg></button>
      <button type="button" class="exp-seta exp-seta-prox" id="exp-prox" aria-label="Próximos projetos" hidden><svg viewBox="0 0 24 48" width="22" height="44" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="7,14 17,24 7,34"/></svg></button>
      <div class="exp-grid" id="exp-grid">
        <?php if ( $vitrine ) : ?>
          <?php foreach ( $vitrine as $i => $p ) :
            get_template_part( 'template-parts/card', 'projeto', array(
              'post'   => $p,
              'terr'   => $terr_por_id[ (int) athis_meta( $p->ID, 'territorio_id' ) ] ?? null,
              'classe' => $i >= ATHIS_VITRINE_POR_PAGINA ? 'fora' : '', // as próximas "páginas" do carrossel começam escondidas
            ) );
          endforeach; ?>
        <?php elseif ( current_user_can( 'manage_options' ) ) : ?>
          <div class="empty-note">Nenhum projeto cadastrado ainda. Use <strong>Projetos &gt; Adicionar</strong>.</div>
        <?php endif; ?>
      </div>
      </div>

      <?php if ( $vitrine ) : ?>
        <div class="exp-nav" id="exp-nav" data-por-pagina="<?php echo (int) ATHIS_VITRINE_POR_PAGINA; ?>">
          <span class="exp-pag" id="exp-pag" aria-live="polite" hidden></span>
          <a class="btn btn-ghost" href="<?php echo esc_url( get_post_type_archive_link( 'projeto' ) ); ?>">Todos os nossos projetos →</a>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <?php athis_sx_exibir( 'projetos' ); // seções extras criadas no painel ?>

  <!-- BIBLIOTECA (vem do tipo "Acervo"): bloco escuro recuado à esquerda, com telhado inclinado -->
  <section id="conhecimento" class="bloco library">
    <?php echo athis_casas_telhado(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    <div class="container">
      <div class="sobe">
        <span class="tag"><?php echo esc_html( athis_texto( 'lib_tag' ) ); ?></span>
        <h2 class="section-title"><?php echo esc_html( athis_texto( 'lib_titulo' ) ); ?></h2>
        <p class="section-sub"><?php echo esc_html( athis_texto( 'lib_sub' ) ); ?></p>
      </div>

      <div class="filter-bar" id="lib-filters">
        <button class="filter-btn lib-filter-btn active" data-filter="all">Todos</button>
        <?php foreach ( $territorios as $t ) : ?>
          <button class="filter-btn lib-filter-btn <?php echo esc_attr( athis_cor_classe( $t ) ); ?>" data-filter="<?php echo esc_attr( $t->post_name ); ?>"><?php echo esc_html( get_the_title( $t ) ); ?></button>
        <?php endforeach; ?>
      </div>

      <div class="lib-grid" id="lib-grid">
        <?php if ( $acervo ) : ?>
          <?php foreach ( $acervo as $a ) :
            get_template_part( 'template-parts/card', 'acervo', array(
              'post' => $a,
              'terr' => $terr_por_id[ (int) athis_meta( $a->ID, 'territorio_id' ) ] ?? null,
            ) );
          endforeach; ?>
        <?php elseif ( current_user_can( 'manage_options' ) ) : ?>
          <div class="empty-note">Nenhum documento na biblioteca ainda. Use <strong>Biblioteca &gt; Adicionar</strong>.</div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php athis_sx_exibir( 'biblioteca' ); // seções extras criadas no painel ?>

<?php get_footer(); ?>
