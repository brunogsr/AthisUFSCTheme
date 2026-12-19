/* Botão das comunidades (Atlas): encolhe a caixa do texto até a linha mais larga,
   para a seta ficar colada no texto mesmo quando ele quebra em várias linhas. */
(function () {
	function ajusta() {
		document.querySelectorAll('.porta-cta .porta-txt').forEach(function (el) {
			el.style.width = '';
			var r = document.createRange();
			r.selectNodeContents(el);
			var maior = 0;
			Array.prototype.forEach.call(r.getClientRects(), function (c) {
				if (c.width > maior) { maior = c.width; }
			});
			if (maior > 0) { el.style.width = Math.ceil(maior) + 'px'; }
		});
	}
	window.addEventListener('load', ajusta);
	window.addEventListener('resize', ajusta);
	if (document.fonts && document.fonts.ready) { document.fonts.ready.then(ajusta); }
})();
