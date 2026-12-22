<?php
/**
 * Seções extras: blocos novos da página inicial criados pelo painel (sem mexer em código).
 *
 * - Cada seção é uma "definição": formato, textos, cor, onde aparece e se está ativa.
 * - Guardada em um tipo de conteúdo interno (athis_secao), que não tem página pública.
 * - Formatos sem itens: "texto com imagem", "chamada com botão", "números em destaque" e "lista de etapas" (os números e as etapas ficam na própria seção).
 * - Formatos com itens (cards, documentos): ver inc/itens.php.
 * - Ativar/desativar esconde a seção do site sem apagar nada (dá para reaproveitar depois).
 * - Tela: Seções do site > Criar seções (com prévia ao vivo do bloco que está sendo editado).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const ATHIS_SX_PAGINA = 'athis-criar-secoes';

add_action( 'init', function () {
	register_post_type( 'athis_secao', array(
		'labels'              => array( 'name' => 'Seções extras', 'singular_name' => 'Seção extra' ),
		'public'              => false,
		'show_ui'             => false,
		'show_in_rest'        => false,
		'exclude_from_search' => true,
		'supports'            => array( 'title' ),
	) );
} );

/* ------------------------------------------------------------------
 * Opções fixas (formatos, cores, lugares na home)
 * ---------------------------------------------------------------- */
function athis_sx_formatos() {
	return array(
		'texto_imagem' => array(
			'nome'  => 'Texto com imagem',
			'ajuda' => 'Um texto de um lado e uma foto do outro. Serve para apresentar uma frente de trabalho, uma história ou um aviso longo.',
		),
		'chamada'      => array(
			'nome'  => 'Chamada com botão',
			'ajuda' => 'Uma faixa colorida com uma frase e um botão. Serve para convidar a pessoa a fazer algo (inscrever-se, baixar, conhecer).',
		),
		'cards'        => array(
			'nome'  => 'Cards com página própria',
			'ajuda' => 'Uma grade de cards (foto, título e resumo). Cada card abre a própria página. Os itens são adicionados mais abaixo, nesta mesma tela. Serve para eventos, oficinas, notícias, parceiros.',
			'itens' => true,
		),
		'documentos'   => array(
			'nome'  => 'Lista de documentos',
			'ajuda' => 'Uma lista com título, resumo e botão para baixar o PDF ou abrir um link. Os itens (com o PDF) são adicionados mais abaixo, nesta mesma tela. Serve para editais, atas, relatórios.',
			'itens' => true,
		),
		'numeros'      => array(
			'nome'  => 'Números em destaque',
			'ajuda' => 'Até 6 números grandes, cada um com uma legenda (ex.: "12" e "comunidades atendidas"). Você digita os números aqui mesmo. Serve para mostrar o alcance do programa.',
		),
		'etapas'       => array(
			'nome'  => 'Lista de etapas ou links',
			'ajuda' => 'Uma lista numerada com título, texto curto e um link opcional em cada linha (até 8). Serve para "como participar", cronograma e links úteis.',
		),
	);
}

/* Exemplos de conteúdo por formato: aparecem em cinza nos campos (placeholder) e na prévia, para mostrar onde cada texto entra */
function athis_sx_exemplo( $formato ) {
	$todos = array(
		'texto_imagem' => array(
			'etiqueta' => 'Evento anual',
			'titulo'   => 'Semana ATHIS 2026',
			'texto'    => "Uma semana de oficinas abertas nas comunidades, com rodas de conversa e visitas aos projetos.\n\nTodas as atividades são gratuitas.",
			'botao'    => '',
			'alt'      => 'Pessoas reunidas em uma oficina na comunidade',
		),
		'chamada'      => array(
			'etiqueta' => 'Participe',
			'titulo'   => 'Venha fazer parte',
			'texto'    => 'Inscrições abertas para voluntários e bolsistas.',
			'botao'    => 'Quero participar',
			'alt'      => '',
		),
		'cards'        => array(
			'etiqueta' => 'Agenda',
			'titulo'   => 'Oficinas e eventos',
			'texto'    => 'Atividades abertas ao público nas comunidades.',
			'botao'    => 'Ver todos',
			'alt'      => '',
		),
		'documentos'   => array(
			'etiqueta' => 'Transparência',
			'titulo'   => 'Editais e relatórios',
			'texto'    => 'Documentos oficiais do programa.',
			'botao'    => 'Ver todos',
			'alt'      => '',
		),
		'numeros'      => array(
			'etiqueta' => 'Em números',
			'titulo'   => 'O programa até agora',
			'texto'    => '',
			'botao'    => '',
			'alt'      => '',
			'num'      => athis_sx_linhas_exemplo( 'numeros' ),
		),
		'etapas'       => array(
			'etiqueta' => 'Passo a passo',
			'titulo'   => 'Como participar',
			'texto'    => 'Siga as etapas abaixo.',
			'botao'    => '',
			'alt'      => '',
			'eta'      => athis_sx_linhas_exemplo( 'etapas' ),
		),
	);
	return $todos[ $formato ] ?? $todos['texto_imagem'];
}

/* Linhas de exemplo (números e etapas): servem de dica nos campos e de conteúdo na prévia */
function athis_sx_linhas_exemplo( $formato ) {
	if ( 'numeros' === $formato ) {
		return array(
			array( 'a' => '12', 'b' => 'comunidades atendidas' ),
			array( 'a' => '40', 'b' => 'estudantes e voluntários' ),
			array( 'a' => '8', 'b' => 'projetos concluídos' ),
		);
	}
	return array(
		array( 'a' => 'Leia o edital', 'b' => 'Veja requisitos, prazos e vagas.', 'c' => '' ),
		array( 'a' => 'Preencha a inscrição', 'b' => 'O formulário leva poucos minutos.', 'c' => '' ),
		array( 'a' => 'Acompanhe o resultado', 'b' => 'A lista é publicada no site.', 'c' => '' ),
	);
}

/* Esta seção tem itens (cards ou documentos) cadastrados em Novo conteúdo? */
function athis_sx_gera_itens( $d ) {
	return ! empty( athis_sx_formatos()[ $d['formato'] ]['itens'] );
}

/* Endereço público da seção: página própria (se tem itens) ou o ponto dela na página inicial */
function athis_sx_link( $d ) {
	if ( athis_sx_gera_itens( $d ) && ! empty( $d['slug'] ) ) {
		return home_url( '/s/' . $d['slug'] . '/' );
	}
	return home_url( '/#secao-' . (int) $d['id'] );
}

function athis_sx_cores() {
	return array(
		'cor-azul'     => 'Azul',
		'cor-amarelo'  => 'Amarelo',
		'cor-verde'    => 'Verde',
		'cor-vermelho' => 'Vermelho',
	);
}

function athis_sx_fundos() {
	return array(
		''       => 'Automático (cor suave no texto com imagem, branco na chamada)',
		'tom'    => 'Cor suave (tom claro da cor escolhida)',
		'branco' => 'Branco',
		'escuro' => 'Azul escuro',
	);
}

/* "Comunidades" e "Mapa de atuação" são um par: não há lugar entre os dois */
function athis_sx_lugares() {
	return array(
		'mapa'        => 'Depois do "Mapa de atuação"',
		'projetos'    => 'Depois de "Projetos"',
		'biblioteca'  => 'No fim da página (depois da "Biblioteca")',
	);
}

function athis_sx_padrao() {
	return array(
		'formato'   => 'texto_imagem',
		'ativo'     => '1',
		'titulo'    => '',
		'etiqueta'  => '',
		'texto'     => '',
		'imagem_id' => 0,
		'alt'       => '',
		'lado'      => 'dir',
		'botao'     => '',
		'link'      => '',
		'cor'       => 'cor-azul',
		'fundo'     => '',
		'onde'      => 'biblioteca',
		'qtd'       => 6,
		'ordem'     => 10,
		'num'       => array(), // números em destaque: linhas com a (número) e b (legenda)
		'eta'       => array(), // etapas: linhas com a (título), b (texto) e c (link)
	);
}

/* ------------------------------------------------------------------
 * Leitura e limpeza dos dados
 * ---------------------------------------------------------------- */

