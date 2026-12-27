#!/usr/bin/env python3
"""Desarma un backup .wpress (All-in-One WP Migration) sin el plugin.

Formato: bloques de [cabecera de 4377 bytes][contenido]. Cabecera = nombre (255) + tamaño (14)
+ mtime (12) + ruta (4096), en ASCII rellenado con ceros. Un bloque de cabecera vacío marca el final.

Uso: python3 wpress_extract.py backup.wpress carpeta_destino [prefijo_tablas]
Deja database.sql (con el prefijo de tablas ya puesto), package.json y wp-content/.
"""
import os, sys

HEADER = 4377
PREFIX_MARK = b'SERVMASK_PREFIX_'
CHUNK = 1024 * 1024


def field(raw):
    return raw.split(b'\0', 1)[0].decode('utf-8', 'replace')


def safe_join(root, *parts):
    path = os.path.normpath(os.path.join(root, *parts))
    if not path.startswith(os.path.abspath(root) + os.sep):
        raise ValueError('ruta fuera del destino: %s' % path)
    return path


def copy(src, dst, size, prefix=None):
    os.makedirs(os.path.dirname(dst), exist_ok=True)
    with open(dst, 'wb') as out:
        if prefix is None:
            left = size
            while left:
                buf = src.read(min(CHUNK, left))
                if not buf:
                    raise EOFError('el archivo está cortado')
                out.write(buf)
                left -= len(buf)
        else:
            # El SQL se procesa por líneas para cambiar el prefijo sin cargarlo entero en memoria.
            left, tail = size, b''
            while left:
                buf = src.read(min(CHUNK, left))
                if not buf:
                    raise EOFError('el archivo está cortado')
                left -= len(buf)
                data = tail + buf
                cut = data.rfind(b'\n') + 1 if left else len(data)
                out.write(data[:cut].replace(PREFIX_MARK, prefix))
                tail = data[cut:]


def main():
    if len(sys.argv) < 3:
        sys.exit(__doc__)
    src_path, dest = sys.argv[1], os.path.abspath(sys.argv[2])
    prefix = (sys.argv[3] if len(sys.argv) > 3 else 'wp_').encode()
    total = os.path.getsize(src_path)
    files = 0
    with open(src_path, 'rb') as src:
        while True:
            head = src.read(HEADER)
            if len(head) < HEADER or head == b'\0' * HEADER:
                break
            name = field(head[0:255])
            size = int(field(head[255:269]) or 0)
            path = field(head[281:4377])
            rel = os.path.join(path, name) if path not in ('', '.') else name
            if rel in ('database.sql', 'package.json', 'multisite.json', 'blogs.json'):
                dst = safe_join(dest, rel)
            else:
                dst = safe_join(dest, 'wp-content', rel)
            copy(src, dst, size, prefix if rel == 'database.sql' else None)
            files += 1
            if files % 500 == 0:
                print('  %d archivos · %d%%' % (files, src.tell() * 100 // total), flush=True)
    print('Listo: %d archivos en %s' % (files, dest))


if __name__ == '__main__':
    main()
