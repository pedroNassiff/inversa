# Entornos y deploy

Tres entornos, uno por archivo en `envs/`:

| Entorno | URL | Dónde | Para qué |
|---|---|---|---|
| `local` | http://localhost:8080 | Docker en tu Mac | Desarrollar el tema |
| `staging` | https://qa.inversaestudio.com | Subdominio en el hosting | Armar las páginas en Divi y que Flor revise |
| `production` | https://inversaestudio.com | Hosting | El sitio real |

`envs/local.env` se versiona. `staging.env` y `production.env` se copian de sus `.example` y no van al repo.
**Ningún archivo lleva contraseñas:** al servidor se entra con clave SSH y la contraseña de la base se pide en el momento.

## La regla
- **El código sube**: local → staging → producción, con `./inv deploy <env>`. Solo el child theme.
- **El contenido baja**: producción → staging → local, con `./inv sync <desde> <hacia>`. Base y uploads.
- **La excepción es el lanzamiento**: se copia staging entero a producción una vez.

Como lo que armes en local se pisa la próxima vez que bajes contenido, **las páginas se arman en staging**.

## Comandos
```
./inv up | down | reset                 WordPress local
./inv import [archivo.wpress]           cargar un backup de producción en local
./inv check <env>                       conexión, PHP, wp-cli, rsync, tema activo y HTTP
./inv deploy <env>                      subir el tema (guarda la versión anterior)
./inv rollback <env>                    volver al tema anterior
./inv sync <desde> <hacia> [--db] [--uploads] [--plugins] [--themes] [--all]
./inv backup <env>                      descargar la base a backups/
./inv setup <env>                       instalar WordPress en un entorno vacío
./inv wp <env> <args>                   wp-cli en ese entorno
./inv ssh <env>                         terminal en el servidor
./inv ftp-pass <env>                    guardar la contraseña FTP en el llavero (DRIVER=ftps)
./inv zip                               armar dist/divi-child-inversa.zip (para subir a mano)
./inv --dry <comando>                   mostrar los comandos sin ejecutarlos
```

Qué hace cada comando por su cuenta:
- **`deploy`:**
  - escribe `BUILD` con la fecha y el commit, y con eso se invalida el caché de CSS y JS;
  - copia el tema actual a `divi-child-inversa.prev`;
  - sube por rsync;
  - limpia el caché de WP y de Divi;
  - prueba que la home responda.
- **`sync`:**
  - hace backup de la base del destino;
  - copia la base;
  - reemplaza las URLs (http/https, con y sin www, y escapadas en JSON);
  - copia los archivos.
  - Fuera de producción, además, apaga el tracking, los mails, el caché y la indexación. En producción los vuelve a prender.
- **Producción (`PROTECTED=1`):**
  - pide escribir el dominio antes de tocar nada;
  - solo acepta código commiteado;
  - al copiar archivos nunca borra nada.

## Crear staging (una sola vez)
En el panel del hosting:
1. **Acceso SSH**: activalo para el usuario del hosting y subí tu clave:
   ```
   ssh-keygen -t ed25519 -f ~/.ssh/inversa -C inversa-deploy
   ssh-copy-id -i ~/.ssh/inversa.pub USUARIO@82.98.132.94   # pide la contraseña SSH una vez
   ```
   Si el panel tiene una sección de claves SSH, también se puede pegar ahí el contenido de `~/.ssh/inversa.pub`.
2. **Subdominio**: entrá en Dominios → Subdominios y creá `staging` con su propia carpeta. Mejor si queda fuera de la carpeta del sitio principal; si no, al menos en una subcarpeta propia.
3. **DNS**: si el dominio está en el mismo proveedor, el registro se crea solo. Si no, agregá un registro `A` para `staging` que apunte a `82.98.132.94`.
4. **Certificado**: generá un Let's Encrypt para `staging.inversaestudio.com`.
5. **Base de datos**: creá una base y un usuario nuevos para staging. Nunca uses la de producción.
6. **Protección**: poné usuario y contraseña al directorio del subdominio, para que no lo vea nadie más que Flor y nosotros.

Desde la Mac:
```
cp envs/staging.env.example envs/staging.env          # completar SSH_USER, WP_PATH, DB_NAME, DB_USER
cp envs/production.env.example envs/production.env    # completar SSH_USER y WP_PATH
./inv check production          # para ver la carpeta real, PHP y si hay wp-cli
./inv setup staging             # instala WordPress (pide la contraseña de la base)
./inv sync production staging --all
./inv deploy staging
./inv check staging
```
Si `check` dice que no hay wp-cli, se instala el phar en tu home del servidor y se apunta `WP_CLI` a él:
`WP_CLI="php ~/wp-cli.phar"`.

## Staging sin SSH (DRIVER=ftps)
Si el hosting no deja entrar por SSH, staging se arma desde el panel (ver docs/STAGING-SIN-SSH.md) y después el tema se sube por FTPS:

1. En el panel, activar **FTP SSL** y anotar host, usuario y la carpeta del tema.
2. En `envs/staging.env` (copiado del `.example`): `DRIVER=ftps`, `FTP_HOST`, `FTP_USER`, `FTP_PATH`.
3. `./inv ftp-pass staging`: pide la contraseña FTP en la terminal y la guarda en el llavero de macOS. No se escribe en ningún archivo.
4. `./inv check staging` para probar la conexión y la URL.
5. `./inv deploy staging`: guarda la versión que hay en el servidor en `backups/theme-staging-<fecha>/` y sube el tema.
6. `./inv rollback staging`: vuelve a la copia guardada más reciente. Cada rollback retrocede una versión.

Con FTP no hay shell: `backup`, `sync`, `setup`, `wp` y `ssh` se rechazan para ese entorno. Tampoco se puede limpiar el caché de Divi desde `./inv`; si se ven estilos viejos, se borra desde Divi → Opciones del tema.

## Día a día
1. Trabajo en local: `./inv sync staging local` (o `./inv import` la primera vez), editar `theme/`, commit.
2. `./inv deploy staging` y se revisa en https://qa.inversaestudio.com.
3. Las páginas se arman en el wp-admin de staging, con Divi.

## Lanzamiento
```
./inv backup production
./inv sync staging production --all     # base, uploads, plugins y temas
./inv deploy production
./inv check production
```
Después: 301 desde las URLs viejas, Search Console y Cookiebot.
El hosting tiene Varnish: si la home sigue mostrando la versión vieja, se purga el caché desde el panel.

## Después del lanzamiento
- El código sale con `./inv deploy production`, y sale de un commit.
- Flor edita el contenido directo en producción. Staging se refresca con `./inv sync production staging`.
