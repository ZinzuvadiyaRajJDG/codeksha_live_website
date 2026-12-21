<?php
/* Shared announcement bar + top navigation. Set $ck_active before requiring:
   'home' | 'about' | 'courses' | 'gallery' | 'faqs' | 'blog' | 'contact' | ''
   Styles: /assets/loc/styles.css (header) + /assets/home2.css (announcement bar). Behaviour: /assets/site.js */
$ck_active = $ck_active ?? '';
$ck_nav = [
    'home'    => ['/',            'Home'],
    'about'   => ['/about-us/',   'About Us'],
    'courses' => ['/courses/',    'All Courses'],
    'gallery' => ['/gallery/',    'Gallery'],
    'faqs'    => ['/faqs/',       'FAQs'],
    'blog'    => ['/blog/',       'Blog'],
    'contact' => ['/contact/',    'Contact'],
];
?>
    <!-- ============ ANNOUNCEMENT ============ -->
    <div class="announce">
      <div class="wrap">
        <span>Brand new Course Package released! Get 10% off your first purchase with code <code>CK-10OFF</code>.</span>
        <button type="button" data-open-promo>Find out more!</button>
      </div>
    </div>

    <!-- ============ HEADER ============ -->
    <header class="top" id="top">
      <div class="wrap">
        <nav class="nav" aria-label="Main">
          <a href="/" class="logo" aria-label="Codeksha home"><img class="logo-light-bg" src="/Images/logo/dark_logo.png" alt="Codeksha" width="159" height="40"><img class="logo-dark-bg" src="/Images/logo/light_logo.png" alt="" aria-hidden="true" width="159" height="40"></a>
          <ul class="nav-links">
<?php foreach ($ck_nav as $ck_k => [$ck_href, $ck_label]): ?>
            <li><a href="<?= $ck_href ?>"<?= $ck_k === $ck_active ? ' aria-current="page"' : '' ?>><?= $ck_label ?></a></li>
<?php endforeach; ?>
          </ul>
          <div class="nav-cta">
            <a href="/book-demo/" class="btn btn-blue">Book a Free Demo <span class="arr">→</span></a>
            <button class="burger" id="burger" aria-label="Open menu" aria-expanded="false" aria-controls="mobileMenu"><span></span></button>
          </div>
        </nav>
        <div class="mobile-menu" id="mobileMenu" hidden>
          <ul>
<?php foreach ($ck_nav as [$ck_href, $ck_label]): ?>
            <li><a href="<?= $ck_href ?>"><?= $ck_label ?> <span>→</span></a></li>
<?php endforeach; ?>
          </ul>
          <a href="/book-demo/" class="btn btn-blue">Book a Free Demo <span class="arr">→</span></a>
        </div>
      </div>
    </header>
