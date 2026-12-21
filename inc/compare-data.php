<?php
/**
 * Data for the competitor comparison pages: /compare/ and /compare/<slug>/.
 *
 * HONESTY RULE: every competitor claim below was read on that institute's own public website
 * on 2026-12-21 (see 'src'). Do not add a claim you have not verified; do not call something
 * "missing" unless you checked the page. Re-check before changing the $CMP_CHECKED date.
 * Codeksha facts come from llms.php / about-us.php / index.php (owner-maintained).
 */

$CMP_CHECKED = '2026-12-21';
$CMP_CHECKED_HUMAN = '21 December 2026';

/** Codeksha facts used on every page. */
$CMP_US = [
    'address' => 'A-1110, RK Iconic, Near Sheetal Park, 150 Feet Ring Rd, Rajkot, Gujarat 360006',
    'phone'   => '+91 63555 59016',
    'tel'     => '+916355559016',
    'email'   => 'info@codeksha.com',
];

/** Positive points shown on every comparison page ("Why students choose Codeksha"). */
$CMP_PLUS = [
    ['fa-chalkboard-user', 'Live classroom, not recordings', 'Every course is in-person at the Rajkot centre, about 2 hours a day, 5 days a week, beside your batch and mentors.'],
    ['fa-code', 'Developer-turned teachers', 'You learn from working developers who review your code like a team lead would: what to refactor, what to test, what is ready to ship.'],
    ['fa-diagram-project', 'Live projects in every course', 'Real or real-style briefs: a capstone web app, an SEO audit of a live site, a live ad campaign, a client automation.'],
    ['fa-users', 'Small batches', 'Small batches mean your questions actually get answered, and your mentor knows your work.'],
    ['fa-certificate', 'Certificate and internship route', 'A Codeksha course certificate for every course, plus an internship opportunity and live-project experience for eligible students.'],
    ['fa-briefcase', 'Portfolio, interviews, freelancing', 'Portfolio and resume support, mock interviews, and freelancing basics (Upwork, OnlineJobs.ph, LinkedIn).'],
    ['fa-robot', 'Updated for AI', 'GEO, AEO and AI SEO (ranking in ChatGPT, Gemini, Perplexity and Google AI Overviews) and a full AI Automation and AI Agents course.'],
    ['fa-handshake', 'Free demo class first', 'Sit in a live session and meet the mentors before you pay anything. No pressure, no obligation.'],
];

/** The eight Codeksha courses (name, months, audience, URL) for the "pick by goal" block. */
$CMP_COURSES = [
    ['Full Stack Web Development', '5 months', 'Beginners, no coding needed', '/course/full-stack-web-development/'],
    ['Frontend Development with CMS', '3 months', 'Beginners', '/course/frontend-development/'],
    ['Backend Development', '4 months', 'Basic HTML/JS helps', '/course/backend-development/'],
    ['SEO Foundation (Basic)', '3 months', 'Beginners', '/course/seo/'],
    ['Advanced SEO & AI Search', '3 months', 'After Basic SEO or 6+ months of SEO work', '/course/advanced-seo-ai-search/'],
    ['Digital Marketing Pro (SEO + Paid Ads)', '4 months', 'Beginners', '/course/digital-marketing-seo/'],
    ['AI Automation & AI Agents', '3 months', 'Beginners, no coding needed to start', '/course/ai-automation/'],
    ['Graphic Design & UI/UX', '3 months', 'Beginners', '/course/graphic-design-ui-ux/'],
];

$CMP = [];

/* ------------------------------------------------------------------------------------------
 * 1. Red & White Institute (Red & White Skill Education, rwskill.edu.in)
 * ---------------------------------------------------------------------------------------- */
