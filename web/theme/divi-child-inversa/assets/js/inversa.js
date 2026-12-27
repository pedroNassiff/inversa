/**
 * Inversa — movimiento del sitio.
 *
 * - sealFlow(): la figura del sello fluye entre posturas. Fluye la silueta (outer) y al llegar
 *   aparece la figura con detalle (figs). Es el mismo efecto en el loader, el hover del logo y las cards.
 * - Loader de la home: una vez por sesión; al terminar el sello viaja al logo del header.
 * - Apariciones por visibilidad (IntersectionObserver): separadores, figura que se invierte.
 * - Efectos ligados al scroll (ScrollTrigger): texto sobre la ola, parallax de figuras.
 */
(function () {
	'use strict';

	var DATA = window.INVERSA_SEAL || {};
	var FIGS = DATA.figs || {};
	var OUT = DATA.outer || {};
	var SEQ = DATA.seq || ['4', '2', '3', 'logo'];
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var touch = window.matchMedia('(hover: none)').matches;
	var gsap = window.gsap;
	var canMorph = !!(gsap && window.MorphSVGPlugin);

	if (canMorph) { gsap.registerPlugin(window.MorphSVGPlugin); }

	/* ---------- Utilidades ---------- */
	function onView(el, fn, threshold) {
		if (!el) { return; }
		if (!('IntersectionObserver' in window)) { fn(); return; }
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) { io.disconnect(); fn(); }
			});
		}, { threshold: fitThreshold(el, threshold || 0.35) });
		io.observe(el);
	}

	// Un elemento más alto que la pantalla nunca llega a mostrar el 35%: el umbral se ajusta a lo que entra.
	function fitThreshold(el, t) {
		var h = el.getBoundingClientRect().height || 1;
		return Math.max(0, Math.min(t, (window.innerHeight / h) * 0.8));
	}

	function poseChain(from, to, full) {
		var i = SEQ.indexOf(from), out = [];
		for (var k = 1; k <= SEQ.length; k++) {
			var p = SEQ[(i + k) % SEQ.length];
			out.push(p);
			if (!full && p === to) { break; }
		}
		return out;
	}

	/* ---------- Flujo del sello (genérico) ---------- */
	function sealFlow(svg, opts) {
		opts = opts || {};
		var fig = svg.querySelector('[data-fig]');
		var flow = svg.querySelector('[data-flow]');
		var from = opts.from || svg.getAttribute('data-rest') || 'logo';
		var to = opts.to || svg.getAttribute('data-rest') || 'logo';
		var step = opts.step || 0.5;
		var tl = gsap.timeline({ defaults: { ease: 'power2.inOut' } });

		tl.set(flow, { attr: { d: OUT[from] }, opacity: 1 }).to(fig, { opacity: 0, duration: 0.12 }, 0);
		poseChain(from, to, !!opts.full).forEach(function (p) {
			tl.to(flow, { morphSVG: OUT[p], duration: step });
		});
		tl.add(function () { fig.setAttribute('d', FIGS[to]); })
			.to(fig, { opacity: 1, duration: 0.18 })
			.to(flow, { opacity: 0, duration: 0.18 }, '<');

		var rays = svg.querySelectorAll('.ray'), waves = svg.querySelectorAll('.wave');
		if (rays.length) {
			tl.fromTo(rays, { scale: 1 }, { scale: 1.25, transformOrigin: '50% 50%', duration: 0.3, stagger: 0.05, yoyo: true, repeat: 1, ease: 'sine.inOut' }, 0);
		}
		if (waves.length) {
			tl.fromTo(waves, { x: 0 }, { x: 10, duration: 0.5, stagger: 0.08, yoyo: true, repeat: 1, ease: 'sine.inOut' }, 0);
		}
		return tl;
	}

	function bindHover(trigger, svg) {
		var busy = false;
		function go() {
			if (busy || reduce || !canMorph) { return; }
			busy = true;
			sealFlow(svg, { full: true, step: 0.42 }).eventCallback('onComplete', function () { busy = false; });
		}
		trigger.addEventListener('mouseenter', go);
		trigger.addEventListener('focusin', go);
		return go;
	}

	function initSeals() {
		document.querySelectorAll('.inv-brand').forEach(function (brand) {
			var svg = brand.querySelector('[data-inversa-seal]');
			if (svg) { bindHover(brand, svg); }
		});
		document.querySelectorAll('[data-inversa-seal]').forEach(function (svg) {
			if (svg.closest('.inv-brand')) { return; }
			var card = svg.closest('.inv-card') || svg.parentElement;
			var go = bindHover(card, svg);
			if (touch && !reduce) { onView(card, go, 0.6); }
		});
	}

	/* ---------- Loader ---------- */
	var loaderGuard = 0;
	function finishLoader(loader) {
		loader = loader || document.getElementById('inversa-loader');
		if (!loader || loader.classList.contains('is-done')) { return; }
		clearTimeout(loaderGuard);
		loader.classList.add('is-done');
		loader.setAttribute('hidden', '');
		document.documentElement.style.overflow = '';
		try { sessionStorage.setItem('inv-loader-seen', '1'); } catch (e) { /* sin storage */ }
	}

	function runLoader() {
		var loader = document.getElementById('inversa-loader');
		if (!loader) { return; }
		var seen = false;
		try { seen = sessionStorage.getItem('inv-loader-seen') === '1'; } catch (e) { /* sin storage */ }
		if (seen || document.documentElement.classList.contains('inv-loader-skip') || reduce || !canMorph) {
			finishLoader(loader);
			return;
		}
		loader.style.animation = 'none'; // el JS toma el control: se apaga la red de seguridad del CSS…
		loaderGuard = setTimeout(function () { finishLoader(loader); }, 6500); // …y esta la reemplaza: pase lo que pase, a los 6,5 s se va
		document.documentElement.style.overflow = 'hidden';

		var seal = document.getElementById('inv-loader-seal');
		var fig = seal.querySelector('[data-fig]');
		var cnt = document.getElementById('inv-ld-count');
		var count = { v: 0 };

		var tl = gsap.timeline({ defaults: { ease: 'sine.inOut' } });
		tl.from(['#inv-ld-track', '#inv-ld-horizon', '#inv-ld-waves', '#inv-ld-dots', fig], { opacity: 0, duration: 0.5, ease: 'power2.out' }, 0)
			.to('#inv-ld-progress', { strokeDashoffset: 0, duration: 2.4, ease: 'power1.inOut' }, 0)
			.to(count, { v: 100, duration: 2.4, ease: 'power1.inOut', onUpdate: function () { cnt.textContent = Math.round(count.v); } }, 0)
			.from('#inv-ld-arcs path', { opacity: 0, scale: 0.6, transformOrigin: '50% 100%', duration: 0.8, stagger: 0.1, ease: 'power3.out' }, 0.2)
			.from('#inv-ld-rays path', { opacity: 0, scale: 0, transformOrigin: '50% 50%', duration: 0.6, stagger: 0.09, ease: 'back.out(2)' }, 0.35)
			.fromTo('#inv-ld-waves path', { x: -8 }, { x: 8, duration: 1.2, repeat: 1, yoyo: true, stagger: 0.12 }, 0.2)
			.add(sealFlow(seal, { from: '4', to: 'logo', step: 0.6 }), 0.45)
			.to('#inv-ld-ring', { opacity: 1, duration: 0.4 }, 2.25)
			.to(['#inv-ld-progress', '#inv-ld-track', cnt], { opacity: 0, duration: 0.35 }, 2.35)
			.add(function () {
				var target = document.getElementById('inv-header-seal');
				var out = gsap.timeline({ onComplete: function () { finishLoader(loader); } });
				var visible = target && target.getBoundingClientRect().width > 0;
				if (visible) {
					var a = seal.getBoundingClientRect(), b = target.getBoundingClientRect();
					out.to(seal, {
						x: (b.left + b.width / 2) - (a.left + a.width / 2),
						y: (b.top + b.height / 2) - (a.top + a.height / 2),
						scale: b.width / a.width, duration: 0.8, ease: 'power3.inOut'
					});
				}
				out.to(loader, { backgroundColor: 'rgba(32,19,14,0)', opacity: visible ? 1 : 0, duration: 0.5, ease: 'power2.out' }, visible ? 0.35 : 0);
			}, 2.6);
	}

	/* ---------- Apariciones y scroll ---------- */
	function initReveals() {
		if (!gsap || reduce) { return; }

		document.querySelectorAll('.inv-sep').forEach(function (s) {
			gsap.set(s, { clipPath: 'inset(0 100% 0 0)' });
			// Se observa el contenedor: un elemento recortado a área 0 nunca "entra" en pantalla.
			onView(s.parentElement, function () {
				gsap.to(s, { clipPath: 'inset(0 0% 0 0)', duration: 1.8, ease: 'power2.inOut' });
			}, 0.5);
		});

		document.querySelectorAll('.inv-invert').forEach(function (el) {
			gsap.set(el, { rotation: 180, transformOrigin: '50% 50%' });
			onView(el, function () { gsap.to(el, { rotation: 0, duration: 1.8, ease: 'power3.inOut', delay: 0.2 }); }, 0.3);
		});

		if (window.ScrollTrigger) {
			gsap.registerPlugin(window.ScrollTrigger);
			document.querySelectorAll('.inv-wave-text textPath').forEach(function (tp) {
				var host = tp.closest('.et_pb_section') || tp.closest('svg');
				gsap.to(tp, { attr: { startOffset: '-38%' }, ease: 'none', scrollTrigger: { trigger: host, start: 'top top', end: 'bottom top', scrub: 1 } });
			});
			if (!touch) {
				document.querySelectorAll('.inv-parallax').forEach(function (el) {
					var host = el.closest('.et_pb_section') || el;
					gsap.fromTo(el, { yPercent: -16 }, { yPercent: 16, ease: 'none', scrollTrigger: { trigger: host, start: 'top bottom', end: 'bottom top', scrub: 0.6 } });
				});
			}
		}
	}

	/* ---------- API para otros scripts del tema (assets/js/prototipo.js) ---------- */
	window.Inversa = {
		sealFlow: sealFlow,
		hoverFlow: bindHover,
		onView: onView,
		runLoader: runLoader,
		finishLoader: finishLoader,
		reduce: reduce,
		touch: touch
	};

	/* ---------- Eversports: si el widget no aparece en 6 s, se muestra el botón de respaldo ---------- */
	function initEversports() {
		document.querySelectorAll('.inv-eversports').forEach(function (box) {
			var fb = box.querySelector('.inv-ev-fallback');
			if (!fb) { return; }
			setTimeout(function () {
				var host = box.querySelector('[data-eversports-widget-id]');
				var rendered = host && (host.shadowRoot || host.children.length) && host.getBoundingClientRect().height > 40;
				if (!rendered) { fb.hidden = false; }
			}, 6000);
		});
	}

	function init() {
		initEversports();
		runLoader();
		if (gsap) { initSeals(); }
		initReveals();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
