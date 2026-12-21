<?php
/**
 * Itens de seção: conteúdo que pertence a uma "seção extra" (Seções do site > Criar seções).
 *
 * - Um único tipo de conteúdo (athis_item) serve a todas as seções. A ligação é o campo
 *   _athis_secao_id, o mesmo padrão que o projeto usa para a comunidade (territorio_id).
 * - Só as seções de formato "Cards com página própria" e "Lista de documentos" têm itens.
 * - Cada seção ganha uma página pública (/s/nome-da-secao/) e cada item, a sua (/conteudo/nome/).
 * - Cadastro pelo formulário "Novo conteúdo" (mesmos passos, publicação e lixeira dos outros tipos).
 * - Seção desativada: a seção e todos os itens dela saem do site (404), sem apagar nada.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------
 * Tipo de conteúdo e endereços
 * ---------------------------------------------------------------- */
add_action( 'init', function () {
	register_post_type( 'athis_item', array(
		'labels'              => array( 'name' => 'Itens de seção', 'singular_name' => 'Item de seção' ),
		'public'              => true,
		'publicly_queryable'  => true,
		'show_ui'             => false, // o cadastro é pelo formulário "Novo conteúdo"
		'show_in_rest'        => false,
		'exclude_from_search' => true,
		'has_archive'         => false,
		'rewrite'             => array( 'slug' => 'conteudo' ),
		'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
	) );
	// Página pública de uma seção: /s/nome-da-secao/
	add_rewrite_rule( '^s/([^/]+)/?$', 'index.php?athis_secao_pg=$matches[1]', 'top' );
} );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'athis_secao_pg';
	return $vars;
} );

/* Seção (dados) da página pública que está sendo vista; null se não existe */
function athis_ix_secao_da_pagina() {
	$slug = get_query_var( 'athis_secao_pg' );
	if ( ! $slug ) {
		return null;
	}
	$posts = get_posts( array( 'post_type' => 'athis_secao', 'name' => sanitize_title( $slug ), 'post_status' => 'publish', 'posts_per_page' => 1 ) );
	if ( ! $posts ) {
		return null;
	}
	$d = athis_sx_dados( $posts[0] );
	return athis_sx_gera_itens( $d ) ? $d : null;
}

/* Seção inativa (ou que não gera itens) some do site para visitantes; quem edita ainda a vê */
function athis_ix_visivel( $d ) {
	return $d && ( '1' === $d['ativo'] || current_user_can( 'edit_posts' ) );
}

add_action( 'template_redirect', function () {
	global $wp_query;
	if ( get_query_var( 'athis_secao_pg' ) ) {
		$d = athis_ix_secao_da_pagina();
		if ( ! athis_ix_visivel( $d ) ) {
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
		}
	} elseif ( is_singular( 'athis_item' ) ) {
		$d = athis_ix_secao_do_item( get_queried_object_id() );
		if ( ! athis_ix_visivel( $d ) ) {
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
		}
	}
} );

add_filter( 'template_include', function ( $modelo ) {
	if ( get_query_var( 'athis_secao_pg' ) && ! is_404() ) {
		return get_template_directory() . '/template-secao.php';
	}
	return $modelo;
} );

add_filter( 'document_title_parts', function ( $partes ) {
	if ( get_query_var( 'athis_secao_pg' ) && ! is_404() ) {
		$d = athis_ix_secao_da_pagina();
		if ( $d ) {
			$partes['title'] = $d['titulo'];
		}
	}
	return $partes;
} );

/* ------------------------------------------------------------------
 * Leitura
 * ---------------------------------------------------------------- */

/* Dados da seção a que o item pertence; null se a ligação se perdeu */
function athis_ix_secao_do_item( $item_id ) {
	$sid = absint( athis_meta( $item_id, 'secao_id' ) );
	$p   = $sid ? get_post( $sid ) : null;
	if ( ! $p || 'athis_secao' !== $p->post_type ) {
		return null;
	}
	return athis_sx_dados( $p );
}

/* Itens de uma seção (publicados, do mais novo para o mais antigo) */
function athis_ix_itens( $secao_id, $limite = -1 ) {
	return get_posts( array(
		'post_type'      => 'athis_item',
		'post_status'    => 'publish',
		'posts_per_page' => $limite,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'meta_key'       => '_athis_secao_id',
		'meta_value'     => (int) $secao_id,
	) );
}

