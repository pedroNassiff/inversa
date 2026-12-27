# Textos que cambian respecto del prototipo aprobado

Fecha: 30/11/2026.

## En `template.html` (la home que aprobó Flor)
| Dónde | Antes | Ahora | Por qué |
|---|---|---|---|
| Menú | (no estaba) | **Contacto** | Ahora hay página de contacto |
| Footer · Visitanos | Passeig Garcia Faria 21 | **Passeig de Garcia Fària 21** | Es el nombre correcto de la calle |
| Footer · Hablemos | Instagram, WhatsApp y mail como texto | Los mismos textos, **ahora con enlace**, y se suma "Contacto" | Que se puedan tocar en el móvil |

No cambió ningún otro texto de la home. En el sitio no se muestran dos cosas que son solo de la maqueta: la cinta "Propuesta de diseño…" y la nota "Video del mar · aquí". Siguen en `index.html`.

Además cambiaron cosas que no son texto:
- `id="hd-seal"` pasó a ser `id="inv-header-seal"`: es el lugar donde aterriza el loader del tema.
- Se agregaron marcas `<!-- bloque: … -->` y atributos `data-href`, con la URL del sitio para los botones que en la maqueta son anclas.

## Páginas nuevas (`pages/*.html`)
De dónde sale cada texto:
- **Copiados del sitio actual**, tal cual o con mínimas correcciones de tipeo:
  - el título y la intro de Nuestras clases;
  - las descripciones de Power Vinyasa y Handstands;
  - "¡Sumate a nuestras clases!";
  - el texto de Somos (/bio/);
  - el programa, el equipo y las condiciones del retiro de junio.
- **Del sitio actual pero asignados a una clase nueva** (marcados "a validar"). Es la correspondencia que propone la base del proyecto:
  - Flexibilidad y fuerza → Flexi y handstands
  - Hatha Vinyasa → Deep Vinyasa
  - Rocket Flow → Rocket III
  - Back to basics → Astro-Yoga (se sacó "Back to Basics" del comienzo de la frase)
  - Fuerza funcional → Calistenia
- **Borradores nuestros** (marcados "borrador"), para que Flor los corrija:
  - las descripciones de Handstands avanzados, Vinyasa focus invertidas, Vinyasa ENG/RUS, Animal Flow y Bioenergética;
  - los textos cortos de Formaciones (programas y método), Alquiler (usos), Journal (bajada) y Contacto;
  - los tres pilares de Somos: Observamos, Investigamos, Adaptamos.
- **Pendientes de Flor** (marcados "a confirmar" o "a definir"):
  - Retiro de diciembre: fechas, equipo, fecha límite de cancelación y enlace al formulario.
  - Formaciones: nombres y las respuestas de las preguntas frecuentes.
  - Alquiler: precio, capacidad y equipamiento.
  - Fotos y bios de los profes.
  - La duración de Astro-Yoga.

**Retiro:** la página es de la edición de diciembre. Se sacaron las fechas de junio ("20 y 21 de junio" y "hasta el 11/06").

**Clases que ya no aparecen**, si Flor confirma que no se dan más: Soft Mobility, Rocket inspired Handstands, Mobility flow y Floorwork flow. Sus descripciones siguen en la base de datos de la página actual.

**Voseo y tuteo:** la home aprobada y el sitio actual mezclan las dos formas ("Sumate", "necesitás", "Visitanos" conviven con "Reserva", "Encuentra"). En los textos nuevos usamos tú ("Escríbenos", "Cuéntanos"). Hay que unificar con Flor antes de traducir al catalán y al inglés.
