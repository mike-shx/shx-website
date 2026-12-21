<?php
// Not found page. The build turns it into /404.html: GitHub Pages serves that file for any
// missing address; on ICUK it needs "ErrorDocument 404 /404.html" (tools/golive/htaccess-go-live.txt).
// It can be shown at any address, so every link must start with $base.
$page  = '404';
$title = 'Page not found | SkillsHiveX';
$description = '';
require __DIR__ . '/includes/header.php';
?>
<!-- ================= NOT FOUND ================= -->
<div data-page="404">
  <section class="pagehead band notfound">
    <div class="wrap stack">
      <span class="eyebrow">Page not found</span>
      <h1>This page has flown <span class="bee">the hive</span>.</h1>
      <p class="lede">The link may be old, or the page may have moved. Let's get you back on track.</p>
      <div class="doors">
        <a class="btn line" href="<?= $base ?>/">Home</a>
        <a class="btn solid" href="<?= $base ?>/project/">Bring a project</a>
        <a class="btn line" href="<?= $base ?>/join/">Join the hive</a>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
