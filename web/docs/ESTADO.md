# Estado del proyecto · inversaestudio.com (staging `qa`)

Actualizado: 21 de diciembre de 2026. Lo que sigue es lo que hay en **qa** (staging). **Producción no se tocó.**

## 1. Infraestructura y acceso
- **Hosting sin SSH:** staging se maneja por FTPS (`DRIVER=ftps` en `envs/staging.env`).
- **Clave FTP:** llavero de macOS (`inv-ftps-staging`). Se carga con `./inv ftp-pass staging` desde una terminal.
- **Base de staging:** `stage_1_inver_pre` (copia de producción).
- **URL:** `https://qa.inversaestudio.com`.
- **Límite del servidor:** corta subidas grandes y limita conexiones. Los archivos se suben en fragmentos de 40 KB y se arman con un script temporal que se borra al final.

## 2. Reservas: bsport (confirmado)
- **Proveedor:** bsport, empresa 5750. **Eversports queda descartado.** Esto reemplaza lo que decía el `CLAUDE.md`.
- **Calendario:** en el horario de la home y en `/nuestras-clases/` y `/reserva-tu-clase/`. El script se carga en esas tres páginas (`functions.php`).
- **Marco:** paleta de la marca. Colores y tipografía dentro del widget se configuran en el panel de bsport.
- **Clases pasadas, en curso o completas:** no se ocultan desde nuestro lado (van dentro de un iframe de bsport). Pendiente: opción en bsport o API.

## 3. Tema (`theme/divi-child-inversa`)
- Deploy: `./inv deploy staging`. Rollback: `./inv rollback staging`.
- Retiro: barra y popup apagados (`INVERSA_RETIRO_ON = false`).
- Redirección `/talleres/` → `/retiros/` (301).
- Video del hero: `assets/video/header-mar.mp4` y `header-mar.jpg`. **Pendiente de subir a mano por FileZilla.**

## 4. Prototipo (fuente de diseño)
- Fuente: `prototipo/template.html` (home) y `prototipo/pages/*.html`. No editar `index.html` ni `build/`.
- Build: `cd prototipo && python3 build.py`, después `cd .. && python3 docs/divi/build_prototipo.py`.
- Estética aprobada: no se toca. Solo cambian textos, listados y datos.

## 5. Contenido en qa (estado actual)
| Página | URL | Estado |
|---|---|---|
| Inicio | `/` | Sin retiro. Talleres: Handstand Foundations y Handstand Shapes. Alquiler sola en su fila. |
| Nuestras clases | `/nuestras-clases/` | 13 clases según el horario de la imagen (ver sección 6). Calendario bsport. |
| Formaciones | `/formaciones/` | Deep Inside (oct 2027 – jul 2028), Inmersión con precios early bird, talleres de enero. |
| Retiros | `/retiros/` | "Retiros 2027 · Próximamente". |
| Reserva tu clase | `/reserva-tu-clase/` | Calendario bsport. |
| Alquiler de sala | `/alquiler/` | Capacidad 18–30, materiales, sin precio. |
| Somos | `/bio/` | Equipo sin Juli, Ceci, Caro y Aritz; con Nati. |
| Journal | `/journal/` | **Pendiente:** artículos de prueba. Ver sección 7. |
| Contacto | `/contacto/` | Sin formulario. |
| Talleres | `/talleres/` | Redirige (301) a `/retiros/`. |

## 6. Cambios de hoy (21/12)
- **Clases:** listado del horario de la imagen. Quité Handstands I, II y Conditioning, y "desde 2027" de Bioenergética. Agregué Deep Vinyasa, Astro-Yoga, Animal Flow y Yoga Black Lotus. Seis clases sin descripción (pendiente con Flor).
- **Clases, calendario:** no cargaba en esa página porque el script solo se incluía en la home y en Reserva. Corregido en `functions.php`.
- **Alquiler:** capacidad, materiales y sin precio.
- **Somos:** salen Juli, Ceci, Caro y Aritz. Entra Nati (sin rol).
- **Formaciones:** Deep Inside, Inmersión y talleres de enero (Foundations 30/1 y Shapes 31/1). Sin hora para Shapes.
- **Inicio:** se quitó la tarjeta de retiro y los talleres viejos.

Respaldos de cada cambio: `backups/contenido-*/` (gitignored).

## 7. Journal (pendiente)
- El documento de Drive enlaza la carpeta "Programa anual: deep inside" de Flor (compartida con la cuenta). Tiene material de formación: columna vertebral (`collumna.pdf`, `columna2.pptx`) e "Invertidas I" (`iinvertidas.pdf`). Son textos largos que pueden convertirse en artículos.
- **Pendiente:** decidir qué textos se publican y en qué orden. Las imágenes del material vienen de Antropotécnica y no se usan sin permiso.

## 8. Fotos (pendiente)
- Las carpetas de fotos del documento (profes, espacio, branding y fotos/videos) no están compartidas con mi cuenta.
- La foto vertical de Flor está en HEIC y es de otra cuenta. Hay que pasarla a JPG.
- Placeholders visibles: "Foto vertical de Flor · pendiente" (home y Somos), "Foto de la sala · pendiente" (x3 en Alquiler).

## 9. Traducciones (CA/EN)
- Idiomas activos en TranslatePress: **español y English (en_GB)**. Catalán eliminado (la licencia gratis admite solo dos idiomas).
- Diccionario de inglés: **242 de 283 textos cargados** (21/12). Los que faltan son textos iguales en ambos idiomas (nombres de clases, "ENG", "Nati"), entradas viejas que ya no se muestran ("Flor · 1:30", "Juli Salomon · 1:00"…) y entradas por defecto de WordPress ("Hello world!", "Uncategorized").
- Fuente de traducciones: `docs/i18n/traducciones.json` (209 entradas EN + las anteriores). Para publicar cambios nuevos: renderizar `/en/` y volver a cargar el diccionario.

## 10. Pendientes
**Para Flor:** ver `docs/PARA-FLOR.md`.

**Vos:**
- Cambiar la contraseña de WP que está en el Google Doc y sacarla de ahí.
- Confirmar el precio final de la inmersión (early bird vence el 31/12).
- Subir el video y el poster a `assets/video/` por FileZilla.
- Compartir las carpetas de fotos con mi cuenta, o pasarme las fotos en JPG.
- En bsport (*Customize*): colores y fuente, y si hay opción para ocultar clases pasadas.

**Decisiones:**
- Horario estático: volver a mostrar la tabla de la imagen o dejar solo el calendario bsport.
- Qué textos del material de Flor se publican en el Journal.

**Técnico:**
- Traducciones: pendiente solo revisar la versión en inglés de los textos nuevos con Flor, cuando responda.
- Revisar en celular: alquiler sola en Inicio, Clases y Formaciones.
- Borrar `backups/wp-config-staging-qa-*.php` y `~/Downloads/inversa.sql` (tienen claves de producción).
- Git: sin commits todavía. Decidir qué carpetas de marca se versionan.
- Producción: todo lo de qa se revisa antes de lanzar (`docs/ENTORNOS.md`).
