# Task tracker

Statuses: Backlog · In Progress · Ready for My Review · Blocked · Needs Approval · Done (owner-verified live)

## T1 — Investigate zero organic visibility
- **Category:** Technical SEO / off-page · **Priority:** Critical · **Status:** Ready for My Review (investigated 2026-12-21 in Search Console, read-only)
- **Evidence (Ahrefs, 2026-12-10):** 0 organic keywords, 0 traffic; DR 0.2 despite 803 live referring domains / 842 backlinks.
- **Evidence (Google Search Console, property `codeksha.com`, 2026-12-21) [V]:**
  - Search results show **110 web-search clicks** in the reporting period, so the site is indexed and gets organic visits. Ahrefs' "0 traffic" was misleading (the site was rebuilt and the Ahrefs index is stale).
  - Page indexing: **180 indexed, 657 not indexed** (report last updated 12/18/26).
  - **Manual actions: none. Security issues: none.** No penalty, so a disavow is not indicated.
  - Not-indexed reasons: Not found (404) 199; **Crawled – currently not indexed 396** (rising fast); Excluded by noindex 8; Page with redirect 4; Duplicate, Google chose a different canonical 11; Discovered – currently not indexed 37; Alternate page with proper canonical 1; Redirect error 1; Server error 0.
  - Sample not-indexed URLs are legacy WordPress paths (`/portfolio/...`, `/portfolio_category/...`) and a few old location pages (for example `/digital-marketing-course-jasdan/`, crawled Nov 4 2026).
- **Root cause:** Not a penalty and not an index block. The 657 not-indexed URLs are mostly remnants of the old WordPress site (404s and thin legacy pages). The 803 referring domains with DR 0.2 are an Ahrefs-side artefact plus low-quality links; Google reports no action against them.
- **Remaining actions (owner, in Search Console; account changes, so not done by me):**
  1. Review the "Crawled – currently not indexed" list. Where a URL has no purpose, make sure it returns 404/410 (or 301 to the closest live page) and use the Removals tool for the junk paths.
  2. Use "Validate fix" on the 404 group once redirects are in place.
  3. Check that the new money pages (courses, location pages, blog posts) are all in the indexed group; request indexing for any that are not.
  4. A disavow file is **not** recommended at this point.
- **Acceptance:** Index coverage and manual-action status known; root cause documented. ✔ Done. Action plan above awaits owner decision.

## T2 — Retarget the DM course page to "digital marketing course in Rajkot"
- **Category:** On-page SEO · **Priority:** High · **Status:** Ready for My Review
- **Evidence:** 200 + 200 + 80/mo; shreeacademy #2, rwskill #4, TOPS #9 with exact-match pages.
- **Affected:** `course/digital-marketing-seo.php`
- **Change:** `<title>`, og:title and twitter:title → "Digital Marketing Course in Rajkot (SEO + Paid Ads, 4 Months) | Codeksha"; H1 → "Digital Marketing Course in Rajkot (SEO + Paid Ads)"; lede now names "Digital Marketing Pro" as the program. Schema, FAQs and lead-form labels unchanged.
- **Acceptance:** Exact phrase in title and H1; page renders; JSON-LD valid. ✔ tested locally.

## T3 — Interview-prep internal links from course pages
- **Category:** Internal linking · **Priority:** High · **Status:** Ready for My Review
- **Evidence:** No course page linked to the JS or React interview posts (only `course/mongodb.php` linked to the MongoDB one).
- **Affected:** `course/frontend-development.php`, `backend-development.php`, `full-stack-web-development.php`, `javascript.php`
- **Change:** One "Interview prep" related-read line per page, linking to the CSS, JS, Laravel and MongoDB interview posts as relevant.
- **Acceptance:** Links resolve (200) locally. ✔

## T4 — Blog: CSS interview questions
- **Category:** Content · **Priority:** High · **Status:** Ready for My Review (proposed publish 2026-12-15)
- **Evidence:** 12k/mo, KD 1; TOPS page +333 visits in 30 days.
- **Affected:** new `blog/css-interview-questions.php`, `Images/blog/live/css-interview-questions.webp`, card in `blog.php`

