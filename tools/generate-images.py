#!/usr/bin/env python3
"""
Generate the Colophon theme's shipped imagery.

Everything the theme displays as a picture is produced here so it can be
regenerated from the design tokens rather than hand-edited: nine book covers,
four team portraits, one interior spread, and the theme screenshot.

The prototype used flat placeholder rectangles labelled "Cover 2:3" and
"Portrait 1:1". These are the same slots, drawn properly — same palette, same
2:3 and 1:1 ratios, same book shadow handled in CSS.

Fonts are read from the theme's self-hosted woff2 files, decompressed to TTF in
tools/.fontcache (gitignored) on first run, so the rendered type is the real
brand face rather than a system fallback.

Usage:  python3 tools/generate-images.py
Deps:   pip install pillow fonttools brotli
"""

import os
import sys

from PIL import Image, ImageDraw, ImageFont

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
THEME = os.path.join(ROOT, 'colophon')
FONT_SRC = os.path.join(THEME, 'assets', 'fonts')
FONT_CACHE = os.path.join(ROOT, 'tools', '.fontcache')
IMAGES = os.path.join(THEME, 'assets', 'images')

# --- Design tokens -------------------------------------------------------

TEAL_900 = '#0B2B27'
TEAL_700 = '#12453F'
TEAL_500 = '#1B6156'
TEAL_300 = '#6FA79C'
TEAL_100 = '#DCEBE7'
CLAY_700 = '#8C3D1C'
CLAY_500 = '#B5542B'
CLAY_100 = '#F7E7DE'
SAGE_700 = '#5C6E4C'
SAGE_500 = '#7C8F6A'
SAGE_100 = '#E9EDE2'
INK_900 = '#101917'
INK_700 = '#2E3A37'
INK_500 = '#5A6764'
INK_300 = '#99A5A1'
RULE = '#D7DEDB'
WASH = '#F1F4F2'
PAPER = '#FBFAF7'
WHITE = '#FFFFFF'

SUPERSAMPLE = 2  # Draw at 2x and downsample, so hairlines and type stay crisp.


# --- Font handling -------------------------------------------------------

def ensure_ttf():
    """Decompress the theme's woff2 files to TTF once, for PIL to read."""
    os.makedirs(FONT_CACHE, exist_ok=True)
    wanted = [
        'source-serif-4-var-latin.woff2',
        'ibm-plex-sans-var-latin.woff2',
        'ibm-plex-mono-500-normal-latin.woff2',
    ]
    for name in wanted:
        dst = os.path.join(FONT_CACHE, name.replace('.woff2', '.ttf'))
        if os.path.exists(dst):
            continue
        try:
            from fontTools.ttLib import TTFont
        except ImportError:
            sys.exit('fontTools is required: pip install fonttools brotli')
        font = TTFont(os.path.join(FONT_SRC, name))
        font.flavor = None
        font.save(dst)


def serif(size, weight=600):
    font = ImageFont.truetype(os.path.join(FONT_CACHE, 'source-serif-4-var-latin.ttf'), size)
    try:
        # Source Serif 4 is variable: wght 200-900, opsz 8-60. Pin the optical
        # size to the drawing size so large type gets the display cut.
        font.set_variation_by_axes([weight, min(60, max(8, size / 2))])
    except Exception:
        pass
    return font


def sans(size, weight=500):
    font = ImageFont.truetype(os.path.join(FONT_CACHE, 'ibm-plex-sans-var-latin.ttf'), size)
    try:
        font.set_variation_by_axes([weight])
    except Exception:
        pass
    return font


def mono(size):
    return ImageFont.truetype(os.path.join(FONT_CACHE, 'ibm-plex-mono-500-normal-latin.ttf'), size)


# --- Drawing helpers -----------------------------------------------------

def tracked(draw, xy, text, font, fill, tracking=0, anchor_center_width=None):
    """Draw text with letter-spacing, optionally centred in a given width."""
    x, y = xy
    widths = [draw.textlength(ch, font=font) for ch in text]
    total = sum(widths) + tracking * max(0, len(text) - 1)
    if anchor_center_width is not None:
        x = x + (anchor_center_width - total) / 2
    for ch, w in zip(text, widths):
        draw.text((x, y), ch, font=font, fill=fill)
        x += w + tracking
    return total


