#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-8000}"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
PUBLIC="${ROOT}/public"

mkdir -p /tmp/nginx

sed -e "s/__PORT__/${PORT}/g" -e "s|__ROOT__|${PUBLIC}|g" "${ROOT}/nix/nginx.conf" > /tmp/nginx.conf

cat > /tmp/php-fpm.conf <<'EOF'
[global]
daemonize = yes
error_log = /proc/self/fd/2

[www]
listen = 127.0.0.1:9000
pm = dynamic
pm.max_children = 10
pm.start_servers = 2
pm.min_spare_servers = 1
pm.max_spare_servers = 3
clear_env = no
php_admin_value[upload_max_filesize] = 120M
php_admin_value[post_max_size] = 120M
php_admin_value[memory_limit] = 512M
EOF

php-fpm --fpm-config /tmp/php-fpm.conf

exec nginx -c /tmp/nginx.conf -g 'daemon off;'
