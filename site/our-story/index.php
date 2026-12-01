<?php
$page  = 'our-story';
$title = 'Our story | SkillsHiveX';
$description = 'From a question at a Royal Mail leaving do to fifteen years of pop-up teams: the graphic-novel story of how SkillsHiveX began, and the manifesto we work by.';
require __DIR__ . '/../includes/header.php';
?>
<!-- ================= ABOUT ================= -->
<div data-page="about">
  <section class="pagehead band">
    <div class="wrap stack">
      <span class="eyebrow">Our story</span>
      <h1>The making of <span class="bee">the hive</span>.</h1>
    </div>
  </section>
  <section class="blk band" style="padding-top:24px">
    <div class="wrap stack" style="gap:28px">
      <div class="gn-intro">
        <p class="lede">At my Royal Mail leaving drinks, people kept asking about my exit plan. I hadn't even left yet. Here's how fifteen years of pop-up teams became SkillsHiveX.</p>
        <div class="doors"><button class="btn line" type="button" id="gnOpen">View the full page</button></div>
      </div>
      <p class="gn-hint muted">Swipe each strip sideways to read every panel.</p>
      <figure class="gn-ch" id="gn-c1" data-note="Artwork updated 1 Dec: panel 3 now matches the text">
        <figcaption class="sr"><span class="eyebrow">Chapter 1</span><b>The Maverick</b><span class="muted">An entrepreneurial mindset. A willingness to say yes. Until everything changed.</span></figcaption>
        <div class="gn-scroll" tabindex="0" role="region" aria-label="Chapter 1 comic strip, scroll sideways on small screens">
          <img src="<?= $base ?>/img/story/chapter-1.jpg" width="1122" height="310" alt="Chapter 1, The Maverick: comic panels 1 to 3. Panel 1, 13 years of saying yes. Panel 2, The restructure. Panel 3, The leaving drinks question." loading="lazy">
        </div>
      </figure>
      <figure class="gn-ch" id="gn-c2">
        <figcaption class="sr"><span class="eyebrow">Chapter 2</span><b>The First Hive</b><span class="muted">A bold idea. An early setback. A clearer way forward.</span></figcaption>
        <div class="gn-scroll" tabindex="0" role="region" aria-label="Chapter 2 comic strip, scroll sideways on small screens">
          <img src="<?= $base ?>/img/story/chapter-2.jpg" width="1122" height="278" alt="Chapter 2, The First Hive: comic panels 4 to 6. Panel 4, The 2010 platform. Panel 5, A £20–30k investment. Panel 6, Rethink and keep going." loading="lazy">
        </div>
      </figure>
      <figure class="gn-ch" id="gn-c3" data-note="Artwork updated 1 Dec: University of Greenwich, Alan's MBA, The Swarm, Slenky and Sony, BAFTA nominee">
        <figcaption class="sr"><span class="eyebrow">Chapter 3</span><b>Assembling the Team</b><span class="muted">The right people. Real opportunities. A growing movement.</span></figcaption>
        <div class="gn-scroll" tabindex="0" role="region" aria-label="Chapter 3 comic strip, scroll sideways on small screens">
          <img src="<?= $base ?>/img/story/chapter-3.jpg" width="1122" height="308" alt="Chapter 3, Assembling the Team: comic panels 7 to 11. Panel 7, University of Greenwich. Panel 8, Alan joins. Panel 9, The Swarm. Panel 10, Take Your Shot (with Slenky and Sony). Panel 11, A BAFTA nominee." loading="lazy">
        </div>
      </figure>
      <figure class="gn-ch" id="gn-c4">
        <figcaption class="sr"><span class="eyebrow">Chapter 4</span><b>SkillsHiveX</b><span class="muted">Fifteen years on. A thriving community. A brighter together.</span></figcaption>
        <div class="gn-scroll" tabindex="0" role="region" aria-label="Chapter 4 comic strip, scroll sideways on small screens">
          <img src="<?= $base ?>/img/story/chapter-4.jpg" width="1122" height="420" alt="Chapter 4, SkillsHiveX: comic panels 12 to 14. Panel 12, 15 years of building. Panel 13, A community that stewards itself. Panel 14, Come and be part of it." loading="lazy">
        </div>
      </figure>
            <details class="gn-details">
        <summary>Read the story as text</summary>
        <div class="stack"><h3>Chapter 1: The Maverick</h3><ol class="gn-text"><li><b>1. 13 years of saying yes</b> Thirteen years in corporate life. I said yes to every opportunity. Every project. Every challenge. Solving problems, learning fast, taking on more.</li><li><b>2. The restructure</b> Then came the restructure. The landscape changed. Uncertainty grew. And my autonomy, the thing I valued most, started to disappear.</li><li><b>3. The leaving drinks question</b> At the leaving drinks, a colleague asked: &quot;So, what&#x27;s your exit plan?&quot; The honest answer? I didn&#x27;t really have one. But I knew I wanted the community to own their future, not some investor looking to extract value.</li></ol><h3>Chapter 2: The First Hive</h3><ol class="gn-text"><li><b>4. The 2010 platform</b> In 2010, I built a platform to bring skilled people together. A place to connect talent, ideas and opportunities.</li><li><b>5. A £20–30k investment</b> I invested £20–30k to get it off the ground. But it didn&#x27;t gain the traction I&#x27;d hoped for. It was a setback. Not a defeat.</li><li><b>6. Rethink and keep going</b> So I stepped back, rethought the approach and kept going. The model was still strong; it just didn&#x27;t need a complex platform. I could deliver it using everyday tools, focusing on people, partnerships and real-world collaboration.</li></ol><h3>Chapter 3: Assembling the Team</h3><ol class="gn-text"><li><b>7. University of Greenwich</b> We put the model into practice at UoG, creating pop-up teams to solve real challenges for businesses in the South East. It showed what was possible when the right people come together.</li><li><b>8. Alan joins</b> Alan joined while completing his MBA, bringing experience, structure and a calm, steady perspective. A hugely important ally in the journey.</li><li><b>9. The Swarm</b> Together we launched The Swarm, bringing students and diverse talent together to work on real projects. Fresh thinking. New perspectives. A true collaboration.</li><li><b>10. Take Your Shot (with Slenky and Sony)</b> We created Take Your Shot with Slenky and Sony, giving emerging talent a platform to develop their skills and showcase their creativity.</li><li><b>11. A BAFTA nominee</b> That journey led to an incredible moment: one of the talented individuals we supported went on to win awards and a BAFTA nomination.</li></ol><h3>Chapter 4: SkillsHiveX</h3><ol class="gn-text"><li><b>12. 15 years of building</b> Fifteen years of building, learning and adapting. Creating pop-up teams, connecting skills and helping great people do meaningful work together.</li><li><b>13. A community that stewards itself</b> Today, SkillsHiveX is a community of people and teams who create value together. It&#x27;s bigger than any one of us: a self-stewarding ecosystem that opens up opportunities and helps more people thrive.</li><li><b>14. Come and be part of it</b> This is just the beginning. Come and be part of a growing community, where different skills, experiences and perspectives create real opportunities. A brighter together.</li></ol></div>
      </details>
    </div>
  </section>
  <div class="gn-box" id="gnBox" hidden role="dialog" aria-modal="true" aria-label="The SkillsHiveX origin story, full page">
    <button class="gn-close" type="button" id="gnClose">Close</button>
    <img src="<?= $base ?>/img/story/novel.jpg" width="1122" height="1402" alt="The SkillsHiveX origin story as a four-chapter graphic-novel page, from a question at a Royal Mail leaving do to the community today, including Alan joining while completing his MBA.">
  </div>
  <section class="blk alt band">
    <div class="wrap stack">
      <span class="eyebrow">The manifesto</span>
      <h2>Six verbs for how we work together</h2>
      <div class="explain" style="margin-top:20px">
        <div><strong><em>Sense</em></strong><p class="muted">Notice what's happening in members' work and in the wider market.</p></div>
        <div><strong><em>Invite</em></strong><p class="muted">Open opportunities to the people who could add most.</p></div>
        <div><strong><em>Consent</em></strong><p class="muted">Nobody is committed to anything they haven't agreed to.</p></div>
        <div><strong><em>Steward</em></strong><p class="muted">Look after the client, the team and the hive, in that order of care.</p></div>
        <div><strong><em>Learn</em></strong><p class="muted">Every project ends with an honest retrospective.</p></div>
        <div><strong><em>Integrate</em></strong><p class="muted">Feed what we learn back into how the hive works.</p></div>
      </div>
      <p class="muted" data-note="Link to full manifesto and communication guide once published">The full manifesto and communication guide are available to members.</p>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
