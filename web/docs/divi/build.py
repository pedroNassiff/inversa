#!/usr/bin/env python3
"""Genera los layouts de Divi (biblioteca) para importar: header.json e inicio.json.

Los textos salen de prototipo/index.html (referencia aprobada). Los shortcodes son los del child theme
(theme/divi-child-inversa/inc/shortcodes.php). Revisar en qa antes de publicar.
Uso: python3 docs/divi/build.py
"""
import json, os, re, secrets

HERE = os.path.dirname(os.path.abspath(__file__))
V = '_builder_version="4.27.0"'

def sec(*rows, cls=""):
    c = f' module_class="{cls}"' if cls else ''
    return f'[et_pb_section fb_built="1" {V}{c}]' + ''.join(rows) + '[/et_pb_section]'

def row(*cols):
    # Divi necesita column_structure en la fila para dibujar las columnas (ej. 1_3,1_3,1_3).
    structure = ','.join(re.search(r'type="([^"]+)"', c).group(1) for c in cols)
    return f'[et_pb_row column_structure="{structure}" {V}]' + ''.join(cols) + '[/et_pb_row]'

def col(*mods, type_="4_4"):
    return f'[et_pb_column type="{type_}" {V}]' + ''.join(mods) + '[/et_pb_column]'

def code(content):
    return f'[et_pb_code {V}]{content}[/et_pb_code]'

def text(html, cls=""):
    c = f' module_class="{cls}"' if cls else ''
    return f'[et_pb_text {V}{c}]{html}[/et_pb_text]'

def button(label, url, cls="inv-btn inv-btn--solid"):
    return f'[et_pb_button button_url="{url}" button_text="{label}" module_class="{cls}" {V}][/et_pb_button]'

def slug(title):
    import unicodedata, re as _re
    t = unicodedata.normalize("NFKD", title).encode("ascii", "ignore").decode()
    return _re.sub(r"[^a-z0-9]+", "-", t.lower()).strip("-")

def layout(title, content):
    # Formato de exportación de Divi 4.27 (context "et_builder_layouts"): cada layout es un objeto con
    # post_content como texto y los metadatos como listas.
    return {
        "ID": 0,
        "post_title": title,
        "post_name": slug(title),
        "post_content": content,
        "post_excerpt": "",
        "post_status": "publish",
        "comment_status": "closed",
        "ping_status": "closed",
        "post_type": "et_pb_layout",
        "post_meta": {
            "_et_pb_use_builder": ["on"],
            "_et_pb_built_for_post_type": ["page"],
            "_et_pb_page_layout": ["et_no_sidebar"],
            # sin _et_pb_predefined_layout: la biblioteca de Divi oculta los layouts que lo tienen
        },
        "terms": {"1": {"name": "layout", "slug": "layout", "taxonomy": "layout_type"}},
    }

def bundle(layouts):
    data = {}
    for title, content in layouts:
        data[secrets.token_hex(16)] = layout(title, content)
    return {"context": "et_builder_layouts", "data": data}

def write(name, obj):
    path = os.path.join(HERE, name)
    with open(path, "w", encoding="utf-8") as f:
        json.dump(obj, f, ensure_ascii=False, indent=2)
    print("escrito", path)

# ---------------------------------------------------------------- header
header = sec(row(col(code('[inversa_brand href="/" color="arena" size="46"]'))), cls="inv-header")
write("header.json", bundle([("Inversa · Header", header)]))

# ---------------------------------------------------------------- inicio
sep = lambda color, bg: code(f'[inversa_sep n="1" color="{color}" bg="{bg}"]')

hero = sec(
    row(col(
        code('[inversa_figure n="3" parallax="1" floor="1" height="min(78vh,720px)"]'),
        text('<h1>Handstands, yoga y movimiento en Poblenou</h1>'
             '<p>Clases de handstand, yoga y entrenamiento corporal progresivo frente al mar, en Barcelona. '
             'Te acompañamos desde cero hasta niveles avanzados.</p>'),
        button("Reservar una clase", "/clases/"),
        button("Ver las clases", "/clases/", "inv-btn inv-btn--light"),
    )),
    cls="inv-hero",
)


clases_cards = [
    ("Handstands", "Handstands e invertidas · Flexi y handstands · Handstands avanzados"),
    ("Yoga", "Vinyasa · Power Vinyasa · Deep Vinyasa · Vinyasa ENG/RUS · Astro-Yoga ENG · Rocket III"),
    ("Fuerza y movimiento", "Calistenia · Animal Flow · Somático · Bioenergética"),
]
clases = sec(
    row(col(text('<h2>Nuestras clases</h2>'))),
    row(*[col(
        code(f'[inversa_seal rest="2" size="120" color="arena" label=""]'),
        text(f'<h3>{t}</h3><p>{d}</p>'),
        button("Ver horario", "/clases/horario/", "inv-btn inv-btn--oliva"),
        type_="1_3", ) for t, d in clases_cards], ),
    cls="inv-clases",
)

horario = sec(
    row(col(text('<h2>Esta semana en Inversa</h2>'
                 '<p>Vista previa del horario. El bloque de reservas es el widget de Eversports: se actualiza solo y desde ahí se reserva.</p>'))),
    row(col(code('[inversa_eversports id="PEGAR_ID_WIDGET" fallback="https://www.eversports.es/" label="Reservar"]'))),
    cls="inv-horario",
)

formaciones = sec(
    row(col(text('<h2>Aprender a enseñar el mundo del revés</h2>'
                 '<p>Programas para profundizar en la técnica de las invertidas y en cómo acompañar a otros en el proceso, '
                 'con la metodología de Inversa: biomecánica, flexibilidad activa, control motor y entrenamiento progresivo.</p>'),
            button("Ver formaciones", "/formaciones/"))),
    cls="inv-formaciones",
)

journal_items = [
    ("Cuerpo y sistema nervioso", "Cómo aprende el cuerpo un gesto nuevo, y por qué la paciencia es parte de la técnica."),
    ("Cómo empezar con el handstand", "Lo que necesitás antes de tu primera vertical: muñecas, hombros, core y miedo a caer."),
    ("Flexibilidad activa vs. pasiva", "Por qué no alcanza con estirar, y cómo construimos rango de movimiento con fuerza."),
]
journal = sec(
    row(col(text('<h2>Journal</h2>'))),
    row(*[col(text(f'<h3>{t}</h3><p>{d}</p>'), button("Leer", "/journal/", "inv-btn inv-btn--light"), type_="1_3")
          for t, d in journal_items]),
    cls="inv-journal",
)

inicio = [
    ("Inversa · Inicio · hero", hero),
    ("Inversa · Inicio · intro", sec(row(col(sep("rosa", "arena"), text('<h2>Una comunidad viva y en movimiento.</h2><p>Un espacio donde reconectar lo que nunca debió sentirse separado.</p>'))))),
    ("Inversa · Inicio · clases", clases),
    ("Inversa · Inicio · horario", horario),
    ("Inversa · Inicio · formaciones", formaciones),
    ("Inversa · Inicio · journal", journal),
]
write("inicio.json", bundle(inicio))
