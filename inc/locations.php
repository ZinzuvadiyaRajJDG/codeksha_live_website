<?php
/**
 * Location (student-catchment) pages, rendered by gujarat.php with the design in assets/loc/
 * (taken from demo_location/). One row per page. The array KEY is the URL path:
 *   /web-development-course-wankaner/   ->  'web-development-course-wankaner'
 *
 * Wording rule: pages say "for students from <Town>", never "in <Town>" (classes are at the Rajkot centre).
 * 'km' is a ROUGH road distance from Rajkot, kept for planning only. It is NOT shown on the pages.
 * Rows with 'index' => true are indexable (index, follow) and listed in the sitemap; set false to make a page noindex,follow.
 *
 * The other town pages were merged into /it-training-rajkot/ and the course pages (301s in .htaccess):
 * they were near-copies of one template. Add a town only when it has its own real, local content.
 *
 * 'focus' picks the page's course/keyword set from $CK_FOCUS below.
 */
require_once __DIR__ . '/loc-courses.php';

$CK_FOCUS = [
    'general' => [
        'course' => 'full-stack-web-development', 'tab' => 'web', 'h1' => 'IT Training', 'teacher' => 'real developers',
        'primary' => 'IT training for students from {T}',
        'sec' => ['IT courses for {T} students', 'web development course for students from {T}', 'digital marketing course for students from {T}', 'coding classes for students from {T}'],
        'chips' => null, 'curr_h2' => 'Web development and <em>full stack</em> training.',
    ],
    'web' => [
        'course' => 'frontend-development', 'tab' => 'web', 'h1' => 'Web Development Course', 'teacher' => 'real developers',
        'primary' => 'web development course for students from {T}',
        'sec' => ['frontend development course for students from {T}', 'JavaScript course for students from {T}', 'coding classes for students from {T}'],
        'chips' => ['HTML', 'CSS', 'JavaScript', 'Bootstrap', 'Frontend'], 'curr_h2' => 'Web development and <em>frontend</em> training.',
    ],
    'fullstack' => [
        'course' => 'full-stack-web-development', 'tab' => 'web', 'h1' => 'Full Stack Development Course', 'teacher' => 'real developers',
        'primary' => 'full stack development course for students from {T}',
        'sec' => ['web development course for students from {T}', 'MERN stack course for students from {T}', 'coding classes for students from {T}'],
        'chips' => ['HTML', 'CSS', 'JavaScript', 'Bootstrap', 'PHP / Laravel / Node', 'GitHub'], 'curr_h2' => 'Full stack development <em>training</em>.',
    ],
    'dm' => [
        'course' => 'digital-marketing-seo', 'tab' => 'dm', 'h1' => 'Digital Marketing Course', 'teacher' => 'experienced professionals',
        'primary' => 'digital marketing course for students from {T}',
        'sec' => ['SEO course for students from {T}', 'Google Ads course for students from {T}', 'social media marketing course for students from {T}'],
        'chips' => ['Basic SEO', 'Advance SEO', 'Google Ads', 'Meta Ads', 'ChatGPT Ads'], 'curr_h2' => 'Digital marketing and <em>SEO</em> training.',
    ],
    'graphic' => [
        'course' => 'graphic-design', 'tab' => 'ds', 'h1' => 'Graphic Design Course', 'teacher' => 'experienced professionals',
        'primary' => 'graphic design course for students from {T}',
        'sec' => ['UI UX design course for students from {T}', 'Photoshop and Illustrator course for students from {T}', 'design classes for students from {T}'],
        'chips' => ['Canva', 'Photoshop', 'Adobe Illustrator'], 'curr_h2' => 'Graphic design <em>training</em>.',
    ],
    'uiux' => [
        'course' => 'ui-ux-design', 'tab' => 'ds', 'h1' => 'UI UX Design Course', 'teacher' => 'experienced professionals',
        'primary' => 'UI UX design course for students from {T}',
        'sec' => ['Figma course for students from {T}', 'web design course for students from {T}', 'design classes for students from {T}'],
        'chips' => ['Figma', 'Claude Design'], 'curr_h2' => 'UI UX design <em>training</em>.',
    ],
    'wp' => [
        'course' => 'wordpress-development', 'tab' => 'cms', 'h1' => 'WordPress Development Course', 'teacher' => 'real developers',
        'primary' => 'WordPress course for students from {T}',
        'sec' => ['WordPress development course for students from {T}', 'website development course for students from {T}', 'coding classes for students from {T}'],
        'chips' => ['WordPress', 'Theme setup', 'Page builders', 'Plugins', 'On-page SEO'], 'curr_h2' => 'WordPress development <em>training</em>.',
    ],
    'ai' => [
        'course' => 'ai-automation', 'tab' => 'ai', 'h1' => 'AI and Automation Course', 'teacher' => 'real developers',
        'primary' => 'AI automation course for students from {T}',
        'sec' => ['n8n course for students from {T}', 'prompt engineering course for students from {T}', 'IT courses for {T} students'],
        'chips' => ['Prompt engineering', 'n8n', 'Zapier', 'Make.com', 'AI agents'], 'curr_h2' => 'AI and automation <em>training</em>.',
    ],
];

$CK_LOC = [
    // key (= URL path)                         name             district          region        km   focus       index
];

function ck_loc_indexable(array $rec): bool
{
    return !empty($rec['index']);
}
