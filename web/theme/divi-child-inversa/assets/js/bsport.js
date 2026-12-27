// Calendario de bsport (empresa 5750) dentro del horario. Si no carga en 6 s, muestra el botón de respaldo.
(function () {
	var ID = 'bsport-widget-inv', COMPANY = 5750;
	var box = document.getElementById(ID);
	if (!box) return;
	var fb = document.getElementById('bsport-fallback');
	function mount() {
		if (window.BsportWidget) {
			window.BsportWidget.mount({ parentElement: ID, companyId: COMPANY, franchiseId: null, widgetType: 'calendar', config: { calendar: {} } });
		}
	}
	if (window.BsportWidget) { mount(); }
	else if (!document.getElementById('bsport-widget-cdn')) {
		var s = document.createElement('script');
		s.id = 'bsport-widget-cdn';
		s.src = 'https://cdn.bsport.io/scripts/widget.js';
		s.setAttribute('data-cookieconsent', 'ignore');
		s.onload = mount;
		document.head.appendChild(s);
	} else { setTimeout(mount, 500); }
	setTimeout(function () { if (fb && !box.hasChildNodes()) fb.hidden = false; }, 6000);
// Estados de cada clase (texto del botón de bsport):
//  - pasada o en curso: se oculta la tarjeta.
//  - completa: se muestra "Completa" y se quita el botón (sin CTA).
//  - con lugar: se deja tal cual (botón de reserva).
// Los textos se comparan en minúsculas; agregar palabras acá si bsport usa otras.
var BS_HIDE = /closed|cerrad|ongoing|en curso|pasad|past|finished|terminad/i;
var BS_FULL = /full|lleno|llena|completo|completa|sold out|agotad/i;

function bsPulirClases() {
	document.querySelectorAll('#' + ID + ' .bs-offer-list-item__content').forEach(function (item) {
		if (item.dataset.invDone === '1') return;
		var btn = item.querySelector('.bs-book-button-card');
		var txt = ((btn && btn.textContent) || '').trim();
		if (btn && BS_HIDE.test(txt)) { item.style.display = 'none'; item.dataset.invDone = '1'; return; }
		if (btn && BS_FULL.test(txt)) {
			var etiq = document.createElement('div');
			etiq.className = 'inv-completa';
			etiq.textContent = 'Completa';
			btn.replaceWith(etiq);
			item.dataset.invDone = '1';
		}
	});
}

if (box) {
	new MutationObserver(bsPulirClases).observe(box, { childList: true, subtree: true });
	bsPulirClases();
}

})();
