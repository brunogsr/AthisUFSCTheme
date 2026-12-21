<?php
/**
 * Página "Inscrições" (/inscricoes/).
 *
 * - A página é criada sozinha (uma vez) e usa o modelo page-inscricoes.php.
 * - Cada opção da página leva a um formulário do Google. Os links ficam em
 *   Configurações > Inscrições ATHIS, para quem edita o site colar sem mexer em código.
 * - Opção sem link aparece como "Em breve" (nada quebra).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* As opções da página. Para criar mais uma, basta acrescentar uma linha aqui
   (o campo para colar o link aparece sozinho no painel).
   Os títulos e textos são editados em Configurações > Textos do site (provisórios, a confirmar com a faculdade). */
function athis_inscricoes_opcoes() {
	return array(
		'voluntario' => array(
			'titulo' => athis_texto( 'insc_voluntario_titulo' ),
			'texto'  => athis_texto( 'insc_voluntario_texto' ),
			'cor'    => 'cor-azul',
		),
		'bolsas'     => array(
			'titulo' => athis_texto( 'insc_bolsas_titulo' ),
			'texto'  => athis_texto( 'insc_bolsas_texto' ),
			'cor'    => 'cor-amarelo',
		),
		'apoio'      => array(
			'titulo' => athis_texto( 'insc_apoio_titulo' ),
			'texto'  => athis_texto( 'insc_apoio_texto' ),
			'cor'    => 'cor-vermelho',
		),
		'comunidade' => array(
			'titulo' => athis_texto( 'insc_comunidade_titulo' ),
			'texto'  => athis_texto( 'insc_comunidade_texto' ),
			'cor'    => 'cor-verde',
		),
	);
}

/* Link (formulário do Google) de uma opção; vazio se ainda não foi preenchido */
function athis_inscricao_url( $chave ) {
	$urls = get_option( 'athis_inscricoes_urls', array() );
	return ( is_array( $urls ) && ! empty( $urls[ $chave ] ) ) ? esc_url_raw( $urls[ $chave ] ) : '';
}

/* O card está ligado? Sem nada salvo, todos aparecem (comportamento original) */
function athis_inscricao_ativa( $chave ) {
	$a = get_option( 'athis_inscricoes_ativos', null );
	return ! is_array( $a ) || ! isset( $a[ $chave ] ) || '0' !== (string) $a[ $chave ];
}

/* Só os cards ligados, na ordem de athis_inscricoes_opcoes() */
function athis_inscricoes_ativas() {
	return array_filter( athis_inscricoes_opcoes(), function ( $chave ) {
		return athis_inscricao_ativa( $chave );
	}, ARRAY_FILTER_USE_KEY );
}

/* Limpeza dos links (só https) e dos interruptores. Usada pela tela Configurações > Inscrições ATHIS
 * e pela seção "Inscrições" de Textos das seções: as duas gravam nas mesmas opções, então ficam sempre iguais */
function athis_inscricoes_limpar_urls( $entrada ) {
	$limpo = array();
	foreach ( array_keys( athis_inscricoes_opcoes() ) as $chave ) {
		$limpo[ $chave ] = ( is_array( $entrada ) && isset( $entrada[ $chave ] ) ) ? esc_url_raw( trim( $entrada[ $chave ] ), array( 'https' ) ) : '';
	}
	return $limpo;
}

function athis_inscricoes_limpar_ativos( $entrada ) {
	$limpo = array();
	foreach ( array_keys( athis_inscricoes_opcoes() ) as $chave ) {
		$limpo[ $chave ] = ( is_array( $entrada ) && ! empty( $entrada[ $chave ] ) ) ? '1' : '0'; // caixa desmarcada não vem no envio
	}
	return $limpo;
}

/* Campos de um card (mostrar/ocultar + link do formulário). Aparecem nas duas telas */
function athis_inscricoes_card_campos_html( $chave ) {
	$op = athis_inscricoes_opcoes();
	if ( ! isset( $op[ $chave ] ) ) {
		return;
	}
	echo '<div class="athis-insc-card" style="margin:6px 0 18px;padding:10px 12px;background:#f6f7f7;border-left:3px solid #c3c8cf">';
	echo '<label><input type="checkbox" data-previa-card="' . esc_attr( $chave ) . '" name="athis_inscricoes_ativos[' . esc_attr( $chave ) . ']" value="1"' . checked( athis_inscricao_ativa( $chave ), true, false ) . '> <strong>Mostrar este card</strong> na página Inscrições</label>';
	echo '<p style="margin:8px 0 0"><label for="insc_' . esc_attr( $chave ) . '"><strong>Link do formulário (Google Forms)</strong></label><br><input type="url" class="widefat" data-previa-url="' . esc_attr( $chave ) . '" id="insc_' . esc_attr( $chave ) . '" name="athis_inscricoes_urls[' . esc_attr( $chave ) . ']" value="' . esc_attr( athis_inscricao_url( $chave ) ) . '" placeholder="https://forms.gle/..."></p>';
	echo '<span class="description">Sem link, o botão do card mostra a palavra "sem link" acima (por padrão, "Em breve"). Desmarcado, o card some da página.</span></div>';
}