/* Quantos itens a seção tem, em qualquer estado (menos lixeira). Serve para impedir remover seção com conteúdo */
function athis_ix_contar( $secao_id ) {
	return count( get_posts( array(
		'post_type'      => 'athis_item',
		'post_status'    => array( 'publish', 'pending', 'draft', 'private' ),
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_key'       => '_athis_secao_id',
		'meta_value'     => (int) $secao_id,
	) ) );
}

/* ------------------------------------------------------------------
 * Desenho: cards, lista de documentos e a seção inteira
 * ---------------------------------------------------------------- */

/* Endereço de abertura de um item: documento abre o arquivo; card abre a página do item */
function athis_ix_destino( $item, $d ) {
	if ( 'documentos' === $d['formato'] ) {
		$arq = athis_pdf_url( $item->ID );
		if ( $arq ) {
			return array( $arq, 'Baixar PDF' );
		}
		$link = athis_meta( $item->ID, 'link_externo' );
		if ( $link ) {
			return array( $link, 'Abrir link' );
		}
		return array( '', '' );
	}
	return array( get_permalink( $item ), athis_meta( $item->ID, 'texto_link', 'Ver mais' ) );
}

/* Etiqueta "2026" / "Maio" ao lado do título (vazia se o campo não foi preenchido) */
function athis_ix_periodo_html( $item ) {
	$p = ! empty( $item->ID ) ? athis_meta( $item->ID, 'periodo' ) : ( $item->periodo ?? '' );
	return $p ? ' <span class="item-periodo">' . esc_html( $p ) . '</span>' : '';
}

/* Um item. $exemplo = item de mentira para a prévia do painel */
function athis_ix_card_html( $item, $d, $previa = false ) {
	$sobe = $previa ? '' : ' sobe';
	if ( 'documentos' === $d['formato'] ) {
		list( $url, $rotulo ) = $previa ? array( '#', 'Baixar PDF' ) : athis_ix_destino( $item, $d );
		$acao = $url
			? '<a class="item-doc-btn" href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $rotulo ) . ' →</a>'
			: '<span class="item-doc-btn is-off">Arquivo indisponível</span>';
		return '<li class="item-doc' . $sobe . '"><div class="item-doc-txt"><h3>' . esc_html( get_the_title( $item ) ) . athis_ix_periodo_html( $item ) . '</h3><p>' . esc_html( get_the_excerpt( $item ) ) . '</p></div>' . $acao . '</li>';
	}
	$img = $previa ? '' : athis_imagem_url( $item->ID, 'large' );
	list( $url, $rotulo ) = $previa ? array( '#', 'Ver mais' ) : athis_ix_destino( $item, $d );
	return '<div class="exp-slot' . $sobe . '"><a class="exp-card ' . esc_attr( $d['cor'] ) . '" href="' . esc_url( $url ) . '"><div class="exp-img' . ( $img ? '' : ' no-img' ) . '"' . athis_bg_style( $img ) . '></div><div class="exp-content"><h3 class="exp-title">' . esc_html( get_the_title( $item ) ) . '</h3>' . athis_ix_periodo_html( $item ) . '<p class="exp-desc">' . esc_html( get_the_excerpt( $item ) ) . '</p><span class="exp-link">' . esc_html( $rotulo ) . ' →</span></div></a></div>';
}

/* Grade ou lista com vários itens */
function athis_ix_lista_html( $itens, $d, $previa = false ) {
	$html = '';
	foreach ( $itens as $item ) {
		$html .= athis_ix_card_html( $item, $d, $previa );
	}
	return ( 'documentos' === $d['formato'] ) ? '<ul class="item-docs">' . $html . '</ul>' : '<div class="exp-grid">' . $html . '</div>';
}

/* Itens de mentira para a prévia do painel (a seção ainda não tem itens ou nem foi salva) */
function athis_ix_exemplos( $qtd = 3 ) {
	$lista = array();
	$nomes = array( 'Primeiro', 'Segundo', 'Terceiro', 'Quarto', 'Quinto', 'Sexto', 'Sétimo', 'Oitavo', 'Nono', 'Décimo', 'Décimo primeiro', 'Décimo segundo' );
	foreach ( array_slice( $nomes, 0, max( 1, min( 12, (int) $qtd ) ) ) as $i => $n ) {
		$t = $n . ' item de exemplo';
		$lista[] = (object) array( 'ID' => 0, 'post_title' => $t, 'post_excerpt' => 'Um resumo curto do que o item apresenta.', 'post_content' => '' );
	}
	return $lista;
}