def wrap(draw, text, font, max_width):
    """Greedy word wrap against a measured font."""
    words, lines, current = text.split(), [], ''
    for word in words:
        trial = (current + ' ' + word).strip()
        if draw.textlength(trial, font=font) <= max_width or not current:
            current = trial
        else:
            lines.append(current)
            current = word
    if current:
        lines.append(current)
    return lines


def canvas(width, height, background):
    img = Image.new('RGB', (width * SUPERSAMPLE, height * SUPERSAMPLE), background)
    return img, ImageDraw.Draw(img)


def save(img, width, height, path):
    img = img.resize((width, height), Image.LANCZOS)
    img.save(path, 'PNG', optimize=True)
    print('  {:<44} {:>7,} bytes'.format(os.path.relpath(path, ROOT), os.path.getsize(path)))


# --- Cover motifs --------------------------------------------------------
# Each cover carries one quiet geometric mark so the shelf reads as nine
# different books rather than nine tints of the same one.

def motif_rules(d, box, colour):
    x, y, w, h = box
    for i, frac in enumerate((1.0, 0.62, 0.32)):
        top = y + i * (h / 3.4)
        d.rectangle([x, top, x + w * frac, top + 6 * SUPERSAMPLE], fill=colour)


def motif_arc(d, box, colour):
    x, y, w, h = box
    size = min(w, h)
    d.arc([x, y, x + size, y + size], start=180, end=360, fill=colour, width=6 * SUPERSAMPLE)
    d.arc([x + size * 0.18, y + size * 0.18, x + size * 0.82, y + size * 0.82],
          start=180, end=360, fill=colour, width=6 * SUPERSAMPLE)


def motif_strokes(d, box, colour):
    x, y, w, h = box
    for i in range(9):
        left = x + i * (w / 9.0)
        height = h * (0.35 + 0.65 * ((i % 4) / 3.0))
        d.rectangle([left, y + h - height, left + 5 * SUPERSAMPLE, y + h], fill=colour)


def motif_band(d, box, colour):
    x, y, w, h = box
    d.polygon([(x, y + h), (x + w * 0.55, y), (x + w * 0.78, y), (x + w * 0.23, y + h)], fill=colour)


def motif_squares(d, box, colour):
    x, y, w, h = box
    size = min(w, h)
    for i in range(3):
        inset = i * size * 0.16
        d.rectangle([x + inset, y + inset, x + size - inset, y + size - inset],
                    outline=colour, width=5 * SUPERSAMPLE)


MOTIFS = {
    'rules': motif_rules,
    'arc': motif_arc,
    'strokes': motif_strokes,
    'band': motif_band,
    'squares': motif_squares,
}


# --- Covers --------------------------------------------------------------

BOOKS = [
    dict(slug='the-salt-road', title='The Salt Road', author='Mira Halloran',
         bg=SAGE_100, spine=SAGE_700, ink=TEAL_900, accent=SAGE_700, motif='arc'),
    dict(slug='quiet-capital', title='Quiet Capital', author='D. Ferreira',
         bg=TEAL_100, spine=TEAL_700, ink=TEAL_900, accent=TEAL_700, motif='rules'),
    dict(slug='nine-winters', title='Nine Winters', author='Anouk Vester',
         bg=CLAY_100, spine=CLAY_700, ink=TEAL_900, accent=CLAY_700, motif='strokes'),
    dict(slug='field-notes-on-ruin', title='Field Notes on Ruin', author='Prof. J. Adeyemi',
         bg=WASH, spine=INK_500, ink=TEAL_900, accent=INK_500, motif='squares'),
    dict(slug='the-longer-light', title='The Longer Light', author='R. Ibarra',
         bg=SAGE_100, spine=SAGE_500, ink=TEAL_900, accent=SAGE_700, motif='band'),
    dict(slug='margin-of-error', title='Margin of Error', author='S. Whitlock',
         bg=TEAL_100, spine=TEAL_500, ink=TEAL_900, accent=TEAL_500, motif='strokes'),
    dict(slug='housekeeping-for-ghosts', title='Housekeeping for Ghosts', author='T. Ó Broin',
         bg=CLAY_100, spine=CLAY_500, ink=TEAL_900, accent=CLAY_500, motif='arc'),
    dict(slug='tidal-grammar', title='Tidal Grammar', author='Prof. L. Sørensen',
         bg=WASH, spine=INK_300, ink=TEAL_900, accent=INK_500, motif='rules'),
    dict(slug='every-small-repair', title='Every Small Repair', author='H. Nakamura',
         bg=SAGE_100, spine=SAGE_500, ink=TEAL_900, accent=SAGE_700, motif='squares'),
]