/* Dados de uma seção salva (com os valores padrão nos campos que faltam) */
function athis_sx_dados( $post ) {
	$salvo = get_post_meta( $post->ID, '_athis_secao', true );
	$d     = array_merge( athis_sx_padrao(), is_array( $salvo ) ? $salvo : array() );
	if ( ! isset( athis_sx_lugares()[ $d['onde'] ] ) ) {
		$d['onde'] = athis_sx_padrao()['onde']; // lugar que não existe mais: vai para o fim da página
	}
	$d['id']     = (int) $post->ID;
	$d['slug']   = $post->post_name;
	$d['titulo'] = $post->post_title;
	$d['ordem']  = (int) $post->menu_order;
	return $d;
}

/* Limpa o que veio do formulário: só valores permitidos, tamanhos limitados */
function athis_sx_limpar( $in ) {
	$p = athis_sx_padrao();
	$d = array();

	$d['formato'] = isset( $in['formato'], athis_sx_formatos()[ $in['formato'] ] ) ? $in['formato'] : $p['formato'];
	$d['cor']     = isset( $in['cor'], athis_sx_cores()[ $in['cor'] ] ) ? $in['cor'] : $p['cor'];
	$d['onde']    = isset( $in['onde'], athis_sx_lugares()[ $in['onde'] ] ) ? $in['onde'] : $p['onde'];
	$d['fundo']   = ( isset( $in['fundo'] ) && isset( athis_sx_fundos()[ $in['fundo'] ] ) ) ? $in['fundo'] : '';
	$d['lado']    = ( isset( $in['lado'] ) && 'esq' === $in['lado'] ) ? 'esq' : 'dir';
	$d['ativo']   = ! empty( $in['ativo'] ) ? '1' : '0';

	$d['titulo']   = mb_substr( sanitize_text_field( $in['titulo'] ?? '' ), 0, 120 );
	$d['etiqueta'] = mb_substr( sanitize_text_field( $in['etiqueta'] ?? '' ), 0, 40 );
	$d['texto']    = mb_substr( sanitize_textarea_field( $in['texto'] ?? '' ), 0, 800 );
	$d['botao']    = mb_substr( sanitize_text_field( $in['botao'] ?? '' ), 0, 40 );
	$d['alt']      = mb_substr( sanitize_text_field( $in['alt'] ?? '' ), 0, 160 );
	$d['link']     = esc_url_raw( trim( $in['link'] ?? '' ) );
	$d['qtd']      = max( 1, min( 12, (int) ( $in['qtd'] ?? $p['qtd'] ) ) );
	$d['ordem']    = max( 0, min( 999, (int) ( $in['ordem'] ?? $p['ordem'] ) ) );

	// Linhas repetidas: até 6 números e 8 etapas; linha toda vazia é descartada
	$d['num'] = array();
	foreach ( array_slice( is_array( $in['num'] ?? null ) ? $in['num'] : array(), 0, 6 ) as $l ) {
		$l = is_array( $l ) ? $l : array();
		$a = mb_substr( sanitize_text_field( $l['a'] ?? '' ), 0, 14 );
		$b = mb_substr( sanitize_text_field( $l['b'] ?? '' ), 0, 60 );
		if ( '' !== $a || '' !== $b ) {
			$d['num'][] = array( 'a' => $a, 'b' => $b );
		}
	}
	$d['eta'] = array();
	foreach ( array_slice( is_array( $in['eta'] ?? null ) ? $in['eta'] : array(), 0, 8 ) as $l ) {
		$l = is_array( $l ) ? $l : array();
		$a = mb_substr( sanitize_text_field( $l['a'] ?? '' ), 0, 80 );
		$b = mb_substr( sanitize_text_field( $l['b'] ?? '' ), 0, 200 );
		$c = esc_url_raw( trim( $l['c'] ?? '' ), array( 'http', 'https' ) );
		if ( '' !== $a || '' !== $b ) {
			$d['eta'][] = array( 'a' => $a, 'b' => $b, 'c' => $c );
		}
	}

	// A imagem precisa ser mesmo uma imagem da biblioteca de mídia
	$img = absint( $in['imagem_id'] ?? 0 );
	$d['imagem_id'] = ( $img && wp_attachment_is_image( $img ) ) ? $img : 0;

	return $d;
}

/* Todas as seções salvas, na ordem de exibição */
function athis_sx_todas() {
	static $cache = null;
	if ( null === $cache ) {
		$cache = array();
		$posts = get_posts( array(
			'post_type'      => 'athis_secao',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
		) );
		foreach ( $posts as $p ) {
			$cache[] = athis_sx_dados( $p );
		}
	}
	return $cache;
}

/* Só as ativas (é o que o site público mostra) */
function athis_sx_ativas() {
	return array_values( array_filter( athis_sx_todas(), function ( $d ) {
		return '1' === $d['ativo'];
	} ) );
}

/* ------------------------------------------------------------------
 * Desenho de uma seção (usado na página inicial e na prévia do painel)
 * ---------------------------------------------------------------- */
function athis_sx_html( $d, $previa = false ) {
	if ( $previa ) { // campo vazio na prévia mostra o exemplo, para ver onde cada texto aparece
		foreach ( athis_sx_exemplo( $d['formato'] ) as $k => $v ) {
			if ( isset( $d[ $k ] ) && ( '' === $d[ $k ] || array() === $d[ $k ] ) ) {
				$d[ $k ] = $v;
			}
		}
	}
	$sobe   = $previa ? '' : ' sobe'; // a animação de entrada só vale no site de verdade
	$titulo = '' !== $d['titulo'] ? $d['titulo'] : ( $previa ? 'Título da seção' : '' );
	if ( '' === $titulo ) {
		return '';
	}
	$id_html = $d['id'] ? 'secao-' . (int) $d['id'] : 'secao-nova';
	// Fundo: automático = cor suave no texto com imagem e branco na chamada (a faixa já é colorida)
	$fundo   = $d['fundo'] ? $d['fundo'] : ( 'chamada' === $d['formato'] ? 'branco' : 'tom' );
	$faixa   = '<div class="secao-faixa" aria-hidden="true"></div>'; // separador padrão antes de toda seção nova
	$etiqueta = $d['etiqueta'] ? '<span class="tag">' . esc_html( $d['etiqueta'] ) . '</span>' : '';
	$texto    = $d['texto'] ? '<div class="secao-corpo"><p>' . nl2br( esc_html( $d['texto'] ) ) . '</p></div>' : '';

	if ( athis_sx_gera_itens( $d ) ) {
		return athis_ix_secao_html( $d, $previa, $fundo, $faixa, $etiqueta, $texto, $sobe, $id_html, $titulo );
	}

	if ( 'numeros' === $d['formato'] || 'etapas' === $d['formato'] ) {
		$miolo = athis_sx_linhas_html( $d, $sobe );
		if ( '' === $miolo ) {
			return ''; // sem nenhuma linha preenchida, a seção não aparece (evita bloco vazio)
		}
		return '<section class="secao-extra secao-linhas secao-' . esc_attr( $d['formato'] ) . ' fundo-' . esc_attr( $fundo ) . ' ' . esc_attr( $d['cor'] ) . '" id="' . esc_attr( $id_html ) . '" aria-labelledby="' . esc_attr( $id_html ) . '-t">' . $faixa . '<div class="container"><div class="secao-cab' . $sobe . '">' . $etiqueta . '<h2 class="section-title" id="' . esc_attr( $id_html ) . '-t">' . esc_html( $titulo ) . '</h2>' . $texto . '</div>' . $miolo . '</div></section>';
	}

	if ( 'chamada' === $d['formato'] ) {
		$botao = ( $d['botao'] && $d['link'] )
			? '<a class="btn secao-btn" href="' . esc_url( $d['link'] ) . '">' . esc_html( $d['botao'] ) . '</a>'
			: ( $previa && $d['botao'] ? '<span class="btn secao-btn">' . esc_html( $d['botao'] ) . '</span>' : '' );
		return '<section class="secao-extra secao-chamada fundo-' . esc_attr( $fundo ) . ' ' . esc_attr( $d['cor'] ) . '" id="' . esc_attr( $id_html ) . '" aria-labelledby="' . esc_attr( $id_html ) . '-t">' . $faixa . '<div class="container"><div class="secao-chamada-in' . $sobe . '"><div class="secao-chamada-txt">' . $etiqueta . '<h2 class="section-title" id="' . esc_attr( $id_html ) . '-t">' . esc_html( $titulo ) . '</h2>' . $texto . '</div>' . $botao . '</div></div></section>';
	}

	// Texto com imagem (o botão é opcional: só aparece com texto e link; na prévia basta o texto)
	$botao = ( $d['botao'] && $d['link'] )
		? '<a class="btn secao-btn" href="' . esc_url( $d['link'] ) . '">' . esc_html( $d['botao'] ) . '</a>'
		: ( $previa && $d['botao'] ? '<span class="btn secao-btn">' . esc_html( $d['botao'] ) . '</span>' : '' );
	$botao = $botao ? '<div class="secao-acao">' . $botao . '</div>' : '';
	$img = '';
	if ( $d['imagem_id'] ) {
		$img = '<figure class="secao-img' . $sobe . '">' . wp_get_attachment_image( $d['imagem_id'], 'large', false, array( 'alt' => $d['alt'], 'loading' => 'lazy' ) ) . '</figure>';
	} elseif ( $previa ) {
		$img = '<figure class="secao-img secao-img-vazia' . $sobe . '"><span>Imagem</span></figure>';
	}
	$classe = 'secao-grade' . ( 'esq' === $d['lado'] ? ' img-esq' : '' ) . ( $img ? '' : ' sem-img' );
	return '<section class="secao-extra secao-texto-imagem fundo-' . esc_attr( $fundo ) . ' ' . esc_attr( $d['cor'] ) . '" id="' . esc_attr( $id_html ) . '" aria-labelledby="' . esc_attr( $id_html ) . '-t">' . $faixa . '<div class="container"><div class="' . esc_attr( $classe ) . '"><div class="secao-txt' . $sobe . '">' . $etiqueta . '<h2 class="section-title" id="' . esc_attr( $id_html ) . '-t">' . esc_html( $titulo ) . '</h2>' . $texto . $botao . '</div>' . $img . '</div></div></section>';
}

