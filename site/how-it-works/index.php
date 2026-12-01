<?php
$page  = 'how-it-works';
$title = 'How it works | SkillsHiveX';
$description = 'How SkillsHiveX projects move from idea to opportunity to collaboration. Project holders keep their client relationship; members choose how they take part.';
require __DIR__ . '/../includes/header.php';
?>
<!-- ================= HOW IT WORKS ================= -->
<div data-page="how">
  <section class="pagehead band">
    <div class="wrap stack">
      <span class="eyebrow">How it works</span>
      <h1>Idea, opportunity, collaboration, <span class="bee">project</span>.</h1>
      <p class="lede">Every SkillsHiveX project follows the same journey. Most begin in a conversation between members, long before anyone sends a proposal.</p>
    </div>
  </section>
  <section class="blk band" style="padding-top:24px">
    <div class="wrap"><div class="journey grow" id="howJourney" data-note="V3: hover over a hexagon and its step word expands, as on the home page"></div></div>
  </section>
  <section class="blk alt band">
    <div class="wrap two">
      <div class="stack">
        <span class="eyebrow">For project holders</span>
        <h2>You retain your client relationship.</h2>
        <p class="muted">Whether you have time to lead the project or not, you are in control. Either build and manage the team yourself, or appoint a Sidekick.</p>
        <p><a class="btn solid" href="<?= $base ?>/project/">Bring a project</a></p>
      </div>
      <div class="stack">
        <span class="eyebrow">For members</span>
        <h2>You choose how you take part.</h2>
        <p class="muted">Lead, share or support. Paid, shared, a favour or free. Your contributions to the hive are recognised, and the conversations count as much as the projects.</p>
        <p><a class="btn line" href="<?= $base ?>/join/">Join the hive</a></p>
      </div>
    </div>
  </section>
  <section class="blk band">
    <div class="wrap">
      <div class="stack" data-note="V3: replaces the closing &quot;Got a project&quot; banner on this page only">
        <span class="eyebrow">Inside the hive</span>
        <h2>Who's in the hive</h2>
        <p class="muted">Strategists, makers, lawyers, sellers, operators. Members meet regularly inside the community, after onboarding.</p>
      </div>
      <div class="ribbon" aria-hidden="true"><div class="track"></div></div>
      <div class="skills">
        <span>Brand &amp; narrative</span><span>Strategic marketing</span><span>Sales &amp; pipeline</span><span>Contracts &amp; legal</span><span>Operations</span><span>Finance &amp; funding bids</span><span>Product &amp; UX</span><span>Film &amp; publishing</span><span>Events &amp; roundtables</span><span>AI &amp; automation</span><span>Logistics</span><span>Leadership development</span>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
