# Task tracker

Statuses: Backlog · In Progress · Ready for My Review · Blocked · Needs Approval · Done (owner-verified live)

## T1 — Investigate zero organic visibility
- **Category:** Technical SEO / off-page · **Priority:** Critical · **Status:** Blocked (needs GSC access)
- **Evidence:** Ahrefs (IN and global, 2026-12-10): 0 organic keywords, 0 traffic; DR 0.2 despite 803 live referring domains / 842 backlinks. Ahrefs GSC integration for project 10358329 returns no data.
- **Affected:** whole domain
- **Problem:** Either the site is not indexed or ranking (recent rebuild, crawl or index issue), or the link profile is mostly low-quality or spam, which would explain a very high referring-domain count with near-zero DR.
- **Solution:** (1) Connect GSC to Ahrefs, or give access, and check the Pages/Indexing report, Manual Actions and Security Issues. (2) Run `site:codeksha.com` in Google. (3) Export referring domains from Ahrefs and review anchor text and spam patterns; prepare a disavow file only if a pattern is confirmed. (4) Confirm robots.txt and sitemap.xml on live.
- **Benefit:** Prerequisite for every other SEO gain.
- **Acceptance:** Index coverage and manual-action status known; root cause documented; action plan agreed.
- **Note:** A disavow upload is a live, sensitive action and needs explicit owner approval.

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

## T9 — React claim vs Frontend course syllabus
- **Category:** Content accuracy · **Priority:** Medium · **Status:** Needs Approval
- **Problem:** `blog/react-js-interview-questions.php` says the Frontend Development course "covers HTML, CSS, JavaScript and React" and that Full Stack "adds Node.js and databases". No course page mentions React (`course/frontend-development.php` lists HTML/CSS/Bootstrap, JS/GitHub, CMS).
- **Decision needed:** Is React taught? If yes, add it to the course page; if no, edit the blog CTA.

## T6 — Blog: HTML interview questions (run 2)
- **Category:** Content · **Priority:** High · **Status:** Ready for My Review (proposed publish 2026-12-22)
- **Evidence:** 15k/mo, KD 2 (Ahrefs, run 1). Complements the CSS post; same lead form and CTA to the Frontend course.
- **Affected:** new `blog/html-interview-questions.php`, image, card in `blog.php`, interview-prep line in `course/frontend-development.php`
- **QA:** PHP lint OK, page renders 200 locally, JSON-LD parses, 47 questions, internal links resolve.

## T-001 (sheet) — Suspected spam URLs
- Repo has no such files or routes, so the spam is outside this codebase (old WordPress remnants or server-level). Owner action. I did not push an .htaccess 410 rule because Apache is not available here to test it.

## Backlog (validated, not started)
| ID | Task | Priority | Evidence |
|---|---|---|---|
| T7 | Blog: Node.js interview questions | High | 14k/mo KD 8; Node.js is a framework-track option |
| T8 | Blog: SEO interview questions + Digital marketing interview questions | Medium | 2k + 1.2k/mo KD 0–1; supports DM/SEO courses |
| T10 | Blog: WordPress interview questions | Low | 1.3k/mo KD 0 |
| T11 | Placement / career-support page | Needs Approval | TOPS job-fest/hire pages growing; requires verified Codeksha placement facts — do not invent |
| T12 | Verify competitor page UX (forms, WhatsApp, demo offers, trust signals) | Medium | Blocked on run 1 by network policy |
| T13 | Ask the owner to allow codeksha.com + competitor domains in the session network, or use the Chrome browser tool, so live pages can be audited | Medium | Tooling |

## Run 3 additions (2026-12-21)
| ID | Task | Status |
|---|---|---|
| T14 | Link the orphaned internship page (footer, FAQ) and retarget its title | Ready for My Review |
| T15 | Blog: Career after BCA | Ready for My Review (proposed 2026-12-24) |
| T16 | GA4: mark generate_lead, phone_click, whatsapp_click as key events and verify the GTM tags | Owner action |
