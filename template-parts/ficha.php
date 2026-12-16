<?php
/**
 * Ficha de dados de um território ou projeto (pares rótulo/valor).
 * Recebe: 'ficha' = lista de array( rótulo, valor, link ) e 'lista' = true para empilhar (barra lateral).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$ficha = isset( $args['ficha'] ) ? $args['ficha'] : array();
$lista = ! empty( $args['lista'] );
if ( ! $ficha ) {
	return;
}
?>
<dl class="post-ficha<?php echo $lista ? ' is-lista' : ''; ?>">
  <?php foreach ( $ficha as $f ) : ?>
    <div class="post-ficha-item">
      <dt><?php echo esc_html( $f[0] ); ?></dt>
      <dd><?php if ( $f[2] ) : ?><a href="<?php echo esc_url( $f[2] ); ?>"><?php echo esc_html( $f[1] ); ?></a><?php else : echo esc_html( $f[1] ); endif; ?></dd>
    </div>
  <?php endforeach; ?>
</dl>
