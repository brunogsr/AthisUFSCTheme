<?php
/**
 * Formulário guiado "Novo conteúdo ATHIS" (painel do WordPress).
 *
 * Objetivo: quem não conhece WordPress consegue cadastrar um território, um projeto ou um
 * documento respondendo perguntas simples, sem ver a tela padrão do editor.
 *
 * - Cria o conteúdo nos mesmos tipos de sempre (territorio, projeto, acervo).
 * - Os campos próprios (_athis_*) são validados pelo save_post que já existe em functions.php:
 *   este formulário apenas envia os campos com os mesmos nomes (athis_*) e o nonce 'athis_salvar'.
 * - Quem não pode publicar envia como "pendente" (aguarda revisão). Quem pode, vê a opção "Publicar agora".
 * - Lista os últimos conteúdos, com "Publicar" (revisão) e "Remover" (vai para a lixeira, não apaga).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ATHIS_FORM_FOTO_MB', 5 );

/* Os três tipos que o formulário cria */
function athis_form_tipos() {
	return array(
		'territorio' => array(
			'nome'     => 'Comunidade',
			'descricao' => 'Uma comunidade onde a UFSC atua. Ganha um card em Comunidades atendidas e uma casa no Mapa de atuação.',
			'cor'      => '#0096FF',
			'foto'     => true,
			'texto'    => true,
			'titulo'   => array( 'Qual é o nome da comunidade?', 'Ex.: Comunidade Frei Damião' ),
		),
		'projeto'    => array(
			'nome'     => 'Projeto',
			'descricao' => 'Uma ação dentro de uma comunidade. Aparece em Projetos e ações e vira uma janela na casa da comunidade no Mapa de atuação.',
			'cor'      => '#F5C800',
			'foto'     => true,
			'texto'    => true,
			'titulo'   => array( 'Qual é o nome do projeto?', 'Ex.: Escola Comunitária Frei Damião' ),
		),
		'acervo'     => array(
			'nome'     => 'Documento',
			'descricao' => 'Um relatório, TCC, cartilha ou outro material. Aparece na Biblioteca.',
			'cor'      => '#00D200',
			'foto'     => false,
			'texto'    => false,
			'titulo'   => array( 'Qual é o título do documento?', 'Ex.: Guia de Saneamento Ecológico Básico' ),
		),
	);
}

/* Perguntas em linguagem simples para os campos de athis_campos() (o que não está aqui usa o rótulo padrão) */
function athis_form_perguntas() {
	return array(
		'localidade'    => array( 'Em que cidade fica?', 'Ex.: Palhoça / SC' ),
		'destaque_1'    => array( 'Um número ou fato de destaque', 'Ex.: 12 mil habitantes' ),
		'destaque_2'    => array( 'Outro destaque (opcional)', 'Ex.: 75 hectares' ),
		'texto_botao'   => array( 'O que o botão do card deve dizer? (opcional)', 'É o botão do card da comunidade em Comunidades atendidas, na página inicial. Se deixar em branco, o botão diz "Conhecer a comunidade".' ),
		'visual'        => array( 'Qual a cor da casa desta comunidade?', 'Deixe em "Automática" e o site escolhe a próxima cor do logo.' ),
		'subtitulo_texto' => array( 'Subtítulo abaixo do título (opcional)', 'Frase curta logo abaixo do título do texto, só na página da comunidade. Ex.: Palhoça, Santa Catarina. Em branco, não aparece.' ),
		'titulo_texto'  => array( 'Título acima do texto (opcional)', 'Aparece só na página da comunidade, como título do texto completo. Não muda o card. Ex.: Sobre a comunidade. Em branco, a página fica sem título.' ),
		'territorio_id' => array( 'A qual comunidade pertence?', 'Escolha na lista. Se a comunidade ainda não existe, cadastre-a primeiro.' ),
		'status'        => array( 'Em que fase está?', 'Escolha a fase atual do projeto.' ),
		'texto_link'    => array( 'O que o link do card deve dizer?', 'É o link no fim do card do projeto, em Projetos e ações (aparece na prévia do card). Ex.: Ver projeto completo.' ),
		'projeto_id'    => array( 'Está ligado a algum projeto? (opcional)', 'Se escolher, o documento também aparece na página do projeto.' ),
		'tipo'          => array( 'Que tipo de documento é?', '' ),
		'ano'           => array( 'Em que ano foi feito?', 'Ex.: 2025' ),
		'autoria'       => array( 'Quem escreveu?', 'Ex.: Maria Silva' ),
		'orientacao'    => array( 'Quem orientou? (opcional)', 'Ex.: Prof. Dr. João Pedro' ),
		'arquivo_id'    => array( 'Arquivo em PDF', '' ),
	);
}

/* ---------------- Menu ---------------- */
add_action( 'admin_menu', function () {
	add_menu_page( 'Novo conteúdo ATHIS', 'Novo conteúdo', 'edit_posts', 'athis-novo', 'athis_form_tela', 'dashicons-plus-alt', 3 );
} );

