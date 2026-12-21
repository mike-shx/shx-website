<?php
$page  = 'case-studies';
$title = 'Case studies | SkillsHiveX';
$description = 'How SkillsHiveX pop-up teams work across skills and sectors. Each story covers the situation, problem, solution, outcome and what we learned.';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/case-studies.php';
?>
<!-- ================= CASE STUDIES ================= -->
<div data-page="stories">
  <section class="pagehead band">
    <div class="wrap stack">
      <span class="eyebrow">Case studies</span>
      <h1>All skills, all sectors, all styles. <em>All collaborative</em>.</h1>
      <p class="lede">Each story follows the same shape: situation, problem, solution, outcome, learnings.</p>
      <div class="filters" role="group" aria-label="Filter case studies">
        <?= shx_case_filters() ?>
      </div>
    </div>
  </section>
  <section class="blk band" style="padding-top:8px">
    <div class="wrap"><h2 class="sr">All case studies</h2><div class="cards" id="allCases">
<?php foreach ($shx_cases as $c) echo shx_case_card($c); ?>
    </div></div>
  </section>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
