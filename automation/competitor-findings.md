# Competitor findings

Source labels: **[V]** verified in tool data, **[E]** third-party estimate (Ahrefs traffic/volume), **[A]** strategic assumption.
Page-level UX was first verified on 2026-12-21 (see "Live UX audit" below).

## Run 1 — 2026-12-11 (baseline, Ahrefs India, 2026-12-10)

| Site | Org. keywords | Est. org. traffic/mo | Notes |
|---|---|---|---|
| codeksha.com | 0 | 0 | DR 0.2 with 803 live referring domains [V] — see T1 |
| tops-int.com | 716 | 8,652 [E] | multi-city; Rajkot pages per course |
| rwskill.edu.in | 539 | 3,108 [E] | multi-city; strong blog |
| shreeacademy.net.in | 201 | 734 [E] | mass city x course pages (incl. far-off states) |
| ittrainingrajkot.com | 1 | 1 [E] | negligible organic presence |

### Findings
1. **Interview-question posts are the fastest-growing competitor pages.** [V/E]
   - tops-int.com `/blog/top-css-interview-questions` — +333 est. visits in 30 days; "css interview questions" 12k/mo IN, KD 1.
   - rwskill.edu.in `/blog/react-js-interview-questions/` — +228; `/blog/python-interview-questions-for-freshers/` new, 348.
   - Codeksha already has JS, React, MongoDB interview posts; gaps: CSS, HTML (15k), Node.js (14k), Laravel (7.8k), SEO (2k), WordPress (1.3k), Digital marketing (1.2k), PHP (1k) — all KD 0–8.
2. **"digital marketing course in rajkot"** (200/mo + "digital marketing course rajkot" 200 + "…courses in rajkot" 80) is the largest Rajkot course query Codeksha serves. All three active competitors rank with dedicated pages: shreeacademy #2, rwskill #4, TOPS #9. [V]
3. TOPS ranks for "cyber security course in rajkot" (#2) and graphic/UI-UX Rajkot terms; cyber security is not a Codeksha course (ignore). Graphic design / UI-UX Rajkot terms are low volume (10–90). [V]
4. TOPS traffic growth also from placement/hiring pages (`/job-fest`, `/hire-our-students`, `/campus-drive`). Codeksha cannot copy without verified placement data. [V] → backlog, needs approval.
5. rwskill: "6 month courses after 12th" (450, #1) and "1 year computer course name" (250, #2) — Codeksha has `it-training-after-12th-or-graduation-rajkot`; possible later expansion. [V]
6. Other Rajkot demand with no matching Codeksha offering (spoken English, IELTS, import-export, fashion) — out of scope.
7. "ai course in rajkot" 100/mo [E] — Codeksha has `course/ai-automation.php` (title already "AI Automation & AI Agents Course in Rajkot"). Monitor ranking once visibility exists.

## Live UX audit — 2026-12-21 (T12) [V, built-in browser]
Google India SERP for "digital marketing course in rajkot": TOPS (tops-int.com/digital-marketing-training-rajkot), RW Skill (rwskill.edu.in/rajkot/digital-marketing-training-rajkot/), Shree Academy (shreeacademy.net.in/course/best-digital-marketing-course-in-rajkot), then RSDM Institute, Mdid Infoway, ZeroToSkill and Darshan University's BBA-DM page. Codeksha is not on page one yet.

| | TOPS | RW Skill | Shree Academy |
|---|---|---|---|
| Page length | ~2,500 words | ~900 words | ~4,900 words |
| Contact | Call link in header + sticky call, WhatsApp (pre-filled "book a free center visit"), "Inquire Now" opens a form (no inline form) | WhatsApp, call, "Enroll Now", 6 forms (reCAPTCHA throws a console error), city selector | WhatsApp, Call Now, "Call Us or Request Callback", sticky quick-contact, 6 forms |
| Offer / lead magnet | Free center visit | None seen | Free brochure download, demo mentioned |
| Trust signals | NSDC certified badge, "217+ joined this month", 500+ hiring partners, 1,000+ students, avg package ₹3–8 LPA | 4.8 rating, "50,000+ students" | 4.7★ (1,611 reviews), 4.8 Justdial (1,370), ISO 9001:2008, "100% placement" claim, 90% placement ratio, 150+ hiring partners |
| Course facts | 4 months, live campaigns | 3 months, 6 h/week | 3 months, weekday + weekend, classroom + lab |
| Fee shown | Yes (text mentions fees) | No | Yes |
| FAQ visible | No "FAQ" heading found | Yes | Yes |
| Schema | JSON-LD graph | FAQPage ×2, EducationalOrganization/LocalBusiness, Breadcrumb | EducationalOrganization, FAQPage, Course |

### What this means for Codeksha
1. All three put **WhatsApp and a call button above the fold** and keep them sticky. Codeksha already has `cta-buttons.php`; check it is visible on mobile on every course page. [A]
2. **A concrete low-friction offer** (free centre visit, free brochure, demo) appears on two of the three. Codeksha has the free demo; a downloadable syllabus PDF would be an easy addition. [A]
3. Trust is built with **numbers and review counts**. Codeksha should show only numbers it can verify (Google rating with review count, batch sizes, projects). Do not copy placement percentages without proof; "100% placement" claims are a risk. [A]
4. The two pages that outrank on length also carry **FAQ and Course schema**; Codeksha's course pages already have JSON-LD, so the gap is content depth and links, not markup. [A]
5. The pages that rank best are the longest (Shree 4.9k words); Codeksha's retargeted page (T2) is the place to add a fee range, duration, syllabus and FAQs, if the owner confirms the facts. [A]