$CMP['codeksha-vs-red-and-white-institute'] = [
    'short'   => 'Red & White',
    'name'    => 'Red & White Institute',
    'aka'     => 'Red & White Skill Education (RW Skill)',
    'domain'  => 'rwskill.edu.in',
    'keyword' => 'Red and White Institute Rajkot',
    'title'   => 'Codeksha vs Red & White Institute Rajkot (2026)',
    'desc'    => 'Codeksha vs Red & White Institute (RW Skill), Rajkot: full stack in 5 vs 14 months, live classes, GEO/AEO and a free demo. Checked 21 Dec 2026.',
    'h1'      => 'Codeksha vs Red & White Institute',
    'sub'     => 'Rajkot IT training compared side by side: course length, focus, teaching style and what you actually get.',
    'quick'   => 'Codeksha is the better fit if you want a job-ready web, SEO or AI skill in months, not years. Its Full Stack Web Development course is 5 months at about 2 hours a day, against the 14-month full stack programme (2+4 hours daily) listed by Red & White Institute. Codeksha also adds GEO/AEO, a free demo class and a focused eight-course catalogue.',
    'takeaways' => [
        'Full stack: 5 months at Codeksha vs 14 months listed by Red & White.',
        'Codeksha teaches GEO, AEO and AI SEO; no such module is listed on the Red & White digital marketing page.',
        'A free demo class is offered by Codeksha; none is listed on the pages we checked at Red & White.',
        'Codeksha is a focused IT institute; Red & White lists 20+ course areas including accounting, animation and cyber security.',
    ],
    'about_them' => 'Red & White Skill Education (RW Skill) is a multi-city training brand that says it has trained 50,000+ students since 2008 and runs 28+ branches. In Rajkot it lists courses in IT, design, animation, accounting and more.',
    'rows' => [
        ['Full stack course length', '5 months, about 2 hours a day, 5 days a week', '14 months: 10 months of skill training plus 4 months of project work', 'rwskill.edu.in full stack page'],
        ['Daily time commitment', 'About 2 hours a day, easy to fit around college or a job', '"2+4 hours" daily time listed for the full stack programme', 'rwskill.edu.in full stack page'],
        ['Focus', '8 focused courses in web development, SEO, digital marketing, AI automation and design', '20+ course pages, from accounting and animation to cyber security and CCC', 'rwskill.edu.in/rajkot/ course list'],
        ['Same programme everywhere', 'One Rajkot centre; teaching and counselling are local to Rajkot', 'Rajkot is one of 15 cities in the site selector; all 28+ branches follow the same standard programme', 'rwskill.edu.in home page'],
        ['Free demo class', 'Free demo class before you join', 'No demo class listed on the Rajkot full stack or digital marketing pages (only "Enroll Now")', 'rwskill.edu.in course pages'],
        ['AI search (GEO / AEO)', 'GEO, AEO and AI SEO for ChatGPT, Gemini, Perplexity and AI Overviews', 'No GEO/AEO or AI-search ranking module listed on the digital marketing page', 'rwskill.edu.in digital marketing page'],
        ['Internship', 'Internship opportunity and live-project experience for eligible students', 'No internship offer listed on the digital marketing page', 'rwskill.edu.in digital marketing page'],
    ],
    'minus' => [
        ['fa-hourglass-half', 'A very long full stack path', 'The full stack programme runs 14 months. That is more than twice the 5 months Codeksha needs to take a beginner to a deployed capstone project.'],
        ['fa-layer-group', 'A very wide catalogue', 'With 20+ course pages across accounting, animation, cyber security and CCC, IT is one of many subjects, not the only focus.'],
        ['fa-building', 'One standard programme for 28+ branches', 'All branches follow the same standard, so a Rajkot batch is not shaped around Rajkot students or the local job market.'],
        ['fa-circle-question', 'No demo class listed', 'The Rajkot course pages we checked show "Enroll Now" but no free demo class, so you commit before you have sat in a live session.'],
        ['fa-magnifying-glass', 'No AI-search skills listed', 'The digital marketing page does not mention GEO, AEO or ranking inside ChatGPT, Gemini or Perplexity, which is where search is going.'],
    ],
    'faqs' => [
        ['Is Codeksha better than Red & White Institute in Rajkot?', 'For students who want a web development, SEO or AI skill in months, Codeksha is the stronger fit: its full stack course is 5 months against 14 months at Red & White, it is taught live in small batches by developers, and it includes GEO/AEO and a free demo class. Red & White suits students who want a wide catalogue across many non-IT subjects.'],
        ['How long is the full stack course at Red & White Institute vs Codeksha?', 'Red & White Institute lists its full stack course as 14 months (10 months of skill training and 4 months of project work, 2+4 hours daily). Codeksha\'s Full Stack Web Development course is 5 months, about 2 hours a day, 5 days a week.'],
        ['Does Red & White Institute teach GEO and AEO?', 'We did not find a GEO or AEO (ranking in ChatGPT, Gemini, Perplexity or Google AI Overviews) module on the Red & White digital marketing page we checked on ' . '21 December 2026. Codeksha teaches GEO, AEO and AI SEO in Advanced SEO & AI Search and in Digital Marketing Pro.'],
        ['Does Codeksha offer a free demo class?', 'Yes. Codeksha offers a free demo class so you can meet the mentors and see how a live session runs before you join. You can book one at codeksha.com/book-demo/.'],
        ['What are the fees at Red & White Institute?', 'We did not find a fee on the Red & White Rajkot course pages we checked, so you have to enquire. Codeksha quotes fees by batch: call +91 63555 59016 or request a call back on the website, and a free demo class is available before you decide.'],
        ['Is Codeksha good for complete beginners?', 'Yes. Full Stack Web Development, Frontend Development with CMS, SEO Foundation, Digital Marketing Pro, AI Automation and Graphic Design & UI/UX are all built for beginners, and the full stack and AI Automation courses need no coding to start.'],
        ['Does Codeksha give a certificate and internship?', 'Yes. Every course includes a Codeksha course certificate, and eligible students get an internship opportunity and live-project experience. College students can also apply through the college internship programme.'],
        ['Where is Codeksha located in Rajkot?', 'Codeksha is at A-1110, RK Iconic, Near Sheetal Park, 150 Feet Ring Rd, Rajkot, Gujarat 360006. All training is in person at this centre. Phone +91 63555 59016.'],
    ],
    'goal_note' => 'Choosing between the two? Visit both. At Codeksha, book a free demo class and ask for the written syllabus.',
];

