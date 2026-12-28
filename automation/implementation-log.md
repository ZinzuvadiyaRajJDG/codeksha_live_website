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

## 2026-12-21 — backlog sweep (second pass, nothing committed or pushed)
Done in the Claude desktop session from the automation tracker, using the built-in browser signed in to the owner's Google account (read-only).
| Task | Result |
|---|---|
| T1 | Search Console checked (indexing, manual actions, security). Site is indexed with 110 clicks; no manual action; 657 legacy URLs not indexed. See T1 for the action list. No account changes made. |
| T12 | Live UX audit of TOPS, RW Skill and Shree Academy Rajkot digital-marketing pages. See `competitor-findings.md`. |
| T7 | `blog/node-js-interview-questions.php` (49 Q&A) + image + card |
| T8 | `blog/seo-interview-questions.php` (56 Q&A) and `blog/digital-marketing-interview-questions.php` (52 Q&A) + images + cards |
| T10 | `blog/wordpress-interview-questions.php` (47 Q&A) + image + card |
| Not done | T9 (needs owner decision on React), T11 (needs verified placement facts), T16 (GA4 admin change needs owner approval), disavow (not warranted per GSC) |

QA: php -l on all four posts and `blog.php`; each post returns 200 locally; one H1; BlogPosting, FAQPage and BreadcrumbList JSON-LD parse; every internal link and image resolves; no PHP warnings; sitemap auto-includes the new URLs; WordPress post rendered in the browser with no horizontal overflow. The posts were generated from one template script so they match `html-interview-questions.php` exactly (same CSS classes, expand/collapse, TOC scroll-spy, lead form, CTA).

## 2026-12-21 — owner follow-ups done in the browser (nothing committed or pushed)
| Task | Result |
|---|---|
| T-004 | GTM tag, trigger and published version checked; live dataLayer test; GA4 receives generate_lead, phone_click, whatsapp_click. `generate_lead` marked as a key event in GA4 property 553098117. |
| T-001 | Manual actions and Security issues clean. Temporary removals submitted for all 11 spam URLs (Search Console, Removals). |
| T-006 | `blog/web-development-projects-for-beginners.php` + image + card. |

## Run 5 - 2026-12-28 (cycle 2026-12-28..2027-01-03)
- Environment limits this run: no Google Sheets tool and docs.google.com is blocked by the agent proxy (403), no Ahrefs tool. Spreadsheet writeback, GSC/GA4 tab reading and Ahrefs research could not be done. Nothing was invented.
- Access checks: codeksha.com, Shree Academy, TOPS and RW Skill returned 200. ittrainingrajkot.com returned 406 to the default curl user agent and 200 with a browser user agent.
- Live checks: all blog posts from runs 1-4 and the /compare/ pages are live (200). The spam URL still returns 404. Sitemap, robots.txt and llms.txt return 200.
- Repo: every Claude and feature branch is already merged into main (0 commits ahead). No new blog or site change this run, because no topic could be validated and the interview category is over-represented.
- Static check of all blog files: one canonical and one H1 each. Two titles are over 65 characters (digital marketing interview post 69, web development projects post 72); low priority.
