<?php
/**
 * Tela "Todos os conteúdos": a lista de tudo que foi cadastrado, organizada para crescer.
 *
 * - Abas por tipo (Comunidades, Projetos, Biblioteca e uma para cada seção com itens), cada uma com a contagem.
 * - Filtro por estado (No site, Aguardando revisão, Desativado), busca pelo título e paginação.
 * - Ações em cada linha (editar, ver, ativar/desativar, duplicar, remover) e volta para a mesma aba/filtro/página.
 * - Fica no menu "Novo conteúdo". A tela Novo conteúdo mostra só os 5 últimos e leva para cá.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const ATHIS_CT_PAGINA  = 'athis-conteudos';
const ATHIS_CT_POR_PAG = 15;

add_action( 'admin_menu', function () {
	// O 1º item do submenu repete a tela principal com um nome mais claro
	add_submenu_page( 'athis-novo', 'Novo conteúdo ATHIS', '&gt;&gt; Novo conteúdo', 'edit_posts', 'athis-novo', 'athis_form_tela' );
	add_submenu_page( 'athis-novo', 'Todos os conteúdos', '&gt;&gt; Todos os conteúdos', 'edit_posts', ATHIS_CT_PAGINA, 'athis_ct_tela' );
}, 20 );

function athis_ct_url( $args = array() ) {
	return add_query_arg( array_merge( array( 'page' => ATHIS_CT_PAGINA ), array_filter( $args, function ( $v ) {
		return '' !== $v && null !== $v && 0 !== $v;
	} ) ), admin_url( 'admin.php' ) );
}

/* As abas: chave => array( rótulo, tipos de conteúdo, id da seção (0 = qualquer) ) */
function athis_ct_abas() {
	$abas = array(
		''           => array( 'Todos', array_merge( array_keys( athis_form_tipos() ), array( 'athis_item' ) ), 0 ),
		'territorio' => array( 'Comunidades', array( 'territorio' ), 0 ),
		'projeto'    => array( 'Projetos', array( 'projeto' ), 0 ),
		'acervo'     => array( 'Biblioteca', array( 'acervo' ), 0 ),
	);
	foreach ( athis_sx_todas() as $s ) {
		if ( athis_sx_gera_itens( $s ) ) {
			$abas[ 'secao_' . $s['id'] ] = array( $s['titulo'], array( 'athis_item' ), (int) $s['id'] );
		}
	}
	return $abas;
}

function athis_ct_args( $aba, $estado, $busca, $pag, $por ) {
	$a = array(
		'post_type'      => $aba[1],
		'post_status'    => $estado ? array( $estado ) : array( 'publish', 'pending', 'draft' ),
		'posts_per_page' => $por,
		'paged'          => $pag,
		'orderby'        => 'modified',
		'order'          => 'DESC',
	);
	if ( $aba[2] ) {
		$a['meta_key']   = '_athis_secao_id';
		$a['meta_value'] = (int) $aba[2];
	}
	if ( '' !== $busca ) {
		$a['s'] = $busca;
	}
	return $a;
}

function athis_ct_contar( $aba, $estado = '', $busca = '' ) {
	$q = new WP_Query( array_merge( athis_ct_args( $aba, $estado, $busca, 1, 1 ), array( 'fields' => 'ids' ) ) );
	return (int) $q->found_posts;
}

/* Rótulo do tipo de um conteúdo */
function athis_ct_tipo_rotulo( $p ) {
	$t = athis_form_tipos();
	return isset( $t[ $p->post_type ] ) ? $t[ $p->post_type ]['nome'] : athis_ix_rotulo( $p );
}

/* Ações de uma linha. $volta = filtros atuais, para a ação devolver à mesma aba/página */
function athis_ct_acoes_html( $p, $volta ) {
	$ac = array();
	if ( current_user_can( 'edit_post', $p->ID ) ) {
		$ac[] = '<a href="' . esc_url( add_query_arg( array( 'page' => 'athis-novo', 'editar' => $p->ID ), admin_url( 'admin.php' ) ) ) . '"><strong>Editar</strong></a>';
	}
	if ( 'publish' === $p->post_status ) {
		$ac[] = '<a href="' . esc_url( get_permalink( $p ) ) . '" target="_blank" rel="noopener">Ver no site</a>';
		if ( current_user_can( 'publish_post', $p->ID ) ) {
			$ac[] = '<a href="' . esc_url( athis_form_url_acao( $p->ID, 'desativar', 0, $volta ) ) . '" onclick="return confirm(\'Desativar &quot;' . esc_js( esc_attr( $p->post_title ) ) . '&quot;? Ele sai do site, mas continua guardado e pode ser ativado de novo.\');">Desativar</a>';
		}
	} else {
		$ac[] = '<a href="' . esc_url( get_preview_post_link( $p ) ) . '" target="_blank" rel="noopener">Ver prévia</a>';
		if ( current_user_can( 'publish_post', $p->ID ) ) {
			$ac[] = '<a href="' . esc_url( athis_form_url_acao( $p->ID, 'publicar', 0, $volta ) ) . '"><strong>' . ( 'draft' === $p->post_status ? 'Ativar' : 'Publicar' ) . '</strong></a>';
		}
	}
	if ( current_user_can( 'edit_post', $p->ID ) ) {
		$ac[] = '<a href="' . esc_url( athis_form_url_acao( $p->ID, 'duplicar', 0, $volta ) ) . '">Duplicar</a>';
	}
	if ( current_user_can( 'delete_post', $p->ID ) ) {
		$ac[] = '<a class="athis-ct-rem" href="' . esc_url( athis_form_url_acao( $p->ID, 'remover', 0, $volta ) ) . '" onclick="return confirm(\'Remover &quot;' . esc_js( esc_attr( $p->post_title ) ) . '&quot;? Ele vai para a lixeira e pode ser restaurado por um administrador.\');">Remover</a>';
	}
	return implode( ' <span aria-hidden="true">·</span> ', $ac ); // phpcs:ignore WordPress.Security.EscapeOutput -- cada link montado com esc_*
}

