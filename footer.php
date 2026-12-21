<?php
/**
 * Rodapé: fecha o <main> aberto no header.php e o HTML.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

</main>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <a class="footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-athis.png' ); ?>" width="900" height="295" alt="ATHIS UFSC - Residência em Arquitetura e Urbanismo" loading="lazy">
          </a>
          <p style="font-size:0.875rem; margin-bottom:12px; max-width:300px;"><?php echo esc_html( athis_texto( 'rod_desc' ) ); ?></p>
          <p style="font-size:0.875rem;">Contato: <?php echo esc_html( athis_texto( 'rod_email' ) ); ?><br><?php echo esc_html( athis_texto( 'rod_cidade' ) ); ?></p>
        </div>
        <?php
        // Colunas de links editáveis em Seções do site > Rodapé (link sem destino não aparece)
        foreach ( athis_rd_colunas() as $athis_i => $athis_col ) {
          echo athis_rd_coluna_html( $athis_col, $athis_i ); // phpcs:ignore WordPress.Security.EscapeOutput -- montado com esc_* em athis_rd_coluna_html()
        }
        ?>
      </div>

      <div class="footer-bottom">
        <p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> ATHIS UFSC. Todos os direitos reservados.</p>
        <div class="footer-partners">
          <span class="partner-ph">UFSC</span>
          <span class="partner-ph">PERIFERIA VIVA</span>
          <span class="partner-ph">MINISTÉRIO DAS CIDADES</span>
        </div>
      </div>
    </div>
  </footer>

<?php wp_footer(); ?>
</body>
</html>
