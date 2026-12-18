<?php
/**
 * ==========================================================================
 *  CHRISTMAS THEME — THE ONE PLACE TO SWITCH IT ON / OFF
 * ==========================================================================
 *
 *  MANUAL OFF SWITCH:   set  'enabled' => false   and save. That is all.
 *                        Every page then renders exactly as the original site:
 *                        no Christmas CSS, JS, snowfall or decorations are output.
 *
 *  AUTOMATIC EXPIRY:     the theme only shows between 'activated_at' and 'expires_at'.
 *                        After 'expires_at' it switches itself off on the server
 *                        (PHP check) AND in the browser (so a cached page cannot
 *                        keep showing it). Nothing needs to be edited on expiry day.
 *
 *  Activated 15 Dec 2026 18:12 IST  ->  expires 30 Dec 2026 18:12 IST  (15 days).
 *
 *  Code:   inc/christmas/christmas.php (controller), assets/christmas/ (CSS, JS, SVGs).
 *  Guide:  CHRISTMAS-THEME.md (how it works + how to delete it permanently).
 *  This file lives in /inc, which Apache blocks from public access.
 */
return [
    'enabled'      => true,

    // ISO-8601 with timezone. The theme is live from activated_at until (not including) expires_at.
    'activated_at' => '2026-12-15T18:12:00+05:30',
    'expires_at'   => '2026-12-30T18:12:00+05:30',

    // 'dark'  = midnight winter theme (whole site dark while the theme is on)
    // 'light' = the first, light Christmas skin
    'appearance'   => 'dark',

    // Feature switches (all inside the one theme; turning any off never affects the original site).
    'snowfall'              => true,   // falling snow (one shared canvas)
    'decorations'           => true,   // Santa, trees, gifts, garlands, bells, ornaments
    'interactive_ornaments' => true,   // ornaments and bells react to hover / click / tap / keyboard
    'animations'            => true,   // swinging, twinkling; false = everything static

    // Snow particles on screen at once (three depth layers share this budget).
    'snowflakes'   => ['desktop' => 130, 'mobile' => 55],

    // Pages that never get the theme (always the original light design).
    // Path as in the browser address bar; trailing slash optional.
    'exclude_paths' => ['/walk-in-enquiry/', '/college-internship-enquiry/'],

    // Preview helper for checking the site: add ?xmas=off (or ?xmas=on) to any URL.
    // Only changes what that one request shows; set to false to ignore the parameter.
    'allow_preview_param' => true,
];
