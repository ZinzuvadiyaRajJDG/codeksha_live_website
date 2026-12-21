# Christmas theme (temporary, 15 days) — v2 "winter night"

A seasonal skin over the whole public site. While it is on, the site turns into a dark
midnight-blue winter scene: three-layer snowfall, interactive 3D ornaments and bells,
a garland on the sticky header, organic snow on selected panels, Santa, trees and gifts.
It is a **layer on top of the original design**: no page content, URL, title, meta tag,
schema, heading, form, link or tracking script was changed, and the original light
stylesheets are untouched.

| | |
|---|---|
| Live from | **15 Dec 2026, 18:12 IST** |
| Switches itself off | **30 Dec 2026, 18:12 IST** (15 days, unchanged in v2) |
| Settings | `inc/christmas/config.php` |

## Turn it off now (manual OFF switch)

Open `inc/christmas/config.php` and change one line:

```php
'enabled' => false,
```

Save. Every page immediately renders exactly as the original light site. Nothing
Christmas is printed: no CSS, no JS, no snowfall, no decorations, no event listeners.
Set it back to `true` to switch it on again (it still respects the dates).

Other switches in the same file (all only affect the theme while it is on):

| Setting | Effect |
|---|---|
| `'appearance' => 'dark'` | dark winter night (default). `'light'` = the first, light Christmas skin |
| `'snowfall' => false` | no snow |
| `'decorations' => false` | no Santa/trees/gifts/ornaments/bells (colours stay) |
| `'interactive_ornaments' => false` | ornaments and bells become plain images (no buttons) |
| `'animations' => false` | everything static |
| `'snowflakes'` | snow particles on screen: desktop / mobile |
| `'exclude_paths'` | pages that always keep the original light design. Currently `/walk-in-enquiry/` and `/college-internship-enquiry/` |

Visitors can also pause snowfall and decorative motion with the round snowflake button
(bottom left); the choice is remembered in their browser. Anyone with *reduced motion*
turned on in their system gets static decorations automatically.

## How it switches off by itself

`ck_xmas_active()` in `inc/christmas/christmas.php` is the single check. It returns
true only when `enabled` is true **and** the current time is between `activated_at` and
`expires_at` (ISO timestamps with an explicit +05:30 offset, so server timezone does
not matter). After `expires_at`:

- the server stops printing the theme's `<link>`/`<script>` (PHP check);
- a page cached in a browser before expiry switches itself back: the boot script
  compares `Date.now()` with the expiry before it adds the theme class;
- a tab that stays **open** across the expiry time removes the theme by itself
  (checked every minute and whenever the tab becomes visible): snowfall loop stopped,
  listeners removed, decorations and the theme stylesheets removed.

No file needs editing on expiry day. To run it again next year, change the two dates.

**Preview helper:** add `?xmas=off` to any URL to see the original design, or
`?xmas=on` to see the theme outside its dates. Only that one request changes.
Disable with `'allow_preview_param' => false`.

**Testing expiry without touching the real dates:**
`php -r 'require "inc/christmas/christmas.php"; var_dump(ck_xmas_active(strtotime("2026-12-30T18:12:00+05:30")));'`
In a browser tab: `CK_XMAS.expires = Date.now() - 1; document.dispatchEvent(new Event("visibilitychange"))`.

## How it is built

```
inc/christmas/config.php          settings (one place)
inc/christmas/christmas.php       controller: ck_xmas_active(), ck_xmas_head()
inc/christmas/build-dark-css.py   generator for assets/christmas/dark/*.css
assets/christmas/dark/*.css       GENERATED dark version of the original stylesheets
assets/christmas/christmas.css    festive layer: decorations, ornaments, bells, snow caps
assets/christmas/christmas-dark.css  dark palette + hand-tuned dark overrides
assets/christmas/christmas.js     decorations, canvas snowfall, interactions, expiry teardown
assets/christmas/svg/*.svg        29 original SVG illustrations
```

Everything is scoped: `html.ck-xmas` (theme on) and `html[data-christmas-theme="dark"]`
(dark appearance). Both are added only by the theme's boot script.

**Why a generator for the dark mode:** the original CSS uses its `--paper`/`--ink`
variables both as text and as background colours, so the site can't be darkened by
swapping variables. `build-dark-css.py` reads the original stylesheets (read only) and
re-emits every colour rule under `html[data-christmas-theme="dark"]` with the midnight
palette, keeping the original cascade order. It lightens text until it reaches at
least 4.6:1 contrast. **If you edit `style.css`, `assets/theme.css`, `assets/home2.css`,
`assets/loc/styles.css` or `assets/blog-extras.css` during the season, re-run:**

```
python -I inc/christmas/build-dark-css.py
```

The theme is loaded by **one hook line** in the `<head>` of the three page templates:

| File | Line |
|---|---|
| `inc/partials/head.php` | `require_once …/christmas/christmas.php; ck_xmas_head(['loc', 'home2', 'inner']);` (inner pages, courses, blog) |
| `index.php` | `… ck_xmas_head(['loc', 'home2']);` (homepage has its own `<head>`) |
| `inc/loc-page.php` | `… ck_xmas_head(['loc']);` (location pages) |

When the theme is off or expired, `ck_xmas_head()` prints nothing, so the hooks can
stay in place safely.

Accessibility and performance: decorative images are `aria-hidden` with empty `alt`.
Ornaments and bells are real `<button>`s with labels, a 44px minimum target and a
visible focus ring. They react to mouse, touch, Enter and Space, and they only
animate: no links, popups or sound. Rapid clicks are throttled and particle bursts are
capped. Snow is one `<canvas>` with one animation loop (130 particles on desktop, 55 on
phones, three depth layers) that pauses when the tab is hidden. Decorations off screen
stop animating. All animation uses `transform`/`opacity`.

## Remove it permanently (after the season)

The OFF switch is enough. If you also want the code gone:

1. Delete the hook lines (each one mentions `ck_xmas_head`):
   - `inc/partials/head.php`: the 2-line block starting `<?php /* Seasonal Christmas theme`
   - `index.php`: the line `<?php require_once __DIR__ . '/inc/christmas/christmas.php'; ck_xmas_head(…`
   - `inc/loc-page.php`: the line `<?php require_once __DIR__ . '/christmas/christmas.php'; ck_xmas_head(…`
2. Delete the folders `inc/christmas/` and `assets/christmas/`.
3. Delete this file.

Check with `grep -rn "ck_xmas\|christmas" --include=*.php .`; it should return nothing.
Do step 1 before or together with step 2: a hook pointing at a deleted folder breaks the page.
