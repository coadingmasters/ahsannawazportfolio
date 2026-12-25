#!/usr/bin/env bash
# Runs on the live server after the files are sent. Works only inside the folder of this site.
set -euo pipefail

cd "$1"
[ "$PWD" = "$HOME/domains/ahsannawaz.purrquery.com/public_html" ] || { echo "Wrong folder: $PWD"; exit 1; }

PHP=/opt/alt/php84/usr/bin/php

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    storage/app/private/backups bootstrap/cache public/storage/projects public/storage/cv

# Old caches could point to code that no longer exists.
rm -f bootstrap/cache/config.php bootstrap/cache/routes-v7.php bootstrap/cache/events.php

# Composer needs proc_open, which is blocked for websites on this server.
"$PHP" -d disable_functions= "$(command -v composer)" install \
    --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-progress

# Always keep a copy of the data from before the tables change. The folder is not reachable from the web.
umask 077
login=$(mktemp)
trap 'rm -f "$login"' EXIT
name=$("$PHP" -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $db = config("database.connections.".config("database.default"));
    file_put_contents($argv[1], sprintf("[client]\nhost=\"%s\"\nport=%s\nuser=\"%s\"\npassword=\"%s\"\n", $db["host"], $db["port"], $db["username"], addcslashes($db["password"], "\"\\")));
    echo $db["database"];
' "$login")
backup="storage/app/private/backups/db-$(date +%Y%m%d-%H%M%S).sql.gz"
mysqldump --defaults-extra-file="$login" --single-transaction --no-tablespaces "$name" | gzip > "$backup"
gzip -t "$backup" && [ "$(stat -c %s "$backup")" -gt 1000 ] || { echo "The backup is not complete. Stopping before the tables change."; exit 1; }
ls -1t storage/app/private/backups/db-*.sql.gz | tail -n +11 | xargs -r rm -f
umask 022

"$PHP" artisan migrate --force
"$PHP" artisan config:cache
"$PHP" artisan route:cache
"$PHP" artisan view:cache

# From the server itself, because the protection in front of the site stops robots.
for page in /up / /about /services /skills /process /projects /blog /contact /faq /sitemap.xml /admin/login; do
    code=$(curl -sSk -o /dev/null -m 20 -w '%{http_code}' -H 'Host: ahsannawaz.purrquery.com' "https://127.0.0.1$page")
    echo "$page $code"
    [ "$code" = 200 ] || { echo "::error::$page answers $code"; exit 1; }
done

# Every case study that the Projects page links to must open too.
curl -sSk -m 20 -H 'Host: ahsannawaz.purrquery.com' https://127.0.0.1/projects \
    | grep -oE 'href="[^"#]*/projects/[a-z0-9-]+"' | grep -oE '/projects/[a-z0-9-]+' | sort -u \
    | while read -r page; do
        code=$(curl -sSk -o /dev/null -m 20 -w '%{http_code} in %{time_total}s' -H 'Host: ahsannawaz.purrquery.com' "https://127.0.0.1$page")
        echo "$page $code"
        case $code in 200*) ;; *) echo "::error::$page answers $code"; exit 1 ;; esac
    done
