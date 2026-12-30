#!/usr/bin/env bash
# Runs on the live server after the files are sent. Works only inside the folder of this site.
set -euo pipefail

cd "$1"
[ "$PWD" = "$HOME/domains/ahsansystems.com/public_html" ] || { echo "Wrong folder: $PWD"; exit 1; }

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
"$PHP" artisan site:announce || echo "::warning::Bing could not be told about new pages."

# The log of the run is public, so only the kind and the place of an error, never its text.
why() {
    find storage/logs -name '*.log' -mmin -3 -exec tail -n 400 {} + | grep -E '^\[.*\.ERROR' | tail -n 1 \
        | grep -oE 'SQLSTATE\[[A-Z0-9]+\]( \[[0-9]+\])?|\(([A-Za-z]+\\*)+\(code: [0-9]+\)|(app|resources|routes|storage/framework|vendor)/[A-Za-z0-9_./-]+\.php[:(][0-9]+' | sort -u | head -n 6 || true
}

# One more try after a moment tells a short hiccup of the server from a real error.
answer() {
    code=$(curl -sSk -o /dev/null -m 20 -w '%{http_code}' -H 'Host: ahsansystems.com' "https://127.0.0.1$1")
    if [ "$code" != 200 ]; then
        echo "::warning::$1 answered $code, trying again" >&2
        why >&2
        sleep 3
        code=$(curl -sSk -o /dev/null -m 20 -w '%{http_code}' -H 'Host: ahsansystems.com' "https://127.0.0.1$1")
    fi
}

# How many articles visitors can see, and why the others wait. Only numbers: this log is public.
"$PHP" -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $all = App\Models\Post::all();
    $by = $all->countBy("state");
    printf("Articles: %d in all, %d published, %d drafts, %d scheduled\n", $all->count(), $by["published"] ?? 0, $by["draft"] ?? 0, $by["scheduled"] ?? 0);
    if ($later = $all->where("state", "scheduled")->sortBy("published_at")->values()->all()) {
        printf("Scheduled from %s to %s\n", $later[0]->published_at->toDateString(), end($later)->published_at->toDateString());
    }
' || echo "::warning::The articles could not be counted."

# From the server itself, because the protection in front of the site stops robots.
for page in /up / /about /services /packages /crm-demo /software-cost-calculator /hubspot-vs-custom-crm /laravel-developer-usa /skills /process /projects /blog /contact /book-a-call /whatsapp /cv /faq /privacy-policy /terms-of-service /sitemap.xml /admin/login; do
    answer "$page"
    echo "$page $code"
    [ "$code" = 200 ] || { echo "::error::$page answers $code"; exit 1; }
done

# Every case study, package and service that a page links to must open too.
for list in /projects /packages /services; do
    curl -sSk -m 20 -H 'Host: ahsansystems.com' "https://127.0.0.1$list"
done \
    | grep -oE 'href="[^"#?]*/(projects|packages|services)/[a-z0-9-]+"' | grep -oE '/(projects|packages|services)/[a-z0-9-]+' | sort -u \
    | while read -r page; do
        answer "$page"
        echo "$page $code"
        case $code in 200) ;; *) echo "::error::$page answers $code"; exit 1 ;; esac
    done

# The pages must name the new address in their canonical link, and the sitemap too.
curl -sSk -m 20 -H 'Host: ahsansystems.com' https://127.0.0.1/ | grep -oE '<link rel="canonical" href="[^"]*"' || true
echo "Sitemap: $(curl -sSk -m 20 -H 'Host: ahsansystems.com' https://127.0.0.1/sitemap.xml | grep -c '<loc>https://ahsansystems.com') addresses"

# The email check has to reach the public DNS from here. A visitor's way: open the page, take its key, ask.
# While it is hidden (config/mailcheck.php) it must send visitors to the email service instead.
answer /email-domain-check
echo "/email-domain-check $code"
case $code in 200) checks="ahsansystems.com example.com no-such-name-7731.com" ;; 302) checks=""; echo "The email check is hidden." ;; *) echo "::error::/email-domain-check answers $code"; exit 1 ;; esac
jar=$(mktemp)
[ -z "$checks" ] || key=$(curl -sSk -m 20 -c "$jar" -H 'Host: ahsansystems.com' https://127.0.0.1/email-domain-check | grep -oE 'name="csrf-token" content="[^"]+"' | cut -d'"' -f4)
for domain in $checks; do
    said=$(curl -sSk -m 45 -b "$jar" -H 'Host: ahsansystems.com' -H "X-CSRF-TOKEN: $key" -H 'Accept: text/html' --data-urlencode "domain=$domain" \
        -w '\n<i>%{http_code} in %{time_total} s</i>' https://127.0.0.1/email-domain-check | grep -oE '<h2[^>]*>[^<]+|<i>[0-9][^<]+' | sed 's/<[^>]*>//' | paste -sd '|' -)
    echo "Email check of $domain: $said"
    case $said in *"No answer"*|"") echo "::warning::The email check got no answer for $domain." ;; esac
done
rm -f "$jar"