/* Bloco da página inicial para seções com itens (chamado por athis_sx_html) */
function athis_ix_secao_html( $d, $previa, $fundo, $faixa, $etiqueta, $texto, $sobe, $id_html, $titulo ) {
	if ( $previa ) {
		// Prévia do painel: o item que está sendo digitado vem primeiro, depois os já cadastrados; sem nenhum, mostra exemplos
		$reais = ! empty( $d['itens_id'] ) ? athis_ix_itens( $d['itens_id'] ) : array();
		$novo  = ! empty( $d['previa_item'] ) ? array( $d['previa_item'] ) : array();
		$itens = array_slice( array_merge( $novo, $reais ), 0, max( 1, (int) $d['qtd'] ) );
		if ( ! $itens ) {
			$itens = athis_ix_exemplos( $d['qtd'] ); // exatamente a quantidade escolhida
		}
		$total = count( $itens );
	} else {
		$total = $d['id'] ? count( athis_ix_itens( $d['id'] ) ) : 0;
		$itens = $d['id'] ? athis_ix_itens( $d['id'], max( 1, (int) $d['qtd'] ) ) : array();
		if ( ! $itens ) {
			return ''; // seção sem itens publicados não aparece (evita um bloco vazio no site)
		}
	}
	$mais = '';
	if ( $d['id'] && $total > count( $itens ) ) {
		$mais = '<p class="secao-todos"><a class="btn secao-btn" href="' . esc_url( athis_sx_link( $d ) ) . '">' . esc_html( $d['botao'] ? $d['botao'] : 'Ver todos' ) . ' (' . (int) $total . ')</a></p>';
	}
	return '<section class="secao-extra secao-itens secao-' . esc_attr( str_replace( '_', '-', $d['formato'] ) ) . ' fundo-' . esc_attr( $fundo ) . ' ' . esc_attr( $d['cor'] ) . '" id="' . esc_attr( $id_html ) . '" aria-labelledby="' . esc_attr( $id_html ) . '-t">' . $faixa . '<div class="container"><div class="secao-cab' . $sobe . '">' . $etiqueta . '<h2 class="section-title" id="' . esc_attr( $id_html ) . '-t">' . esc_html( $titulo ) . '</h2>' . $texto . '</div>' . athis_ix_lista_html( $itens, $d, $previa ) . $mais . '</div></section>'; // phpcs:ignore WordPress.Security.EscapeOutput -- montado com esc_*
}

/* ------------------------------------------------------------------
 * Painel: integração com "Novo conteúdo"
 * ---------------------------------------------------------------- */

/* Contexto do formulário de item: nova (?secao=ID) ou edição (?editar=ID de um item). null se não for item */
function athis_ix_contexto() {
	$editar = isset( $_GET['editar'] ) ? absint( $_GET['editar'] ) : 0;
	if ( $editar ) {
		$item = get_post( $editar );
		if ( $item && 'athis_item' === $item->post_type && in_array( $item->post_status, array( 'publish', 'pending', 'draft', 'private' ), true ) && current_user_can( 'edit_post', $editar ) ) {
			$s = athis_ix_secao_do_item( $editar );
			if ( $s ) {
				return array( 'secao' => $s, 'item' => $item );
			}
		}
		return null;
	}
	$sid = isset( $_GET['secao'] ) ? absint( $_GET['secao'] ) : 0;
	if ( $sid ) {
		$p = get_post( $sid );
		if ( $p && 'athis_secao' === $p->post_type ) {
			$d = athis_sx_dados( $p );
			if ( athis_sx_gera_itens( $d ) ) {
				return array( 'secao' => $d, 'item' => null );
			}
		}
	}
	return null;
}

