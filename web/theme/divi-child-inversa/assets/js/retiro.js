// Retiro: abre el popup una vez por visita (sessionStorage) y lo cierra con X, Esc o clic afuera.
(function () {
	document.body.classList.add('inv-retiro-on');
	var pop = document.getElementById('inv-retiro-pop');
	if (!pop) return;
	var KEY = 'inv-retiro-pop-visto';
	function cerrar() { pop.hidden = true; try { sessionStorage.setItem(KEY, '1'); } catch (e) {} }
	pop.querySelector('.inv-retiro-pop__x').addEventListener('click', cerrar);
	pop.addEventListener('click', function (e) { if (e.target === pop) cerrar(); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !pop.hidden) cerrar(); });
	var visto = false; try { visto = sessionStorage.getItem(KEY) === '1'; } catch (e) {}
	if (!visto) setTimeout(function () { pop.hidden = false; pop.querySelector('.inv-retiro-pop__x').focus(); }, 1200);
})();
