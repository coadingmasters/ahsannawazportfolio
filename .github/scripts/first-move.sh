#!/usr/bin/env bash
# Runs on the live server before the files are sent. The site moved from ahsannawaz.purrquery.com to
# ahsansystems.com: the first time this brings the settings and the uploads to the new folder.
# The old folder is only read, and the database stays the same one.
set -euo pipefail

old="$HOME/domains/ahsannawaz.purrquery.com/public_html"
new="$HOME/domains/ahsansystems.com/public_html"

if [ -f "$new/.env" ]; then echo "The new folder is ready."; exit 0; fi
[ -d "$new" ] && [ -f "$old/.env" ] || { echo "::error::A folder is missing. Nothing was changed."; exit 1; }

# Only into an empty folder: the placeholder page of the hosting may be there, nothing else.
other=$(ls -A "$new" | grep -vxE 'default\.php|\.well-known|\.htaccess|\.user\.ini|\.private|storage|public' || true)
[ -z "$other" ] || { echo "::error::The new folder already holds something else. Nothing was changed."; exit 1; }

mkdir -p "$new/storage" "$new/public/storage"
rsync -a "$old/storage/app/" "$new/storage/app/"
rsync -a "$old/public/storage/" "$new/public/storage/"

# The settings come last, so a stop halfway starts again from the top.
umask 077
sed -E 's#^APP_URL=.*#APP_URL=https://ahsansystems.com#' "$old/.env" > "$new/.env.moving"
mv "$new/.env.moving" "$new/.env"

echo "Uploads: $(find "$old/public/storage" -type f | wc -l) in the old folder, $(find "$new/public/storage" -type f | wc -l) in the new one"
# Names only, never values: this log is public.
echo "Settings that still name the old address: $(grep -E 'purrquery' "$new/.env" | cut -d= -f1 | tr '\n' ' ')"
