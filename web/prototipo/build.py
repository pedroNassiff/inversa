import json, os
os.chdir(os.path.dirname(os.path.abspath(__file__)))  # se puede correr desde cualquier carpeta
a=json.load(open("build/assets.json")); iso=a["iso"]; F=a["fonts"]
t=open("template.html").read(); t0=t
t=t.replace("gsap&&gsap.set('#ld-ring',{opacity:1})","window.gsap&&gsap.set('#ld-ring',{opacity:1})")
P=lambda ds:"".join(f'<path d="{d}"/>' for d in ds)
VB='viewBox="190 73 461 449"'
static_parts=[iso["ring"]]+iso["horizon"]+iso["waves"]+iso["dots"]+iso["arcs"]+iso["rays"]
loader=(f'<svg id="ld-seal" {VB} role="img" aria-label="Inversa">'
 f'<circle id="ld-track" cx="420.5" cy="297.5" r="219" fill="none" stroke="currentColor" stroke-width="9" opacity=".18"/>'
 f'<circle id="ld-progress" cx="420.5" cy="297.5" r="219" fill="none" stroke="currentColor" stroke-width="9" pathLength="1" stroke-dasharray="1" stroke-dashoffset="0" transform="rotate(-90 420.5 297.5)"/>'
 f'<path id="ld-ring" d="{iso["ring"]}" opacity="0"/>'
 f'<g id="ld-arcs">{P(iso["arcs"])}</g><g id="ld-rays">{P(iso["rays"])}</g>'
 f'<g id="ld-horizon">{P(iso["horizon"])}</g><g id="ld-waves">{P(iso["waves"])}</g><g id="ld-dots">{P(iso["dots"])}</g>'
 f'<path id="ld-fig" data-fig d="{iso["figs"]["logo"]}"/><path data-flow d="{iso["outer"]["4"]}" opacity="0"/></svg>')
def seal(idattr="",rest="logo",style="width:46px;height:46px;color:var(--arena)"):
    rays="".join(f'<path class="ray" d="{d}"/>' for d in iso["rays"])
    waves="".join(f'<path class="wave" d="{d}"/>' for d in iso["waves"])
    body=P([iso["ring"]]+iso["horizon"]+iso["dots"]+iso["arcs"])
    return (f'<svg {idattr} class="seal" data-rest="{rest}" {VB} aria-hidden="true" style="{style};overflow:visible"><g fill="currentColor">{body}{rays}{waves}'
            f'<path data-fig d="{iso["figs"][rest]}"/><path data-flow d="{iso["outer"][rest]}"/></g></svg>')
def vb(bb,pad=0): x0,y0,x1,y1=bb; return f'{x0-pad:.1f} {y0-pad:.1f} {x1-x0+2*pad:.1f} {y1-y0+2*pad:.1f}'
lt=a["logotipo"]
wordmark=f'<svg class="wordmark" viewBox="{vb(lt["bb"],4)}" aria-hidden="true"><g fill="currentColor">{P(lt["d"])}</g></svg>'
def fig(n,cls="",style=""):
    o=a["recurso figura "+str(n)]
    return f'<svg class="{cls}" viewBox="{vb(o["bb"],6)}" aria-hidden="true" style="{style}"><g fill="currentColor">{P(o["d"])}</g></svg>'
def sep(n,bg,col):
    o=a["renglon "+str(n)]; x0,y0,x1,y1=o["bb"]
    return f'<div class="sep-wrap" style="background:{bg}"><svg class="sep" viewBox="{x0:.1f} {y0-10:.1f} {x1-x0:.1f} {y1-y0+20:.1f}" preserveAspectRatio="none" aria-hidden="true" style="height:clamp(30px,4.2vw,58px);color:{col}">{P(o["d"])}</svg></div>'
