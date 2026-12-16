#!/bin/sh
# Database helper inside the container.
#
#   app-db init    Migrate and seed, but only if the database doesn't exist yet.
#   app-db reset   Delete the database and uploaded files, then migrate and seed again.
set -eu

cd "$APP_DIR"
db="$DB_PATH"

delete_db() {
    rm -f "$db" "$db-journal" "$db-wal" "$db-shm"
}

create_db() {
    echo "Creating the database at $db (migrate + seed)..."
    # A half-built database would be skipped on the next start, so remove it on failure.
    if ! { php db/migrator migrate --force && php db/seed.php; }; then
        echo "Database setup failed, removing $db." >&2
        delete_db
        exit 1
    fi
    echo "Database ready."
}

case "${1:-}" in
    init)
        if [ -s "$db" ]; then
            echo "Database exists at $db, skipping setup."
            exit 0
        fi
        create_db
        ;;
    reset)
        echo "Resetting the database and uploads to the demo data..."
        delete_db
        find storage/uploads -mindepth 1 -delete
        create_db
        ;;
    *)
        echo "Usage: app-db init|reset" >&2
        exit 2
        ;;
esac