/* ---------------- Tela ---------------- */
function athis_form_tela() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	$tipos = athis_form_tipos();
	$tipo  = isset( $_GET['tipo'] ) ? sanitize_key( wp_unslash( $_GET['tipo'] ) ) : '';
	$tipo  = isset( $tipos[ $tipo ] ) ? $tipo : '';
	$feito = isset( $_GET['feito'] ) ? absint( $_GET['feito'] ) : 0;
	$msg   = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';
	$salvo = isset( $_GET['salvo'] ) ? absint( $_GET['salvo'] ) : 0;
	$base  = admin_url( 'admin.php?page=athis-novo' );

	// Edição: o mesmo formulário, já preenchido
	$editando = null;
	$editar   = isset( $_GET['editar'] ) ? absint( $_GET['editar'] ) : 0;
	if ( $editar ) {
		$alvo = get_post( $editar );
		if ( $alvo && isset( $tipos[ $alvo->post_type ] ) && in_array( $alvo->post_status, array( 'publish', 'pending', 'draft', 'private' ), true ) && current_user_can( 'edit_post', $editar ) ) {
			$editando = $alvo;
			$tipo     = $alvo->post_type;
		}
	}

	$ix = athis_ix_contexto(); // formulário de item de seção (Criar seções), se for o caso

	athis_form_estilo();
	echo '<div class="wrap athis-f">';
	echo '<h1>Novo conteúdo ATHIS</h1>';

	// Instrução fixa no código: não é editável pelas Seções do site
	$intro = 'Aqui você cadastra conteúdo novo do site sem precisar saber de WordPress. Escolha o que quer cadastrar, responda às perguntas e envie. Se tiver dúvida, deixe o campo opcional em branco. O conteúdo só aparece no site depois de revisado e publicado.';
	echo '<div class="athis-f-intro">' . nl2br( esc_html( $intro ) ) . '</div>';

	// Passos (na edição não há passos: a pessoa já escolheu o que editar)
	if ( ! $editando && ! ( $ix && $ix['item'] ) ) {
		$passo = $feito ? 3 : ( ( $tipo || $ix ) ? 2 : 1 );
		echo '<ol class="athis-f-passos">';
		foreach ( array( 1 => 'Escolha o que cadastrar', 2 => 'Preencha', 3 => 'Pronto' ) as $n => $rotulo ) {
			printf( '<li class="%s"><span>%d</span> %s</li>', $n === $passo ? 'is-ativo' : ( $n < $passo ? 'is-feito' : '' ), $n, esc_html( $rotulo ) );
		}
		echo '</ol>';
	}

	if ( 'publicado' === $msg ) {
		echo '<div class="athis-f-aviso ok">Conteúdo ativado. Já aparece no site.</div>';
	} elseif ( 'desativado' === $msg ) {
		echo '<div class="athis-f-aviso ok">Conteúdo desativado. Saiu do site, mas continua guardado e pode ser ativado de novo na lista abaixo.</div>';
	} elseif ( 'duplicado' === $msg ) {
		echo '<div class="athis-f-aviso ok">Cópia criada e <strong>desativada</strong> (ainda não aparece no site). Ajuste o que precisar e, quando quiser, clique em "Ativar" na lista de conteúdos.</div>';
	} elseif ( $salvo && get_post( $salvo ) ) {
		$ps = get_post( $salvo );
		echo '<div class="athis-f-aviso ok">Alterações salvas em "' . esc_html( $ps->post_title ) . '".' . ( 'publish' === $ps->post_status ? ' <a href="' . esc_url( get_permalink( $ps ) ) . '" target="_blank" rel="noopener">Ver no site</a>' : ( 'draft' === $ps->post_status ? ' Está desativado: clique em "Ativar" na lista para ir ao site.' : ' Ainda aguarda revisão para ir ao site.' ) ) . '</div>';
	} elseif ( 'removido' === $msg ) {
		echo '<div class="athis-f-aviso ok">Conteúdo removido do site. Ele foi para a lixeira e pode ser restaurado por um administrador.</div>';
	}

	$erro = get_transient( 'athis_form_erro_' . get_current_user_id() );
	if ( $erro ) {
		delete_transient( 'athis_form_erro_' . get_current_user_id() );
		echo '<div class="athis-f-aviso erro">' . esc_html( $erro ) . '</div>';
	}

	if ( $feito && get_post( $feito ) && ! $editando ) {
		athis_form_sucesso( $feito );
	} elseif ( $ix ) {
		athis_ix_formulario( $ix['secao'], $ix['item'] );
	} elseif ( $tipo ) {
		athis_form_formulario( $tipo, $editando );
	} else {
		echo '<h2 class="athis-f-h2">O que você quer cadastrar?</h2><div class="athis-f-tipos">';
		foreach ( $tipos as $chave => $t ) {
			printf(
				'<a class="athis-f-tipo" href="%s" style="--c:%s"><span class="athis-f-icone"></span><strong>%s</strong><em>%s</em><span class="athis-f-seguir">Começar →</span></a>',
				esc_url( add_query_arg( 'tipo', $chave, $base ) ),
				esc_attr( $t['cor'] ),
				esc_html( $t['nome'] ),
				esc_html( $t['descricao'] )
			);
		}
		athis_ix_cartoes( $base ); // um cartão para cada seção extra que tem itens
		echo '</div>';
	}

	athis_form_lista();
	echo '</div>';
}

/* Passo 3: confirmação */
function athis_form_sucesso( $id ) {
	$p      = get_post( $id );
	$tipos  = athis_form_tipos();
	$nome   = isset( $tipos[ $p->post_type ] ) ? $tipos[ $p->post_type ]['nome'] : ( 'athis_item' === $p->post_type ? 'Item' : 'Conteúdo' );
	$base   = admin_url( 'admin.php?page=athis-novo' );
	echo '<div class="athis-f-sucesso">';
	if ( 'publish' === $p->post_status ) {
		echo '<h2>Publicado!</h2><p><strong>' . esc_html( $p->post_title ) . '</strong> já está no ar.</p>';
		echo '<p><a class="button button-primary" href="' . esc_url( get_permalink( $id ) ) . '" target="_blank" rel="noopener">Ver no site</a> ';
	} else {
		echo '<h2>Enviado para revisão</h2><p><strong>' . esc_html( $p->post_title ) . '</strong> foi salvo e ainda <strong>não está no site</strong>. Quando a coordenação revisar e publicar, ele aparece.</p>';
		echo '<p><a class="button" href="' . esc_url( get_preview_post_link( $id ) ) . '" target="_blank" rel="noopener">Ver como vai ficar</a> ';
	}
	echo '<a class="button button-primary" href="' . esc_url( $base ) . '">Cadastrar outro (' . esc_html( $nome ) . ' ou outro tipo)</a></p>';
	echo '</div>';
}

