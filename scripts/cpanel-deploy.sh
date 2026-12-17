#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REPO_PATH="$(cd "$SCRIPT_DIR/.." && pwd)"
if [ -n "${HOME:-}" ] && [ -d "${HOME%/}/public_html" ]; then
    HOME_CLEAN="${HOME%/}"
else
    HOME_CLEAN="$(cd "$REPO_PATH/../.." && pwd)"
    export HOME="$HOME_CLEAN"
fi
PUBLIC_HTML="${CPANEL_PUBLIC_HTML:-$HOME_CLEAN/public_html}"

export PATH="/opt/cpanel/ea-php85/root/usr/bin:/opt/cpanel/ea-php84/root/usr/bin:/opt/cpanel/ea-php83/root/usr/bin:/opt/alt/php84/usr/bin:/opt/alt/php83/usr/bin:/opt/cpanel/composer/bin:/usr/local/cpanel/3rdparty/bin:/usr/local/bin:/usr/bin:/bin:${PATH:-}"

resolve_php() {
    for candidate in \
        "$(command -v php || true)" \
        /opt/cpanel/ea-php85/root/usr/bin/php \
        /opt/cpanel/ea-php84/root/usr/bin/php \
        /opt/cpanel/ea-php83/root/usr/bin/php \
        /opt/alt/php84/usr/bin/php \
        /opt/alt/php83/usr/bin/php \
        /usr/local/bin/php \
        /usr/bin/php
    do
        if [ -n "$candidate" ] && [ -x "$candidate" ]; then
            if "$candidate" -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' >/dev/null 2>&1; then
                printf '%s\n' "$candidate"
                return 0
            fi
        fi
    done

    echo "PHP >= 8.3 not found." >&2
    return 1
}

PHP_BIN="$(resolve_php)"
export PATH="$(dirname "$PHP_BIN"):$PATH"

cd "$REPO_PATH"

NEED_COMPOSER=0
if [ ! -f "$REPO_PATH/vendor/autoload.php" ]; then
    NEED_COMPOSER=1
elif [ -n "${DEPLOY_PREV_SHA:-}" ] && [ -n "${DEPLOY_NEW_SHA:-}" ]; then
    if git -c "safe.directory=$REPO_PATH" diff --name-only "$DEPLOY_PREV_SHA" "$DEPLOY_NEW_SHA" | grep -qE '^composer\.(json|lock)$'; then
        NEED_COMPOSER=1
    fi
else
    NEED_COMPOSER=1
fi

if [ "$NEED_COMPOSER" -eq 1 ]; then
    if COMPOSER_BIN="$(command -v composer || true)" && [ -n "$COMPOSER_BIN" ]; then
        "$COMPOSER_BIN" install --no-dev --optimize-autoloader --no-interaction
    elif [ -x /opt/cpanel/composer/bin/composer ]; then
        /opt/cpanel/composer/bin/composer install --no-dev --optimize-autoloader --no-interaction
    fi
fi

mkdir -p "$PUBLIC_HTML"
rm -rf "$PUBLIC_HTML/build"
cp -a "$REPO_PATH/public/." "$PUBLIC_HTML/"
rm -f "$PUBLIC_HTML/hot"

RELATIVE_REPO="${REPO_PATH#"$HOME_CLEAN"/}"
if [ "$RELATIVE_REPO" = "$REPO_PATH" ]; then
    RELATIVE_REPO="repositories/tirtakepri"
fi

sed -i "s|__DIR__.'/../|__DIR__.'/../${RELATIVE_REPO}/|g" "$PUBLIC_HTML/index.php"

mkdir -p "$REPO_PATH/storage/app/public"
if [ -d "$PUBLIC_HTML/storage" ] && [ ! -L "$PUBLIC_HTML/storage" ]; then
    rm -f "$PUBLIC_HTML/storage/public" 2>/dev/null || true
    cp -an "$PUBLIC_HTML/storage/." "$REPO_PATH/storage/app/public/" 2>/dev/null || true
    rm -rf "$PUBLIC_HTML/storage"
fi
ln -sfn "$REPO_PATH/storage/app/public" "$PUBLIC_HTML/storage"
chmod -R a+rX "$REPO_PATH/storage/app/public" || true

"$PHP_BIN" artisan migrate --force
"$PHP_BIN" artisan optimize