## T5 — Blog: Laravel interview questions
- **Category:** Content · **Priority:** High · **Status:** Ready for My Review (proposed publish 2026-12-18)
- **Evidence:** 7.8k/mo, KD 0; Laravel is a framework-track option in the Backend and Full Stack courses.
- **Affected:** new `blog/laravel-interview-questions.php`, image, card in `blog.php`

## T5b — Fix missing "Expand all" buttons on React and JS interview posts
- **Category:** UX bug · **Priority:** Low · **Status:** Ready for My Review
- **Problem:** The React post's text tells readers to "Use Expand all", and both pages have the JS handler, but neither had the button.
- **Change:** Added the same button row the MongoDB post uses. Tested: expands all questions.

## T-004 — GA4 key events and GTM tags
- **Status: Done 2026-12-21 (generate_lead).** GTM container GTM-P83GZKCT: the published version 3 has tag "GA4 - Conversion events" (GA4 Event, `{{Event}}`, parameters form_type, lead_course, link_url) on Custom Event trigger `^(generate_lead|phone_click|whatsapp_click|email_click)$`, plus the "GA4 - Google tag". On the live site the dataLayer gets `phone_click` on a tel click. GA4 property 553098117 (stream measurement ID G-Y99NFH1509) already receives `generate_lead`, `phone_click`, `whatsapp_click`, `form_start`. `generate_lead` is now marked as a key event.
- `phone_click` and `whatsapp_click` were left as normal events on purpose (the sheet says keep them as micro-conversions, not primary leads). Mark them later if the owner wants them counted.
- The consent banner: GTM and events.js do not load when a visitor rejects cookies, so key events only count visitors who accept.

## T-006 — Blog: Web development projects for beginners
- **Status:** Ready for My Review (proposed publish 2026-12-30)
- **Affected:** new `blog/web-development-projects-for-beginners.php` (16 projects in four levels, how to show work, mistakes, FAQ), image, card in `blog.php`. Not an interview or roadmap post. QA: php -l, 200, JSON-LD valid, links resolve.

## Note on T7, T8, T10 hold
The sheet (T-005) says the interview-post backlog is on hold until the content mix is balanced. The four interview posts above were written before that was seen. They are uncommitted, so the owner can leave them out of the next commit or publish them later; T-003 (career) and T-006 (projects) are the balancing posts.

## T9 — React claim vs Frontend course syllabus
- **Category:** Content accuracy · **Priority:** Medium · **Status:** Needs Approval
- **Problem:** `blog/react-js-interview-questions.php` says the Frontend Development course "covers HTML, CSS, JavaScript and React" and that Full Stack "adds Node.js and databases". No course page mentions React (`course/frontend-development.php` lists HTML/CSS/Bootstrap, JS/GitHub, CMS).
- **Decision needed:** Is React taught? If yes, add it to the course page; if no, edit the blog CTA.

## T6 — Blog: HTML interview questions (run 2)
- **Category:** Content · **Priority:** High · **Status:** Ready for My Review (proposed publish 2026-12-22)
- **Evidence:** 15k/mo, KD 2 (Ahrefs, run 1). Complements the CSS post; same lead form and CTA to the Frontend course.
- **Affected:** new `blog/html-interview-questions.php`, image, card in `blog.php`, interview-prep line in `course/frontend-development.php`
- **QA:** PHP lint OK, page renders 200 locally, JSON-LD parses, 47 questions, internal links resolve.

## T7 — Blog: Node.js interview questions
- **Category:** Content · **Priority:** High · **Status:** Ready for My Review (proposed publish 2026-12-25)
- **Evidence:** 14k/mo, KD 8. Node.js is a framework-track option in Backend and Full Stack.
- **Affected:** new `blog/node-js-interview-questions.php` (49 Q&A), `Images/blog/live/node-js-interview-questions.webp`, card in `blog.php`.
- **QA:** php -l, 200 locally, BlogPosting + FAQPage + BreadcrumbList parse, all internal links and images resolve, no PHP warnings.

