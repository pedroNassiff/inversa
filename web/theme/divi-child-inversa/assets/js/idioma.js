/* Selector de idioma del header (ES / EN).
 * El HTML trae los links fijos, y TranslatePress los reescribe según la página
 * (en /en/ el link de ES terminaba apuntando a /en/). Acá se recalculan desde la URL:
 * el idioma activo queda marcado y cada link va a la misma página en su idioma. */
(function () {
	'use strict';

	function init() {
		var isEn = /^en/i.test(document.documentElement.lang || '');
		var path = window.location.pathname || '/';
		var base = path.replace(/^\/en(?=\/|$)/, '') || '/';
		var hrefEs = base;
		var hrefEn = base === '/' ? '/en/' : '/en' + base;

		document.querySelectorAll('.langs, .nav-langs').forEach(function (box) {
			var links = box.querySelectorAll('a');
			if (links.length !== 2) { return; }
			mark(links[0], 'ES', hrefEs, !isEn);
			mark(links[1], 'EN', hrefEn, isEn);
		});
	}

	function mark(a, label, href, active) {
		a.setAttribute('href', href);
		if (active) {
			a.setAttribute('aria-current', 'true');
			a.innerHTML = '<b>' + label + '</b>';
		} else {
			a.removeAttribute('aria-current');
			a.textContent = label;
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