o=a["renglon 2"]; x0,y0,x1,y1=o["bb"]
wline=f'<svg class="wline" viewBox="{x0:.1f} {y0:.1f} {x1-x0:.1f} {y1-y0:.1f}" preserveAspectRatio="none" aria-hidden="true" style="overflow:visible"><g fill="currentColor">{P(o["d"])}</g></svg>'
c="color:var(--arena)"
R={"__F_GELOURA__":F["geloura"],"__F_JL__":F["juturuLight"],"__F_JR__":F["juturuRegular"],"__F_JM__":F["juturuMedium"],
"__LOADER_SVG__":loader,"__HEADER_SEAL__":seal('id="inv-header-seal"'),"__HEADER_SEAL2__":seal(),"__WORDMARK__":wordmark,
"__SEP_ARENA__":sep(1,"var(--arena)","var(--rosa)"),"__SEP_CAQUI__":sep(3,"var(--arena)","var(--oliva)"),
"__SEP_ARENA2__":sep(2,"var(--arena)","var(--caqui)"),"__SEP_CAQUI2__":sep(1,"var(--arena)","var(--bordo)"),
"__WLINE__":wline,**{f"__SEAL_{k}__":seal("",k,"width:100%;height:100%") for k in ["4","logo","2","3"]},
"__FLOOR__":(lambda o:f'<svg class="floor" viewBox="{o["bb"][0]:.1f} {o["bb"][1]-6:.1f} {o["bb"][2]-o["bb"][0]:.1f} {o["bb"][3]-o["bb"][1]+12:.1f}" preserveAspectRatio="none" aria-hidden="true" style="height:22px">{P(o["d"])}</svg>')(a["renglon 3"]),
"__OUT_JSON__":json.dumps(iso["outer"]),
"__GIANT__":fig(2,"giant"),"__PHOTO_FIG__":fig(1),"__INVERT__":fig(4,"invert"),
"__THUMB_A__":fig(3),"__THUMB_B__":fig(4),"__FIGS_JSON__":json.dumps(iso["figs"])}
for k,v in R.items():
    assert k in t or k=="__PHOTO_FIG__",k; t=t.replace(k,v)
