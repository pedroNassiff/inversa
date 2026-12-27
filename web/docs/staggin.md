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