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

## Run 5 - 2026-12-28 (branch claude/sweet-cray-9be99s, commit 620feb3, pushed, not merged)
| File | Change | QA |
|---|---|---|
| blog/is-digital-marketing-a-good-career.php (new) | Career-guidance post (pros, catches, fit table, roles, AI search note, 2-week test, FAQ). Uses only verified course facts. Proposed publish 2026-12-31 | php -l OK; local render 200 at 1366px and 390px; 3/3 JSON-LD valid; 1 H1; no horizontal overflow; sitemap lists it |
| blog/frontend-vs-backend-development-which-to-learn-first.php (new) | Comparison / course-selection post (table, 4-question test, 2-week trial, FAQ). Proposed publish 2027-01-03 | same checks |
| Images/blog/live/*.webp (2 new) | Original featured images (campaign-report chart; split browser vs server) | visually checked |
| blog.php | 2 new cards | 200 |
| course/{digital-marketing-seo,frontend-development,backend-development,full-stack-web-development}.php | One contextual "keep reading" link each to the new posts | 200, links resolve |

Deployment safety: `deploy-hook.php` returns "Ignored: not the main branch" for any ref other than `refs/heads/main`, so this push does not deploy.
Not done: GSC/GA4 weekly comparison (sheet feed stale, dashboard MCP not attached), T-004 re-verification, T-001 impression trend. QA limits: external CDN fonts/icons are blocked in the sandbox.

### Run 5, second pass (2026-12-28)
| File | Change | QA |
|---|---|---|
| blog/n8n-vs-zapier.php | Title and meta description rewritten (pricing, features, self-hosting) for a page already near the top of page 1 with no clicks (T-011) | php -l, local render 200, JSON-LD valid |
| course/digital-marketing-seo.php | Meta, OG and Twitter description now mention the live small-budget campaign and results report (verified in the course JSON-LD) (T-012) | php -l, render 200, JSON-LD valid |
| 4 older blog posts | One contextual link each to the two new posts (T-013) | render 200, links resolve, no overflow at 390px |