function athis_ct_tela() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	athis_form_estilo(); // reaproveita as etiquetas de estado (No site, Desativado...)
	$abas   = athis_ct_abas();
	$tipo   = isset( $_GET['tipo'] ) ? sanitize_key( wp_unslash( $_GET['tipo'] ) ) : '';
	$tipo   = isset( $abas[ $tipo ] ) ? $tipo : '';
	$estado = isset( $_GET['estado'] ) ? sanitize_key( wp_unslash( $_GET['estado'] ) ) : '';
	$estado = in_array( $estado, array( 'publish', 'pending', 'draft' ), true ) ? $estado : '';
	$busca  = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	$pag    = max( 1, isset( $_GET['pag'] ) ? absint( $_GET['pag'] ) : 1 );
	$aba    = $abas[ $tipo ];

	$consulta = new WP_Query( athis_ct_args( $aba, $estado, $busca, $pag, ATHIS_CT_POR_PAG ) );
	$paginas  = max( 1, (int) $consulta->max_num_pages );
	if ( $pag > $paginas ) { // ex.: removeu o último item da última página
		$pag      = $paginas;
		$consulta = new WP_Query( athis_ct_args( $aba, $estado, $busca, $pag, ATHIS_CT_POR_PAG ) );
	}
	$volta = array( 'tipo' => $tipo, 'estado' => $estado, 's' => $busca, 'pag' => $pag );

	echo '<div class="wrap athis-ct"><h1 class="wp-heading-inline">Todos os conteúdos</h1> <a class="page-title-action" href="' . esc_url( admin_url( 'admin.php?page=athis-novo' ) ) . '">+ Novo conteúdo</a><hr class="wp-header-end">';
	echo '<style>.athis-ct .athis-ct-linhas{margin:4px 0 0;font-size:13px;color:#646970}.athis-ct .athis-ct-rem{color:#b32d2e}.athis-ct td.titulo strong{font-size:14px}.athis-ct .athis-ct-busca{float:right}.athis-ct .nav-tab-wrapper{margin-bottom:12px}.athis-ct .nav-tab small{font-weight:400;color:#646970}.athis-ct .nav-tab-active small{color:inherit}.athis-ct .subsubsub{margin:0 0 8px}.athis-ct .tablenav{margin:10px 0}.athis-ct td.acoes-linha{padding-top:2px}</style>';

	$msgs = array(
		'publicado'  => 'Conteúdo ativado. Já aparece no site.',
		'desativado' => 'Conteúdo desativado. Saiu do site, mas continua guardado e pode ser ativado de novo.',
		'removido'   => 'Conteúdo removido. Foi para a lixeira e pode ser restaurado por um administrador.',
	);
	$msg = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';
	if ( isset( $msgs[ $msg ] ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $msgs[ $msg ] ) . '</p></div>';
	}

	// Abas por tipo, com a contagem
	echo '<h2 class="nav-tab-wrapper">';
	foreach ( $abas as $chave => $a ) {
		printf(
			'<a class="nav-tab%s" href="%s">%s <small>(%d)</small></a>',
			$chave === $tipo ? ' nav-tab-active' : '',
			esc_url( athis_ct_url( array( 'tipo' => $chave ) ) ),
			esc_html( $a[0] ),
			athis_ct_contar( $a )
		);
	}
	echo '</h2>';

	// Estado e busca
	echo '<form method="get" class="athis-ct-busca"><input type="hidden" name="page" value="' . esc_attr( ATHIS_CT_PAGINA ) . '"><input type="hidden" name="tipo" value="' . esc_attr( $tipo ) . '"><input type="hidden" name="estado" value="' . esc_attr( $estado ) . '">';
	echo '<input type="search" name="s" value="' . esc_attr( $busca ) . '" placeholder="Buscar pelo título" aria-label="Buscar pelo título"> <button class="button">Buscar</button>';
	if ( '' !== $busca ) {
		echo ' <a href="' . esc_url( athis_ct_url( array( 'tipo' => $tipo, 'estado' => $estado ) ) ) . '">Limpar busca</a>';
	}
	echo '</form>';
	$estados = array( '' => 'Todos', 'publish' => 'No site', 'pending' => 'Aguardando revisão', 'draft' => 'Desativado' );
	$links   = array();
	foreach ( $estados as $chave => $nome ) {
		$links[] = sprintf(
			'<li><a href="%s"%s>%s <span class="count">(%d)</span></a>',
			esc_url( athis_ct_url( array( 'tipo' => $tipo, 'estado' => $chave, 's' => $busca ) ) ),
			$chave === $estado ? ' class="current" aria-current="page"' : '',
			esc_html( $nome ),
			athis_ct_contar( $aba, $chave, $busca )
		);
	}
	echo '<ul class="subsubsub">' . implode( ' | </li>', $links ) . '</li></ul><div style="clear:both"></div>';

	if ( ! $consulta->have_posts() ) {
		echo '<p class="athis-f-dica" style="margin:24px 0">' . ( '' !== $busca || $estado ? 'Nada encontrado com esse filtro.' : 'Nada cadastrado aqui ainda.' ) . ' <a href="' . esc_url( admin_url( 'admin.php?page=athis-novo' ) ) . '">Cadastrar um conteúdo</a>.</p></div>';
		return;
	}

	$todos = '' === $tipo; // na aba "Todos" mostra de que tipo é cada um
	echo '<table class="widefat striped"><thead><tr><th>Título</th>' . ( $todos ? '<th>Tipo</th>' : '' ) . '<th>Estado</th><th>Atualizado</th></tr></thead><tbody>';
	foreach ( $consulta->posts as $p ) {
		$rotulo = array( 'publish' => 'No site', 'pending' => 'Aguardando revisão', 'draft' => 'Desativado' );
		$per    = 'athis_item' === $p->post_type ? athis_meta( $p->ID, 'periodo' ) : '';
		echo '<tr><td class="titulo"><strong>' . esc_html( $p->post_title ) . '</strong>' . ( $per ? ' <em>(' . esc_html( $per ) . ')</em>' : '' ) . '<div class="athis-ct-linhas">' . athis_ct_acoes_html( $p, $volta ) . '</div></td>'; // phpcs:ignore WordPress.Security.EscapeOutput -- montado com esc_*
		if ( $todos ) {
			echo '<td>' . esc_html( athis_ct_tipo_rotulo( $p ) ) . '</td>';
		}
		echo '<td><span class="athis-f-estado ' . esc_attr( $p->post_status ) . '">' . esc_html( $rotulo[ $p->post_status ] ?? $p->post_status ) . '</span></td>';
		echo '<td>' . esc_html( get_the_modified_date( 'd/m/Y', $p ) ) . '</td></tr>';
	}
	echo '</tbody></table>';

	if ( $paginas > 1 ) {
		echo '<div class="tablenav"><div class="tablenav-pages">' . wp_kses_post( paginate_links( array(
			'base'      => add_query_arg( 'pag', '%#%', athis_ct_url( array( 'tipo' => $tipo, 'estado' => $estado, 's' => $busca ) ) ),
			'format'    => '',
			'current'   => $pag,
			'total'     => $paginas,
			'prev_text' => '‹ Anterior',
			'next_text' => 'Próxima ›',
		) ) ) . '</div></div>';
	}
	echo '<p class="description">' . (int) $consulta->found_posts . ' conteúdo(s) nesta visão · ' . (int) ATHIS_CT_POR_PAG . ' por página.</p></div>';
}

