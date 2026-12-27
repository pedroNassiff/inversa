#!/usr/bin/env python3
"""Verifica en Chrome headless el diseño del prototipo dentro de Divi.

Modo local (por defecto): arma páginas con la estructura que genera Divi (Theme Builder con header y footer, y
secciones → fila → columna → módulo de Código) más los estilos por defecto de Divi que rompían el ancho. Carga el CSS
y el JS reales del tema (sin CDN) y los bloques de prototipo/build/*.html.

Modo sitio: --url https://pre.inversaestudio.com/ revisa la home real y las páginas interiores.
  Si el staging tiene usuario y contraseña: INV_AUTH=usuario:contraseña python3 test/check_prototipo.py --url …
  (la contraseña se toma de la variable de entorno y no se guarda en ningún lado).

Qué comprueba:
  - el loader termina y desaparece en menos de 8 s (y la recarga en la misma sesión no lo repite);
  - los bloques ocupan todo el ancho, sin scroll horizontal;
  - el header queda fijo arriba al hacer scroll;
  - el agua del hero se dibuja y se mueve;
  - menú móvil: abre a pantalla completa y cierra con el botón y con Escape;
  - las apariciones terminan (separadores dibujados, bloques en su lugar);
  - un solo <h1> por página, sin errores de consola.
Requisitos: pip install playwright && playwright install chromium (o Chrome en /usr/bin/google-chrome).
Uso: python3 test/check_prototipo.py [--url URL] [--chrome RUTA]
Capturas en test/out/.
"""
import argparse, asyncio, os, re, subprocess, sys, time

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
THEME = os.path.join(ROOT, 'theme', 'divi-child-inversa')
BUILD = os.path.join(ROOT, 'prototipo', 'build')
OUT = os.path.join(ROOT, 'test', 'out')
SIM = os.path.join(ROOT, 'test', 'sim')

PAGES = {'inicio': 'home.html', 'nuestras-clases': 'clases.html', 'formaciones': 'formaciones.html',
         'retiros': 'retiros.html', 'bio': 'somos.html', 'alquiler': 'alquiler.html',
         'journal': 'journal.html', 'contacto': 'contacto.html'}

# Lo que hace Divi por defecto y que rompía el diseño (ancho de fila, padding, fondo blanco, títulos #333).
DIVI_DEFAULTS = """
body{font-family:'Open Sans',Arial,sans-serif;font-size:14px;color:#666;background:#fff;line-height:1.7em}
#page-container{position:relative;overflow-y:hidden;background:#fff}
h1,h2,h3,h4,h5,h6{color:#333;padding-bottom:10px;line-height:1em;font-weight:500}
p{padding-bottom:1em} a{color:#2ea3f2}
.et-l--body ul,.et-l--header ul,.et-l--footer ul{list-style-type:disc;padding:0 0 23px 1em;line-height:26px}
.et_pb_section{position:relative;background-color:#fff;padding:4% 0}
.et_pb_row{width:80%;max-width:1080px;margin:auto;position:relative;padding:2% 0}
.et_pb_column{float:left;position:relative;z-index:2;min-height:1px}
.et_pb_column_4_4{width:100%}
.et_pb_module{margin-bottom:2.75%}
.et_pb_row:after,.et_pb_section:after{content:"";display:block;clear:both}
"""


def php(code):
    stubs = os.path.join(ROOT, 'test', 'stubs.php')
    return subprocess.run(['php', '-r', f"require '{stubs}'; require_once get_stylesheet_directory().'/inc/svg-data.php'; "
                          f"require_once get_stylesheet_directory().'/inc/helpers.php'; {code}"],
                          capture_output=True, text=True, check=True).stdout


def divi_section(block):
    return (f'<div class="et_pb_section inv-sec"><div class="et_pb_row"><div class="et_pb_column et_pb_column_4_4">'
            f'<div class="et_pb_module et_pb_code"><div class="et_pb_code_inner">{block}</div></div></div></div></div>')


