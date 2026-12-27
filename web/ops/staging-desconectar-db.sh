#!/usr/bin/env bash
# Desconecta el staging qa de la base de producción (paso 3 de docs/STAGING-SIN-SSH.md).
#
# Baja el wp-config.php del staging por FTPS, guarda una copia de respaldo en backups/,
# cambia DB_NAME/DB_USER/DB_PASSWORD/DB_HOST a inver_pre, agrega WP_HOME, WP_SITEURL,
# WP_ENVIRONMENT_TYPE y DISALLOW_FILE_EDIT, muestra el resultado con la contraseña oculta,
# pide confirmación y lo sube. Después vuelve a bajarlo para verificarlo.
#
# Requiere terminal interactiva (pide la contraseña de la base) y la clave FTP en el llavero
# (./inv ftp-pass staging). No guarda ninguna contraseña en disco.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
HOST="ftp.inversaestudio.com"
FTP_USER="inversaestudio"
REMOTE="dhstage/stage_1_www/wp-config.php"
URL="https://qa.inversaestudio.com"
# El hosting prefija las bases y usuarios con el nombre de la cuenta de staging (ej: stage_1_inver_pre).
# Confirmar los nombres exactos en el panel → Bases de datos antes de correr: DB_NAME_NEW=... DB_USER_NEW=... ./ops/staging-desconectar-db.sh
DB_NAME_NEW="${DB_NAME_NEW:-stage_1_inver_pre}"
DB_USER_NEW="${DB_USER_NEW:-stage_1_inver_pre}"
DB_HOST_NEW="${DB_HOST_NEW:-localhost}"

die() { printf '\033[31mx %s\033[0m\n' "$*" >&2; exit 1; }
[ -t 0 ] || die "Corré esto en una terminal (Terminal.app), no desde el prompt de Claude."
command -v lftp >/dev/null || die "Falta lftp (brew install lftp)."
command -v python3 >/dev/null || die "Falta python3."

FTP_PASS="$(security find-generic-password -s inv-ftps-staging -a "$FTP_USER" -w 2>/dev/null || true)"
[ -n "$FTP_PASS" ] || die "No hay clave FTP en el llavero. Corré antes: ./inv ftp-pass staging"

read -r -s -p "Contraseña de la base $DB_USER_NEW (no se muestra): " DB_PASS; printf '\n' >&2
[ -n "$DB_PASS" ] || die "Sin contraseña."

WORK="$(mktemp -d)"
trap 'rm -rf "$WORK"' EXIT
chmod 700 "$WORK"

lftp_script() { # ARCHIVO-DE-COMANDOS-EXTRA -> escribe un script de lftp con la conexión
	local extra="$1" rc="$WORK/lftp.rc" p
	p="$(printf '%s' "$FTP_PASS" | sed -e 's/\\/\\\\/g' -e 's/"/\\"/g' -e 's/\$/\\$/g')"
	{
		printf '%s\n' 'set ftp:ssl-force true' 'set ftp:ssl-protect-data true' 'set ssl:verify-certificate no' 'set cmd:fail-exit yes'
		printf 'open -u "%s","%s" "ftp://%s"\n' "$FTP_USER" "$p" "$HOST"
		printf '%s\nbye\n' "$extra"
	} > "$rc"
	chmod 600 "$rc"
	printf '%s' "$rc"
}

printf '> Bajando %s\n' "$REMOTE"
lftp -f "$(lftp_script "get $REMOTE -o $WORK/wp-config.orig.php")" >/dev/null 2>&1 || die "No pude bajar el archivo (revisá la clave FTP)."

BACKUP="$ROOT/backups/wp-config-staging-qa-$(date +%Y%m%d-%H%M%S).php"
mkdir -p "$ROOT/backups"
cp "$WORK/wp-config.orig.php" "$BACKUP"
chmod 600 "$BACKUP"
printf '  copia de respaldo (contiene la clave de producción, no la subas a ningún lado): %s\n' "$BACKUP"

