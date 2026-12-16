#!/usr/bin/env bash
set -euo pipefail

export PATH="/usr/local/cpanel/3rdparty/bin:/usr/local/bin:/usr/bin:/bin:${PATH:-}"

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REPO_PATH="$(cd "$SCRIPT_DIR/.." && pwd)"
LOCK_FILE="$REPO_PATH/storage/logs/auto-deploy.lock"

if [ -z "${HOME:-}" ] || [ ! -d "${HOME:-}" ]; then
    HOME="$(cd "$REPO_PATH/../.." && pwd)"
    export HOME
fi

cd "$REPO_PATH"

if command -v flock >/dev/null 2>&1; then
    exec 9>"$LOCK_FILE"
    flock -n 9 || exit 0
fi

GIT_CMD=(git -c "safe.directory=$REPO_PATH")

"${GIT_CMD[@]}" fetch origin main --quiet
LOCAL_SHA="$("${GIT_CMD[@]}" rev-parse HEAD)"
REMOTE_SHA="$("${GIT_CMD[@]}" rev-parse origin/main)"

if [ "$LOCAL_SHA" != "$REMOTE_SHA" ]; then
    echo "[$(date -Iseconds)] Updating $LOCAL_SHA -> $REMOTE_SHA"
    "${GIT_CMD[@]}" pull --ff-only origin main
    DEPLOY_PREV_SHA="$LOCAL_SHA" DEPLOY_NEW_SHA="$REMOTE_SHA" bash "$REPO_PATH/scripts/cpanel-deploy.sh"
fi
