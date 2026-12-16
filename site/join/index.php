<?php
$page  = 'join';
$title = 'Join the hive | SkillsHiveX';
$description = 'Independent, not alone. Join solopreneurs who form pop-up teams, think out loud together and share in success. It starts with a 25-minute conversation.';
require __DIR__ . '/../includes/header.php';
?>
<!-- ================= JOIN ================= -->
<div data-page="join">
  <section class="pagehead band">
    <div class="wrap stack">
      <span class="eyebrow">Join the hive</span>
      <h1>Independent, <span class="bee">not alone</span>.</h1>
      <p class="lede">SkillsHiveX is for collaborative solopreneurs who want better work and better company. Members form teams for projects, and think out loud with people who've been there.</p>
    </div>
  </section>
  <section class="blk band" style="padding-top:40px">
    <div class="wrap explain" style="margin-top:0">
      <div><strong>Projects that need you</strong><p class="muted">Join pop-up teams for work bigger than one person, on terms you choose: paid, shared, a favour, or free for a cause.</p></div>
      <div><strong>A hive to think with</strong><p class="muted">Weekly conversations, sounding boards and roundtables. Bring what's stuck and leave with new angles and perspectives.</p></div>
      <div><strong>A community you help run</strong><p class="muted">Members steward the hive. Contributions are recognised, and the people doing the work own the client relationships.</p></div>
    </div>
  </section>
  <section class="blk band" style="padding-top:24px">
    <div class="wrap">
      <div class="stack">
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

  <section class="blk alt band" id="onboard">
    <div class="wrap formgrid">
      <div class="side">
        <span class="eyebrow">Start onboarding</span>
        <h2>Share the basics now and we'll get to know you in the Hive.</h2>
        <p class="muted">We'll fill in your career history from LinkedIn if you let us, then talk through the rest when we meet.</p>
        <ul class="list">
          <li><span>Just the basics now, we want to meet you asap!</span></li>
          <li><span>Next: a 25-minute onboarding conversation.</span></li>
        </ul>
      </div>
      <div>
        <form class="f" id="joinForm" novalidate data-form="join" data-endpoint="<?= htmlspecialchars($forms_url) ?>">
          <fieldset>
            <legend>The basics</legend>
            <div class="row2">
              <div class="q"><label for="j1"><span class="n">1</span>Your name <span class="req">*</span></label><input id="j1" name="name" type="text" required maxlength="100" autocomplete="name"></div>
              <div class="q"><label for="j2"><span class="n">2</span>Email <span class="req">*</span></label><input id="j2" name="email" type="email" required maxlength="254" autocomplete="email"></div>
            </div>
            <div class="q"><label for="j3"><span class="n">3</span>Your LinkedIn profile <span class="req">*</span></label><input id="j3" name="linkedin" type="url" required maxlength="300" placeholder="linkedin.com/in/…">
              <span class="lbl" id="j3p-l">Can we look at your LinkedIn profile to understand your skills and experience? <span class="req">*</span></span>
              <div class="opts" role="radiogroup" aria-labelledby="j3p-l" aria-required="true">
                <label><input type="radio" name="linkedin_ok" value="yes" id="j3p-y" required>Yes, use my profile to get a picture of my skills</label>
                <label><input type="radio" name="linkedin_ok" value="no" id="j3p-n" required>No, I'll tell you myself</label>
              </div></div>
            <!-- Spam trap: hidden from people, so anything typed here means a bot. -->
            <div class="hp" aria-hidden="true"><label for="j-website">Leave this empty</label><input id="j-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
          </fieldset>
          <p class="err" id="joinErr" hidden>Please add your name, a valid email and your LinkedIn profile, and choose whether we can look at it.</p>
          <p class="err" id="joinFail" role="alert" hidden>Sorry, that didn't send. Please email us at <a href="mailto:<?= htmlspecialchars($contact_email) ?>"><?= htmlspecialchars($contact_email) ?></a> instead.</p>
          <div><button class="btn solid" type="submit">Join now</button></div>
        </form>
        <div class="done" id="joinDone" hidden>
          <h3>Welcome to the hive.</h3>
          <p class="muted">Great to meet you. Pick a time for a 25-minute conversation about what you're working towards.</p>
          <div><a class="btn solid" href="<?= htmlspecialchars($booking_url) ?>" target="_blank" rel="noopener">Book a 25-minute conversation<span class="sr"> (opens in a new tab)</span></a></div>
          <p class="muted">After we've talked, we'll send you an invite to the community.</p>
        </div>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
