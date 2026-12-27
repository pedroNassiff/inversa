# Prototipo validado por Flor (F1)

Es la **referencia de diseño y movimiento** del sitio. El child theme de `theme/` porta esto a WordPress y Divi.

- `index.html`: el mockup completo y autocontenido. Se abre en el navegador tal cual.
- `template.html`: el código fuente, con marcadores `__XXX__` que reemplaza el build.
- `build/assets.json`: fuentes en base64 y paths SVG del isotipo, las figuras, el logotipo y los renglones.
- `build.py`: `python3 build.py` regenera `index.html` a partir de `template.html` y `build/assets.json`.

Reglas:
- **No se edita `index.html` a mano.** Se cambia `template.html` y se corre el build.
- Lo que Flor aprobó vive acá. Si en el tema algo se ve o se mueve distinto, manda el prototipo, salvo que se decida otra cosa con ella.
- Equivalencias con el tema:
  - `sealFlow`, `hoverFlow` y el loader → `theme/divi-child-inversa/assets/js/inversa.js`
  - estilos → `assets/css/inversa.css`
  - SVG → `inc/svg-data.php` y `assets/js/inversa-seal-data.js`
