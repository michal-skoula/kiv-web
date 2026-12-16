--[[
Pandoc filter for the Typst/PDF build.

1. Screenshots: a figure whose image is missing becomes a dashed placeholder box that names the
   expected file. The image may also be dropped in as .jpg, .jpeg or .webp under the same base name.
2. Figures next to each other in the Markdown with a width of 50 % or less share one row,
   so phone screenshots sit side by side.
3. `::: doplnit` blocks: rendered as a highlighted box, so unfinished parts stand out in the PDF.
4. Tables: columns without an explicit alignment are left-aligned instead of inheriting the
   centered alignment of the figure around the table.
5. Czech typography: a non-breaking space after one-letter prepositions and conjunctions
   (v, s, k, z, o, u, a, i), so they never end a line.
]]

local EXTENSIONS = { "png", "jpg", "jpeg", "webp" }

local function file_exists(path)
  local f = io.open(path, "rb")
  if f then
    f:close()
    return true
  end
  return false
end

--- The image path that exists on disk, trying the other extensions too, or nil.
local function existing_image(src)
  if file_exists(src) then
    return src
  end
  local base = src:match("^(.*)%.[^./]+$") or src
  for _, ext in ipairs(EXTENSIONS) do
    local candidate = base .. "." .. ext
    if file_exists(candidate) then
      return candidate
    end
  end
  return nil
end

--- The only image in a figure, or nil when it has none or several.
local function single_image(figure)
  local image
  local count = 0
  figure:walk({
    Image = function(img)
      image = img
      count = count + 1
    end,
  })
  if count == 1 then
    return image
  end
  return nil
end

local function is_narrow(block)
  if block.t ~= "Figure" then
    return false
  end
  local image = single_image(block)
  local width = image and tonumber((image.attributes["width"] or ""):match("^(%d+)%%$"))
  return width ~= nil and width <= 50
end

--- Pass 1: wraps runs of two or more narrow figures into a `figure-row` div.
local function group_narrow_figures(blocks)
  local result = pandoc.Blocks({})
  local i = 1
  while i <= #blocks do
    local j = i
    while j <= #blocks and is_narrow(blocks[j]) do
      j = j + 1
    end

    if j - i >= 2 then
      local row = pandoc.Blocks({})
      for k = i, j - 1 do
        local figure = blocks[k]:walk({
          Image = function(img)
            img.attributes["width"] = "100%"
            return img
          end,
        })
        row:insert(figure)
      end
      result:insert(pandoc.Div(row, pandoc.Attr("", { "figure-row" })))
      i = j
    else
      result:insert(blocks[i])
      i = i + 1
    end
  end
  return result
end

local function typst(blocks)
  return pandoc.write(pandoc.Pandoc(blocks), "typst")
end

local function Figure(figure)
  local image = single_image(figure)
  if not image then
    return nil
  end

  local found = existing_image(image.src)
  if found then
    return figure:walk({
      Image = function(img)
        img.src = found
        img.attributes["placeholder-height"] = nil
        return img
      end,
    })
  end

  local width = image.attributes["width"] or "100%"
  local height = image.attributes["placeholder-height"] or "7cm"
  local caption = typst(figure.caption.long)

  return pandoc.RawBlock("typst", string.format([==[
#figure(
  rect(
    width: %s, height: %s, radius: 4pt,
    stroke: (paint: luma(150), thickness: 0.8pt, dash: "dashed"),
    fill: luma(247),
  )[#align(center + horizon)[
    #text(size: 9pt, fill: luma(90))[*Snímek obrazovky bude doplněn* \ `docs/%s`]
  ]],
  kind: image,
  caption: [%s],
)
]==], width, height, image.src, caption))
end

local function Div(div)
  if div.classes:includes("figure-row") then
    local n = #div.content
    local blocks = {
      pandoc.RawBlock("typst", string.format(
        "#grid(columns: (1fr,) * %d, column-gutter: 14pt, align: top, [", n)),
    }
    for k, block in ipairs(div.content) do
      table.insert(blocks, block)
      table.insert(blocks, pandoc.RawBlock("typst", k < n and "], [" or "])"))
    end
    return blocks
  end

  if div.classes:includes("doplnit") then
    local blocks = {
      pandoc.RawBlock("typst",
        '#block(width: 100%, inset: 10pt, radius: 4pt, fill: rgb("#fef3c7"), '
        .. 'stroke: (left: 3pt + rgb("#d97706")))[*DOPLNIT* #h(0.4em)'),
    }
    for _, block in ipairs(div.content) do
      table.insert(blocks, block)
    end
    table.insert(blocks, pandoc.RawBlock("typst", "]"))
    return blocks
  end

  return nil
end

local function Table(tbl)
  for i, colspec in ipairs(tbl.colspecs) do
    if colspec[1] == "AlignDefault" then
      tbl.colspecs[i] = { "AlignLeft", colspec[2] }
    end
  end
  return tbl
end

local ONE_LETTER = {
  v = true, s = true, k = true, z = true, o = true, u = true, a = true, i = true,
  V = true, S = true, K = true, Z = true, O = true, U = true, A = true, I = true,
}

local function Inlines(inlines)
  for i = 1, #inlines - 1 do
    local current, following = inlines[i], inlines[i + 1]
    if current.t == "Str" and ONE_LETTER[current.text] and following.t == "Space" then
      inlines[i + 1] = pandoc.Str("\u{00A0}")
    end
  end
  return inlines
end

return {
  { Blocks = group_narrow_figures },
  { Inlines = Inlines, Table = Table, Figure = Figure, Div = Div },
}