/* Resumo na tela Novo conteúdo: só os 5 últimos e o caminho para a lista completa */
function athis_ct_recentes() {
	$aba     = athis_ct_abas()[''];
	$total   = athis_ct_contar( $aba );
	$estados = array( 'publish' => 'No site', 'pending' => 'Aguardando revisão', 'draft' => 'Desativado' );
	echo '<h2 class="athis-f-h2" style="margin-top:2.5rem">Últimos cadastrados</h2>';
	$itens = get_posts( athis_ct_args( $aba, '', '', 1, 5 ) );
	if ( ! $itens ) {
		echo '<p class="athis-f-dica">Nada cadastrado ainda.</p>';
		return;
	}
	echo '<table class="widefat striped athis-f-lista"><thead><tr><th>Título</th><th>Tipo</th><th>Estado</th><th></th></tr></thead><tbody>';
	foreach ( $itens as $p ) {
		echo '<tr><td><strong>' . esc_html( $p->post_title ) . '</strong></td><td>' . esc_html( athis_ct_tipo_rotulo( $p ) ) . '</td>';
		echo '<td><span class="athis-f-estado ' . esc_attr( $p->post_status ) . '">' . esc_html( $estados[ $p->post_status ] ?? $p->post_status ) . '</span></td><td>';
		if ( current_user_can( 'edit_post', $p->ID ) ) {
			echo '<a class="button button-small" href="' . esc_url( add_query_arg( array( 'page' => 'athis-novo', 'editar' => $p->ID ), admin_url( 'admin.php' ) ) ) . '">Editar</a>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<p><a class="button button-primary" href="' . esc_url( athis_ct_url() ) . '">Ver todos os conteúdos (' . (int) $total . ') →</a></p>';
}
