# Del prototipo a Divi

Una sola fuente: `prototipo/template.html` (la home aprobada) y `prototipo/pages/*.html` (las páginas interiores, hechas con los mismos componentes).

```
python3 prototipo/build.py              # → prototipo/index.html (maqueta)
                                        # → prototipo/build/{header,home,footer,clases,…}.html (bloques para Divi)
                                        # → theme/divi-child-inversa/assets/css/prototipo.css
python3 docs/divi/build_prototipo.py    # → docs/divi/*.json (layouts para Divi → Biblioteca → Importar)
python3 test/check_prototipo.py         # verificación en Chrome headless (simula Divi)
python3 test/check_prototipo.py --url https://pre.inversaestudio.com/   # la misma verificación sobre el sitio
```

No se edita a mano nada de lo generado (`index.html`, `build/*.html`, `prototipo.css`, `*.json`).

## Cómo se arma cada bloque
- Cada `<!-- bloque: x -->` es una sección de Divi con un módulo de Código. La sección lleva la clase `inv-sec`, que la deja a lo ancho, sin padding ni fondo.
- Adentro va `<div class="inv-p">…</div>`: todo el CSS del prototipo está acotado a `.inv-p`, así no toca el resto de WordPress.
- `prototipo.css` y `prototipo.js` se cargan en todo el sitio. El body lleva la clase `inv-proto`, que agrega `functions.php`.
- El loader es el del tema (`#inversa-loader`). Sale solo en la home, una vez por sesión, termina en el sello del header (`#inv-header-seal`) y se va a más tardar a los 6,5 s.

## Cargar en WordPress
Lo más rápido es **Herramientas → Inversa · Páginas**, en el wp-admin:
- Lista cada página con su estado: no existe, contenido anterior o diseño nuevo.
- "Cargar diseño" lo hace página por página y "Cargar todo" lo hace con todas de una vez.
- Crea las páginas que faltan (Formaciones, Alquiler, Journal).
- Guarda el contenido anterior, que vuelve con "Restaurar anterior".
- Al terminar, borra el CSS estático de Divi.
- En producción pide escribir el dominio.

El contenido sale de `theme/divi-child-inversa/layouts/*.txt`, que genera `build_prototipo.py`, así que primero hay que desplegar el tema:
```
python3 prototipo/build.py && python3 docs/divi/build_prototipo.py && ./inv deploy staging
```

A mano, con los JSON de esta carpeta:
1. Divi → Biblioteca → Importar.
2. Theme Builder: el header global usa la plantilla "Inversa · Header" y el footer global, "Inversa · Footer".
3. En cada página: Usar el Constructor de Divi → Cargar desde la biblioteca.

En las dos formas:
- Journal usa el módulo Blog de Divi, con la clase `inv-blog`.
- Contacto usa el módulo Formulario de contacto de Divi, con captcha y destino hola@inversaestudio.com.

## URLs
Se definen en `LINKS`, dentro de `prototipo/build.py`:

| Página | URL |
|---|---|
| Clases | /nuestras-clases/ |
| Horario | /nuestras-clases/#horario |
| Formaciones | /formaciones/ |
| Talleres y retiros | /retiros/ |
| Alquiler | /alquiler/ |
| Journal | /journal/ |
| Somos | /bio/ |
| Contacto | /contacto/ |

Si una página tiene otro slug en WordPress, se cambia ahí y se regenera.

## Pendiente
- **Video del hero:** cuando esté el video de stock, reemplaza al canvas `#water`.
- **Horario:** sigue siendo la vista previa de octubre (en la home y en Clases). Con el ID del widget de Eversports se reemplaza `.week` por `[inversa_eversports id="…"]`.
- **Textos y datos:** ver `prototipo/CAMBIOS-TEXTOS.md`.