/* Cartões extras na escolha do que cadastrar: um para cada seção ativa que gera itens */
function athis_ix_cartoes( $base ) {
	$cores = array( 'cor-azul' => '#0096FF', 'cor-amarelo' => '#F5C800', 'cor-verde' => '#00D200', 'cor-vermelho' => '#FF0000' );
	foreach ( athis_sx_ativas() as $d ) {
		if ( ! athis_sx_gera_itens( $d ) ) {
			continue;
		}
		printf(
			'<a class="athis-f-tipo" href="%s" style="--c:%s"><span class="athis-f-icone"></span><strong>Item: %s</strong><em>%s</em><span class="athis-f-seguir">Começar →</span></a>',
			esc_url( add_query_arg( 'secao', $d['id'], $base ) ),
			esc_attr( $cores[ $d['cor'] ] ?? '#0096FF' ),
			esc_html( $d['titulo'] ),
			esc_html( 'documentos' === $d['formato'] ? 'Um documento ou link para a lista desta seção.' : 'Um card com página própria dentro desta seção.' )
		);
	}
}

/* Nome do "tipo" de um item, para a lista de conteúdos cadastrados */
function athis_ix_rotulo( $item ) {
	$s = athis_ix_secao_do_item( $item->ID );
	return 'Item: ' . ( $s ? $s['titulo'] : 'seção removida' );
}

