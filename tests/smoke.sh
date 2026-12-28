#!/usr/bin/env sh
set -eu

cd "$(dirname "$0")/.."

for file in functions.php header.php footer.php index.php page.php single.php front-page.php style.css; do
	test -s "$file"
done

grep -q 'Theme Name: Beispielseite' style.css
grep -q 'after_setup_theme' functions.php
grep -q 'wp_enqueue_scripts' functions.php
grep -q 'after_switch_theme' functions.php
grep -q 'wp_head()' header.php
grep -q 'wp_body_open()' header.php
grep -q 'wp_footer()' footer.php

if command -v php >/dev/null 2>&1; then
	find . -type f -name '*.php' -exec php -l {} \;
fi

printf '%s\n' 'Theme smoke checks passed.'