open("index.html","w").write(t); print("index.html",len(t)//1024,"KB")

# ---------------------------------------------------------------------------------------------
# Exportación para WordPress + Divi (no cambia index.html):
#   theme/divi-child-inversa/assets/css/prototipo.css   CSS del diseño, sin @font-face, acotado a .inv-p + divi.css
#   build/header.html, home.html, footer.html y una página por archivo de pages/
#   Cada bloque va marcado con <!-- bloque: nombre --> y envuelto en <div class="inv-p">, listo para un módulo de Código.
import os, re
HERE = os.path.dirname(os.path.abspath(__file__))
THEME_CSS = os.path.join(HERE, "..", "theme", "divi-child-inversa", "assets", "css", "prototipo.css")
OUT = os.path.join(HERE, "build")

# URLs del sitio para las anclas del prototipo (se cambian acá, en un solo lugar)
LINKS = {"#inicio": "/", "#clases": "/nuestras-clases/", "#horario": "/nuestras-clases/#horario",
         "#formaciones": "/formaciones/", "#retiro": "/retiros/", "#alquiler": "/alquiler/",
         "#journal": "/journal/", "#somos": "/bio/", "#contacto": "/contacto/"}
# Lo que es del prototipo como maqueta y no va al sitio
DROP_SEL = (".proto-bar", "#loader", "#ld-seal", ".video-note")
SCOPE = ".inv-p"

def render(html):
    for k, v in R.items():
        html = html.replace(k, v)
    html = re.sub(r"__FIG_(\d)_([a-z-]+)__", lambda m: fig(int(m.group(1)), m.group(2)), html)
    html = re.sub(r"__SEP_(\d)_([a-z-]+)_([a-z-]+)__",
                  lambda m: sep(int(m.group(1)), f"var(--{m.group(2)})", f"var(--{m.group(3)})"), html)
    left = re.findall(r"__[A-Z][A-Za-z0-9_]*__", html)
    assert not left, f"placeholders sin resolver: {left}"
    return html

def scope_selector(sel):
    sel = sel.strip()
    if not sel or sel.startswith(DROP_SEL):
        return []
    if sel in (":root", "html"):
        return [sel]
    if sel == "body":
        return ["body.inv-proto", SCOPE]
    if sel == "*":
        return [SCOPE, f"{SCOPE} *"]
    return [f"{SCOPE} {sel}"]

def scope_css(css):
    out, i = [], 0
    while i < len(css):
        j = css.find("{", i)
        if j < 0:
            break
        head = css[i:j].strip()
        depth, k = 1, j + 1
        while depth:
            depth += {"{": 1, "}": -1}.get(css[k], 0); k += 1
        body = css[j + 1:k - 1]
        i = k
        head = re.sub(r"/\*.*?\*/", "", head, flags=re.S).strip()
        if head.startswith("@font-face"):
            continue
        if head.startswith("@media") or head.startswith("@supports"):
            inner = scope_css(body)
            if inner.strip():
                out.append(f"{head}{{\n{inner}}}")
            continue
        if head.startswith("@"):
            out.append(f"{head}{{{body}}}"); continue
        sels = [s for part in head.split(",") for s in scope_selector(part)]
        if sels:
            out.append(f"{','.join(sels)}{{{body.strip()}}}")
    return "\n".join(out) + "\n"

def fix_links(html, ids_here):
    # data-href manda en el sitio (CTAs que en la maqueta son anclas)
    html = re.sub(r'href="[^"]*"(\s+)data-href="([^"]*)"', r'href="\2"', html)
    def anchor(m):
        a = m.group(1)
        if a[1:] in ids_here or a not in LINKS:
            return m.group(0)
        return f'href="{LINKS[a]}"'
    return re.sub(r'href="(#[\w-]+)"', anchor, html)

def compact(html):
    # Divi puede meter <p>/<br> en los saltos de línea del módulo de Código: los bloques van en una línea por elemento
    html = re.sub(r">\s*\n\s*<", "><", html.strip())
    return re.sub(r"\s*\n\s*", " ", html)

def blocks(html):
    """[(nombre, html, directivas)] a partir de las marcas <!-- bloque: x -->"""
    parts = re.split(r"<!-- bloque: ([\w-]+) -->", html)
    out = []
    for name, chunk in zip(parts[1::2], parts[2::2]):
        out.append((name, chunk.strip()))
    return out

def wrap(name, html, extra=""):
    return f'<!-- bloque: {name} -->\n<div class="inv-p{extra}" data-bloque="{name}">{compact(html)}</div>\n'

def ids_of(html):
    return set(re.findall(r'\sid="([\w-]+)"', html))

HEAD = "<!-- Generado por prototipo/build.py. No editar: cambiar template.html o pages/*.html y volver a correr el build. -->\n"
os.makedirs(OUT, exist_ok=True)

# CSS
src_css = t0[t0.find("<style>") + 7:t0.find("</style>")]
css = ("/* Diseño del prototipo aprobado. Generado por prototipo/build.py desde template.html + divi.css: no editar. */\n"
       + scope_css(src_css) + "\n" + open(os.path.join(HERE, "divi.css"), encoding="utf-8").read())
assert "@font-face" not in css and "data:font" not in css
open(THEME_CSS, "w", encoding="utf-8").write(css)

# Header, home y footer desde el index renderizado
hs = t.find('<header class="site-header"'); he = t.find("</header>", hs) + 9
header = fix_links(t[hs:he], set())
ms = t.find('<main id="inicio">') + len('<main id="inicio">'); me = t.find("</main>", ms)
main = re.sub(r'<span class="video-note">.*?</span>', "", t[ms:me])
fs = t.find("<footer>"); fe = t.find("</footer>", fs) + 9
footer = fix_links(t[fs:fe], set())
home_blocks = blocks(main)
home_ids = ids_of(main)
HOME = {n: h for n, h in home_blocks}

open(os.path.join(OUT, "header.html"), "w", encoding="utf-8").write(HEAD + wrap("header", header, " inv-p--header"))
open(os.path.join(OUT, "footer.html"), "w", encoding="utf-8").write(HEAD + wrap("footer", footer, " inv-p--footer"))
open(os.path.join(OUT, "home.html"), "w", encoding="utf-8").write(
    HEAD + "".join(wrap(n, fix_links(h, home_ids)) for n, h in home_blocks))

# Páginas interiores
pages_dir = os.path.join(HERE, "pages")
for fname in sorted(os.listdir(pages_dir)):
    if not fname.endswith(".html"):
        continue
    src = render(open(os.path.join(pages_dir, fname), encoding="utf-8").read())
    src = re.sub(r"<!-- incluir: ([\w-]+) -->", lambda m: f"<!-- bloque: {m.group(1)} -->\n" + HOME[m.group(1)], src)
    ids = ids_of(src)
    out = HEAD
    for name, h in blocks(src):
        directives = re.findall(r"<!-- divi: [^>]*-->", h)
        h = re.sub(r"<!-- divi: [^>]*-->", "", h).strip()
        out += wrap(name, fix_links(h, ids)) + "".join(d + "\n" for d in directives)
    open(os.path.join(OUT, fname), "w", encoding="utf-8").write(out)
    print("build/" + fname, len(out) // 1024, "KB")
print("build/header.html, home.html, footer.html ·", "prototipo.css", len(css) // 1024, "KB")
