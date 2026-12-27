# Inversa Estudio — web (CLAUDE.md)

Rediseño de inversaestudio.com para Flor (Inversa Estudio, handstand y yoga en Poblenou, Barcelona).
Lo lleva Pedro (.random() lab). Hablamos en español rioplatense; los textos del sitio van en español de España.

## Cómo trabajamos
- Decidí lo razonable y seguí; preguntá solo si hay una traba real (accesos, datos que no existen).
- Nada de proponer grabar el mar ni la postura: el video del header sale de stock con licencia.
- Todo cambio se hace primero en **staging**. Nunca en producción sin que Pedro lo diga.
- No escribas contraseñas en el repo ni en el chat. El login de WP (`/minimax`) lo hace Pedro.

## Stack
- WordPress + Divi 4.27 (tema padre) + child theme `theme/divi-child-inversa/` (este repo).
- Plugins: Yoast, TranslatePress (pago, ES + CA + EN), Cookiebot, Pixel Manager. The Events Calendar se desactiva.
- Reservas: **bsport** (empresa 5750). Eversports descartado (decisión de Pedro, 21/12/2026).
- Movimiento: GSAP 3.13 + ScrollTrigger + MorphSVGPlugin, en `assets/vendor/` (sin CDN).

## Estructura del repo
```
inv                      CLI de entornos y deploy
prototipo/               mockup validado por Flor (referencia de diseño)
envs/                    local.env (versionado), staging/production.env (de los .example)
ops/wpress_extract.py    desarma backups .wpress sin el plugin
local/                   Docker del WordPress local (wp-content/ no se versiona)
theme/divi-child-inversa el tema
test/                    WP simulado + prueba en Chrome headless
docs/                    BRIEF.md, ENTORNOS.md
```

## Prototipo (referencia de diseño)
`prototipo/` es el mockup que validó Flor (ver prototipo/README.md). Es la referencia visual y de movimiento:
si el tema se ve o se mueve distinto, manda el prototipo, salvo que se decida otra cosa con Flor. `index.html` no se edita:
se cambia `template.html` y se corre `python3 build.py`.

## Estructura del child theme
```
functions.php            carga, encola, preload de fuentes, loader en wp_body_open
inc/helpers.php          SVG de marca: sello, wordmark, figuras, líneas; loader; inversa_color(); inversa_css_length()
inc/shortcodes.php       shortcodes para usar dentro de Divi (módulo Código o Texto)
inc/eversports.php       [inversa_eversports] + script type=module con data-cookieconsent="ignore"
inc/seo.php              JSON-LD SportsActivityLocation, robots.txt para bots de IA, /llms.txt
inc/svg-data.php         GENERADO: paths del sello y figuras (no editar a mano)
assets/js/inversa-seal-data.js  GENERADO: figs/outer/seq para el morph
assets/js/inversa.js     sealFlow, hover, loader, apariciones, parallax, fallback Eversports
assets/css/inversa.css   tokens, fuentes, botones, sello, loader, menú mobile
llms.txt                 resumen para buscadores de IA ({{home}} se reemplaza)
```

## Shortcodes
| Shortcode | Uso |
|---|---|
| `[inversa_brand href="/" color="arena" size="46"]` | Logo del header. El sello lleva `id="inv-header-seal"`: el loader aterriza ahí. |
| `[inversa_seal rest="2" size="120" color="arena" label=""]` | Sello de card. `rest`: logo, 2, 3, 4. Fluye al hover de la `.inv-card` que lo contiene. |
| `[inversa_sep n="1" color="rosa" bg="arena" height="..."]` | Línea ondulada que se dibuja al entrar en pantalla. |
| `[inversa_figure n="3" parallax="1" floor="1" height="min(78vh,720px)"]` | Figura grande con piso opcional. |
| `[inversa_invert n="4" color="bordo" height="110"]` | Figura que gira 180° al aparecer. |
| `[inversa_wave_text text="..." color="bordo"]` | Texto sobre la ola, se desliza con el scroll. |
| `[inversa_eversports id="WIDGET_ID" fallback="URL" label="Reservar"]` | Widget de reservas. Si no carga en 6 s, aparece el botón. |

Colores válidos: arena, caqui, cacao, bordo, oliva, rosa, rosa-claro.
Clases útiles en módulos Divi: `inv-card` (columna con sello), `inv-btn` + `inv-btn--solid|--light|--oliva` (módulo Botón).

## El sello (cómo funciona el morph)
Se morfea solo la silueta exterior (`outer`) y al llegar se cruza a la figura con detalle (`figs`).
Secuencia: `4 → 2 → 3 → logo`. viewBox `190 73 461 449`. Si cambian las figuras, regenerar
`svg-data.php` y `inversa-seal-data.js` (los paths llevan siempre 1 decimal: quitar ".0" puede pegar números).

## Loader
Solo en la home, una vez por sesión (`sessionStorage inv-loader-seen`), nunca en el builder de Divi.
Si el JS falla, el CSS lo esconde a los 5 s. Con movimiento reducido no aparece.

## Entornos y deploy
Todo pasa por `./inv` (detalle completo en docs/ENTORNOS.md):
- Entornos `local` (Docker), `staging` (subdominio) y `production`, definidos en `envs/<env>.env`. Esos archivos nunca llevan contraseñas: el acceso es con clave SSH.
- El código sube con `./inv deploy <env>` y solo incluye el child theme. A producción va únicamente código commiteado, pide escribir el dominio para confirmar, y `./inv rollback <env>` vuelve a la versión anterior.
- El contenido baja con `./inv sync <desde> <hacia>`, que hace backup del destino y reemplaza las URLs. Fuera de producción apaga el tracking, los mails y la indexación. La excepción es el lanzamiento, que copia staging → production.
- Las páginas se arman en el wp-admin de staging, no en local: el contenido de local se pisa en cada sync.
- Antes de algo dudoso, `./inv --dry <comando>` muestra qué haría.

## Pasos manuales en Divi
1. Divi → Opciones del tema: desactivar Google Fonts y las animaciones de Divi en los módulos con efecto de marca.
2. Header con el Theme Builder: módulo Código con `[inversa_brand]` + menú.
3. Páginas: Inicio, Clases, Formaciones (hub), Retiros, Somos, Alquiler de sala, Journal y Contacto.
4. Reservas: bsport se queda. El calendario se carga en la home, Clases y Reserva.
5. Cookiebot: comprobar que Eversports carga aunque no se acepte el banner.

## Verificar
```
for f in theme/divi-child-inversa/functions.php theme/divi-child-inversa/inc/*.php; do php -l "$f"; done
node --check theme/divi-child-inversa/assets/js/inversa.js
bash -n inv
php test/render.php > test/page.html && python3 test/check.py   # WP simulado + Chrome headless
```

## Pendiente de accesos
- wp-admin: Salud del sitio → Información (versiones, PHP, servidor) y usuarios.
- Hosting y backups: los tiene Julia (dev anterior).
- Licencia de TranslatePress: el plan gratis admite 2 idiomas (ES + EN).
- Fotos reales.
