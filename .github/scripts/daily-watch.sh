#!/usr/bin/env bash
# Once a day, from outside: is the site open, may Google read it, is the certificate good?
# Only reads, with a few slow single requests. Fails when the owner has to do something, then GitHub sends an email.
# A robot check in front of the site may answer 403 or 429. That is not an outage and is only reported.
set -uo pipefail
site=https://ahsansystems.com
bad=0
fail() { echo "::error::$1"; bad=1; }
work=$(mktemp -d)

# get <path>: the status, "000" when there was no connection. Tries again twice, a visitor would do the same.
get() {
    local code=000
    for try in 1 2 3; do
        code=$(curl -s -m 20 --compressed -D "$work/head" -o "$work/body" -w '%{http_code}' "$site$1") || code=000
        case "$code" in 000 | 5??) sleep 10 ;; *) break ;; esac
    done
    echo "$code"
}

for page in / /services /projects /packages /blog /contact /book-a-call; do
    code=$(get "$page")
    echo "$page -> $code"
    case "$code" in
        200)
            if grep -qiE '^x-robots-tag:.*noindex' "$work/head" || grep -qiE '<meta[^>]+name="robots"[^>]+noindex' "$work/body"; then
                fail "$page tells Google to stay away (noindex)."
            fi ;;
        403 | 429) echo "::warning::$page answered $code, the robot check in front of the site." ;;
        000) fail "$page did not open, no connection in three tries." ;;
        *) fail "$page answered $code instead of 200." ;;
    esac
    sleep 2
done

code=$(get /robots.txt)
echo "/robots.txt -> $code"
if [ "$code" = 200 ] && grep -qE '^Disallow:[[:space:]]*/[[:space:]]*$' "$work/body"; then fail "robots.txt closes the whole site for search engines."; fi

code=$(get /sitemap.xml)
count=$(grep -o '<loc>' "$work/body" | wc -l)
echo "/sitemap.xml -> $code, $count pages"
case "$code" in 200) [ "$count" -ge 40 ] || fail "The sitemap has only $count pages." ;; 403 | 429) ;; *) fail "The sitemap answered $code." ;; esac

cert=$(echo | timeout 20 openssl s_client -connect ahsansystems.com:443 -servername ahsansystems.com 2>/dev/null)
if [ -z "$(echo "$cert" | openssl x509 -noout -enddate 2>/dev/null)" ]; then
    echo "::warning::The certificate could not be read this time."
else
    echo "Certificate: $(echo "$cert" | openssl x509 -noout -enddate)"
    echo "$cert" | openssl x509 -noout -checkend $((14 * 86400)) > /dev/null || fail "The certificate ends in less than 14 days."
fi

rm -rf "$work"
[ $bad = 0 ] && echo "The site is fine today."
exit $bad
