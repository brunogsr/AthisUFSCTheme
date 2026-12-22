<?php
/**
 * Tela "Seções do site" (painel): edita os textos fixos de cada seção, com prévia ao vivo.
 *
 * - Cada seção é um grupo de athis_textos_campos() (inc/textos.php); o texto salvo é o mesmo de sempre.
 * - A prévia é o próprio site dentro de um iframe (?athis_previa=1). O que se digita aparece ali na hora,
 *   mas só vale depois de clicar em "Salvar textos".
 * - Quem tem permissão de editar conteúdo de outros (Editor/Administrador) pode usar.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const ATHIS_SECOES_PAGINA = 'athis-secoes';

/* Seções = grupos de textos. slug => array( nome, onde aparece, endereço da prévia ou '' ) */
function athis_secoes() {
	$lista = array();
	foreach ( athis_textos_campos() as $c ) {
		$grupo = $c[0];
		$slug  = sanitize_title( $grupo );
		if ( isset( $lista[ $slug ] ) ) {
			continue;
		}
		if ( 0 === strpos( $grupo, 'Início: ' ) ) {
			$nome = ucfirst( substr( $grupo, strlen( 'Início: ' ) ) );
			$onde = 'Página inicial';
			$url  = home_url( '/' );
		} elseif ( 'Inscrições' === $grupo ) {
			$nome = $grupo;
			$onde = 'Página Inscrições';
			$url  = athis_inscricoes_pagina_url();
		} elseif ( 'Rodapé' === $grupo ) {
			$nome = $grupo;
			$onde = 'Todas as páginas';
			$url  = home_url( '/' );
		} else {
			continue;
		}
		$lista[ $slug ] = array( 'nome' => $nome, 'onde' => $onde, 'url' => $url );
	}
	return $lista;
}

function athis_secoes_url( $slug = '' ) {
	$args = array( 'page' => ATHIS_SECOES_PAGINA );
	if ( $slug ) {
		$args['secao'] = $slug;
	}
	return add_query_arg( $args, admin_url( 'admin.php' ) );
}

add_action( 'admin_menu', function () {
	add_menu_page( 'Seções do site', 'ATHIS - Seções do site', 'edit_others_posts', ATHIS_SECOES_PAGINA, 'athis_secoes_tela', 'dashicons-layout', 4 );
} );

