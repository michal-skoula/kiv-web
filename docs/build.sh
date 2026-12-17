#!/bin/sh
# Builds docs/dokumentace.pdf. Needs only Docker; run from anywhere:
#   sh docs/build.sh
# The first run builds a small image (pandoc + typst + graphviz), later runs reuse it.
set -eu

DOCS_DIR=$(cd "$(dirname "$0")" && pwd)
ROOT_DIR=$(dirname "$DOCS_DIR")
IMAGE=kiv-web-docs:1

if [ "${1:-}" != "--inside" ]; then
    docker build --quiet --tag "$IMAGE" "$DOCS_DIR" > /dev/null
    exec docker run --rm \
        --user "$(id -u):$(id -g)" \
        --volume "$ROOT_DIR":/data \
        --workdir /data/docs \
        "$IMAGE" sh build.sh --inside
fi

# Everything below runs inside the container, with docs/ as the working directory.

echo "ER diagram from db/Migrations"
python3 tools/er_diagram.py ../db/Migrations ../core/Migrations/Actions/CreateMigrationsTable.php > diagrams/er.dot

echo "Diagrams"
for dot_file in diagrams/*.dot; do
    name=$(basename "$dot_file" .dot)
    dot -Tsvg "$dot_file" -o "images/$name.svg"
done

echo "README screenshots"
python3 tools/readme_screenshots.py ../README.md

echo "PDF"
pandoc kapitoly/*.md \
    --from markdown \
    --metadata-file metadata.yaml \
    --template template.typ \
    --lua-filter tools/filters.lua \
    --columns 40 \
    --wrap preserve \
    --syntax-highlighting=tools/catppuccin-latte.theme \
    --pdf-engine typst \
    --pdf-engine-opt=--font-path=/usr/share/fonts \
    --output dokumentace.pdf

echo "Done: docs/dokumentace.pdf"