/* Passo 2: formulário do tipo escolhido */
function athis_form_formulario( $tipo, $editando = null ) {
	$tipos     = athis_form_tipos();
	$t         = $tipos[ $tipo ];
	$campos    = athis_campos();
	$perguntas = athis_form_perguntas();
	$base      = admin_url( 'admin.php?page=athis-novo' );

	echo '<p><a href="' . esc_url( $base ) . '">' . ( $editando ? '← Voltar à lista' : '← Escolher outro tipo' ) . '</a></p>';

	// Valores atuais (edição) e foto atual
	$meta_atual = function ( $chave ) use ( $editando ) {
		return $editando ? (string) athis_meta( $editando->ID, $chave ) : '';
	};
	$foto_atual = ( $editando && $t['foto'] ) ? athis_imagem_url( $editando->ID, 'large' ) : '';
	$texto_atual = '';
	$formatado   = false;
	if ( $editando && $t['texto'] ) {
		$texto_atual = trim( wp_strip_all_tags( str_ireplace( array( '</p>', '<br>', '<br />', '<br/>' ), "\n", $editando->post_content ) ) );
		$texto_atual = trim( preg_replace( '/\R{3,}/', "\n\n", $texto_atual ) );
		$formatado   = (bool) preg_match( '/<(h[1-6]|ul|ol|li|img|blockquote|figure|table)\b/i', $editando->post_content );
	}
	echo '<div class="athis-f-colunas">';
	echo '<form class="athis-f-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" enctype="multipart/form-data">';
	echo '<input type="hidden" name="action" value="athis_novo_conteudo">';
	echo '<input type="hidden" name="athis_form_tipo" value="' . esc_attr( $tipo ) . '">';
	if ( $editando ) {
		echo '<input type="hidden" name="athis_id" value="' . (int) $editando->ID . '">';
	}
	wp_nonce_field( 'athis_novo' );
	wp_nonce_field( 'athis_salvar', 'athis_nonce' ); // usado pela validação dos campos em functions.php

	echo '<h2 class="athis-f-h2">' . ( $editando ? 'Editar ' : 'Novo ' ) . esc_html( mb_strtolower( $t['nome'] ) ) . '</h2>';
	if ( $editando ) {
		echo '<div class="athis-f-aviso ' . ( 'publish' === $editando->post_status ? 'ok' : 'erro' ) . '" style="margin-bottom:18px">' . ( 'publish' === $editando->post_status ? 'Este conteúdo já está no site. As mudanças aparecem assim que você salvar.' : ( 'draft' === $editando->post_status ? 'Este conteúdo está desativado (fora do site). Ative-o na lista de conteúdos quando quiser.' : 'Este conteúdo ainda não está no site (aguarda revisão).' ) ) . '</div>';
		if ( $formatado ) {
			echo '<div class="athis-f-aviso erro" style="margin-bottom:18px">Este texto tem formatação especial (títulos, listas ou imagens) feita no editor do WordPress. Ao salvar por aqui, ela será simplificada em parágrafos.</div>';
		}
	}

	// Título
	athis_form_campo_inicio( 'athis_titulo', $t['titulo'][0], $t['titulo'][1], true );
	echo '<input type="text" id="athis_titulo" name="athis_titulo" maxlength="80" data-max="80" data-prev="titulo" required value="' . esc_attr( $editando ? $editando->post_title : '' ) . '">';
	athis_form_campo_fim();

	// Resumo
	athis_form_campo_inicio( 'athis_resumo', 'Escreva um resumo curto', 'Aparece no card do site. Uma ou duas frases bastam.', true );
	echo '<textarea id="athis_resumo" name="athis_resumo" rows="3" maxlength="220" data-max="220" data-prev="resumo" required>' . esc_textarea( $editando ? $editando->post_excerpt : '' ) . '</textarea>';
	athis_form_campo_fim();

	// Campos próprios do tipo
	foreach ( $campos[ $tipo ]['campos'] as $chave => $c ) {
		$perg  = $perguntas[ $chave ] ?? array( $c['label'], $c['help'] ?? '' );
		$nome  = 'athis_' . $chave;
		$obrig = in_array( $chave, array( 'territorio_id', 'status', 'tipo' ), true );
		$atual = $meta_atual( $chave );
		athis_form_campo_inicio( $nome, $perg[0], $perg[1], $obrig );

		switch ( $c['type'] ) {
			case 'select':
				echo '<select id="' . esc_attr( $nome ) . '" name="' . esc_attr( $nome ) . '"' . ( 'status' === $chave ? ' data-prev="status"' : '' ) . '>';
				foreach ( $c['options'] as $val => $rotulo ) {
					printf( '<option value="%s"%s>%s</option>', esc_attr( $val ), selected( $atual, (string) $val, false ), esc_html( $rotulo ) );
				}
				echo '</select>';
				break;
			case 'territorio':
				echo '<select id="' . esc_attr( $nome ) . '" name="' . esc_attr( $nome ) . '" required><option value="">— escolha na lista —</option>';
				foreach ( athis_lista_territorios() as $tr ) {
					printf( '<option value="%d"%s>%s</option>', $tr->ID, selected( (int) $atual, $tr->ID, false ), esc_html( $tr->post_title ) );
				}
				echo '</select>';
				break;
			case 'projeto':
				echo '<select id="' . esc_attr( $nome ) . '" name="' . esc_attr( $nome ) . '"><option value="">— nenhum —</option>';
				foreach ( athis_lista_projetos() as $pj ) {
					printf( '<option value="%d"%s>%s</option>', $pj->ID, selected( (int) $atual, $pj->ID, false ), esc_html( $pj->post_title ) );
				}
				echo '</select>';
				break;
			case 'number':
				printf( '<input type="number" id="%1$s" name="%1$s" min="%2$d" max="%3$d" value="%4$s" style="width:8rem">', esc_attr( $nome ), (int) $c['min'], (int) $c['max'], esc_attr( $atual ) );
				break;
			case 'pdf':
				$pdf_id = absint( $atual );
				if ( $editando && $pdf_id && 'application/pdf' === get_post_mime_type( $pdf_id ) ) {
					echo '<p class="athis-f-dica"><strong>PDF atual:</strong> ' . esc_html( wp_basename( get_attached_file( $pdf_id ) ) ) . ' &nbsp; <label><input type="checkbox" name="athis_pdf_remover" value="1"> Remover o PDF atual</label></p>';
				}
				echo '<input type="file" id="athis_pdf" name="athis_pdf" accept="application/pdf">';
				echo '<p class="athis-f-dica">Só PDF, até ' . (int) ATHIS_LIMITE_PDF_MB . ' MB. Sem arquivo, o card mostra "PDF indisponível".</p>';
				break;
			default:
				printf( '<input type="text" id="%1$s" name="%1$s" maxlength="%2$d" data-max="%2$d" value="%3$s">', esc_attr( $nome ), (int) ( $c['maxlength'] ?? 80 ), esc_attr( $atual ) );
		}
		athis_form_campo_fim();
	}

	// Foto
	if ( $t['foto'] ) {
		athis_form_campo_inicio( 'athis_foto', 'Foto de capa (opcional)', 'JPG, PNG ou WebP, até ' . ATHIS_FORM_FOTO_MB . ' MB. Foto na horizontal fica melhor.', false );
		if ( $foto_atual ) {
			echo '<div class="athis-f-fotoatual"><img src="' . esc_url( $foto_atual ) . '" alt="" width="160"><label><input type="checkbox" name="athis_foto_remover" id="athis_foto_remover" value="1" data-foto="' . esc_url( $foto_atual ) . '"> Remover a foto atual</label><span class="athis-f-dica">Foto atual. Para trocar, escolha outro arquivo abaixo.</span></div>';
		}
		echo '<input type="file" id="athis_foto" name="athis_foto" accept="image/jpeg,image/png,image/webp"> ';
		echo '<button type="button" class="button" id="athis-foto-remover" hidden>Remover foto</button>';
		athis_form_campo_fim();
	}

	// Texto completo
	if ( $t['texto'] ) {
		athis_form_campo_inicio( 'athis_texto_completo', 'Texto completo (opcional)', 'Aparece na página própria. Aperte Enter para começar um novo parágrafo. O primeiro parágrafo aparece em destaque (maior) e os demais em colunas.', false );
		echo '<textarea id="athis_texto_completo" name="athis_texto_completo" rows="6">' . esc_textarea( $texto_atual ) . '</textarea>';
		athis_form_campo_fim();
	}

	// Publicação
	echo '<div class="athis-f-envio">';
	if ( $editando && 'publish' === $editando->post_status ) {
		echo '<p class="athis-f-dica">Como já está no site, as alterações aparecem assim que você salvar.</p>';
	} elseif ( current_user_can( 'publish_posts' ) ) {
		echo '<label class="athis-f-check"><input type="checkbox" name="athis_publicar" value="1"> ' . ( $editando ? ( 'draft' === ( $editando->post_status ?? '' ) ? 'Ativar no site ao salvar' : 'Publicar ao salvar' ) : 'Publicar agora' ) . ( ( $editando && 'draft' === $editando->post_status ) ? ' (se desmarcado, continua desativado)' : ' (se desmarcado, fica aguardando revisão)' ) . '</label>';
	} else {
		echo '<p class="athis-f-dica">Ao enviar, o conteúdo fica aguardando revisão da coordenação. Ele só aparece no site depois de publicado.</p>';
	}
	echo '<button type="submit" class="button button-primary button-hero">' . ( $editando ? 'Salvar alterações' : 'Enviar' ) . '</button>';
	echo '</div>';
	echo '</form>';

	// Prévia ao vivo
	printf(
		'<aside class="athis-f-previa" aria-label="Prévia do card" style="--c:%s"><h3>Prévia do card</h3><div class="athis-f-card"><div class="athis-f-card-img" id="prev-img"%s></div><div class="athis-f-card-corpo"><span class="athis-f-chip" id="prev-status">%s</span><strong id="prev-titulo">Título do conteúdo</strong><p id="prev-resumo">O resumo aparece aqui conforme você escreve.</p>%s</div></div><p class="athis-f-dica">Aproximação do card na home.</p>%s</aside>',
		esc_attr( $t['cor'] ),
		$foto_atual ? ' style="background-image:url(' . esc_url( $foto_atual ) . ')"' : '',
		esc_html( $t['nome'] ),
		'acervo' === $tipo ? '' : '<span class="athis-f-card-link" id="prev-link" data-padrao="' . ( 'projeto' === $tipo ? 'Ver projeto' : 'Conhecer a comunidade' ) . '">' . ( 'projeto' === $tipo ? 'Ver projeto' : 'Conhecer a comunidade' ) . ' →</span>',
		'acervo' === $tipo ? '' : athis_form_previa_pagina( $tipo, $t, $foto_atual ) // phpcs:ignore WordPress.Security.EscapeOutput
	);
	echo '</div>';
	athis_form_script();
}

