#!/usr/bin/env bash
# Renders the Laravel pages to static HTML and copies the assets and the data,
# so the Workers version looks exactly like the Laravel one.
# Usage: scripts/export-from-laravel.sh ../bulut-sozlugu
set -euo pipefail

laravel="$(realpath "$1")"
here="$(dirname "$(dirname "$(realpath "$0")")")"
port=8199

cd "$laravel/public"
php -S "127.0.0.1:$port" ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php >/dev/null 2>&1 &
server=$!
trap 'kill "$server"' EXIT
for _ in {1..50}; do curl -fs "http://127.0.0.1:$port/up" >/dev/null && break; sleep 0.1; done

mkdir -p "$here/public/sozluk" "$here/public/css" "$here/public/js"
cp "$laravel/resources/data/services.json" "$here/src/services.json"
cp css/app.css "$here/public/css/"
cp js/app.js "$here/public/js/"
cp favicon.ico "$here/public/"

curl -fsS "http://127.0.0.1:$port/" -o "$here/public/index.html"
for slug in $(jq -r '.[].slug' "$here/src/services.json"); do
  curl -fsS "http://127.0.0.1:$port/sozluk/$slug" -o "$here/public/sozluk/$slug.html"
done
echo "Exported $(find "$here/public" -name '*.html' | wc -l) pages."
