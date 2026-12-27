#!/usr/bin/env python3
"""Genera los layouts de Divi (JSON para Divi → Biblioteca → Importar) a partir de prototipo/build/*.html.

prototipo/build.py escribe un .html por página con bloques marcados <!-- bloque: x -->. Acá cada bloque pasa a ser
una sección de Divi con un módulo de Código, a lo ancho (clase "inv-sec", sin padding ni ancho máximo).
El CSS ya no sale de acá: lo genera prototipo/build.py (theme/.../assets/css/prototipo.css).

Directivas que pueden venir en los .html:
  <!-- divi: blog (reemplaza este bloque) -->              el bloque anterior pasa a ser el módulo Blog (clase inv-blog)
  <!-- divi: contact_form (después de este bloque) -->     se agrega el módulo Formulario de contacto

Uso: python3 prototipo/build.py && python3 docs/divi/build_prototipo.py
Salida: docs/divi/<pagina>.json (header, footer, inicio, clases, formaciones, retiros, somos, alquiler, journal, contacto)
        theme/divi-child-inversa/layouts/<pagina>.txt (el mismo contenido, para Herramientas → Inversa · Páginas)
"""
import json, os, re, secrets

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
SRC = os.path.join(ROOT, 'prototipo', 'build')
HERE = os.path.dirname(os.path.abspath(__file__))
THEME_LAYOUTS = os.path.join(ROOT, 'theme', 'divi-child-inversa', 'layouts')
V = '_builder_version="4.27.0"'

# archivo de prototipo/build → (nombre del JSON, título en la biblioteca de Divi)
PAGES = [
    ('header.html', 'header', 'Inversa · Header'),
    ('footer.html', 'footer', 'Inversa · Footer'),
    ('home.html', 'inicio', 'Inversa · Inicio'),
    ('clases.html', 'clases', 'Inversa · Nuestras clases'),
    ('formaciones.html', 'formaciones', 'Inversa · Formaciones'),
    ('retiros.html', 'retiros', 'Inversa · Retiros'),
    ('somos.html', 'somos', 'Inversa · Somos'),
    ('alquiler.html', 'alquiler', 'Inversa · Alquiler de sala'),
    ('journal.html', 'journal', 'Inversa · Journal'),
    ('journal-columna.html', 'journal-columna', 'Inversa · Journal · La columna'),
    ('journal-invertidas.html', 'journal-invertidas', 'Inversa · Journal · Invertidas I'),
    ('contacto.html', 'contacto', 'Inversa · Contacto'),
    ('reserva.html', 'reserva', 'Inversa · Reserva tu clase'),
]

FLAT = 'custom_padding="0px||0px||false|false" custom_margin="0px||0px||false|false"'


def full_section(label, html):
    """Un bloque del prototipo: sección + fila + columna + Código, todo a lo ancho."""
    return (f'[et_pb_section fb_built="1" admin_label="{label}" module_class="inv-sec" {FLAT} {V}]'
            f'[et_pb_row column_structure="4_4" width="100%" max_width="none" {FLAT} {V}]'
            f'[et_pb_column type="4_4" {V}][et_pb_code admin_label="{label}" {V}]{html}[/et_pb_code]'
            f'[/et_pb_column][/et_pb_row][/et_pb_section]')


def boxed_section(label, module, bg='#E2DABD'):
    """Módulo nativo de Divi en una fila de 1180 px, con el fondo de la marca."""
    return (f'[et_pb_section fb_built="1" admin_label="{label}" background_color="{bg}" '
            f'custom_padding="72px||96px||false|false" {V}]'
            f'[et_pb_row width="90%" max_width="1180px" {V}][et_pb_column type="4_4" {V}]{module}'
            f'[/et_pb_column][/et_pb_row][/et_pb_section]')


BLOG = (f'[et_pb_blog fullwidth="off" posts_number="9" show_author="off" show_comments="off" '
        f'show_pagination="on" module_class="inv-blog" {V}][/et_pb_blog]')

CONTACT = (f'[et_pb_contact_form email="hola@inversaestudio.com" title="" submit_button_text="Enviar" '
           f'success_message="Gracias, te respondemos pronto." captcha="on" module_class="inv-form" {V}]'
           f'[et_pb_contact_field field_id="Name" field_title="Nombre" {V}][/et_pb_contact_field]'
           f'[et_pb_contact_field field_id="Email" field_title="Email" field_type="email" {V}][/et_pb_contact_field]'
           f'[et_pb_contact_field field_id="Message" field_title="Mensaje" field_type="text" fullwidth_field="on" {V}]'
           f'[/et_pb_contact_field][/et_pb_contact_form]')


def page_content(html):
    parts = re.split(r'<!-- bloque: ([\w-]+) -->', html)
    out = []
    for name, chunk in zip(parts[1::2], parts[2::2]):
        directives = re.findall(r'<!-- divi: (\w+)', chunk)
        block = re.sub(r'<!--.*?-->', '', chunk).strip()
        if 'blog' in directives:
            out.append(boxed_section(f'Bloque {name} (Blog)', BLOG, '#CDC697'))
            continue
        out.append(full_section(f'Bloque {name}', block))
        if 'contact_form' in directives:
            out.append(boxed_section('Formulario de contacto', CONTACT))
    return ''.join(out)


def layout(title, content, ltype):
    return {
        "ID": 0, "post_title": title, "post_name": re.sub(r'[^a-z0-9]+', '-', title.lower()).strip('-'),
        "post_content": content, "post_excerpt": "", "post_status": "publish",
        "comment_status": "closed", "ping_status": "closed", "post_type": "et_pb_layout",
        "post_meta": {"_et_pb_use_builder": ["on"], "_et_pb_built_for_post_type": ["page"],
                      "_et_pb_page_layout": ["et_no_sidebar"]},
        "terms": {"1": {"name": ltype, "slug": ltype, "taxonomy": "layout_type"}},
    }


def bundle(title, content):
    # Header y footer son una sola sección: van como tipo "section", que es lo que deja insertar el Theme Builder.
    ltype = 'section' if content.count('[et_pb_section') == 1 else 'layout'
    return {"context": "et_builder_layouts", "data": {secrets.token_hex(16): layout(title, content, ltype)}}


os.makedirs(THEME_LAYOUTS, exist_ok=True)
for fname, out, title in PAGES:
    path = os.path.join(SRC, fname)
    if not os.path.exists(path):
        raise SystemExit(f'Falta {path}: corré primero python3 prototipo/build.py')
    content = page_content(open(path, encoding='utf-8').read())
    assert '[' not in re.sub(r'\[/?et_pb_[^\]]*\]', '', content), f'{fname}: hay corchetes sueltos que Divi leería como shortcodes'
    json.dump(bundle(title, content), open(os.path.join(HERE, out + '.json'), 'w', encoding='utf-8'),
              ensure_ascii=False, indent=2)
    open(os.path.join(THEME_LAYOUTS, out + '.txt'), 'w', encoding='utf-8').write(content)
    print(f'{out}.json · {content.count("[et_pb_section")} secciones · {len(content) // 1024} KB')
