<?php
/**
 * Textos fixos do site, editáveis em Configurações > Textos do site.
 *
 * - O que está escrito aqui é o texto padrão (o mesmo que o site já mostrava).
 * - Campo apagado/vazio no painel volta a mostrar o texto padrão (nada fica em branco por acidente).
 * - Nos modelos, use athis_texto( 'chave' ); para trocar um texto, edite só o painel.
 * - Para criar um texto novo: acrescente uma linha em athis_textos_campos() e use a chave no modelo.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Lista dos textos: chave => array( grupo, rótulo, padrão, tipo ). Tipos: text, area, html (aceita <strong>, <em>) */
function athis_textos_campos() {
	return array(
		// Início: capa
		'hero_tag'    => array( 'Início: capa', 'Etiqueta acima do título', 'Residência em Arquitetura e Urbanismo | ATHIS UFSC', 'text' ),
		'hero_l1'     => array( 'Início: capa', 'Título, primeira linha', 'Arquitetura que escuta.', 'text' ),
		'hero_l2a'    => array( 'Início: capa', 'Título, segunda linha', 'Comunidades que', 'text' ),
		'hero_l2b'    => array( 'Início: capa', 'Título, palavra em destaque (cor)', 'transformam.', 'text' ),
		'hero_texto'  => array( 'Início: capa', 'Texto de apresentação', 'A <strong>Residência ATHIS UFSC</strong> atua junto a comunidades populares de Santa Catarina, unindo ensino, pesquisa e extensão com impacto social real.', 'html' ),
		'hero_btn1'   => array( 'Início: capa', 'Botão 1', 'Conhecer as comunidades', 'text' ),
		'hero_btn2'   => array( 'Início: capa', 'Botão 2', 'Nossa Missão', 'text' ),

		// Início: conceito
		'con_tag'     => array( 'Início: conceito', 'Etiqueta', 'Conceito', 'text' ),
		'con_titulo'  => array( 'Início: conceito', 'Título', 'Muito além da construção', 'text' ),
		'con_sub'     => array( 'Início: conceito', 'Subtítulo', 'A Assistência Técnica em Habitação de Interesse Social (ATHIS) é um direito e uma ferramenta de transformação socioespacial gerida pela UFSC.', 'area' ),
		'k1_titulo'   => array( 'Início: conceito', 'Card 1, título', 'Escuta Ativa', 'text' ),
		'k1_texto'    => array( 'Início: conceito', 'Card 1, texto', 'Processos participativos onde a comunidade é a protagonista das decisões sobre o seu próprio território.', 'area' ),
		'k2_titulo'   => array( 'Início: conceito', 'Card 2, título', 'Projetos Integrados', 'text' ),
		'k2_texto'    => array( 'Início: conceito', 'Card 2, texto', 'Da regularização fundiária ao projeto arquitetônico, atuamos de forma multidisciplinar em um mesmo programa.', 'area' ),
		'k3_titulo'   => array( 'Início: conceito', 'Card 3, título', 'Uma rede que cresce', 'text' ),
		'k3_texto'    => array( 'Início: conceito', 'Card 3, texto', 'Uma estrutura aberta que permite integrar novas comunidades parceiras à rede ATHIS UFSC.', 'area' ),

		// Início: atlas
		'atlas_tag'    => array( 'Início: Comunidades atendidas', 'Etiqueta', 'Onde atuamos', 'text' ),
		'atlas_titulo' => array( 'Início: Comunidades atendidas', 'Título', 'Comunidades atendidas', 'text' ),
		'atlas_sub'    => array( 'Início: Comunidades atendidas', 'Subtítulo', 'Comunidades parceiras onde a UFSC desenvolve frentes de atuação e projetos integrados de longo prazo.', 'area' ),

		// Início: ecossistema
		'eco_titulo'  => array( 'Início: Mapa de atuação', 'Título', 'Mapa de atuação', 'text' ),
		'eco_sub'     => array( 'Início: Mapa de atuação', 'Subtítulo', 'Os projetos de cada comunidade, lado a lado.', 'area' ),
		'eco_legenda' => array( 'Início: Mapa de atuação', 'Legenda', 'Residência ATHIS > Comunidades > Projetos: a Residência atua em comunidades (uma coluna para cada) e, em cada uma, desenvolve projetos (as linhas ligadas a ela).', 'area' ),
		'eco_raiz'    => array( 'Início: Mapa de atuação', 'Rótulo no topo da árvore', 'Residência ATHIS UFSC', 'text' ),

		// Início: projetos e biblioteca
		'vit_tag'     => array( 'Início: Projetos e ações', 'Etiqueta e título, etiqueta', 'Projetos', 'text' ),
		'vit_titulo'  => array( 'Início: Projetos e ações', 'Etiqueta e título, título', 'Projetos e ações', 'text' ),
		'vit_sub'     => array( 'Início: Projetos e ações', 'Etiqueta e título, subtítulo', 'Filtre as obras, diagnósticos e projetos por comunidade.', 'area' ),
		'lib_tag'     => array( 'Início: Biblioteca', 'Etiqueta', 'Materiais', 'text' ),
		'lib_titulo'  => array( 'Início: Biblioteca', 'Título', 'Biblioteca', 'text' ),
		'lib_sub'     => array( 'Início: Biblioteca', 'Subtítulo', 'Acesse a produção acadêmica, diagnósticos e relatórios organizados por comunidade.', 'area' ),

		// Inscrições
		'insc_lead'   => array( 'Inscrições', 'Texto abaixo do título', 'Escolha como quer participar do ATHIS UFSC. Cada opção abre um formulário do Google em uma nova aba.', 'area' ),
		'insc_voluntario_titulo' => array( 'Inscrições', 'Card 1, título', 'Seja um voluntário', 'text' ),
		'insc_voluntario_texto'  => array( 'Inscrições', 'Card 1, texto', 'Quero colaborar com as ações do programa nos territórios.', 'area' ),
		'insc_voluntario_btn'     => array( 'Inscrições', 'Card 1, botão quando tem link', 'Inscrever-se', 'text' ),
		'insc_voluntario_btn_off'  => array( 'Inscrições', 'Card 1, botão enquanto não tem link', 'Em breve', 'text' ),
		'insc_bolsas_titulo'     => array( 'Inscrições', 'Card 2, título', 'Processo seletivo da Residência', 'text' ),
		'insc_bolsas_texto'      => array( 'Inscrições', 'Card 2, texto', 'Inscrição para o processo seletivo da Residência ATHIS UFSC.', 'area' ),
		'insc_bolsas_btn'         => array( 'Inscrições', 'Card 2, botão quando tem link', 'Inscrever-se', 'text' ),
		'insc_bolsas_btn_off'    => array( 'Inscrições', 'Card 2, botão enquanto não tem link', 'Em breve', 'text' ),
		'insc_apoio_titulo'      => array( 'Inscrições', 'Card 3, título', 'Apoie um projeto', 'text' ),
		'insc_apoio_texto'       => array( 'Inscrições', 'Card 3, texto', 'Quero apoiar um projeto em andamento em uma comunidade.', 'area' ),
		'insc_apoio_btn'          => array( 'Inscrições', 'Card 3, botão quando tem link', 'Inscrever-se', 'text' ),
		'insc_apoio_btn_off'     => array( 'Inscrições', 'Card 3, botão enquanto não tem link', 'Em breve', 'text' ),
		'insc_comunidade_titulo' => array( 'Inscrições', 'Card 4, título', 'Indique uma comunidade', 'text' ),
		'insc_comunidade_texto'  => array( 'Inscrições', 'Card 4, texto', 'Conheço uma comunidade que pode integrar a rede ATHIS UFSC.', 'area' ),
		'insc_comunidade_btn'     => array( 'Inscrições', 'Card 4, botão quando tem link', 'Inscrever-se', 'text' ),
		'insc_comunidade_btn_off'  => array( 'Inscrições', 'Card 4, botão enquanto não tem link', 'Em breve', 'text' ),

		// Formulário do painel

		// Rodapé
		'rod_desc'    => array( 'Rodapé', 'Descrição ao lado do logo', 'Plataforma Institucional em Arquitetura, Urbanismo e Assistência Técnica. Universidade Federal de Santa Catarina.', 'area' ),
		'rod_email'   => array( 'Rodapé', 'E-mail de contato', 'athis@contato.ufsc.br', 'text' ),
		'rod_cidade'  => array( 'Rodapé', 'Cidade e país', 'Florianópolis, SC - Brasil', 'text' ),
	);
}

