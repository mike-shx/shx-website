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

<footer class="band site-foot">
  <div class="wrap foot-grid">
    <a class="brand" href="<?= $base ?>/" aria-label="SkillsHiveX home">
      <img class="logo" src="<?= $base ?>/img/logo.png" alt="SkillsHiveX" width="355" height="171">
    </a>
    <nav class="foot-nav" aria-label="Footer">
      <div>
        <h2 class="foot-h">Explore</h2>
        <ul>
          <li><a href="<?= $base ?>/project/">Bring a project</a></li>
          <li><a href="<?= $base ?>/join/">Join the hive</a></li>
          <li><a href="<?= $base ?>/how-it-works/">How it works</a></li>
          <li><a href="<?= $base ?>/case-studies/">Case studies</a></li>
          <li><a href="<?= $base ?>/our-story/">Our story</a></li>
          <li><a href="<?= $base ?>/privacy/">Privacy</a></li>
        </ul>
      </div>
      <div>
        <h2 class="foot-h">Get in touch</h2>
        <ul>
          <li><a href="mailto:<?= htmlspecialchars($contact_email) ?>"><?= htmlspecialchars($contact_email) ?></a></li>
          <li><a href="https://www.linkedin.com/company/skills-hive-x-ltd" target="_blank" rel="noopener">LinkedIn<span class="sr"> (opens in a new tab)</span></a></li>
          <li><a href="https://www.facebook.com/skills.hive" target="_blank" rel="noopener">Facebook<span class="sr"> (opens in a new tab)</span></a></li>
          <li><a href="https://x.com/SkillsHiveX" target="_blank" rel="noopener">X<span class="sr"> (opens in a new tab)</span></a></li>
        </ul>
      </div>
    </nav>
  </div>
  <div class="wrap foot-legal">
    <p>&copy; <?= date('Y') ?> Skills Hive Decentral Ltd, trading as SkillsHiveX. Registered in England and Wales, company number 15063488. Registered office: 76 Croham Road, South Croydon, England, CR2 7BD.</p>
  </div>
</footer>

<script src="<?= $base ?>/js/site.js"></script>

</body></html>