def blocks(html):
    parts = re.split(r'<!-- bloque: [\w-]+ -->', html)
    return [re.sub(r'<!--.*?-->', '', p).strip() for p in parts[1:]]


def build_sim():
    os.makedirs(SIM, exist_ok=True)
    rel = os.path.relpath(THEME, SIM)
    header = ''.join(divi_section(b) for b in blocks(open(os.path.join(BUILD, 'header.html')).read()))
    footer = ''.join(divi_section(b) for b in blocks(open(os.path.join(BUILD, 'footer.html')).read()))
    loader = php('echo inversa_loader_markup();')
    css = ''.join(f'<link rel="stylesheet" href="{rel}/assets/css/{c}">' for c in ('inversa.css', 'prototipo.css'))
    js = ''.join(f'<script src="{rel}/{s}"></script>' for s in (
        'assets/vendor/gsap.min.js', 'assets/vendor/ScrollTrigger.min.js', 'assets/vendor/MorphSVGPlugin.min.js',
        'assets/js/inversa-seal-data.js', 'assets/js/inversa.js', 'assets/js/prototipo.js'))
    for slug, fname in PAGES.items():
        body = ''.join(divi_section(b) for b in blocks(open(os.path.join(BUILD, fname)).read()))
        head_script = ("<script>try{if(sessionStorage.getItem('inv-loader-seen')){document.documentElement.classList.add('inv-loader-skip')}}catch(e){}</script>"
                       if slug == 'inicio' else '')
        page = (f'<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
                f'<style>{DIVI_DEFAULTS}</style>{css}{head_script}</head>'
                f'<body class="et-tb-has-header et-tb-has-footer inv-proto">{loader if slug == "inicio" else ""}'
                f'<div id="page-container"><div id="et-boc" class="et-boc">'
                f'<header class="et-l et-l--header"><div class="et_builder_inner_content">{header}</div></header>'
                f'<div id="et-main-area"><div id="main-content"><div class="et-l et-l--post"><div class="et_builder_inner_content">{body}</div></div></div>'
                f'<footer class="et-l et-l--footer"><div class="et_builder_inner_content">{footer}</div></footer></div>'
                f'</div></div>{js}</body></html>')
        open(os.path.join(SIM, slug + '.html'), 'w', encoding='utf-8').write(page)
    return {slug: 'file://' + os.path.join(SIM, slug + '.html') for slug in PAGES}


class Report:
    def __init__(self):
        self.fails = []

    def check(self, ok, label, detail=''):
        print(('  ✓ ' if ok else '  ✗ ') + label + (f' ({detail})' if detail else ''))
        if not ok:
            self.fails.append(label)