function athis_secoes_tela() {
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}
	athis_secoes_estilo();
	$secoes = athis_secoes();
	$aberta = isset( $_GET['secao'] ) ? sanitize_title( wp_unslash( $_GET['secao'] ) ) : '';
	$aberta = isset( $secoes[ $aberta ] ) ? $aberta : (string) array_key_first( $secoes );
	$salvos = get_option( 'athis_textos', array() );
	$salvos = is_array( $salvos ) ? $salvos : array();

	echo '<div class="wrap athis-s"><h1>Seções do site</h1>';
	if ( isset( $_GET['salvo'] ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>Textos salvos. Já aparecem no site.</p></div>';
	}
	echo '<p>Clique em uma seção para editar os textos dela (títulos, subtítulos, legendas). A prévia ao lado mostra o lugar certo do site. Para cadastrar comunidades, projetos e documentos, use <a href="' . esc_url( admin_url( 'admin.php?page=athis-novo' ) ) . '">Novo conteúdo</a>.</p>';
	echo '<div class="athis-s-colunas">';

	// Um formulário só: dá para editar várias seções e salvar tudo de uma vez
	echo '<form class="athis-s-form" id="athis-s-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	echo '<input type="hidden" name="action" value="athis_salvar_secao"><input type="hidden" name="athis_secao" id="athis-s-aberta" value="' . esc_attr( $aberta ) . '">';
	wp_nonce_field( 'athis_secoes' );
	$campos = athis_textos_campos();
	foreach ( $secoes as $slug => $d ) {
		printf(
			'<details class="athis-s-sec" data-slug="%s" data-url="%s"%s><summary><strong>%s</strong><em>%s</em></summary><div class="athis-s-sec-corpo">',
			esc_attr( $slug ),
			esc_attr( $d['url'] ? add_query_arg( 'athis_previa', '1', $d['url'] ) : '' ),
			$slug === $aberta ? ' open' : '',
			esc_html( $d['nome'] ),
			esc_html( $d['onde'] )
		);
		foreach ( $campos as $chave => $c ) {
			if ( sanitize_title( $c[0] ) !== $slug ) {
				continue;
			}
			echo '<p class="athis-s-campo" data-chave="' . esc_attr( $chave ) . '"><label for="txt_' . esc_attr( $chave ) . '"><strong>' . esc_html( $c[1] ) . '</strong></label>';
			athis_texto_campo_html( $chave, $c, $salvos[ $chave ] ?? '' );
			echo '</p>';
			// Seção Inscrições: logo abaixo do texto de cada card, o interruptor e o link do formulário (mesmas opções da tela Configurações > Inscrições ATHIS)
			if ( 'inscricoes' === $slug && preg_match( '/^insc_([a-z]+)_btn_off$/', $chave, $m ) ) {
				if ( empty( $insc_marca ) ) {
					echo '<input type="hidden" name="athis_insc_presente" value="1">';
					$insc_marca = true;
				}
				athis_inscricoes_card_campos_html( $m[1] );
			}
		}
		if ( 'rodape' === $slug ) {
			athis_rd_campos_html(); // links das colunas do rodapé (inc/rodape.php)
		}
		echo '</div></details>';
	}
	echo '<p class="description">Campo em branco mostra o texto padrão (em cinza). Nos textos longos, &lt;strong&gt; deixa em negrito.</p>';
	submit_button( 'Salvar textos' );
	echo '</form>';

	$url_inicial = $secoes[ $aberta ]['url'] ? $secoes[ $aberta ]['url'] : home_url( '/' );
	echo '<div class="athis-s-previa"><h3>Prévia ao vivo</h3>';
	echo '<p class="description" id="athis-s-nota">É o site de verdade. O que você digita aparece aqui na hora, mas só vale depois de salvar.</p>';
	echo '<div class="athis-s-frame" id="athis-s-frame"><iframe id="athis-s-iframe" title="Prévia do site" src="' . esc_url( add_query_arg( 'athis_previa', '1', $url_inicial ) ) . '"></iframe></div>';
	echo '</div></div></div>';
	athis_secoes_script( wp_list_pluck( $campos, 3 ) );
}

add_action( 'admin_post_athis_salvar_secao', function () {
	check_admin_referer( 'athis_secoes' );
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		wp_die( 'Sem permissão.', 403 );
	}
	$secoes  = athis_secoes();
	$aberta  = sanitize_title( wp_unslash( $_POST['athis_secao'] ?? '' ) );
	$entrada = isset( $_POST['athis_textos'] ) && is_array( $_POST['athis_textos'] ) ? wp_unslash( $_POST['athis_textos'] ) : array();
	$salvos  = get_option( 'athis_textos', array() );
	$salvos  = is_array( $salvos ) ? $salvos : array();
	foreach ( athis_textos_campos() as $chave => $c ) {
		if ( isset( $entrada[ $chave ] ) ) { // só os campos enviados; chaves desconhecidas são ignoradas
			$salvos[ $chave ] = athis_texto_limpar( $c[3], $entrada[ $chave ] );
		}
	}
	update_option( 'athis_textos', $salvos );
	if ( ! empty( $_POST['athis_insc_presente'] ) ) { // só quando os campos de Inscrições vieram no envio
		update_option( 'athis_inscricoes_urls', athis_inscricoes_limpar_urls( isset( $_POST['athis_inscricoes_urls'] ) ? wp_unslash( $_POST['athis_inscricoes_urls'] ) : array() ) );
		update_option( 'athis_inscricoes_ativos', athis_inscricoes_limpar_ativos( isset( $_POST['athis_inscricoes_ativos'] ) ? wp_unslash( $_POST['athis_inscricoes_ativos'] ) : array() ) );
	}
	athis_rd_salvar(); // links do rodapé (campos c[...] do mesmo formulário)
	wp_safe_redirect( add_query_arg( 'salvo', '1', athis_secoes_url( isset( $secoes[ $aberta ] ) ? $aberta : '' ) ) );
	exit;
} );