/* Modo prévia: só para quem edita, dentro da tela "Seções do site" (iframe com ?athis_previa=1).
 * Cada texto sai marcado para o JavaScript da prévia trocá-lo ao vivo, sem salvar. */
function athis_previa_ativa() {
	static $ativa = null;
	if ( null === $ativa ) {
		$ativa = ! is_admin() && isset( $_GET['athis_previa'] ) && current_user_can( 'edit_others_posts' );
	}
	return $ativa;
}

/* Devolve o texto (já editado ou o padrão). Sem escape: no modelo use esc_html( athis_texto( 'x' ) ) */
function athis_texto( $chave ) {
	$campos = athis_textos_campos();
	if ( ! isset( $campos[ $chave ] ) ) {
		return '';
	}
	$salvos = get_option( 'athis_textos', array() );
	$valor  = ( is_array( $salvos ) && isset( $salvos[ $chave ] ) ) ? trim( $salvos[ $chave ] ) : '';
	$valor  = '' !== $valor ? $valor : $campos[ $chave ][2];
	// Marcadores invisíveis (caracteres privados) em volta do texto; o script da prévia os troca por <span>
	if ( athis_previa_ativa() && 'html' !== $campos[ $chave ][3] ) {
		return "\u{E000}" . $chave . "\u{E001}" . $valor . "\u{E002}";
	}
	return $valor;
}

