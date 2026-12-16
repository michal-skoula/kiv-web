// Pandoc template for the Typst PDF engine. Variables in dollar signs come from metadata.yaml.

#let horizontalRule = line(start: (25%, 0%), end: (75%, 0%))
#let divider = if "divider" in std { divider } else { horizontalRule }

$if(highlighting-definitions)$
$highlighting-definitions$
$endif$

#let accent = rgb("#1f2937")
#let muted = luma(95)
#let sans = ("Inter", "DejaVu Sans")

#set document(title: "$title$")
#set page(
  paper: "a4",
  margin: (x: 2.1cm, top: 2.2cm, bottom: 2.3cm),
  numbering: "1",
  header: context {
    if counter(page).get().first() > 1 {
      set text(font: sans, size: 7.5pt, fill: muted)
      [$title$ #h(1fr) KIV/WEB]
      v(-0.5em)
      line(length: 100%, stroke: 0.4pt + luma(200))
    }
  },
  footer: context {
    set text(font: sans, size: 8pt, fill: muted)
    align(center, counter(page).display("1"))
  },
)

#set text(font: "Libertinus Serif", size: 10.5pt, lang: "cs")
#set par(justify: true, leading: 0.6em, spacing: 0.95em)
#set list(indent: 0.4em, spacing: 0.6em)
#set enum(indent: 0.4em, spacing: 0.6em)

// Unfinished values in the text and metadata stand out.
#show "DOPLNIT": it => highlight(fill: rgb("#fde68a"), text(weight: "bold", fill: rgb("#92400e"), it))

#set heading(numbering: "1.1")
#show heading: set text(font: sans, fill: accent)
#show heading.where(level: 1): it => {
  v(0.9em)
  block(below: 0.8em, text(size: 15pt, weight: "bold", it))
}
#show heading.where(level: 2): it => block(above: 1.2em, below: 0.6em, text(size: 11.5pt, weight: "semibold", it))

#show raw: set text(font: "DejaVu Sans Mono", size: 0.82em)
#show raw.where(block: false): box.with(fill: luma(243), inset: (x: 1.5pt), outset: (y: 1.5pt), radius: 1.5pt)
#show raw.where(block: true): block.with(fill: luma(245), inset: 9pt, radius: 3pt, width: 100%)
#show link: set text(fill: rgb("#1d4ed8"))

#set table(
  inset: (x: 5pt, y: 4pt),
  stroke: (x, y) => (
    top: if y == 0 { 0.8pt + accent } else if y == 1 { 0.6pt + accent } else { 0.3pt + luma(205) },
    bottom: 0.8pt + accent,
  ),
)
#show table: set text(size: 9pt)
#show table: set par(justify: false)
#show table.cell.where(y: 0): set text(font: sans, weight: "semibold", size: 8.5pt)

#show figure.where(kind: table): set figure.caption(position: top)
#show figure.caption: set text(size: 8.5pt, fill: muted)
#show figure: set block(above: 1.1em, below: 1.2em)

// Title block
#block(width: 100%, below: 1.4em)[
  #text(font: sans, size: 24pt, weight: "bold", fill: accent)[$title$]
$if(subtitle)$
  #v(-0.4em)
  #text(font: sans, size: 11.5pt, fill: muted)[$subtitle$]
$endif$
  #v(0.6em)
  #line(length: 100%, stroke: 0.8pt + accent)
  #v(0.2em)
  #set text(size: 9.5pt)
  #grid(
    columns: (auto, 1fr),
    column-gutter: 1.2em,
    row-gutter: 0.55em,
    text(font: sans, weight: "semibold")[Autor], [$author$],
    text(font: sans, weight: "semibold")[E-mail], [$email$],
    text(font: sans, weight: "semibold")[Datum], [$date$],
    text(font: sans, weight: "semibold")[Předmět], [$course$],
    text(font: sans, weight: "semibold")[Aplikace], [$title$],
    text(font: sans, weight: "semibold")[URL], [$url$],
  )
  #v(0.2em)
  #line(length: 100%, stroke: 0.4pt + luma(200))
]

$if(toc)$
#outline(title: [Obsah], depth: $toc-depth$)
$endif$

$body$