COVER_W, COVER_H = 600, 900


def draw_cover(book):
    s = SUPERSAMPLE
    img, d = canvas(COVER_W, COVER_H, book['bg'])
    w, h = COVER_W * s, COVER_H * s
    margin = 56 * s

    # Spine edge: the 3px rule the design system puts down the left of every slot.
    d.rectangle([0, 0, 14 * s, h], fill=book['spine'])

    # Motif sits in the upper third, above the title block.
    MOTIFS[book['motif']](d, (margin, 96 * s, w - margin * 2, 150 * s), book['accent'])

    # Title, wrapped, set from the baseline of the lower third upward.
    title_font = serif(68 * s, weight=700)
    lines = wrap(d, book['title'], title_font, w - margin * 2)
    if len(lines) > 2:
        title_font = serif(54 * s, weight=700)
        lines = wrap(d, book['title'], title_font, w - margin * 2)
    line_height = int(title_font.size * 1.08)
    top = h - margin - 190 * s - line_height * len(lines)
    for i, line in enumerate(lines):
        d.text((margin, top + i * line_height), line, font=title_font, fill=book['ink'])

    rule_y = top + line_height * len(lines) + 40 * s
    d.rectangle([margin, rule_y, margin + 72 * s, rule_y + 3 * s], fill=book['accent'])

    author_font = sans(23 * s, weight=500)
    tracked(d, (margin, rule_y + 40 * s), book['author'].upper(), author_font,
            book['accent'], tracking=2.4 * s)

    imprint_font = sans(17 * s, weight=600)
    tracked(d, (margin, h - margin - 18 * s), 'COLOPHON', imprint_font,
            book['accent'], tracking=4 * s)

    return img


# --- Portraits -----------------------------------------------------------
# A monogram plate rather than a fake photograph: it fills the 1:1 slot without
# pretending to be a person who does not exist.

# Initials are set with a middle dot, the way a printer marks a monogram — and
# so that a pair like N O never reads as a word.
PEOPLE = [
    dict(slug='nadia-okonkwo', initials='N\u00b7O', bg=SAGE_100, ink=SAGE_700),
    dict(slug='tomas-reiner', initials='T\u00b7R', bg=TEAL_100, ink=TEAL_700),
    dict(slug='priya-raman', initials='P\u00b7R', bg=CLAY_100, ink=CLAY_700),
    dict(slug='adam-weiss', initials='A\u00b7W', bg=WASH, ink=INK_500),
]

PORTRAIT = 600


def draw_portrait(person):
    s = SUPERSAMPLE
    img, d = canvas(PORTRAIT, PORTRAIT, person['bg'])
    size = PORTRAIT * s
    inset = 34 * s

    d.rectangle([inset, inset, size - inset, size - inset], outline=person['ink'], width=1 * s)

    initials_font = serif(150 * s, weight=400)
    box = d.textbbox((0, 0), person['initials'], font=initials_font)
    d.text(((size - (box[2] - box[0])) / 2 - box[0], (size - (box[3] - box[1])) / 2 - box[1] - 14 * s),
           person['initials'], font=initials_font, fill=person['ink'])

    d.rectangle([size / 2 - 26 * s, size - inset - 74 * s, size / 2 + 26 * s, size - inset - 72 * s],
                fill=person['ink'])

    imprint_font = sans(15 * s, weight=600)
    tracked(d, (inset, size - inset - 48 * s), 'COLOPHON', imprint_font, person['ink'],
            tracking=4 * s, anchor_center_width=size - inset * 2)

    return img


