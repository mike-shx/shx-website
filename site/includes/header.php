<?php
// Shared top of every page. Each page sets $page (and $title) before including this.
$page  = $page ?? '';
$title = $title ?? 'SkillsHiveX';
$description = $description ?? '';

// Base address put in front of every link, image, CSS and JS path. Empty on ICUK, so addresses stay as /project/ etc.
// The GitHub Pages preview build sets SHX_BASE=/shx-website (see build/build.sh).
$base = rtrim((string) getenv('SHX_BASE'), '/');
// Google Analytics 4. It only loads after a visitor clicks "Accept analytics", and only on skillshivex.co.uk
// (site.js checks the address), so the preview and ICUK staging never send data. Not secret: it's in every page.
$ga_id = 'G-CEFNNPEE6Z';
// Dates (the footer year, the privacy page's build date) use UK time.
date_default_timezone_set('Europe/London');
// Preview builds only (SHX_NOINDEX=1): keep the page out of search engines. Never set for ICUK.
$noindex = getenv('SHX_NOINDEX') === '1';
// Full web address of the site (no base, no trailing slash), for link previews and the sitemap.
// build/build.sh sets it: https://skillshivex.co.uk for ICUK, https://mike-shx.github.io for the preview.
$site_url = rtrim((string) (getenv('SHX_SITE_URL') ?: 'https://skillshivex.co.uk'), '/');

// Link previews (Open Graph / Twitter): each page's own share image; any other page uses the home one.
$share_images = [
  'home'         => 'og-home.jpg',
  'project'      => 'og-project.jpg',
  'join'         => 'og-join.jpg',
  'how-it-works' => 'og-how-it-works.jpg',
  'case-studies' => 'og-case-studies.jpg',
  'our-story'    => 'og-our-story.jpg',
  'privacy'      => 'og-home.jpg',
];
$share_image = $site_url . $base . '/img/share/' . ($share_images[$page] ?? 'og-home.jpg');
// Only the six main pages have a fixed address to share (not the 404 page).
$share_url = isset($share_images[$page]) ? $site_url . $base . ($page === 'home' ? '/' : '/' . $page . '/') : '';

// Where the project and join forms send submissions: the Apps Script web app (tools/forms/Code.gs).
// Not secret: it's visible in every page. If the script is redeployed as a NEW deployment, update this.
$forms_url = 'https://script.google.com/macros/s/AKfycbwznH_astcAAa16TTi003z76V3V8y53pUimQq7GQIox25QOvrVRxdv4C0RpaBZV6ZSzWg/exec';
// Shown when a form can't send, and in the privacy page.
$contact_email = 'hello@skillshivex.co.uk';
// Google Calendar appointment schedule for the 25-minute onboarding conversation (join thank-you).
$booking_url = 'https://calendar.app.google/kgdYmcAgwEmCQgDv7';
?>
<!doctype html>
<html lang="en-GB" data-base="<?= htmlspecialchars($base) ?>" data-ga="<?= htmlspecialchars($ga_id) ?>">
<head>
<meta charset="utf-8">
<script>
// Google Consent Mode v2: everything denied until the visitor accepts analytics (site.js handles the banner).
window.dataLayer = window.dataLayer || [];
function gtag(){ dataLayer.push(arguments); }
gtag('consent', 'default', { ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'denied' });
</script>
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<?php if ($noindex): ?>
<meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<title><?= htmlspecialchars($title) ?></title>
<?php if ($description !== ''): ?>
<meta name="description" content="<?= htmlspecialchars($description) ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="SkillsHiveX">
<meta property="og:locale" content="en_GB">
<meta property="og:title" content="<?= htmlspecialchars($title) ?>">
<?php if ($description !== ''): ?>
<meta property="og:description" content="<?= htmlspecialchars($description) ?>">
<?php endif; ?>
<?php if ($share_url !== ''): ?>
<meta property="og:url" content="<?= htmlspecialchars($share_url) ?>">
<?php endif; ?>
<meta property="og:image" content="<?= htmlspecialchars($share_image) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="<?= htmlspecialchars($title) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($title) ?>">
<?php if ($description !== ''): ?>
<meta name="twitter:description" content="<?= htmlspecialchars($description) ?>">
<?php endif; ?>
<meta name="twitter:image" content="<?= htmlspecialchars($share_image) ?>">
<link rel="icon" href="<?= $base ?>/favicon.ico" sizes="32x32">
<link rel="icon" href="<?= $base ?>/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="<?= $base ?>/apple-touch-icon.png">
<link rel="manifest" href="<?= $base ?>/site.webmanifest">
<meta name="theme-color" content="#101010">
<link rel="preload" href="<?= $base ?>/fonts/figtree-latin-400-600.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= $base ?>/fonts/onest-latin-600-800.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= $base ?>/css/site.css">
</head>
<body>

<header class="site band">
  <div class="wrap bar">
    <a class="brand" href="<?= $base ?>/" aria-label="SkillsHiveX home">
      <img class="logo" src="<?= $base ?>/img/logo.png" alt="SkillsHiveX" width="355" height="171">
    </a>
    <button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="mainNav">Menu</button>
    <nav class="main" id="mainNav" aria-label="Main">
      <a href="<?= $base ?>/how-it-works/"<?= $page === 'how-it-works' ? ' aria-current="page"' : '' ?>>How it works</a>
      <a href="<?= $base ?>/case-studies/"<?= $page === 'case-studies' ? ' aria-current="page"' : '' ?>>Case studies</a>
      <a href="<?= $base ?>/our-story/"<?= $page === 'our-story' ? ' aria-current="page"' : '' ?>>Our story</a>
      <a href="<?= $base ?>/join/"<?= $page === 'join' ? ' aria-current="page"' : '' ?>>Join the hive</a>
      <a class="btn solid" href="<?= $base ?>/project/"<?= $page === 'project' ? ' aria-current="page"' : '' ?>>Bring a project</a>
    </nav>
  </div>
</header>

<main>