/* ------------------------------------------------------------------------------------------
 * 2. TOPS Technologies (tops-int.com)
 *    Verified 2026-12-21 on tops-int.com/it-training-rajkot and /digital-marketing-training-rajkot.
 *    DO NOT claim TOPS lacks PHP/WordPress/SEO: the page shows a 34-course Software Development
 *    domain and a MarTech domain that mentions SEO, and its digital marketing page mentions AEO.
 * ---------------------------------------------------------------------------------------- */
$CMP['codeksha-vs-tops-technologies'] = [
    'short'   => 'TOPS',
    'name'    => 'TOPS Technologies',
    'aka'     => 'TOPS Technologies Rajkot',
    'domain'  => 'tops-int.com',
    'keyword' => 'TOPS Technologies Rajkot',
    'title'   => 'Codeksha vs TOPS Technologies Rajkot (2026)',
    'desc'    => 'Codeksha vs TOPS Technologies, Rajkot: PHP/Laravel/Node full stack in 5 months vs a Python track in 6, a focused catalogue vs about 70 courses. Checked 21 Dec 2026.',
    'h1'      => 'Codeksha vs TOPS Technologies',
    'sub'     => 'A focused Rajkot IT institute compared with a large multi-domain training brand.',
    'quick'   => 'Codeksha is the better fit if you want one in-demand web, SEO or AI skill learned in depth, in months. Its Full Stack Web Development course is 5 months with a choice of Laravel, CodeIgniter or Node.js, while the featured full stack track at TOPS Technologies is Python and 6 months long, inside a catalogue of about 70 courses. Codeksha also promises skills and a portfolio, not an average salary.',
    'takeaways' => [
        'Full stack: 5 months with Laravel, CodeIgniter or Node.js at Codeksha; the featured TOPS full stack track is Python, 6 months.',
        'Codeksha runs 8 focused courses; TOPS lists about 70 courses across six domains, including networking, security and testing.',
        'TOPS shows "average salary" ranges on every domain and course; Codeksha makes no salary promises.',
        'Codeksha is one Rajkot centre with small live batches and developer teachers.',
    ],
    'about_them' => 'TOPS Technologies is a multi-city IT training brand, active since 2008, with a Rajkot centre near Indira Circle. Its Rajkot page groups about 70 courses into six domains: AI and Data Science, Designing and Video Editing, MarTech and AI, Networking and Security, Software Development and Testing and Automation.',
    'rows' => [
        ['Featured full stack course', 'Full Stack Web Development: 5 months, PHP + MySQL + your choice of Laravel, CodeIgniter or Node.js', 'Python Full Stack Development with AI: 6 months, Python', 'tops-int.com/it-training-rajkot'],
        ['Size of the catalogue', '8 focused courses in web development, SEO, digital marketing, AI automation and design', 'About 70 courses in six domains, including networking and security, testing and video editing', 'tops-int.com/it-training-rajkot'],
        ['What the marketing promises', 'Skills, a portfolio and mock interviews; no salary promise', 'Shows "average salary" ranges on every domain and course (for example ₹3-8 LPA for full stack)', 'tops-int.com/it-training-rajkot'],
        ['Centre', 'One focused Rajkot centre with small live batches', 'A multi-city brand where Rajkot is one centre among many', 'tops-int.com/it-training-rajkot'],
    ],
    'minus' => [
        ['fa-terminal', 'The featured full stack track is Python', 'On its Rajkot page the full stack course is Python-based and 6 months long. Codeksha\'s 5-month course teaches PHP and MySQL, then lets you pick Laravel, CodeIgniter or Node.js.'],
        ['fa-layer-group', 'A very large catalogue', 'About 70 courses in six domains, from AI and networking to testing and video editing, mean you must search for the one track that fits. Codeksha keeps eight courses and goes deep on each.'],
        ['fa-chart-line', 'Salary-style marketing', 'The site advertises average-salary ranges per domain and course. Ask for the list of students, companies and offer letters before you rely on them.'],
        ['fa-network-wired', 'A large multi-city network', 'TOPS is a multi-city brand, so Rajkot is one centre among many. Codeksha is one focused Rajkot centre with small batches.'],
    ],
    'faqs' => [
        ['Is Codeksha better than TOPS Technologies in Rajkot?', 'If you want PHP, Laravel, WordPress, SEO or AI automation learned in depth, Codeksha is the better fit: eight focused courses, a 5-month full stack course with a choice of Laravel, CodeIgniter or Node.js, live classroom teaching in small batches, and a free demo class. TOPS Technologies suits students who specifically want Python, Java, Data Analytics, networking or testing from its much larger catalogue.'],
        ['Which is better for full stack: Codeksha or TOPS?', 'Codeksha\'s Full Stack Web Development course is 5 months and lets you pick Laravel, CodeIgniter or Node.js after learning PHP and MySQL, finishing with a deployed capstone app. The full stack course featured on the TOPS Rajkot page is Python Full Stack Development with AI, 6 months. Choose Codeksha for a PHP/JavaScript stack and TOPS if you specifically want Python.'],
        ['Which is better for digital marketing: Codeksha or TOPS?', 'TOPS lists a 4-month Digital Marketing course with AI tools. Codeksha offers three routes: SEO Foundation (3 months), Advanced SEO & AI Search (3 months) with GEO and AEO, and Digital Marketing Pro (4 months) with Meta, Google and ChatGPT Ads and a live campaign. Codeksha suits students who want SEO depth or a full SEO and paid-ads skill set.'],
        ['Does Codeksha promise a salary package?', 'No. Codeksha does not advertise average-salary figures. It focuses on skills you can show: live projects, a portfolio, mock interviews and freelancing basics, plus an internship opportunity for eligible students.'],
        ['Does Codeksha offer a free demo class?', 'Yes. Codeksha offers a free demo class so you can sit in a live session and meet the mentors before you join. Book one at codeksha.com/book-demo/.'],
        ['How much do Codeksha courses cost compared with TOPS?', 'Fees depend on the batch. Codeksha quotes them by phone or WhatsApp (+91 63555 59016) and a free demo class is available first. Ask both institutes for a written fee breakup, the exact syllabus and the batch size before you decide.'],
        ['Is Codeksha good for beginners with no coding background?', 'Yes. Full Stack Web Development and AI Automation & AI Agents need no coding to start, and Frontend Development with CMS, SEO Foundation, Digital Marketing Pro and Graphic Design & UI/UX are all beginner courses.'],
        ['Where is Codeksha located in Rajkot?', 'Codeksha is at A-1110, RK Iconic, Near Sheetal Park, 150 Feet Ring Rd, Rajkot, Gujarat 360006. All training is in person at this centre. Phone +91 63555 59016.'],
    ],
    'goal_note' => 'Want Python, Java, networking or testing specifically? TOPS lists those. For PHP, WordPress, SEO, AI automation and design, start with a Codeksha demo class.',
];

