#!/bin/sh
# Local development launcher. On Railway, the Dockerfile starts Apache automatically.
set -eu
PORT="${PORT:-8080}"
command -v php >/dev/null 2>&1 || { echo "PHP 8.3+ is required" >&2; exit 1; }
export DATA_DIR="${DATA_DIR:-./data}"
mkdir -p "$DATA_DIR"
echo "LinkLook local server: http://127.0.0.1:$PORT"
exec php -S "0.0.0.0:$PORT" -t .
