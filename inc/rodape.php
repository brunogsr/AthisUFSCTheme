<?php
/**
 * Rodapé editável: as três colunas de links do rodapé (título + links) são definidas pelo painel.
 *
 * - Guardado na opção `athis_rodape`. Sem nada salvo, vale o padrão de athis_rd_padrao().
 * - Cada link tem um texto e um destino: parte do site, Inscrições, uma seção criada em "Criar seções"
 *   ou um endereço qualquer. Link sem destino NÃO aparece (nada de link morto "#" no site).
 * - O texto de descrição, o e-mail e a cidade do rodapé continuam em "Textos das seções".
 * - Tela: Seções do site > Textos das seções > Rodapé (mesmo formulário e mesmo botão "Salvar textos").
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const ATHIS_RD_LINHAS = 6; // links por coluna

/* Destinos fixos que o menu "Destino" oferece (as seções criadas entram além destes) */
function athis_rd_destinos_fixos() {
	return array(
		''     => 'Sem link (o item não aparece no site)',
		'home' => 'Página inicial',
		'sobre' => 'Início: A Residência',
		'terr' => 'Início: Comunidades',
		'exp'  => 'Início: Projetos',
		'bib'  => 'Início: Biblioteca',
		'insc' => 'Página de Inscrições',
		'url'  => 'Outro endereço (digite ao lado)',
	);
}

function athis_rd_padrao() {
	return array(
		array(
			'titulo' => 'Navegação',
			'links'  => array(
				array( 't' => 'A Residência', 'd' => 'sobre', 'u' => '' ),
				array( 't' => 'Comunidades atendidas', 'd' => 'terr', 'u' => '' ),
				array( 't' => 'Projetos e ações', 'd' => 'exp', 'u' => '' ),
				array( 't' => 'Biblioteca', 'd' => 'bib', 'u' => '' ),
			),
		),
		array(
			'titulo' => 'Transparência',
			// Sem destino definido: a coluna só aparece quando a faculdade indicar para onde cada link vai
			'links'  => array(
				array( 't' => 'Equipe', 'd' => '', 'u' => '' ),
				array( 't' => 'Relatórios Anuais', 'd' => '', 'u' => '' ),
				array( 't' => 'Parceiros Financiadores', 'd' => '', 'u' => '' ),
				array( 't' => 'Política de Privacidade', 'd' => '', 'u' => '' ),
			),
		),
		array(
			'titulo' => 'Participe',
			'links'  => array(
				array( 't' => 'Seja um voluntário', 'd' => 'insc', 'u' => '' ),
				array( 't' => 'Edital de Bolsas', 'd' => 'insc', 'u' => '' ),
				array( 't' => 'Apoie um projeto', 'd' => 'insc', 'u' => '' ),
			),
		),
	);
}

/* Colunas salvas (3, sempre), completando com o padrão o que faltar */
function athis_rd_colunas() {
	$salvo = get_option( 'athis_rodape', null );
	if ( ! is_array( $salvo ) || 3 !== count( $salvo ) ) {
		return athis_rd_padrao();
	}
	return $salvo;
}

/* Endereço final de um link, ou '' se não há para onde ir (então o link não aparece) */
function athis_rd_url( $l ) {
	$d = (string) ( $l['d'] ?? '' );
	switch ( $d ) {
		case 'home':
			return home_url( '/' );
		case 'sobre':
			return home_url( '/#sobre' );
		case 'terr':
			return home_url( '/#territorios' );
		case 'exp':
			return home_url( '/#experiencias' );
		case 'bib':
			return home_url( '/#conhecimento' );
		case 'insc':
			return athis_inscricoes_pagina_url();
		case 'url':
			return esc_url_raw( (string) ( $l['u'] ?? '' ), array( 'http', 'https', 'mailto', 'tel' ) );
	}
	if ( 0 === strpos( $d, 'sec:' ) ) { // seção criada no painel (só vale se estiver ativa)
		$id = (int) substr( $d, 4 );
		foreach ( athis_sx_ativas() as $s ) {
			if ( $s['id'] === $id ) {
				return athis_sx_link( $s );
			}
		}
	}
	return '';
}

