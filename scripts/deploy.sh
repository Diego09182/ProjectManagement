#!/usr/bin/env bash
set -Eeuo pipefail

ARCHIVE_PATH="${1:?Release archive path is required}"
APP_PATH="${2:?Application path is required}"
RELEASE_SHA="${3:?Release SHA is required}"

RELEASE_NAME="$(date -u +%Y%m%d%H%M%S)-${RELEASE_SHA:0:8}"
RELEASE_PATH="$APP_PATH/releases/$RELEASE_NAME"
SHARED_PATH="$APP_PATH/shared"
CURRENT_LINK="$APP_PATH/current"
OLD_LINK="$(readlink "$CURRENT_LINK" 2>/dev/null || true)"

cleanup() {
  if [[ "${DEPLOY_FAILED:-0}" == "1" ]]; then
    rm -rf "$RELEASE_PATH"
  fi
}
trap 'DEPLOY_FAILED=1' ERR
trap cleanup EXIT

mkdir -p "$APP_PATH/releases" "$SHARED_PATH/storage/app/public" \
  "$SHARED_PATH/storage/framework/cache/data" \
  "$SHARED_PATH/storage/framework/sessions" \
  "$SHARED_PATH/storage/framework/views" \
  "$SHARED_PATH/storage/logs"

mkdir -p "$RELEASE_PATH"
tar -xzf "$ARCHIVE_PATH" -C "$RELEASE_PATH"

ln -sfn "$SHARED_PATH/.env" "$RELEASE_PATH/.env"
rm -rf "$RELEASE_PATH/storage"
ln -sfn "$SHARED_PATH/storage" "$RELEASE_PATH/storage"

mkdir -p "$RELEASE_PATH/bootstrap/cache"
chmod -R u+rwX,go+rX "$RELEASE_PATH/bootstrap/cache" "$SHARED_PATH/storage"

cd "$RELEASE_PATH"
php artisan storage:link --force
php artisan migrate --force
php artisan optimize

ln -sfn "$RELEASE_PATH" "$APP_PATH/current.tmp"
mv -Tf "$APP_PATH/current.tmp" "$CURRENT_LINK"
trap - ERR

php artisan queue:restart || true

find "$APP_PATH/releases" -mindepth 1 -maxdepth 1 -type d \
  ! -path "$RELEASE_PATH" | sort | head -n -5 | xargs -r rm -rf

rm -f "$ARCHIVE_PATH"
echo "Deployed $RELEASE_NAME"
