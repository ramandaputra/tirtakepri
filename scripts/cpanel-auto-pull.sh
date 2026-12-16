#!/usr/bin/env bash
set -euo pipefail

export PATH="/usr/local/cpanel/3rdparty/bin:/usr/local/bin:/usr/bin:/bin:${PATH:-}"

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REPO_PATH="$(cd "$SCRIPT_DIR/.." && pwd)"
LOCK_FILE="$REPO_PATH/storage/logs/auto-deploy.lock"

cd "$REPO_PATH"

if command -v flock >/dev/null 2>&1; then
    exec 9>"$LOCK_FILE"
    flock -n 9 || exit 0
fi

git fetch origin main --quiet
LOCAL_SHA="$(git rev-parse HEAD)"
REMOTE_SHA="$(git rev-parse origin/main)"

if [ "$LOCAL_SHA" != "$REMOTE_SHA" ]; then
    echo "[$(date -Iseconds)] Updating $LOCAL_SHA -> $REMOTE_SHA"
    git pull --ff-only origin main
    bash "$REPO_PATH/scripts/cpanel-deploy.sh"
fi
