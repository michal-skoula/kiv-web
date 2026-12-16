"""Fills the screenshot block of the top-level README.md.

Rewrites the lines between `<!-- screenshots:start -->` and `<!-- screenshots:end -->`.
Each screenshot that exists in docs/screenshots (as .png, .jpg, .jpeg or .webp) is shown,
a missing one is replaced by a placeholder image from docs/assets. Same file names as the PDF.

Usage: python3 readme_screenshots.py <path to README.md>
"""

import pathlib
import sys

START = "<!-- screenshots:start -->"
END = "<!-- screenshots:end -->"
EXTENSIONS = ("png", "jpg", "jpeg", "webp")

# (base name in docs/screenshots, alt text, width in the README, placeholder for a missing file)
SHOTS = [
    ("02-mapa", "Mapa zastávek oznamovatele s otevřenými hlášeními", "64%", "screenshot-placeholder.svg"),
    ("03-nove-hlaseni-mobil", "Formulář nového hlášení na telefonu", "25%", "screenshot-placeholder-phone.svg"),
]


def image_src(docs: pathlib.Path, base: str, placeholder: str) -> str:
    for ext in EXTENSIONS:
        if (docs / "screenshots" / f"{base}.{ext}").is_file():
            return f"docs/screenshots/{base}.{ext}"
    return f"docs/assets/{placeholder}"


def main() -> None:
    readme = pathlib.Path(sys.argv[1])
    docs = readme.parent / "docs"
    text = readme.read_text(encoding="utf-8")

    if START not in text or END not in text:
        print(f"{readme}: no screenshot markers, skipped")
        return

    images = "\n".join(
        f'  <img src="{image_src(docs, base, placeholder)}" alt="{alt}" width="{width}">'
        for base, alt, width, placeholder in SHOTS
    )
    block = f'{START}\n<p align="center">\n{images}\n</p>\n{END}'

    before = text[: text.index(START)]
    after = text[text.index(END) + len(END):]
    readme.write_text(before + block + after, encoding="utf-8")


if __name__ == "__main__":
    main()
