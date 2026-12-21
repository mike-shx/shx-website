<?php // Shared bottom of every page: closing banner, footer and the site script ?>
<?php if (!in_array($page, ['how-it-works', '404'], true)): // hidden on How it works, and on the 404 page, which has its own buttons ?>
<section class="cta band">
  <div class="wrap" style="padding-block:56px">
    <h2>Got a project, or <em>looking for your people</em>?</h2>
    <div class="doors"><a class="btn solid" href="<?= $base ?>/project/">Bring a project</a><a class="btn line" href="<?= $base ?>/join/">Join the hive</a></div>
  </div>
</section>
<?php endif; ?>
</main>

<footer class="band">
  <div class="wrap">
    <a class="brand" href="<?= $base ?>/" aria-label="SkillsHiveX home">
      <img class="logo" src="<?= $base ?>/img/logo.png" alt="SkillsHiveX" width="355" height="171">
    </a>
    <nav class="foot-nav" aria-label="Footer">
      <a href="<?= $base ?>/">Home</a>
      <a href="<?= $base ?>/how-it-works/">How it works</a>
      <a href="<?= $base ?>/case-studies/">Case studies</a>
      <a href="<?= $base ?>/our-story/">Our story</a>
      <a href="<?= $base ?>/join/">Join the hive</a>
      <a href="<?= $base ?>/project/">Bring a project</a>
    </nav>
    <p class="foot-mail"><a href="mailto:<?= htmlspecialchars($contact_email) ?>"><?= htmlspecialchars($contact_email) ?></a></p>
  </div>
</footer>

<script src="<?= $base ?>/js/site.js"></script>

</body></html>