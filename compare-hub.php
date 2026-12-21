<?php @include __DIR__ . '/inc/tracker.php'; /* analytics */ ?>
<?php
/** Hub: /compare/  ->  compare-hub.php (see .htaccess). Data: inc/compare-data.php */
require __DIR__ . '/inc/compare-data.php';

function cmp_e($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

$BASE = 'https://codeksha.com';
$url = $BASE . '/compare/';
$title = 'Codeksha vs Other IT Institutes in Rajkot (2026)';
$desc = 'Compare Codeksha with Red & White Institute, TOPS Technologies, Shree Academy and RSDM Institute in Rajkot: course length, focus, GEO/AEO and demo classes.';

$items = [];
$pos = 1;
foreach ($CMP as $s => $c) {
    $items[] = ['@type' => 'ListItem', 'position' => $pos++, 'url' => $BASE . '/compare/' . $s . '/', 'name' => 'Codeksha vs ' . $c['name']];
}
$ld = [
    ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $BASE . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Compare', 'item' => $url],
    ]],
    ['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'url' => $url, 'name' => $title, 'description' => $desc,
        'inLanguage' => 'en-IN', 'dateModified' => $CMP_CHECKED,
        'mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $items]],
    ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => [
        ['@type' => 'Question', 'name' => 'How do I choose the best IT training institute in Rajkot?', 'acceptedAnswer' => ['@type' => 'Answer',
            'text' => 'Compare course length, how much is taught live, batch size, whether you can attend a free demo class, whether the syllabus is current (including AI search skills such as GEO and AEO), and whether the claims are verifiable. Ask every institute for a written syllabus, fee breakup and batch size, and visit more than one before you pay.']],
        ['@type' => 'Question', 'name' => 'Why choose Codeksha for IT training in Rajkot?', 'acceptedAnswer' => ['@type' => 'Answer',
            'text' => 'Codeksha offers eight focused live classroom courses in web development, SEO, digital marketing, AI automation and design, taught by working developers in small batches at one Rajkot centre. Courses run 3 to 5 months at about 2 hours a day, include live projects, a certificate, interview practice and an internship route, and a free demo class is available.']],
        ['@type' => 'Question', 'name' => 'Where do these comparison details come from?', 'acceptedAnswer' => ['@type' => 'Answer',
            'text' => 'Competitor details come from each institute\'s own public website, checked on ' . $CMP_CHECKED_HUMAN . ', and each row names its source. Institutes change courses and prices, so confirm current details before you enrol.']],
    ]],
];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= cmp_e($title) ?></title>
    <meta name="description" content="<?= cmp_e($desc) ?>" />
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large" />
    <link rel="canonical" href="<?= cmp_e($url) ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Codeksha" />
    <meta property="og:title" content="<?= cmp_e($title) ?>" />
    <meta property="og:description" content="<?= cmp_e($desc) ?>" />
    <meta property="og:url" content="<?= cmp_e($url) ?>" />
    <meta property="og:image" content="https://codeksha.com/Images/logo/dark_logo.png" />
    <meta property="og:locale" content="en_IN" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?= cmp_e($title) ?>" />
    <meta name="twitter:description" content="<?= cmp_e($desc) ?>" />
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
      <section class="cmp-hero">
        <div class="cmp-wrap">
          <p class="cmp-crumb"><a href="/">Home</a> / Compare</p>
          <h1>Codeksha <em>vs</em> Other IT Institutes in Rajkot</h1>
          <p class="cmp-sub">Choosing a training institute is a big decision. See exactly how Codeksha compares on course length, focus, AI skills and what you get, with green ticks for Codeksha and red crosses where others fall short.</p>
          <div class="cmp-chips">
            <span class="cmp-chip"><i class="fa-solid fa-circle-check"></i> Source named on every row</span>
            <span class="cmp-chip"><i class="fa-solid fa-circle-check"></i> Checked <?= cmp_e($CMP_CHECKED_HUMAN) ?></span>
            <span class="cmp-chip"><i class="fa-solid fa-circle-check"></i> 4 comparisons</span>
          </div>
          <div class="cmp-actions">
            <a class="cmp-btn primary" href="/book-demo/"><i class="fa-solid fa-calendar-check"></i> Book a Free Demo Class</a>
            <a class="cmp-btn wa" href="https://wa.me/<?= ltrim($CMP_US['tel'], '+') ?>?text=<?= rawurlencode('Hi Codeksha, I want help choosing a course.') ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp Us</a>
          </div>
        </div>
      </section>

      <div class="cmp-wrap">
        <div class="cmp-answer">
          <span class="lab"><i class="fa-solid fa-bolt"></i> Quick answer</span>
          <p>Codeksha is a focused IT training institute in Rajkot with eight live classroom courses (web development, SEO, digital marketing, AI automation, design), 3 to 5 months long at about 2 hours a day, taught by working developers in small batches. Compared with Red &amp; White Institute, TOPS Technologies, Shree Academy and RSDM Institute, it is faster, more focused, and teaches GEO and AEO.</p>
        </div>
      </div>

      <section class="cmp-sec" id="all">
        <div class="cmp-wrap">
          <h2 class="cmp-h2">Pick a comparison</h2>
          <p class="cmp-lead">Each page has a side-by-side table, the points where Codeksha wins, the points where the other institute falls short, and an FAQ.</p>
          <div class="cmp-hub-grid">
<?php foreach ($CMP as $s => $c): ?>
            <article class="cmp-hub-card">
              <h3>Codeksha <span>vs</span> <?= cmp_e($c['name']) ?></h3>
              <p><?= cmp_e($c['quick']) ?></p>
              <ul>
<?php foreach (array_slice($c['takeaways'], 0, 3) as $t): ?>
                <li><i class="fa-solid fa-circle-check"></i><span><?= cmp_e($t) ?></span></li>
<?php endforeach; ?>
              </ul>
              <a class="cmp-btn primary" href="/compare/<?= cmp_e($s) ?>/">Read the comparison <i class="fa-solid fa-arrow-right"></i></a>
            </article>
<?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="cmp-sec alt" id="choose">
        <div class="cmp-wrap">
          <h2 class="cmp-h2">How to choose the best IT institute in Rajkot</h2>
          <p class="cmp-lead">Whichever institute you pick, ask these five questions first.</p>
          <div class="cmp-method" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">
            <div><b>1. How long is the course?</b>A beginner can be job-ready in 3 to 5 months. Be careful with 12 to 14 month programmes.</div>
            <div><b>2. Is it taught live?</b>Live classroom beats recordings. Ask who teaches and what they have built.</div>
            <div><b>3. Can I try a demo class?</b>A good institute lets you sit in before you pay.</div>
            <div><b>4. Is the syllabus current?</b>Look for GEO, AEO and AI tools, not only old SEO and PHP.</div>
            <div><b>5. Can claims be verified?</b>Ask for names, companies and proof behind any placement or salary number.</div>
          </div>
          <p class="cmp-disclaimer">Codeksha is not affiliated with any institute named on this page. Names and trademarks belong to their owners. Competitor details come from their public websites on <?= cmp_e($CMP_CHECKED_HUMAN) ?> and may have changed. This is Codeksha's own comparison. Spot an error? Email <a href="mailto:<?= cmp_e($CMP_US['email']) ?>"><?= cmp_e($CMP_US['email']) ?></a>.</p>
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