# --- Interior spread -----------------------------------------------------

SPREAD_W, SPREAD_H = 1200, 800


def draw_spread():
    s = SUPERSAMPLE
    img, d = canvas(SPREAD_W, SPREAD_H, WASH)
    w, h = SPREAD_W * s, SPREAD_H * s

    page_w = (w - 150 * s) / 2
    page_h = h - 120 * s
    top = 60 * s
    gutter = 30 * s
    left_x = 60 * s
    right_x = left_x + page_w + gutter

    for x in (left_x, right_x):
        d.rectangle([x + 6 * s, top + 8 * s, x + page_w + 6 * s, top + page_h + 8 * s], fill='#E4E9E6')
        d.rectangle([x, top, x + page_w, top + page_h], fill=WHITE)

    inner = 56 * s
    line_gap = 26 * s

    # Left page: chapter opening.
    head_font = serif(40 * s, weight=600)
    d.text((left_x + inner, top + 96 * s), 'Chapter Eleven', font=head_font, fill=TEAL_900)
    tracked(d, (left_x + inner, top + 62 * s), 'PART TWO', sans(15 * s, weight=600),
            CLAY_500, tracking=3 * s)

    y = top + 176 * s
    for i in range(18):
        width = page_w - inner * 2
        if i == 0:
            d.rectangle([left_x + inner, y, left_x + inner + width * 0.42, y + 7 * s], fill=INK_300)
            y += line_gap
            continue
        frac = 1.0 if i % 6 else 0.68
        d.rectangle([left_x + inner, y, left_x + inner + width * frac, y + 7 * s], fill='#C9D1CE')
        y += line_gap
        if y > top + page_h - 90 * s:
            break

    # Right page: continuing text.
    y = top + 62 * s
    for i in range(24):
        width = page_w - inner * 2
        frac = 1.0 if i % 7 else 0.54
        d.rectangle([right_x + inner, y, right_x + inner + width * frac, y + 7 * s], fill='#C9D1CE')
        y += line_gap
        if y > top + page_h - 90 * s:
            break

    folio = mono(17 * s)
    d.text((left_x + inner, top + page_h - 52 * s), '182', font=folio, fill=INK_300)
    right_folio = '183'
    d.text((right_x + page_w - inner - d.textlength(right_folio, font=folio),
            top + page_h - 52 * s), right_folio, font=folio, fill=INK_300)

    return img


# --- Theme screenshot ----------------------------------------------------

SHOT_W, SHOT_H = 1200, 900


