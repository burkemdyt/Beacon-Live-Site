<?php $pageTitle = 'Our Story — BeaconFMO'; ?>
<?php include 'header.php'; ?>

<style>
/* ─── ABOUT PAGE STYLES ─── */
.about-hero {
  background: var(--charcoal);
  min-height: 55vh;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 140px 10vw 100px;
  position: relative;
  overflow: hidden;
}
.about-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(184,146,42,0.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(184,146,42,0.04) 1px, transparent 1px);
  background-size: 60px 60px;
  pointer-events: none;
}
.about-hero .hero-inner { position: relative; z-index: 1; max-width: 800px; }
.about-hero .section-label { justify-content: center; margin-bottom: 28px; }
.about-hero .hero-headline {
  font-family: 'Cormorant Garamond', serif;
  font-size: clamp(38px, 4.5vw, 64px);
  font-weight: 500;
  line-height: 1.12;
  color: var(--white);
  margin-bottom: 24px;
}
.about-hero .hero-headline em { font-style: italic; color: var(--gold-light); }
.about-hero .hero-sub {
  font-size: 17px;
  font-weight: 300;
  line-height: 1.8;
  color: rgba(255,255,255,0.55);
  max-width: 560px;
  margin: 0 auto;
}

/* Problem */
.problem { background: var(--cream); padding: 120px 10vw; }
.problem-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; margin-top: 48px; align-items: start; }
.problem-text p { font-size: 16px; font-weight: 300; line-height: 1.85; color: var(--text-secondary); margin-bottom: 20px; }
.pain-card { background: var(--charcoal); border-radius: 6px; padding: 44px 40px; }
.pain-item { display: flex; gap: 18px; align-items: flex-start; padding: 18px 0; border-bottom: 1px solid rgba(255,255,255,0.06); }
.pain-item:last-child { border-bottom: none; }
.pain-num { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 500; color: var(--gold); opacity: 0.6; line-height: 1; min-width: 30px; }
.pain-label { font-size: 15px; font-weight: 400; color: rgba(255,255,255,0.78); line-height: 1.5; }

/* Why We Started */
.why-started { background: var(--white); padding: 120px 10vw; }
.why-content { max-width: 720px; margin-top: 48px; }
.why-content p { font-size: 16px; font-weight: 300; line-height: 1.85; color: var(--text-secondary); margin-bottom: 22px; }
.quote-callout { margin: 48px 0; padding: 36px 0 36px 32px; border-left: 3px solid var(--gold); }
.quote-callout p { font-family: 'Cormorant Garamond', serif; font-size: clamp(22px, 2.4vw, 30px); font-style: italic; font-weight: 500; color: var(--gold); line-height: 1.45; margin-bottom: 0; }

/* Values */
.values { background: var(--cream-dark); padding: 120px 10vw; }
.values-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; margin-top: 56px; }
.value-card { background: var(--white); border: 1px solid var(--border); border-radius: 6px; padding: 44px 36px; transition: transform 0.3s, box-shadow 0.3s; }
.value-card:hover { transform: translateY(-3px); box-shadow: 0 8px 32px rgba(0,0,0,0.06); }
.value-icon { width: 44px; height: 44px; margin-bottom: 24px; }
.value-icon svg { width: 100%; height: 100%; }
.value-card h3 { font-family: 'Cormorant Garamond', serif; font-size: 24px; font-weight: 600; color: var(--text-primary); margin-bottom: 14px; }
.value-card p { font-size: 15px; font-weight: 300; line-height: 1.75; color: var(--text-secondary); }