/* Miolo dos formatos "números" e "etapas" (as linhas ficam na própria seção) */
function athis_sx_linhas_html( $d, $sobe ) {
	$html = '';
	if ( 'numeros' === $d['formato'] ) {
		foreach ( $d['num'] as $l ) {
			$html .= '<li class="num-item' . $sobe . '"><strong class="num-valor">' . esc_html( $l['a'] ) . '</strong><span class="num-leg">' . esc_html( $l['b'] ) . '</span></li>';
		}
		return $html ? '<ul class="num-grid">' . $html . '</ul>' : '';
	}
	$n = 0;
	foreach ( $d['eta'] as $l ) {
		$n++;
		$link  = $l['c'] ? '<a class="etapa-link" href="' . esc_url( $l['c'] ) . '">Abrir →</a>' : '';
		$html .= '<li class="etapa' . $sobe . '"><span class="etapa-n" aria-hidden="true">' . (int) $n . '</span><div class="etapa-txt"><h3>' . esc_html( $l['a'] ) . '</h3>' . ( $l['b'] ? '<p>' . esc_html( $l['b'] ) . '</p>' : '' ) . $link . '</div></li>';
	}
	return $html ? '<ol class="etapas">' . $html . '</ol>' : '';
}

/* Mostra, na página inicial, as seções ativas que ficam depois de um certo bloco */
function athis_sx_exibir( $onde ) {
	foreach ( athis_sx_ativas() as $d ) {
		if ( $d['onde'] === $onde ) {
			echo athis_sx_html( $d ); // phpcs:ignore WordPress.Security.EscapeOutput -- montado com esc_* em athis_sx_html()
		}
	}
}

/* ------------------------------------------------------------------
 * Painel: Seções do site > Criar seções
 * ---------------------------------------------------------------- */
add_action( 'admin_menu', function () {
	// O 1º item do submenu repete a tela principal com um nome mais claro
	add_submenu_page( ATHIS_SECOES_PAGINA, 'Textos das seções', '&gt;&gt; Seções principais', 'edit_others_posts', ATHIS_SECOES_PAGINA, 'athis_secoes_tela' );
	add_submenu_page( ATHIS_SECOES_PAGINA, 'Criar seções', '&gt;&gt; Seções personalizadas', 'edit_others_posts', ATHIS_SX_PAGINA, 'athis_sx_tela' );
}, 20 );

function athis_sx_url( $args = array() ) {
	return add_query_arg( array_merge( array( 'page' => ATHIS_SX_PAGINA ), $args ), admin_url( 'admin.php' ) );
}

/* Itens (PDF, foto, texto) de uma seção: cadastrados na própria tela da seção */
function athis_sx_url_itens( $id ) {
	return athis_sx_url( array( 'modo' => 'editar', 'id' => (int) $id ) ) . '#athis-sx-itens';
}

function athis_sx_url_acao( $acao, $id, $lista = array() ) {
	return wp_nonce_url(
		add_query_arg( array_merge( array( 'action' => 'athis_sx_acao', 'acao' => $acao, 'id' => $id ), $lista ? array( 'rl' => $lista ) : array() ), admin_url( 'admin-post.php' ) ),
		'athis_sx_' . $acao . '_' . $id
	);
}

function athis_sx_tela() {
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}
	athis_sx_estilo();
	$modo = isset( $_GET['modo'] ) ? sanitize_key( wp_unslash( $_GET['modo'] ) ) : '';
	echo '<div class="wrap athis-sx">';
	echo '<h1>Criar seções</h1>';

	$msgs = array(
		'salva'      => 'Seção salva.',
		'ativada'    => 'Seção ativada: já aparece no site.',
		'desativada' => 'Seção desativada: saiu do site, mas continua guardada aqui.',
		'removida'   => 'Seção removida.',
		'duplicada'  => 'Cópia criada, desativada. Ajuste os textos e ative quando quiser.',
		'item'           => 'Seção salva e item adicionado: já aparece no site.',
		'item_publicado' => 'Item ativado: já aparece no site.',
		'item_desativado' => 'Item desativado: saiu do site, mas continua guardado.',
		'item_removido'  => 'Item removido (foi para a lixeira).',
		'comitens'   => 'Esta seção ainda tem itens. Para tirá-la do site sem perder nada, use Desativar. Para remover de vez, remova antes os itens em Novo conteúdo.',
	);
	$msg = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';
	if ( isset( $msgs[ $msg ] ) ) {
		echo '<div class="notice ' . ( 'comitens' === $msg ? 'notice-error' : 'notice-success' ) . ' is-dismissible"><p>' . esc_html( $msgs[ $msg ] ) . '</p></div>';
	}
	$erro_item = get_transient( 'athis_form_erro_' . get_current_user_id() ); // erro ao enviar o PDF ou a foto de um item
	if ( $erro_item ) {
		delete_transient( 'athis_form_erro_' . get_current_user_id() );
		echo '<div class="notice notice-error"><p>' . esc_html( $erro_item ) . '</p></div>';
	}
	if ( isset( $_GET['erro'] ) ) {
		echo '<div class="notice notice-error"><p>Dê um título à seção para poder salvar.</p></div>';
	}

	if ( 'nova' === $modo ) {
		athis_sx_formulario( array_merge( athis_sx_padrao(), array( 'id' => 0 ) ) );
	} elseif ( 'editar' === $modo ) {
		$post = get_post( absint( $_GET['id'] ?? 0 ) );
		if ( $post && 'athis_secao' === $post->post_type ) {
			athis_sx_formulario( athis_sx_dados( $post ) );
		} else {
			echo '<p>Seção não encontrada. <a href="' . esc_url( athis_sx_url() ) . '">Voltar à lista</a>.</p>';
		}
	} else {
		athis_sx_lista();
	}
	echo '</div>';
}