/* Prévia da página inteira (miniatura que se atualiza enquanto a pessoa preenche) */
function athis_form_previa_pagina( $tipo, $t, $foto = '' ) {
	$projeto = ( 'projeto' === $tipo );
	ob_start();
	?>
	<h3 class="athis-f-previa-h">Prévia da página</h3>
	<div class="athis-f-frame" id="pg-frame">
	  <div class="pg" id="pg">
	    <div class="pg-hero">
	      <div>
	        <div class="pg-back">← <?php echo $projeto ? 'Comunidade' : 'Comunidades atendidas'; ?></div>
	        <div class="pg-tag" id="pg-tag" data-padrao="<?php echo esc_attr( $t['nome'] ); ?>"><?php echo esc_html( $t['nome'] ); ?></div>
	        <div class="pg-h1" id="pg-titulo">Título do conteúdo</div>
	        <p class="pg-lead" id="pg-resumo">O resumo aparece aqui.</p>
	      </div>
	      <div class="pg-foto"><img id="pg-img" alt=""<?php echo $foto ? ' src="' . esc_url( $foto ) . '"' : ' hidden'; ?>></div>
	    </div>
	    <div class="pg-roof"></div>
	    <div class="pg-corpo">
	      <div class="pg-texto" id="pg-texto"></div>
	      <div class="pg-lateral">
	        <?php if ( $projeto ) : ?>
	          <div class="pg-ficha"><small>Comunidade</small><b id="pg-f1">—</b></div>
	          <div class="pg-ficha"><small>Fase</small><b id="pg-f2">—</b></div>
	        <?php else : ?>
	          <div class="pg-ficha"><small>Local</small><b id="pg-f1">—</b></div>
	          <div class="pg-ficha"><small>Destaque</small><b id="pg-f2">—</b></div>
	          <div class="pg-ficha"><small>Destaque</small><b id="pg-f3">—</b></div>
	        <?php endif; ?>
	      </div>
	    </div>
	  </div>
	</div>
	<button type="button" class="button" id="pg-ampliar">Ver em tamanho maior</button>
	<p class="athis-f-dica" style="margin-top:8px">Miniatura da página do <?php echo esc_html( mb_strtolower( $t['nome'] ) ); ?> no site. A cor da casa real segue a sequência do logo.</p>
	<?php
	return ob_get_clean();
}

function athis_form_campo_inicio( $id, $pergunta, $exemplo, $obrigatorio ) {
	echo '<div class="athis-f-campo"><label for="' . esc_attr( $id ) . '">' . esc_html( $pergunta ) . ' <span class="athis-f-tag ' . ( $obrigatorio ? 'obr' : 'opc' ) . '">' . ( $obrigatorio ? 'obrigatório' : 'opcional' ) . '</span></label>';
	if ( $exemplo ) {
		echo '<p class="athis-f-dica">' . esc_html( $exemplo ) . '</p>';
	}
}

function athis_form_campo_fim() {
	echo '</div>';
}

