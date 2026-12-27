/**
 * Acrescenta "(abre em nova aba)" ao nome dos links com target="_blank",
 * inclusive os que vêm do conteúdo editado no painel.
 */
(function () {
	var aviso = ' (abre em nova aba)';

	document.querySelectorAll('a[target="_blank"]').forEach(function (link) {
		var rotulo = link.getAttribute('aria-label');

		if (rotulo) {
			if (!/nova (aba|janela)/i.test(rotulo)) {
				link.setAttribute('aria-label', rotulo + aviso);
			}
			return;
		}

		if (/nova (aba|janela)/i.test(link.textContent)) {
			return;
		}

		var texto = document.createElement('span');
		texto.className = 'visually-hidden';
		texto.textContent = aviso;
		link.appendChild(texto);
	});
})();