function athis_secoes_estilo() {
	?>
	<style>
		.athis-s-colunas { display: grid; grid-template-columns: minmax(280px, 400px) minmax(0, 1440px); gap: 20px; align-items: start; }
		.athis-s-form { max-width: 100%; }
		.athis-s-sec { background: #fff; border-left: 6px solid #c3c8cf; border-radius: 3px; margin-bottom: 8px; box-shadow: 0 2px 8px -5px rgba(11,31,58,.4); }
		.athis-s-sec[open] { border-left-color: #F5C800; }
		.athis-s-sec summary { display: flex; flex-direction: column; gap: 2px; padding: 12px 16px; cursor: pointer; list-style: none; color: #0B1F3A; }
		.athis-s-sec summary::-webkit-details-marker { display: none; }
		.athis-s-sec summary::after { content: "+"; position: absolute; right: 16px; font-weight: 700; }
		.athis-s-sec { position: relative; }
		.athis-s-sec summary::after { top: 12px; }
		.athis-s-sec[open] summary::after { content: "–"; }
		.athis-s-sec summary em { font-style: normal; color: #646970; font-size: 12px; }
		.athis-s-sec-corpo { padding: 4px 16px 6px; border-top: 1px solid #e0e3e7; }
		.athis-s-campo { margin: 14px 0; }
		.athis-s-campo label { display: block; margin-bottom: 4px; }
		.athis-s-previa { position: sticky; top: 42px; }
		.athis-s-previa h3 { margin: 0 0 4px; }
		.athis-s-frame { position: relative; overflow: hidden; border: 1px solid #c3c8cf; border-radius: 4px; background: #FFF9E4; }
		.athis-s-frame iframe { width: 1200px; border: 0; transform-origin: 0 0; background: #FFF9E4; }
		@media (max-width: 1280px) { .athis-s-colunas { grid-template-columns: 1fr; } .athis-s-previa { position: static; } }
	</style>
	<?php
}

/* Controla a prévia: acordeão (uma seção aberta por vez), troca de página do iframe e envio do texto digitado */
function athis_secoes_script( $tipos ) {
	?>
	<script>
	(function () {
		var iframe = document.getElementById('athis-s-iframe'), box = document.getElementById('athis-s-frame');
		var nota = document.getElementById('athis-s-nota'), inputAberta = document.getElementById('athis-s-aberta');
		var secoes = Array.prototype.slice.call(document.querySelectorAll('.athis-s-sec'));
		if (!iframe || !box || !secoes.length) { return; }
		var tipos = <?php echo wp_json_encode( $tipos ); ?>;
		var textoNota = nota.textContent;
		var LARG = 1200, ALT = 440;
		var paginaAtual = iframe.getAttribute('src');
		var ajusta = function () {
			ALT = Math.round(Math.min(1280, Math.max(640, (window.innerHeight - 280) * 2))); // altura acompanha a janela, entre 640 e 1280px
			var s = box.clientWidth / LARG;
			iframe.style.height = Math.round(ALT / s) + 'px';
			iframe.style.transform = 'scale(' + s + ')';
			box.style.height = ALT + 'px';
		};
		ajusta();
		window.addEventListener('resize', ajusta);

		var chavesDe = function (sec) {
			return Array.prototype.map.call(sec.querySelectorAll('[data-chave]'), function (p) { return p.getAttribute('data-chave'); });
		};
		var esc = function (t) { return t.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); };
		// semFoco: só atualiza o texto, sem rolar nem destacar
		var envia = function (chave, semFoco) {
			var campo = document.getElementById('txt_' + chave);
			if (!campo || !iframe.contentWindow) { return; }
			var valor = campo.value.trim() || campo.placeholder, html = tipos[chave] === 'html';
			if (html) { valor = esc(valor).replace(/&lt;(\/?)(strong|em)&gt;/g, '<$1$2>'); }
			iframe.contentWindow.postMessage({ athis: true, chave: chave, valor: valor, html: html, semFoco: !!semFoco }, window.location.origin);
		};
		// Inscrições: caixa "Mostrar este card" e link do formulário. Manda o estado completo (idempotente: pode repetir sem efeito colateral)
		var insc = Array.prototype.slice.call(document.querySelectorAll('[data-previa-card]'));
		var posta = function (alvo, valor, foco) {
			if (iframe.contentWindow) { iframe.contentWindow.postMessage({ athis: true, acao: 'vis', alvo: alvo, valor: !!valor, foco: !!foco }, window.location.origin); }
		};
		var enviaInsc = function (focoEm) {
			var algum = false;
			insc.forEach(function (c) {
				var k = c.getAttribute('data-previa-card'), u = document.querySelector('[data-previa-url="' + k + '"]');
				var tem = !!u && /^https:\/\/\S+/i.test(u.value.trim()); // o site só aceita https
				posta('insc_card_' + k, c.checked, focoEm === k && c.checked);
				posta('insc_link_' + k, tem);
				posta('insc_semlink_' + k, !tem);
				if (c.checked) { algum = true; }
			});
			posta('insc_vazio', !algum);
		};
		var chaveInsc = function (e) { var el = e.target && e.target.closest ? e.target.closest('[data-previa-card],[data-previa-url]') : null; return el ? (el.getAttribute('data-previa-card') || el.getAttribute('data-previa-url')) : null; };
		['input', 'change', 'focusin'].forEach(function (ev) {
			document.getElementById('athis-s-form').addEventListener(ev, function (e) {
				var k = chaveInsc(e);
				if (k) { enviaInsc(ev === 'input' && e.target.type === 'url' ? null : k); }
			});
		});
		var aberta = function () { return secoes.filter(function (s) { return s.open; })[0] || null; };
		var foca = function (sec) {
			var ch = sec ? chavesDe(sec)[0] : null;
			if (ch) { envia(ch, false); }
		};

		// Abrir uma seção fecha as outras e leva a prévia ao lugar dela
		var abre = function (sec) {
			secoes.forEach(function (o) { if (o !== sec) { o.open = false; } });
			inputAberta.value = sec.getAttribute('data-slug');
			if (window.history && history.replaceState) {
				history.replaceState(null, '', location.pathname + '?page=athis-secoes&secao=' + encodeURIComponent(sec.getAttribute('data-slug')));
			}
			var url = sec.getAttribute('data-url');
			if (!url) {
				box.style.display = 'none';
				nota.textContent = 'Este texto aparece no painel (Novo conteúdo) e não tem prévia aqui. Salve e confira lá.';
				return;
			}
			box.style.display = '';
			nota.textContent = textoNota;
			if (url !== paginaAtual) {
				paginaAtual = url;
				iframe.src = url; // ao carregar, o iframe avisa (athisPronto) e a prévia é sincronizada
			} else {
				foca(sec);
			}
		};
		secoes.forEach(function (sec) {
			sec.addEventListener('toggle', function () { if (sec.open) { abre(sec); } });
		});
		document.getElementById('athis-s-form').addEventListener('input', function (e) {
			var p = e.target.closest && e.target.closest('[data-chave]');
			if (p) { envia(p.getAttribute('data-chave'), false); }
		});
		document.getElementById('athis-s-form').addEventListener('focusin', function (e) {
			var p = e.target.closest && e.target.closest('[data-chave]');
			if (p) { envia(p.getAttribute('data-chave'), false); }
		});

		// Página da prévia carregou: aplica o que já foi digitado nas seções dessa página e foca a seção aberta
		window.addEventListener('message', function (e) {
			if (e.origin !== window.location.origin || !e.data || !e.data.athisPronto) { return; }
			secoes.forEach(function (sec) {
				if (sec.getAttribute('data-url') === paginaAtual) { chavesDe(sec).forEach(function (ch) { envia(ch, true); }); }
			});
			foca(aberta());
			if (insc.length && (paginaAtual || '').indexOf('/inscricoes') > -1) { enviaInsc(null); } // aplica o que já foi mexido e ainda não foi salvo
		});
		// Seção aberta de início sem prévia (ex.: instrução do formulário)
		var inicial = aberta();
		if (inicial && !inicial.getAttribute('data-url')) { abre(inicial); }
	})();
	</script>
	<?php
}