/* Desenho de uma coluna no rodapé (vazio se nenhum link tem destino). $i = número da coluna.
 * Na prévia do painel, título e links saem marcados (data-athis-t) para o contorno amarelo e a troca ao vivo */
function athis_rd_coluna_html( $col, $i = 0 ) {
	$previa = athis_previa_ativa();
	$links  = '';
	foreach ( $col['links'] as $j => $l ) {
		$url = '' !== trim( (string) $l['t'] ) ? athis_rd_url( $l ) : '';
		if ( $url ) {
			$txt    = esc_html( $l['t'] );
			$links .= '<a href="' . esc_url( $url ) . '">' . ( $previa ? '<span data-athis-t="rd_c' . (int) $i . '_l' . (int) $j . '">' . $txt . '</span>' : $txt ) . '</a>';
		}
	}
	if ( '' === $links ) {
		return '';
	}
	return '<div><h5' . ( $previa ? ' data-athis-t="rd_c' . (int) $i . '_titulo"' : '' ) . '>' . esc_html( $col['titulo'] ) . '</h5><div class="footer-links">' . $links . '</div></div>';
}

/* ------------------------------------------------------------------
 * Painel: faz parte de Seções do site > Textos das seções > Rodapé
 * (os campos entram no mesmo formulário e salvam no mesmo botão "Salvar textos", ver inc/secoes.php)
 * ---------------------------------------------------------------- */

/* Todos os destinos possíveis para o menu "Destino" (fixos + seções ativas) */
function athis_rd_destinos() {
	$op = athis_rd_destinos_fixos();
	foreach ( athis_sx_ativas() as $s ) {
		$op[ 'sec:' . $s['id'] ] = 'Seção: ' . $s['titulo'];
	}
	return $op;
}

