# Inversa Estudio — Base del proyecto web

Nov 10, 2026 · @Pedro

## Resumen y alcance

Rediseño completo de inversaestudio.com sobre el WordPress actual (Divi), alineado al brand book, con las reservas migradas de bsport a Eversports y una sección nueva de alquiler de sala.

**Qué pide Inversa (brief de Flor):**

1. **Identidad visual:** estética nueva basada en el brand book, minimalista y profesional. Colores base: beige, marrón oscuro y "violeta oscuro" (ver Identidad).
2. **Inicio:** rehacer composición, imágenes y textos. Sacar el retiro de junio 2026, que está vencido. Header con video de mar.
3. **Nuestras clases:** actualizar el listado según el horario de las historias destacadas de Instagram. Mantener nombre + descripción de cada clase por SEO. Nuevo formato visual.
4. **Talleres y reservas:** reemplazar bsport por Eversports.
5. **Somos:** rediseño. El texto lo define Flor más adelante.
6. **Alquiler de sala:** sección nueva, con referencia en [somayogabcn.com/alquiler](https://somayogabcn.com/alquiler/).

**Referencias:** [antropotecnica.com/page/formacion](https://antropotecnica.com/page/formacion), [somayogabcn.com/alquiler](https://somayogabcn.com/alquiler/) y [yogasahuri.com](https://yogasahuri.com/) (integración de Eversports).

**Fuera de alcance por ahora:** el texto final de Somos, una sesión de fotos nueva y el cambio de plataforma (seguimos en WordPress).

## Identidad

El brand book define 7 colores, 2 tipografías, 4 versiones de logo y un sistema de elementos (líneas moduladas, patrón, figuras y sellos) que se puede usar tal cual en la web.

**Concepto:** naturaleza, movimiento y comunidad. "Elegancia natural y cercana": ni el cliché espiritual ni un minimalismo frío. Frase ancla: "Una comunidad viva y en movimiento".

### Paleta

Los HEX impresos en la página 10 no coinciden con el color que se ve en pantalla. La diferencia es consistente, probablemente por una conversión desde CMYK. Para la web manda el valor de los SVG del Drive.

| Color | HEX impreso | HEX en pantalla (medido) | Rol propuesto |
| --- | --- | --- | --- |
| Marrón oscuro | 2b1a10 | #20130E | Base: texto, fondos oscuros |
| Beige claro | ebdfbf | #E2DABD | Base: fondo principal |
| Beige caqui | d8cc93 | #CDC697 | Fondos de sección alternos |
| Bordó | 8c393f | #7B3E43 | Base: acento (¿el "violeta oscuro"?) |
| Verde oliva | 797739 | #707346 | Acento: tags, íconos |
| Rosa viejo | c0626a | #B26E6F | Acento: patrón, ilustración |
| Rosa claro | e2aaa7 | #D3A5A2 | Acento: fondos suaves |

En la página 10, las etiquetas de los dos beige parecen estar cruzadas. Lo confirmamos con los SVG.

### Tipografías

- **Geloura Regular:** títulos y destacados.
- **Juturu Light:** párrafos. **Medium:** textos chicos, botones y navegación. **Thin:** solo en tamaños grandes (32 px o más), porque sobre beige no llega al contraste AA.
- Falta verificar que las licencias permitan uso web (@font-face). Los archivos están en el Drive, en Tipografías\_inversa.

### Logo

- **Header en desktop:** horizontal (sello + wordmark). **Mobile:** el sello solo.
- **Favicon:** el sello. **Footer:** la versión principal apilada.
- **Área de seguridad:** x = 1/3 de la altura de la "n".
- **Usos incorrectos que entran al QA:** wordmark encima del sello, sello a la derecha del wordmark, texto a la izquierda de la figura y wordmark apilado sin la figura.

### Elementos gráficos en la web

- **Líneas moduladas:** separadores de sección en SVG inline.
- **Texto sobre curva:** SVG `textPath` con texto real, indexable.
- **Patrón de modulaciones:** textura de fondo en tonos bajos.
- **Figuras y sellos:** íconos por tipo de clase.

### Video del header

- **Referencia:** la portada del brand book, agua al atardecer en tonos marrón y dorado.
- **Fuente:** banco gratuito con licencia comercial (Mixkit, Pexels) o grabación propia en la playa de Poblenou. Pedro busca opciones.
- **Especificación:** loop de 8–12 s, sin audio, 2–4 MB, WebM + MP4, imagen poster primero y `prefers-reduced-motion` respetado. Versión vertical aparte para mobile.
- **Color:** grading con ffmpeg + capa #20130E con transparencia, para que el texto beige se lea encima.
- Como el agua es pura textura, el video resuelve el problema de que todas las fotos del Drive sean verticales.

## Movimiento y animación

El movimiento es parte de la identidad, no un adorno: la web tiene que sentirse como agua y como un cuerpo en movimiento. La regla es *fluido, lento y continuo*: nada rebota, nada entra de golpe, nada se mueve sin un motivo.

**Ojo con "mucho".** La cantidad de animaciones no es lo que transmite fluidez; la coherencia sí. Con 4 o 5 momentos fuertes y un mismo lenguaje de movimiento en todo el sitio se transmite más que animando cada bloque. Animar de más choca con la "simpleza" del brand book y le pega al rendimiento en el móvil, que es donde reserva la mayoría.

### Principios

- **Curva única:** una sola curva de easing "agua", `cubic-bezier(0.22, 1, 0.36, 1)`: arranca suave y se asienta lento.
- **Duraciones largas:** 600–1200 ms, con entradas escalonadas de 80–120 ms entre elementos.
- **Dirección:** los elementos fluyen, suben y se despliegan. Nada sale disparado de los costados.
- **Tres temas que se repiten:** la **onda** (líneas moduladas), la **inversión** (el cuerpo que se da vuelta) y el **círculo** (el sello).

### Momentos fuertes

| Momento | Qué pasa | Dónde |
| --- | --- | --- |
| Entrada al sitio | Loader del sello: la figura hace la transición hasta la postura del logo (ver Loader, abajo) y después se abre el video de agua | Header del Inicio |
| Líneas que se dibujan | Las líneas moduladas se trazan al hacer scroll, como una ola que avanza | Separadores entre secciones |
| Texto sobre la ola | La frase "una comunidad viva y en movimiento" corre a lo largo de la curva con el scroll | Inicio y Somos |
| Foto que se abre desde el sello | Las verticales aparecen desde un círculo que se expande (`clip-path`) | Clases, profes, Somos |
| Inversión | Una figura del brand book rota 180° siguiendo el scroll: el gesto que le da nombre a Inversa | Un solo lugar, como firma (Inicio o Somos) |

### Loader: el sello que se mueve

El loader adapta el de [Yoga by Nina](https://yoga-by-nina.webflow.io/), con una diferencia: la figura de adentro del sello se mueve, pasando por las posturas hasta llegar a la del logo. Es la pieza más importante de todo el movimiento del sitio.

**Cómo funciona el de Nina** (lo revisamos en su código): fondo oscuro, el logo en SVG inline dentro de un anillo tenue y un segundo anillo que se dibuja en sentido horario como barra de progreso (`stroke-dashoffset`) junto a un contador. Todo animado con GSAP, sin Lottie ni video.

**Nuestra versión:**

1. **Fondo y aparición:** fondo marrón (#20130E) y el sello en beige, que aparece suave.
2. **El anillo es la barra de progreso:** el círculo del sello se dibuja mientras carga la página. Contador opcional en Geloura.
3. **El entorno cobra vida:** los rayos del sol aparecen uno por uno y las olas ondulan.
4. **La figura hace la transición,** de pie → manos al piso → recogida → subida → la postura del logo. El último fotograma es exactamente el isotipo.
5. **Salida:** el sello se achica y viaja hasta su lugar en el header, y la página se abre con el video de agua. Así el loader no es una pantalla aparte, sino la entrada al sitio.

**Reglas:**

- Entre 2,5 y 3,5 s como máximo.
- Solo en la primera visita de la sesión.
- La página carga por detrás: el loader no la frena.
- Con `prefers-reduced-motion` se muestra el sello quieto.

**Cómo logramos que la transición se vea real:**

| Técnica | Cómo es | Resultado | Cuándo |
| --- | --- | --- | --- |
| Morph entre figuras del brand book | GSAP MorphSVG entre las 4 figuras y la del sello | Rápido, pero las siluetas son muy distintas y el paso entre una y otra queda "gelatinoso", no anatómico | Elegida: prototipo de F1 y base de la versión final. Fluye solo la silueta y la figura con detalle aparece al llegar a cada postura; en F2 sumamos posturas intermedias dibujadas en el estilo del isotipo |
| **Rotoscopía** | Grabamos a Flor haciendo la transición real (de perfil, cámara fija, fondo liso, 60 fps). Elegimos 16–24 fotogramas, los vectorizamos en el estilo del isotipo y los animamos en SVG con GSAP, con morph corto entre fotograma y fotograma | Biomecánica real: el flow es el de una persona haciendo la postura. Y es Flor, no un cuerpo genérico | Solo si más adelante aparece una grabación de referencia |
| Lottie hecho por un animador | Rig en After Effects exportado a Lottie | La mejor calidad, pero con costo extra y una librería más | Solo si la rotoscopía no alcanza |

El video del mar del header sale de un banco con licencia; si más adelante hay una sesión de fotos, proponemos grabarlo ahí. GSAP y sus plugins (MorphSVG incluido) hoy son gratuitos.

### Microinteracciones

- **Tarjetas de clase:** al pasar el mouse, la foto se mueve apenas y la línea de abajo se ondula.
- **Botones:** el fondo se llena como una ola que sube, no como un cambio de color plano.
- **Patrón de fondo:** deriva muy lenta, casi imperceptible.
- **Scroll suave** en todo el sitio, sin secuestrar el scroll (*scroll-jacking*).

### Cómo lo implementamos

- **Librerías:** GSAP + ScrollTrigger para las animaciones con scroll, y Lenis para el scroll suave. Se cargan desde el child theme, fuera de Divi, y se desactivan las animaciones nativas de Divi para no mezclar dos sistemas.
- **SVG inline** para líneas, sellos y figuras, así se pueden dibujar y animar trazo a trazo.
- **Solo `transform`, `opacity` y `clip-path`**, para no recalcular el layout y mantener 60 fps.
- **Accesibilidad:** con `prefers-reduced-motion` todo queda quieto y en su estado final.
- **Mobile:** sin parallax ni efectos pesados, y la inversión con scroll reemplazada por una versión simple.
- **Presupuesto:** menos de 60 KB de JavaScript para todo el movimiento, y sin bajar de 90 en Lighthouse en móvil.
- **Validación:** antes de construir, un prototipo de los 5 momentos en una página aparte, para que Flor lo vea y lo apruebe junto con la maqueta.

## Posicionamiento y contenido (transversal)

Una sola estrategia que atraviesa todas las fases: que Inversa aparezca en Google (SEO local) y que los asistentes de IA la citen (GEO) cuando alguien busca handstand, yoga o formaciones en Barcelona, en español, catalán e inglés. El motor es una sección de **Formaciones** bien armada, alimentada por un **Journal** (blog). Tomamos como base el research que hicimos para QDM, adaptado a un estudio local con servicios en lugar de una tienda.

### Qué búsquedas queremos ganar

| Intención | Español | Catalán | Inglés |
| --- | --- | --- | --- |
| Clases (local) | clases de handstand Barcelona, yoga Poblenou | classes de verticals Barcelona, ioga Poblenou | handstand classes Barcelona, yoga studio Poblenou |
| Formación | formación de handstand, formación de verticales para profes | formació de verticals | handstand teacher training Barcelona |
| Aprender (informativa) | cómo aprender a hacer el pino, cuánto se tarda en aprender handstand | com aprendre a fer el pi | how long to learn a handstand |
| Talleres y retiros | taller de verticales Barcelona, retiro de yoga y handstand | taller de verticals | handstand workshop Barcelona |

Las búsquedas "informativas" son las que más cita la IA y las que alimentan las otras: quien hoy pregunta cómo aprender a hacer el pino, mañana busca dónde. La lista se valida en F1 con Search Console y probando las consultas en ChatGPT, Perplexity y Google.

### Formaciones: el patrón Yogamaya

[Yogamaya](https://yogamaya.com/yoga-teacher-training-nyc/) arma las formaciones en tres niveles:

1. **Hub** ("Teacher Training"): corto, con la ubicación en el título ("Yoga Teacher Training in Chelsea NYC") y una tarjeta por programa.
2. **Página por programa** (200 h, 300 h, mentoría), de unas 2.200 palabras: próximas ediciones, testimonios, dónde trabajan hoy sus egresados, FAQ y llamado a postularse.
3. **Página por edición**, con su formulario de postulación.

El blog empuja a las formaciones con posts como "¿Pensaste en hacer una formación?". Su punto débil es que no usa datos estructurados de curso (`Course`/`Event`), solo los genéricos de Yoast. Ahí tenemos margen para hacerlo mejor.

**Para Inversa:** `/formaciones/` como hub → `/formaciones/<programa>/` con temario, horas, profes, testimonios y FAQ → ediciones con fecha y una lista de espera o postulación. Cada programa lleva su schema `Course` + `CourseInstance`. Los talleres y retiros usan el mismo patrón, con schema `Event`.

### Journal (blog): pilares de contenido

| Pilar | Para qué | Ejemplos |
| --- | --- | --- |
| Técnica y progresión | Captar a quien quiere aprender; lo que más cita la IA | Cómo empezar con el handstand; 5 errores comunes; cómo cuidar las muñecas |
| Método Inversa | Autoridad: cómo enseñan y por qué | Biomecánica de la vertical; flexibilidad activa vs. pasiva |
| Formaciones | Convertir: llevar a las formaciones | Qué aprendés en una formación de verticales; historias de egresados |
| Comunidad y profes | Frescura y cercanía | Perfil de cada profe; crónicas de talleres y retiros |
| Cuerpo y sistema nervioso | Conectar con yoga y movilidad | Retomar "Sistema nervioso y aprendizaje", el post que ya existe |

**Formato de cada post:** la respuesta en las primeras 40–60 palabras, H2/H3 claros, una FAQ al final, fecha de actualización visible y enlaces internos a la clase o formación que corresponda. Se escribe primero en español y después se traduce.

**Ritmo realista:** 2 posts por mes. Los redactamos nosotros a partir de una charla de 20 minutos con Flor o el profe que corresponda, y ellos revisan.

### Técnico (WordPress)

- **Schema del estudio:** negocio local (`SportsActivityLocation`) con dirección, horario, ubicación e Instagram. Va en JSON-LD desde el child theme, para no pagar el add-on Local SEO de Yoast.
- **Schema por tipo de página:** `Course` en formaciones, `Event` en talleres y retiros, `FAQPage`, `Person` para cada profe y `BlogPosting` con `dateModified`. Eversports no genera schema, así que lo agregamos nosotros en cada página.
- **Idiomas:** hreflang y slugs traducidos con TranslatePress.
- **Bots de IA:** `robots.txt` que permita GPTBot, PerplexityBot, ClaudeBot y Google-Extended, y un `llms.txt` en la raíz con qué es Inversa, sus clases, formaciones, ubicación y contacto.
- **Google Business Profile completo:** categorías, fotos, horario y posts. Además, pedir reseñas después de clase, que es lo que más pesa en lo local.
- **Rendimiento:** Core Web Vitals en verde, en línea con el presupuesto de movimiento.

### Medición

- **Mensual:** probar 10 búsquedas objetivo en ChatGPT, Perplexity y Google, y anotar si aparece Inversa.
- **Search Console:** consultas e impresiones por idioma.
- **GA4:** visitas que llegan desde chatgpt.com y perplexity.ai.
- **Google Business:** cantidad de reseñas.

### En qué fase entra

- **F1:** lista de búsquedas, arquitectura de Formaciones y Journal, y plantillas de post y de formación dentro del mockup.
- **F2:** schema, `robots.txt`, `llms.txt`, hub de Formaciones, estructura del Journal, migración del post existente y 4 posts iniciales.
- **F3:** traducción de todo, blog incluido.
- **Después del lanzamiento:** ritmo de 2 posts por mes y revisión trimestral. Entra en el mantenimiento mensual.

## Inventario técnico del WordPress actual

WordPress 7.1.4 con el tema Divi 4.27.6. Tiene plugins que sobran, páginas duplicadas o rotas, y una página pública que muestra código de bsport como texto. Este relevamiento sale del front y de la REST API pública. Lo del wp-admin (versión de PHP, plugins inactivos, usuarios, hosting) queda pendiente de login.

### Stack visible

| Componente | Detalle | Uso / estado |
| --- | --- | --- |
| Tema | Divi 4.27.6 (Theme Builder con footer) | Page builder de todo el sitio |
| SEO | Yoast SEO 27.7 | Activo, con JSON-LD |
| Idiomas | TranslatePress | Activo (es\_ES). Hay que confirmar si traduce algo |
| Eventos | The Events Calendar + Events Calendar Modules for Divi 1.1.6 | 0 eventos cargados. Candidato a eliminar |
| Analítica | Site Kit by Google 1.179.0, GTM, Google Ads | Activo |
| Tracking | Pixel Manager (pmw, de WooCommerce) | Sin WooCommerce instalado. Hay que revisarlo |
| Cookies | Cookiebot | Activo. Fue el que bloqueaba bsport en octubre |
| Utilidades | Yoast Duplicate Post | Activo |
| Seguridad | Login movido a `/minimax`; `/wp-admin` redirige a 404 | OK |
| Reservas | Widget bsport (companyId 5750) | A reemplazar por Eversports |
| Externos | Facebook Pixel, Google Fonts | Las Google Fonts se cargan desde Google: revisar por RGPD |

### Páginas

| Página | URL | Estado | Acción |
| --- | --- | --- | --- |
| Inicio | / | Retiro de junio 2026 vencido | Rehacer |
| Nuestras clases | /nuestras-clases/ | 11 clases en 2 bloques | Actualizar contra Instagram |
| Talleres | /talleres/ | Solo el widget de bsport | Migrar a Eversports |
| Reserva tu clase | /reserva-tu-clase/ | Widget de bsport con fallback | Migrar a Eversports |
| Reserva tu clase 2 | /reserva-tu-clase-2/ | **Muestra el script de bsport como texto e indexa** | Eliminar + 301 |
| Somos (Inversa) | /bio/ | En el menú | Rediseñar, texto pendiente |
| Inversa (vieja) | /inversa/ | Duplica a /bio/ | Eliminar + 301 a /bio/ |
| Clases 2 | /clases/ | Vacía e indexada | Eliminar + 301 |
| Retiros | /retiros/ | Edición de junio 2026 vencida | Decidir con Flor |
| Contacto | /contacto/ | Formulario de Divi con captcha matemático | Revisar |
| Formaciones | /formaciones/ | **404, pero enlazada en el menú** | Crear o sacar del menú |
| Entrada "Hello world!" | /hello-world/ | Entrada de ejemplo + comentario de ejemplo, públicos | Eliminar |

### Clases publicadas hoy

Se pueden contrastar con el horario de Instagram:

- **Clases de yoga:** Power Vinyasa, Soft Mobility (Nervous System Reset), Rocket Flow, Back to basics (Ashtanga), Hatha Vinyasa y Rocket inspired Handstands.
- **Movement & more:** Mobility flow, Fuerza funcional, Flexibilidad y fuerza, Floorwork flow y Handstands.

### SEO rápido

- **Título de la home:** "Inversa Estudio - Inversa Estudio", duplicado y sin keywords. Mejor algo como "Handstand y yoga en Poblenou, Barcelona | Inversa Estudio".
- **Encabezados:** la página de clases tiene varios H1; tiene que quedar uno solo por página.
- **Buen punto de partida:** cada clase tiene nombre y descripción propios. Se mantienen, como pidió Flor.

### Pendiente del wp-admin

- [ ] Versión de PHP, hosting y backups
- [ ] Lista completa de plugins (activos, inactivos, con updates)
- [ ] Menús, Theme Builder de Divi y CSS custom
- [ ] Usuarios y roles (accesos de la agencia anterior)
- [ ] Configuración de Cookiebot y de Yoast

## Reservas: de bsport a Eversports

Eversports se integra con un script y un `div` por widget, sin iframe. Integrarlo en Divi es simple; lo delicado es el banner de cookies y que el estilo se controla desde Eversports, no desde nuestro CSS.

### Cómo lo hace yogasahuri.com

El sitio está hecho en Astro y tiene dos widgets nuevos de Eversports en la home: **horarios** (`#horarios`) y **precios** (`#precios`).

```html
<script type="module" src="https://widget-static.eversports.io/loader.js" async defer></script>
<div data-eversports-widget-id="<id-del-widget>"></div>
```

- **Shadow DOM:** el widget se renderiza adentro, así que el CSS del sitio no le llega. Colores y logo se toman de la configuración de marca en Eversports Manager.
- **Alquiler de salas:** **no** pasa por Eversports. Es una sección estática con 2 salas y precio por hora (15 € y 35 €), con un botón a WhatsApp ("Consultar disponibilidad").

### Qué ofrece Eversports

- **Widgets nuevos** ([help center](https://helpcenter.eversportsmanager.com/how-to-integrate-the-new-widgets)): calendario (Schedule), precios y actividades especiales (talleres, retiros, cursos). Se pueden filtrar y crear varios por tipo.
- **Se crean en** Eversports Manager → Settings → Widgets, y se ajustan a los colores de marca.
- **El widget viejo se está discontinuando** ([aviso](https://helpcenter.eversportsmanager.com/-old-widget-is-being-discontinued-what-you-need-to-do)): hay que usar los nuevos desde el principio.
- **Alternativa sin embed:** un link directo al widget, que abre en una pestaña nueva.

### Plan de integración en Inversa

1. Flor crea en Eversports Manager los widgets: **Horario regular**, **Precios/bonos** y **Talleres y eventos**. Nos pasa los IDs.
2. Configuramos la marca en Eversports con nuestra paleta: fondo #E2DABD, acento #7B3E43.
3. Cargamos `loader.js` una sola vez, desde el Theme Builder de Divi o un snippet global, y ponemos un `div` por widget en cada página.
4. **Cookiebot:** marcar el script de Eversports como necesario (`data-cookieconsent="ignore"` o la categoría que corresponda). Es el mismo problema que bloqueó bsport en octubre.
5. Fallback visible ("Reservar en Eversports") por si el widget no carga.
6. **Bajar bsport:** sacar los widgets y los scripts del CDN, y poner un 301 de /reserva-tu-clase-2/.
7. Probar en desktop y mobile, con las cookies aceptadas y rechazadas.

## Mapa de secciones nuevo

Son 6 páginas principales en lugar de las 10 publicadas hoy, con las URLs actuales mantenidas donde ya posicionan.

| Página | URL | Contenido | Fuente del contenido |
| --- | --- | --- | --- |
| Inicio | / | Header con video de mar + frase ancla · propuesta en 1 párrafo · 3 pilares (movimiento, naturaleza, comunidad) · clases destacadas · horario (widget) · alquiler (teaser) · Flor (teaser) · contacto + mapa | Brand book + texto actual |
| Nuestras clases | /nuestras-clases/ | Clases agrupadas por tipo (yoga / movement), cada una en tarjeta con figura, nombre, descripción, nivel y duración · CTA al horario | Horario de Instagram + descripciones actuales |
| Horario y reservas | /reserva-tu-clase/ | Widget de horario + widget de precios/bonos de Eversports | Eversports |
| Talleres | /talleres/ | Widget de actividades especiales de Eversports + intro | Eversports |
| Alquiler de sala | /alquiler/ (nueva) | Fotos de la sala, usos, capacidad, precio por hora, CTA a WhatsApp o formulario | Flor (datos de la sala) |
| Somos | /bio/ | Flor, filosofía, metodología, equipo | Flor (texto pendiente) |

**Se suman al menú:** Formaciones (`/formaciones/`, hub con una página por programa) y Journal (`/journal/`, el blog). Ver Posicionamiento y contenido.

**Fuera del menú:**

- Retiros sigue como landing activa para la edición de diciembre, enlazada desde Talleres y desde el Inicio.
- Formaciones pasa a ser un hub con una página por programa (ver Posicionamiento y contenido). En la web actual sale del menú hasta el lanzamiento, para que no lleve al 404.
- Legales (cookies, privacidad, aviso legal) siguen en el footer. Todo se replica en inglés bajo /en/ y en catalán bajo /ca/.

## Plan por fases y decisiones técnicas

Todo se construye en un staging y producción no se toca hasta el lanzamiento. Cada fase se cierra con una aprobación antes de pasar a la siguiente.

&#91;embedded content: plan por fases · 4 fases + Somos, 3 gates\]

Inglés y catalán entran como fase propia, después de cerrar el español: traducir sobre textos definitivos evita traducir dos veces. Somos se diseña en F1 pero se publica aparte, así el texto pendiente no frena el lanzamiento.

**Validación del mockup con Flor (cierre de F1).** No se construye nada en staging hasta que Flor confirme el mockup.

1. Presentamos el mockup de Inicio y Nuestras clases (desktop y mobile) junto con el prototipo de movimiento, en una sesión con Flor.
2. Flor deja sus comentarios directamente sobre el mockup.
3. Aplicamos los ajustes y volvemos a presentar. Propuesta: hasta **2 rondas** incluidas; si hace falta una tercera, se presupuesta aparte.
4. Flor da la confirmación por escrito (mail o mensaje): ese OK cierra F1 y abre F2.
5. Lo confirmado queda como referencia de las demás páginas, que se construyen con los mismos componentes sin volver a validarlas una por una.

**Decisiones técnicas**

- **Seguimos en Divi.** Con el presupuesto disponible, migrar de builder no se justifica. Usamos colores y fuentes globales de Divi como sistema de diseño y un child theme para las fuentes propias, los SVG y el CSS custom.
- **Fuentes autoalojadas** en lugar de Google Fonts: rinden mejor y evitan el problema de RGPD. Los archivos ya están en el Drive (Tipografías\_inversa): Juturu viene en woff2, woff, ttf, otf y variable, y Geloura en ttf y otf, así que hay que generar su woff2.
- **Plugins a evaluar para baja:** The Events Calendar y su módulo para Divi (sin eventos) y Pixel Manager (sin WooCommerce).
- **Web en español, inglés y catalán con TranslatePress** (ya instalado). El inglés va en `/en/` y el catalán en /ca/, con hreflang y slugs y metadatos traducidos para SEO. La versión gratuita cubre un solo idioma extra, así que para dos hace falta la versión paga (licencia anual, a presupuestar). Los widgets de Eversports también tienen que mostrarse en cada idioma.
- **Redirecciones 301** desde las páginas que se eliminan, con Yoast o una regla del servidor.
- **Video del header** autoalojado: WebM + MP4 + imagen poster, y en mobile una versión más liviana.

## Clases: horario actual vs web

El horario de octubre 2026 tiene 12 tipos de clase en 19 franjas, de lunes a viernes; el fin de semana queda para talleres y eventos. En la web hay 11 clases publicadas, pero solo 2 coinciden tal cual (Power Vinyasa y Handstands). El resto cambió de nombre o ya no se da.

| Clase en el horario | Días y hora | Duración | Profe | En la web hoy | Acción |
| --- | --- | --- | --- | --- | --- |
| Flexi y handstands | Lu 9:30 y 18:30 · Ju 9:30 | 1:30 / 1:15 | Flor | ¿Flexibilidad y fuerza? | Confirmar; adaptar la descripción |
| Handstands | Lu 19:45 · Ju 19:30 · Vi 16:00 | 1:45 / 1:00 / 1:45 | Flor, Juli Salomon | Handstands | Mantener |
| Handstands Avanzados | Ma 19:10 | 2:00 | Flor | — | Descripción nueva |
| Vinyasa focus invertidas | Vi 14:30 | 1:00 | Isa | — | Descripción nueva |
| Power Vinyasa | Mi 8:00 | 1:15 | Lala | Power Vinyasa | Mantener |
| Deep Vinyasa | Ma 16:45 | 1:15 | Flor | ¿Hatha Vinyasa? | Confirmar |
| Vinyasa (ENG/RUS) | Ma 10:00 · Vi 19:15 | 1:30 | Kate | — | Descripción nueva |
| Rocket III | Ju 17:00 | 1:30 | Ceci | ¿Rocket Flow? | Confirmar |
| Astro-Yoga (ENG) | Ju 7:45 | sin dato | Caro | ¿Back to basics (ciclos lunares)? | Confirmar duración y descripción |
| Calistenia | Ma 18:00 · Mi 9:30 · Ju 18:30 | 1:00 | Lauti, Aritz | ¿Fuerza funcional? | Confirmar |
| Animal Flow | Vi 18:00 | 1:15 | Lala | — | Descripción nueva |
| Bioenergética | Mi 19:45 | 2:00 | Flor Chaves | — | Descripción nueva |

**Para sacar de la web, si se confirma que ya no se dan:** Soft Mobility, Rocket inspired Handstands, Mobility flow y Floorwork flow.

**Qué cambia para el diseño:**

- **Familias de clases.** Las dos categorías de hoy no alcanzan. Propuesta: *Handstands e invertidas* (4 clases), *Yoga* (5), *Fuerza y movimiento* (Calistenia y Animal Flow) y *Somático* (Bioenergética). Cada tarjeta lleva nivel, duración, profe e idioma.
- **Profes.** Hay 10 profes en el horario. Una fila de profes con la foto dentro del sello encaja en Somos o en Clases.
- **Idiomas.** 2 clases (3 franjas) son en inglés o ruso, lo que confirma la versión en inglés. El horario ya viene en tres idiomas (ES/CA/EN), igual que va a ser la web.
- **Horario en la web.** No lo copiamos a mano: sale del widget de Eversports, así no se desactualiza. Lo fijo en la web son la descripción y la foto de cada clase.

## Referencias y fotos verticales

No vamos a recortar las verticales para forzarlas a horizontal: el diseño se arma a partir de ellas. Además, la mayoría de las visitas son desde el móvil, donde lo vertical es el formato natural.

**Recursos para las verticales:**

| Recurso | Cómo funciona | Dónde lo usamos |
| --- | --- | --- |
| Foto dentro del sello | La foto vertical recortada en círculo u óvalo, como el sello del logo. Es el recurso más propio de la marca | Somos, profes, tarjetas de clase |
| Split 50/50 | Texto de un lado y la foto vertical a toda altura del otro | Bloques de clase, Alquiler |
| Tríptico | Tres verticales juntas forman un bloque horizontal | Inicio ("la comunidad"), Retiros |
| Foto fija + texto que scrollea | La foto queda quieta (sticky) mientras pasa el texto al lado | Nuestras clases, Formaciones |
| Columnas desfasadas | Grilla editorial asimétrica, con parallax suave entre columnas | Galería del estudio |
| Tira horizontal | Fila de verticales que se desliza de lado, como un film | Talleres, Retiros |
| Foto + línea modulada | La línea del brand book cruza o bordea la foto, que queda "dentro" del agua | Separadores entre secciones |

**Referencias a revisar:**

**Referencias principales (adaptadas): Yogamaya** para la estructura, las formaciones y el blog, y **Yoga by Nina** para el loader y el movimiento. Las demás quedan como secundarias.

- [Yogamaya](https://www.awwwards.com/sites/yogamaya) (Awwwards): páginas de clases, estudio y comunidad.
- [spazioequilibrio7](https://www.awwwards.com/sites/spazioequilibrio7) (Awwwards): yoga y pilates, todo centrado en la fotografía.
- [Yoga by Nina](https://www.awwwards.com/inspiration/mobile_thumbnail-yoga-by-nina) (Awwwards): menú, loader y página About en mobile.
- [antropotecnica.com/page/formacion](https://antropotecnica.com/page/formacion): estructura de formaciones (referencia de Flor).
- [somayogabcn.com/alquiler](https://somayogabcn.com/alquiler/): alquiler de sala (referencia de Flor).
- [yogasahuri.com](https://yogasahuri.com/): integración de Eversports y alquiler con WhatsApp.

## Decisiones, validaciones y bloqueos

Avanzamos sin frenar a preguntar. Decidimos con criterio, construimos y validamos con Flor cuando presentemos el mockup. Solo para el trabajo lo que no podemos resolver nosotros.

### Lo decidimos nosotros (se puede cambiar después)

| Tema | Decisión por defecto |
| --- | --- |
| "Violeta oscuro" | Bordó del brand book (#7B3E43) como acento principal |
| Oliva y rosas | Acentos secundarios: tags de clases, patrón, ilustración |
| HEX | Los de los SVG; si no hay, los medidos en pantalla |
| Equivalencias de clases | Usamos el mapeo propuesto y reutilizamos las descripciones que ya están indexadas |
| Clases nuevas sin descripción | Borradores nuestros |
| Clases que no están en el horario | Salen de la web |
| Fotos | Las elegimos nosotros del Drive |
| Alquiler de sala | Estructura tipo yogasahuri (salas, usos, precio por hora, botón a WhatsApp) con datos de ejemplo |
| Retiro de diciembre | Landing con la estructura de la edición de junio y los datos marcados como provisorios |
| Formaciones | Hub /formaciones/ con el patrón Yogamaya; el contenido de cada programa lo armamos nosotros y lo valida Flor |
| Inglés | Inglés y catalán: traducción nuestra como borrador, revisada por Flor |
| Fuentes | Juturu Blaarr (Casloop Studio) es gratis solo para uso personal; la familia comercial cuesta 25 USD en [MyFonts](https://www.myfonts.com/collections/juturu-blaarr-font-casloop-studio). Que haya woff2 en el Drive sugiere que se compró. De Geloura no encontramos ficha pública. Las seguimos usando y la licencia se confirma antes de publicar |

### Se valida en la presentación del mockup

- [ ] Paleta y uso del bordó
- [ ] Mapeo de clases y borradores de descripciones
- [ ] Selección de fotos y tratamiento de las verticales
- [ ] Prototipo de movimiento
- [ ] Datos reales de alquiler y del retiro de diciembre
- [ ] Licencias de las fuentes (quién las compró)
- [ ] Fecha de corte de bsport

### Bloqueos reales

- [ ] **Assets en el espacio de trabajo** (Pedro): logos SVG, fuentes y fotos. Bloquea el mockup.
- [ ] **Info técnica del wp-admin** (Pedro): Salud del sitio → Información, y Usuarios. Bloquea el staging.
- [ ] **Hosting y backups** (Julia). Bloquea el staging.
- [ ] **Eversports** (Flor): acceso a Eversports Manager, o los 3 widgets creados. Bloquea F2. Es lo único que conviene pedirle ya, porque depende de ella y puede tardar.
