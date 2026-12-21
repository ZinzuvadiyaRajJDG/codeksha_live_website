<?php @include __DIR__ . '/inc/tracker.php'; /* analytics */ ?>
<?php
/**
 * Competitor comparison page: /compare/<slug>/  ->  compare.php?c=<slug>  (see .htaccess)
 * Data + honesty rules: inc/compare-data.php
 */
require __DIR__ . '/inc/compare-data.php';

function cmp_e($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

$slug = strtolower(preg_replace('/[^a-z0-9-]/', '', (string) ($_GET['c'] ?? '')));
if ($slug === '' || !isset($CMP[$slug])) {
    http_response_code(404);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><title>Page not found | Codeksha</title>'
       . '<p style="font-family:sans-serif;padding:40px">Page not found. <a href="/compare/">See all Codeksha comparisons</a> or <a href="/">go to the home page</a>.</p>';
    exit;
}
$d = $CMP[$slug];
$BASE = 'https://codeksha.com';
$url = $BASE . '/compare/' . $slug . '/';
$them = $d['name'];

$faqLd = [];
foreach ($d['faqs'] as $f) {
    $faqLd[] = ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]];
}
$ld = [
    ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $BASE . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Compare', 'item' => $BASE . '/compare/'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $d['h1'], 'item' => $url],
    ]],
    ['@context' => 'https://schema.org', '@type' => 'WebPage', '@id' => $url . '#webpage', 'url' => $url,
        'name' => $d['title'], 'description' => $d['desc'], 'inLanguage' => 'en-IN',
        'dateModified' => $CMP_CHECKED, 'datePublished' => $CMP_CHECKED,
        'isPartOf' => ['@type' => 'WebSite', 'name' => 'Codeksha', 'url' => $BASE . '/'],
        'about' => [
            ['@type' => 'EducationalOrganization', 'name' => 'Codeksha', 'url' => $BASE . '/',
                'telephone' => '+91-6355559016', 'email' => $CMP_US['email'],
                'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'A-1110, RK Iconic, Near Sheetal Park, 150 Feet Ring Rd',
                    'addressLocality' => 'Rajkot', 'addressRegion' => 'Gujarat', 'postalCode' => '360006', 'addressCountry' => 'IN']],
        ],
        'mentions' => [['@type' => 'Organization', 'name' => $them, 'alternateName' => $d['aka'], 'url' => 'https://' . $d['domain'] . '/']],
        'speakable' => ['@type' => 'SpeakableSpecification', 'cssSelector' => ['.cmp-answer p', '.cmp-hero h1']],
    ],
    ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqLd],
];
$others = array_diff_key($CMP, [$slug => 1]);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= cmp_e($d['title']) ?></title>
    <meta name="description" content="<?= cmp_e($d['desc']) ?>" />
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large" />
    <link rel="canonical" href="<?= cmp_e($url) ?>" />

    <meta property="og:type" content="article" />
    <meta property="og:site_name" content="Codeksha" />
    <meta property="og:title" content="<?= cmp_e($d['title']) ?>" />
    <meta property="og:description" content="<?= cmp_e($d['desc']) ?>" />
    <meta property="og:url" content="<?= cmp_e($url) ?>" />
    <meta property="og:image" content="https://codeksha.com/Images/logo/dark_logo.png" />
    <meta property="og:locale" content="en_IN" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?= cmp_e($d['title']) ?>" />
    <meta name="twitter:description" content="<?= cmp_e($d['desc']) ?>" />
    <meta name="twitter:image" content="https://codeksha.com/Images/logo/dark_logo.png" />

    <?php require __DIR__ . '/inc/partials/head.php'; ?>
    <link rel="stylesheet" href="/assets/compare.css?v=5" />

