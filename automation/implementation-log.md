# Implementation log

## 2026-12-11 — run 1 (nothing committed or pushed)
| File | Change | QA |
|---|---|---|
| course/digital-marketing-seo.php | Title/OG/Twitter/H1 retargeted to "Digital Marketing Course in Rajkot"; lede names the Digital Marketing Pro program | 200, JSON-LD valid, desktop and mobile OK |
| course/frontend-development.php, backend-development.php, full-stack-web-development.php, javascript.php | Added an "Interview prep" related-read link line | links 200 |
| blog/css-interview-questions.php (new) | 45 Q&A, FAQ + BlogPosting + Breadcrumb schema, lead form, CTAs | php -l OK, 200, 3/3 JSON-LD valid, no h-overflow at 390px, Expand all works |
| blog/laravel-interview-questions.php (new) | 41 Q&A, same structure | same as above |
| Images/blog/live/{css,laravel}-interview-questions.webp (new) | Featured images | visually checked |
| blog.php | Two new cards at top of grid | 200 |
| blog/react-js-interview-questions.php, blog/javascript-interview-questions.php | Added the missing Expand all / Collapse all buttons | tested: 41/41 open after click |
| automation/* (new) | Tracker files + .htaccess deny | — |

QA method: PHP built-in server with a router that mimics the course/blog rewrites; Playwright Chromium at 1366px and 390px; console errors; JSON-LD parse; internal link status (62 links, the only "failures" were location pages that rely on .htaccess, which the test router does not copy). `inc/config.php` is absent locally, so the sample config was copied in temporarily for QA, then deleted.

## Run 2 — 2026-12-14
- Added `blog/html-interview-questions.php` (47 Q&As), featured image, blog card, link from Frontend course page. QA: php -l, local render 200, JSON-LD valid.
- Not done: competitor re-check (network blocked in run 1; not retried), GA4 (unavailable), T-001 needs owner.
