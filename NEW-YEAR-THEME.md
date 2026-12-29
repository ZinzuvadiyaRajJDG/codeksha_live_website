# New Year 2027 theme

Temporary theme for every public page. It replaced the Christmas theme (which is still in git history).
Page content, forms, links and SEO tags are unchanged; everything decorative is added on top.

## Control it: `inc/newyear/config.php`

| Setting | What it does |
|---|---|
| `enabled` | `false` = original site, at once, on every page |
| `starts_at` / `expires_at` | The theme only shows between these. Now 29 Dec 2026 to 11 Jan 2027, 12:00 AM IST (last full day: 10 Jan) |
| `midnight_at` | When the countdown ends and the greeting takes over |
| `entrance` | Opening animation, once per browser session, with a Skip button |
| `countdown` | Homepage flip clock and the small countdown on every page |
| `fireworks`, `confetti`, `interactive` | Effects, and hover/click/tap reactions |
| `live_3d` | Real-time 3D 2027 numbers on desktop (`false` = pre-rendered image) |
| `particles` | Particle count for `desktop` and `mobile`; slow devices get about half |
| `speed` | 1 = normal, 0.5 = half speed, 1.5 = faster |
| `exclude_paths` | Pages that always keep the original light design |

On expiry the server stops printing the theme, and tabs already open remove it themselves.

## Preview links (affect only that page view)

- `/?newyear=intro` replay the entrance
- `/?newyear=midnight` countdown ends in 10 seconds, then the celebration
- `/?newyear=after` how it looks after midnight
- `/?newyear=on` theme on, ignoring dates
- `/?newyear=off` original design

## Hidden surprises

Type 2027 on the keyboard, pop every balloon on screen, click the clock, click the JS cube.

## Accessibility and performance

- The pause button beside the countdown stops all motion and remembers the choice. On phones it appears after scrolling.
- `prefers-reduced-motion` visitors get still images: no entrance, particles or live 3D.
- Drawing stops when nothing is moving, when the tab is hidden, and when 2027 is off screen.
- Three.js (about 130 KB) loads from jsDelivr on capable desktops only. If blocked, the image stays.

## Files

- `inc/newyear/newyear.php` controller: `ck_ny_head()` and `ck_ny_stage()`
- `inc/newyear/build-dark-css.py` regenerates `assets/newyear/dark/*.css` from the site's own stylesheets. Run it after changing those: `python -I inc/newyear/build-dark-css.py`
- `assets/newyear/newyear.css`, `newyear.js`, `newyear-3d.js`, `img/`

## Remove it completely

1. Delete the `ck_ny_head(...)` line (and its `require_once`) in `inc/partials/head.php`, `index.php` and `inc/loc-page.php`, and the `ck_ny_stage()` line in `index.php`.
2. Delete `inc/newyear/`, `assets/newyear/` and this file.