async def run(urls, chrome, auth):
    from playwright.async_api import async_playwright
    os.makedirs(OUT, exist_ok=True)
    r = Report()
    async with async_playwright() as p:
        kw = {'executable_path': chrome} if chrome else {}
        browser = await p.chromium.launch(args=['--allow-file-access-from-files'], **kw)
        ctx_kw = {}
        if auth:
            u, _, pw = auth.partition(':')
            ctx_kw['http_credentials'] = {'username': u, 'password': pw}

        # --- Home en escritorio
        print('Inicio · escritorio 1440×900')
        ctx = await browser.new_context(viewport={'width': 1440, 'height': 900}, **ctx_kw)
        page = await ctx.new_page()
        errors = []
        page.on('pageerror', lambda e: errors.append(str(e)))
        page.on('console', lambda m: m.type == 'error' and errors.append(m.text))
        t0 = time.time()
        await page.goto(urls['inicio'], wait_until='domcontentloaded')
        has_loader = await page.evaluate("!!document.getElementById('inversa-loader')")
        done = False
        while time.time() - t0 < 8:
            done = await page.evaluate("""(()=>{const l=document.getElementById('inversa-loader');
                return !l || l.classList.contains('is-done') || getComputedStyle(l).display==='none' || getComputedStyle(l).visibility==='hidden'})()""")
            if done:
                break
            await page.wait_for_timeout(100)
        el = time.time() - t0
        r.check(has_loader, 'el loader está en la home')
        r.check(done, 'el loader termina y desaparece en menos de 8 s', f'{el:.1f} s')
        r.check(await page.evaluate("document.documentElement.style.overflow!=='hidden'"), 'el scroll queda liberado al terminar')
        await page.screenshot(path=os.path.join(OUT, 'inicio-desktop-top.png'))

        widths = await page.evaluate("""[...document.querySelectorAll('.et-l--post .inv-p, .et-l--header .inv-p')].map(e=>Math.round(e.getBoundingClientRect().width))""")
        r.check(widths and all(w == 1440 for w in widths), 'los bloques ocupan todo el ancho', f'{sorted(set(widths))}')
        r.check(await page.evaluate("document.documentElement.scrollWidth<=innerWidth"), 'sin scroll horizontal')

        pix = await page.evaluate("""(()=>{const c=document.getElementById('water'); if(!c) return null;
            const x=c.getContext('2d'); const d=x.getImageData(0,0,c.width,c.height).data; let s=new Set();
            for(let i=0;i<d.length;i+=4*997) s.add(d[i]+','+d[i+1]+','+d[i+2]); return s.size})()""")
        r.check(pix is not None and pix > 20, 'el agua del hero se dibuja', f'{pix} colores')
        a = await page.evaluate("document.getElementById('water').toDataURL().length")
        await page.wait_for_timeout(600)
        b = await page.evaluate("document.getElementById('water').toDataURL().length")
        r.check(a != b, 'el agua se mueve')

        await page.evaluate("window.scrollTo(0, 1400)")
        await page.wait_for_timeout(400)
        top = await page.evaluate("document.querySelector('.site-header').getBoundingClientRect().top")
        r.check(abs(top) < 2, 'el header queda fijo arriba al hacer scroll', f'top={top:.0f}')

        # recorrer la página para disparar las apariciones
        h = await page.evaluate("document.documentElement.scrollHeight")
        for y in range(0, h, 500):
            await page.evaluate(f"window.scrollTo(0,{y})"); await page.wait_for_timeout(120)
        await page.wait_for_timeout(2200)
        seps = await page.evaluate("[...document.querySelectorAll('.inv-p .sep')].map(s=>getComputedStyle(s).clipPath)")
        r.check(seps and all(s in ('none', 'inset(0px)', 'inset(0px 0% 0px 0px)', 'inset(0px 0px 0px 0px)') or '0%' in s for s in seps),
                'los separadores se dibujan', ', '.join(sorted(set(seps))))
        ys = await page.evaluate("[...document.querySelectorAll('.inv-p .reveal')].map(e=>Math.abs(gsap.getProperty(e,'y')))")
        r.check(ys and max(ys) < 1, 'los bloques terminan en su lugar', f'{len(ys)} bloques, y máx {max(ys) if ys else "-"}')
        await page.screenshot(path=os.path.join(OUT, 'inicio-desktop-full.png'), full_page=True)
        h1 = await page.evaluate("document.querySelectorAll('h1').length")
        r.check(h1 == 1, 'un solo h1', str(h1))
        r.check(not errors, 'sin errores de consola', '; '.join(errors[:3]))

        await page.reload(wait_until='domcontentloaded')
        await page.wait_for_timeout(300)
        r.check(await page.evaluate("""(()=>{const l=document.getElementById('inversa-loader');
            return !l||getComputedStyle(l).display==='none'})()"""), 'al recargar en la misma sesión no se repite el loader')
        await ctx.close()

        # --- Home en móvil: menú
        print('Inicio · móvil 390×844')
        ctx = await browser.new_context(viewport={'width': 390, 'height': 844}, is_mobile=True, has_touch=True, **ctx_kw)
        page = await ctx.new_page()
        errors = []
        page.on('pageerror', lambda e: errors.append(str(e)))
        await page.goto(urls['inicio'], wait_until='load')
        await page.wait_for_timeout(4200)
        r.check(await page.evaluate("document.documentElement.scrollWidth<=innerWidth"), 'sin scroll horizontal en móvil')
        await page.tap('#menu')
        await page.wait_for_timeout(900)
        nav = await page.evaluate("""(()=>{const n=document.getElementById('nav'),b=n.getBoundingClientRect();
            return {open:n.classList.contains('open'),w:Math.round(b.width),h:Math.round(b.height),pos:getComputedStyle(n).position}})()""")
        r.check(nav['open'] and nav['pos'] == 'fixed' and nav['w'] >= 389 and nav['h'] >= 843, 'el menú abre a pantalla completa', str(nav))
        await page.screenshot(path=os.path.join(OUT, 'inicio-mobile-menu.png'))
        await page.tap('#menu')
        await page.wait_for_timeout(300)
        r.check(not await page.evaluate("document.getElementById('nav').classList.contains('open')"), 'el menú cierra con el botón')
        await page.tap('#menu'); await page.wait_for_timeout(200)
        await page.keyboard.press('Escape'); await page.wait_for_timeout(200)
        r.check(not await page.evaluate("document.getElementById('nav').classList.contains('open')"), 'el menú cierra con Escape')
        await page.screenshot(path=os.path.join(OUT, 'inicio-mobile-full.png'), full_page=True)
        r.check(not errors, 'sin errores de consola en móvil', '; '.join(errors[:3]))
        await ctx.close()

        # --- Páginas interiores
        for slug in [s for s in PAGES if s != 'inicio']:
            for vw, vh, tag in ((1440, 900, 'desktop'), (390, 844, 'mobile')):
                ctx = await browser.new_context(viewport={'width': vw, 'height': vh}, **ctx_kw)
                page = await ctx.new_page()
                errors = []
                page.on('pageerror', lambda e: errors.append(str(e)))
                await page.goto(urls[slug], wait_until='load')
                hh = await page.evaluate("document.documentElement.scrollHeight")
                for y in range(0, hh, 600):
                    await page.evaluate(f"window.scrollTo(0,{y})"); await page.wait_for_timeout(60)
                await page.wait_for_timeout(1800)
                res = await page.evaluate("""({h1:document.querySelectorAll('h1').length,
                    over:document.documentElement.scrollWidth-innerWidth,
                    widths:[...new Set([...document.querySelectorAll('.et-l--post .inv-p')].map(e=>Math.round(e.getBoundingClientRect().width)))]})""")
                ok = res['h1'] == 1 and res['over'] <= 0 and res['widths'] == [vw] and not errors
                r.check(ok, f'/{slug}/ · {tag}', f"h1={res['h1']} desborde={res['over']} anchos={res['widths']}" + (f" errores={errors[:2]}" if errors else ''))
                await page.screenshot(path=os.path.join(OUT, f'{slug}-{tag}.png'), full_page=True)
                await ctx.close()
        await browser.close()
    print('\n' + ('TODO OK' if not r.fails else f'{len(r.fails)} fallas: ' + '; '.join(r.fails)))
    print(f'Capturas en {os.path.relpath(OUT, ROOT)}/')
    return 0 if not r.fails else 1


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--url', help='sitio real, ej. https://pre.inversaestudio.com/')
    ap.add_argument('--chrome', default='/usr/bin/google-chrome' if os.path.exists('/usr/bin/google-chrome') else None)
    a = ap.parse_args()
    if a.url:
        base = a.url.rstrip('/')
        urls = {s: (base + '/' if s == 'inicio' else f'{base}/{s}/') for s in PAGES}
    else:
        urls = build_sim()
    sys.exit(asyncio.run(run(urls, a.chrome, os.environ.get('INV_AUTH'))))


if __name__ == '__main__':
    main()
