<?php
/**
 * Página "Inscrições" (slug: inscricoes).
 * Fundo colorido e cartões brancos simples; cada cartão leva a um formulário do Google
 * (os links são colados em Configurações > Inscrições ATHIS).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$previa = athis_previa_ativa(); // dentro do painel (Textos das seções) todos os cards são desenhados e o painel liga/desliga na hora
$opcoes = $previa ? athis_inscricoes_opcoes() : athis_inscricoes_ativas(); // no site: só os cards ligados
?>

  <!-- APRESENTAÇÃO -->
  <header class="insc-hero">
    <div class="container">
      <a class="terr-back" href="<?php echo esc_url( home_url( '/' ) ); ?>">← Início</a>
      <span class="tag">Participe</span>
      <h1>Inscrições</h1>
      <p class="insc-lead"><?php echo esc_html( athis_texto( 'insc_lead' ) ); ?></p>
    </div>
    <div class="insc-casas" aria-hidden="true"><?php echo athis_casas_svg(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
    <div class="hero-telhado" aria-hidden="true"></div>
  </header>

  <!-- OPÇÕES -->
  <section class="insc-lista">
    <div class="container">
      <?php if ( $previa ) : ?>
        <p class="empty-note" data-athis-vis="insc_vazio"<?php echo athis_inscricoes_ativas() ? ' hidden' : ''; ?>>Nenhuma inscrição aberta no momento. Volte em breve.</p>
      <?php elseif ( ! $opcoes ) : ?>
        <p class="empty-note">Nenhuma inscrição aberta no momento. Volte em breve.</p>
      <?php endif; ?>
      <div class="insc-grid">
        <?php foreach ( $opcoes as $chave => $o ) :
          $url = athis_inscricao_url( $chave );
          ?>
          <article class="insc-card sobe <?php echo esc_attr( $o['cor'] ); ?>"<?php echo $previa ? ' data-athis-vis="insc_card_' . esc_attr( $chave ) . '"' . ( athis_inscricao_ativa( $chave ) ? '' : ' hidden' ) : ''; ?>>
            <span class="insc-icone" aria-hidden="true"></span>
            <h2><?php echo esc_html( $o['titulo'] ); ?></h2>
            <p><?php echo esc_html( $o['texto'] ); ?></p>
            <?php if ( $previa ) : // os dois botões existem; o painel mostra um ou o outro conforme o link digitado ?>
              <a class="insc-btn" href="#" data-athis-vis="insc_link_<?php echo esc_attr( $chave ); ?>"<?php echo $url ? '' : ' hidden'; ?>><?php echo esc_html( athis_texto( 'insc_' . $chave . '_btn' ) ); ?> →</a>
              <span class="insc-btn is-breve" data-athis-vis="insc_semlink_<?php echo esc_attr( $chave ); ?>"<?php echo $url ? ' hidden' : ''; ?>><?php echo esc_html( athis_texto( 'insc_' . $chave . '_btn_off' ) ); ?></span>
            <?php elseif ( $url ) : ?>
              <a class="insc-btn" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( athis_texto( 'insc_' . $chave . '_btn' ) ); ?> →<span class="sr-only"> (abre o formulário do Google em uma nova aba)</span></a>
            <?php else : ?>
              <span class="insc-btn is-breve"><?php echo esc_html( athis_texto( 'insc_' . $chave . '_btn_off' ) ); ?></span>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>

      <?php if ( current_user_can( 'manage_options' ) ) : ?>
        <p class="empty-note insc-aviso">Aviso para administradores: ligue ou desligue os cards e cole os links dos formulários em <a href="<?php echo esc_url( admin_url( 'admin.php?page=athis-secoes&secao=inscricoes' ) ); ?>">Seções do site &gt; Textos das seções &gt; Inscrições</a> (ou em <a href="<?php echo esc_url( admin_url( 'options-general.php?page=athis-inscricoes' ) ); ?>">Configurações &gt; Inscrições ATHIS</a>). Cards sem link aparecem como "Em breve".</p>
      <?php endif; ?>
    </div>
  </section>

<?php get_footer(); ?>
