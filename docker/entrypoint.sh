#!/bin/sh
# Container entrypoint: write .env, create the database on first start, then run Apache.
set -eu

cd "$APP_DIR"

# The app loads .env with Dotenv::createMutable(), which overrides real environment
# variables, so the container's settings have to live in this file.
# APP_ENV is fixed to production: any other environment routes unknown URLs to
# PrettyDebugController, which needs symfony/var-dumper, a dev-only package.
cat > .env <<EOF
APP_NAME="${APP_NAME:-PID Analyzer}"
APP_ENV=production
APP_DEBUG=false
LOG_LEVEL=${LOG_LEVEL:-warning}
DB_PATH=${DB_PATH}
GOLEMIO_API_KEY="${GOLEMIO_API_KEY:-}"
EOF

mkdir -p storage/uploads storage/logs

app-db init

exec "$@"