/* ---------------- Salvar ---------------- */
add_action( 'admin_post_athis_novo_conteudo', function () {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( 'Sem permissão.', 403 );
	}
	check_admin_referer( 'athis_novo' );

	$tipos = athis_form_tipos();
	$tipo  = isset( $_POST['athis_form_tipo'] ) ? sanitize_key( wp_unslash( $_POST['athis_form_tipo'] ) ) : '';
	if ( ! isset( $tipos[ $tipo ] ) ) {
		wp_die( 'Tipo inválido.', 400 );
	}
	// Edição: confirma que o conteúdo existe, é do mesmo tipo e que a pessoa pode editá-lo
	$existente = null;
	$editar_id = absint( $_POST['athis_id'] ?? 0 );
	if ( $editar_id ) {
		$existente = get_post( $editar_id );
		if ( ! $existente || $existente->post_type !== $tipo || ! current_user_can( 'edit_post', $editar_id ) ) {
			wp_die( 'Sem permissão.', 403 );
		}
	}
	$volta = $existente
		? add_query_arg( array( 'page' => 'athis-novo', 'editar' => $editar_id ), admin_url( 'admin.php' ) )
		: add_query_arg( array( 'page' => 'athis-novo', 'tipo' => $tipo ), admin_url( 'admin.php' ) );
	$falha = function ( $mensagem ) use ( $volta ) {
		set_transient( 'athis_form_erro_' . get_current_user_id(), $mensagem, 120 );
		wp_safe_redirect( $volta );
		exit;
	};

	$titulo = mb_substr( sanitize_text_field( wp_unslash( $_POST['athis_titulo'] ?? '' ) ), 0, 80 );
	$resumo = mb_substr( sanitize_textarea_field( wp_unslash( $_POST['athis_resumo'] ?? '' ) ), 0, 220 );
	if ( '' === $titulo ) {
		$falha( 'Faltou o título. Preencha o primeiro campo e envie de novo.' );
	}
	if ( '' === $resumo ) {
		$falha( 'Faltou o resumo curto. Preencha e envie de novo.' );
	}
	if ( 'territorio' !== $tipo ) {
		$tid = absint( $_POST['athis_territorio_id'] ?? 0 );
		if ( ! $tid || 'territorio' !== get_post_type( $tid ) ) {
			$falha( 'Escolha a qual comunidade o conteúdo pertence. Se ela ainda não existe, cadastre a comunidade primeiro.' );
		}
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	// Edição de documento: mantém o PDF atual, a menos que peça para remover ou envie outro
	if ( $existente && 'acervo' === $tipo ) {
		$_POST['athis_arquivo_id'] = empty( $_POST['athis_pdf_remover'] ) ? athis_meta( $existente->ID, 'arquivo_id' ) : '';
	}

	// PDF do documento (antes de salvar, para o validador existente aceitar o ID)
	if ( 'acervo' === $tipo && ! empty( $_FILES['athis_pdf']['name'] ) ) {
		$arq = $_FILES['athis_pdf'];
		$ext = wp_check_filetype( $arq['name'] );
		if ( 'application/pdf' !== $ext['type'] ) {
			$falha( 'O arquivo precisa ser um PDF.' );
		}
		if ( $arq['size'] > ATHIS_LIMITE_PDF_MB * 1024 * 1024 ) {
			$falha( 'O PDF passa de ' . ATHIS_LIMITE_PDF_MB . ' MB. Use um arquivo menor.' );
		}
		$pdf_id = media_handle_upload( 'athis_pdf', 0 );
		if ( is_wp_error( $pdf_id ) ) {
			$falha( 'Não foi possível enviar o PDF. Tente novamente.' );
		}
		$_POST['athis_arquivo_id'] = $pdf_id;
	}

	$status = ( ! empty( $_POST['athis_publicar'] ) && current_user_can( 'publish_posts' ) ) ? 'publish' : 'pending';
	$dados  = array(
		'post_type'    => $tipo,
		'post_status'  => $status,
		'post_title'   => $titulo,
		'post_excerpt' => $resumo,
	);
	if ( $tipos[ $tipo ]['texto'] ) {
		$texto = sanitize_textarea_field( wp_unslash( $_POST['athis_texto_completo'] ?? '' ) );
		// Cada linha (Enter) vira um parágrafo; linhas vazias são ignoradas
		$linhas = array_filter( array_map( 'trim', preg_split( '/\R+/', $texto ) ) );
		$dados['post_content'] = $linhas ? wp_kses_post( wpautop( implode( "\n\n", $linhas ) ) ) : '';
	}

	// O save_post de functions.php lê os campos athis_* e o nonce 'athis_salvar' deste mesmo envio
	if ( $existente ) {
		// Atualiza o mesmo conteúdo. O estado só muda se estava em revisão e a pessoa escolheu publicar
		$dados['ID'] = $existente->ID;
		unset( $dados['post_type'] );
		if ( 'publish' !== $status || 'publish' === $existente->post_status ) {
			unset( $dados['post_status'] );
		}
		$id = wp_update_post( wp_slash( $dados ), true );
	} else {
		$id = wp_insert_post( wp_slash( $dados ), true );
	}
	if ( is_wp_error( $id ) ) {
		$falha( 'Não foi possível salvar. Tente novamente.' );
	}

	// Foto de capa
	if ( $tipos[ $tipo ]['foto'] && ! empty( $_FILES['athis_foto']['name'] ) ) {
		$arq = $_FILES['athis_foto'];
		$ext = wp_check_filetype( $arq['name'] );
		if ( in_array( $ext['type'], array( 'image/jpeg', 'image/png', 'image/webp' ), true ) && $arq['size'] <= ATHIS_FORM_FOTO_MB * 1024 * 1024 ) {
			$foto_id = media_handle_upload( 'athis_foto', $id );
			if ( ! is_wp_error( $foto_id ) ) {
				set_post_thumbnail( $id, $foto_id );
			}
		} else {
			set_transient( 'athis_form_erro_' . get_current_user_id(), 'O conteúdo foi salvo, mas a foto não foi aceita (use JPG, PNG ou WebP de até ' . ATHIS_FORM_FOTO_MB . ' MB).', 120 );
		}
	}

	// Edição: remover a foto atual (sem apagar o arquivo da biblioteca de mídia)
	if ( $existente && $tipos[ $tipo ]['foto'] && empty( $_FILES['athis_foto']['name'] ) && ! empty( $_POST['athis_foto_remover'] ) ) {
		delete_post_thumbnail( $id );
		delete_post_meta( $id, '_athis_img_exemplo' );
	}

	wp_safe_redirect( add_query_arg( $existente ? array( 'page' => 'athis-novo', 'salvo' => $id ) : array( 'page' => 'athis-novo', 'feito' => $id ), admin_url( 'admin.php' ) ) );
	exit;
} );