def draw_screenshot():
    s = SUPERSAMPLE
    img, d = canvas(SHOT_W, SHOT_H, PAPER)
    w, h = SHOT_W * s, SHOT_H * s
    pad = 64 * s

    # Header bar.
    header_h = 82 * s
    d.rectangle([0, 0, w, header_h], fill=PAPER)
    d.rectangle([0, header_h, w, header_h + 1 * s], fill=RULE)

    mark_font = serif(30 * s, weight=700)
    d.text((pad, 26 * s), 'Colophon', font=mark_font, fill=TEAL_900)
    mark_w = d.textlength('Colophon', font=mark_font)
    d.ellipse([pad + mark_w + 9 * s, 44 * s, pad + mark_w + 16 * s, 51 * s], fill=CLAY_500)

    nav_font = sans(20 * s, weight=400)
    x = pad + mark_w + 60 * s
    for label in ('Services', 'Our books', 'Pricing', 'About', 'Contact'):
        d.text((x, 32 * s), label, font=nav_font, fill=INK_700)
        x += d.textlength(label, font=nav_font) + 36 * s

    btn_w, btn_h = 150 * s, 44 * s
    d.rectangle([w - pad - btn_w, 20 * s, w - pad, 20 * s + btn_h], fill=CLAY_500)
    bf = sans(19 * s, weight=500)
    d.text((w - pad - btn_w + (btn_w - d.textlength('Get a quote', font=bf)) / 2, 32 * s),
           'Get a quote', font=bf, fill=WHITE)

    # Hero copy.
    top = header_h + 92 * s
    tracked(d, (pad, top), 'EDITORIAL · DESIGN · PRODUCTION', sans(17 * s, weight=600),
            CLAY_500, tracking=2.6 * s)

    head_font = serif(76 * s, weight=700)
    for i, line in enumerate(('Your manuscript,', 'finished properly')):
        d.text((pad, top + 48 * s + i * 82 * s), line, font=head_font, fill=TEAL_900)

    body_font = sans(23 * s, weight=400)
    body_top = top + 232 * s
    for i, line in enumerate(('Colophon takes a finished draft to a printed,',
                              'distributed book. One producer, fixed dates,',
                              'published prices.')):
        d.text((pad, body_top + i * 38 * s), line, font=body_font, fill=INK_700)

    # Buttons.
    by = body_top + 148 * s
    b1w, b2w, bh = 260 * s, 220 * s, 56 * s
    d.rectangle([pad, by, pad + b1w, by + bh], fill=CLAY_500)
    lf = sans(21 * s, weight=500)
    d.text((pad + (b1w - d.textlength('Request a sample edit', font=lf)) / 2, by + 16 * s),
           'Request a sample edit', font=lf, fill=WHITE)
    d.rectangle([pad + b1w + 18 * s, by, pad + b1w + 18 * s + b2w, by + bh],
                outline=TEAL_300, width=1 * s)
    d.text((pad + b1w + 18 * s + (b2w - d.textlength('See what it costs', font=lf)) / 2, by + 16 * s),
           'See what it costs', font=lf, fill=TEAL_700)

    # Three covers on the right, middle one raised.
    cover_w = 148 * s
    cover_h = int(cover_w * 1.5)
    cx = w - pad - cover_w * 3 - 36 * s
    for i, book in enumerate(BOOKS[:3]):
        thumb = draw_cover(book).resize((cover_w, cover_h), Image.LANCZOS)
        y = top + 60 * s - (26 * s if i == 1 else 0)
        img.paste(thumb, (int(cx + i * (cover_w + 18 * s)), int(y)))

    # Stat band.
    band_top = h - 190 * s
    d.rectangle([0, band_top, w, h], fill=WHITE)
    d.rectangle([0, band_top, w, band_top + 1 * s], fill=RULE)
    stats = (('340', 'books published since 2016'), ('14 wks', 'median draft to on sale'),
             ('96%', 'delivered on the promised date'), ('0%', 'of your royalties, ever'))
    col = (w - pad * 2) / 4
    for i, (figure, label) in enumerate(stats):
        x = pad + i * col
        d.text((x, band_top + 48 * s), figure, font=serif(44 * s, weight=600), fill=TEAL_900)
        d.text((x, band_top + 108 * s), label, font=sans(18 * s, weight=400), fill=INK_500)

    return img


# --- Entry point ---------------------------------------------------------

def main():
    ensure_ttf()
    os.makedirs(IMAGES, exist_ok=True)

    print('Covers')
    for book in BOOKS:
        save(draw_cover(book), COVER_W, COVER_H,
             os.path.join(IMAGES, 'cover-{}.png'.format(book['slug'])))

    print('Portraits')
    for person in PEOPLE:
        save(draw_portrait(person), PORTRAIT, PORTRAIT,
             os.path.join(IMAGES, 'portrait-{}.png'.format(person['slug'])))

    print('Spread')
    save(draw_spread(), SPREAD_W, SPREAD_H, os.path.join(IMAGES, 'interior-spread.png'))

    print('Screenshot')
    save(draw_screenshot(), SHOT_W, SHOT_H, os.path.join(THEME, 'screenshot.png'))


if __name__ == '__main__':
    main()