/* Formulário de item */
function athis_ix_formulario( $s, $item = null ) {
	$base   = admin_url( 'admin.php?page=athis-novo' );
	$docs   = 'documentos' === $s['formato'];
	$cores  = array( 'cor-azul' => '#0096FF', 'cor-amarelo' => '#F5C800', 'cor-verde' => '#00D200', 'cor-vermelho' => '#FF0000' );
	$meta   = function ( $chave ) use ( $item ) {
		return $item ? (string) athis_meta( $item->ID, $chave ) : '';
	};
	$foto_atual = ( $item && ! $docs ) ? athis_imagem_url( $item->ID, 'large' ) : '';
	$texto_atual = '';
	if ( $item && ! $docs ) {
		$texto_atual = trim( wp_strip_all_tags( str_ireplace( array( '</p>', '<br>', '<br />', '<br/>' ), "\n", $item->post_content ) ) );
		$texto_atual = trim( preg_replace( '/\R{3,}/', "\n\n", $texto_atual ) );
	}

	echo '<p><a href="' . esc_url( $base ) . '">' . ( $item ? '← Voltar à lista' : '← Escolher outro tipo' ) . '</a></p>';
	echo '<div class="athis-f-colunas">';
	echo '<form class="athis-f-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" enctype="multipart/form-data">';
	echo '<input type="hidden" name="action" value="athis_ix_salvar"><input type="hidden" name="athis_secao_id" value="' . (int) $s['id'] . '">';
	if ( $item ) {
		echo '<input type="hidden" name="athis_id" value="' . (int) $item->ID . '">';
	}
	wp_nonce_field( 'athis_ix' );
	echo '<h2 class="athis-f-h2">' . ( $item ? 'Editar item' : 'Novo item' ) . ' em: ' . esc_html( $s['titulo'] ) . '</h2>';
	if ( $item ) {
		echo '<div class="athis-f-aviso ' . ( 'publish' === $item->post_status ? 'ok' : 'erro' ) . '" style="margin-bottom:18px">' . ( 'publish' === $item->post_status ? 'Este item já está no site. As mudanças aparecem assim que você salvar.' : ( 'draft' === $item->post_status ? 'Este item está desativado (fora do site). Ative-o na lista de conteúdos quando quiser.' : 'Este item ainda não está no site (aguarda revisão).' ) ) . '</div>';
	}
	if ( $s['id'] && '1' !== $s['ativo'] ) {
		echo '<div class="athis-f-aviso erro" style="margin-bottom:18px">A seção "' . esc_html( $s['titulo'] ) . '" está desativada. Os itens só aparecem no site quando ela for ativada.</div>';
	}

	athis_form_campo_inicio( 'athis_titulo', $docs ? 'Qual é o título do documento?' : 'Qual é o título do item?', $docs ? 'Ex.: Relatório anual 2025' : 'Ex.: Oficina de maquetes', true );
	echo '<input type="text" id="athis_titulo" name="athis_titulo" maxlength="80" data-max="80" data-prev="titulo" required value="' . esc_attr( $item ? $item->post_title : '' ) . '">';
	athis_form_campo_fim();

	athis_form_campo_inicio( 'athis_periodo', 'Edição ou período (opcional)', 'Para conteúdo que se repete: "2026", "Maio" ou "3ª edição". Aparece pequeno junto ao título.', false );
	echo '<input type="text" id="athis_periodo" name="athis_periodo" maxlength="30" data-max="30" placeholder="Ex.: 2026" value="' . esc_attr( $meta( 'periodo' ) ) . '">';
	athis_form_campo_fim();

	athis_form_campo_inicio( 'athis_resumo', 'Escreva um resumo curto', 'Aparece no card. Uma ou duas frases bastam.', true );
	echo '<textarea id="athis_resumo" name="athis_resumo" rows="3" maxlength="220" data-max="220" data-prev="resumo" required>' . esc_textarea( $item ? $item->post_excerpt : '' ) . '</textarea>';
	athis_form_campo_fim();

	if ( $docs ) {
		$pdf_id = absint( $meta( 'arquivo_id' ) );
		athis_form_campo_inicio( 'athis_pdf', 'Arquivo em PDF (opcional)', 'Só PDF, até ' . (int) ATHIS_LIMITE_PDF_MB . ' MB. Se preferir, use o link abaixo.', false );
		if ( $item && $pdf_id && 'application/pdf' === get_post_mime_type( $pdf_id ) ) {
			echo '<p class="athis-f-dica"><strong>PDF atual:</strong> ' . esc_html( wp_basename( get_attached_file( $pdf_id ) ) ) . ' &nbsp; <label><input type="checkbox" name="athis_pdf_remover" value="1"> Remover o PDF atual</label></p>';
		}
		echo '<input type="file" id="athis_pdf" name="athis_pdf" accept="application/pdf">';
		athis_form_campo_fim();
		athis_form_campo_inicio( 'athis_link_externo', 'Link externo (opcional)', 'Para um documento que está em outro site (começa com https://). O PDF, se houver, tem prioridade.', false );
		echo '<input type="text" id="athis_link_externo" name="athis_link_externo" maxlength="300" placeholder="https://..." value="' . esc_attr( $meta( 'link_externo' ) ) . '">';
		athis_form_campo_fim();
	} else {
		athis_form_campo_inicio( 'athis_texto_link', 'O que o link do card deve dizer? (opcional)', 'Em branco, o card diz "Ver mais".', false );
		echo '<input type="text" id="athis_texto_link" name="athis_texto_link" maxlength="40" data-max="40" value="' . esc_attr( $meta( 'texto_link' ) ) . '">';
		athis_form_campo_fim();

		athis_form_campo_inicio( 'athis_foto', 'Foto de capa (opcional)', 'JPG, PNG ou WebP, até ' . ATHIS_FORM_FOTO_MB . ' MB. Foto na horizontal fica melhor.', false );
		if ( $foto_atual ) {
			echo '<div class="athis-f-fotoatual"><img src="' . esc_url( $foto_atual ) . '" alt="" width="160"><label><input type="checkbox" name="athis_foto_remover" value="1"> Remover a foto atual</label></div>';
		}
		echo '<input type="file" id="athis_foto" name="athis_foto" accept="image/jpeg,image/png,image/webp">';
		athis_form_campo_fim();

		athis_form_campo_inicio( 'athis_texto_completo', 'Texto completo (opcional)', 'Aparece na página própria do item. Aperte Enter para começar um novo parágrafo.', false );
		echo '<textarea id="athis_texto_completo" name="athis_texto_completo" rows="6">' . esc_textarea( $texto_atual ) . '</textarea>';
		athis_form_campo_fim();
	}

	echo '<div class="athis-f-envio">';
	if ( $item && 'publish' === $item->post_status ) {
		echo '<p class="athis-f-dica">Como já está no site, as alterações aparecem assim que você salvar.</p>';
	} elseif ( current_user_can( 'publish_posts' ) ) {
		echo '<label class="athis-f-check"><input type="checkbox" name="athis_publicar" value="1"> ' . ( $item ? ( 'draft' === $item->post_status ? 'Ativar no site ao salvar' : 'Publicar ao salvar' ) : 'Publicar agora' ) . ( ( $item && 'draft' === $item->post_status ) ? ' (se desmarcado, continua desativado)' : ' (se desmarcado, fica aguardando revisão)' ) . '</label>';
	} else {
		echo '<p class="athis-f-dica">Ao enviar, o item fica aguardando revisão da coordenação. Ele só aparece no site depois de publicado.</p>';
	}
	echo '<button type="submit" class="button button-primary button-hero">' . ( $item ? 'Salvar alterações' : 'Enviar' ) . '</button>';
	echo '</div></form>';

	printf(
		'<aside class="athis-f-previa" aria-label="Prévia do card" style="--c:%s"><h3>Prévia do card</h3><div class="athis-f-card"><div class="athis-f-card-img" id="prev-img"%s></div><div class="athis-f-card-corpo"><span class="athis-f-chip" id="prev-status">%s</span><strong id="prev-titulo">Título do item</strong><p id="prev-resumo">O resumo aparece aqui conforme você escreve.</p></div></div><p class="athis-f-dica">Aproximação do card na seção "%s".</p></aside>',
		esc_attr( $cores[ $s['cor'] ] ?? '#0096FF' ),
		$foto_atual ? ' style="background-image:url(' . esc_url( $foto_atual ) . ')"' : '',
		esc_html( $s['titulo'] ),
		esc_html( $s['titulo'] )
	);
	echo '</div>';
	athis_form_script();
}