# Edición: cada define se reemplaza si existe; si falta, se agrega antes de "That's all".
DB_PASS="$DB_PASS" python3 - "$WORK/wp-config.orig.php" "$WORK/wp-config.new.php" "$DB_NAME_NEW" "$DB_USER_NEW" "$DB_HOST_NEW" "$URL" <<'PY'
import os, re, sys
src, dst, dbname, dbuser, dbhost, url = sys.argv[1:7]
dbpass = os.environ["DB_PASS"]
s = open(src, encoding="utf-8").read()

def set_define(text, key, value_expr):
    line = f"define( '{key}', {value_expr} );"
    pat = re.compile(r"define\(\s*['\"]%s['\"]\s*,[^;]*\);" % re.escape(key))
    if pat.search(text):
        return pat.sub(lambda m: line, text, count=1)
    return text  # se agrega abajo

def q(v):
    return "'" + v.replace("\\", "\\\\").replace("'", "\\'") + "'"

s = set_define(s, "DB_NAME", q(dbname))
s = set_define(s, "DB_USER", q(dbuser))
s = set_define(s, "DB_PASSWORD", q(dbpass))
s = set_define(s, "DB_HOST", q(dbhost))

extra = {
    "WP_HOME": q(url),
    "WP_SITEURL": q(url),
    "WP_ENVIRONMENT_TYPE": q("staging"),
    "DISALLOW_FILE_EDIT": "true",
}
block = "\n".join(f"define( '{k}', {v} );" for k, v in extra.items())
for k, v in extra.items():
    s = re.sub(r"\n?define\(\s*['\"]%s['\"]\s*,[^;]*\);" % re.escape(k), "", s)

for key in ["DB_NAME", "DB_USER", "DB_PASSWORD", "DB_HOST"]:
    if not re.search(r"define\(\s*['\"]%s['\"]" % key, s):
        sys.exit(f"No encontré {key} en el wp-config: no toco nada.")

marker = re.search(r"/\*\s*That's all", s)
if marker:
    s = s[:marker.start()] + block + "\n\n" + s[marker.start():]
else:
    s = s.rstrip() + "\n" + block + "\n"
open(dst, "w", encoding="utf-8").write(s)
PY

# Resumen con la contraseña oculta.
masked="$(sed -E "s/(DB_PASSWORD['\"], *')[^']*/\1****/" "$WORK/wp-config.new.php")"
printf '\n--- Cambios a subir (contraseña oculta) ---\n'
diff <(sed -E "s/(DB_PASSWORD['\"], *')[^']*/\1****/" "$WORK/wp-config.orig.php") <(printf '%s\n' "$masked") || true
printf '\n'
grep -n -E "DB_NAME|DB_USER|DB_HOST|table_prefix|WP_HOME|WP_SITEURL|WP_ENVIRONMENT|DISALLOW_FILE_EDIT" <(printf '%s\n' "$masked") || true
printf '\n'

read -r -p "¿Subir este wp-config al staging qa? (escribí 'si' para confirmar): " ans
[ "$ans" = "si" ] || die "Cancelado. No se subió nada."

printf '> Subiendo\n'
lftp -f "$(lftp_script "put $WORK/wp-config.new.php -o $REMOTE")" >/dev/null 2>&1 || die "No pude subir el archivo."

printf '> Verificando\n'
lftp -f "$(lftp_script "get $REMOTE -o $WORK/wp-config.check.php")" >/dev/null 2>&1 || die "No pude volver a bajar el archivo para verificar."
if grep -q "define( 'DB_NAME', '$DB_NAME_NEW' );" "$WORK/wp-config.check.php"; then
	printf '\033[32m✓ El staging ya apunta a la base %s.\033[0m\n' "$DB_NAME_NEW"
else
	die "La verificación no coincide. Revisá el archivo en el servidor y la copia en backups/."
fi
printf 'Próximo paso: ./inv check staging y después ./inv deploy staging.\n'
