<?php @include __DIR__ . '/inc/tracker.php'; /* analytics */ ?>
<?php
// Walk-in inquiry form: students fill this when they visit the Rajkot office.
// Typeform-style: one question per screen. Saved as form_type "walkin" via /submit (see inc/form-handler.php)
// and listed in /admin/walkins.php. Field names are the server contract; do not rename them.
$courses = [
    'Web Development' => ['Full Stack Web Development' => '5 months', 'Frontend Development with CMS' => '3 months', 'Backend Development' => '4 months', 'JavaScript' => '3 months', 'MongoDB' => '3 months', 'WordPress Development' => '3 months'],
    'Digital Marketing' => ['Digital Marketing Pro (SEO + Paid Ads)' => '4 months', 'SEO Foundation (Basic)' => '3 months', 'Advanced SEO & AI Search' => '3 months', 'Google Ads' => '3 months', 'Social Media Marketing' => '3 months'],
    'Design' => ['Graphic Design & UI/UX' => '3 months', 'UI/UX Design' => '3 months', 'Graphic Design' => '3 months'],
    'AI & Automation' => ['AI Automation & AI Agents' => '3 months', 'n8n Automation' => '3 months', 'Prompt Engineering' => '3 months'],
];
$interestGroup = ['Web Development' => 'Web Development', 'Digital Marketing' => 'Digital Marketing', 'Design (UI/UX & Graphic)' => 'Design', 'AI & Automation' => 'AI & Automation'];
$statuses  = ['School student' => 'fa-school', 'College student' => 'fa-graduation-cap', 'Graduate' => 'fa-user-graduate', 'Working professional' => 'fa-briefcase', 'Business owner' => 'fa-store', 'Other' => 'fa-ellipsis'];
$interests = ['Web Development' => 'fa-code', 'Digital Marketing' => 'fa-bullhorn', 'Design (UI/UX & Graphic)' => 'fa-pen-ruler', 'AI & Automation' => 'fa-robot', 'Not sure yet' => 'fa-compass'];
$goals     = ['Get a job' => 'fa-handshake', 'Freelancing' => 'fa-laptop-code', 'Start my own business' => 'fa-rocket', 'Upgrade my skills' => 'fa-arrow-trend-up', 'Learn as a hobby' => 'fa-heart'];
$starts    = ['Immediately' => 'fa-bolt', 'Within 1 month' => 'fa-calendar-day', '1-3 months' => 'fa-calendar-week', 'Just exploring' => 'fa-binoculars'];
$sources   = ['Google search' => 'fa-brands fa-google', 'Instagram' => 'fa-brands fa-instagram', 'Facebook' => 'fa-brands fa-facebook', 'YouTube' => 'fa-brands fa-youtube', 'Friend / family' => 'fa-user-group', 'Passing by the office' => 'fa-person-walking', 'Other' => 'fa-ellipsis'];
$h = static fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

