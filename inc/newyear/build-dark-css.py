"""
Builds assets/newyear/dark/*.css  (the "dark transform" of the site's own CSS).

Why: the original stylesheets use --paper/--ink both as text and as background colours, so
the site cannot be darkened by swapping variables. This script reads the ORIGINAL stylesheets
(never modifies them), and re-emits every colour declaration under
    html[data-newyear-theme="dark"] <original selector>
with backgrounds, text, borders and gradient stops mapped to the midnight palette.
Every rule that touches a colour property is re-emitted (even unchanged values), in the same
file/rule order, so the original cascade (specificity + order) is preserved exactly.
Text colours are lightened until they reach >= 4.6:1 contrast against the card colour.

Run after changing any original stylesheet:   python -I inc/newyear/build-dark-css.py
Delete together with the rest of the New Year theme (see NEW-YEAR-THEME.md).
"""
import os, re, sys, colorsys

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
# One output bundle per original stylesheet group, so a page only receives dark rules for the
# stylesheets it actually loads (ck_ny_head() picks the bundles per template).
BUNDLES = {
    'loc':   ['assets/loc/styles.css'],          # every page (index, inner pages, location pages)
    'home2': ['assets/home2.css'],               # index.php + inner pages (head.php)
    'inner': ['style.css', 'assets/theme.css'],  # inner pages (head.php)
    'blog':  ['assets/blog-extras.css'],         # blog posts
    'compare': ['assets/compare.css'],           # /compare/ pages
}
OUT_DIR = os.path.join(ROOT, 'assets', 'newyear', 'dark')
SCOPE = 'html[data-newyear-theme="dark"]'

# ---- palette -------------------------------------------------------------------------------
PAGE, ALT, CARD, ELEV, DEEP = '#070C1F', '#0C1533', '#121E42', '#1A2A58', '#091129'
TEXT, TEXT2, MUTED = '#F8FAFC', '#CBD5E1', '#94A3B8'
BORDER, BORDER_STRONG = 'rgba(148,163,184,.18)', 'rgba(148,163,184,.34)'

VARS = {  # the original design tokens (assets/loc/styles.css :root)
    '--blue': '#1766FF', '--blue-deep': '#0A47C2', '--blue-tint': '#EAF1FF', '--blue-mist': '#F5F8FF',
    '--ink': '#000000', '--ink-soft': 'rgba(0,0,0,.66)', '--ink-faint': 'rgba(0,0,0,.1)', '--paper': '#FFFFFF',
    # assets/compare.css tokens
    '--cmp-blue': '#2563eb', '--cmp-ink': '#0f172a', '--cmp-mute': '#475569', '--cmp-green': '#15803d',
    '--cmp-green-bg': '#ecfdf3', '--cmp-green-line': '#86efac', '--cmp-red': '#b91c1c', '--cmp-red-bg': '#fef2f2', '--cmp-red-line': '#fca5a5',
    '--on-dark-soft': 'rgba(255,255,255,.66)', '--on-dark-line': 'rgba(255,255,255,.14)',
}
NAMED = {'white': '#FFFFFF', 'black': '#000000', '#fff': '#FFFFFF', '#000': '#000000'}

COLOR_RE = re.compile(r'var\(--[a-z0-9-]+\)|#[0-9a-fA-F]{3,8}\b|rgba?\([^)]*\)|\b(?:white|black)\b')

def parse(c):
    """-> (r,g,b,a) 0..1 or None"""
    c = c.strip()
    if c.startswith('var('):
        name = c[4:-1].strip()
        return parse(VARS[name]) if name in VARS else None
    c = NAMED.get(c.lower(), c)
    if c.startswith('#'):
        h = c[1:]
        if len(h) in (3, 4): h = ''.join(ch * 2 for ch in h)
        if len(h) not in (6, 8): return None
        a = int(h[6:8], 16) / 255 if len(h) == 8 else 1
        return (int(h[0:2], 16) / 255, int(h[2:4], 16) / 255, int(h[4:6], 16) / 255, a)
    m = re.match(r'rgba?\(([^)]*)\)', c)
    if m:
        parts = [p.strip() for p in re.split(r'[,\s/]+', m.group(1)) if p.strip()]
        try:
            rgb = [float(p.rstrip('%')) * (2.55 if p.endswith('%') else 1) / 255 for p in parts[:3]]
            a = float(parts[3].rstrip('%')) / (100 if parts[3].endswith('%') else 1) if len(parts) > 3 else 1
            return (*rgb, a)
        except ValueError:
            return None
    return None