/* Filtros da lista (formato, onde aparece, situação, busca, página): só valores conhecidos passam */
function athis_sx_filtros( $bruto = null ) {
	$bruto = is_array( $bruto ) ? $bruto : $_GET; // phpcs:ignore WordPress.Security.NonceVerification -- só leitura de filtros
	$bruto = wp_unslash( $bruto );
	$f     = array();
	$fmt   = sanitize_key( $bruto['formato'] ?? '' );
	if ( $fmt && isset( athis_sx_formatos()[ $fmt ] ) ) {
		$f['formato'] = $fmt;
	}
	$onde = sanitize_key( $bruto['onde'] ?? '' );
	if ( $onde && isset( athis_sx_lugares()[ $onde ] ) ) {
		$f['onde'] = $onde;
	}
	$estado = sanitize_key( $bruto['estado'] ?? '' );
	if ( in_array( $estado, array( 'ativa', 'inativa' ), true ) ) {
		$f['estado'] = $estado;
	}
	$busca = sanitize_text_field( $bruto['s'] ?? '' );
	if ( '' !== $busca ) {
		$f['s'] = $busca;
	}
	$pag = absint( $bruto['pag'] ?? 0 );
	if ( $pag > 1 ) {
		$f['pag'] = $pag;
	}
	return $f;
}

/* Seções que passam pelos filtros */
function athis_sx_filtrar( $todas, $f ) {
	return array_values( array_filter( $todas, function ( $d ) use ( $f ) {
		if ( isset( $f['formato'] ) && $d['formato'] !== $f['formato'] ) {
			return false;
		}
		if ( isset( $f['onde'] ) && $d['onde'] !== $f['onde'] ) {
			return false;
		}
		if ( isset( $f['estado'] ) && ( '1' === $d['ativo'] ) !== ( 'ativa' === $f['estado'] ) ) {
			return false;
		}
		if ( isset( $f['s'] ) && false === mb_stripos( $d['titulo'] . ' ' . $d['etiqueta'], $f['s'] ) ) {
			return false;
		}
		return true;
	} ) );
}

