<?php
/**
 * ==========================================================================
 *  NEW YEAR 2027 THEME — THE ONE PLACE TO CONTROL IT
 * ==========================================================================
 *
 *  SWITCH IT OFF NOW:   set  'enabled' => false   and save. Every page then renders
 *                       exactly as the original site: no theme CSS, JS or markup is output.
 *
 *  AUTOMATIC EXPIRY:    the theme only shows between 'starts_at' and 'expires_at'.
 *                       After that it switches itself off on the server AND in any open
 *                       or cached browser tab. Nothing needs editing on expiry day.
 *
 *  Code:   inc/newyear/newyear.php (controller), assets/newyear/ (CSS, JS, images).
 *  Guide:  NEW-YEAR-THEME.md
 *  This file lives in /inc, which Apache blocks from public access.
 */
return [
    'enabled'     => true,

    // ISO-8601 with timezone (+05:30 = India).
    'starts_at'   => '2026-12-29T00:00:00+05:30',
    'expires_at'  => '2027-01-11T00:00:00+05:30',   // last full day: Sunday 10 January 2027

    // The moment the countdown ends, the celebration fires and the greeting takes over.
    'midnight_at' => '2027-01-01T00:00:00+05:30',

    // Feature switches (true / false). Turning any off never affects the original site.
    'entrance'    => true,   // short opening animation, once per browser session, skippable
    'countdown'   => true,   // flip clock on the home page + small countdown on every page
    'fireworks'   => true,
    'confetti'    => true,
    'interactive' => true,   // hover, click and tap reactions, 3D card tilt, magnetic buttons, cursor sparkles
    'live_3d'     => true,   // real-time WebGL 2027 numbers (false = the pre-rendered image everywhere)

    // Particles on screen at once. Slow devices automatically get about half.
    'particles'   => ['desktop' => 46, 'mobile' => 18],

    // Animation speed: 1 = normal, 0.5 = half speed, 1.5 = faster.
    'speed'       => 1.0,

    // Pages that never get the theme (always the original light design).
    'exclude_paths' => ['/walk-in-enquiry/', '/college-internship-enquiry/'],

    // Preview helper, only affects the one request:
    //   ?newyear=off       original design          ?newyear=on     theme, ignoring the dates
    //   ?newyear=intro     replay the entrance      ?newyear=after  as it looks after midnight
    //   ?newyear=midnight  countdown ends in 10 seconds (see the celebration)
    'allow_preview_param' => true,
];