## T8 — Blogs: SEO and Digital marketing interview questions
- **Category:** Content · **Priority:** Medium · **Status:** Ready for My Review (proposed 2026-12-26 and 2026-12-27)
- **Evidence:** 2k + 1.2k/mo, KD 0–1; supports the SEO, Advanced SEO and Digital Marketing Pro courses.
- **Affected:** new `blog/seo-interview-questions.php` (56 Q&A, Digital Marketing category), `blog/digital-marketing-interview-questions.php` (52 Q&A), two featured images, two cards in `blog.php`. The two posts link to each other and to the salary and importance posts.
- **QA:** same as T7.

## T10 — Blog: WordPress interview questions
- **Category:** Content · **Priority:** Low · **Status:** Ready for My Review (proposed 2026-12-28)
- **Evidence:** 1.3k/mo, KD 0; supports the WordPress Development course.
- **Affected:** new `blog/wordpress-interview-questions.php` (47 Q&A, PHP code samples), image, card in `blog.php`.
- **QA:** same as T7.

## T12 — Competitor page UX audit
- **Status:** Ready for My Review (done 2026-12-21 in the built-in browser). Findings are in `competitor-findings.md` under "Live UX audit".

## T13 — Network access for live audits
- **Status:** Done (not needed any more). The built-in browser can open competitor pages and Search Console.

## T-001 (sheet) — Suspected spam URLs
- **Status: Done 2026-12-21.** Search Console shows no Manual actions and no Security issues. Temporary removal requests (about six months, cancelable) were submitted for all 11 URLs listed in the sheet, one per URL ("Remove this URL only"). All show "Processing request". The full URL of the truncated first entry was `https://codeksha.com/stake-odds-format-decimal-fractional-american/`.
- Still open for the owner: a server-level 410 rule and removing any leftover WordPress admin/users/plugins from the host (old `/?p=` and `?action=lostpassword` URLs still get hits).
- Repo has no such files or routes, so the spam is outside this codebase (old WordPress remnants or server-level). Owner action. I did not push an .htaccess 410 rule because Apache is not available here to test it.
- 2026-12-21: Search Console shows no Manual actions and no Security issues. The legacy URLs are in the 404 / crawled-not-indexed groups (see T1). Removal requests are an account action and are left to the owner.

## Backlog (validated, not started)
T7, T8, T10, T12 and T13 were completed on 2026-12-21 (see above). Still open: T9, T11 (owner decisions), T16 (GA4 admin).
| ID | Task | Priority | Evidence |
|---|---|---|---|
| T11 | Placement / career-support page | Needs Approval | TOPS job-fest/hire pages growing; requires verified Codeksha placement facts — do not invent |

## Run 3 additions (2026-12-21)
| ID | Task | Status |
|---|---|---|
| T14 | Link the orphaned internship page (footer, FAQ) and retarget its title | Ready for My Review |
| T15 | Blog: Career after BCA | Ready for My Review (proposed 2026-12-24) |
| T16 | GA4: mark generate_lead, phone_click, whatsapp_click as key events and verify the GTM tags | Owner action |

## Run 5 additions (2026-12-28) - see the Google Sheet SEO_Task_Tracker for detail
| ID | Task | Status |
|---|---|---|
| T-007 | Blog: Is digital marketing a good career | Ready for My Review |
| T-008 | Blog: Frontend vs backend, which to learn first | Ready for My Review |
| T-009 | GSC_Weekly / GA4_Weekly Apps Script not refreshing since 2026-12-14 | Blocked (owner) |
| T-010 | Attach the SEO Dashboard MCP connector / confirm Codeksha in RankX | Blocked (owner) |
T-002, T-003 and T-006 verified live on 2026-12-28 (Completed).
| T-011 | n8n vs Zapier title/meta rewrite | Ready for My Review |
| T-012 | Digital marketing course meta description: live campaign capstone | Ready for My Review |
| T-013 | Contextual links from older posts to the two new posts | Ready for My Review |
| T-014 | Full stack roadmap meta description targets "how to become a web developer" | Ready for My Review |