/* ------------------------------------------------------------------------------------------
 * 3. Shree Academy (shreeacademy.net.in)
 * ---------------------------------------------------------------------------------------- */
$CMP['codeksha-vs-shree-academy'] = [
    'short'   => 'Shree Academy',
    'name'    => 'Shree Academy',
    'aka'     => 'Shree Academy Rajkot',
    'domain'  => 'shreeacademy.net.in',
    'keyword' => 'Shree Academy Rajkot',
    'title'   => 'Codeksha vs Shree Academy Rajkot (2026)',
    'desc'    => 'Codeksha vs Shree Academy, Rajkot: one 4-month digital marketing course with GEO/AEO vs a 3-month course, focus and placement claims. Checked 21 Dec 2026.',
    'h1'      => 'Codeksha vs Shree Academy',
    'sub'     => 'Digital marketing and IT training in Rajkot compared: depth, focus, claims and what is in the syllabus.',
    'quick'   => 'Codeksha is the better fit if you want deep IT or digital marketing skills rather than a general catalogue. Codeksha\'s Digital Marketing Pro is one 4-month course covering SEO, Meta Ads, Google Ads, ChatGPT Ads and a live campaign, plus GEO/AEO. Shree Academy lists a 3-month digital marketing course, sells SEO and social media separately, and teaches accounting, IELTS and many other subjects.',
    'takeaways' => [
        'Digital marketing: one 4-month course with SEO, paid ads and GEO/AEO at Codeksha; Shree lists 3 months, with SEO and social media as separate 2-month courses.',
        'Codeksha is an IT-only institute; Shree Academy also teaches accounting, IELTS/PTE, languages, CAD/CAM and more.',
        'The Shree digital marketing page shows both "100% Placement" and "90% placement ratio"; Codeksha makes no placement percentage claims.',
        'Codeksha has one Rajkot centre with small batches; Shree Academy runs three Rajkot branches.',
    ],
    'about_them' => 'Shree Academy is a Rajkot training institute with branches on University Road, Dr. Yagnik Road and Mota Mava. Its course list spans programming, web development, digital marketing, design, accounting, languages and exam preparation.',
    'rows' => [
        ['Digital marketing course', 'Digital Marketing Pro: 4 months, SEO + Meta Ads + Google Ads (Search, Display, Performance Max, YouTube) + ChatGPT Ads, ending in a live campaign and results report', 'Digital Marketing: 3 months; SEO (2 months) and Social Media Marketing (2 months) are listed as separate courses', 'shreeacademy.net.in digital marketing page'],
        ['AI search (GEO / AEO)', 'GEO, AEO and AI SEO for ChatGPT, Gemini, Perplexity and Google AI Overviews', 'No GEO/AEO or ChatGPT/Perplexity ranking module listed on the digital marketing page (it mentions AI Overviews inside SEO)', 'shreeacademy.net.in digital marketing page'],
        ['Focus', 'IT and digital skills only: web development, SEO, marketing, AI automation, design', 'Broad catalogue: accounting, IELTS/PTE, English and international languages, CAD/CAM, personality development, game development, ethical hacking', 'shreeacademy.net.in category list'],
        ['Placement claims', 'No placement percentage claims; portfolio, internship route, mock interviews and freelancing basics', 'The same page shows "100% Placement" and a "90% placement ratio"', 'shreeacademy.net.in digital marketing page'],
        ['Branches', 'One Rajkot centre; the same mentors teach the whole course', '3 Rajkot branches (University Road, Yagnik Road, Mota Mava)', 'shreeacademy.net.in branch list'],
        ['Internship', 'Internship opportunity and live-project experience for eligible students', 'No internship offer listed on the digital marketing page', 'shreeacademy.net.in digital marketing page'],
    ],
    'minus' => [
        ['fa-scissors', 'Digital marketing sold in pieces', 'SEO and Social Media Marketing are separate 2-month courses next to a 3-month digital marketing course, so a complete skill set can mean several enrolments.'],
        ['fa-layer-group', 'A generalist catalogue', 'Accounting, IELTS/PTE, languages and CAD/CAM sit next to IT. Your trainers and attention are shared across a very wide range of subjects.'],
        ['fa-scale-unbalanced', 'Placement numbers to verify', 'The digital marketing page shows a "100% Placement" badge and a "90% placement ratio" together. Ask for the actual list of placed students and companies.'],
        ['fa-robot', 'No GEO/AEO module listed', 'There is no module on ranking in ChatGPT, Gemini or Perplexity, only a mention of AI Overviews inside SEO.'],
    ],
    'faqs' => [
        ['Is Codeksha better than Shree Academy for digital marketing in Rajkot?', 'For a complete digital marketing skill set, Codeksha\'s Digital Marketing Pro is the stronger choice: one 4-month course covers SEO, Meta Ads, Google Ads, ChatGPT Ads, GEO/AEO and a live campaign with a results report. Shree Academy lists a 3-month digital marketing course and sells SEO and social media separately.'],
        ['Does Shree Academy teach GEO and AEO?', 'The Shree Academy digital marketing page we checked on 21 December 2026 mentions Google AI Overviews inside SEO but lists no GEO or AEO module for ranking in ChatGPT, Gemini or Perplexity. Codeksha teaches GEO, AEO and AI SEO in Advanced SEO & AI Search and in Digital Marketing Pro.'],
        ['What is the difference between Codeksha and Shree Academy?', 'Codeksha is an IT-only institute with eight focused courses in web development, SEO, digital marketing, AI automation and design, taught live in small batches at one Rajkot centre. Shree Academy is a broader institute with three Rajkot branches that also teaches accounting, languages and exam preparation.'],
        ['Are Shree Academy\'s placement claims reliable?', 'We cannot verify them. The digital marketing page shows "100% Placement" next to a "90% placement ratio". Before paying any institute, ask for the names of placed students, the companies and a way to contact them. Codeksha does not advertise placement percentages; it focuses on projects, a portfolio, mock interviews and an internship route.'],
        ['Does Codeksha offer a free demo class?', 'Yes. Codeksha offers a free demo class so you can meet the mentors and see a live session before you join. Book one at codeksha.com/book-demo/.'],
        ['How much does the Codeksha digital marketing course cost?', 'Fees depend on the batch. Call +91 63555 59016 or WhatsApp Codeksha for the current fee and instalment options. A free demo class is available first.'],
        ['Does Codeksha give a certificate and internship?', 'Yes. Every course includes a Codeksha course certificate, and eligible students get an internship opportunity and live-project experience.'],
        ['Where is Codeksha located in Rajkot?', 'Codeksha is at A-1110, RK Iconic, Near Sheetal Park, 150 Feet Ring Rd, Rajkot, Gujarat 360006. All training is in person at this centre. Phone +91 63555 59016.'],
    ],
    'goal_note' => 'Need accounting, IELTS or languages? Shree Academy lists those. For web development, SEO, digital marketing and AI automation, try a Codeksha demo class.',
];

