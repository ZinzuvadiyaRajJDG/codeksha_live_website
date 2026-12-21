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

## Run 3 - 2026-12-21
- New blog `blog/career-after-bca-it-paths-and-skills.php` (Career category, 5-path comparison table, FAQ schema) plus a custom featured image and a card in `blog.php`. Proposed publish 2026-12-24.
- `college-internship-enquiry.php` was linked from nowhere (sitemap only). Added a footer link (all pages), retargeted title/OG/description to "Internship in Rajkot for BCA, MCA & IT Students", and linked it from the internship FAQ on `it-training-rajkot.php`.
- QA: php -l on all changed files, local render 200, JSON-LD parses, no horizontal overflow at 390px, no page errors, sitemap auto-includes the new URLs, all internal links resolve. External CDNs are blocked in the sandbox, so fonts/icons were not visually checked.
- Live checks: spam URLs return 404; events.js is served live (GTM-P83GZKCT). GA4 still shows 0 key events, so the remaining step is GA4/GTM admin (owner).