function athis_sx_lista() {
	$todas = athis_sx_todas();
	echo '<p>Crie blocos novos para a página inicial sem mexer em código. Uma seção <strong>desativada</strong> some do site mas fica guardada, para ser reaproveitada (por exemplo, um evento que se repete todo ano). Para textos que já existem no site (títulos e legendas), use <a href="' . esc_url( admin_url( 'admin.php?page=' . ATHIS_SECOES_PAGINA ) ) . '">Textos das seções</a>.</p>';
	echo '<p><a class="button button-primary" href="' . esc_url( athis_sx_url( array( 'modo' => 'nova' ) ) ) . '">+ Nova seção</a></p>';

	if ( ! $todas ) {
		echo '<p class="description">Nenhuma seção criada ainda.</p>';
		return;
	}
	$formatos = athis_sx_formatos();
	$lugares  = athis_sx_lugares();
	$f        = athis_sx_filtros();
	$sem_pag  = array_diff_key( $f, array( 'pag' => 1 ) );
	$com      = function ( $mudar ) use ( $sem_pag ) { // endereço da lista com um filtro trocado (e de volta à página 1)
		$a = array_merge( $sem_pag, $mudar );
		return athis_sx_url( array_filter( $a, function ( $v ) { return '' !== $v && null !== $v; } ) );
	};

	// Abas por formato (contam respeitando os outros filtros)
	echo '<h2 class="nav-tab-wrapper athis-sx-abas">';
	printf( '<a class="nav-tab%s" href="%s">Todas <small>(%d)</small></a>', isset( $f['formato'] ) ? '' : ' nav-tab-active', esc_url( $com( array( 'formato' => null ) ) ), count( athis_sx_filtrar( $todas, array_diff_key( $f, array( 'formato' => 1 ) ) ) ) );
	foreach ( $formatos as $chave => $fm ) {
		printf( '<a class="nav-tab%s" href="%s">%s <small>(%d)</small></a>', ( $f['formato'] ?? '' ) === $chave ? ' nav-tab-active' : '', esc_url( $com( array( 'formato' => $chave ) ) ), esc_html( $fm['nome'] ), count( athis_sx_filtrar( $todas, array_merge( $f, array( 'formato' => $chave ) ) ) ) );
	}
	echo '</h2>';

	// Filtros: onde aparece e situação
	$linha = function ( $rotulo, $param, $opcoes ) use ( $f, $todas, $com ) {
		echo '<ul class="subsubsub athis-sx-filtro"><li class="athis-sx-rot">' . esc_html( $rotulo ) . ' </li>';
		$partes = array();
		$atual  = $f[ $param ] ?? '';
		$partes[] = sprintf( '<li><a href="%s"%s>Todos <span class="count">(%d)</span></a>', esc_url( $com( array( $param => null ) ) ), '' === $atual ? ' class="current"' : '', count( athis_sx_filtrar( $todas, array_diff_key( $f, array( $param => 1 ) ) ) ) );
		foreach ( $opcoes as $chave => $nome ) {
			$partes[] = sprintf( '<li><a href="%s"%s>%s <span class="count">(%d)</span></a>', esc_url( $com( array( $param => $chave ) ) ), $atual === $chave ? ' class="current"' : '', esc_html( $nome ), count( athis_sx_filtrar( $todas, array_merge( $f, array( $param => $chave ) ) ) ) );
		}
		echo implode( ' | </li>', $partes ) . '</li></ul><br class="clear">';
	};
	$linha( 'Onde aparece:', 'onde', $lugares );
	$linha( 'Situação:', 'estado', array( 'ativa' => 'Ativas', 'inativa' => 'Inativas' ) );

	// Busca
	echo '<form method="get" class="athis-sx-busca"><input type="hidden" name="page" value="' . esc_attr( ATHIS_SX_PAGINA ) . '">';
	foreach ( array( 'formato', 'onde', 'estado' ) as $k ) {
		if ( isset( $f[ $k ] ) ) {
			echo '<input type="hidden" name="' . esc_attr( $k ) . '" value="' . esc_attr( $f[ $k ] ) . '">';
		}
	}
	echo '<input type="search" name="s" value="' . esc_attr( $f['s'] ?? '' ) . '" placeholder="Buscar pelo título"> <button class="button">Buscar</button>';
	if ( isset( $f['s'] ) ) {
		echo ' <a href="' . esc_url( $com( array( 's' => null ) ) ) . '">Limpar busca</a>';
	}
	echo '</form>';

	$lista = athis_sx_filtrar( $todas, $f );
	$por   = 15;
	$total = count( $lista );
	$paginas = max( 1, (int) ceil( $total / $por ) );
	$pag   = min( $f['pag'] ?? 1, $paginas );
	$lista = array_slice( $lista, ( $pag - 1 ) * $por, $por );
	$volta = array_diff_key( $f, array( 'pag' => 1 ) );
	$volta = $pag > 1 ? array_merge( $volta, array( 'pag' => $pag ) ) : $volta;

	if ( ! $lista ) {
		echo '<p class="description" style="margin-top:1rem">Nenhuma seção neste filtro. <a href="' . esc_url( athis_sx_url() ) . '">Ver todas</a></p>';
	} else {
		echo '<table class="widefat striped athis-sx-tabela"><thead><tr><th>Seção</th><th>Formato</th><th>Onde aparece</th><th>Situação</th><th>Ações</th></tr></thead><tbody>';
		foreach ( $lista as $d ) {
			$ativa = '1' === $d['ativo'];
			printf(
				'<tr class="%s"><td><strong><a href="%s">%s</a></strong></td><td>%s</td><td>%s</td><td><span class="athis-sx-sit %s">%s</span></td><td class="athis-sx-acoes"><a href="%s">Editar</a>%s · <a href="%s">%s</a> · <a href="%s">Duplicar</a> · <a href="%s" class="athis-sx-remover" data-titulo="%s">Remover</a></td></tr>',
				$ativa ? '' : 'inativa',
				esc_url( athis_sx_url( array( 'modo' => 'editar', 'id' => $d['id'] ) ) ),
				esc_html( $d['titulo'] ),
				esc_html( ( $formatos[ $d['formato'] ]['nome'] ?? $d['formato'] ) . ( athis_sx_gera_itens( $d ) ? ' · ' . athis_ix_contar( $d['id'] ) . ' itens' : '' ) ),
				esc_html( $lugares[ $d['onde'] ] ?? '' ),
				$ativa ? 'on' : 'off',
				$ativa ? 'Ativa' : 'Inativa',
				esc_url( athis_sx_url( array( 'modo' => 'editar', 'id' => $d['id'] ) ) ),
				athis_sx_gera_itens( $d ) ? ' · <a href="' . esc_url( athis_sx_url_itens( $d['id'] ) ) . '"><strong>+ Adicionar item</strong></a>' : '',
				esc_url( athis_sx_url_acao( $ativa ? 'desativar' : 'ativar', $d['id'], $volta ) ),
				$ativa ? 'Desativar' : 'Ativar',
				esc_url( athis_sx_url_acao( 'duplicar', $d['id'], $volta ) ),
				esc_url( athis_sx_url_acao( 'remover', $d['id'], $volta ) ),
				esc_attr( $d['titulo'] )
			);
		}
		echo '</tbody></table>';
	}

	if ( $paginas > 1 ) {
		$links = paginate_links( array(
			'base'      => add_query_arg( 'pag', '%#%', $com( array() ) ),
			'format'    => '',
			'current'   => $pag,
			'total'     => $paginas,
			'prev_text' => '&laquo;',
			'next_text' => '&raquo;',
		) );
		echo '<div class="tablenav"><div class="tablenav-pages"><span class="displaying-num">' . (int) $total . ' seções</span> ' . $links . '</div></div>';
	}
	?>
	<style>
		.athis-sx-abas { max-width: 1100px; }
		.athis-sx-abas small { color: #787c82; font-weight: 400; }
		.athis-sx-filtro { float: none; display: block; margin: 8px 0 0; }
		.athis-sx-filtro .athis-sx-rot { font-weight: 600; margin-right: 4px; }
		.athis-sx-busca { margin: 12px 0; }
	</style>
	<script>
	document.querySelectorAll('.athis-sx-remover').forEach(function (a) {
		a.addEventListener('click', function (e) {
			if (!confirm('Remover a seção "' + a.getAttribute('data-titulo') + '" de vez? Para só tirar do site, use Desativar.')) { e.preventDefault(); }
		});
	});
	</script>
	<?php
}

/* Uma linha do formulário: aparece só nos formatos indicados */
function athis_sx_linha( $rotulo, $campo, $formatos = '', $ajuda = '' ) {
	echo '<p class="athis-sx-campo"' . ( $formatos ? ' data-formatos="' . esc_attr( $formatos ) . '"' : '' ) . '><label><strong>' . esc_html( $rotulo ) . '</strong>';
	echo $campo; // phpcs:ignore WordPress.Security.EscapeOutput -- montado com esc_* pelo chamador
	echo '</label>';
	if ( $ajuda ) {
		echo '<span class="description">' . esc_html( $ajuda ) . '</span>';
	}
	echo '</p>';
}

function athis_sx_formulario( $d ) {
	wp_enqueue_media();
	$formatos = athis_sx_formatos();
	$img_url  = $d['imagem_id'] ? wp_get_attachment_image_url( $d['imagem_id'], 'medium' ) : '';

	echo '<p><a href="' . esc_url( athis_sx_url() ) . '">&larr; Voltar à lista</a></p>';
	echo '<div class="athis-sx-colunas">';
	echo '<form class="athis-sx-form" id="athis-sx-form" method="post" enctype="multipart/form-data" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	echo '<input type="hidden" name="action" value="athis_sx_salvar"><input type="hidden" name="id" value="' . (int) $d['id'] . '">';
	wp_nonce_field( 'athis_sx_salvar' );

	// Formato
	$opts = '';
	foreach ( $formatos as $chave => $f ) {
		$opts .= '<option value="' . esc_attr( $chave ) . '"' . selected( $d['formato'], $chave, false ) . '>' . esc_html( $f['nome'] ) . '</option>';
	}
	athis_sx_linha( 'Formato', '<select name="d[formato]" id="athis-sx-formato">' . $opts . '</select>' );
	echo '<p class="description" id="athis-sx-formato-ajuda"></p>';

	athis_sx_linha( 'Etiqueta (opcional)', '<input type="text" name="d[etiqueta]" maxlength="40" class="widefat" value="' . esc_attr( $d['etiqueta'] ) . '">', '', 'Palavra curta acima do título. Ex.: "Evento anual".' );
	athis_sx_linha( 'Título', '<input type="text" name="d[titulo]" maxlength="120" class="widefat" required value="' . esc_attr( $d['titulo'] ) . '">' );
	athis_sx_linha( 'Texto', '<textarea name="d[texto]" rows="5" maxlength="800" class="widefat">' . esc_textarea( $d['texto'] ) . '</textarea>', '', 'Até 800 caracteres. Linha em branco separa parágrafos.' );

	// Linhas dos formatos "números" e "etapas" (campo vazio = linha ignorada)
	echo '<div class="athis-sx-campo" data-formatos="numeros"><strong>Números (até 6)</strong><span class="description">Deixe vazia a linha que não for usar.</span>';
	$ex = athis_sx_linhas_exemplo( 'numeros' );
	$vis = max( 3, count( $d['num'] ) ); // 3 linhas à mostra (ou mais, se já há preenchidas); o resto abre no botão
	for ( $i = 0; $i < 6; $i++ ) {
		$l = $d['num'][ $i ] ?? array( 'a' => '', 'b' => '' );
		echo '<div class="athis-sx-linha2' . ( $i >= $vis ? ' athis-sx-extra" hidden data-x="' : '' ) . '"><input type="text" name="d[num][' . $i . '][a]" maxlength="14" placeholder="' . esc_attr( isset( $ex[ $i ] ) ? 'Ex.: ' . $ex[ $i ]['a'] : '' ) . '" value="' . esc_attr( $l['a'] ) . '" aria-label="Número ' . ( $i + 1 ) . '"><input type="text" name="d[num][' . $i . '][b]" maxlength="60" placeholder="' . esc_attr( isset( $ex[ $i ] ) ? 'Ex.: ' . $ex[ $i ]['b'] : '' ) . '" value="' . esc_attr( $l['b'] ) . '" aria-label="Legenda ' . ( $i + 1 ) . '"></div>';
	}
	echo '<p><button type="button" class="button athis-sx-mais"' . ( $vis >= 6 ? ' hidden' : '' ) . '>+ Adicionar número</button></p>';
	echo '</div>';
	echo '<div class="athis-sx-campo" data-formatos="etapas"><strong>Etapas (até 8)</strong><span class="description">Título, texto curto e, se quiser, um link (https://...). Deixe vazia a linha que não for usar. A numeração é automática.</span>';
	$ex = athis_sx_linhas_exemplo( 'etapas' );
	$vis = max( 3, count( $d['eta'] ) );
	for ( $i = 0; $i < 8; $i++ ) {
		$l = $d['eta'][ $i ] ?? array( 'a' => '', 'b' => '', 'c' => '' );
		echo '<div class="athis-sx-linha3' . ( $i >= $vis ? ' athis-sx-extra" hidden data-x="' : '' ) . '"><b>' . ( $i + 1 ) . '</b><input type="text" name="d[eta][' . $i . '][a]" maxlength="80" placeholder="' . esc_attr( isset( $ex[ $i ] ) ? 'Ex.: ' . $ex[ $i ]['a'] : '' ) . '" value="' . esc_attr( $l['a'] ) . '" aria-label="Título da etapa ' . ( $i + 1 ) . '"><input type="text" name="d[eta][' . $i . '][b]" maxlength="200" placeholder="' . esc_attr( isset( $ex[ $i ] ) ? 'Ex.: ' . $ex[ $i ]['b'] : '' ) . '" value="' . esc_attr( $l['b'] ) . '" aria-label="Texto da etapa ' . ( $i + 1 ) . '"><input type="url" name="d[eta][' . $i . '][c]" placeholder="Link (opcional)" value="' . esc_attr( $l['c'] ) . '" aria-label="Link da etapa ' . ( $i + 1 ) . '"></div>';
	}
	echo '<p><button type="button" class="button athis-sx-mais"' . ( $vis >= 8 ? ' hidden' : '' ) . '>+ Adicionar etapa</button></p>';
	echo '</div>';

	// Imagem (formato texto com imagem)
	echo '<div class="athis-sx-campo" data-formatos="texto_imagem"><strong>Imagem</strong>';
	echo '<input type="hidden" name="d[imagem_id]" id="athis-sx-img-id" value="' . (int) $d['imagem_id'] . '">';
	echo '<div id="athis-sx-img-previa">' . ( $img_url ? '<img src="' . esc_url( $img_url ) . '" alt="">' : '' ) . '</div>';
	echo '<button type="button" class="button" id="athis-sx-img-escolher">Escolher imagem</button> <button type="button" class="button-link" id="athis-sx-img-tirar"' . ( $d['imagem_id'] ? '' : ' hidden' ) . '>Remover imagem</button></div>';
	athis_sx_linha( 'Descrição da imagem', '<input type="text" name="d[alt]" maxlength="160" class="widefat" value="' . esc_attr( $d['alt'] ) . '">', 'texto_imagem', 'Frase curta que descreve a foto para quem não consegue vê-la (leitores de tela).' );
	athis_sx_linha( 'Lado da imagem', '<select name="d[lado]"><option value="dir"' . selected( $d['lado'], 'dir', false ) . '>Direita</option><option value="esq"' . selected( $d['lado'], 'esq', false ) . '>Esquerda</option></select>', 'texto_imagem' );

	// Botão (formato chamada)
	athis_sx_linha( 'Texto do botão', '<input type="text" name="d[botao]" maxlength="40" class="widefat" value="' . esc_attr( $d['botao'] ) . '">', 'texto_imagem chamada cards documentos', 'Texto com imagem e chamada: o texto do botão (ex.: "Quero participar"); sem texto, não há botão. Cards e documentos: o botão para a página da seção (em branco: "Ver todos").' );
	athis_sx_linha( 'Quantos itens na página inicial', '<input type="number" name="d[qtd]" min="1" max="12" value="' . (int) $d['qtd'] . '" class="small-text">', 'cards documentos', 'Os mais recentes aparecem na página inicial; os demais ficam na página da seção.' );
	athis_sx_itens_box( $d ); // itens da seção (cards e documentos): lista e cadastro aqui mesmo
	athis_sx_linha( 'Link do botão', '<input type="url" name="d[link]" class="widefat" placeholder="https://..." value="' . esc_attr( $d['link'] ) . '">', 'texto_imagem chamada', 'Para onde o botão leva. Sem link, o botão não aparece no site.' );

	// Aparência e lugar
	$cores = '';
	foreach ( athis_sx_cores() as $chave => $nome ) {
		$cores .= '<option value="' . esc_attr( $chave ) . '"' . selected( $d['cor'], $chave, false ) . '>' . esc_html( $nome ) . '</option>';
	}
	athis_sx_linha( 'Cor', '<select name="d[cor]">' . $cores . '</select>' );
	$fundos = '';
	foreach ( athis_sx_fundos() as $chave => $nome ) {
		$fundos .= '<option value="' . esc_attr( $chave ) . '"' . selected( $d['fundo'], $chave, false ) . '>' . esc_html( $nome ) . '</option>';
	}
	athis_sx_linha( 'Fundo da seção', '<select name="d[fundo]">' . $fundos . '</select>' );
	$lugares = '';
	foreach ( athis_sx_lugares() as $chave => $nome ) {
		$lugares .= '<option value="' . esc_attr( $chave ) . '"' . selected( $d['onde'], $chave, false ) . '>' . esc_html( $nome ) . '</option>';
	}
	athis_sx_linha( 'Onde aparece na página inicial', '<select name="d[onde]">' . $lugares . '</select>' );
	athis_sx_linha( 'Ordem', '<input type="number" name="d[ordem]" min="0" max="999" value="' . (int) $d['ordem'] . '" class="small-text">', '', 'Se duas seções ficam no mesmo lugar, a de número menor aparece primeiro.' );
	echo '<p><label><input type="checkbox" name="d[ativo]" value="1"' . checked( $d['ativo'], '1', false ) . '> <strong>Seção ativa</strong> (aparece no site)</label></p>';

	submit_button( $d['id'] ? 'Salvar seção' : 'Criar seção' );
	echo '</form>';

	echo '<div class="athis-sx-previa"><h3>Prévia ao vivo</h3><p class="description">É assim que a seção aparece no site. Atualiza enquanto você digita, mas só vale depois de salvar.</p>';
	echo '<div class="athis-sx-frame" id="athis-sx-frame"><iframe id="athis-sx-iframe" title="Prévia da seção" scrolling="no"></iframe></div></div>';
	echo '</div>';
	athis_sx_script( wp_create_nonce( 'athis_sx_previa' ), wp_list_pluck( $formatos, 'ajuda' ), array_map( 'athis_sx_exemplo', array_keys( $formatos ) ) );
}

/* Itens da seção (cards e documentos): lista dos já cadastrados e campos para adicionar um novo, tudo nesta tela.
 * O item novo é criado quando se clica em "Salvar seção" (athis_sx_salvar chama athis_ix_processar). */
function athis_sx_itens_box( $d ) {
	echo '<div class="athis-sx-itens" id="athis-sx-itens" data-formatos="cards documentos"><h3>Itens desta seção</h3>';
	if ( $d['id'] ) {
		$itens = get_posts( array(
			'post_type'      => 'athis_item',
			'post_status'    => array( 'publish', 'pending', 'draft' ),
			'posts_per_page' => 50,
			'meta_key'       => '_athis_secao_id',
			'meta_value'     => (int) $d['id'],
			'orderby'        => 'date',
			'order'          => 'DESC',
		) );
		if ( $itens ) {
			$estados = array( 'publish' => 'No site', 'pending' => 'Aguardando revisão', 'draft' => 'Desativado' );
			echo '<table class="widefat striped"><thead><tr><th>Título</th><th>Estado</th><th>Ações</th></tr></thead><tbody>';
			foreach ( $itens as $it ) {
				$per = athis_meta( $it->ID, 'periodo' );
				$arq = athis_pdf_url( $it->ID ) ? ' · PDF' : ( athis_meta( $it->ID, 'link_externo' ) ? ' · link' : '' );
				echo '<tr><td><strong>' . esc_html( $it->post_title ) . '</strong>' . ( $per ? ' <em>(' . esc_html( $per ) . ')</em>' : '' ) . '<br><span class="description">' . esc_html( ltrim( $arq, ' ·' ) ) . '</span></td>';
				echo '<td>' . esc_html( $estados[ $it->post_status ] ?? $it->post_status ) . '</td><td>';
				echo '<a href="' . esc_url( add_query_arg( array( 'page' => 'athis-novo', 'editar' => $it->ID ), admin_url( 'admin.php' ) ) ) . '">Editar</a>';
				if ( 'publish' === $it->post_status ) {
					echo ' · <a href="' . esc_url( athis_form_url_acao( $it->ID, 'desativar', $d['id'] ) ) . '">Desativar</a>';
				} else {
					echo ' · <a href="' . esc_url( athis_form_url_acao( $it->ID, 'publicar', $d['id'] ) ) . '"><strong>Ativar</strong></a>';
				}
				echo ' · <a href="' . esc_url( athis_form_url_acao( $it->ID, 'remover', $d['id'] ) ) . '" onclick="return confirm(\'Remover este item? Ele vai para a lixeira.\');">Remover</a></td></tr>';
			}
			echo '</tbody></table>';
		} else {
			echo '<p class="description">Nenhum item ainda. Sem nenhum item no site, esta seção fica escondida.</p>';
		}
	}
	echo '<div class="athis-sx-novoitem"><strong data-formatos="documentos">Adicionar um documento</strong><strong data-formatos="cards">Adicionar um card</strong>';
	echo '<span class="description" style="display:block;margin:2px 0 8px">Preencha o título e clique em <em>Salvar seção</em>: o item é publicado junto. Deixe em branco para não adicionar agora.</span>';
	athis_sx_linha( 'Título', '<input type="text" name="athis_titulo" maxlength="80" class="widefat" placeholder="Ex.: Edital 01/2026">' );
	athis_sx_linha( 'Resumo curto', '<textarea name="athis_resumo" rows="2" maxlength="220" class="widefat" placeholder="Ex.: Regras e prazos da seleção"></textarea>', '', 'Obrigatório quando há título. Uma ou duas frases.' );
	athis_sx_linha( 'Edição ou período (opcional)', '<input type="text" name="athis_periodo" maxlength="30" class="widefat" placeholder="Ex.: 2026">' );
	athis_sx_linha( 'Arquivo PDF', '<input type="file" name="athis_pdf" accept="application/pdf">', 'documentos', 'Só PDF, até ' . (int) ATHIS_LIMITE_PDF_MB . ' MB.' );
	athis_sx_linha( 'ou link externo', '<input type="url" name="athis_link_externo" class="widefat" placeholder="https://...">', 'documentos', 'Para um documento que está em outro site. O PDF, se houver, tem prioridade.' );
	athis_sx_linha( 'Foto de capa (opcional)', '<input type="file" name="athis_foto" accept="image/jpeg,image/png,image/webp">', 'cards', 'JPG, PNG ou WebP.' );
	athis_sx_linha( 'Texto completo (opcional)', '<textarea name="athis_texto_completo" rows="4" class="widefat"></textarea>', 'cards', 'Aparece na página própria do card. Enter começa um novo parágrafo.' );
	echo '</div></div>';
}

function athis_sx_estilo() {
	?>
	<style>
		.athis-sx-tabela { max-width: 1100px; }
		.athis-sx-tabela tr.inativa td { color: #787c82; }
		.athis-sx-tabela tr.inativa td strong a { color: #787c82; }
		.athis-sx-sit { display: inline-block; padding: 2px 8px; font-size: 12px; font-weight: 600; border-radius: 2px; }
		.athis-sx-sit.on { background: #d5f0d5; color: #0a5c0a; }
		.athis-sx-sit.off { background: #e0e3e7; color: #50575e; }
		.athis-sx-colunas { display: grid; grid-template-columns: minmax(320px, 460px) minmax(0, 1fr); gap: 24px; align-items: start; }
		.athis-sx-campo { margin: 14px 0; }
		.athis-sx-itens { margin: 18px 0; padding: 4px 14px 10px; background: #fff; border-left: 4px solid #F5C800; }
		.athis-sx-itens h3 { margin: 10px 0 8px; }
		.athis-sx-novoitem { margin-top: 14px; padding-top: 6px; border-top: 1px solid #e0e3e7; }
		.athis-sx-campo label { display: block; }
		.athis-sx-campo label > strong, .athis-sx-campo > strong { display: block; margin-bottom: 4px; }
		.athis-sx-campo .description { display: block; margin-top: 3px; }
		.athis-sx-linha2 { display: grid; grid-template-columns: 7rem 1fr; gap: 6px; margin-top: 6px; }
		.athis-sx-linha3 { display: grid; grid-template-columns: 1.5rem 1fr; gap: 4px 6px; margin-top: 8px; padding-top: 8px; border-top: 1px solid #e0e3e7; }
		.athis-sx-linha3 b { grid-row: span 3; align-self: center; text-align: center; }
		.athis-sx-linha2 input, .athis-sx-linha3 input { width: 100%; }
		.athis-sx-extra[hidden], .athis-sx-mais[hidden] { display: none; }
		#athis-sx-img-previa img { max-width: 220px; height: auto; display: block; margin: 6px 0; border: 1px solid #c3c8cf; }
		.athis-sx-previa { position: sticky; top: 42px; }
		.athis-sx-previa h3 { margin: 0 0 4px; }
		.athis-sx-frame { position: relative; overflow: hidden; border: 1px solid #c3c8cf; border-radius: 4px; background: #FFF9E4; }
		.athis-sx-frame iframe { width: 1200px; border: 0; transform-origin: 0 0; background: #FFF9E4; display: block; }
		@media (max-width: 1100px) { .athis-sx-colunas { grid-template-columns: 1fr; } .athis-sx-previa { position: static; } }
	</style>
	<?php
}

function athis_sx_script( $nonce, $ajudas, $exemplos ) {
	?>
	<script>
	(function () {
		var form = document.getElementById('athis-sx-form'), iframe = document.getElementById('athis-sx-iframe'), box = document.getElementById('athis-sx-frame');
		var formato = document.getElementById('athis-sx-formato'), ajudaEl = document.getElementById('athis-sx-formato-ajuda');
		var ajudas = <?php echo wp_json_encode( $ajudas ); ?>, LARG = 1200, tempo = null;
		var exemplos = <?php echo wp_json_encode( array_combine( array_keys( $ajudas ), $exemplos ) ); ?>;

		// Mostra só os campos do formato escolhido
		var aplicaFormato = function () {
			ajudaEl.textContent = ajudas[formato.value] || '';
			// Exemplo em cinza dentro de cada campo (muda conforme o formato)
			var ex = exemplos[formato.value] || {};
			['etiqueta', 'titulo', 'texto', 'botao', 'alt'].forEach(function (k) {
				var c = form.querySelector('[name="d[' + k + ']"]');
				if (c) { c.placeholder = ex[k] ? 'Ex.: ' + ex[k].split('\n')[0] : ''; }
			});
			form.querySelectorAll('[data-formatos]').forEach(function (el) {
				el.hidden = el.getAttribute('data-formatos').split(' ').indexOf(formato.value) === -1;
			});
		};

		// Ajusta o tamanho do iframe (1200px de largura, reduzido para caber na coluna)
		var ajusta = function () {
			var s = box.clientWidth / LARG, doc = iframe.contentDocument;
			var alt = doc && doc.documentElement ? Math.max(180, doc.documentElement.scrollHeight) : 400;
			iframe.style.height = alt + 'px';
			iframe.style.transform = 'scale(' + s + ')';
			box.style.height = Math.round(alt * s) + 'px';
		};
		iframe.addEventListener('load', ajusta);
		window.addEventListener('resize', ajusta);

		var atualiza = function () {
			var dados = new FormData(form);
			dados.delete('athis_pdf'); dados.delete('athis_foto'); // a prévia não precisa dos arquivos
			dados.set('action', 'athis_sx_previa');
			dados.set('_ajax_nonce', <?php echo wp_json_encode( $nonce ); ?>);
			fetch(ajaxurl, { method: 'POST', body: dados, credentials: 'same-origin' })
				.then(function (r) { return r.text(); })
				.then(function (html) { iframe.srcdoc = html; });
		};
		var agenda = function () { clearTimeout(tempo); tempo = setTimeout(atualiza, 350); };
		form.addEventListener('input', agenda);
		form.addEventListener('change', function () { aplicaFormato(); agenda(); });

		// Escolha de imagem pela biblioteca de mídia do WordPress
		var idImg = document.getElementById('athis-sx-img-id'), previa = document.getElementById('athis-sx-img-previa'), tirar = document.getElementById('athis-sx-img-tirar'), quadro = null;
		document.getElementById('athis-sx-img-escolher').addEventListener('click', function () {
			if (!quadro) {
				quadro = wp.media({ title: 'Escolher imagem', button: { text: 'Usar esta imagem' }, library: { type: 'image' }, multiple: false });
				quadro.on('select', function () {
					var a = quadro.state().get('selection').first().toJSON();
					idImg.value = a.id;
					var url = (a.sizes && a.sizes.medium) ? a.sizes.medium.url : a.url;
					previa.innerHTML = '';
					var im = document.createElement('img'); im.src = url; im.alt = ''; previa.appendChild(im);
					tirar.hidden = false;
					agenda();
				});
			}
			quadro.open();
		});
		tirar.addEventListener('click', function () { idImg.value = ''; previa.innerHTML = ''; tirar.hidden = true; agenda(); });

		// "+ Adicionar": abre a próxima linha escondida do grupo (números e etapas)
		form.querySelectorAll('.athis-sx-mais').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var g = btn.closest('.athis-sx-campo'), h = g.querySelector('.athis-sx-extra[hidden]');
				if (h) { h.hidden = false; var i = h.querySelector('input'); if (i) { i.focus(); } }
				if (!g.querySelector('.athis-sx-extra[hidden]')) { btn.hidden = true; }
			});
		});

		aplicaFormato();
		atualiza();
	})();
	</script>
	<?php
}

/* Prévia: devolve uma página mínima com o CSS do tema e a seção montada com o que está no formulário */
add_action( 'wp_ajax_athis_sx_previa', function () {
	check_ajax_referer( 'athis_sx_previa' );
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		wp_die( '', '', 403 );
	}
	$d       = athis_sx_limpar( isset( $_POST['d'] ) && is_array( $_POST['d'] ) ? wp_unslash( $_POST['d'] ) : array() );
	$d['id'] = 0;
	// Item que está sendo digitado na caixa "Adicionar" (e itens já cadastrados da seção): só para a prévia.
	// Basta um dos campos ter texto; o que ainda não foi digitado mostra o exemplo.
	$tit = mb_substr( sanitize_text_field( wp_unslash( $_POST['athis_titulo'] ?? '' ) ), 0, 80 );
	$res = mb_substr( sanitize_textarea_field( wp_unslash( $_POST['athis_resumo'] ?? '' ) ), 0, 220 );
	$per = mb_substr( sanitize_text_field( wp_unslash( $_POST['athis_periodo'] ?? '' ) ), 0, 30 );
	$d['previa_item'] = ( '' === $tit && '' === $res && '' === $per ) ? null : (object) array(
		'ID'           => 0,
		'post_title'   => '' !== $tit ? $tit : 'Título do item',
		'post_excerpt' => '' !== $res ? $res : 'Um resumo curto do que o item apresenta.',
		'post_content' => '',
		'periodo'      => $per,
	);
	$d['itens_id'] = absint( $_POST['id'] ?? 0 );
	header( 'Content-Type: text/html; charset=utf-8' );
	echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="utf-8">';
	echo '<link rel="stylesheet" href="' . esc_url( athis_fonte_url() ) . '">';
	echo '<link rel="stylesheet" href="' . esc_url( get_stylesheet_uri() . '?ver=' . ATHIS_VERSION ) . '">';
	echo '<style>body{margin:0}</style></head><body>';
	echo athis_sx_html( $d, true ); // phpcs:ignore WordPress.Security.EscapeOutput -- montado com esc_* em athis_sx_html()
	echo '</body></html>';
	wp_die();
} );

/* ------------------------------------------------------------------
 * Salvar e ações (ativar, desativar, duplicar, remover)
 * ---------------------------------------------------------------- */
add_action( 'admin_post_athis_sx_salvar', function () {
	check_admin_referer( 'athis_sx_salvar' );
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		wp_die( 'Sem permissão.', 403 );
	}
	$id = absint( $_POST['id'] ?? 0 );
	$d  = athis_sx_limpar( isset( $_POST['d'] ) && is_array( $_POST['d'] ) ? wp_unslash( $_POST['d'] ) : array() );
	if ( '' === $d['titulo'] ) {
		wp_safe_redirect( athis_sx_url( $id ? array( 'modo' => 'editar', 'id' => $id, 'erro' => 1 ) : array( 'modo' => 'nova', 'erro' => 1 ) ) );
		exit;
	}
	$args = array(
		'post_type'   => 'athis_secao',
		'post_status' => 'publish',
		'post_title'  => wp_slash( $d['titulo'] ),
		'menu_order'  => $d['ordem'],
	);
	$existente = $id ? get_post( $id ) : null;
	if ( $existente && 'athis_secao' === $existente->post_type ) {
		$args['ID'] = $id;
		wp_update_post( $args );
	} else {
		$id = wp_insert_post( $args );
	}
	if ( $id && ! is_wp_error( $id ) ) {
		unset( $d['titulo'], $d['ordem'] ); // título e ordem ficam no próprio post
		update_post_meta( $id, '_athis_secao', wp_slash( $d ) );
	}
	if ( $id && ! is_wp_error( $id ) && athis_sx_gera_itens( $d ) ) {
		// Cards e documentos: volta para a própria seção. Se o bloco "Adicionar" veio preenchido, cria o item agora
		$tela = athis_sx_url( array( 'modo' => 'editar', 'id' => (int) $id ) );
		if ( '' !== trim( (string) ( $_POST['athis_titulo'] ?? '' ) ) ) {
			$_POST['athis_publicar'] = '1'; // item novo já entra no site
			athis_ix_processar( (int) $id, array( 'volta' => add_query_arg( 'msg', 'salva', $tela ), 'ok' => add_query_arg( 'msg', 'item', $tela ) ) );
		}
		wp_safe_redirect( add_query_arg( 'msg', 'salva', $tela ) );
		exit;
	}
	wp_safe_redirect( athis_sx_url( array( 'msg' => 'salva' ) ) );
	exit;
} );

add_action( 'admin_post_athis_sx_acao', function () {
	$acao = sanitize_key( wp_unslash( $_GET['acao'] ?? '' ) );
	$id   = absint( $_GET['id'] ?? 0 );
	check_admin_referer( 'athis_sx_' . $acao . '_' . $id );
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		wp_die( 'Sem permissão.', 403 );
	}
	$volta = athis_sx_filtros( isset( $_GET['rl'] ) && is_array( $_GET['rl'] ) ? wp_unslash( $_GET['rl'] ) : array() ); // lista filtrada de onde o usuário veio
	$post  = get_post( $id );
	if ( ! $post || 'athis_secao' !== $post->post_type ) {
		wp_safe_redirect( athis_sx_url( $volta ) );
		exit;
	}
	$d = athis_sx_dados( $post );

	if ( 'ativar' === $acao || 'desativar' === $acao ) {
		$d['ativo'] = ( 'ativar' === $acao ) ? '1' : '0';
		update_post_meta( $id, '_athis_secao', wp_slash( array_diff_key( $d, array( 'id' => 1, 'titulo' => 1, 'ordem' => 1 ) ) ) );
		$msg = ( 'ativar' === $acao ) ? 'ativada' : 'desativada';
	} elseif ( 'duplicar' === $acao ) {
		$novo = wp_insert_post( array(
			'post_type'   => 'athis_secao',
			'post_status' => 'publish',
			'post_title'  => wp_slash( $d['titulo'] . ' (cópia)' ),
			'menu_order'  => $post->menu_order,
		) );
		if ( $novo && ! is_wp_error( $novo ) ) {
			$d['ativo'] = '0'; // a cópia nasce desativada, para ser ajustada antes de aparecer
			update_post_meta( $novo, '_athis_secao', wp_slash( array_diff_key( $d, array( 'id' => 1, 'titulo' => 1, 'ordem' => 1 ) ) ) );
			// Cards e documentos: os itens vão junto. Como a seção nasce desativada, eles não aparecem no site até ela ser ativada
			foreach ( get_posts( array( 'post_type' => 'athis_item', 'post_status' => array( 'publish', 'pending', 'draft' ), 'posts_per_page' => -1, 'meta_key' => '_athis_secao_id', 'meta_value' => (int) $id, 'orderby' => 'date', 'order' => 'ASC' ) ) as $item ) {
				$copia = athis_form_duplicar( $item );
				if ( $copia ) {
					update_post_meta( $copia, '_athis_secao_id', (int) $novo );
					wp_update_post( array( 'ID' => $copia, 'post_title' => wp_slash( $item->post_title ), 'post_status' => $item->post_status ) ); // mesmo título e estado do original
				}
			}
		}
		$msg = 'duplicada';
	} elseif ( 'remover' === $acao ) {
		if ( athis_ix_contar( $id ) ) {
			wp_safe_redirect( athis_sx_url( array_merge( $volta, array( 'msg' => 'comitens' ) ) ) );
			exit;
		}
		wp_delete_post( $id, true );
		$msg = 'removida';
	} else {
		wp_safe_redirect( athis_sx_url( $volta ) );
		exit;
	}
	wp_safe_redirect( athis_sx_url( array_merge( $volta, array( 'msg' => $msg ) ) ) );
	exit;
} );