/* Endereço da página de inscrições (o botão do menu e do rodapé usam este) */
function athis_inscricoes_pagina_url() {
	return home_url( '/inscricoes/' );
}

/* Cria a página "Inscrições" se ainda não existir (roda antes do ajuste das regras de URL) */
add_action( 'init', function () {
	if ( get_option( 'athis_inscricoes_pagina_criada' ) ) {
		return;
	}
	if ( ! get_page_by_path( 'inscricoes' ) ) {
		wp_insert_post( array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => 'Inscrições',
			'post_name'   => 'inscricoes',
		) );
	}
	update_option( 'athis_inscricoes_pagina_criada', '1' );
}, 98 );

/* Tela no painel: Configurações > Inscrições ATHIS */
add_action( 'admin_menu', function () {
	add_options_page( 'Inscrições ATHIS', 'Inscrições ATHIS', 'manage_options', 'athis-inscricoes', 'athis_inscricoes_tela' );
} );

function athis_inscricoes_tela() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$campos = athis_textos_campos();
	$salvos = get_option( 'athis_textos', array() );
	$salvos = is_array( $salvos ) ? $salvos : array();
	echo '<div class="wrap"><h1>Inscrições ATHIS</h1>';
	if ( isset( $_GET['salvo'] ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>Inscrições salvas.</p></div>';
	}
	echo '<p>Para cada card da página <a href="' . esc_url( athis_inscricoes_pagina_url() ) . '" target="_blank" rel="noopener">Inscrições</a>, escolha se ele aparece, escreva a palavra do botão e cole o link do formulário do Google. Card sem link aparece com o botão "sem link" (por padrão, "Em breve"); card desmarcado some da página. Estes mesmos campos também estão em <a href="' . esc_url( admin_url( 'admin.php?page=athis-secoes&secao=inscricoes' ) ) . '">Seções do site &gt; Textos das seções &gt; Inscrições</a>, com prévia: o que você salvar em um lugar vale para o outro.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	echo '<input type="hidden" name="action" value="athis_inscricoes_salvar">';
	wp_nonce_field( 'athis_inscricoes_salvar' );
	echo '<table class="form-table" role="presentation">';
	foreach ( athis_inscricoes_opcoes() as $chave => $o ) {
		echo '<tr><th scope="row">' . esc_html( $o['titulo'] ) . '<p class="description" style="font-weight:400">' . esc_html( $o['texto'] ) . '</p></th><td>';
		foreach ( array( 'insc_' . $chave . '_btn', 'insc_' . $chave . '_btn_off' ) as $k ) {
			if ( isset( $campos[ $k ] ) ) {
				echo '<p style="margin:0 0 8px"><label for="txt_' . esc_attr( $k ) . '"><strong>' . esc_html( $campos[ $k ][1] ) . '</strong></label><br>';
				athis_texto_campo_html( $k, $campos[ $k ], $salvos[ $k ] ?? '' );
				echo '</p>';
			}
		}
		athis_inscricoes_card_campos_html( $chave );
		echo '</td></tr>';
	}
	echo '</table>';
	submit_button( 'Salvar' );
	echo '</form></div>';
}

/* Salva a tela Configurações > Inscrições ATHIS: links e interruptores (opções próprias) e as palavras dos botões (textos do site) */
add_action( 'admin_post_athis_inscricoes_salvar', function () {
	check_admin_referer( 'athis_inscricoes_salvar' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Sem permissão.', 403 );
	}
	update_option( 'athis_inscricoes_urls', athis_inscricoes_limpar_urls( isset( $_POST['athis_inscricoes_urls'] ) ? wp_unslash( $_POST['athis_inscricoes_urls'] ) : array() ) );
	update_option( 'athis_inscricoes_ativos', athis_inscricoes_limpar_ativos( isset( $_POST['athis_inscricoes_ativos'] ) ? wp_unslash( $_POST['athis_inscricoes_ativos'] ) : array() ) );
	$campos  = athis_textos_campos();
	$salvos  = get_option( 'athis_textos', array() );
	$salvos  = is_array( $salvos ) ? $salvos : array();
	$entrada = isset( $_POST['athis_textos'] ) && is_array( $_POST['athis_textos'] ) ? wp_unslash( $_POST['athis_textos'] ) : array();
	foreach ( array_keys( athis_inscricoes_opcoes() ) as $chave ) {
		foreach ( array( 'insc_' . $chave . '_btn', 'insc_' . $chave . '_btn_off' ) as $k ) {
			if ( isset( $campos[ $k ], $entrada[ $k ] ) ) {
				$salvos[ $k ] = athis_texto_limpar( $campos[ $k ][3], $entrada[ $k ] );
			}
		}
	}
	update_option( 'athis_textos', $salvos );
	wp_safe_redirect( add_query_arg( array( 'page' => 'athis-inscricoes', 'salvo' => 1 ), admin_url( 'options-general.php' ) ) );
	exit;
} );