def lum(r, g, b):
    f = lambda v: v / 12.92 if v <= 0.03928 else ((v + 0.055) / 1.055) ** 2.4
    return 0.2126 * f(r) + 0.7152 * f(g) + 0.0722 * f(b)

def contrast(c1, c2):
    l1, l2 = lum(*c1[:3]), lum(*c2[:3])
    return (max(l1, l2) + 0.05) / (min(l1, l2) + 0.05)

def hexc(r, g, b):
    return '#%02X%02X%02X' % tuple(round(max(0, min(1, v)) * 255) for v in (r, g, b))

def sat(r, g, b):
    return colorsys.rgb_to_hls(r, g, b)[2]

CARD_RGB = parse(CARD)

def map_bg(tok, selector):
    p = parse(tok)
    if not p: return tok
    r, g, b, a = p
    L = lum(r, g, b)
    if a == 0: return tok
    if a < 1:
        if L > 0.8:  return 'rgba(18,30,66,%s)' % round(min(1, a + 0.06), 2)     # translucent white -> translucent card
        return tok                                                                  # dark overlays / blue tints stay
    if re.search(r'(^|[\s,])(html|body)\b', selector) and L > 0.8:
        return PAGE
    if tok.startswith('var(--blue-mist)') or (0.80 < L and sat(r, g, b) > 0.3 and L < 0.97 and tok.lower() not in ('#fff', '#ffffff')):
        return ALT if tok != 'var(--blue-tint)' else ELEV
    if tok == 'var(--blue-tint)': return ELEV
    if L > 0.93: return CARD if tok.lower() not in ('#f8fafc', '#f9fafb', '#fafafa') else ALT
    if L > 0.70: return ELEV
    if L < 0.012 and sat(r, g, b) < 0.5: return DEEP                                # ink / near-black panels
    return tok

def map_text(tok):
    p = parse(tok)
    if not p: return tok
    r, g, b, a = p
    L = lum(r, g, b)
    if a < 1 and L < 0.05:                     # translucent black text (ink-soft, faint)
        return TEXT2 if a >= 0.55 else MUTED
    if a < 1: return tok
    s = sat(r, g, b)
    if s < 0.25:                               # greys
        if L < 0.02: return TEXT
        if L < 0.10: return TEXT2
        if L < 0.45: return MUTED
        return tok
    # saturated colours: lighten (keep hue) until readable on the card colour
    if contrast(p, CARD_RGB) >= 4.6: return tok
    h, l, s2 = colorsys.rgb_to_hls(r, g, b)
    while l < 0.95:
        l += 0.02
        rr, gg, bb = colorsys.hls_to_rgb(h, l, s2)
        if contrast((rr, gg, bb, 1), CARD_RGB) >= 4.6:
            return hexc(rr, gg, bb)
    return TEXT

def map_border(tok):
    p = parse(tok)
    if not p: return tok
    r, g, b, a = p
    L = lum(r, g, b)
    if L < 0.02 and a >= 0.5: return BORDER_STRONG
    if L < 0.05: return BORDER
    if L > 0.75 and a >= 0.5: return BORDER
    return tok

def sub_colors(value, fn):
    return COLOR_RE.sub(lambda m: fn(m.group(0)), value)

BG_PROPS = {'background', 'background-color', 'background-image'}
TEXT_PROPS = {'color', 'fill', 'stroke', 'caret-color', 'text-decoration-color', '-webkit-text-fill-color'}
BORDER_PROPS = {'border', 'border-color', 'border-top', 'border-right', 'border-bottom', 'border-left',
                'border-top-color', 'border-right-color', 'border-bottom-color', 'border-left-color',
                'border-block', 'border-inline', 'border-block-start', 'border-block-end', 'outline', 'outline-color',
                'column-rule', 'border-block-color', 'border-inline-color'}
PROPS = BG_PROPS | TEXT_PROPS | BORDER_PROPS

