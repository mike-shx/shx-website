<?php
$page  = 'privacy';
$title = 'Privacy | SkillsHiveX';
$description = 'How SkillsHiveX collects, uses and protects the information you send us through this website, and the rights you have over it.';
require __DIR__ . '/../includes/header.php';

// "Last updated": the build date until go-live. At go-live, set the go-live date here, e.g. '15 January 2027'
// (see tools/golive/go-live-checklist.md). The wording on this page comes from content/privacy.md: change it there first.
$privacy_updated = '';
$updated = $privacy_updated !== '' ? $privacy_updated : date('j F Y');
$mail = '<a href="mailto:' . htmlspecialchars($contact_email) . '">' . htmlspecialchars($contact_email) . '</a>';
?>
<!-- ================= PRIVACY ================= -->
<div data-page="privacy">
  <section class="pagehead band">
    <div class="wrap stack">
      <h1>Privacy</h1>
      <p class="muted">Last updated: <?= htmlspecialchars($updated) ?></p>
      <p class="lede">The short version: we only collect what you send us through this site, we use it to reply to you and to put the right people together, and we never sell it or use it for advertising.</p>
    </div>
  </section>

  <section class="blk band" style="padding-top:32px">
    <div class="wrap prose">
      <h2>Who we are</h2>
      <p>SkillsHiveX is run by Skills Hive Decentral Ltd, a company registered in England and Wales (company number 15063488), whose registered office is 76 Croham Road, South Croydon, England, CR2 7BD. We decide how the personal information described here is used, which makes us its "controller". We're registered with the Information Commissioner's Office (registration number ZB744691). If you have a question about your information, email <?= $mail ?>.</p>

      <h2>What we collect and why</h2>
      <p><em>When you bring a project:</em> your name, email, organisation (if you give it), what needs doing, your timing, your budget range and how you heard about us. We use it to reply, understand your project and introduce people who could help. We do this because you've asked us to, before any agreement between us.</p>
      <p><em>When you ask to join the hive:</em> your name, email, your LinkedIn profile (if you give it) and whether we may look at it. We use it to reply and arrange your conversation with us. We do this because you've asked to join, and it's in both our interests to see whether SkillsHiveX is the right fit.</p>
      <p><em>When you book a conversation:</em> your name, email and the time you choose. We use it to hold the call and send you the video link.</p>
      <p><em>When you email us:</em> whatever you send, so that we can reply.</p>
      <p>Each form also records the date and time and the page it was sent from.</p>

      <h2>Your LinkedIn profile</h2>
      <p>If you say yes, someone at SkillsHiveX will read your LinkedIn profile to get a picture of your skills and experience. We don't use automated tools to collect anything from LinkedIn. You can change your mind at any time by emailing us. If you say no, we'll simply ask you in conversation.</p>

      <h2>Who sees it</h2>
      <p>Form submissions go into a Google Sheet in SkillsHiveX's Google Workspace account, and we receive an email alert for each one. Bookings are held in our Google Calendar, and Google sends your confirmation. Google provides these services for us under its data processing terms, which include safeguards for any processing outside the UK. At the moment, only our founder, Mike Orchard, can see your information. This website is hosted in the UK by ICUK.</p>
      <p>If you bring a project, we'll share the details needed with the members we think could help, so they can decide whether to take part. We don't share your information with anyone else unless the law requires it.</p>

      <h2>How long we keep it</h2>
      <p>We keep enquiries, join requests and bookings for 12 months from our last contact with you, then delete them. If you become a client or a member, we keep what we need for as long as we work together.</p>

      <h2>Cookies and similar technologies</h2>
      <p>We use Google Analytics to understand how people find and use this site, such as which pages are visited and how people arrive, so we can improve it. Google Analytics sets cookies, so it only runs if you choose "Accept analytics" on our cookie banner. If you choose "No thanks", or don't choose, no analytics cookies are set. You can change your choice at any time using "Cookie settings" at the bottom of every page.</p>
      <p>Google provides Google Analytics for us under its data processing terms, and we keep analytics data for 14 months. We remember your cookie choice in your browser so we don't ask on every page.</p>
      <p>The intro video only loads from YouTube when you press play, using YouTube's privacy-enhanced mode; once you play it, YouTube may set its own cookies.</p>

      <h2>Your rights</h2>
      <p>You can ask us to show you the information we hold about you, correct it, delete it, stop or limit how we use it, or give it to you in a form you can take elsewhere. Where we rely on your consent, you can withdraw it at any time. Email <?= $mail ?> and we'll reply within one month.</p>
      <p>If you're unhappy with how we've handled your information, please tell us first. You can also complain to the Information Commissioner's Office at <a href="https://ico.org.uk">ico.org.uk</a>.</p>

      <h2>Changes</h2>
      <p>If anything here changes, we'll update this page and the date at the top.</p>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