/* About CTA */
.about-cta {
  background: var(--charcoal);
  text-align: center;
  padding: 100px 10vw;
  position: relative;
  overflow: hidden;
}
.about-cta::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(184,146,42,0.03) 1px, transparent 1px),
    linear-gradient(90deg, rgba(184,146,42,0.03) 1px, transparent 1px);
  background-size: 60px 60px;
  pointer-events: none;
}
.about-cta .cta-inner { position: relative; z-index: 1; }
.about-cta .section-headline { color: var(--white); margin-bottom: 18px; }
.about-cta .section-headline em { color: var(--gold-light); }
.cta-sub { font-size: 17px; font-weight: 300; line-height: 1.7; color: rgba(255,255,255,0.5); max-width: 520px; margin: 0 auto 40px; }
.cta-actions { display: flex; align-items: center; justify-content: center; gap: 32px; flex-wrap: wrap; }

@media (max-width: 860px) {
  .problem { padding: 80px 7vw; }
  .problem-grid { grid-template-columns: 1fr; gap: 40px; }
  .why-started { padding: 80px 7vw; }
  .values { padding: 80px 7vw; }
  .values-grid { grid-template-columns: 1fr; gap: 20px; }
  .about-hero { padding: 120px 7vw 80px; min-height: 45vh; }
  .about-cta { padding: 80px 7vw; }
}
</style>


<!-- ─── HERO ─── -->
<section class="about-hero">
  <div class="hero-inner">
    <div class="section-label reveal">Our Story</div>
    <h1 class="hero-headline reveal">Built Because Agents <em>Deserved Better.</em></h1>
    <p class="hero-sub reveal">Beacon was founded to fix what's broken in annuity distribution — and to finally put independent agents first.</p>
  </div>
</section>

<!-- ─── THE PROBLEM ─── -->
<section class="problem">
  <div class="section-label reveal">The Industry Problem</div>
  <h2 class="section-headline reveal">Most FMOs were built for <em>carriers</em>, not agents.</h2>
  <div class="problem-grid">
    <div class="problem-text reveal">
      <p>For decades, the FMO model has operated the same way: collect overrides from carriers, recruit as many agents as possible, and move on to the next name. Producers aren't partners — they're a line on a spreadsheet. The support isn't personal, and the marketing isn't either.</p>
      <p>The result? Agents who are genuinely trying to grow their practice are left without the tools to do it. No dedicated support when a case gets complicated. No marketing strategy tailored to their market. No one investing in their brand or helping them stand out in a crowded field.</p>
      <p>We built Beacon because we believe agents deserve more than a contract and a commission schedule. They deserve a partner that's invested in growing their brand — not just collecting overrides off their production.</p>
    </div>
    <div class="pain-card reveal">
      <div class="pain-item">
        <span class="pain-num">01</span>
        <span class="pain-label">Voicemail-only support</span>
      </div>
      <div class="pain-item">
        <span class="pain-num">02</span>
        <span class="pain-label">Producers treated as names on a spreadsheet</span>
      </div>
      <div class="pain-item">
        <span class="pain-num">03</span>
        <span class="pain-label">Generic, one-size-fits-all marketing</span>
      </div>
      <div class="pain-item">
        <span class="pain-num">04</span>
        <span class="pain-label">No investment in growing your brand</span>
      </div>
    </div>
  </div>
</section>

<!-- ─── WHY WE STARTED ─── -->
<section class="why-started">
  <div class="section-label reveal">Why We Started</div>
  <h2 class="section-headline reveal">We saw agents feeling left behind — not because they couldn't sell, but because <em>no one was building with them.</em></h2>
  <div class="why-content">
    <p class="reveal">Beacon was founded by people who lived the independent agent experience. We sat in the same kitchen-table appointments. We waited on the same hold lines. We watched talented producers — people who genuinely cared about their clients' retirements — feel like the industry was moving forward without them. The tools were changing, the marketing landscape was evolving, and no one was helping them keep up.</p>
    <div class="quote-callout reveal">
      <p>We didn't build Beacon to be the biggest. We built it to be the one agents actually want to stay with.</p>
    </div>
    <p class="reveal">The pattern was always the same: an agent would get excited about the annuity space, contract with an FMO, and then realize they were on their own. Cases would stall for weeks because no one was tracking them. Marketing meant a generic flyer with someone else's branding on it. And when they asked for help building their practice into something recognizable — something their clients could trust on sight — they were met with silence.</p>
    <p class="reveal">We built Beacon from the ground up to be the FMO we wished we had. One where every agent gets a dedicated case manager. One where carrier access is broad and immediate. One where marketing isn't an afterthought — it's a core part of how we help agents build a real, recognizable brand.</p>
  </div>
