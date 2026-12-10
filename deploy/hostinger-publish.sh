#!/usr/bin/env bash
set -euo pipefail

fail() {
    printf '%s\n' "$1" >&2
    exit 1
}

[[ $# -ge 1 && $# -le 2 ]] || fail 'Usage: hostinger-publish.sh SITE_DIRECTORY [COMMIT_SHA]'
project=$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd -P)
site=$(cd -- "$1" && pwd -P)
public="$site/public_html"
state="$site/algoritha-deploy"
config="$state/local.php"
php_bin=${PHP_BIN:-/opt/alt/php84/usr/bin/php}

[[ -d "$public" && ! -L "$public" ]] || fail 'An existing public_html directory is required.'
[[ ! -e "$public/wp-config.php" && ! -e "$public/wp-admin" && ! -e "$public/wp-content" ]] ||
    fail 'WordPress detected. Use a separate Custom PHP/HTML site.'
[[ "$project/" != "$public/"* ]] || fail 'The Git checkout must be outside public_html.'
[[ -f "$config" && ! -L "$config" ]] || fail 'Configure algoritha-deploy/local.php before publishing.'
[[ -x "$php_bin" ]] || fail 'PHP binary not found. Set PHP_BIN to the PHP 8.4 or later CLI path.'
command -v flock >/dev/null || fail 'flock is required to serialize deployments.'

exec 9>"$state/publish.lock"
flock -x 9

scratch=$(mktemp -d "$state/publish.XXXXXXXX")
trap 'rm -rf -- "$scratch"' EXIT
cat >"$scratch/index.php" <<'PHP'
<?php

declare(strict_types=1);

require dirname(__DIR__) . '/algoritha-deploy/current/public/index.php';
PHP

if [[ -e "$public/index.php" ]]; then
    cmp -s "$scratch/index.php" "$public/index.php" ||
        fail 'The public entry point belongs to another installation.'
else
    existing=$(find "$public" -mindepth 1 -maxdepth 1 ! -name '.well-known' -print -quit)
    [[ -z "$existing" ]] || fail 'Use an empty public_html directory for the first release.'
fi
[[ -z "$(find "$public" -path "$public/.well-known" -prune -o -type l -print -quit)" ]] ||
    fail 'The public directory contains a symbolic link. Review it before publishing.'

revision=$(git -C "$project" rev-parse --verify --end-of-options "${2:-HEAD}^{commit}")
[[ "$revision" =~ ^[a-f0-9]{40}$ ]] || fail 'Unable to resolve the release commit.'
release="$state/releases/$revision"
if [[ "$(readlink "$state/current" || true)" == "$release" ]]; then
    printf 'Release %s is already active.\n' "$revision"
    exit 0
fi

if [[ ! -d "$release" ]]; then
    mkdir -p "$scratch/release" "$state/releases"
    git -C "$project" archive "$revision" | tar -xf - -C "$scratch/release"
    ln -s -- "$config" "$scratch/release/config/local.php"
    "$php_bin" "$scratch/release/bin/preflight.php"
    mv -- "$scratch/release" "$release"
else
    "$php_bin" "$release/bin/preflight.php"
fi

# Publish each file atomically. The old release remains available for rollback.
find "$release/public/assets" "$release/public/css" "$release/public/js" -type f -print0 >"$scratch/assets"
while IFS= read -r -d '' asset; do
    relative=${asset#"$release/public/"}
    target="$public/$relative"
    mkdir -p -- "$(dirname -- "$target")"
    install -m 644 -- "$asset" "$scratch/asset"
    mv -fT -- "$scratch/asset" "$target"
done <"$scratch/assets"

{
    printf '%s\n' '<FilesMatch "\.php$">' '    SetHandler application/x-lsphp84' '</FilesMatch>'
    cat "$release/public/.htaccess"
} >"$scratch/.htaccess"
chmod 644 "$scratch/.htaccess"
mv -fT -- "$scratch/.htaccess" "$public/.htaccess"

ln -s -- "$release" "$scratch/current"
mv -fT -- "$scratch/current" "$state/current"
mv -fT -- "$scratch/index.php" "$public/index.php"
printf 'Published Algoritha release %s.\n' "$revision"
