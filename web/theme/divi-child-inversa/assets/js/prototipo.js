/**
 * Inversa — comportamiento de los bloques del prototipo aprobado (prototipo/template.html) dentro de Divi.
 *
 * El sello, el hover que fluye entre posturas, las apariciones por visibilidad y el loader viven en
 * assets/js/inversa.js y se usan desde acá con window.Inversa. Este archivo solo agrega lo propio del diseño:
 * - menú móvil a pantalla completa (header);
 * - agua del hero (canvas que simula el video del mar hasta que esté el video de stock);
 * - hover del logo y de las tarjetas de clases;
 * - apariciones: separadores que se dibujan, bloques que suben, figura que se invierte, foto que se abre;
 * - efectos ligados al scroll (ScrollTrigger): texto sobre la ola y parallax de las figuras grandes.
 *
 * Sin dependencias externas: GSAP, ScrollTrigger y MorphSVG salen de assets/vendor (ver functions.php).
 */
(function () {
	'use strict';

	function init() {
		if (!document.querySelector('.inv-p')) { return; }

		var I = window.Inversa || {};
		var gsap = window.gsap;
		var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var touch = window.matchMedia('(hover: none)').matches;
		var onView = I.onView || function (el, fn) { fn(); };

		initMenu(gsap, reduce);
		initWater(reduce);
		initSeals(I, onView, reduce, touch);
		if (gsap && !reduce) {
			initReveals(gsap, onView);
			initScroll(gsap);
		}
	}

	/* ---------- Menú móvil ---------- */
	function initMenu(gsap, reduce) {
		var menu = document.getElementById('menu');
		var nav = document.getElementById('nav');
		var hdr = menu && menu.closest('.site-header');
		if (!menu || !nav || !hdr) { return; }

		function set(open) {
			nav.classList.toggle('open', open);
			hdr.classList.toggle('menu-open', open);
			menu.setAttribute('aria-expanded', String(open));
			menu.textContent = open ? 'Cerrar' : 'Menú';
			document.body.style.overflow = open ? 'hidden' : '';
			if (open && gsap && !reduce) {
				gsap.fromTo(nav.querySelectorAll('a'), { y: 24, opacity: 0 },
					{ y: 0, opacity: 1, duration: 0.6, stagger: 0.04, ease: 'expo.out', overwrite: true });
			}
		}

		menu.addEventListener('click', function () { set(!nav.classList.contains('open')); });
		nav.addEventListener('click', function (e) { if (e.target.closest('a')) { set(false); } });
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && nav.classList.contains('open')) { set(false); menu.focus(); }
		});
		// Si se agranda la ventana con el menú abierto, se cierra (en escritorio el menú es la barra).
		var desktop = window.matchMedia('(min-width: 981px)');
		var onChange = function (m) { if (m.matches && nav.classList.contains('open')) { set(false); } };
		if (desktop.addEventListener) { desktop.addEventListener('change', onChange); } else { desktop.addListener(onChange); }
	}

	/* ---------- Agua del hero: líneas de luz sobre el agua al atardecer ---------- */
	function initWater(reduce) {
		var c = document.getElementById('water');
		if (!c || !c.getContext) { return; }
		var x = c.getContext('2d');
		var w = 0, h = 0, t = 0, raf = 0, running = false, visible = true;
		var dpr = Math.min(window.devicePixelRatio || 1, 2);
		var bands = 70;

		function size() {
			w = c.clientWidth; h = c.clientHeight;
			c.width = Math.max(1, Math.round(w * dpr)); c.height = Math.max(1, Math.round(h * dpr));
			x.setTransform(dpr, 0, 0, dpr, 0, 0);
		}

		function draw() {
			var g = x.createLinearGradient(0, 0, 0, h);
			g.addColorStop(0, '#3a2716'); g.addColorStop(0.45, '#5a3d1f'); g.addColorStop(0.7, '#2b1a10'); g.addColorStop(1, '#140b07');
			x.fillStyle = g; x.fillRect(0, 0, w, h);
			for (var i = 0; i < bands; i++) {
				var yb = (i / bands) * h * 1.1 - h * 0.05, depth = i / bands;
				var amp = 4 + depth * 14, freq = 0.004 + (1 - depth) * 0.004, sp = 0.25 + depth * 0.6;
				x.beginPath();
				for (var px = -20; px <= w + 20; px += 14) {
					var y = yb + Math.sin(px * freq + t * sp + i * 1.7) * amp + Math.sin(px * freq * 2.3 - t * sp * 0.7 + i) * amp * 0.4;
					if (px === -20) { x.moveTo(px, y); } else { x.lineTo(px, y); }
				}
				var glow = Math.max(0, Math.sin(t * 0.35 + i * 0.9)) * (1 - Math.abs(depth - 0.42) * 1.6);
				x.strokeStyle = 'rgba(' + (232 - depth * 40) + ',' + (176 - depth * 60) + ',' + (104 - depth * 50) + ',' + (0.05 + glow * 0.32) + ')';
				x.lineWidth = 1 + depth * 5; x.stroke();
			}
		}

		function loop() {
			draw();
			if (running) { t += 0.016; raf = window.requestAnimationFrame(loop); }
		}

		// Solo anima cuando se ve: fuera de pantalla o con la pestaña oculta, no gasta batería.
		function update() {
			var should = !reduce && visible && !document.hidden;
			if (should && !running) { running = true; raf = window.requestAnimationFrame(loop); }
			if (!should && running) { running = false; window.cancelAnimationFrame(raf); }
		}

		size(); draw();
		window.addEventListener('resize', function () { size(); draw(); });
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (es) { visible = es[0].isIntersecting; update(); }).observe(c);
		}
		document.addEventListener('visibilitychange', update);
		update();
	}

	/* ---------- Hover del sello: logo (header y footer) y tarjetas de clases ---------- */
	function initSeals(I, onView, reduce, touch) {
		if (!I.hoverFlow) { return; }
		document.querySelectorAll('.inv-p .brand').forEach(function (b) {
			var s = b.querySelector('svg.seal');
			if (s) { I.hoverFlow(b, s); }
		});
		document.querySelectorAll('.inv-p .family').forEach(function (card) {
			var s = card.querySelector('svg.seal');
			if (!s) { return; }
			var go = I.hoverFlow(card, s);
			// En pantallas táctiles no hay hover: la figura fluye una vez cuando la tarjeta aparece.
			if (touch && !reduce) { onView(card, go, 0.6); }
		});
	}

	/* ---------- Apariciones por visibilidad ---------- */
	function initReveals(gsap, onView) {
		document.querySelectorAll('.inv-p .sep').forEach(function (s) {
			gsap.set(s, { clipPath: 'inset(0 100% 0 0)' });
			// Se observa el contenedor: un elemento recortado a área 0 nunca "entra" en pantalla.
			onView(s.parentElement, function () {
				gsap.to(s, { clipPath: 'inset(0 0% 0 0)', duration: 1.8, ease: 'power2.inOut' });
			}, 0.5);
		});

		document.querySelectorAll('.inv-p .reveal').forEach(function (el) {
			gsap.set(el, { y: 34 });
			onView(el, function () { gsap.to(el, { y: 0, duration: 1.1, ease: 'expo.out' }); }, 0.15);
		});

		// Figura que se da vuelta y foto que se abre: por sección (Somos en la home, Somos y equipos en las páginas).
		document.querySelectorAll('.inv-p section').forEach(function (sec) {
			var inv = sec.querySelectorAll('.invert');
			var ph = sec.querySelectorAll('.photo-seal');
			if (!inv.length && !ph.length) { return; }
			if (inv.length) { gsap.set(inv, { rotation: 180, transformOrigin: '50% 50%' }); }
			if (ph.length) { gsap.set(ph, { clipPath: 'circle(42% at 50% 45%)' }); }
			onView(sec, function () {
				if (inv.length) { gsap.to(inv, { rotation: 0, duration: 1.8, ease: 'power3.inOut', delay: 0.2 }); }
				if (ph.length) { gsap.to(ph, { clipPath: 'circle(85% at 50% 45%)', duration: 1.6, ease: 'power2.inOut', stagger: 0.08 }); }
			}, 0.3);
		});
	}

	/* ---------- Efectos ligados al scroll (si el scroll no llega, quedan quietos y visibles) ---------- */
	function initScroll(gsap) {
		if (!window.ScrollTrigger) { return; }
		gsap.registerPlugin(window.ScrollTrigger);

		var tp = document.getElementById('wavetp');
		var hero = tp && tp.closest('.hero');
		if (tp && hero) {
			gsap.to(tp, { attr: { startOffset: '-38%' }, ease: 'none',
				scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: 1 } });
		}

		document.querySelectorAll('.inv-p .giant-wrap').forEach(function (g) {
			var host = g.closest('section') || g;
			gsap.fromTo(g, { yPercent: -16 }, { yPercent: 16, ease: 'none',
				scrollTrigger: { trigger: host, start: 'top bottom', end: 'bottom top', scrub: 0.6 } });
		});

		// Divi carga fuentes e imágenes después: al terminar se recalculan las posiciones.
		window.addEventListener('load', function () { window.ScrollTrigger.refresh(); });
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
