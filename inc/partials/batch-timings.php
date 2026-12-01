<?php /* Batch timings shown in the footer of every page (site-footer.php and inc/loc-page.php). Edit the times here, applies everywhere. */
$ck_batches = [
    'Morning' => ['7–9 AM', '8–10 AM', '9–11 AM'],
    'Evening' => ['6–8 PM', '7–9 PM', '8–10 PM'],
];
?>
        <div class="foot-batches">
          <div class="fb-head"><h4>Batch timings</h4><span class="fb-days">Monday to Friday</span></div>
          <div class="fb-grid">
<?php foreach ($ck_batches as $ck_bn => $ck_slots): ?>
            <div class="fb-row"><b><?= $ck_bn ?></b><ul><?php foreach ($ck_slots as $ck_s): ?><li><?= $ck_s ?></li><?php endforeach; ?></ul></div>
<?php endforeach; ?>
          </div>
        </div>
