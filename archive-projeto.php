<?php
/**
 * Página "Todos os nossos projetos" (/projetos/): todos os projetos, mais recentes primeiro,
 * com filtro por comunidade (?comunidade=slug) e paginação.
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
$terr_por_id = array();
foreach ( $territorios as $t ) {
	$terr_por_id[ $t->ID ] = $t;
}
$atual = isset( $_GET['comunidade'] ) ? sanitize_title( wp_unslash( $_GET['comunidade'] ) ) : '';
$base  = get_post_type_archive_link( 'projeto' );
?>

  <header class="insc-hero proj-hero">
    <div class="container">
      <a class="terr-back" href="<?php echo esc_url( home_url( '/#experiencias' ) ); ?>">← Início</a>
      <span class="tag"><?php echo esc_html( athis_texto( 'vit_tag' ) ); ?></span>
      <h1>Todos os nossos projetos</h1>
      <p class="insc-lead"><?php echo esc_html( athis_texto( 'vit_sub' ) ); ?></p>
    </div>
    <div class="insc-casas" aria-hidden="true"><?php echo athis_casas_svg(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
    <div class="hero-telhado" aria-hidden="true"></div>
  </header>

  <section class="experiences proj-lista">
    <div class="container">
      <?php if ( $territorios ) : ?>
        <nav class="filter-bar" aria-label="Filtrar por comunidade">
          <a class="filter-btn<?php echo $atual ? '' : ' active'; ?>" href="<?php echo esc_url( $base ); ?>">Todas as comunidades</a>
          <?php foreach ( $territorios as $t ) : ?>
            <a class="filter-btn <?php echo esc_attr( athis_cor_classe( $t ) ); ?><?php echo $atual === $t->post_name ? ' active' : ''; ?>" data-filter="<?php echo esc_attr( $t->post_name ); ?>" href="<?php echo esc_url( add_query_arg( 'comunidade', $t->post_name, $base ) ); ?>"><?php echo esc_html( get_the_title( $t ) ); ?></a>
          <?php endforeach; ?>
        </nav>
      <?php endif; ?>

      <?php if ( have_posts() ) : ?>
        <div class="exp-grid">
          <?php while ( have_posts() ) : the_post();
            get_template_part( 'template-parts/card', 'projeto', array(
              'post' => get_post(),
              'terr' => $terr_por_id[ (int) athis_meta( get_the_ID(), 'territorio_id' ) ] ?? null,
            ) );
          endwhile; ?>
        </div>
        <?php
        $links = paginate_links( array( 'type' => 'array', 'prev_text' => '←', 'next_text' => '→' ) );
        if ( $links ) :
          ?>
          <nav class="proj-paginas" aria-label="Páginas de projetos"><?php echo wp_kses_post( implode( '', $links ) ); ?></nav>
        <?php endif; ?>
      <?php else : ?>
        <p class="empty-note proj-vazio">Nenhum projeto encontrado<?php echo $atual ? ' nesta comunidade' : ''; ?>.</p>
      <?php endif; ?>
    </div>
  </section>

<?php
get_footer();
