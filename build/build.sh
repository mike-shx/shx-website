#!/usr/bin/env bash
# Turns the PHP pages in site/ into plain HTML.
#
#   build/build.sh <output folder> <base address> <noindex: 0 or 1>
#
# GitHub Pages preview:  build/build.sh _build/preview /shx-website 1
# ICUK (go-live zip):    build/build.sh _build/icuk "" 0
#
# Keeps the folder addresses (/project/index.html and so on) and copies css/, js/, img/, fonts/, the icons and the web manifest.
# With noindex on (preview), every page gets a robots noindex tag and a robots.txt that blocks everything is added.
# With noindex off (ICUK), a sitemap.xml of the main pages and a robots.txt that allows everything and names it are added.
# Needs PHP on the command line. Run from anywhere; paths are worked out from this file.
set -euo pipefail

if [ $# -ne 3 ]; then
  echo "Usage: $0 <output folder> <base address> <noindex: 0 or 1>" >&2
  exit 2
fi

out=$1
base=${2%/}
noindex=$3
root=$(cd "$(dirname "$0")/.." && pwd)
site="$root/site"

case $noindex in 0|1) ;; *) echo "noindex must be 0 or 1" >&2; exit 2 ;; esac

rm -rf "$out"
mkdir -p "$out"
out=$(cd "$out" && pwd)

export SHX_BASE=$base
export SHX_NOINDEX=$noindex
# Full web address used in link previews (and the ICUK sitemap). Worked out from the base address,
# so the workflow doesn't need to change: no base = ICUK, /shx-website = the GitHub Pages preview.
case $base in
  "")           export SHX_SITE_URL=https://skillshivex.co.uk ;;
  /shx-website) export SHX_SITE_URL=https://mike-shx.github.io ;;
  *) echo "Unknown base address '$base': add its site address to build.sh" >&2; exit 2 ;;
esac

# Every page is site/index.php or site/<folder>/index.php (site/includes holds the shared parts, not pages).
pages=$(cd "$site" && ls index.php */index.php | grep -v '^includes/')
# build_page <PHP file in site/> <HTML file in the output>
build_page() {
  mkdir -p "$(dirname "$out/$2")"
  # Any PHP notice or warning fails the build rather than ending up in the HTML.
  if ! php -n -d error_reporting=E_ALL -d display_errors=stderr "$site/$1" > "$out/$2" 2> "$out/.php-errors"; then
    cat "$out/.php-errors" >&2; echo "PHP failed on $1" >&2; exit 1
  fi
  if [ -s "$out/.php-errors" ]; then
    cat "$out/.php-errors" >&2; echo "PHP warnings on $1" >&2; exit 1
  fi
  echo "built $2"
}
for page in $pages; do
  build_page "$page" "$(dirname "$page")/index.html"
done
# The not found page sits at the top as 404.html (GitHub Pages serves it for missing addresses;
# ICUK needs an ErrorDocument line, see tools/golive/htaccess-go-live.txt).
build_page 404.php 404.html
rm -f "$out/.php-errors"

cp -R "$site/css" "$site/js" "$site/img" "$site/fonts" "$out/"
# Icons and the web manifest sit at the top of the site, where browsers look for them.
for f in favicon.ico favicon.svg apple-touch-icon.png icon-192.png icon-512.png site.webmanifest; do
  cp "$site/$f" "$out/"
done

if [ "$noindex" = 1 ]; then
  # Preview: block everything.
  printf 'User-agent: *\nDisallow: /\n' > "$out/robots.txt"
else
  # ICUK: a sitemap of the main pages (not the 404 page), and a robots.txt that allows
  # everything and points to it.
  {
    echo '<?xml version="1.0" encoding="UTF-8"?>'
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
    for page in $pages; do
      dir=$(dirname "$page")
      if [ "$dir" = . ]; then path=/; else path=/$dir/; fi
      echo "  <url><loc>$SHX_SITE_URL$base$path</loc></url>"
    done
    echo '</urlset>'
  } > "$out/sitemap.xml"
  printf 'User-agent: *\nAllow: /\n\nSitemap: %s\n' "$SHX_SITE_URL$base/sitemap.xml" > "$out/robots.txt"
fi

# Safety checks: with a base address set, no root path may be left without it.
if [ -n "$base" ]; then
  if grep -rnE '(href|src)="/' "$out" --include=index.html --include=404.html | grep -vE "(href|src)=\"$base/"; then
    echo "Found root paths without the base address (above)" >&2; exit 1
  fi
fi
# The noindex tag must be on every page of a preview build (404 page included) and on none of an ICUK build.
tagged=$({ grep -rl 'name="robots" content="noindex' "$out" --include=index.html --include=404.html || true; } | wc -l)
total=$(( $(echo "$pages" | wc -w) + 1 ))
if [ "$noindex" = 1 ] && [ "$tagged" -ne "$total" ]; then echo "noindex missing from some pages" >&2; exit 1; fi
if [ "$noindex" = 0 ] && [ "$tagged" -ne 0 ]; then echo "noindex found in a build that must not have it" >&2; exit 1; fi
# The ICUK robots.txt must never block the site, and the sitemap belongs to the ICUK build only.
if [ "$noindex" = 0 ] && grep -qxE 'Disallow: */' "$out/robots.txt"; then echo "ICUK robots.txt blocks the site" >&2; exit 1; fi
if [ "$noindex" = 1 ] && [ -e "$out/sitemap.xml" ]; then echo "sitemap.xml found in the preview build" >&2; exit 1; fi

echo "Done: $total pages (404 included) in $out (base '${base}', noindex $noindex)"
