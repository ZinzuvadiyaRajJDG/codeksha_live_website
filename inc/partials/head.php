<?php /* Shared <head> assets — included by every public page. Edit here, applies everywhere.
   Design system: /assets/loc/styles.css (tokens, header, footer, buttons) + /assets/home2.css (announcement bar, promo popup),
   then /style.css (inner-page components) and /assets/theme.css (re-skins those components to the same design). */ ?>
<?php require __DIR__ . "/gtm-head.php"; ?>
<?php $ck_v = static fn (string $rel): int => (int) @filemtime(__DIR__ . '/../../' . $rel); ?>
    <link rel="icon" type="image/png" href="/Images/fevicon.png" />
    <link rel="apple-touch-icon" href="/Images/fevicon.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,400&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="/assets/loc/styles.css?v=<?= $ck_v('assets/loc/styles.css') ?>" />
    <link rel="stylesheet" href="/assets/home2.css?v=<?= $ck_v('assets/home2.css') ?>" />
    <link rel="stylesheet" href="/style.css?v=<?= $ck_v('style.css') ?>" />
    <link rel="stylesheet" href="/assets/theme.css?v=<?= $ck_v('assets/theme.css') ?>" />
<?php /* Seasonal Christmas theme — prints nothing when off/expired. Switch: inc/christmas/config.php */
require_once __DIR__ . '/../christmas/christmas.php'; ck_xmas_head(['loc', 'home2', 'inner']); ?>

    <script src="/assets/form-validate.js?v=<?= $ck_v('assets/form-validate.js') ?>"></script>

    <!-- Microsoft Clarity -->
    <script type="text/javascript">
      (function(c,l,a,r,i,t,y){
          c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
          t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
          y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
      })(window, document, "clarity", "script", "yelup4ouat");
    </script>