<?php foreach ($ld as $block): ?>
    <script type="application/ld+json"><?= json_encode($block, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
  </head>
  <body>
<?php require __DIR__ . '/inc/partials/gtm-body.php'; ?>
    <?php $ck_active = ''; require __DIR__ . '/inc/partials/nav.php'; ?>

    <main class="cmp">
      <!-- HERO -->
      <section class="cmp-hero">
        <div class="cmp-wrap">
          <p class="cmp-crumb"><a href="/">Home</a> / <a href="/compare/">Compare</a> / <?= cmp_e($d['h1']) ?></p>
          <h1><?= cmp_e('Codeksha') ?> <em>vs</em> <?= cmp_e($them) ?></h1>
          <p class="cmp-sub"><?= cmp_e($d['sub']) ?></p>

          <div class="cmp-vs" aria-label="Comparison: Codeksha versus <?= cmp_e($them) ?>">
            <div class="cmp-brand us"><span class="tag"><i class="fa-solid fa-circle-check"></i> Recommended</span><b>Codeksha</b><small>Live IT training, Rajkot<br>Web, SEO, AI, design</small></div>
            <div class="cmp-vs-badge">VS</div>
            <div class="cmp-brand them"><span class="tag">Compared</span><b><?= cmp_e($them) ?></b><small><?= cmp_e($d['aka']) ?></small></div>
          </div>

          <div class="cmp-chips">
            <span class="cmp-chip"><i class="fa-solid fa-circle-check"></i> Faster courses</span>
            <span class="cmp-chip"><i class="fa-solid fa-circle-check"></i> Small live batches</span>
            <span class="cmp-chip"><i class="fa-solid fa-circle-check"></i> GEO &amp; AEO taught</span>
            <span class="cmp-chip"><i class="fa-solid fa-circle-check"></i> Free demo class</span>
          </div>

          <div class="cmp-actions">
            <a class="cmp-btn primary" href="/book-demo/"><i class="fa-solid fa-calendar-check"></i> Book a Free Demo Class</a>
            <a class="cmp-btn wa" href="https://wa.me/<?= ltrim($CMP_US['tel'], '+') ?>?text=<?= rawurlencode('Hi Codeksha, I read the Codeksha vs ' . $them . ' comparison and want to know more.') ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp Us</a>
          </div>
        </div>
      </section>

      <!-- QUICK ANSWER (AEO) -->
      <div class="cmp-wrap">
        <div class="cmp-answer" id="quick-answer">
          <span class="lab"><i class="fa-solid fa-bolt"></i> Quick answer</span>
          <p><?= cmp_e($d['quick']) ?></p>
          <ul class="cmp-take">
<?php foreach ($d['takeaways'] as $t): ?>
            <li><i class="fa-solid fa-circle-check"></i><span><?= cmp_e($t) ?></span></li>
<?php endforeach; ?>
          </ul>
        </div>
      </div>

      <!-- TABLE -->
      <section class="cmp-sec" id="comparison">
        <div class="cmp-wrap">
          <h2 class="cmp-h2">Codeksha vs <?= cmp_e($them) ?>: side-by-side comparison</h2>
          <p class="cmp-lead">Green is what you get at Codeksha. Red is what we found on <?= cmp_e($them) ?>'s own website. Every row is something a student can check.</p>
          <div class="cmp-table-wrap">
            <table class="cmp-table">
              <caption>Codeksha compared with <?= cmp_e($them) ?> (<?= cmp_e($d['domain']) ?>), checked <?= cmp_e($CMP_CHECKED_HUMAN) ?></caption>
              <thead>
                <tr><th scope="col">What matters</th><th scope="col">Codeksha</th><th scope="col"><?= cmp_e($them) ?></th></tr>
              </thead>
              <tbody>
<?php foreach ($d['rows'] as $r): ?>
                <tr>
                  <th scope="row"><?= cmp_e($r[0]) ?></th>
                  <td class="yes" data-label="Codeksha"><div class="cmp-cell"><span class="ico"><i class="fa-solid fa-check"></i></span><span><?= cmp_e($r[1]) ?></span></div></td>
                  <td class="no" data-label="<?= cmp_e($them) ?>"><div class="cmp-cell"><span class="ico"><i class="fa-solid fa-xmark"></i></span><span><?= cmp_e($r[2]) ?><span class="cmp-src">Source: <?= cmp_e($r[3]) ?></span></span></div></td>
                </tr>
<?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <p class="cmp-note">Details are taken from each institute's public website on <?= cmp_e($CMP_CHECKED_HUMAN) ?> and can change. Spot an error? Email <a href="mailto:<?= cmp_e($CMP_US['email']) ?>"><?= cmp_e($CMP_US['email']) ?></a> and we will fix it.</p>
        </div>
      </section>

      <!-- PLUS / MINUS -->
      <section class="cmp-sec alt" id="pros-cons">
        <div class="cmp-wrap">
          <h2 class="cmp-h2">Why choose Codeksha over <?= cmp_e($them) ?>?</h2>
          <p class="cmp-lead">Short answer: Codeksha gets you job-ready skills faster, in a small live classroom, with current AI-search skills. Here is the detail, point by point.</p>
          <div class="cmp-two">
            <div class="cmp-panel plus">
              <h3><i class="fa-solid fa-circle-check"></i> What you get at Codeksha</h3>
              <p>Live, practical IT training in Rajkot.</p>
<?php foreach ($CMP_PLUS as $p): ?>
              <div class="cmp-item"><span class="ic"><i class="fa-solid <?= cmp_e($p[0]) ?>"></i></span><div><h4><?= cmp_e($p[1]) ?></h4><p><?= cmp_e($p[2]) ?></p></div></div>
<?php endforeach; ?>
            </div>
            <div class="cmp-panel minus">
              <h3><i class="fa-solid fa-circle-xmark"></i> Where <?= cmp_e($them) ?> falls short</h3>
              <p>Based on <?= cmp_e($d['domain']) ?>, checked <?= cmp_e($CMP_CHECKED_HUMAN) ?>.</p>
<?php foreach ($d['minus'] as $m): ?>
              <div class="cmp-item"><span class="ic"><i class="fa-solid <?= cmp_e($m[0]) ?>"></i></span><div><h4><?= cmp_e($m[1]) ?></h4><p><?= cmp_e($m[2]) ?></p></div></div>
<?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>

      <!-- COURSES -->
      <section class="cmp-sec" id="courses">
        <div class="cmp-wrap">
          <h2 class="cmp-h2">Which Codeksha course should you pick instead of <?= cmp_e($d['short']) ?>?</h2>
          <p class="cmp-lead">Codeksha runs eight live classroom courses in Rajkot, each about 2 hours a day, 5 days a week. Pick the one that matches your goal.</p>
          <div class="cmp-courses">
<?php foreach ($CMP_COURSES as $c): ?>
            <a class="cmp-course" href="<?= cmp_e($c[3]) ?>"><b><?= cmp_e($c[0]) ?></b><span><?= cmp_e($c[2]) ?></span><em><?= cmp_e($c[1]) ?></em></a>
<?php endforeach; ?>
          </div>
          <p class="cmp-goal"><i class="fa-solid fa-lightbulb" style="color:#2563eb"></i> <?= cmp_e($d['goal_note']) ?></p>
        </div>
      </section>

      <!-- METHOD / ABOUT -->
      <section class="cmp-sec alt" id="how-we-compared">
        <div class="cmp-wrap">
          <h2 class="cmp-h2">How we compared Codeksha and <?= cmp_e($them) ?></h2>
          <p class="cmp-lead">We want you to be able to verify every claim on this page.</p>
          <div class="cmp-about"><strong>About <?= cmp_e($them) ?>:</strong> <?= cmp_e($d['about_them']) ?></div>
          <div class="cmp-method" style="margin-top:16px">
            <div><b><i class="fa-solid fa-globe"></i> Public sources only</b>Competitor details come from <?= cmp_e($d['domain']) ?> and are labelled with the page they came from.</div>
            <div><b><i class="fa-solid fa-calendar-day"></i> Checked <?= cmp_e($CMP_CHECKED_HUMAN) ?></b>Institutes change courses and prices. Always confirm the current syllabus, fees and batch size before you pay.</div>
            <div><b><i class="fa-solid fa-flag"></i> Tell us if we are wrong</b>Email <?= cmp_e($CMP_US['email']) ?> with the correct detail and we will update the page.</div>
          </div>
        </div>
      </section>

      <!-- FAQ -->
      <section class="cmp-sec" id="faq">
        <div class="cmp-wrap">
          <h2 class="cmp-h2">Frequently asked questions: Codeksha vs <?= cmp_e($them) ?></h2>
          <p class="cmp-lead">Straight answers to the questions students ask before choosing an institute in Rajkot.</p>
          <div class="cmp-faq">
<?php foreach ($d['faqs'] as $i => $f): ?>
            <details<?= $i === 0 ? ' open' : '' ?>><summary><?= cmp_e($f[0]) ?></summary><div class="a"><?= cmp_e($f[1]) ?></div></details>
<?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- CTA -->
      <section class="cmp-sec" id="enquire" style="padding-top:0">
        <div class="cmp-wrap">
          <div class="cmp-cta">
            <div>
              <h2>See the difference in a free demo class</h2>
              <p>Do not take our word for it. Sit in a live Codeksha session, meet the mentors, and compare it with <?= cmp_e($them) ?> yourself.</p>
              <ul>
                <li><i class="fa-solid fa-circle-check"></i> No fee, no obligation</li>
                <li><i class="fa-solid fa-circle-check"></i> Written syllabus and batch timings</li>
                <li><i class="fa-solid fa-circle-check"></i> Honest advice on the right course</li>
              </ul>
              <div class="cmp-actions" style="justify-content:flex-start">
                <a class="cmp-btn wa" href="https://wa.me/<?= ltrim($CMP_US['tel'], '+') ?>?text=<?= rawurlencode('Hi Codeksha, I want a free demo class.') ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
                <a class="cmp-btn line" href="tel:<?= cmp_e($CMP_US['tel']) ?>"><i class="fa-solid fa-phone"></i> <?= cmp_e($CMP_US['phone']) ?></a>
              </div>
            </div>
            <div>
              <?php $lf_course = 'Comparison page: Codeksha vs ' . $them; $lf_id = 'lfcmp'; $lf_title = 'Get Syllabus, Fees &amp; a Free Demo'; $lf_sub = 'Leave your number and a Codeksha counsellor will call you back. No spam, no pressure.'; require __DIR__ . '/inc/partials/lead-form.php'; ?>
            </div>
          </div>

          <h2 class="cmp-h2" style="margin-top:44px;font-size:26px">Other comparisons</h2>
          <div class="cmp-others">
<?php foreach ($others as $os => $o): ?>
            <a class="cmp-other" href="/compare/<?= cmp_e($os) ?>/"><i class="fa-solid fa-scale-balanced"></i> Codeksha vs <?= cmp_e($o['name']) ?></a>
<?php endforeach; ?>
            <a class="cmp-other" href="/compare/"><i class="fa-solid fa-list"></i> All comparisons</a>
          </div>

          <p class="cmp-disclaimer">Codeksha is not affiliated with <?= cmp_e($them) ?> or any institute named on this page. All names and trademarks belong to their owners. Competitor information is taken from their public websites on <?= cmp_e($CMP_CHECKED_HUMAN) ?> and may have changed since. This page is Codeksha's own comparison and reflects Codeksha's view. Codeksha: <?= cmp_e($CMP_US['address']) ?>.</p>
        </div>
      </section>
    </main>

    <div class="cmp-bar" role="navigation" aria-label="Quick contact">
      <a class="c1" href="tel:<?= cmp_e($CMP_US['tel']) ?>"><i class="fa-solid fa-phone"></i> Call</a>
      <a class="c2" href="https://wa.me/<?= ltrim($CMP_US['tel'], '+') ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
    </div>

    <?php require __DIR__ . '/inc/partials/site-footer.php'; ?>

    <script>
      document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const navLinks = document.getElementById('navLinks');
        const navOverlay = document.getElementById('navOverlay');
        if (hamburgerBtn && navLinks) {
          const toggleMenu = () => {
            const isActive = navLinks.classList.toggle('active');
            if (navOverlay) navOverlay.classList.toggle('active', isActive);
            const icon = hamburgerBtn.querySelector('i');
            if (icon) icon.className = isActive ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
          };
          hamburgerBtn.addEventListener('click', toggleMenu);
          if (navOverlay) navOverlay.addEventListener('click', toggleMenu);
        }
      });
    </script>
  </body>
</html>