/* ------------------------------------------------------------------
 * Salvar item
 * ---------------------------------------------------------------- */
add_action( 'admin_post_athis_ix_salvar', function () {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( 'Sem permissão.', 403 );
	}
	check_admin_referer( 'athis_ix' );
	athis_ix_processar( absint( $_POST['athis_secao_id'] ?? 0 ), null );
} );

/* Cria ou atualiza um item a partir de $_POST/$_FILES (campos athis_*). Termina com redirecionamento.
 * $inline = null quando vem do formulário de Novo conteúdo; ou array( 'volta' => url do erro, 'ok' => url do sucesso )
 * quando vem da tela da própria seção (Criar seções), que só cria itens novos. Nonce e permissão: quem chama já checou. */
function athis_ix_processar( $sid, $inline ) {
	$sp  = $sid ? get_post( $sid ) : null;
	if ( ! $sp || 'athis_secao' !== $sp->post_type ) {
		wp_die( 'Seção inválida.', 400 );
	}
	$s = athis_sx_dados( $sp );
	if ( ! athis_sx_gera_itens( $s ) ) {
		wp_die( 'Esta seção não tem itens.', 400 );
	}
	$existente = null;
	$editar_id = $inline ? 0 : absint( $_POST['athis_id'] ?? 0 );
	if ( $editar_id ) {
		$existente = get_post( $editar_id );
		if ( ! $existente || 'athis_item' !== $existente->post_type || (int) athis_meta( $editar_id, 'secao_id' ) !== $sid || ! current_user_can( 'edit_post', $editar_id ) ) {
			wp_die( 'Sem permissão.', 403 );
		}
	}
	$volta  = $inline ? $inline['volta'] : ( $existente
		? add_query_arg( array( 'page' => 'athis-novo', 'editar' => $editar_id ), admin_url( 'admin.php' ) )
		: add_query_arg( array( 'page' => 'athis-novo', 'secao' => $sid ), admin_url( 'admin.php' ) ) );
	$falha  = function ( $mensagem ) use ( $volta ) {
		set_transient( 'athis_form_erro_' . get_current_user_id(), $mensagem, 120 );
		wp_safe_redirect( $volta );
		exit;
	};
	$docs   = 'documentos' === $s['formato'];

	$titulo = mb_substr( sanitize_text_field( wp_unslash( $_POST['athis_titulo'] ?? '' ) ), 0, 80 );
	$resumo = mb_substr( sanitize_textarea_field( wp_unslash( $_POST['athis_resumo'] ?? '' ) ), 0, 220 );
	if ( '' === $titulo ) {
		$falha( 'Faltou o título. Preencha o primeiro campo e envie de novo.' );
	}
	if ( '' === $resumo ) {
		$falha( 'Faltou o resumo curto. Preencha e envie de novo.' );
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	// PDF (documentos): mantém o atual, a menos que peça para remover ou envie outro
	$pdf_id = $existente ? absint( athis_meta( $existente->ID, 'arquivo_id' ) ) : 0;
	if ( $docs ) {
		if ( ! empty( $_POST['athis_pdf_remover'] ) ) {
			$pdf_id = 0;
		}
		if ( ! empty( $_FILES['athis_pdf']['name'] ) ) {
			$arq = $_FILES['athis_pdf'];
			$ext = wp_check_filetype( $arq['name'] );
			if ( 'application/pdf' !== $ext['type'] ) {
				$falha( 'O arquivo precisa ser um PDF.' );
			}
			if ( $arq['size'] > ATHIS_LIMITE_PDF_MB * 1024 * 1024 ) {
				$falha( 'O PDF passa de ' . ATHIS_LIMITE_PDF_MB . ' MB. Use um arquivo menor.' );
			}
			$novo = media_handle_upload( 'athis_pdf', 0 );
			if ( is_wp_error( $novo ) ) {
				$falha( 'Não foi possível enviar o PDF. Tente novamente.' );
			}
			$pdf_id = (int) $novo;
		}
	}

	$status = ( ! empty( $_POST['athis_publicar'] ) && current_user_can( 'publish_posts' ) ) ? 'publish' : 'pending';
	$dados  = array(
		'post_type'    => 'athis_item',
		'post_status'  => $status,
		'post_title'   => $titulo,
		'post_excerpt' => $resumo,
	);
	if ( ! $docs ) {
		$texto  = sanitize_textarea_field( wp_unslash( $_POST['athis_texto_completo'] ?? '' ) );
		$linhas = array_filter( array_map( 'trim', preg_split( '/\R+/', $texto ) ) ); // cada Enter vira um parágrafo
		$dados['post_content'] = $linhas ? wp_kses_post( wpautop( implode( "\n\n", $linhas ) ) ) : '';
	}
	if ( $existente ) {
		$dados['ID'] = $existente->ID;
		unset( $dados['post_type'] );
		if ( 'publish' !== $status || 'publish' === $existente->post_status ) {
			unset( $dados['post_status'] ); // o estado só muda se estava em revisão e a pessoa escolheu publicar
		}
		$id = wp_update_post( wp_slash( $dados ), true );
	} else {
		$id = wp_insert_post( wp_slash( $dados ), true );
	}
	if ( is_wp_error( $id ) ) {
		$falha( 'Não foi possível salvar. Tente novamente.' );
	}

	update_post_meta( $id, '_athis_secao_id', $sid );
	$per = mb_substr( sanitize_text_field( wp_unslash( $_POST['athis_periodo'] ?? '' ) ), 0, 30 );
	if ( '' !== $per ) {
		update_post_meta( $id, '_athis_periodo', $per );
	} else {
		delete_post_meta( $id, '_athis_periodo' );
	}
	if ( $docs ) {
		if ( $pdf_id ) {
			update_post_meta( $id, '_athis_arquivo_id', $pdf_id );
		} else {
			delete_post_meta( $id, '_athis_arquivo_id' );
		}
		$link = esc_url_raw( trim( wp_unslash( $_POST['athis_link_externo'] ?? '' ) ), array( 'http', 'https' ) );
		if ( $link ) {
			update_post_meta( $id, '_athis_link_externo', $link );
		} else {
			delete_post_meta( $id, '_athis_link_externo' );
		}
	} else {
		$tl = mb_substr( sanitize_text_field( wp_unslash( $_POST['athis_texto_link'] ?? '' ) ), 0, 40 );
		if ( '' !== $tl ) {
			update_post_meta( $id, '_athis_texto_link', $tl );
		} else {
			delete_post_meta( $id, '_athis_texto_link' );
		}
		if ( ! empty( $_FILES['athis_foto']['name'] ) ) {
			$arq = $_FILES['athis_foto'];
			$ext = wp_check_filetype( $arq['name'] );
			if ( in_array( $ext['type'], array( 'image/jpeg', 'image/png', 'image/webp' ), true ) && $arq['size'] <= ATHIS_FORM_FOTO_MB * 1024 * 1024 ) {
				$foto_id = media_handle_upload( 'athis_foto', $id );
				if ( ! is_wp_error( $foto_id ) ) {
					set_post_thumbnail( $id, $foto_id );
				}
			} else {
				set_transient( 'athis_form_erro_' . get_current_user_id(), 'O item foi salvo, mas a foto não foi aceita (use JPG, PNG ou WebP de até ' . ATHIS_FORM_FOTO_MB . ' MB).', 120 );
			}
		} elseif ( $existente && ! empty( $_POST['athis_foto_remover'] ) ) {
			delete_post_thumbnail( $id );
		}
	}

	if ( $inline ) {
		wp_safe_redirect( $inline['ok'] );
		exit;
	}
	wp_safe_redirect( add_query_arg( $existente ? array( 'page' => 'athis-novo', 'salvo' => $id ) : array( 'page' => 'athis-novo', 'feito' => $id ), admin_url( 'admin.php' ) ) );
	exit;
}
