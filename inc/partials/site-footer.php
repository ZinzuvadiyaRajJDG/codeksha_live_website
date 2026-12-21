<?php /* Shared site footer + promo popup — included by every public page.
   Styles: /assets/loc/styles.css (footer) + /assets/home2.css (promo popup). Behaviour: /assets/site.js */ ?>
<?php require_once __DIR__ . '/../locations.php'; ?>
<?php $ck_h = static fn ($s): string => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); ?>
    <!-- ============ FOOTER ============ -->
    <footer>
      <div class="wrap foot">
        <div class="foot-top">
          <div class="foot-brand">
            <span class="logo-chip"><img src="/assets/loc/img/codeksha-logo.png" alt="Codeksha" width="112" height="44" loading="lazy"></span>
            <p>Project-based IT training in Rajkot, taught by developers who work on real client projects.</p>
            <div class="socials">
              <a href="https://www.instagram.com/codeksha_official" target="_blank" rel="noopener noreferrer" aria-label="Codeksha on Instagram"><svg viewBox="0 0 24 24"><path d="M12 2.2c3.2 0 3.6 0 4.8.1 3.3.1 4.8 1.7 4.9 4.9.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 3.2-1.7 4.8-4.9 4.9-1.3.1-1.6.1-4.8.1s-3.6 0-4.8-.1c-3.3-.1-4.8-1.7-4.9-4.9C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.8C2.4 3.9 3.9 2.4 7.2 2.3 8.4 2.2 8.8 2.2 12 2.2zm0 4.7a5.1 5.1 0 100 10.2 5.1 5.1 0 000-10.2zm0 8.4a3.3 3.3 0 110-6.6 3.3 3.3 0 010 6.6zm5.3-9.8a1.2 1.2 0 100 2.4 1.2 1.2 0 000-2.4z"/></svg></a>
              <a href="https://www.linkedin.com/company/codeksha/" target="_blank" rel="noopener noreferrer" aria-label="Codeksha on LinkedIn"><svg viewBox="0 0 24 24"><path d="M4.98 3.5a2.5 2.5 0 11-.01 5 2.5 2.5 0 01.01-5zM3 9h4v12H3zM9 9h3.8v1.7h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6.1V21h-4v-5.4c0-1.3 0-3-1.8-3s-2.1 1.4-2.1 2.9V21H9z"/></svg></a>
              <a href="https://x.com/TeamCodeksha" target="_blank" rel="noopener noreferrer" aria-label="Codeksha on X"><svg viewBox="0 0 24 24"><path d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.3L5.3 21H2.2l7.2-8.3L2 3h6.4l4.4 5.8zm-1.1 16.2h1.7L7.4 4.7H5.6z"/></svg></a>
            </div>
          </div>
          <div>
            <h4>Need some help?</h4>
            <ul><li><a href="/faqs/">FAQs</a></li><li><a href="/contact/">Contact</a></li><li><a href="/book-demo/">Book a Free Demo</a></li></ul>
          </div>
          <div>
            <h4>Quick links</h4>
            <ul><li><a href="/about-us/">About Codeksha</a></li><li><a href="/courses/">All Courses</a></li><li><a href="/gallery/">Gallery</a></li><li><a href="/blog/">Blog</a></li><li><a href="/college-internship-enquiry/">College Internship</a></li></ul>
          </div>
          <div>
            <h4>Get in touch</h4>
            <ul class="contact-list">
              <li>Address<b><a href="https://www.google.com/maps/place/Just+Digital+Gurus/@22.3177299,70.7642141,17z" target="_blank" rel="noopener noreferrer" style="color:inherit">A-1110, RK Iconic, Near Sheetal Park, 150 Feet Ring Rd, Rajkot, Gujarat, 360006 India</a></b></li>
              <li>Call us directly<b><a href="tel:+916355559016" style="color:inherit">+91 6355559016</a></b></li>
              <li>Email<b><a href="mailto:info@codeksha.com" style="color:inherit">info@codeksha.com</a></b></li>
            </ul>
          </div>
        </div>
<?php require __DIR__ . '/batch-timings.php'; ?>
        <div class="foot-towns">
          <h4>Students from nearby towns</h4>
          <ul>
            <?php foreach ($CK_LOC as $ck_k => $ck_r): ?>
            <li><a href="/<?= $ck_h($ck_k) ?>/"><?= $ck_h($CK_FOCUS[$ck_r['focus']]['h1'] . ' for Students from ' . $ck_r['name']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php require_once __DIR__ . '/../compare-data.php'; ?>
        <div class="foot-towns foot-compare">
          <h4>Compare Codeksha with other Rajkot institutes</h4>
          <ul>
            <?php foreach ($CMP as $ck_cs => $ck_cd): ?>
            <li><a href="/compare/<?= $ck_h($ck_cs) ?>/">Codeksha vs <?= $ck_h($ck_cd['name']) ?></a></li>
            <?php endforeach; ?>
            <li><a href="/compare/">All comparisons</a></li>
          </ul>
        </div>
        <div class="giant" aria-hidden="true">Codeksha<span>.</span></div>
        <div class="foot-bot">
          <span>© 2026 Codeksha. All rights reserved.</span>
          <nav aria-label="Legal"><a href="/terms-of-use/">Terms of use</a><a href="/policy/">Privacy policy</a><a href="/policy/">Refund policy</a></nav>
        </div>
      </div>
    </footer>

    <!-- ============ PROMO POPUP (shown once per visitor, site-wide; localStorage-gated) ============ -->
    <div class="promo" id="ckPromoOverlay" aria-hidden="true">
      <div class="promo-card" role="dialog" aria-modal="true" aria-labelledby="ckPromoTitle">
        <button type="button" class="promo-x" id="ckPromoClose" aria-label="Close">×</button>
        <div class="promo-head">
          <span class="eyebrow">New Course Package</span>
          <h3 id="ckPromoTitle">Get 10% off your first course</h3>
          <p>Use code <strong>CK-10OFF</strong>, or leave your number and we'll call you back with the details.</p>
        </div>
        <div class="promo-body">
          <a href="tel:+916355559016" class="btn btn-dark">Call Us: +91 63555 59016</a>
          <div class="promo-or">or request a callback</div>
          <form id="ckPromoForm" novalidate style="display:grid;gap:14px">
            <?php $ck_form_type = 'popup'; require __DIR__ . '/../form-fields.php'; ?>
            <label for="ckPromoPhone">Your phone number
              <input type="tel" id="ckPromoPhone" name="phone" required inputmode="tel" autocomplete="tel" maxlength="20" minlength="8" pattern="[+0-9()\-\s]{8,20}" placeholder="e.g. +91 98765 43210">
            </label>
            <button type="submit" class="btn btn-blue" id="ckPromoSubmit"><span>Claim My 10% Off</span> <span class="arr">→</span></button>
            <p class="fnote" id="ckPromoNote" role="status"></p>
          </form>
        </div>
      </div>
    </div>
<?php if (!empty($GLOBALS['ck_suppress_promo_autoopen'])): ?>
    <script>window.CK_PROMO_AUTOOPEN = false;</script>
<?php endif; ?>
    <script src="/assets/site.js?v=<?= (int) @filemtime(__DIR__ . '/../../assets/site.js') ?>" defer></script>
