/**
 * Filtros por território (Vitrine de Experiências e Biblioteca).
 * Cada botão tem data-filter="<slug do território>" (ou "all")
 * e cada card tem data-terr="<slug do território>".
 */
(function () {
  function setupFilters(btnSelector, itemSelector) {
    var btns = document.querySelectorAll(btnSelector);
    var items = document.querySelectorAll(itemSelector);

    btns.forEach(function (btn) {
      // Leitores de tela anunciam qual filtro está ligado
      btn.setAttribute('aria-pressed', btn.classList.contains('active') ? 'true' : 'false');
      btn.addEventListener('click', function () {
        btns.forEach(function (b) { b.classList.remove('active'); b.setAttribute('aria-pressed', 'false'); });
        btn.classList.add('active');
        btn.setAttribute('aria-pressed', 'true');

        var filterValue = btn.getAttribute('data-filter');

        items.forEach(function (item) {
          if (filterValue === 'all' || item.getAttribute('data-terr') === filterValue) {
            item.classList.remove('hidden');
          } else {
            item.classList.add('hidden');
          }
        });
      });
    });
  }

  setupFilters('#exp-filters .filter-btn', '#exp-grid .exp-slot');
  setupFilters('#lib-filters .filter-btn', '#lib-grid .lib-slot');
})();

/**
 * Carrossel da vitrine de projetos: mostra N por vez (data-por-pagina) entre os que passam no filtro.
 * Os cards fora da página atual recebem a classe "fora"; o filtro por território usa "hidden".
 * A troca de página é suave (some deslizando e entra do outro lado) e a altura da área fica fixa
 * (a da página mais alta), para as setas e o botão nunca mudarem de lugar.
 */
(function () {
  var nav = document.getElementById('exp-nav');
  var grade = document.getElementById('exp-grid');
  if (!nav || !grade) { return; }
  var caixa = grade.parentNode; // .exp-carrossel
  var porPagina = parseInt(nav.dataset.porPagina, 10) || 6;
  var rotulo = document.getElementById('exp-pag');
  var ant = document.getElementById('exp-ant');
  var prox = document.getElementById('exp-prox');
  var pagina = 0;
  var trocando = false;
  var reduzir = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function visiveis() { // só os cards que passam no filtro entram na conta
    return Array.prototype.filter.call(grade.querySelectorAll('.exp-slot'), function (el) {
      return !el.classList.contains('hidden');
    });
  }

  function mostrar(lista, p) {
    lista.forEach(function (el, i) {
      var dentro = i >= p * porPagina && i < (p + 1) * porPagina;
      el.classList.toggle('fora', !dentro);
      if (dentro) { el.classList.add('dentro'); } // garante que o card apareça mesmo sem a animação de rolagem
    });
  }

  // Altura da página mais alta: a área não muda de tamanho ao trocar de página
  function fixarAltura(lista, total) {
    caixa.style.minHeight = '';
    var maior = 0;
    for (var p = 0; p < total; p++) {
      mostrar(lista, p);
      maior = Math.max(maior, caixa.offsetHeight);
    }
    caixa.style.minHeight = maior + 'px';
    mostrar(lista, pagina);
  }

  function desenhar() {
    var lista = visiveis();
    var total = Math.max(1, Math.ceil(lista.length / porPagina));
    pagina = Math.min(pagina, total - 1);
    fixarAltura(lista, total);
    // setas e contador só aparecem quando há para onde ir
    rotulo.hidden = total < 2;
    rotulo.textContent = (pagina + 1) + ' de ' + total;
    ant.hidden = pagina === 0;
    prox.hidden = pagina >= total - 1;
  }

  function ir(novaPagina) {
    if (trocando || novaPagina === pagina) { return; }
    var dir = novaPagina > pagina ? 1 : -1;
    if (reduzir) { pagina = novaPagina; desenhar(); return; }
    trocando = true;
    grade.style.setProperty('--dx', (-dir * 36) + 'px');
    grade.classList.add('saindo'); // some deslizando para o lado oposto
    setTimeout(function () {
      pagina = novaPagina;
      desenhar();
      grade.classList.add('sem-trans'); // posiciona do outro lado sem animar...
      grade.style.setProperty('--dx', (dir * 36) + 'px');
      void grade.offsetWidth;
      grade.classList.remove('sem-trans', 'saindo'); // ...e desliza até o lugar
      setTimeout(function () { trocando = false; }, 300);
    }, 280);
  }

  ant.addEventListener('click', function () { ir(pagina - 1); });
  prox.addEventListener('click', function () { ir(pagina + 1); });
  // trocar o filtro volta para a primeira página (este ouvinte roda depois do que aplica o filtro)
  document.querySelectorAll('#exp-filters .filter-btn').forEach(function (btn) {
    btn.addEventListener('click', function () { pagina = 0; desenhar(); });
  });
  window.addEventListener('load', desenhar); // as fotos mudam a altura dos cards
  window.addEventListener('resize', desenhar);
  desenhar();
})();

/**
 * Menu do celular: abre e fecha o painel de links.
 */
(function () {
  var nav = document.querySelector('.navbar');
  var btn = document.querySelector('.nav-toggle');
  if (!nav || !btn) { return; }

  function definir(aberto) {
    nav.classList.toggle('open', aberto);
    btn.setAttribute('aria-expanded', aberto ? 'true' : 'false');
    btn.setAttribute('aria-label', aberto ? 'Fechar menu' : 'Abrir menu');
  }

  btn.addEventListener('click', function () {
    definir(!nav.classList.contains('open'));
  });

  nav.querySelectorAll('.nav-links a').forEach(function (a) {
    a.addEventListener('click', function () { definir(false); });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { definir(false); }
  });
})();