/* Campos das colunas de links, dentro da seção "Rodapé" de Textos das seções */
function athis_rd_campos_html() {
	$cols     = athis_rd_colunas();
	$destinos = athis_rd_destinos();
	?>
	<style>
		.athis-rd { margin: 18px 0 8px; padding-top: 14px; border-top: 1px solid #e0e3e7; }
		.athis-rd h4 { margin: 0 0 4px; font-size: 14px; }
		.athis-rd-col { margin: 14px 0; padding: 10px 12px; background: #f6f7f7; border-left: 3px solid #c3c8cf; }
		.athis-rd-linha { margin-top: 10px; padding-top: 10px; border-top: 1px solid #e0e3e7; }
		.athis-rd-linha input, .athis-rd-linha select { width: 100%; margin-top: 4px; }
		.athis-rd-extra[hidden], .athis-rd-mais[hidden], .athis-rd-url[hidden] { display: none; }
	</style>
	<div class="athis-rd">
		<h4>Links do rodapé</h4>
		<p class="description">Três colunas de links. Escolha para onde cada link leva. <strong>Link sem destino não aparece no site</strong>, e uma coluna sem nenhum link também some. Ao clicar em um campo, o link ganha contorno amarelo na prévia e o texto muda enquanto você digita. Link sem destino não aparece no site, então não há o que contornar. Só vale depois de salvar.</p>
		<?php
		foreach ( $cols as $i => $col ) {
			$vis = max( 3, count( $col['links'] ) ); // 3 linhas à mostra (ou mais, se já há preenchidas); o resto abre no botão
			echo '<div class="athis-rd-col"><div data-chave="rd_c' . (int) $i . '_titulo"><label for="txt_rd_c' . (int) $i . '_titulo"><strong>Título da coluna ' . ( $i + 1 ) . '</strong></label><br><input type="text" class="widefat" id="txt_rd_c' . (int) $i . '_titulo" name="c[' . (int) $i . '][titulo]" maxlength="30" value="' . esc_attr( $col['titulo'] ) . '"></div>';
			for ( $j = 0; $j < ATHIS_RD_LINHAS; $j++ ) {
				$l   = $col['links'][ $j ] ?? array( 't' => '', 'd' => '', 'u' => '' );
				$opt = '';
				foreach ( $destinos as $v => $nome ) {
					$opt .= '<option value="' . esc_attr( $v ) . '"' . selected( $l['d'], $v, false ) . '>' . esc_html( $nome ) . '</option>';
				}
				echo '<div data-chave="rd_c' . (int) $i . '_l' . $j . '" class="athis-rd-linha' . ( $j >= $vis ? ' athis-rd-extra" hidden data-x="' : '' ) . '">';
				echo '<input type="text" id="txt_rd_c' . (int) $i . '_l' . $j . '" name="c[' . (int) $i . '][l][' . $j . '][t]" maxlength="40" placeholder="Texto do link ' . ( $j + 1 ) . '" value="' . esc_attr( $l['t'] ) . '" aria-label="Texto do link ' . ( $j + 1 ) . '">';
				echo '<select class="athis-rd-dest" name="c[' . (int) $i . '][l][' . $j . '][d]" aria-label="Destino do link ' . ( $j + 1 ) . '">' . $opt . '</select>';
				echo '<input type="url" class="athis-rd-url" name="c[' . (int) $i . '][l][' . $j . '][u]" placeholder="https://..." value="' . esc_attr( $l['u'] ) . '" aria-label="Endereço do link ' . ( $j + 1 ) . '"' . ( 'url' === $l['d'] ? '' : ' hidden' ) . '>';
				echo '</div>';
			}
			echo '<p><button type="button" class="button athis-rd-mais"' . ( $vis >= ATHIS_RD_LINHAS ? ' hidden' : '' ) . '>+ Adicionar link</button></p></div>';
		}
		?>
		<p><label><input type="checkbox" name="athis_rd_restaurar" value="1"> Restaurar os links do rodapé ao padrão ao salvar</label></p>
	</div>
	<script>
	(function () {
		var raiz = document.currentScript.previousElementSibling;
		// Endereço próprio só aparece quando o destino é "Outro endereço"
		raiz.addEventListener('change', function (e) {
			if (!e.target.classList.contains('athis-rd-dest')) { return; }
			e.target.parentNode.querySelector('.athis-rd-url').hidden = e.target.value !== 'url';
		});
		// "+ Adicionar link": abre a próxima linha escondida da coluna
		raiz.addEventListener('click', function (e) {
			if (!e.target.classList.contains('athis-rd-mais')) { return; }
			var col = e.target.closest('.athis-rd-col'), h = col.querySelector('.athis-rd-extra[hidden]');
			if (h) { h.hidden = false; h.querySelector('input').focus(); }
			if (!col.querySelector('.athis-rd-extra[hidden]')) { e.target.hidden = true; }
		});
	})();
	</script>
	<?php
}

/* Salva as colunas enviadas pelo formulário de Textos das seções (chamado por inc/secoes.php, que já checa nonce e permissão) */
function athis_rd_salvar() {
	if ( ! empty( $_POST['athis_rd_restaurar'] ) ) {
		delete_option( 'athis_rodape' );
		return;
	}
	if ( ! isset( $_POST['c'] ) || ! is_array( $_POST['c'] ) ) {
		return;
	}
	$validos = array_keys( athis_rd_destinos() );
	$in      = wp_unslash( $_POST['c'] );
	$padrao  = athis_rd_padrao();
	$saida   = array();
	for ( $i = 0; $i < 3; $i++ ) {
		$c      = is_array( $in[ $i ] ?? null ) ? $in[ $i ] : array();
		$titulo = mb_substr( sanitize_text_field( $c['titulo'] ?? '' ), 0, 30 );
		$links  = array();
		foreach ( array_slice( is_array( $c['l'] ?? null ) ? $c['l'] : array(), 0, ATHIS_RD_LINHAS ) as $l ) {
			$l = is_array( $l ) ? $l : array();
			$t = mb_substr( sanitize_text_field( $l['t'] ?? '' ), 0, 40 );
			$d = isset( $l['d'] ) && in_array( $l['d'], $validos, true ) ? $l['d'] : '';
			$u = esc_url_raw( trim( $l['u'] ?? '' ), array( 'http', 'https', 'mailto', 'tel' ) );
			if ( '' !== $t ) {
				$links[] = array( 't' => $t, 'd' => $d, 'u' => $u );
			}
		}
		$saida[] = array( 'titulo' => '' !== $titulo ? $titulo : $padrao[ $i ]['titulo'], 'links' => $links );
	}
	update_option( 'athis_rodape', $saida, false );
}
