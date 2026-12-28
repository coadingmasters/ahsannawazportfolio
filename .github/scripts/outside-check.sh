#!/usr/bin/env bash
# Opens the site from the outside, like a visitor on another continent: a few slow, single requests.
# It only reports. A robot check in front of the site may answer 403 or 429, which says nothing about visitors.
set -uo pipefail

one() { curl -s -m 20 -o /dev/null -w '%{http_code} %{redirect_url} (%{time_total} s, curl %{exitcode})' "$1"; }

good=0
for try in 1 2 3 4 5 6 7 8 9 10; do
    got=$(one https://ahsansystems.com/up)
    case "$got" in 200*) good=$((good + 1)) ;; *) echo "try $try: $got" ;; esac
    sleep 2
done
echo "https://ahsansystems.com opened $good of 10 times"
[ $good -ge 9 ] || echo "::warning::From outside the site opened only $good of 10 times."

for page in https://ahsansystems.com/ https://ahsansystems.com/sitemap.xml https://ahsansystems.com/robots.txt http://ahsansystems.com/about https://www.ahsansystems.com/about \
    https://ahsannawaz.purrquery.com/ https://ahsannawaz.purrquery.com/projects https://ahsannawaz.purrquery.com/sitemap.xml https://ahsansystems.com/no-such-page; do
    echo "$page -> $(one "$page")"
    sleep 1
done
# How long the server takes for its first answer once the connection is there: Google asks for less than 200 ms.
for page in / /services /projects /blog /blog/crm-pipeline-stages-every-agency-should-have /packages; do
    curl -s -m 20 --compressed -A "Mozilla/5.0 (Linux; Android 14; Mobile)" -o /dev/null -w "%{http_code} %{time_appconnect} %{time_starttransfer} %{size_download}\n" "https://ahsansystems.com$page" |
        awk -v page="$page" '{ printf "First answer %s: %d ms, %d KB (%s)\n", page, ($3 - $2) * 1000, $4 / 1024, $1 }'
    sleep 1
done
echo "Certificate: $(echo | timeout 15 openssl s_client -connect ahsansystems.com:443 -servername ahsansystems.com 2>/dev/null | openssl x509 -noout -enddate -checkhost ahsansystems.com 2>&1 | tr '\n' ' ')"
exit 0
