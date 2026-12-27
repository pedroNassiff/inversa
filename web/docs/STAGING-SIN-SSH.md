# Staging sin SSH: pre.inversaestudio.com

El hosting todavía no deja entrar por SSH, así que staging se arma con la herramienta **Utilidades → Staging** del panel.
Este documento es un checklist: se hace de arriba hacia abajo y cada paso tiene su **comprobación**. No avances si la comprobación falla.

**Quién hace qué:** los pasos marcados 🧑 se hacen en el panel o con contraseñas, y los hace Pedro.
Los marcados 🤖 se pueden delegar a Claude Code (ver el final).

---

## 0. Antes de empezar
- [ ] 🧑 **Backup de producción.** En el panel, entrá en Backups y confirmá que hay una copia reciente de `www` y de la base `inversa`. Si no la hay, generala.
  - **Comprobación:** ves una copia con fecha de hoy o de ayer.
- [ ] 🧑 Tené a mano la contraseña de la base `inver_pre`. Si no la guardaste, se cambia en Bases de datos → `inver_pre`.

## 1. Liberar el subdominio `pre`
El que creamos a mano apunta a una carpeta `staging` vacía. La herramienta de Staging tiene que crearlo ella.
- [ ] 🧑 Entrá en Dominios → Subdominios y eliminá `pre.inversaestudio.com`.
- [ ] 🧑 Borrá la carpeta `staging` vacía desde el explorador de archivos, si quedó.
  - **Comprobación:** `pre.inversaestudio.com` ya no aparece en la lista de subdominios.

## 2. Crear el staging
En Utilidades → Staging:
- [ ] 🧑 **Paso 1, subdominio:** `pre`
- [ ] 🧑 **Paso 2, carpeta a clonar:** `www`
- [ ] 🧑 **Paso 3, base de datos:** `inver_pre`. Si da a elegir entre clonar en una base existente o crear una nueva, clonar en `inver_pre`.
- [ ] 🧑 Hacé clic en **Crear** y esperá a que termine. Puede tardar: son unos 800 MB.
  - **Comprobación:** en Subdominios aparece `pre.inversaestudio.com` con una carpeta nueva. Anotá su nombre: ______________
  - **Comprobación:** en phpMyAdmin, la base `inver_pre` tiene tablas (`…_options`, `…_posts`, etc.). Anotá el **prefijo** de tablas: ______________

## 3. ⚠️ Desconectar staging de la base de producción
Hasta que hagas este paso, el clon sigue usando la base de producción. **No entres al wp-admin de `pre` antes de terminarlo.**
- [ ] 🧑 En el explorador de archivos, abrí `wp-config.php` dentro de la carpeta del staging, **no la de `www`**.
- [ ] 🧑 Cambiá estas líneas para que queden así:
  ```php
  define( 'DB_NAME', 'inver_pre' );
  define( 'DB_USER', 'inver_pre' );
  define( 'DB_PASSWORD', 'LA_CONTRASEÑA_DE_INVER_PRE' );
  define( 'DB_HOST', 'localhost' );
  ```
- [ ] 🧑 Debajo de esas líneas, agregá:
  ```php
  define( 'WP_HOME',    'https://pre.inversaestudio.com' );
  define( 'WP_SITEURL', 'https://pre.inversaestudio.com' );
  define( 'WP_ENVIRONMENT_TYPE', 'staging' );
  define( 'DISALLOW_FILE_EDIT', true );
  ```
- [ ] 🧑 Revisá que `$table_prefix` coincida con el prefijo que anotaste en el paso 2.
  - **Comprobación:** abrí `wp-config.php` de `www` y verificá que siga apuntando a la base `inversa`. No hay que haberlo tocado.

## 4. Certificado y candado
- [ ] 🧑 En Dominios → Subdominios, marcá `pre` y elegí Acciones Let's Encrypt → generar. Si da error, esperá 15 minutos a que propague el DNS y reintentá.
- [ ] 🧑 En Seguridad → Protección de carpetas:
  - Subdominio `pre.inversaestudio.com`.
  - Carpeta vacía, para proteger la raíz.
  - Usuario y contraseña: un usuario simple, por ejemplo `flor`, y una contraseña nueva para compartir con ella.
  - **Comprobación:** al abrir https://pre.inversaestudio.com en una ventana privada, primero pide usuario y contraseña y después muestra la web con el candado del SSL.

## 5. Arreglar las URLs dentro de la base
Con el paso 3, WordPress ya responde en `pre`, pero el contenido sigue enlazando a `inversaestudio.com`.
- [ ] 🧑 Entrá a https://pre.inversaestudio.com/minimax (o `/wp-admin`) con el usuario de WordPress de siempre.
- [ ] 🧑 Instalá y activá el plugin **Better Search Replace**.
- [ ] 🧑 En Herramientas → Better Search Replace:
  - Buscar `https://inversaestudio.com` y reemplazar por `https://pre.inversaestudio.com`.
  - Seleccionar todas las tablas.
  - Primero con **"Ejecutar como prueba"** tildado: mirá cuántos cambios propone.
  - Después destildá esa opción y ejecutalo de verdad.
  - Repetí con `https://www.inversaestudio.com` y con `http://inversaestudio.com`.
  - **Comprobación:** en el sitio de `pre`, hacé clic derecho sobre una imagen → "copiar dirección de la imagen". Tiene que empezar con `https://pre.`