</section>

<!-- ─── VALUES ─── -->
<section class="values">
  <div class="section-label reveal">Our Values</div>
  <h2 class="section-headline reveal">The principles that <em>guide everything</em> we do.</h2>
  <div class="values-grid">
    <div class="value-card reveal">
      <div class="value-icon">
        <svg viewBox="0 0 44 44" fill="none">
          <path d="M22 4L38 12V24C38 33.3 30.8 39.6 22 42C13.2 39.6 6 33.3 6 24V12L22 4Z" stroke="#b8922a" stroke-width="1.2" fill="none"/>
          <path d="M16 22L20 26L28 18" stroke="#b8922a" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <h3>Agent Independence</h3>
      <p>Your book is yours. Your clients are yours. We'll never hold your business hostage or push proprietary products. You stay because the partnership works — not because you're locked in.</p>
    </div>
    <div class="value-card reveal">
      <div class="value-icon">
        <svg viewBox="0 0 44 44" fill="none">
          <rect x="6" y="10" width="32" height="24" rx="2" stroke="#b8922a" stroke-width="1.2" fill="none"/>
          <circle cx="22" cy="22" r="6" stroke="#b8922a" stroke-width="1.2" fill="none"/>
          <circle cx="22" cy="22" r="2" fill="#b8922a"/>
          <line x1="6" y1="16" x2="38" y2="16" stroke="#b8922a" stroke-width="0.8" opacity="0.4"/>
          <line x1="14" y1="10" x2="14" y2="34" stroke="#b8922a" stroke-width="0.8" opacity="0.4"/>
          <line x1="30" y1="10" x2="30" y2="34" stroke="#b8922a" stroke-width="0.8" opacity="0.4"/>
        </svg>
      </div>
      <h3>Branding Built Around You</h3>
      <p>Your brand is the priority — not ours. We help you build a professional identity that your clients recognize and trust, from your marketing materials to your online presence. When prospects see your name, they should see an expert.</p>
    </div>
    <div class="value-card reveal">
      <div class="value-icon">
        <svg viewBox="0 0 44 44" fill="none">
          <path d="M22 8C15 8 10 14 10 20V28H14L16 36H28L30 28H34V20C34 14 29 8 22 8Z" stroke="#b8922a" stroke-width="1.2" fill="none" stroke-linejoin="round"/>
          <path d="M8 20C8 20 6 20 6 22C6 24 8 24 8 24" stroke="#b8922a" stroke-width="1.2" fill="none" stroke-linecap="round"/>
          <path d="M36 20C36 20 38 20 38 22C38 24 36 24 36 24" stroke="#b8922a" stroke-width="1.2" fill="none" stroke-linecap="round"/>
          <path d="M6 22H10" stroke="#b8922a" stroke-width="1"/>
          <path d="M34 22H38" stroke="#b8922a" stroke-width="1"/>
        </svg>
      </div>
      <h3>Real Human Support</h3>
      <p>When you call, a real case manager answers. Not a phone tree. Not a voicemail. A person who knows your name and your cases. Because that's how partnership is supposed to work.</p>
    </div>
  </div>
</section>

<!-- ─── CTA ─── -->
<section class="about-cta">
  <div class="cta-inner">
    <h2 class="section-headline reveal">Ready to work with an FMO that was <em>built for you?</em></h2>
    <p class="cta-sub reveal">Join the agents who stopped settling and started growing. Your book, your clients, your business — with real support behind you.</p>
    <div class="cta-actions reveal">
      <a href="index.php#contact" class="btn-primary">Contact Us</a>
      <a href="index.php#why" class="btn-ghost">See How We Work</a>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
