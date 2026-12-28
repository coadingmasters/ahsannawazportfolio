#!/usr/bin/env bash
# Runs on the live server at the end of a deploy: ahsannawaz.purrquery.com sends every visitor to the
# same page on ahsansystems.com. Only the .htaccess of the old folder changes, its first version stays
# next to it as .htaccess.before-move. The folder itself stays as it is, as a copy.
set -euo pipefail

old="$HOME/domains/ahsannawaz.purrquery.com/public_html"
new="$HOME/domains/ahsansystems.com/public_html"
mark="# Moved to ahsansystems.com"

# Both folders must use one and the same database. Only yes or no and numbers, this log is public.
same=yes
for key in DB_CONNECTION DB_HOST DB_DATABASE DB_USERNAME; do
    [ "$(grep -E "^$key=" "$old/.env" | tail -n 1)" = "$(grep -E "^$key=" "$new/.env" | tail -n 1)" ] || same=no
done
echo "New address uses the same database as the old one: $same"
(cd "$new" && /opt/alt/php84/usr/bin/php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    printf("In the database: %d projects, %d articles, %d skills\n", App\Models\Project::count(), App\Models\Post::count(), App\Models\SkillItem::count());
') || echo "::warning::The database did not answer."

if grep -qF "$mark" "$old/.htaccess" 2>/dev/null; then echo "The old address already sends visitors to the new one."; exit 0; fi

# Without a valid certificate every visitor would see a warning. No -k here: curl must accept it.
for host in ahsansystems.com www.ahsansystems.com; do
    curl -sS -o /dev/null -m 20 "https://$host/up" || { echo "::warning::https on $host is not ready yet. The old address stays as it is for now."; exit 0; }
done
[ -f "$new/.env" ] && [ -f "$new/public/index.php" ] || { echo "::error::The new folder is not complete."; exit 1; }

# Uploads that were added on the old address in the meantime.
rsync -a --update "$old/public/storage/" "$new/public/storage/"

[ -f "$old/.htaccess.before-move" ] || cp -p "$old/.htaccess" "$old/.htaccess.before-move"
cat > "$old/.htaccess.moving" <<HT
$mark
Options -Indexes
RewriteEngine On
RewriteBase /
# The folder the certificate of this address is renewed through.
RewriteRule ^\.well-known/ - [L]
# Forms and the one-click unsubscribe of older emails keep what they send.
RewriteCond %{REQUEST_METHOD} !^(GET|HEAD)\$
RewriteRule ^ https://ahsansystems.com%{REQUEST_URI} [R=308,L]
RewriteRule ^ https://ahsansystems.com%{REQUEST_URI} [R=301,L]
HT
mv "$old/.htaccess.moving" "$old/.htaccess"

bad=0
for page in / /about '/projects?x=1' /.env /storage/logs/laravel.log; do
    got=$(curl -sSk -o /dev/null -m 20 -w '%{http_code} %{redirect_url}' -H 'Host: ahsannawaz.purrquery.com' "https://127.0.0.1$page")
    echo "old $page -> $got"
    case "$got" in 301\ https://ahsansystems.com*) ;; 403*) [ "$page" = /.env ] || bad=1 ;; *) bad=1 ;; esac
done
if [ $bad = 1 ]; then
    cp -p "$old/.htaccess.before-move" "$old/.htaccess"
    echo "::error::The old address did not answer as planned, so it is back as it was."; exit 1
fi
