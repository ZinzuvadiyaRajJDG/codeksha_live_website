<?php @include __DIR__ . '/inc/tracker.php'; /* analytics */ ?>
<?php
// College internship enquiry: a step form (one question per screen, like /walk-in-enquiry/).
// Students pick Online / Offline, answer the college questions, review and submit. The monthly fee is NOT shown
// on the page before submitting: /submit returns it (from inc/internship.php, by mode) and the thank-you screen
// shows the Internship Fee Summary. Saved as form_type "internship" (see inc/form-handler.php), listed in
// /admin/internships.php. Field names are the server contract; do not rename them.
require_once __DIR__ . '/inc/internship.php';
$modes     = ck_intern_modes();
$domains   = ck_intern_domains();
$semesters = ck_intern_semesters();
$startYrs  = ck_intern_start_years();
$endYrs    = ck_intern_end_years();
$h = static fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$modeIcon = [
    'online'  => '<path d="M20 16V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9m16 0H4m16 0 1.28 2.55a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45L4 16"/><path d="m10 9-2 2 2 2"/><path d="m14 9 2 2-2 2"/>',
    'offline' => '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/>',
];
$modeLabels = array_map(static fn($m) => $m['label'], $modes);
$url  = 'https://codeksha.com/college-internship-enquiry/';
$desc = 'Internship in Rajkot for BCA, MCA and other college students. Do an online or offline internship with Codeksha: work on real projects in full stack, digital marketing, SEO, UI/UX or AI, and get a certificate for your resume.';
$ok   = '<div class="wk-act"><button type="button" class="wk-btn pri" data-ok>OK <i class="fa-solid fa-check"></i></button><span class="wk-hintkey">press <kbd>Enter</kbd></span></div>';
$qh   = '<div class="wk-qh"><span class="wk-qn"><b class="wk-n"></b><i class="fa-solid fa-arrow-right"></i></span><h2></h2></div>';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <title>Internship in Rajkot for BCA, MCA &amp; IT Students | Online &amp; Offline | Codeksha</title>
    <meta name="description" content="<?= $h($desc) ?>" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="<?= $url ?>" />
    <meta name="theme-color" content="#1766FF" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Codeksha" />
    <meta property="og:title" content="Internship in Rajkot for BCA, MCA &amp; IT Students | Codeksha" />
    <meta property="og:description" content="<?= $h($desc) ?>" />
    <meta property="og:url" content="<?= $url ?>" />
    <meta property="og:image" content="https://codeksha.com/Images/Codeksha-Logo.png" />
    <meta property="og:locale" content="en_IN" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Internship in Rajkot for BCA, MCA &amp; IT Students | Codeksha" />
    <meta name="twitter:description" content="<?= $h($desc) ?>" />
    <meta name="twitter:image" content="https://codeksha.com/Images/Codeksha-Logo.png" />

    <?php require __DIR__ . '/inc/partials/head.php'; ?>

    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebPage', '@id' => $url . '#webpage', 'url' => $url,
                'name' => 'Internship in Rajkot for BCA, MCA & IT Students | Codeksha', 'description' => $desc, 'inLanguage' => 'en-IN',
                'isPartOf' => ['@type' => 'WebSite', 'name' => 'Codeksha', 'url' => 'https://codeksha.com/'],
                'breadcrumb' => ['@id' => $url . '#breadcrumb'],
            ],
            [
                '@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://codeksha.com/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Internship Form for College Students', 'item' => $url],
                ],
            ],
            [
                '@type' => 'Service', 'name' => 'College Internship Program', 'serviceType' => 'Internship',
                'description' => 'Online and offline internships for college students: ' . implode(', ', $domains) . '.',
                'provider' => ['@type' => 'EducationalOrganization', 'name' => 'Codeksha', 'url' => 'https://codeksha.com/', 'telephone' => '+91-6355559016',
                    'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'A-1110, RK Iconic, Near Sheetal Park, 150 Feet Ring Rd', 'addressLocality' => 'Rajkot', 'addressRegion' => 'Gujarat', 'addressCountry' => 'IN']],
                'areaServed' => 'IN', 'audience' => ['@type' => 'EducationalAudience', 'educationalRole' => 'student'],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
    </script>

    <style>
      /* Step form in the walk-in design (tokens from /assets/loc/styles.css). */
      html { scroll-behavior: auto; }
      .wk-body { margin: 0; min-height: 100vh; min-height: 100dvh; display: flex; flex-direction: column; background: var(--blue-mist); font-family: var(--f-body) !important; color: var(--ink); -webkit-text-size-adjust: 100%; overflow-x: hidden; overflow-x: clip; }
      .wk-body *:not(i):not(em) { font-family: var(--f-body); }
      .wk-body h1, .wk-body h2, .wk-body h3 { font-family: var(--f-display) !important; }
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

      /* stage: one question at a time */
      .wk-stage { flex: 1; width: 100%; max-width: 860px; margin: 0 auto; box-sizing: border-box; padding: 0 16px calc(28px + env(safe-area-inset-bottom, 0px)); display: flex; }
      #icForm { flex: 1; display: flex; flex-direction: column; min-width: 0; }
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
      .wk-sub { margin: 8px 0 0; color: var(--ink-soft); font-size: clamp(.98rem, 3.4vw, 1.12rem); line-height: 1.5; }
      .wk-body-q { margin-top: clamp(20px, 4vh, 34px); }

      /* big underline inputs + selects */
      .wk-in { width: 100%; box-sizing: border-box; display: block; border: 0; border-bottom: 3px solid var(--ink); border-radius: 0; background: transparent; padding: 10px 0 12px; font: inherit; font-weight: 700; font-size: clamp(1.45rem, 6vw, 2.1rem); color: var(--ink); caret-color: var(--blue); outline: none; transition: border-color .2s; -webkit-appearance: none; appearance: none; }
      .wk-in::placeholder { color: rgba(0, 0, 0, .26); font-weight: 500; }
      .wk-in:focus { border-bottom-color: var(--blue); }
      select.wk-in { cursor: pointer; padding-right: 40px; text-overflow: ellipsis; background: transparent url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%231766FF' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat right 4px center / 26px; }
      select.wk-in.empty { color: rgba(0, 0, 0, .3); font-weight: 500; }
      select.wk-in option { color: var(--ink); font-weight: 500; font-size: 1rem; }
      .wk-pair { display: grid; gap: 22px; }
      @media (min-width: 600px) { .wk-pair.two { grid-template-columns: 1fr 1fr; gap: 28px; } }
      .wk-lab { display: block; font-family: var(--f-mono) !important; font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--ink-soft); margin-bottom: 2px; }

      /* mode cards */
      .ic-modes { display: grid; gap: 14px; grid-template-columns: 1fr; }
      @media (min-width: 600px) { .ic-modes { grid-template-columns: 1fr 1fr; } }
      .ic-mode { position: relative; display: block; cursor: pointer; -webkit-tap-highlight-color: transparent; }
      .ic-mode input { position: absolute; opacity: 0; inset: 0; width: 100%; height: 100%; margin: 0; cursor: pointer; z-index: 1; }
      .ic-mode-in { position: relative; display: flex; flex-direction: column; gap: 10px; height: 100%; box-sizing: border-box; padding: 20px 20px 22px; border: 2px solid var(--ink); border-radius: var(--r-lg); background: var(--paper); transition: background .2s, color .2s, transform .25s cubic-bezier(.2, .8, .2, 1), box-shadow .25s; user-select: none; }
      .ic-mode-ic { width: 54px; height: 54px; border-radius: 14px; border: 2px solid var(--ink); background: var(--blue-tint); color: var(--blue); display: inline-flex; align-items: center; justify-content: center; transition: background .2s, color .2s; }
      .ic-mode-ic svg { width: 28px; height: 28px; }
      .ic-mode-in b { font-family: var(--f-display) !important; font-size: 1.35rem; font-weight: 800; letter-spacing: -.02em; line-height: 1.15; }
      .ic-mode-in p { margin: 0; font-size: .98rem; line-height: 1.45; color: var(--ink-soft); transition: color .2s; }
      .ic-mode-in kbd { position: absolute; top: 16px; right: 54px; display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border: 2px solid var(--ink); border-radius: 7px; font-size: 12px; font-weight: 700; background: var(--paper); color: var(--ink); }
      .ic-tick { position: absolute; top: 14px; right: 16px; width: 30px; height: 30px; border-radius: 50%; border: 2px solid var(--ink); background: var(--paper); color: var(--blue); display: inline-flex; align-items: center; justify-content: center; font-size: 14px; }
      .ic-tick i { opacity: 0; transform: scale(.4); transition: opacity .15s, transform .25s cubic-bezier(.2, 1.6, .4, 1); }
      .ic-mode:hover .ic-mode-in { background: var(--blue-tint); transform: translateY(-3px); box-shadow: 0 5px 0 var(--ink); }
      .ic-mode input:checked + .ic-mode-in { background: var(--blue); color: var(--paper); transform: translateY(-3px); box-shadow: 0 6px 0 var(--ink); }
      .ic-mode input:checked + .ic-mode-in p { color: rgba(255, 255, 255, .86); }
      .ic-mode input:checked + .ic-mode-in .ic-mode-ic { background: var(--paper); color: var(--blue); }
      .ic-mode input:checked + .ic-mode-in .ic-tick i { opacity: 1; transform: none; }
      .ic-mode input:focus-visible + .ic-mode-in { outline: 3px solid var(--blue); outline-offset: 4px; }
      @media (hover: none) { .ic-mode-in kbd { display: none; } .ic-mode:hover .ic-mode-in { transform: none; box-shadow: none; background: var(--paper); } .ic-mode input:checked + .ic-mode-in { background: var(--blue); transform: translateY(-3px); box-shadow: 0 6px 0 var(--ink); } .wk-hintkey { display: none !important; } }

      /* review list */
      .ic-review { margin: 0; border: 2px solid var(--ink); border-radius: var(--r-lg); background: var(--paper); overflow: hidden; }
      .ic-review div { display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-top: 2px dashed var(--blue-tint); }
      .ic-review div:first-child { border-top: 0; }
      .ic-review dt { flex: none; width: 38%; font-size: .92rem; color: var(--ink-soft); }
      .ic-review dd { margin: 0; flex: 1; min-width: 0; font-weight: 700; overflow-wrap: anywhere; }
      .ic-edit { flex: none; border: 0; background: none; padding: 6px 4px; color: var(--blue); font: inherit; font-size: 13.5px; font-weight: 700; text-decoration: underline; text-underline-offset: 3px; cursor: pointer; }
      @media (max-width: 480px) { .ic-review div { flex-wrap: wrap; gap: 2px 10px; } .ic-review dt { width: auto; flex: 1 1 100%; font-size: .85rem; } }

      /* actions */
      .wk-act { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 18px; margin-top: clamp(22px, 4vh, 34px); }
      .wk-btn { min-height: 56px; padding: 0 30px; border: 0; border-radius: var(--r-pill); font: inherit; font-size: 1.05rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none; transition: transform .25s cubic-bezier(.2, .8, .2, 1), box-shadow .25s; }
      .wk-btn.pri { background: var(--blue); color: var(--paper); box-shadow: 0 10px 24px -10px rgba(23, 102, 255, .8), inset 0 -3px 0 rgba(0, 0, 0, .18); }
      .wk-btn.pri:hover { transform: translateY(-2px); }
      .wk-btn.pri:active { transform: scale(.98); }
      .wk-btn.pri:disabled { opacity: .65; cursor: wait; transform: none; }
      .wk-btn.big { min-height: 62px; padding: 0 38px; font-size: 1.15rem; }
      .wk-btn.sec { background: var(--paper); color: var(--ink); border: 2px solid var(--ink); }
      .wk-btn.sec:hover { background: var(--ink); color: var(--paper); }
      .wk-hintkey { font-size: 13px; color: var(--ink-soft); }
      .wk-hintkey kbd { display: inline-block; padding: 1px 7px; border: 2px solid var(--ink); border-radius: 6px; font-size: 11px; font-weight: 700; background: var(--paper); color: var(--ink); }
      .ic-privacy { font-size: 13.5px; color: var(--ink-soft); display: inline-flex; gap: 6px; align-items: center; }
      .ic-privacy i { color: var(--blue); }

      /* errors */
      .wk-err { display: none; margin-top: 12px; color: #d92d20; font-size: 15px; font-weight: 700; }
      .wk-err.show { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; animation: wkShake .4s; }
      .wk-err i { font-size: 14px; }
      @keyframes wkShake { 0%, 100% { transform: none; } 20% { transform: translateX(-7px); } 40% { transform: translateX(7px); } 60% { transform: translateX(-4px); } 80% { transform: translateX(4px); } }
      .wk-fix { margin-left: 8px; padding: 6px 14px; border: 2px solid var(--ink); border-radius: var(--r-pill); background: var(--blue); color: var(--paper); font: inherit; font-size: 13.5px; font-weight: 700; cursor: pointer; }
      .wk-note { margin-top: 14px; font-size: 15px; font-weight: 700; color: #d92d20; display: none; }
      .wk-note.show { display: block; }

      /* welcome */
      .ic-kicker { display: inline-flex; align-items: center; gap: 8px; font-family: var(--f-mono) !important; font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--blue); }
      .wk-hero h1 { font-size: clamp(2.3rem, 9vw, 4.3rem); font-weight: 800; line-height: 1; letter-spacing: -.04em; margin: 10px 0 14px; }
      .wk-hero h1 span { background: var(--blue); color: var(--paper); padding: 0 .16em .04em; border-radius: .2em; box-shadow: 0 .07em 0 var(--ink); }
      .wk-hero p { color: var(--ink-soft); font-size: clamp(1.05rem, 3.8vw, 1.25rem); line-height: 1.5; max-width: 42ch; margin: 0; }
      .wk-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 20px; }
      .wk-chips span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 13px; border: 2px solid var(--ink); border-radius: var(--r-pill); background: var(--paper); font-size: 13.5px; font-weight: 700; }
      .wk-chips i { color: var(--blue); }

      /* done + fee summary */
      .wk-done { text-align: center; align-items: center; }
      .wk-tick { width: 92px; height: 92px; border-radius: 50%; background: var(--blue); color: var(--paper); display: inline-flex; align-items: center; justify-content: center; font-size: 42px; margin: 0 auto 18px; box-shadow: 0 0 0 10px var(--blue-tint); animation: wkPop .6s cubic-bezier(.2, 1.6, .4, 1); }
      @keyframes wkPop { from { transform: scale(.2); opacity: 0; } to { transform: none; opacity: 1; } }
      .wk-done h2 { font-size: clamp(1.7rem, 6.2vw, 2.6rem); line-height: 1.12; max-width: 18ch; margin-left: auto; margin-right: auto; }
      .wk-done > p { color: var(--ink-soft); font-size: 1.1rem; line-height: 1.5; margin: 12px auto 0; max-width: 40ch; }
      .ic-fee { margin: 28px auto 0; width: 100%; max-width: 520px; box-sizing: border-box; text-align: left; padding: 22px; background: var(--paper); border: 2px solid var(--ink); border-radius: var(--r-lg); box-shadow: 8px 8px 0 var(--blue); animation: qFwd .5s .25s cubic-bezier(.2, .8, .2, 1) both; }
      .ic-fee-tag { display: inline-flex; align-items: center; gap: 8px; font-family: var(--f-mono) !important; font-size: 12px; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; color: var(--blue); }
      .ic-fee h3 { font-size: clamp(1.35rem, 4.6vw, 1.7rem); font-weight: 800; letter-spacing: -.025em; line-height: 1.1; margin: 6px 0 12px; }
      .ic-rows { margin: 0; display: grid; }
      .ic-row { display: flex; justify-content: space-between; align-items: baseline; gap: 16px; padding: 12px 0; border-top: 2px dashed var(--blue-tint); }
      .ic-row dt { font-size: .95rem; color: var(--ink-soft); flex: none; }
      .ic-row dd { margin: 0; text-align: right; font-weight: 700; font-size: 1.02rem; min-width: 0; overflow-wrap: anywhere; }
      .ic-row.fee { align-items: center; }
      .ic-amt { display: inline-flex; align-items: baseline; gap: 4px; background: var(--ink); color: var(--paper); border-radius: var(--r-md); padding: 6px 14px; }
      .ic-amt strong { font-family: var(--f-display) !important; font-size: clamp(1.5rem, 5.4vw, 1.9rem); font-weight: 800; letter-spacing: -.02em; color: var(--paper); }
      .ic-amt span { font-family: var(--f-mono) !important; font-size: 12.5px; font-weight: 700; color: #7fa9ff; }
      .ic-cert { display: flex; gap: 10px; align-items: center; margin-top: 4px; padding: 12px 14px; border-radius: var(--r-md); background: var(--blue-tint); font-weight: 700; font-size: .98rem; }
      .ic-cert i { color: var(--blue); font-size: 1.1rem; }
      .ic-fine { margin: 12px 0 0; font-size: 13.5px; color: var(--ink-soft); line-height: 1.5; }
      .wk-done .wk-act { justify-content: center; }
      .wk-foot { margin-top: 22px; font-size: 13.5px; color: var(--ink-soft); line-height: 1.7; }
      .wk-foot a { color: var(--blue); font-weight: 700; text-decoration: none; }
      .wk-confetti { position: fixed; inset: 0; pointer-events: none; z-index: 50; overflow: hidden; }
      .wk-confetti span { position: absolute; top: -20px; width: 10px; height: 16px; border-radius: 2px; opacity: .95; animation: wkFall linear forwards; }
      @keyframes wkFall { to { transform: translate3d(var(--dx), 112vh, 0) rotate(var(--rot)); opacity: 1; } }

      @media (prefers-reduced-motion: reduce) { .wk-q.on, .wk-tick, .wk-err.show, .ic-fee { animation: none; } .wk-confetti { display: none; } }
      @media (max-width: 420px) { .wk-call span { display: none; } .wk-top img { height: 30px; } .ic-fee { padding: 18px 16px; box-shadow: 6px 6px 0 var(--blue); } .ic-row { flex-wrap: wrap; gap: 4px 12px; } .ic-row.fee { flex-wrap: nowrap; } .wk-btn.big { width: 100%; } }
    </style>
  </head>
  <body class="wk-body">
<?php require __DIR__ . '/inc/partials/gtm-body.php'; ?>
    <header class="wk-top">
      <div class="wk-top-in">
        <a href="/" aria-label="Codeksha home"><img src="/assets/loc/img/codeksha-logo.png" alt="Codeksha" width="102" height="40"></a>
        <span class="wk-top-sp"></span>
        <span class="wk-count" id="icCount" aria-live="polite"></span>
        <button type="button" class="wk-back" id="icBack" hidden aria-label="Go back one question"><i class="fa-solid fa-arrow-up"></i> Back</button>
        <a class="wk-call" href="tel:+916355559016" aria-label="Call Codeksha"><i class="fa-solid fa-phone"></i> <span>+91 63555 59016</span></a>
      </div>
      <div class="wk-prog" aria-hidden="true"><div class="wk-prog-bar zero" id="icBar"></div></div>
    </header>

    <main class="wk-stage">
      <form id="icForm" class="wk-form" method="post" action="/submit" novalidate autocomplete="on">
        <?php $ck_form_type = 'internship'; require __DIR__ . '/inc/form-fields.php'; ?>

        <!-- 0 · WELCOME -->
        <section class="wk-q wk-hero on fwd" data-q="welcome" data-type="welcome">
          <span class="ic-kicker"><i class="fa-solid fa-graduation-cap"></i> Get work experience before you graduate</span>
          <h1>Internship Form for <span>College</span> Students</h1>
          <p>Want real work experience on your resume before you finish college? Do your internship with Codeksha, from home or at our Rajkot office, and build projects you can show in interviews.</p>
          <div class="wk-chips"><span><i class="fa-solid fa-diagram-project"></i> Real projects for your portfolio</span><span><i class="fa-solid fa-user-tie"></i> Guidance from mentors</span><span><i class="fa-solid fa-award"></i> Certificate for your resume</span><span><i class="fa-regular fa-clock"></i> About 1 minute</span></div>
          <div class="wk-act">
            <button type="button" class="wk-btn pri big" data-start>Let's start <i class="fa-solid fa-arrow-right"></i></button>
            <span class="wk-hintkey">press <kbd>Enter</kbd></span>
          </div>
        </section>

        <!-- 1 · MODE -->
        <section class="wk-q" data-q="mode" data-type="choice" data-req data-title="How would you like to do your <em>internship</em>?">
          <?= $qh ?>
          <p class="wk-sub">Pick the one that fits your college timetable.</p>
          <div class="wk-body-q">
            <div class="ic-modes" role="radiogroup" aria-label="Internship mode">
              <?php $L = 'AB'; $n = 0; foreach ($modes as $k => $m): ?>
                <label class="ic-mode">
                  <input type="radio" name="mode" value="<?= $h($k) ?>" aria-describedby="icModeDesc-<?= $h($k) ?>">
                  <span class="ic-mode-in">
                    <span class="ic-mode-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $modeIcon[$k] ?></svg></span>
                    <b><?= $h($m['label']) ?></b>
                    <p id="icModeDesc-<?= $h($k) ?>"><?= $h($m['desc']) ?></p>
                    <kbd aria-hidden="true"><?= $L[$n++] ?></kbd>
                    <span class="ic-tick" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                  </span>
                </label>
              <?php endforeach; ?>
            </div>
            <div class="wk-err" role="alert"></div>
            <?= $ok ?>
          </div>
        </section>

        <!-- 2 · NAME -->
        <section class="wk-q" data-q="name" data-type="text" data-req data-title="What's your <em>full name</em>?">
          <?= $qh ?>
          <div class="wk-body-q">
            <input class="wk-in" type="text" id="icName" name="name" maxlength="100" autocomplete="name" autocapitalize="words" placeholder="Type your name here" enterkeyhint="next" aria-label="Your full name">
            <div class="wk-err" role="alert"></div>
            <?= $ok ?>
          </div>
        </section>

        <!-- 3 · PHONE -->
        <section class="wk-q" data-q="phone" data-type="text" data-req data-title="Nice to meet you, <em>{name}</em>! Your mobile number?">
          <?= $qh ?>
          <p class="wk-sub">We will call you to explain the internship and your next steps.</p>
          <div class="wk-body-q">
            <input class="wk-in" type="tel" id="icPhone" name="phone" inputmode="numeric" autocomplete="tel-national" placeholder="9876543210" enterkeyhint="next" aria-label="Your mobile number">
            <div class="wk-err" role="alert"></div>
            <?= $ok ?>
          </div>
        </section>

        <!-- 4 · EMAIL -->
        <section class="wk-q" data-q="email" data-type="text" data-req data-title="And your <em>email address</em>?">
          <?= $qh ?>
          <p class="wk-sub">We will send your internship details here.</p>
          <div class="wk-body-q">
            <input class="wk-in" type="email" id="icEmail" name="email" maxlength="190" inputmode="email" autocomplete="email" autocapitalize="none" spellcheck="false" placeholder="name@example.com" enterkeyhint="next" aria-label="Your email address">
            <div class="wk-err" role="alert"></div>
            <?= $ok ?>
          </div>
        </section>

        <!-- 5 · COLLEGE -->
        <section class="wk-q" data-q="college" data-type="text" data-req data-title="Which <em>college</em> do you study at?">
          <?= $qh ?>
          <div class="wk-body-q">
            <input class="wk-in" type="text" id="icCollege" name="college" maxlength="150" autocomplete="organization" placeholder="e.g. Marwadi University, Rajkot" enterkeyhint="next" aria-label="College name">
            <div class="wk-err" role="alert"></div>
            <?= $ok ?>
          </div>
        </section>

        <!-- 6 · SEMESTER -->
        <section class="wk-q" data-q="semester" data-type="select" data-req data-title="Which <em>semester</em> are you in right now?">
          <?= $qh ?>
          <div class="wk-body-q">
            <select class="wk-in empty" id="icSem" name="semester" aria-label="Current semester">
              <option value="">Select semester</option>
              <?php foreach ($semesters as $s): ?><option value="<?= $h($s) ?>"><?= $h($s) ?></option><?php endforeach; ?>
            </select>
            <div class="wk-err" role="alert"></div>
            <?= $ok ?>
          </div>
        </section>

        <!-- 7 · BRANCH -->
        <section class="wk-q" data-q="branch" data-type="text" data-req data-title="Your <em>branch</em> or specialization?">
          <?= $qh ?>
          <div class="wk-body-q">
            <input class="wk-in" type="text" id="icBranch" name="branch" maxlength="120" placeholder="e.g. B.Tech Computer Engineering" enterkeyhint="next" aria-label="Branch or specialization">
            <div class="wk-err" role="alert"></div>
            <?= $ok ?>
          </div>
        </section>

        <!-- 8 · YEARS -->
        <section class="wk-q" data-q="years" data-type="select" data-req data-title="When does your college course <em>start and end</em>?">
          <?= $qh ?>
          <p class="wk-sub">The ending year must be after the starting year.</p>
          <div class="wk-body-q wk-pair two">
            <div><label class="wk-lab" for="icStart">College starting year</label>
              <select class="wk-in empty" id="icStart" name="start_year">
                <option value="">Select year</option>
                <?php foreach ($startYrs as $y): ?><option value="<?= $y ?>"><?= $y ?></option><?php endforeach; ?>
              </select></div>
            <div><label class="wk-lab" for="icEnd">College ending year</label>
              <select class="wk-in empty" id="icEnd" name="end_year">
                <option value="">Select year</option>
                <?php foreach ($endYrs as $y): ?><option value="<?= $y ?>"><?= $y ?></option><?php endforeach; ?>
              </select></div>
          </div>
          <div class="wk-err" role="alert"></div>
          <?= $ok ?>
        </section>

        <!-- 9 · DOMAIN -->
        <section class="wk-q" data-q="domain" data-type="select" data-req data-title="Which skill do you want to <em>build</em>?">
          <?= $qh ?>
          <p class="wk-sub">Pick the domain you want to work in during your internship.</p>
          <div class="wk-body-q">
            <select class="wk-in empty" id="icDomain" name="domain" aria-label="Preferred internship domain">
              <option value="">Select a domain</option>
              <?php foreach ($domains as $d): ?><option value="<?= $h($d) ?>"><?= $h($d) ?></option><?php endforeach; ?>
            </select>
            <div class="wk-err" role="alert"></div>
            <?= $ok ?>
          </div>
        </section>

        <!-- 10 · REVIEW + SUBMIT -->
        <section class="wk-q" data-q="review" data-type="review" data-title="All set, {name}! <em>Check</em> your details">
          <?= $qh ?>
          <p class="wk-sub">Check everything once and tap Edit to change anything. Your monthly internship fee will show right after you submit.</p>
          <div class="wk-body-q">
            <dl class="ic-review" id="icReview"></dl>
            <div class="wk-act">
              <button type="submit" class="wk-btn pri big" id="icSubmit">Submit enquiry <i class="fa-solid fa-paper-plane"></i></button>
              <span class="ic-privacy"><i class="fa-solid fa-lock"></i> We never share your details.</span>
            </div>
            <p class="wk-note" id="icNote" role="alert"></p>
          </div>
        </section>

        <!-- DONE: the fee summary is filled from the server's reply -->
        <section class="wk-q wk-done" data-q="done" data-type="done" role="status" aria-live="polite">
          <div class="wk-tick"><i class="fa-solid fa-check"></i></div>
          <h2 id="icDoneTitle">Thank you!</h2>
          <p>Your internship form is submitted. Our team will call you within one working day to plan your start date and project.</p>
          <div class="ic-fee" id="icFee" hidden>
            <span class="ic-fee-tag"><i class="fa-solid fa-receipt"></i> Internship Fee Summary</span>
            <h3>Your internship plan</h3>
            <dl class="ic-rows">
              <div class="ic-row"><dt>Mode</dt><dd id="icSumMode"></dd></div>
              <div class="ic-row"><dt>Domain</dt><dd id="icSumDomain"></dd></div>
              <div class="ic-row fee"><dt>Monthly fee</dt><dd><span class="ic-amt"><strong id="icSumFee"></strong><span>/ month</span></span></dd></div>
            </dl>
            <div class="ic-cert"><i class="fa-solid fa-award"></i> Internship certificate upon successful completion</div>
            <p class="ic-fine">The fee is charged per month for as long as your internship runs. This is an enquiry only: no payment is taken now.</p>
          </div>
          <div class="wk-act"><a class="wk-btn sec" href="/courses/">Explore our courses <i class="fa-solid fa-arrow-right"></i></a></div>
          <p class="wk-foot">Codeksha &middot; A-1110, RK Iconic, Near Sheetal Park, 150 Feet Ring Rd, Rajkot<br><a href="tel:+916355559016">+91 63555 59016</a> &middot; <a href="mailto:info@codeksha.com">info@codeksha.com</a></p>
        </section>
      </form>
    </main>

    <script>
      (function () {
        var form = document.getElementById('icForm');
        var $ = function (id) { return document.getElementById(id); };
        var Qs = [].slice.call(form.querySelectorAll('.wk-q'));
        var order = Qs.filter(function (q) { var t = q.dataset.type; return t !== 'welcome' && t !== 'done'; });   // numbered steps
        var TOTAL = order.length, cur = 0, backToReview = false;
        var bar = $('icBar'), count = $('icCount'), backBtn = $('icBack');
        var MODE_LABEL = <?= json_encode($modeLabels, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;   // labels only: the fee comes from the server after submit
        var V = window.CKV || {};   // shared validators from /assets/form-validate.js
        function step(key) { return form.querySelector('.wk-q[data-q="' + key + '"]'); }
        function mode() { var m = form.querySelector('input[name="mode"]:checked'); return m ? m.value : ''; }

        // ---------- validation ----------
        var emailFix = '';
        function errorFor(key) {
          switch (key) {
            case 'mode': return mode() ? '' : 'Please choose Online or Offline internship.';
            case 'name': return V.name ? V.name($('icName').value) : ($('icName').value.trim().length < 2 ? 'Please enter your full name.' : '');
            case 'phone': return V.phone ? V.phone($('icPhone').value) : ($('icPhone').value.replace(/\D/g, '').length < 10 ? 'Please enter your 10-digit mobile number.' : '');
            case 'email':
              emailFix = '';
              var m = V.email ? V.email($('icEmail').value, false) : (/^\S+@\S+\.\S+$/.test($('icEmail').value.trim()) ? '' : 'Please enter a valid email address.');
              var dm = /^Did you mean (\S+)\?$/.exec(m || ''); if (dm) emailFix = dm[1];
              return m;
            case 'college': return $('icCollege').value.trim().length < 2 ? 'Please enter your college name.' : '';
            case 'semester': return $('icSem').value ? '' : 'Please choose your current semester.';
            case 'branch': return $('icBranch').value.trim().length < 2 ? 'Please enter your branch or specialization.' : '';
            case 'years':
              var s = +$('icStart').value, e = +$('icEnd').value;
              if (!s) return 'Please choose your college starting year.';
              if (!e) return 'Please choose your college ending year.';
              return e > s ? '' : 'The ending year must be later than the starting year (' + s + ').';
            case 'domain': return $('icDomain').value ? '' : 'Please choose your preferred internship domain.';
          }
          return '';
        }
        function showError(q, msg) {
          var e = q.querySelector('.wk-err'); if (!e) return;
          e.className = 'wk-err'; void e.offsetWidth;
          e.innerHTML = msg ? '<i class="fa-solid fa-circle-exclamation"></i><span></span>' : '';
          if (!msg) return;
          e.querySelector('span').textContent = msg; e.className = 'wk-err show';
          if (emailFix && q.dataset.q === 'email') {
            var b = document.createElement('button'); b.type = 'button'; b.className = 'wk-fix'; b.setAttribute('data-fix', emailFix); b.textContent = 'Yes, use it';
            e.appendChild(b);
          }
        }

        // ---------- helpers ----------
        function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
        function firstName() { var n = ($('icName').value || '').replace(/\s+/g, ' ').trim().split(' ')[0] || ''; return n.charAt(0).toUpperCase() + n.slice(1); }
        function setTitles() {
          var fn = esc(firstName() || 'there');
          order.forEach(function (q, i) { q.querySelector('.wk-n').textContent = i + 1; q.querySelector('h2').innerHTML = (q.dataset.title || '').replace(/\{name\}/g, fn); });
        }
        function progress(i) {
          var idx = order.indexOf(Qs[i]), done = Qs[i].dataset.type === 'done';
          var pct = done ? 100 : idx < 0 ? 0 : Math.round(idx / TOTAL * 100);
          bar.style.width = pct + '%'; bar.classList.toggle('zero', pct === 0);
          count.textContent = idx >= 0 ? (idx + 1) + ' / ' + TOTAL : '';
          backBtn.hidden = !(idx > 0);
        }
        function buildReview() {
          var rows = [
            ['Mode', MODE_LABEL[mode()] || '', 'mode'], ['Full name', $('icName').value, 'name'], ['Mobile number', $('icPhone').value, 'phone'],
            ['Email address', $('icEmail').value, 'email'], ['College', $('icCollege').value, 'college'], ['Current semester', $('icSem').value, 'semester'],
            ['Branch / specialization', $('icBranch').value, 'branch'], ['College years', $('icStart').value + ' \u2013 ' + $('icEnd').value, 'years'],
            ['Internship domain', $('icDomain').value, 'domain']
          ];
          $('icReview').innerHTML = rows.map(function (r) {
            return '<div><dt>' + esc(r[0]) + '</dt><dd>' + esc(r[1]) + '</dd><button type="button" class="ic-edit" data-edit="' + r[2] + '" aria-label="Edit ' + esc(r[0]) + '">Edit</button></div>';
          }).join('');
        }
        function tint(sel) { sel.classList.toggle('empty', !sel.value); }
        function syncYears() {
          var s = +$('icStart').value;
          [].forEach.call($('icEnd').options, function (o) { if (o.value) o.disabled = !!s && +o.value <= s; });
          if (s && +$('icEnd').value && +$('icEnd').value <= s) { $('icEnd').value = ''; tint($('icEnd')); }
        }

        // ---------- navigation ----------
        function go(i, dir) {
          if (i < 0 || i >= Qs.length) return;
          setTitles();
          if (Qs[i].dataset.q === 'review') buildReview();
          Qs.forEach(function (q, n) { q.classList.remove('on', 'fwd', 'rev'); if (n === i) q.classList.add('on', dir < 0 ? 'rev' : 'fwd'); });
          cur = i; progress(i); window.scrollTo(0, 0);
          var f = Qs[i].querySelector('input.wk-in, select.wk-in') || (Qs[i].dataset.q === 'mode' ? (form.querySelector('input[name="mode"]:checked') || form.querySelector('input[name="mode"]')) : null);
          if (f && window.matchMedia('(hover: hover)').matches || (f && f.type !== 'radio' && f.tagName !== 'SELECT')) setTimeout(function () { f.focus({ preventScroll: true }); }, 360);
        }
        function next() {
          var q = Qs[cur], key = q.dataset.q;
          if (q.dataset.req !== undefined) {
            var msg = errorFor(key);
            if (msg) { showError(q, msg); var f = q.querySelector('.wk-in'); if (f) f.focus({ preventScroll: true }); return false; }
          }
          showError(q, '');
          if (key === 'name') { var nm = $('icName'); nm.value = nm.value.replace(/\s+/g, ' ').trim().replace(/(^|[\s'\u2019-])(\p{L})/gu, function (m, a, b) { return a + b.toUpperCase(); }); }
          if (key === 'phone') {   // 919824567819 / 09824567819 -> 9824567819
            var p = $('icPhone'), d = p.value.replace(/\D/g, '');
            if (p.value.trim().charAt(0) !== '+' && d.length === 12 && d.indexOf('91') === 0) p.value = d.slice(2);
            else if (d.length === 11 && d.charAt(0) === '0') p.value = d.slice(1);
            else if (d.length === 10) p.value = d;
          }
          if (key === 'email') $('icEmail').value = $('icEmail').value.trim().toLowerCase();
          if (key === 'college' || key === 'branch') { var el = q.querySelector('.wk-in'); el.value = el.value.replace(/\s+/g, ' ').trim(); }
          if (backToReview) { backToReview = false; go(Qs.indexOf(step('review')), 1); return true; }
          if (cur < Qs.length - 1) go(cur + 1, 1);
          return true;
        }

        form.addEventListener('click', function (e) {
          var fx = e.target.closest('[data-fix]');
          if (fx) { $('icEmail').value = fx.getAttribute('data-fix'); emailFix = ''; showError(step('email'), ''); next(); return; }
          var ed = e.target.closest('[data-edit]');
          if (ed) { backToReview = true; go(Qs.indexOf(step(ed.getAttribute('data-edit'))), -1); return; }
          var b = e.target.closest('[data-start],[data-ok]');
          if (!b) return;
          if (b.hasAttribute('data-start')) go(1, 1); else next();
        });
        backBtn.addEventListener('click', function () { backToReview = false; var idx = order.indexOf(Qs[cur]); if (idx > 0) go(cur - 1, -1); });

        var autoT;
        form.addEventListener('change', function (e) {
          var t = e.target, q = t.closest('.wk-q'); if (!q) return;
          showError(q, '');
          if (t.tagName === 'SELECT') tint(t);
          if (t.id === 'icStart') syncYears();
          // picking a mode card moves on by itself (the OK button is still there)
          if (t.name === 'mode' && Qs[cur] === q) { clearTimeout(autoT); autoT = setTimeout(function () { if (Qs[cur] === q) next(); }, 420); }
        });
        // keep digits and symbols out of the name, letters out of the phone
        $('icName').addEventListener('input', function () {
          var c = this.value.replace(/[^\p{L}\p{M}\s.'\u2019-]/gu, '');
          if (c !== this.value) { this.value = c; showError(step('name'), 'Your name can only have letters, not numbers.'); }
          setTitles();
        });
        $('icPhone').addEventListener('input', function () {
          var raw = this.value, c = raw.replace(/[^\d\s+()-]/g, '').replace(/(?!^)\+/g, '');
          if (c.replace(/\D/g, '').length > 12) c = c.slice(0, -1);
          if (c !== raw) this.value = c;
          showError(step('phone'), /[^\d+\s()-]/.test(raw) ? 'Numbers only, please.' : '');
        });
        $('icEmail').addEventListener('input', function () { emailFix = ''; showError(step('email'), ''); });

        // keyboard: Enter = next, A/B = pick a mode
        document.addEventListener('keydown', function (e) {
          var q = Qs[cur], type = q.dataset.type;
          if (type === 'done' || e.ctrlKey || e.metaKey || e.altKey) return;
          var tag = (e.target.tagName || '').toLowerCase();
          if (e.key === 'Enter') {
            if (tag === 'button' || tag === 'a') return;
            e.preventDefault();
            if (type === 'welcome') go(1, 1);
            else if (type === 'review') $('icSubmit').click();
            else next();
            return;
          }
          if (q.dataset.q === 'mode' && /^[ab]$/i.test(e.key) && tag !== 'select') {
            var opts = q.querySelectorAll('input[name="mode"]'), o = opts[e.key.toUpperCase().charCodeAt(0) - 65];
            if (o) { e.preventDefault(); o.click(); }
          }
        });

        // ---------- submit ----------
        function confetti() {
          var box = document.createElement('div'); box.className = 'wk-confetti'; document.body.appendChild(box);
          var cols = ['#1766FF', '#7fa9ff', '#FFD43B', '#000', '#fff'];
          for (var k = 0; k < 60; k++) {
            var s = document.createElement('span');
            s.style.left = Math.random() * 100 + 'vw'; s.style.background = cols[k % cols.length]; s.style.border = '1px solid rgba(0,0,0,.35)';
            s.style.setProperty('--dx', (Math.random() * 200 - 100) + 'px'); s.style.setProperty('--rot', (Math.random() * 900 - 450) + 'deg');
            s.style.animationDuration = (2.2 + Math.random() * 1.8) + 's'; s.style.animationDelay = (Math.random() * .5) + 's';
            box.appendChild(s);
          }
          setTimeout(function () { box.remove(); }, 5200);
        }
        var SERVER_MAP = [[/online or offline/i, 'mode'], [/college name/i, 'college'], [/semester/i, 'semester'], [/branch|specialization/i, 'branch'],
          [/year/i, 'years'], [/domain/i, 'domain'], [/mobile|phone|digits/i, 'phone'], [/email/i, 'email'], [/name/i, 'name']];

        form.addEventListener('submit', function (e) {
          e.preventDefault();
          for (var i = 0; i < order.length; i++) {
            var msg = order[i].dataset.req !== undefined ? errorFor(order[i].dataset.q) : '';
            if (msg) { backToReview = true; go(Qs.indexOf(order[i]), -1); showError(order[i], msg); return; }
          }
          var sub = $('icSubmit'), note = $('icNote');
          note.classList.remove('show');
          sub.disabled = true; sub.innerHTML = 'Sending&hellip;';
          fetch('/submit', { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(form) })
            .then(function (r) { return r.json(); })
            .then(function (d) {
              if (d && d.ok) {
                var s = d.summary || {};
                if (s.fee) {
                  $('icSumMode').textContent = s.mode; $('icSumDomain').textContent = s.domain; $('icSumFee').textContent = s.fee;
                  $('icFee').hidden = false;
                }
                $('icDoneTitle').textContent = 'Thank you, ' + (firstName() || 'friend') + '!';
                go(Qs.length - 1, 1);
                count.textContent = ''; backBtn.hidden = true;
                confetti();
              } else {
                var m = (d && d.message) || 'Something went wrong. Please try again.', hit = '';
                SERVER_MAP.forEach(function (p) { if (!hit && p[0].test(m)) hit = p[1]; });
                if (hit) { backToReview = true; go(Qs.indexOf(step(hit)), -1); showError(step(hit), m); }
                else { note.textContent = m; note.classList.add('show'); }
              }
            })
            .catch(function () { note.textContent = 'Network error. Please check your connection and try again.'; note.classList.add('show'); })
            .then(function () { sub.disabled = false; sub.innerHTML = 'Submit enquiry <i class="fa-solid fa-paper-plane"></i>'; });
        });

        [].forEach.call(form.querySelectorAll('select.wk-in'), tint);
        syncYears(); setTitles(); progress(0);
        // the anti-spam token expires after 2 hours: refresh an untouched form
        setTimeout(function () { if (!mode() && !$('icName').value && cur <= 1) location.reload(); }, 90 * 60 * 1000);
      })();
    </script>
  </body>
</html>