/* Versão para campos "html": só permite <strong> e <em> */
function athis_texto_html( $chave ) {
	$html = wp_kses( athis_texto( $chave ), array( 'strong' => array(), 'em' => array() ) );
	return athis_previa_ativa() ? '<span data-athis-t="' . esc_attr( $chave ) . '">' . $html . '</span>' : $html;
}

/* Na prévia: sem barra do admin e com o script que recebe os textos da tela de edição */
add_action( 'wp', function () {
	if ( athis_previa_ativa() ) {
		show_admin_bar( false );
	}
} );

add_action( 'wp_footer', function () {
	if ( ! athis_previa_ativa() ) {
		return;
	}
	?>
	<style>[data-athis-t].athis-foco, [data-athis-vis].athis-foco { outline: 3px solid #F5C800; outline-offset: 4px; } [data-athis-vis][hidden] { display: none !important; }</style>
	<script>
	(function () {
		// 1) Troca os marcadores por <span data-athis-t="chave">texto</span>
		var re = /\uE000([a-z0-9_]+)\uE001([\s\S]*?)\uE002/g;
		var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
		var nos = [];
		while (walker.nextNode()) { if (walker.currentNode.nodeValue.indexOf('\uE000') > -1) { nos.push(walker.currentNode); } }
		nos.forEach(function (no) {
			var txt = no.nodeValue, ult = 0, m, frag = document.createDocumentFragment();
			re.lastIndex = 0;
			while ((m = re.exec(txt))) {
				frag.appendChild(document.createTextNode(txt.slice(ult, m.index)));
				var sp = document.createElement('span');
				sp.setAttribute('data-athis-t', m[1]);
				sp.textContent = m[2];
				frag.appendChild(sp);
				ult = re.lastIndex;
			}
			frag.appendChild(document.createTextNode(txt.slice(ult)));
			no.parentNode.replaceChild(frag, no);
		});
		// 2) Recebe as mensagens da tela de edição (só da mesma origem)
		var foco = null;
		// Contorna os elementos e leva a prévia até eles (rola só dentro desta página, nunca o painel)
		var focar = function (lista) {
			if (foco) { foco.forEach(function (el) { el.classList.remove('athis-foco'); }); }
			foco = lista;
			foco.forEach(function (el) { el.classList.add('athis-foco'); });
			if (foco[0]) {
				var r = foco[0].getBoundingClientRect();
				window.scrollTo({ top: Math.max(0, window.pageYOffset + r.top - (window.innerHeight - r.height) / 2), behavior: 'smooth' });
			}
			window.dispatchEvent(new Event('resize')); // reajusta botões que dependem do tamanho do texto
		};
		window.addEventListener('message', function (e) {
			if (e.origin !== window.location.origin || !e.data || !e.data.athis) { return; }
			var d = e.data;
			// Visibilidade: o painel manda o ESTADO (alvo + valor) e esta página mostra/esconde. Pode repetir à vontade
			if ('vis' === d.acao) {
				if (!/^[a-z0-9_]+$/.test(String(d.alvo))) { return; }
				var alvos = document.querySelectorAll('[data-athis-vis="' + d.alvo + '"]');
				alvos.forEach(function (el) {
					el.hidden = !d.valor;
					if (d.valor) { el.classList.add('dentro'); } // sem esperar a animação de entrada
				});
				if (d.valor && d.foco && alvos.length) { focar(Array.prototype.slice.call(alvos)); }
				return;
			}
			document.querySelectorAll('[data-athis-t="' + d.chave + '"]').forEach(function (el) {
				if (typeof d.valor === 'string') {
					if (d.html) { el.innerHTML = d.valor; } else { el.textContent = d.valor; }
				}
			});
			if (d.semFoco) { window.dispatchEvent(new Event('resize')); return; }
			focar(Array.prototype.slice.call(document.querySelectorAll('[data-athis-t="' + d.chave + '"]')));
		});
		if (window.parent !== window) { window.parent.postMessage({ athisPronto: true }, window.location.origin); }
	})();
	</script>
	<?php
} );

/* Tela no painel: Configurações > Textos do site */
add_action( 'admin_menu', function () {
	add_options_page( 'Textos do site', 'Textos do site', 'manage_options', 'athis-textos', 'athis_textos_tela' );
} );

/* Limpa um valor conforme o tipo do campo (usado na tela de Configurações e no formulário "Editar seção") */
function athis_texto_limpar( $tipo, $v ) {
	$v = is_string( $v ) ? $v : '';
	if ( 'html' === $tipo ) {
		return wp_kses( $v, array( 'strong' => array(), 'em' => array() ) );
	}
	return 'area' === $tipo ? sanitize_textarea_field( $v ) : sanitize_text_field( $v );
}

/* Desenha o campo (input ou textarea) de um texto; $valor vazio mostra o padrão como dica */
function athis_texto_campo_html( $chave, $c, $valor ) {
	if ( 'text' === $c[3] ) {
		printf( '<input type="text" class="large-text" id="txt_%1$s" name="athis_textos[%1$s]" value="%2$s" placeholder="%3$s">', esc_attr( $chave ), esc_attr( $valor ), esc_attr( $c[2] ) );
	} else {
		printf( '<textarea class="large-text" rows="3" id="txt_%1$s" name="athis_textos[%1$s]" placeholder="%3$s">%2$s</textarea>', esc_attr( $chave ), esc_textarea( $valor ), esc_attr( $c[2] ) );
	}
}

add_action( 'admin_init', function () {
	register_setting( 'athis_textos_grupo', 'athis_textos', array(
		'type'              => 'array',
		'sanitize_callback' => function ( $entrada ) {
			$limpo = array();
			foreach ( athis_textos_campos() as $chave => $c ) {
				$limpo[ $chave ] = athis_texto_limpar( $c[3], $entrada[ $chave ] ?? '' );
			}
			return $limpo;
		},
	) );
} );

function athis_textos_tela() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>Textos do site</h1>';
	echo '<p>Edite os textos fixos do site. Campo vazio mostra o texto padrão. Nos textos longos, <code>&lt;strong&gt;</code> deixa em negrito.</p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'athis_textos_grupo' );

	$grupo_atual = '';
	foreach ( athis_textos_campos() as $chave => $c ) {
		if ( $c[0] !== $grupo_atual ) {
			if ( '' !== $grupo_atual ) {
				echo '</table>';
			}
			$grupo_atual = $c[0];
			echo '<h2>' . esc_html( $grupo_atual ) . '</h2><table class="form-table" role="presentation">';
		}
		$salvos = get_option( 'athis_textos', array() );
		$valor  = ( is_array( $salvos ) && isset( $salvos[ $chave ] ) ) ? $salvos[ $chave ] : '';
		printf( '<tr><th scope="row"><label for="txt_%1$s">%2$s</label></th><td>', esc_attr( $chave ), esc_html( $c[1] ) );
		athis_texto_campo_html( $chave, $c, $valor );
		echo '</td></tr>';
	}
	echo '</table>';
	submit_button( 'Salvar textos' );
	echo '</form></div>';
}
