<?php
// Case study cards. The text lives in case-studies-data.php.
require_once __DIR__ . '/case-studies-data.php';

// Filter order, from the rules in content/case-studies.md.
const SHX_CASE_AREAS = ['Creative', 'Digital Product', 'Marketing', 'Operational Systems', 'HR'];

function shx_e($s) {
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Full card (Case studies page), or short card (problem and outcome only).
function shx_case_card($c, $short = false) {
  $h  = '<article class="case' . ($short ? ' short' : '') . '" data-areas="' . shx_e(implode('|', $c['area'])) . '">' . "\n";
  $h .= '  <div class="tags"><span class="delivery">' . shx_e($c['delivery']) . '</span>';
  if (!$short) {
    foreach ($c['area'] as $a) $h .= '<span>' . shx_e($a) . '</span>';
  }
  $h .= "</div>\n";
  $h .= '  <p class="client">' . shx_e($c['client']) . "</p>\n";
  $h .= '  <h3>' . shx_e($c['title']) . "</h3>\n  <dl>\n";
  $rows = $short
    ? ['problem' => 'Problem', 'outcome' => 'Outcome']
    : ['situation' => 'Situation', 'problem' => 'Problem', 'solution' => 'Solution', 'outcome' => 'Outcome', 'learnings' => 'Learnings'];
  foreach ($rows as $k => $label) {
    $cls = $k === 'outcome' ? ' class="outcome"' : '';
    $h .= '    <div><dt>' . $label . '</dt><dd' . $cls . '>' . shx_e($c[$k]) . "</dd></div>\n";
  }
  $h .= "  </dl>\n";
  if (!$short) {
    $h .= '  <div class="roles">' . shx_e($c['roles']) . "</div>\n";
    if (!empty($c['quote'])) {
      $h .= '  <figure class="cquote"><blockquote>&ldquo;' . shx_e($c['quote']) . '&rdquo;</blockquote>'
          . '<figcaption>' . shx_e($c['quote_by']) . "</figcaption></figure>\n";
    }
  }
  return $h . "</article>\n";
}

// The three short cards on the homepage and Bring a project.
function shx_featured_cases() {
  global $shx_cases;
  $h = '';
  foreach (['grb-aviation', 'o2-digital-ribbon', 'people-function-marketplace'] as $id) {
    $h .= shx_case_card($shx_cases[$id], true);
  }
  return $h;
}

// Filter buttons: only areas that have case studies, in the agreed order.
function shx_case_filters() {
  global $shx_cases;
  $used = [];
  foreach ($shx_cases as $c) foreach ($c['area'] as $a) $used[$a] = true;
  $h = '<button class="chip" type="button" aria-pressed="true" data-f="all">All</button>' . "\n";
  foreach (SHX_CASE_AREAS as $a) {
    if (isset($used[$a])) {
      $h .= '<button class="chip" type="button" aria-pressed="false" data-f="' . shx_e($a) . '">' . shx_e($a) . "</button>\n";
    }
  }
  return $h;
}