/** option cards. $type radio|checkbox. $letters gives A, B, C... keyboard shortcuts. */
$opts = static function (string $name, array $items, string $type = 'radio') use ($h) {
    $L = range('A', 'Z'); $n = 0;
    foreach ($items as $label => $icon) {
        $icon = str_contains($icon, 'fa-brands') ? $icon : 'fa-solid ' . $icon;
        echo '<label class="wk-opt"><input type="' . $type . '" name="' . $name . ($type === 'checkbox' ? '[]' : '') . '" value="' . $h($label) . '">'
           . '<span class="wk-opt-in"><kbd>' . $L[$n++] . '</kbd><i class="' . $icon . ' wk-oi"></i><b>' . $h($label) . '</b><em class="wk-chk fa-solid fa-check"></em></span></label>';
    }
};
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <title>Walk-in Inquiry Form | Codeksha Rajkot</title>
    <meta name="description" content="Visiting Codeksha's Rajkot office? Answer a few quick questions so our counsellor can help you faster." />
    <meta name="robots" content="noindex, nofollow" />
    <link rel="canonical" href="https://codeksha.com/walk-in-enquiry/" />
    <meta name="theme-color" content="#1766FF" />

    <?php require __DIR__ . '/inc/partials/head.php'; ?>

    <style>
      /* Typeform-style walk-in form. Design tokens come from /assets/loc/styles.css. */
      html { scroll-behavior: auto; }
      .wk-body { margin: 0; min-height: 100vh; min-height: 100dvh; display: flex; flex-direction: column; background: var(--blue-mist); font-family: var(--f-body) !important; color: var(--ink); -webkit-text-size-adjust: 100%; overflow-x: hidden; }
      .wk-body *:not(i):not(em) { font-family: var(--f-body); }
      .wk-body h1, .wk-body h2 { font-family: var(--f-display) !important; }
      .wk-body kbd, .wk-mono { font-family: var(--f-mono) !important; }

      /* top bar + progress */
      .wk-top { position: sticky; top: 0; z-index: 20; background: var(--paper); border-bottom: 2px solid var(--ink); padding-top: env(safe-area-inset-top, 0px); }
      .wk-top-in { max-width: 860px; margin: 0 auto; padding: 10px 16px; display: flex; align-items: center; gap: 12px; }
      .wk-top img { height: 34px; width: auto; display: block; }
      .wk-top-sp { flex: 1; }
      .wk-back { display: inline-flex; align-items: center; gap: 6px; height: 40px; padding: 0 14px; border: 2px solid var(--ink); border-radius: var(--r-pill); background: var(--paper); font-weight: 700; font-size: 14px; cursor: pointer; transition: background .2s, color .2s; }
      .wk-back:hover { background: var(--ink); color: var(--paper); }
      .wk-back[hidden] { display: none; }
      .wk-call { display: inline-flex; align-items: center; gap: 6px; height: 40px; padding: 0 14px; border-radius: var(--r-pill); background: var(--ink); color: var(--paper); font-family: var(--f-mono) !important; font-size: 12.5px; font-weight: 700; text-decoration: none; white-space: nowrap; }
      .wk-call i { color: #7fa9ff; }
      .wk-prog { height: 8px; background: var(--blue-tint); }
      .wk-prog-bar { height: 100%; width: 0; background: var(--blue); border-right: 2px solid var(--ink); transition: width .45s cubic-bezier(.2, .8, .2, 1); }
      .wk-prog-bar.zero { border-right: 0; }
      .wk-count { font-family: var(--f-mono) !important; font-size: 12px; font-weight: 700; letter-spacing: .04em; color: var(--ink-soft); white-space: nowrap; }

      /* stage */
      .wk-stage { flex: 1; width: 100%; max-width: 860px; margin: 0 auto; padding: 0 16px calc(28px + env(safe-area-inset-bottom, 0px)); display: flex; }
      #wkForm { flex: 1; display: flex; flex-direction: column; min-width: 0; }
      .wk-q { display: none; flex: 1; flex-direction: column; justify-content: center; padding: clamp(22px, 5vh, 56px) 0 8px; min-width: 0; }
      .wk-q.on { display: flex; }
      .wk-q.on.fwd { animation: qFwd .42s cubic-bezier(.2, .8, .2, 1); }
      .wk-q.on.rev { animation: qRev .42s cubic-bezier(.2, .8, .2, 1); }
      @keyframes qFwd { from { opacity: 0; transform: translateY(34px); } to { opacity: 1; transform: none; } }
      @keyframes qRev { from { opacity: 0; transform: translateY(-34px); } to { opacity: 1; transform: none; } }

      .wk-qh { display: flex; gap: 12px; align-items: baseline; margin: 0 0 6px; }
      .wk-qn { flex: none; font-family: var(--f-mono) !important; font-weight: 700; font-size: .95rem; color: var(--blue); white-space: nowrap; }
      .wk-qn i { font-size: .75em; margin-left: 4px; }
      .wk-q h2 { font-size: clamp(1.65rem, 5.6vw, 2.7rem); font-weight: 800; line-height: 1.08; letter-spacing: -.03em; margin: 0; }
      .wk-q h2 em { font-style: normal; background: var(--blue); color: var(--paper); padding: 0 .14em .03em; border-radius: .18em; box-shadow: 0 .06em 0 var(--ink); }
      .wk-sub { margin: 8px 0 0 0; padding-left: 0; color: var(--ink-soft); font-size: clamp(.98rem, 3.4vw, 1.12rem); line-height: 1.5; }
      .wk-body-q { margin-top: clamp(20px, 4vh, 34px); }

      /* big underline inputs */
      .wk-in { width: 100%; box-sizing: border-box; display: block; border: 0; border-bottom: 3px solid var(--ink); border-radius: 0; background: transparent; padding: 10px 0 12px; font: inherit; font-weight: 700; font-size: clamp(1.45rem, 6vw, 2.1rem); color: var(--ink); caret-color: var(--blue); outline: none; transition: border-color .2s; -webkit-appearance: none; appearance: none; }
      .wk-in::placeholder { color: rgba(0, 0, 0, .26); font-weight: 500; }
      .wk-in:focus { border-bottom-color: var(--blue); }
      textarea.wk-in { min-height: 130px; resize: none; font-size: clamp(1.15rem, 4.6vw, 1.5rem); font-weight: 500; line-height: 1.4; }
      .wk-pair { display: grid; gap: 22px; }
      .wk-lab { display: block; font-family: var(--f-mono) !important; font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--ink-soft); margin-bottom: 2px; }
      .wk-hint { margin-top: 10px; font-size: 14px; color: var(--ink-soft); }

      /* option cards */
      .wk-opts { display: grid; gap: 10px; grid-template-columns: 1fr; }
      @media (min-width: 560px) { .wk-opts { grid-template-columns: 1fr 1fr; } }
      .wk-opt { position: relative; display: block; cursor: pointer; -webkit-tap-highlight-color: transparent; }
      .wk-opt input { position: absolute; opacity: 0; inset: 0; width: 100%; height: 100%; margin: 0; cursor: pointer; }
      .wk-opt-in { display: flex; align-items: center; gap: 12px; min-height: 58px; padding: 10px 14px; border: 2px solid var(--ink); border-radius: var(--r-md); background: var(--paper); font-size: 1.02rem; font-weight: 700; line-height: 1.25; transition: background .15s, color .15s, transform .2s cubic-bezier(.2, .8, .2, 1), box-shadow .2s; user-select: none; }
      .wk-opt-in b { flex: 1; font-weight: 700; }
      .wk-opt-in small { font-weight: 500; font-size: .8rem; opacity: .7; white-space: nowrap; }
      .wk-opt-in kbd { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border: 2px solid var(--ink); border-radius: 7px; font-size: 12px; font-weight: 700; background: var(--paper); color: var(--ink); }
      .wk-oi { flex: none; width: 22px; text-align: center; color: var(--blue); font-size: 1.05rem; }
      .wk-chk { flex: none; width: 22px; height: 22px; border-radius: 50%; background: var(--paper); color: var(--blue); display: inline-flex; align-items: center; justify-content: center; font-size: 12px; opacity: 0; transform: scale(.4); transition: opacity .15s, transform .25s cubic-bezier(.2, 1.6, .4, 1); }
      .wk-opt:hover .wk-opt-in { background: var(--blue-tint); transform: translateY(-2px); box-shadow: 0 4px 0 var(--ink); }
      .wk-opt input:checked + .wk-opt-in { background: var(--blue); border-color: var(--ink); color: var(--paper); box-shadow: 0 4px 0 var(--ink); transform: translateY(-2px); }
      .wk-opt input:checked + .wk-opt-in .wk-oi { color: var(--paper); }
      .wk-opt input:checked + .wk-opt-in kbd { background: var(--paper); }
      .wk-opt input:checked + .wk-opt-in .wk-chk { opacity: 1; transform: none; }
      .wk-opt input:focus-visible + .wk-opt-in { outline: 3px solid var(--blue); outline-offset: 3px; }
      @media (hover: none) { .wk-opt-in kbd { display: none; } .wk-opt:hover .wk-opt-in { transform: none; box-shadow: none; background: var(--paper); } .wk-opt input:checked + .wk-opt-in { background: var(--blue); } .wk-hintkey { display: none !important; } }

      .wk-gh { grid-column: 1 / -1; font-family: var(--f-mono) !important; font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--blue); margin: 10px 0 0; display: flex; align-items: center; gap: 8px; }
      .wk-gh:first-child { margin-top: 0; }
      .wk-gh::after { content: ""; flex: 1; height: 2px; background: var(--blue-tint); }
      .wk-gh.faded { color: var(--ink-soft); }
      .wk-pick { margin-top: 16px; min-height: 52px; display: none; align-items: center; gap: 10px; padding: 12px 14px; border: 2px dashed var(--blue); border-radius: var(--r-md); background: var(--blue-tint); font-weight: 700; }
      .wk-pick.on { display: flex; animation: qFwd .35s ease; }
      .wk-pick i { color: var(--blue); }

      /* actions */
      .wk-act { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 18px; margin-top: clamp(22px, 4vh, 34px); }
      .wk-btn { min-height: 56px; padding: 0 30px; border: 0; border-radius: var(--r-pill); font: inherit; font-size: 1.05rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 10px; transition: transform .25s cubic-bezier(.2, .8, .2, 1), box-shadow .25s; }
      .wk-btn.pri { background: var(--blue); color: var(--paper); box-shadow: 0 10px 24px -10px rgba(23, 102, 255, .8), inset 0 -3px 0 rgba(0, 0, 0, .18); }
      .wk-btn.pri:hover { transform: translateY(-2px); }
      .wk-btn.pri:active { transform: scale(.98); }
      .wk-btn.pri:disabled { opacity: .65; cursor: wait; transform: none; }
      .wk-btn.big { min-height: 62px; padding: 0 38px; font-size: 1.15rem; }
      .wk-btn.sec { background: var(--paper); color: var(--ink); border: 2px solid var(--ink); }
      .wk-btn.sec:hover { background: var(--ink); color: var(--paper); }
      .wk-hintkey { font-size: 13px; color: var(--ink-soft); }
      .wk-hintkey kbd { display: inline-block; padding: 1px 7px; border: 2px solid var(--ink); border-radius: 6px; font-size: 11px; font-weight: 700; background: var(--paper); color: var(--ink); }
      .wk-skip { background: none; border: 0; padding: 8px 2px; font-weight: 700; font-size: 15px; color: var(--ink-soft); text-decoration: underline; text-underline-offset: 3px; cursor: pointer; }
      .wk-skip:hover { color: var(--blue); }

      /* errors */
      .wk-err { display: none; margin-top: 12px; color: #d92d20; font-size: 15px; font-weight: 700; }
      .wk-err.show { display: flex; gap: 8px; align-items: center; animation: wkShake .4s; }
      .wk-err i { font-size: 14px; }
      @keyframes wkShake { 0%, 100% { transform: none; } 20% { transform: translateX(-7px); } 40% { transform: translateX(7px); } 60% { transform: translateX(-4px); } 80% { transform: translateX(4px); } }
      .wk-fix { margin-left: 8px; padding: 6px 14px; border: 2px solid var(--ink); border-radius: var(--r-pill); background: var(--blue); color: var(--paper); font: inherit; font-size: 13.5px; font-weight: 700; cursor: pointer; }
      .wk-fix:hover { background: var(--blue-deep); }
      .wk-err.show { flex-wrap: wrap; }
      .wk-note { margin-top: 14px; font-size: 15px; font-weight: 700; color: #d92d20; display: none; }
      .wk-note.show { display: block; }

      /* welcome + done */
      .wk-hero { text-align: left; }
      .wk-3d { display: block; width: clamp(120px, 34vw, 170px); height: auto; margin: 0 0 6px -6px; overflow: visible; animation: wkFloat 3.4s ease-in-out infinite; transform-origin: 50% 80%; }
      @keyframes wkFloat { 0%, 100% { transform: translateY(0) rotate(-3deg); } 50% { transform: translateY(-10px) rotate(3deg); } }
      .wk-hero h1 { font-size: clamp(2.5rem, 10vw, 4.6rem); font-weight: 800; line-height: .98; letter-spacing: -.04em; margin: 8px 0 14px; }
      .wk-hero h1 span { background: var(--blue); color: var(--paper); padding: 0 .16em .04em; border-radius: .2em; box-shadow: 0 .07em 0 var(--ink); }
      .wk-hero p { color: var(--ink-soft); font-size: clamp(1.05rem, 3.8vw, 1.25rem); line-height: 1.5; max-width: 34ch; margin: 0; }
      .wk-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 20px; }
      .wk-chips span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 13px; border: 2px solid var(--ink); border-radius: var(--r-pill); background: var(--paper); font-size: 13.5px; font-weight: 700; }
      .wk-chips i { color: var(--blue); }
      .wk-batches { margin-top: 24px; background: var(--ink); color: var(--paper); border-radius: var(--r-md); padding: 15px 17px; display: grid; gap: 5px; font-size: 14px; }
      .wk-batches b { font-family: var(--f-mono) !important; font-size: 11.5px; letter-spacing: .07em; text-transform: uppercase; color: #7fa9ff; }
      .wk-batches i { font-style: normal; font-weight: 700; margin-right: 6px; }
      .wk-foot { margin-top: 22px; font-size: 13.5px; color: var(--ink-soft); line-height: 1.7; }
      .wk-foot a { color: var(--blue); font-weight: 700; text-decoration: none; }

      .wk-consent { display: flex; gap: 14px; align-items: flex-start; padding: 18px; border: 2px solid var(--ink); border-radius: var(--r-md); background: var(--paper); cursor: pointer; font-size: 1.02rem; line-height: 1.45; font-weight: 500; transition: background .15s; }
      .wk-consent:hover { background: var(--blue-tint); }
      .wk-consent input { flex: none; width: 26px; height: 26px; margin: 1px 0 0; accent-color: var(--blue); }

      .wk-done { text-align: center; align-items: center; }
      .wk-tick { width: 92px; height: 92px; border-radius: 50%; background: var(--blue); color: var(--paper); display: inline-flex; align-items: center; justify-content: center; font-size: 42px; margin: 0 auto 18px; box-shadow: 0 0 0 10px var(--blue-tint); animation: wkPop .6s cubic-bezier(.2, 1.6, .4, 1); }
      @keyframes wkPop { from { transform: scale(.2); opacity: 0; } to { transform: none; opacity: 1; } }
      .wk-done h2 { font-size: clamp(1.7rem, 6.2vw, 2.6rem); line-height: 1.12; max-width: 16ch; margin-left: auto; margin-right: auto; }
      .wk-done .wk-done-sub { font-size: 1rem; max-width: 34ch; margin: 12px auto 0; }
      .wk-done p { color: var(--ink-soft); font-size: 1.12rem; line-height: 1.5; margin: 10px auto 0; max-width: 32ch; }
      .wk-done .wk-chips { justify-content: center; }
      .wk-done .wk-batches { text-align: left; width: 100%; max-width: 440px; }
      .wk-review { margin-top: 26px; width: 100%; max-width: 640px; display: grid; grid-template-columns: 1fr auto; gap: 22px; align-items: center; text-align: left; padding: 22px; background: var(--paper); border: 2px solid var(--ink); border-radius: var(--r-lg); box-shadow: 8px 8px 0 var(--blue); }
      .wk-review-tag { display: inline-flex; align-items: center; gap: 6px; font-family: var(--f-mono) !important; font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--blue); }
      .wk-review-tag i { color: #f5b301; }
      .wk-review h3 { font-family: var(--f-display) !important; font-size: clamp(1.4rem, 5vw, 1.9rem); font-weight: 800; letter-spacing: -.025em; line-height: 1.1; margin: 8px 0 8px; }
      .wk-review h3 em { font-style: normal; background: var(--blue); color: var(--paper); padding: 0 .14em .03em; border-radius: .18em; box-shadow: 0 .06em 0 var(--ink); }
      .wk-done .wk-review p { margin: 0 0 16px; font-size: 1rem; max-width: none; text-align: left; }
      .wk-review .wk-btn { min-height: 50px; padding: 0 22px; font-size: 1rem; text-decoration: none; }
      .wk-review-qr { display: block; text-align: center; text-decoration: none; color: var(--ink); }
      .wk-review-qr img { width: 190px; height: 190px; border: 2px solid var(--ink); border-radius: var(--r-md); background: #fff; padding: 6px; }
      .wk-review-qr span { display: block; margin-top: 8px; font-family: var(--f-mono) !important; font-size: 12px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
      @media (max-width: 560px) { .wk-review { grid-template-columns: 1fr; padding: 18px; justify-items: center; text-align: center; } .wk-review-txt { order: 1; } .wk-review-qr { order: 2; } .wk-done .wk-review p { text-align: center; } .wk-review-qr img { width: 210px; height: 210px; } }
      .wk-confetti { position: fixed; inset: 0; pointer-events: none; z-index: 50; overflow: hidden; }
      .wk-confetti span { position: absolute; top: -20px; width: 10px; height: 16px; border-radius: 2px; opacity: .95; animation: wkFall linear forwards; }
      @keyframes wkFall { to { transform: translate3d(var(--dx), 112vh, 0) rotate(var(--rot)); opacity: 1; } }
      .wk-hp { position: absolute; left: -9999px; }
      @media (prefers-reduced-motion: reduce) { .wk-q.on, .wk-pick.on, .wk-tick, .wk-3d, .wk-err.show { animation: none; } .wk-confetti { display: none; } }
      @media (max-width: 420px) { .wk-call span { display: none; } .wk-top img { height: 30px; } }
    </style>
  </head>
  <body class="wk-body">
<?php require __DIR__ . '/inc/partials/gtm-body.php'; ?>
    <header class="wk-top">
      <div class="wk-top-in">
        <a href="/" aria-label="Codeksha home"><img src="/assets/loc/img/codeksha-logo.png" alt="Codeksha" width="102" height="40"></a>
        <span class="wk-top-sp"></span>
        <span class="wk-count" id="wkCount" aria-live="polite"></span>
        <button type="button" class="wk-back" id="wkBack" hidden aria-label="Go back one question"><i class="fa-solid fa-arrow-up"></i> Back</button>
        <a class="wk-call" href="tel:+916355559016" aria-label="Call Codeksha"><i class="fa-solid fa-phone"></i> <span>+91 63555 59016</span></a>
      </div>
      <div class="wk-prog" aria-hidden="true"><div class="wk-prog-bar zero" id="wkBar"></div></div>
    </header>

    <main class="wk-stage">
      <form id="wkForm" method="post" action="/submit" novalidate autocomplete="on">
        <?php $ck_form_type = 'walkin'; require __DIR__ . '/inc/form-fields.php'; ?>

        <!-- 0 · WELCOME -->
        <section class="wk-q wk-hero on fwd" data-q="welcome" data-type="welcome">
          <svg class="wk-3d" viewBox="0 0 240 210" width="150" height="131" role="img" aria-label="Graduation cap" xmlns="http://www.w3.org/2000/svg">
            <defs>
              <linearGradient id="cTop" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#5b97ff"/><stop offset=".55" stop-color="#1766FF"/><stop offset="1" stop-color="#0A47C2"/></linearGradient>
              <linearGradient id="cSideL" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#0A47C2"/><stop offset="1" stop-color="#083a9c"/></linearGradient>
              <linearGradient id="cSideR" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#062c78"/><stop offset="1" stop-color="#0a3a96"/></linearGradient>
              <linearGradient id="cBase" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1766FF"/><stop offset="1" stop-color="#062c78"/></linearGradient>
              <linearGradient id="cTas" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#ffe27a"/><stop offset=".5" stop-color="#FFD43B"/><stop offset="1" stop-color="#e0a800"/></linearGradient>
              <radialGradient id="cShine" cx=".3" cy=".25" r=".7"><stop offset="0" stop-color="#fff" stop-opacity=".55"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
              <filter id="cBlur" x="-30%" y="-100%" width="160%" height="300%"><feGaussianBlur stdDeviation="7"/></filter>
            </defs>
            <ellipse cx="120" cy="190" rx="78" ry="10" fill="#0A47C2" opacity=".28" filter="url(#cBlur)"/>
            <path d="M62 104 V146 Q120 184 178 146 V104 L120 128 Z" fill="url(#cBase)" stroke="#000" stroke-width="3" stroke-linejoin="round"/>
            <path d="M62 104 V146 Q90 163 120 168 V128 Z" fill="#fff" opacity=".1"/>
            <path d="M18 80 L120 120 V134 L18 94 Z" fill="url(#cSideL)" stroke="#000" stroke-width="3" stroke-linejoin="round"/>
            <path d="M222 80 L120 120 V134 L222 94 Z" fill="url(#cSideR)" stroke="#000" stroke-width="3" stroke-linejoin="round"/>
            <path d="M120 38 L222 80 L120 120 L18 80 Z" fill="url(#cTop)" stroke="#000" stroke-width="3" stroke-linejoin="round"/>
            <path d="M120 38 L222 80 L120 120 L18 80 Z" fill="url(#cShine)"/>
            <path d="M120 52 L196 80 L120 108 L44 80 Z" fill="none" stroke="#fff" stroke-opacity=".28" stroke-width="2" stroke-linejoin="round"/>
            <circle cx="120" cy="80" r="7" fill="#FFD43B" stroke="#000" stroke-width="3"/>
            <path d="M120 80 L196 98 V138" fill="none" stroke="#000" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M120 80 L196 98 V138" fill="none" stroke="url(#cTas)" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M188 136 H204 L208 168 H184 Z" fill="url(#cTas)" stroke="#000" stroke-width="3" stroke-linejoin="round"/>
            <path d="M191 140 L190 164 M196 140 V166 M201 140 L202 164" stroke="#b78500" stroke-width="2" stroke-linecap="round"/>
            <ellipse cx="196" cy="136" rx="9" ry="4" fill="#ffe27a" stroke="#000" stroke-width="3"/>
          </svg>
          <h1>Welcome to <span>Codeksha</span></h1>
          <p>Thanks for visiting our Rajkot office. A few quick questions and our counsellor will know exactly how to help you.</p>
          <div class="wk-chips"><span><i class="fa-regular fa-clock"></i> About 1 minute</span><span><i class="fa-solid fa-hand-pointer"></i> Mostly just taps</span><span><i class="fa-solid fa-lock"></i> Your details stay private</span></div>
          <div class="wk-act">
            <button type="button" class="wk-btn pri big" data-start>Let's start <i class="fa-solid fa-arrow-right"></i></button>
            <span class="wk-hintkey">press <kbd>Enter</kbd></span>
          </div>
          <div class="wk-batches"><b>Batch timings &middot; Monday to Friday</b><span><i>Morning</i> 7&ndash;9 AM &middot; 8&ndash;10 AM &middot; 9&ndash;11 AM</span><span><i>Evening</i> 6&ndash;8 PM &middot; 7&ndash;9 PM &middot; 8&ndash;10 PM</span></div>
        </section>

        <!-- 1 · NAME -->
        <section class="wk-q" data-q="name" data-type="text" data-req data-title="First things first, what's your <em>full name</em>?">
          <div class="wk-qh"><span class="wk-qn"><b class="wk-n"></b><i class="fa-solid fa-arrow-right"></i></span><h2></h2></div>
          <div class="wk-body-q">
            <input class="wk-in" type="text" id="wkName" name="name" maxlength="100" autocomplete="name" autocapitalize="words" placeholder="Type your name here" enterkeyhint="next" aria-label="Your full name">
            <div class="wk-err" role="alert"></div>
            <div class="wk-act"><button type="button" class="wk-btn pri" data-ok>OK <i class="fa-solid fa-check"></i></button><span class="wk-hintkey">press <kbd>Enter</kbd></span></div>
          </div>
        </section>

        <!-- 2 · PHONE -->
        <section class="wk-q" data-q="phone" data-type="text" data-req data-title="Nice to meet you, <em>{name}</em>! What's your mobile number?">
          <div class="wk-qh"><span class="wk-qn"><b class="wk-n"></b><i class="fa-solid fa-arrow-right"></i></span><h2></h2></div>
          <p class="wk-sub">Our counsellor will use it to call you back with fees and batch details.</p>
          <div class="wk-body-q">
            <input class="wk-in" type="tel" id="wkPhone" name="phone" inputmode="numeric" pattern="[0-9]*" autocomplete="tel-national" placeholder="9876543210" enterkeyhint="next" aria-label="Your mobile number">
            <div class="wk-err" role="alert"></div>
            <div class="wk-act"><button type="button" class="wk-btn pri" data-ok>OK <i class="fa-solid fa-check"></i></button><span class="wk-hintkey">press <kbd>Enter</kbd></span></div>
          </div>
        </section>

        <!-- 3 · EMAIL -->
        <section class="wk-q" data-q="email" data-type="text" data-req data-title="And your <em>email</em>, {name}?">
          <div class="wk-qh"><span class="wk-qn"><b class="wk-n"></b><i class="fa-solid fa-arrow-right"></i></span><h2></h2></div>
          <p class="wk-sub">We'll only use it to send your course details.</p>
          <div class="wk-body-q">
            <input class="wk-in" type="email" id="wkEmail" name="email" maxlength="190" inputmode="email" autocomplete="email" autocapitalize="none" spellcheck="false" placeholder="name@example.com" enterkeyhint="next" aria-label="Your email address">
            <div class="wk-err" role="alert"></div>
            <div class="wk-act"><button type="button" class="wk-btn pri" data-ok>OK <i class="fa-solid fa-check"></i></button><span class="wk-hintkey">press <kbd>Enter</kbd></span></div>
          </div>
        </section>

        <!-- 4 · STATUS -->
        <section class="wk-q" data-q="status" data-type="choice" data-req data-title="{name}, what describes you <em>best</em> right now?">
          <div class="wk-qh"><span class="wk-qn"><b class="wk-n"></b><i class="fa-solid fa-arrow-right"></i></span><h2></h2></div>
          <p class="wk-sub">Tap one.</p>
          <div class="wk-body-q">
            <div class="wk-opts" role="radiogroup" aria-label="What describes you best"><?php $opts('status', $statuses); ?></div>
            <div class="wk-err" role="alert"></div>
            <div class="wk-act"><button type="button" class="wk-btn pri" data-ok>OK <i class="fa-solid fa-check"></i></button><span class="wk-hintkey">press <kbd>Enter</kbd></span></div>
          </div>
        </section>

        <!-- 5 · ABOUT (optional) -->
        <section class="wk-q" data-q="about" data-type="text" data-title="Tell us a bit about your <em>studies</em>">
          <div class="wk-qh"><span class="wk-qn"><b class="wk-n"></b><i class="fa-solid fa-arrow-right"></i></span><h2></h2></div>
          <p class="wk-sub">Both optional. This just helps us suggest the right course.</p>
          <div class="wk-body-q wk-pair">
            <div><label class="wk-lab" for="wkQual">Qualification / college</label><input class="wk-in" type="text" id="wkQual" name="qualification" maxlength="150" placeholder="e.g. BCA, 2nd year, RK University" enterkeyhint="next"></div>
            <div><label class="wk-lab" for="wkCity">City / area</label><input class="wk-in" type="text" id="wkCity" name="city" maxlength="100" autocomplete="address-level2" placeholder="e.g. Rajkot, Morbi, Gondal" enterkeyhint="next"></div>
            <div class="wk-act" style="margin-top:4px"><button type="button" class="wk-btn pri" data-ok>OK <i class="fa-solid fa-check"></i></button><button type="button" class="wk-skip" data-skip>Skip</button></div>
          </div>
        </section>

        <!-- 6 · INTEREST -->
        <section class="wk-q" data-q="interest" data-type="multi" data-req data-title="What would you love to <em>learn</em>?">
          <div class="wk-qh"><span class="wk-qn"><b class="wk-n"></b><i class="fa-solid fa-arrow-right"></i></span><h2></h2></div>
          <p class="wk-sub">Pick as many as you like.</p>
          <div class="wk-body-q">
            <div class="wk-opts" role="group" aria-label="Areas you are interested in"><?php $opts('interest', $interests, 'checkbox'); ?></div>
            <div class="wk-err" role="alert"></div>
            <div class="wk-act"><button type="button" class="wk-btn pri" data-ok>Continue <i class="fa-solid fa-arrow-right"></i></button><span class="wk-hintkey">press <kbd>Enter</kbd></span></div>
          </div>
        </section>

        <!-- 7 · COURSE -->
        <section class="wk-q" data-q="course" data-type="choice" data-req data-title="Which course caught your <em>eye</em>?">
          <div class="wk-qh"><span class="wk-qn"><b class="wk-n"></b><i class="fa-solid fa-arrow-right"></i></span><h2></h2></div>
          <p class="wk-sub">Tap one. Not sure yet? Pick the last option and we'll guide you.</p>
          <div class="wk-body-q">
            <div class="wk-opts" id="wkCourses" role="radiogroup" aria-label="Course you are inquiring about">
              <?php $L = range('A', 'Z'); $n = 0; foreach ($courses as $group => $list): ?>
                <div class="wk-gh" data-group="<?= $h($group) ?>"><?= $h($group) ?></div>
                <?php foreach ($list as $c => $dur): ?>
                  <label class="wk-opt" data-group="<?= $h($group) ?>"><input type="radio" name="course" value="<?= $h($c) ?>" data-dur="<?= $h($dur) ?>"><span class="wk-opt-in"><kbd><?= $L[$n++] ?></kbd><b><?= $h($c) ?></b><small><?= $h($dur) ?></small><em class="wk-chk fa-solid fa-check"></em></span></label>
                <?php endforeach; ?>
              <?php endforeach; ?>
              <div class="wk-gh" data-group="_">Not decided?</div>
              <label class="wk-opt" data-group="_"><input type="radio" name="course" value="Not sure yet - need guidance" data-dur=""><span class="wk-opt-in"><kbd><?= $L[$n++] ?></kbd><b>Not sure yet, I need guidance</b><em class="wk-chk fa-solid fa-check"></em></span></label>
            </div>
            <div class="wk-pick" id="wkPick" role="status" aria-live="polite"></div>
            <div class="wk-err" role="alert"></div>
            <div class="wk-act"><button type="button" class="wk-btn pri" data-ok>OK <i class="fa-solid fa-check"></i></button><span class="wk-hintkey">press <kbd>Enter</kbd></span></div>
          </div>
        </section>

        <!-- 8 · GOAL (optional) -->
        <section class="wk-q" data-q="goal" data-type="choice" data-title="What's your big <em>goal</em>?">
          <div class="wk-qh"><span class="wk-qn"><b class="wk-n"></b><i class="fa-solid fa-arrow-right"></i></span><h2></h2></div>
          <p class="wk-sub">Optional, but it helps us advise you better.</p>
          <div class="wk-body-q">
            <div class="wk-opts" role="radiogroup" aria-label="Your goal"><?php $opts('goal', $goals); ?></div>
            <div class="wk-act"><button type="button" class="wk-btn pri" data-ok>OK <i class="fa-solid fa-check"></i></button><span class="wk-hintkey">press <kbd>Enter</kbd></span><button type="button" class="wk-skip" data-skip>Skip</button></div>
          </div>
        </section>

        <!-- 9 · START (optional) -->
        <section class="wk-q" data-q="start" data-type="choice" data-title="When would you like to <em>start</em>?">
          <div class="wk-qh"><span class="wk-qn"><b class="wk-n"></b><i class="fa-solid fa-arrow-right"></i></span><h2></h2></div>
          <p class="wk-sub">No pressure, just a rough idea.</p>
          <div class="wk-body-q">
            <div class="wk-opts" role="radiogroup" aria-label="When you want to start"><?php $opts('start', $starts); ?></div>
            <div class="wk-act"><button type="button" class="wk-btn pri" data-ok>OK <i class="fa-solid fa-check"></i></button><span class="wk-hintkey">press <kbd>Enter</kbd></span><button type="button" class="wk-skip" data-skip>Skip</button></div>
          </div>
        </section>

        <!-- 10 · SOURCE (optional) -->
        <section class="wk-q" data-q="source" data-type="choice" data-title="How did you find <em>Codeksha</em>?">
          <div class="wk-qh"><span class="wk-qn"><b class="wk-n"></b><i class="fa-solid fa-arrow-right"></i></span><h2></h2></div>
          <p class="wk-sub">Just curious!</p>
          <div class="wk-body-q">
            <div class="wk-opts" role="radiogroup" aria-label="How you heard about us"><?php $opts('source', $sources); ?></div>
            <div class="wk-act"><button type="button" class="wk-btn pri" data-ok>OK <i class="fa-solid fa-check"></i></button><span class="wk-hintkey">press <kbd>Enter</kbd></span><button type="button" class="wk-skip" data-skip>Skip</button></div>
          </div>
        </section>

        <!-- 11 · MESSAGE (optional) -->
        <section class="wk-q" data-q="message" data-type="textarea" data-title="Anything you'd like to <em>ask</em> us?">
          <div class="wk-qh"><span class="wk-qn"><b class="wk-n"></b><i class="fa-solid fa-arrow-right"></i></span><h2></h2></div>
          <p class="wk-sub">Fees, timings, placements, anything. Optional.</p>
          <div class="wk-body-q">
            <textarea class="wk-in" id="wkMsg" name="message" maxlength="4000" placeholder="Type your question here" aria-label="Your question"></textarea>
            <div class="wk-act"><button type="button" class="wk-btn pri" data-ok>OK <i class="fa-solid fa-check"></i></button><button type="button" class="wk-skip" data-skip>Skip</button></div>
          </div>
        </section>

        <!-- 12 · CONSENT + SUBMIT -->
        <section class="wk-q" data-q="consent" data-type="consent" data-req data-title="Last step, {name}! Can we <em>contact</em> you?">
          <div class="wk-qh"><span class="wk-qn"><b class="wk-n"></b><i class="fa-solid fa-arrow-right"></i></span><h2></h2></div>
          <div class="wk-body-q">
            <label class="wk-consent" for="wkConsent">
              <input type="checkbox" id="wkConsent" name="consent" value="1">
              <span>Yes, Codeksha may contact me by phone, WhatsApp or email about courses. We never share your details.</span>
            </label>
            <div class="wk-err" role="alert"></div>
            <div class="wk-act"><button type="submit" class="wk-btn pri big" id="wkSubmit">Submit <i class="fa-solid fa-paper-plane"></i></button></div>
            <p class="wk-note" id="wkNote" role="alert"></p>
          </div>
        </section>

        <!-- DONE -->
        <section class="wk-q wk-done" data-q="done" data-type="done" role="status" aria-live="polite">
          <div class="wk-tick"><i class="fa-solid fa-check"></i></div>
          <h2 id="wkDoneTitle">Thank you!</h2>
          <p class="wk-done-sub">Your details are saved. Please take a seat. Our counsellor will be with you shortly.</p>
          <div class="wk-chips" id="wkRecap"></div>
          <div class="wk-review">
            <div class="wk-review-txt">
              <span class="wk-review-tag"><i class="fa-solid fa-star"></i> Bonus offer</span>
              <h3>Add a Google review and get <em>another 5% off</em></h3>
              <p>Scan the QR code with your phone camera, or tap the button to write your review.</p>
              <a class="wk-btn pri" href="https://g.page/r/CTg4Ouxkm-A5EAI/review" target="_blank" rel="noopener">Write a review <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
            </div>
            <a class="wk-review-qr" href="https://g.page/r/CTg4Ouxkm-A5EAI/review" target="_blank" rel="noopener" aria-label="Scan to add a Google review">
              <img src="/assets/loc/img/google-review-qr.png" alt="QR code to add a Google review for Codeksha" width="220" height="220" loading="lazy">
              <span>Scan to review</span>
            </a>
          </div>
          <div class="wk-batches"><b>Batch timings &middot; Monday to Friday</b><span><i>Morning</i> 7&ndash;9 AM &middot; 8&ndash;10 AM &middot; 9&ndash;11 AM</span><span><i>Evening</i> 6&ndash;8 PM &middot; 7&ndash;9 PM &middot; 8&ndash;10 PM</span></div>
                    <p class="wk-foot">Codeksha &middot; A-1110, RK Iconic, Near Sheetal Park, 150 Feet Ring Rd, Rajkot<br><a href="tel:+916355559016">+91 63555 59016</a> &middot; <a href="mailto:info@codeksha.com">info@codeksha.com</a></p>
        </section>
      </form>
    </main>

    <script>
      (function () {
        var form = document.getElementById('wkForm');
        var Qs = [].slice.call(form.querySelectorAll('.wk-q'));
        var order = Qs.filter(function (q) { var t = q.dataset.type; return t !== 'welcome' && t !== 'done'; });   // numbered questions
        var TOTAL = order.length;
        var bar = document.getElementById('wkBar'), count = document.getElementById('wkCount'), backBtn = document.getElementById('wkBack');
        var $ = function (id) { return document.getElementById(id); };
        var cur = 0, busy = false, interestGroup = <?= json_encode($interestGroup) ?>;

        // ---------- validators ----------
        // Mobile number: digits only. Accepts 10 digits, or 0 + 10 digits, or 91 + 10 digits. Returns the 10-digit number in phoneNat.
        var phoneNat = '';
        function phoneError(v) {
          phoneNat = '';
          var d = (v || '').replace(/\D/g, ''), n = d.length, nat, prefixed = false;
          if (!n) return 'Please enter your mobile number.';
          if (n < 10) return 'A mobile number has 10 digits. You have entered ' + n + ', so ' + (10 - n) + ' more to go.';
          if (n === 10) nat = d;
          else if (n === 11 && d.charAt(0) === '0') { nat = d.slice(1); prefixed = true; }
          else if (n === 12 && d.slice(0, 2) === '91') { nat = d.slice(2); prefixed = true; }
          else if (n === 11) return 'You have entered 11 digits, but a mobile number has 10. Please remove the extra digit.';
          else return 'You have entered ' + n + ' digits, but a mobile number has 10. Please check it.';
          if (!/^[6-9]/.test(nat)) return prefixed ? (n === 12 ? 'Your number has 12 digits, so it looks like it starts with the country code 91. The 10-digit number after it must start with 6, 7, 8 or 9.' : 'Your number has 11 digits and starts with 0. The 10 digits after the 0 must start with 6, 7, 8 or 9.') : 'Indian mobile numbers start with 6, 7, 8 or 9.';
          if (/^(\d)\1{9}$/.test(nat) || ['6789012345', '7890123456', '9876543210', '8765432109', '9123456789'].indexOf(nat) >= 0) return 'That does not look like a real mobile number. Please check it.';
          phoneNat = nat;
          return '';
        }

        // Email: proper syntax, a real-looking ending (.com, .in, .org ...), and "did you mean" help for common typos.
        var TLDS = {};
        ('com net org edu gov mil int info biz name pro mobi asia travel jobs aero coop museum xyz online site store tech app dev ai shop blog cloud digital email agency academy school college institute education training solutions services company consulting design studio media news live life world today global zone space website link click top club vip work works fun group team network systems software tools expert guru ninja rocks social city center page one ltd inc llc ' +
          'ac ad ae af ag ai al am ao aq ar as at au aw ax az ba bb bd be bf bg bh bi bj bm bn bo br bs bt bw by bz ca cc cd cf cg ch ci ck cl cm cn co cr cu cv cw cx cy cz de dj dk dm do dz ec ee eg er es et eu fi fj fk fm fo fr ga gd ge gf gg gh gi gl gm gn gp gq gr gs gt gu gw gy hk hm hn hr ht hu id ie il im in io iq ir is it je jm jo jp ke kg kh ki km kn kp kr kw ky kz la lb lc li lk lr ls lt lu lv ly ma mc md me mg mh mk ml mm mn mo mp mq mr ms mt mu mv mw mx my mz na nc ne nf ng ni nl no np nr nu nz om pa pe pf pg ph pk pl pm pn pr ps pt pw py qa re ro rs ru rw sa sb sc sd se sg sh si sk sl sm sn so sr ss st su sv sx sy sz tc td tf tg th tj tk tl tm tn to tr tt tv tw tz ua ug uk us uy uz va vc ve vg vi vn vu wf ws ye yt za zm zw')
          .split(' ').forEach(function (t) { TLDS[t] = 1; });
        var TYPO_TLD = { con: 'com', cmo: 'com', ocm: 'com', vom: 'com', xom: 'com', coom: 'com', comm: 'com', cim: 'com', clm: 'com', cpm: 'com', comn: 'com', cok: 'com', nett: 'net', ney: 'net', ogr: 'org', orgg: 'org' };
        var TYPO_DOMAIN = { 'gmial.com': 'gmail.com', 'gmai.com': 'gmail.com', 'gamil.com': 'gmail.com', 'gmal.com': 'gmail.com', 'gnail.com': 'gmail.com', 'gmil.com': 'gmail.com', 'gmail.co': 'gmail.com', 'gmaill.com': 'gmail.com', 'gimail.com': 'gmail.com', 'gmail.in': 'gmail.com',
          'yaho.com': 'yahoo.com', 'yahooo.com': 'yahoo.com', 'yahoo.co': 'yahoo.com', 'yhoo.com': 'yahoo.com', 'hotmial.com': 'hotmail.com', 'hotmai.com': 'hotmail.com', 'hotnail.com': 'hotmail.com', 'hotmail.co': 'hotmail.com',
          'outlok.com': 'outlook.com', 'outllook.com': 'outlook.com', 'outlook.co': 'outlook.com', 'iclould.com': 'icloud.com', 'icloud.co': 'icloud.com' };
        var emailFix = '';
        function emailError(v) {
          emailFix = '';
          v = (v || '').trim();
          if (!v) return 'Please enter your email address.';
          if (/\s/.test(v)) return "An email address can't have spaces.";
          var at = v.split('@');
          if (at.length < 2) return 'Your email needs an @ sign, like name@gmail.com.';
          if (at.length > 2) return 'An email address can only have one @ sign.';
          var local = at[0], domain = at[1].toLowerCase();
          if (!local) return 'Please type something before the @, like name@gmail.com.';
          if (local.length > 64 || !/^[A-Za-z0-9._%+-]+$/.test(local)) return 'Before the @ you can only use letters, numbers and . _ % + -';
          if (/^\.|\.$|\.\./.test(local)) return 'Please check the dots before the @. An email cannot start or end with a dot, or have two dots in a row.';
          if (!domain) return 'Please type the email provider after the @, like gmail.com.';
          if (domain.indexOf('.') < 0) return 'The part after the @ needs an ending like .com or .in, for example name@gmail.com.';
          var labels = domain.split('.');
          for (var i = 0; i < labels.length; i++) {
            if (!/^[a-z0-9]([a-z0-9-]*[a-z0-9])?$/.test(labels[i])) return 'Please check the part after the @. It can only have letters, numbers and hyphens, separated by single dots.';
          }
          if (TYPO_DOMAIN[domain]) { emailFix = local + '@' + TYPO_DOMAIN[domain]; return 'Did you mean ' + emailFix + '?'; }
          var tld = labels[labels.length - 1];
          if (!/^[a-z]{2,24}$/.test(tld)) return 'The email ending (after the last dot) should be letters only, like .com or .in.';
          if (TYPO_TLD[tld]) { emailFix = local + '@' + labels.slice(0, -1).concat(TYPO_TLD[tld]).join('.'); return 'Did you mean ' + emailFix + '?'; }
          if (!TLDS[tld]) return '".' + tld + '" does not look like a real email ending. Please check it (for example .com, .in or .org).';
          if (labels[labels.length - 2].length < 2 && labels.length === 2) return 'That email provider name looks too short. Please check it.';
          return '';
        }
        var NAME_OK = /^[\p{L}\p{M}]+(?:[\s.'’-]+[\p{L}\p{M}]+)*\.?$/u;
        function nameError(v) {
          v = (v || '').replace(/\s+/g, ' ').trim();
          if (v.length < 2) return 'Please enter your full name.';
          if (/\d/.test(v)) return 'Your name can only have letters, not numbers.';
          if (!NAME_OK.test(v)) return 'Please use letters only (spaces, dots, apostrophes and hyphens are fine).';
          return '';
        }
        function checked(name) { return form.querySelector('input[name="' + name + '"]:checked'); }
        function errorFor(q) {
          switch (q.dataset.q) {
            case 'name': return nameError($('wkName').value);
            case 'phone': return phoneError($('wkPhone').value);
            case 'email': return emailError($('wkEmail').value);
            case 'status': return checked('status') ? '' : 'Please tap one option to continue.';
            case 'interest': return form.querySelector('input[name="interest[]"]:checked') ? '' : 'Please pick at least one.';
            case 'course': return checked('course') ? '' : 'Please choose a course to continue.';
            case 'consent': return $('wkConsent').checked ? '' : 'Please tick the box so we can contact you.';
          }
          return '';
        }
        function showError(q, msg) {
          var e = q.querySelector('.wk-err'); if (!e) return;
          e.className = 'wk-err'; void e.offsetWidth;
          e.innerHTML = msg ? '<i class="fa-solid fa-circle-exclamation"></i><span></span>' : '';
          if (msg) {
            e.querySelector('span').textContent = msg; e.className = 'wk-err show';
            if (emailFix && q.dataset.q === 'email') {
              var b = document.createElement('button'); b.type = 'button'; b.className = 'wk-fix'; b.setAttribute('data-fix', emailFix); b.textContent = 'Yes, use it';
              e.appendChild(b);
            }
          }
        }

        // ---------- helpers ----------
        function firstName() { var n = ($('wkName').value || '').replace(/\s+/g, ' ').trim().split(' ')[0] || ''; return n.charAt(0).toUpperCase() + n.slice(1); }
        function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
        function setTitles() {
          var fn = esc(firstName() || 'there');
          order.forEach(function (q, i) {
            q.querySelector('.wk-n').textContent = i + 1;
            q.querySelector('h2').innerHTML = (q.dataset.title || '').replace(/\{name\}/g, fn);
          });
        }
        function progress(i) {
          var n = Qs[i].dataset.type;
          var idx = order.indexOf(Qs[i]);
          var pct = n === 'done' ? 100 : idx < 0 ? 0 : Math.round(idx / TOTAL * 100);
          bar.style.width = pct + '%'; bar.classList.toggle('zero', pct === 0);
          count.textContent = idx >= 0 ? (idx + 1) + ' / ' + TOTAL : '';
          backBtn.hidden = !(idx > 0);
        }
        // put the courses the visitor asked about first, other groups after
        function arrangeCourses() {
          var box = $('wkCourses'), picked = [].map.call(form.querySelectorAll('input[name="interest[]"]:checked'), function (i) { return interestGroup[i.value]; }).filter(Boolean);
          var groups = [].slice.call(box.querySelectorAll('.wk-gh')).filter(function (g) { return g.dataset.group !== '_'; });
          var rank = function (g) { return picked.indexOf(g.dataset.group) >= 0 ? 0 : 1; };
          groups.sort(function (a, b) { return rank(a) - rank(b); });
          var tail = box.querySelector('.wk-gh[data-group="_"]');
          var L = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', n = 0;
          groups.forEach(function (g) {
            g.classList.toggle('faded', picked.length > 0 && rank(g) === 1);
            box.insertBefore(g, tail);
            [].slice.call(box.querySelectorAll('.wk-opt[data-group="' + g.dataset.group.replace(/"/g, '') + '"]')).forEach(function (o) { box.insertBefore(o, tail); });
          });
          [].forEach.call(box.querySelectorAll('.wk-opt kbd'), function (k) { k.textContent = L.charAt(n++); });
          // letters follow the on-screen order
        }

        // ---------- navigation ----------
        function go(i, dir) {
          if (i < 0 || i >= Qs.length) return;
          setTitles();
          if (Qs[i].dataset.q === 'course') arrangeCourses();
          Qs.forEach(function (q, n) { q.classList.remove('on', 'fwd', 'rev'); if (n === i) q.classList.add('on', dir < 0 ? 'rev' : 'fwd'); });
          cur = i; busy = false;
          progress(i);
          window.scrollTo(0, 0);
          var f = Qs[i].querySelector('input.wk-in, textarea.wk-in');
          if (f) setTimeout(function () { f.focus({ preventScroll: true }); }, 360);
        }
        function next() {
          var q = Qs[cur];
          if (q.dataset.req !== undefined) {
            var msg = errorFor(q);
            if (msg) { showError(q, msg); var f = q.querySelector('input.wk-in'); if (f) f.focus({ preventScroll: true }); return false; }
          }
          showError(q, '');
          if (q.dataset.q === 'phone') $('wkPhone').value = phoneNat;                 // 919824567819 / 09824567819 -> 9824567819
          if (q.dataset.q === 'email') $('wkEmail').value = $('wkEmail').value.trim().toLowerCase();
          if (q.dataset.q === 'name') {   // "riya patel" -> "Riya Patel"
            var nm = $('wkName'); nm.value = nm.value.replace(/\s+/g, ' ').trim().replace(/(^|[\s'’-])(\p{L})/gu, function (m, a, b) { return a + b.toUpperCase(); });
          }
          if (cur < Qs.length - 1) go(cur + 1, 1);
          return true;
        }

        // buttons
        form.addEventListener('click', function (e) {
          var fx = e.target.closest('[data-fix]');
          if (fx) { $('wkEmail').value = fx.getAttribute('data-fix'); emailFix = ''; showError(fx.closest('.wk-q'), ''); next(); return; }
          var b = e.target.closest('[data-start],[data-ok],[data-skip]');
          if (!b) return;
          if (b.hasAttribute('data-start')) go(1, 1); else next();
        });
        backBtn.addEventListener('click', function () { var idx = order.indexOf(Qs[cur]); if (idx > 0) go(cur - 1, -1); });

        // single-choice: show the "great pick" note for courses; the student moves on with OK / Enter
        form.addEventListener('change', function (e) {
          var t = e.target, q = t.closest('.wk-q'); if (!q) return;
          showError(q, '');
          if (t.type === 'radio' && t.name === 'course') {
            var p = $('wkPick'), dur = t.dataset.dur;
            p.innerHTML = '<i class="fa-solid fa-circle-check"></i><span>' + (dur ? 'Great pick! <b>' + esc(t.value) + '</b> &middot; ' + esc(dur) + ' &middot; live classroom in Rajkot' : 'No problem, our counsellor will guide you.') + '</span>';
            p.classList.add('on');
          }
        });
        // keep digits and symbols out of the name field as the visitor types or pastes
        $('wkName').addEventListener('input', function () {
          var clean = this.value.replace(/[^\p{L}\p{M}\s.'’-]/gu, '');
          if (clean !== this.value) { this.value = clean; showError(this.closest('.wk-q'), 'Your name can only have letters, not numbers.'); }
        });
        $('wkName').addEventListener('input', function () { setTitles(); });
        // mobile number: digits only (typed, pasted or autofilled). "+91 98245 67819" becomes 919824567819.
        var ph = $('wkPhone');
        ph.addEventListener('input', function () {
          var raw = ph.value, clean = raw.replace(/\D/g, '').slice(0, 12);
          if (clean !== raw) ph.value = clean;
          // tell them only when something other than digits (or a harmless + / space / dash in a pasted number) was removed
          showError(ph.closest('.wk-q'), /[^\d+\s()-]/.test(raw) ? 'Numbers only, please.' : '');
        });
        $('wkEmail').addEventListener('input', function () { emailFix = ''; showError(this.closest('.wk-q'), ''); });

        // keyboard: Enter = next, A/B/C... = pick that option
        document.addEventListener('keydown', function (e) {
          if (Qs[cur].dataset.type === 'done' || e.ctrlKey || e.metaKey || e.altKey) return;
          var tag = (e.target.tagName || '').toLowerCase(), q = Qs[cur], type = q.dataset.type;
          if (e.key === 'Enter') {
            if (tag === 'textarea' || tag === 'button' || tag === 'a') return;
            if (type === 'welcome') { e.preventDefault(); go(1, 1); }
            else if (type === 'consent') { e.preventDefault(); $('wkSubmit').click(); }
            else { e.preventDefault(); next(); }
            return;
          }
          var isLetter = e.key.length === 1 && /[a-z]/i.test(e.key);
          var typing = tag === 'textarea' || (tag === 'input' && ['radio', 'checkbox'].indexOf(e.target.type) < 0);
          if (isLetter && (type === 'choice' || type === 'multi') && !typing) {
            var i = e.key.toUpperCase().charCodeAt(0) - 65, opts = [].slice.call(q.querySelectorAll('.wk-opt'));
            if (opts[i]) { e.preventDefault(); opts[i].querySelector('input').click(); }
          }
        });

        // ---------- submit ----------
        function confetti() {
          var box = document.createElement('div'); box.className = 'wk-confetti'; document.body.appendChild(box);
          var cols = ['#1766FF', '#7fa9ff', '#FFD43B', '#000', '#fff'];
          for (var k = 0; k < 70; k++) {
            var s = document.createElement('span');
            s.style.left = Math.random() * 100 + 'vw'; s.style.background = cols[k % cols.length];
            s.style.border = '1px solid rgba(0,0,0,.35)';
            s.style.setProperty('--dx', (Math.random() * 200 - 100) + 'px'); s.style.setProperty('--rot', (Math.random() * 900 - 450) + 'deg');
            s.style.animationDuration = (2.2 + Math.random() * 1.8) + 's'; s.style.animationDelay = (Math.random() * .5) + 's';
            box.appendChild(s);
          }
          setTimeout(function () { box.remove(); }, 5200);
        }
        form.addEventListener('submit', function (e) {
          e.preventDefault();
          for (var i = 0; i < order.length; i++) {
            var msg = order[i].dataset.req !== undefined ? errorFor(order[i]) : '';
            if (msg) { go(Qs.indexOf(order[i]), -1); showError(order[i], msg); return; }
          }
          var sub = $('wkSubmit'), note = $('wkNote');
          note.classList.remove('show');
          sub.disabled = true; sub.innerHTML = 'Sending&hellip;';
          fetch('/submit', { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(form) })
            .then(function (r) { return r.json(); })
            .then(function (d) {
              if (d && d.ok) {
                var chips = [], c = checked('course');
                if (c) chips.push('<span><i class="fa-solid fa-graduation-cap"></i> ' + esc(c.value) + '</span>');
                [].forEach.call(form.querySelectorAll('input[name="interest[]"]:checked'), function (i) { chips.push('<span><i class="fa-solid fa-star"></i> ' + esc(i.value) + '</span>'); });
                $('wkRecap').innerHTML = chips.join('');
                $('wkDoneTitle').textContent = 'Thank you, ' + (firstName() || 'friend') + '!';
                go(Qs.length - 1, 1);
                bar.style.width = '100%'; bar.classList.remove('zero'); count.textContent = ''; backBtn.hidden = true;
                confetti();
                setTimeout(function () { if (Qs[cur].dataset.type === 'done') location.reload(); }, 120000);   // ready for the next student (gives time to scan the review QR)
              } else {
                var m = (d && d.message) || 'Something went wrong. Please try again.';
                var target = /phone|mobile|number/i.test(m) ? 'phone' : /email/i.test(m) ? 'email' : /name/i.test(m) ? 'name' : '';
                if (target) { var q = form.querySelector('.wk-q[data-q="' + target + '"]'); go(Qs.indexOf(q), -1); showError(q, m); }
                else { note.textContent = m; note.classList.add('show'); }
              }
            })
            .catch(function () { note.textContent = 'Network error. Please check your connection and try again.'; note.classList.add('show'); })
            .then(function () { sub.disabled = false; sub.innerHTML = 'Submit <i class="fa-solid fa-paper-plane"></i>'; });
        });

        // the anti-spam token expires after 2 hours: refresh an untouched form so a tablet left open keeps working
        setTimeout(function () { if (!$('wkName').value && cur <= 1) location.reload(); }, 90 * 60 * 1000);
        setTitles(); progress(0);
      })();
    </script>
  </body>
</html>