def transform_decl(prop, value, selector):
    if prop in BG_PROPS:
        if 'url(' in value and 'gradient' not in value: return value
        return sub_colors(value, lambda t: map_bg(t, selector))
    if prop in TEXT_PROPS: return sub_colors(value, map_text)
    return sub_colors(value, map_border)

# ---- tiny CSS parser (comments, strings, nested @media/@supports) --------------------------
def strip_comments(css):
    return re.sub(r'/\*.*?\*/', '', css, flags=re.S)

def split_blocks(css):
    """yield (prelude, body) for top-level blocks"""
    i, n = 0, len(css)
    while i < n:
        j = css.find('{', i)
        if j < 0: break
        prelude = css[i:j].strip()
        depth, k, q = 1, j + 1, None
        while k < n and depth:
            ch = css[k]
            if q:
                if ch == '\\': k += 1
                elif ch == q: q = None
            elif ch in '"\'': q = ch
            elif ch == '{': depth += 1
            elif ch == '}': depth -= 1
            k += 1
        body = css[j + 1:k - 1]
        # statements like @import before a block
        if ';' in prelude and not prelude.startswith('@media'):
            prelude = prelude.split(';')[-1].strip()
        yield prelude, body
        i = k

def split_decls(body):
    out, cur, q, depth = [], '', None, 0
    for ch in body:
        if q:
            cur += ch
            if ch == q: q = None
            continue
        if ch in '"\'': q = ch
        elif ch == '(': depth += 1
        elif ch == ')': depth -= 1
        if ch == ';' and depth == 0:
            out.append(cur); cur = ''
        else:
            cur += ch
    if cur.strip(): out.append(cur)
    return out

def scope_selector(sel):
    sel = sel.strip()
    if not sel: return None
    if sel.startswith(':root'): return SCOPE + sel[5:]
    if re.match(r'html\b', sel): return SCOPE + sel[4:]
    return SCOPE + ' ' + sel

def process(css, indent=''):
    out = []
    for prelude, body in split_blocks(css):
        if prelude.startswith('@media') or prelude.startswith('@supports'):
            inner = process(body, indent + '  ')
            if inner: out.append(f'{indent}{prelude}{{\n' + inner + f'\n{indent}}}')
            continue
        if prelude.startswith('@'): continue          # keyframes, font-face, page...
        sels = [s for s in (scope_selector(x) for x in prelude.split(',')) if s]
        if not sels: continue
        # A rule that paints its own saturated, mid/light background (e.g. a green WhatsApp
        # button) keeps its original text colour: that pair was designed to be read together.
        keep_text = False
        for d in split_decls(body):
            if ':' in d and d.split(':', 1)[0].strip().lower() in ('background', 'background-color'):
                m = COLOR_RE.search(d.split(':', 1)[1])
                if m:
                    p = parse(m.group(0))
                    if p and p[3] >= 1 and sat(*p[:3]) > 0.3 and 0.12 < lum(*p[:3]) < 0.8:
                        keep_text = True
        decls = []
        for d in split_decls(body):
            if ':' not in d: continue
            prop, val = d.split(':', 1)
            prop = prop.strip().lower()
            if prop.startswith('--') or prop not in PROPS: continue
            val = val.strip()
            if keep_text and prop in TEXT_PROPS:
                decls.append(f'{prop}:{val}')
            else:
                decls.append(f'{prop}:{transform_decl(prop, val, prelude)}')
        if decls:
            out.append(indent + ','.join(sels) + '{' + ';'.join(decls) + '}')
    return '\n'.join(out)

def main():
    os.makedirs(OUT_DIR, exist_ok=True)
    for name, sources in BUNDLES.items():
        parts = ['/* GENERATED by inc/newyear/build-dark-css.py from the original stylesheets - do not edit by hand.\n'
                 '   Dark (midnight) transform, active only under html[data-newyear-theme="dark"]. */']
        for rel in sources:
            with open(os.path.join(ROOT, rel), encoding='utf-8') as f:
                css = strip_comments(f.read())
            parts.append(f'/* ---- {rel} ---- */\n' + process(css))
        out = os.path.join(OUT_DIR, name + '.css')
        with open(out, 'w', encoding='utf-8', newline='\n') as f:
            f.write('\n'.join(parts) + '\n')
        print('wrote', out, os.path.getsize(out), 'bytes')

if __name__ == '__main__':
    main()
