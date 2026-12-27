# Brief técnico — Inversa Estudio

## Objetivo
Una web nueva con la identidad del brand book: estudio de handstand y yoga en Poblenou, con reservas en Eversports,
en tres idiomas (ES, CA en /ca/, EN en /en/), con mucho movimiento de marca y bien posicionada en Google y en buscadores de IA.

## Fases
| Fase | Qué | Estado |
|---|---|---|
| F0 | Base: auditoría, inventario, plan | Hecha |
| F1 | Diseño, mockup y loader, validados con Flor | Hecha |
| F2 | Construcción en staging, en español | En curso: child theme listo |
| F3 | Catalán e inglés (TranslatePress) | — |
| F4 | QA y lanzamiento: 301, Search Console, velocidad | — |
| F5 | Somos, con el texto de Flor | — |

## Mapa del sitio
- **Inicio**: video de mar en el header (de stock), clases, formaciones, retiro de diciembre, alquiler, journal, ubicación.
- **Clases**: horario actual. Se mantienen los nombres y las descripciones por SEO. Las reservas van con el widget de Eversports.
- **Formaciones**: un hub y una página por formación (schema Course).
- **Retiros**: el retiro de diciembre (schema Event).
- **Somos**: con el texto que mande Flor (F5); schema Person.
- **Alquiler de sala**: fotos, capacidad y formulario.
- **Journal**: dos posts al mes (schema BlogPosting). Se arranca con cuatro.
- **Contacto**: dirección, WhatsApp, IG, mapa.

## Identidad
- Paleta:
  - arena #E2DABD
  - caqui #CDC697
  - cacao #20130E
  - bordó #7B3E43
  - oliva #707346
  - rosa #B26E6F
  - rosa claro #D3A5A2
- Tipografías: Geloura para los titulares y Juturu Blaarr para el texto. Las dos se sirven desde el tema.
- Movimiento:
  - el sello con la figura que pasa por posturas (en el loader, en el hover del logo y en el de las cards);
  - las líneas que se dibujan al hacer scroll;
  - el parallax de las figuras;
  - los botones con relleno de ola.
- Curva de animación: `cubic-bezier(.22,1,.36,1)`.

## SEO / GEO
- Schema:
  - `SportsActivityLocation` con dirección, contacto y redes;
  - después Course, Event, FAQ, Person y BlogPosting.
- `robots.txt` deja pasar a GPTBot, OAI-SearchBot, ChatGPT-User, PerplexityBot, ClaudeBot y Google-Extended.
- `/llms.txt` lleva un resumen del estudio con enlaces.
- hreflang entre ES, CA y EN (TranslatePress).
- Las URL viejas pasan con 301; la de bsport redirige a Clases.

## Datos del negocio
Passeig de Garcia Fària 21, Poblenou, Barcelona · hola@inversaestudio.com · WhatsApp +34 664 193 880 · IG @inversa.bcn

## Riesgos y bloqueos
- No tenemos acceso al hosting, que lo maneja Julia, la dev anterior. Sin ese acceso no hay staging ni backups.
- Faltan los IDs de widget de Eversports. Hasta tenerlos, se muestra el botón de respaldo.
- Hay que pagar la licencia de TranslatePress para sumar CA y EN.
- Faltan las fotos reales. Mientras tanto usamos las del mockup.