/* ---------------- Lista e ações (publicar / remover) ---------------- */
function athis_form_lista() {
	$tipos = athis_form_tipos();
	$itens = get_posts( array(
		'post_type'      => array_merge( array_keys( $tipos ), array( 'athis_item' ) ),
		'post_status'    => array( 'publish', 'pending', 'draft' ),
		'posts_per_page' => 50,
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );
	echo '<h2 class="athis-f-h2" style="margin-top:2.5rem">Conteúdos cadastrados</h2>';
	if ( ! $itens ) {
		echo '<p class="athis-f-dica">Nada cadastrado ainda.</p>';
		return;
	}
	$estados = array( 'publish' => 'No site', 'pending' => 'Aguardando revisão', 'draft' => 'Desativado' );
	echo '<table class="widefat striped athis-f-lista"><thead><tr><th>Título</th><th>Tipo</th><th>Estado</th><th>Ações</th></tr></thead><tbody>';
	foreach ( $itens as $p ) {
		echo '<tr><td><strong>' . esc_html( $p->post_title ) . '</strong></td>';
		echo '<td>' . esc_html( isset( $tipos[ $p->post_type ] ) ? $tipos[ $p->post_type ]['nome'] : athis_ix_rotulo( $p ) ) . '</td>';
		echo '<td><span class="athis-f-estado ' . esc_attr( $p->post_status ) . '">' . esc_html( $estados[ $p->post_status ] ?? $p->post_status ) . '</span></td><td>';
		if ( current_user_can( 'edit_post', $p->ID ) ) {
			printf( '<a class="button button-small" href="%s">Editar</a> ', esc_url( add_query_arg( array( 'page' => 'athis-novo', 'editar' => $p->ID ), admin_url( 'admin.php' ) ) ) );
		}
		if ( 'publish' === $p->post_status ) {
			echo '<a href="' . esc_url( get_permalink( $p ) ) . '" target="_blank" rel="noopener">Ver no site</a> ';
			if ( current_user_can( 'publish_post', $p->ID ) ) {
				printf( '<a class="button button-small" href="%s" onclick="return confirm(\'Desativar &quot;%s&quot;? Ele sai do site, mas continua guardado e pode ser ativado de novo.\');">Desativar</a> ', esc_url( athis_form_url_acao( $p->ID, 'desativar' ) ), esc_js( $p->post_title ) );
			}
		} else {
			echo '<a href="' . esc_url( get_preview_post_link( $p ) ) . '" target="_blank" rel="noopener">Ver prévia</a> ';
			if ( current_user_can( 'publish_post', $p->ID ) ) {
				printf( '<a class="button button-small button-primary" href="%s">%s</a> ', esc_url( athis_form_url_acao( $p->ID, 'publicar' ) ), 'draft' === $p->post_status ? 'Ativar' : 'Publicar' );
			}
		}
		if ( current_user_can( 'edit_post', $p->ID ) ) {
			printf( '<a class="button button-small" href="%s">Duplicar</a> ', esc_url( athis_form_url_acao( $p->ID, 'duplicar' ) ) );
		}
		if ( current_user_can( 'delete_post', $p->ID ) ) {
			printf( '<a class="button button-small" href="%s" onclick="return confirm(\'Tirar &quot;%s&quot; do site? Ele vai para a lixeira e pode ser restaurado por um administrador.\');">Remover</a>', esc_url( athis_form_url_acao( $p->ID, 'remover' ) ), esc_js( $p->post_title ) );
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

function athis_form_url_acao( $id, $acao, $secao = 0 ) { // $secao: ao terminar, volta para a tela dessa seção (Criar seções)
	return wp_nonce_url( admin_url( 'admin-post.php?action=athis_acao_conteudo&id=' . (int) $id . '&acao=' . $acao . ( $secao ? '&sx=' . (int) $secao : '' ) ), 'athis_acao_' . (int) $id );
}

add_action( 'admin_post_athis_acao_conteudo', function () {
	$id   = absint( $_GET['id'] ?? 0 );
	$acao = sanitize_key( $_GET['acao'] ?? '' );
	check_admin_referer( 'athis_acao_' . $id );
	$p = get_post( $id );
	if ( ! $p || ! ( array_key_exists( $p->post_type, athis_form_tipos() ) || 'athis_item' === $p->post_type ) ) {
		wp_die( 'Conteúdo inválido.', 400 );
	}
	$msg  = '';
	$args = array( 'page' => 'athis-novo' );
	if ( 'publicar' === $acao && current_user_can( 'publish_post', $id ) ) {
		wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ) );
		$msg = 'publicado';
	} elseif ( 'desativar' === $acao && 'publish' === $p->post_status && current_user_can( 'publish_post', $id ) ) {
		wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ) ); // "desativado" = rascunho: sai do site e guarda tudo
		$msg = 'desativado';
	} elseif ( 'duplicar' === $acao && current_user_can( 'edit_post', $id ) ) {
		$novo = athis_form_duplicar( $p );
		if ( ! $novo ) {
			wp_die( 'Não foi possível duplicar.', 500 );
		}
		$args['editar'] = $novo; // abre a cópia já para edição; ela nasce desativada
		$msg = 'duplicado';
	} elseif ( 'remover' === $acao && current_user_can( 'delete_post', $id ) ) {
		wp_trash_post( $id );
		$msg = 'removido';
	} else {
		wp_die( 'Sem permissão.', 403 );
	}
	$sx = absint( $_GET['sx'] ?? 0 );
	if ( $sx && 'athis_secao' === get_post_type( $sx ) && 'duplicado' !== $msg ) { // veio da tela da seção: volta para lá
		wp_safe_redirect( athis_sx_url( array( 'modo' => 'editar', 'id' => $sx, 'msg' => 'item_' . $msg ) ) );
		exit;
	}
	$args['msg'] = $msg;
	wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
	exit;
} );

/* Cópia de um conteúdo: mesmos textos, foto e campos, sempre DESATIVADA (rascunho). Ativar é uma decisão à parte */
function athis_form_duplicar( $p ) {
	$novo = wp_insert_post( wp_slash( array(
		'post_type'    => $p->post_type,
		'post_status'  => 'draft',
		'post_title'   => mb_substr( $p->post_title, 0, 70 ) . ' (cópia)',
		'post_excerpt' => $p->post_excerpt,
		'post_content' => $p->post_content,
	) ), true );
	if ( is_wp_error( $novo ) || ! $novo ) {
		return 0;
	}
	foreach ( get_post_meta( $p->ID ) as $chave => $valores ) {
		if ( in_array( $chave, array( '_edit_lock', '_edit_last', '_wp_old_slug' ), true ) ) {
			continue;
		}
		foreach ( $valores as $v ) {
			add_post_meta( $novo, $chave, wp_slash( maybe_unserialize( $v ) ) );
		}
	}
	return (int) $novo;
}