## 6. Que staging no moleste a nadie
- [ ] 🧑 En Plugins, desactivá **Cookiebot**, **Pixel Manager** y cualquier plugin de SMTP o de envío de mails.
- [ ] 🧑 En Ajustes → Lectura, tildá **"Disuadir a los motores de búsqueda de indexar este sitio"**.
- [ ] 🧑 En Divi → Opciones del tema → Constructor → Avanzado, usá **"Borrar caché de CSS estático"**.
  - **Comprobación:** en una ventana privada, la home de `pre` carga sin el banner de cookies.

## 7. Subir el child theme por primera vez
- [ ] 🤖 Armá el zip en la Mac con `./inv zip`, que lo deja en `dist/divi-child-inversa.zip`.
- [ ] 🧑 En el wp-admin de `pre`, entrá en Apariencia → Temas → Añadir nuevo → Subir tema, elegí el zip e instalalo. Si pregunta, elegí **"Reemplazar el actual con el subido"**.
- [ ] 🧑 Activá **Divi Child Inversa**.
  - **Comprobación:** la home de `pre` usa las fuentes de la marca y el logo del sello aparece en el header una vez agregado el shortcode. Si algo se ve roto, se vuelve a activar Divi y producción no se entera.

## 8. Mostrar a Flor
- [ ] 🧑 Pasale `https://pre.inversaestudio.com` con el usuario y la contraseña del paso 4.

---

## Día a día
- **Deploy del tema:** `./inv zip` y subirlo en Apariencia → Temas, igual que en el paso 7. Si se activa **FTP SSL** en el panel, `./inv deploy staging` lo sube solo (con `DRIVER=ftps`; pasos en docs/ENTORNOS.md, sección "Staging sin SSH").
- **Contenido:** las páginas se arman directo en el wp-admin de `pre`, con Divi.
- **Refrescar staging desde producción:** volver a crear el staging desde el panel. Ojo, porque pisa lo que se armó en `pre`.

## Lanzamiento (a definir)
Una vez creado el staging, fijate si el panel ofrece algo como "publicar staging en producción".
- **Si lo ofrece:** backup de producción → publicar → arreglar URLs con Better Search Replace en sentido inverso → reactivar Cookiebot y la indexación.
- **Si no lo ofrece:**
  - subir el tema en producción;
  - pasar las páginas con Divi → Biblioteca → Exportar/Importar (JSON);
  - copiar los ajustes de los plugins.
  - No se toca la base de producción a ciegas.

## Si algo sale mal
- **Staging roto:** se borra el staging desde el panel y se vuelve a crear. Producción no se toca en ningún paso de esta guía.
- **Producción afectada** (solo puede pasar si el paso 3 quedó mal): restaurar el backup del paso 0 desde el panel y revisar el `wp-config.php` de staging.

---

## Qué se le puede delegar a Claude Code
Claude Code trabaja en la terminal y en los archivos del repo. **No tiene acceso al panel del hosting ni a las contraseñas, y no tiene que tenerlo.**

| Tarea | ¿Claude Code? |
|---|---|
| Pasos en el panel (subdominio, staging, SSL, protección, Let's Encrypt) | No: lo hace Pedro |
| Editar `wp-config.php` con la contraseña de la base | No: lo hace Pedro |
| Armar el zip del tema (`./inv zip`) | Sí |
| Desarrollar el tema: Divi, shortcodes, estilos, animaciones | Sí, con el local y `CLAUDE.md` |
| Agregar a `./inv deploy` el modo FTPS para cuando se active FTP SSL | Sí |
| Mostrar el local a Flor con un túnel (`./inv share`) | Sí |

Prompt para arrancar en Claude Code, desde `~/proyectos/inversa/web`:
```
Leé CLAUDE.md, docs/ENTORNOS.md y docs/STAGING-SIN-SSH.md.
El hosting no permite SSH por ahora: staging (pre.inversaestudio.com) se crea desde el panel y el tema se sube como zip.
1. Verificá que `./inv zip` genere dist/divi-child-inversa.zip con BUILD adentro.
2. Agregá a ./inv un DRIVER=ftps para deploy (lftp con mirror -R --delete al directorio del tema),
   con la contraseña pedida en el momento o desde el llavero de macOS (security find-generic-password); nunca en envs/.
3. Agregá `./inv share [email]`: cloudflared quick tunnel contra localhost:8080 con --allowed-mail,
   y un mu-plugin que, solo en local, tome la URL desde el Host de la petición (X-Forwarded-Host/Proto).
4. Actualizá docs/ENTORNOS.md y probá todo con --dry. No toques producción.
```