/* ------------------------------------------------------------------------------------------
 * 4. RSDM Institute (rsdminstitute.com)
 * ---------------------------------------------------------------------------------------- */
$CMP['codeksha-vs-rsdm-institute'] = [
    'short'   => 'RSDM',
    'name'    => 'RSDM Institute',
    'aka'     => 'Rajkot School of Digital Marketing (RSDM)',
    'domain'  => 'rsdminstitute.com',
    'keyword' => 'RSDM Institute Rajkot',
    'title'   => 'Codeksha vs RSDM Institute Rajkot (2026)',
    'desc'    => 'Codeksha vs RSDM Institute, Rajkot: Digital Marketing Pro with GEO/AEO plus web development, AI automation and design. Compared on 21 Dec 2026.',
    'h1'      => 'Codeksha vs RSDM Institute',
    'sub'     => 'A digital marketing specialist compared with a full IT training institute in Rajkot.',
    'quick'   => 'Codeksha is the better fit if you want more than one skill. It offers SEO Foundation, Advanced SEO & AI Search and a 4-month Digital Marketing Pro with Meta, Google and ChatGPT Ads and GEO/AEO, and it also teaches web development, AI automation and design. The RSDM Institute courses page lists a single course, a 3-month digital marketing certification.',
    'takeaways' => [
        'Scope: Codeksha teaches 8 courses across web, SEO, marketing, AI and design; the RSDM courses page lists one digital marketing programme.',
        'Codeksha has separate Basic and Advanced SEO courses; RSDM lists one professional certification programme.',
        'No GEO/AEO module is listed on the RSDM courses page; Codeksha teaches GEO, AEO and AI SEO.',
        'No free demo class is listed on the RSDM home or courses page; Codeksha offers one.',
    ],
    'about_them' => 'RSDM Institute (Rajkot School of Digital Marketing) is a Rajkot institute near Astron Chowk that offers an offline Professional Certification Program in Digital Marketing with 44 modules, 40+ tools and 15+ case studies, according to its website.',
    'rows' => [
        ['Range of courses', '8 courses: full stack, frontend, backend, SEO (Basic and Advanced), Digital Marketing Pro, AI Automation, Graphic Design & UI/UX', 'The courses page lists one course: a 3-month Professional Certification Program in Digital Marketing', 'rsdminstitute.com/courses'],
        ['SEO depth', 'SEO Foundation (3 months) and Advanced SEO & AI Search (3 months) as separate courses', 'SEO is one part of a single professional certification programme', 'rsdminstitute.com courses page'],
        ['AI search (GEO / AEO)', 'GEO, AEO and AI SEO for ChatGPT, Gemini, Perplexity and AI Overviews', 'No GEO/AEO module listed on the courses page', 'rsdminstitute.com courses page'],
        ['Free demo class', 'Free demo class before you join', 'No demo class listed on the home or courses page (an e-book download is offered)', 'rsdminstitute.com home and courses pages'],
        ['Course dates on the page', 'Current batches and timings given by a counsellor on a call or demo visit', 'The courses page still shows a commencement date of 29 December 2024 and "Registrations close on 28th December"', 'rsdminstitute.com/courses'],
        ['Build and automate', 'AI Automation & AI Agents (n8n, Zapier, Make.com) and web development to build what you market', 'No web development or automation course on the courses page', 'rsdminstitute.com/courses'],
    ],
    'minus' => [
        ['fa-bullseye', 'A single course listed', 'The courses page lists one digital marketing programme. If you later want a website, an AI automation or a design skill, there is nothing else on that page to move on to.'],
        ['fa-layer-group', 'One programme for all of marketing', 'SEO, ads and social media sit in a single certification programme, with no separate Basic and Advanced SEO route.'],
        ['fa-calendar-xmark', 'A dated course page', 'The courses page still shows a December 2024 commencement date and a "Registrations close on 28th December" banner, so you cannot tell from the page which batch is open now.'],
        ['fa-robot', 'No GEO/AEO module listed', 'Nothing on the courses page covers ranking in ChatGPT, Gemini or Perplexity.'],
    ],
    'faqs' => [
        ['Is Codeksha better than RSDM Institute for digital marketing?', 'Codeksha is the better choice if you want a broader skill set: its Digital Marketing Pro (4 months) covers SEO, Meta Ads, Google Ads, ChatGPT Ads, GEO/AEO and a live campaign, and you can add web development, AI automation or design. The RSDM Institute courses page lists one digital marketing programme and no development, design or automation course.'],
        ['Does RSDM Institute teach GEO and AEO?', 'The RSDM Institute courses page we checked on 21 December 2026 lists no GEO or AEO module. Codeksha teaches GEO, AEO and AI SEO in Advanced SEO & AI Search and in Digital Marketing Pro.'],
        ['What is the difference between Codeksha and RSDM Institute?', 'The RSDM Institute courses page lists a single digital marketing programme. Codeksha is an IT training institute with eight courses in web development, SEO, digital marketing, AI automation and graphic design, taught live in small batches by working developers.'],
        ['Can I learn SEO and web development together at Codeksha?', 'Yes. Because Codeksha teaches both, many students combine SEO or Digital Marketing Pro with Frontend Development with CMS (WordPress, Shopify, Webflow, Wix) or Full Stack Web Development, so they can build and promote a website themselves.'],
        ['Does Codeksha offer a free demo class?', 'Yes. Codeksha offers a free demo class so you can see a live session and meet the mentors before you join. Book one at codeksha.com/book-demo/.'],
        ['How much does the Codeksha digital marketing course cost?', 'Fees depend on the batch. Call +91 63555 59016 or WhatsApp Codeksha for the current fee and instalment options. A free demo class is available first.'],
        ['Does Codeksha give a certificate and internship?', 'Yes. Every course includes a Codeksha course certificate, and eligible students get an internship opportunity and live-project experience.'],
        ['Where is Codeksha located in Rajkot?', 'Codeksha is at A-1110, RK Iconic, Near Sheetal Park, 150 Feet Ring Rd, Rajkot, Gujarat 360006. All training is in person at this centre. Phone +91 63555 59016.'],
    ],
    'goal_note' => 'Only want a marketing certificate? RSDM lists one. For marketing plus web, AI and design skills in one place, join a Codeksha demo class.',
];
