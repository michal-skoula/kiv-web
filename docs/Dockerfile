# Pandoc + Typst for the PDF, Graphviz for the diagrams, Python (with sqlite3) for the ER generator.
FROM pandoc/typst:3.14.0.0-alpine

RUN apk add --no-cache graphviz font-dejavu font-inter python3 \
 && fc-cache -f

# The container runs as the host user (see build.sh), who has no home directory inside it.
ENV HOME=/tmp
WORKDIR /data
ENTRYPOINT []