/* ---------------- Visual e comportamento ---------------- */
function athis_form_estilo() {
	?>
	<style>
		.athis-f { max-width: 1100px; }
		.athis-f-intro { background: #fff; border-left: 4px solid #F5C800; padding: 14px 18px; margin: 12px 0 18px; font-size: 14px; line-height: 1.55; border-radius: 3px; }
		.athis-f-passos { display: flex; gap: 8px; list-style: none; margin: 0 0 22px; padding: 0; flex-wrap: wrap; }
		.athis-f-passos li { display: flex; align-items: center; gap: 8px; padding: 8px 16px; background: #e6e9ee; border-radius: 99px; color: #50575e; font-weight: 600; }
		.athis-f-passos li span { display: inline-grid; place-items: center; width: 24px; height: 24px; border-radius: 50%; background: #fff; font-size: 12px; }
		.athis-f-passos li.is-ativo { background: #0B1F3A; color: #fff; }
		.athis-f-passos li.is-ativo span { background: #F5C800; color: #0B1F3A; }
		.athis-f-passos li.is-feito { background: #cfeed4; color: #1a5c24; }
		.athis-f-h2 { font-size: 20px; margin: 8px 0 16px; }
		.athis-f-tipos { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; }
		.athis-f-tipo { display: flex; flex-direction: column; gap: 8px; padding: 22px; background: #fff; border-radius: 6px 22px 6px 22px; border-left: 8px solid var(--c); text-decoration: none; color: #0B1F3A; box-shadow: 0 6px 16px -8px rgba(11,31,58,.35); transition: transform .2s; }
		.athis-f-tipo:hover { transform: translateY(-3px); color: #0B1F3A; }
		.athis-f-tipo strong { font-size: 20px; }
		.athis-f-tipo em { font-style: normal; color: #50575e; line-height: 1.5; flex: 1; }
		.athis-f-icone { width: 34px; height: 34px; background: var(--c); }
		.athis-f-seguir { font-weight: 700; }
		.athis-f-colunas { display: grid; grid-template-columns: minmax(0, 1fr) 440px; gap: 28px; align-items: start; }
		.athis-f-previa { max-height: calc(100vh - 70px); overflow-y: auto; }
		.athis-f-previa-h { margin: 18px 0 10px !important; }
		.athis-f-fotoatual { display: flex; gap: 14px; align-items: flex-end; flex-wrap: wrap; margin-bottom: 12px; }
		.athis-f-fotoatual img { height: auto; border-radius: 4px; }
		.athis-f-frame { position: relative; overflow: hidden; border: 1px solid #c3c8cf; border-radius: 6px; background: #FFF9E4; margin-bottom: 8px; }
		.athis-f-frame.is-grande { position: fixed; z-index: 100000; left: 50%; top: 5vh; transform: translateX(-50%); width: min(94vw, 1000px); max-height: 90vh; overflow: auto; box-shadow: 0 0 0 100vmax rgba(0,0,0,.65); }
		.pg { width: 1000px; transform-origin: 0 0; font-family: Inter, -apple-system, Segoe UI, sans-serif; color: #0B1F3A; background: #FFF9E4; }
		.pg-hero { background: #0B1F3A; color: #fff; padding: 60px 50px 100px; display: grid; grid-template-columns: 1.15fr .85fr; gap: 40px; align-items: center; }
		.pg-back { font-size: 14px; opacity: .85; margin-bottom: 14px; }
		.pg-tag { color: var(--c); font-weight: 700; font-size: 13px; letter-spacing: .06em; text-transform: uppercase; margin-bottom: 10px; }
		.pg-h1 { font-size: 48px; line-height: 1.1; font-weight: 700; margin-bottom: 16px; overflow-wrap: anywhere; }
		.pg-lead { margin: 0; font-size: 18px; line-height: 1.5; opacity: .92; overflow-wrap: anywhere; }
		.pg-foto { aspect-ratio: 4 / 3; background: var(--c); }
		.pg-foto img { width: 100%; height: 100%; object-fit: cover; display: block; }
		.pg-roof { height: 50px; margin-top: -50px; background: #FFF9E4; position: relative; }
		.pg-corpo { display: grid; grid-template-columns: 1fr 230px; gap: 40px; padding: 30px 50px 60px; align-items: start; }
		.pg-lateral { display: flex; flex-direction: column; gap: 10px; }
		.pg-ficha { background: #fff; border-left: 7px solid var(--c); border-radius: 4px 18px 4px 18px; padding: 12px 16px; box-shadow: 0 6px 14px -8px rgba(11,31,58,.35); }
		.pg-ficha small { display: block; font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #646970; }
		.pg-ficha b { font-size: 20px; overflow-wrap: anywhere; }
		.pg-h2 { font-size: 34px; font-weight: 700; line-height: 1.15; margin: 0 0 18px; overflow-wrap: anywhere; }
		.pg-apagado { opacity: .4; }
		.pg-sub { font-size: 20px; line-height: 1.4; color: #50575e; margin: -6px 0 18px; overflow-wrap: anywhere; }
		.pg-lead2 { font-size: 21px; line-height: 1.5; margin: 0 0 20px; padding-bottom: 20px; border-bottom: 2px solid rgba(11,31,58,.14); overflow-wrap: anywhere; }
		.pg-cols { column-count: 2; column-gap: 30px; font-size: 15px; line-height: 1.7; }
		.pg-cols p { margin: 0 0 14px; overflow-wrap: anywhere; }
		.pg-vazio { color: #8c939c; font-size: 15px; font-style: italic; margin: 0; }
		@media (max-width: 960px) { .athis-f-colunas { grid-template-columns: 1fr; } }
		.athis-f-form { background: #fff; padding: 22px 26px 26px; border-radius: 6px; }
		.athis-f-campo { margin-bottom: 20px; }
		.athis-f-campo > label { display: block; font-size: 15px; font-weight: 700; margin-bottom: 2px; color: #0B1F3A; }
		.athis-f-campo input[type=text], .athis-f-campo textarea, .athis-f-campo select { width: 100%; max-width: 100%; padding: 9px 11px; font-size: 15px; }
		.athis-f-dica { margin: 0 0 6px; color: #646970; font-size: 13px; }
		.athis-f-tag { display: inline-block; margin-left: 6px; padding: 1px 8px; border-radius: 99px; font-size: 11px; font-weight: 600; vertical-align: middle; }
		.athis-f-tag.obr { background: #fde3e3; color: #a4262c; }
		.athis-f-tag.opc { background: #e6e9ee; color: #50575e; }
		.athis-f-cont { float: right; font-size: 12px; color: #646970; }
		.athis-f-envio { border-top: 1px solid #e0e3e7; padding-top: 18px; display: flex; gap: 18px; align-items: center; flex-wrap: wrap; }
		.athis-f-check { flex: 1 1 100%; font-size: 14px; }
		.athis-f-previa { position: sticky; top: 48px; background: #FFF9E4; padding: 16px; border-radius: 6px; }
		.athis-f-previa h3 { margin: 0 0 12px; }
		.athis-f-card { background: #fff; border-radius: 4px 18px 4px 18px; overflow: hidden; border-left: 6px solid var(--c); box-shadow: 0 6px 14px -8px rgba(11,31,58,.4); }
		.athis-f-card-img { height: 120px; background: #dfe5ee center/cover; }
		.athis-f-card-corpo { padding: 12px 14px 16px; }
		.athis-f-chip { display: inline-block; padding: 2px 10px; border-radius: 99px; background: var(--c); color: #0B1F3A; font-size: 11px; font-weight: 700; text-transform: uppercase; }
		.athis-f-card-corpo strong { display: block; margin: 8px 0 4px; font-size: 16px; color: #0B1F3A; overflow-wrap: anywhere; }
		.athis-f-card-link { display: inline-block; margin-top: 10px; font-weight: 700; font-size: 13px; color: #0062B3; }
		.athis-f-card-corpo p { margin: 0; color: #50575e; font-size: 13px; overflow-wrap: anywhere; }
		.athis-f-aviso { padding: 12px 16px; border-radius: 4px; margin-bottom: 16px; font-weight: 600; }
		.athis-f-aviso.ok { background: #d9f2dd; color: #1a5c24; }
		.athis-f-aviso.erro { background: #fde3e3; color: #a4262c; }
		.athis-f-sucesso { background: #fff; padding: 26px; border-radius: 6px; border-left: 8px solid #00D200; }
		.athis-f-sucesso h2 { margin-top: 0; }
		.athis-f-estado { padding: 2px 10px; border-radius: 99px; font-size: 12px; font-weight: 600; background: #e6e9ee; }
		.athis-f-estado.publish { background: #d9f2dd; color: #1a5c24; }
		.athis-f-estado.pending { background: #fff1bf; color: #6b5300; }
	</style>
	<?php
}

function athis_form_script() {
	?>
	<script>
	(function () {
		var form = document.querySelector('.athis-f-form');
		if (!form) { return; }
		// Contador de caracteres
		form.querySelectorAll('[data-max]').forEach(function (campo) {
			var c = document.createElement('span');
			c.className = 'athis-f-cont';
			campo.parentNode.insertBefore(c, campo.nextSibling);
			var atualiza = function () { c.textContent = campo.value.length + ' / ' + campo.dataset.max; };
			campo.addEventListener('input', atualiza);
			atualiza();
		});
		// Prévia ao vivo
		var alvo = { titulo: 'prev-titulo', resumo: 'prev-resumo', status: 'prev-status' };
		var padrao = {};
		Object.keys(alvo).forEach(function (k) { padrao[k] = document.getElementById(alvo[k]).textContent; });
		form.querySelectorAll('[data-prev]').forEach(function (campo) {
			var k = campo.dataset.prev, el = document.getElementById(alvo[k]);
			var atualiza = function () { el.textContent = campo.value.trim() || padrao[k]; };
			campo.addEventListener('input', atualiza);
			campo.addEventListener('change', atualiza);
			atualiza();
		});
		var foto = document.getElementById('athis_foto');
		if (foto) {
			foto.addEventListener('change', function () {
				var img = document.getElementById('prev-img');
				if (foto.files[0]) { img.style.backgroundImage = 'url(' + URL.createObjectURL(foto.files[0]) + ')'; }
			});
		}
	})();

	// Prévia da página inteira
	(function () {
		var form = document.querySelector('.athis-f-form'), frame = document.getElementById('pg-frame'), pg = document.getElementById('pg');
		if (!form || !frame || !pg) { return; }
		var $ = function (id) { return document.getElementById(id); };
		var valor = function (id) { var e = $(id); return e ? e.value.trim() : ''; };
		var textoSel = function (id) { var e = $(id); return (e && e.value && e.selectedIndex > 0) ? e.options[e.selectedIndex].text : ''; };
		var ficha = function (id, texto) { var b = $(id); if (b) { b.textContent = texto || '—'; b.parentNode.style.display = (texto || id === 'pg-f1') ? '' : 'none'; } };
		var escala = function () {
			var s = frame.clientWidth / 1000;
			pg.style.transform = 'scale(' + s + ')';
			frame.style.height = Math.round(pg.offsetHeight * s) + 'px';
		};
		var atualiza = function () {
			var tag = $('pg-tag');
			$('pg-titulo').textContent = valor('athis_titulo') || 'Título do conteúdo';
			$('pg-resumo').textContent = valor('athis_resumo') || 'O resumo aparece aqui.';
			if ($('athis_status')) { // projeto
				tag.textContent = valor('athis_status') || tag.dataset.padrao;
				ficha('pg-f1', textoSel('athis_territorio_id'));
				ficha('pg-f2', valor('athis_status'));
			} else { // território
				tag.textContent = valor('athis_localidade') || tag.dataset.padrao;
				ficha('pg-f1', valor('athis_localidade'));
				ficha('pg-f2', valor('athis_destaque_1'));
				ficha('pg-f3', valor('athis_destaque_2'));
			}
			var box = $('pg-texto');
			box.textContent = '';
			var paragrafos = valor('athis_texto_completo').split(/\n+/).map(function (p) { return p.trim(); }).filter(Boolean);
			if (!paragrafos.length) {
				var t0 = valor('athis_titulo_texto');
				if (t0) { var h0 = document.createElement('h2'); h0.className = 'pg-h2'; h0.textContent = t0; box.appendChild(h0); }
				var s0 = valor('athis_subtitulo_texto');
				if (s0) { var p0 = document.createElement('p'); p0.className = 'pg-sub'; p0.textContent = s0; box.appendChild(p0); }
				var v = document.createElement('p'); v.className = 'pg-vazio';
				v.textContent = t0 ? 'O título só aparece no site junto com o texto completo. Escreva o texto abaixo.' : 'Sem texto completo: a página mostra só o resumo e a ficha.';
				box.appendChild(v);
			} else {
				var tt = valor('athis_titulo_texto');
				if (tt) { var h2 = document.createElement('h2'); h2.className = 'pg-h2'; h2.textContent = tt; box.appendChild(h2); }
				var st = valor('athis_subtitulo_texto');
				if (st) { var ps = document.createElement('p'); ps.className = 'pg-sub'; ps.textContent = st; box.appendChild(ps); }
				var lead = document.createElement('p'); lead.className = 'pg-lead2'; lead.textContent = paragrafos[0]; box.appendChild(lead);
				if (paragrafos.length === 1 && paragrafos[0].length > 300) {
					var dica = document.createElement('p'); dica.className = 'pg-vazio'; dica.textContent = 'Dica: o texto está em um parágrafo só. Aperte Enter para dividir em parágrafos e ele vira colunas.'; box.appendChild(dica);
				}
				if (paragrafos.length > 1) {
					var cols = document.createElement('div'); cols.className = 'pg-cols';
					paragrafos.slice(1).forEach(function (t) { var p = document.createElement('p'); p.textContent = t; cols.appendChild(p); });
					box.appendChild(cols);
				}
			}
			escala();
		};
		form.addEventListener('input', atualiza);
		form.addEventListener('change', atualiza);
		var foto = $('athis_foto'), remover = $('athis-foto-remover');
		if (foto && remover) {
			foto.addEventListener('change', function () {
				var img = $('pg-img');
				if (foto.files[0]) { img.src = URL.createObjectURL(foto.files[0]); img.hidden = false; remover.hidden = false; escala(); }
			});
			remover.addEventListener('click', function () {
				foto.value = '';
				remover.hidden = true;
				var img = $('pg-img');
				if (img.src) { URL.revokeObjectURL(img.src); }
				img.removeAttribute('src');
				img.hidden = true;
				var atual = $('athis_foto_remover');
				if (atual && !atual.checked) { // volta a mostrar a foto que já estava salva
					img.src = atual.dataset.foto; img.hidden = false;
					$('prev-img').style.backgroundImage = 'url(' + atual.dataset.foto + ')';
				} else {
					$('prev-img').style.backgroundImage = '';
				}
				escala();
			});
			var chk = $('athis_foto_remover');
			if (chk) {
				chk.addEventListener('change', function () {
					var imgPg = $('pg-img');
					if (chk.checked) { imgPg.hidden = true; $('prev-img').style.backgroundImage = ''; }
					else { imgPg.src = chk.dataset.foto; imgPg.hidden = false; $('prev-img').style.backgroundImage = 'url(' + chk.dataset.foto + ')'; }
					escala();
				});
			}
		}
		var ampliar = $('pg-ampliar');
		var alterna = function (abrir) { frame.classList.toggle('is-grande', abrir); ampliar.textContent = abrir ? 'Fechar (Esc)' : 'Ver em tamanho maior'; escala(); };
		ampliar.addEventListener('click', function () { alterna(!frame.classList.contains('is-grande')); });
		frame.addEventListener('click', function () { if (frame.classList.contains('is-grande')) { alterna(false); } });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { alterna(false); } });
		var campoLink = $('athis_texto_botao') || $('athis_texto_link'), prevLink = $('prev-link');
		if (campoLink && prevLink) {
			var atLink = function () { prevLink.textContent = (campoLink.value.trim() || prevLink.dataset.padrao) + ' →'; };
			campoLink.addEventListener('input', atLink);
			atLink();
		}
		window.addEventListener('resize', escala);
		atualiza();
	})();
	</script>
	<?php
}
