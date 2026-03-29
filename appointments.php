<?php $pageTitle = 'Preset Appointments — BeaconFMO'; ?>
<?php include 'header.php'; ?>

<style>
/* ─── APPOINTMENTS PAGE STYLES ─── */
.page-hero {
  padding-top: 72px;
  min-height: 55vh;
  background: var(--charcoal);
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  position: relative;
  overflow: hidden;
}
.page-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(184,146,42,0.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(184,146,42,0.04) 1px, transparent 1px);
  background-size: 48px 48px;
  pointer-events: none;
}
.hero-inner { position: relative; z-index: 1; max-width: 740px; padding: 60px 24px 70px; }
.hero-eyebrow { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 2.5px; color: var(--gold); margin-bottom: 22px; }
.hero-headline { font-family: 'Cormorant Garamond', serif; font-size: clamp(38px, 5.5vw, 64px); font-weight: 600; line-height: 1.1; color: var(--white); margin-bottom: 22px; }
.hero-headline em { font-style: italic; color: var(--gold); }
.hero-sub { font-size: 17px; color: rgba(255,255,255,0.6); line-height: 1.7; max-width: 600px; margin: 0 auto 36px; }
.hero-buttons { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
.btn-ghost-light { color: var(--gold-muted); border: 1px solid rgba(184,146,42,0.5); padding: 14px 32px; font-size: 14px; font-weight: 600; border-radius: var(--radius); }
.btn-ghost-light:hover { border-color: var(--gold); color: var(--gold); background: rgba(184,146,42,0.08); }
.btn-ghost-light::after { content: none; }

/* Difference / Comparison */
.difference { padding: 100px 10vw; background: var(--cream); }
.section-label-dark { color: var(--gold); }
.difference-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 56px; margin-top: 48px; align-items: start; }
.difference-text p { font-size: 16px; font-weight: 300; line-height: 1.85; color: var(--text-secondary); }
.comparison-card { background: var(--white); border: 1px solid var(--border); border-radius: 6px; overflow: hidden; }
.comparison-header { display: grid; grid-template-columns: 1fr 1fr; background: var(--charcoal); }
.comparison-header span { padding: 16px 24px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; color: rgba(255,255,255,0.5); }
.comparison-header span:last-child { color: var(--gold); }
.comparison-row { display: grid; grid-template-columns: 1fr 1fr; border-bottom: 1px solid var(--border-light); }
.comparison-row:last-child { border-bottom: none; }
.comparison-traditional { padding: 16px 24px; font-size: 14px; color: var(--text-muted); line-height: 1.5; }
.comparison-beacon { padding: 16px 24px; font-size: 14px; color: var(--text-primary); font-weight: 500; line-height: 1.5; background: rgba(184,146,42,0.04); }

/* Timeline */
.how-it-works { padding: 100px 10vw; background: var(--charcoal-mid); }
.section-label-light { color: var(--gold); }
.how-it-works .section-headline { color: var(--white); }
.how-it-works .section-headline em { color: var(--gold); }
.timeline { display: flex; flex-direction: column; gap: 0; margin-top: 56px; position: relative; padding-left: 40px; }
.timeline::before { content: ''; position: absolute; left: 14px; top: 0; bottom: 0; width: 1px; background: rgba(184,146,42,0.2); }
.timeline-step { position: relative; padding: 28px 0 28px 28px; border-bottom: 1px solid rgba(255,255,255,0.04); }
.timeline-step:last-child { border-bottom: none; }
.timeline-number { position: absolute; left: -40px; top: 32px; font-family: 'Cormorant Garamond', serif; font-size: 20px; font-weight: 700; color: var(--gold); width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; background: var(--charcoal-mid); z-index: 1; }
.timeline-title { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: var(--white); margin-bottom: 10px; }
.timeline-desc { font-size: 15px; color: rgba(255,255,255,0.55); line-height: 1.7; }

/* Stats Ticker */
.stats-ticker {
  background: var(--gold);
  padding: 13px 0;
  overflow: hidden;
  white-space: nowrap;
  border-top: 1px solid rgba(0,0,0,0.06);
  border-bottom: 1px solid rgba(0,0,0,0.06);
}
.stats-ticker-inner {
  display: inline-flex;
  animation: statsTicker 28s linear infinite;
}
.stats-ticker-item {
  font-size: 11.5px;
  font-weight: 500;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: var(--charcoal);
  padding: 0 38px;
}
.stats-ticker-sep {
  color: rgba(26,25,23,0.35);
  font-size: 10px;
  align-self: center;
}
@keyframes statsTicker {
  from { transform: translateX(0); }
  to   { transform: translateX(-50%); }
}

/* Testimonials */
.testimonials { padding: 100px 10vw; background: var(--cream); }
.section-label-dark { color: var(--gold); }
.testimonials-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; margin-top: 48px; }
.testimonial-card { background: var(--white); border: 1px solid var(--border); border-radius: 6px; padding: 36px 32px; }
.testimonial-quote { font-size: 16px; font-style: italic; font-weight: 300; line-height: 1.8; color: var(--text-secondary); margin-bottom: 24px; }
.testimonial-attr { font-size: 14px; font-weight: 600; color: var(--text-primary); margin-bottom: 4px; }
.testimonial-meta { font-size: 13px; color: var(--text-muted); }

/* Final CTA */
.final-cta { padding: 100px 10vw; background: var(--charcoal); text-align: center; position: relative; overflow: hidden; }
.final-cta::before { content: ''; position: absolute; inset: 0; background-image: linear-gradient(rgba(184,146,42,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(184,146,42,0.03) 1px, transparent 1px); background-size: 60px 60px; pointer-events: none; }
.final-cta-inner { position: relative; z-index: 1; }
.final-cta .section-headline { color: var(--white); margin-bottom: 18px; }
.final-cta .section-headline em { color: var(--gold); }
.final-cta-sub { font-size: 17px; font-weight: 300; color: rgba(255,255,255,0.5); max-width: 520px; margin: 0 auto 36px; line-height: 1.7; }
.final-cta-links { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; margin-bottom: 20px; }
.back-link { font-size: 14px; font-weight: 600; color: var(--gold-muted); transition: color 0.25s; }
.back-link:hover { color: var(--gold); }

@media (max-width: 860px) {
  .difference { padding: 80px 7vw; }
  .difference-grid { grid-template-columns: 1fr; }
  .how-it-works { padding: 80px 7vw; }
  .testimonials { padding: 80px 7vw; }
  .testimonials-grid { grid-template-columns: 1fr; }
  .final-cta { padding: 80px 7vw; }
}
</style>


<!-- ── Hero ── -->
<section class="page-hero">
  <div class="hero-inner">
    <p class="hero-eyebrow reveal">Marketing Services &mdash; Preset Appointments</p>
    <h1 class="hero-headline reveal">Qualified Virtual Appointments, <em>Ready to Close.</em></h1>
    <p class="hero-sub reveal">Stop cold-calling. We connect you with retirement-age prospects via scheduled virtual meetings &mdash; confirmed times, pre-qualified financials, and a reason to listen. No windshield time. No no-shows.</p>
    <div class="hero-buttons reveal">
      <a href="index.php#contact" class="btn-primary">Get Started</a>
      <a href="#how-it-works" class="btn-ghost btn-ghost-light">How It Works</a>
    </div>
  </div>
</section>

<!-- ── Difference ── -->
<section class="difference">
  <div class="section-label section-label-dark reveal">Why Preset Appointments</div>
  <h2 class="section-headline reveal">Not all appointments are <em>created equal.</em> Ours come ready.</h2>
  <div class="difference-grid">
    <div class="difference-text reveal">
      <p>Most appointment-setting services deliver unqualified names &mdash; people who barely remember opting in, have no real assets to allocate, or simply agreed to get off the phone. The result is wasted time and a calendar full of no-shows.</p>
      <br>
      <p>Beacon's preset virtual appointment program pre-screens every prospect for retirement timeline, investable assets, and genuine interest in income planning. When you join the call, the prospect is expecting you and already understands the conversation topic. That changes everything.</p>
      <br>
      <p><strong>And here's the best part: this is a production-based program, provided to our producers at no cost.</strong> We invest in your success because when you grow, we grow. No upfront fees, no monthly minimums &mdash; just qualified appointments on your calendar.</p>
    </div>
    <div class="comparison-card reveal">
      <div class="comparison-header">
        <span>Traditional Lead</span>
        <span>Beacon Appointment</span>
      </div>
      <div class="comparison-row">
        <div class="comparison-traditional">Cold name from a list</div>
        <div class="comparison-beacon">Pre-screened, confirmed prospect</div>
      </div>
      <div class="comparison-row">
        <div class="comparison-traditional">You chase them</div>
        <div class="comparison-beacon">They're expecting you on a scheduled video call</div>
      </div>
      <div class="comparison-row">
        <div class="comparison-traditional">No financial pre-qualification</div>
        <div class="comparison-beacon">Asset-qualified for annuity suitability</div>
      </div>
      <div class="comparison-row">
        <div class="comparison-traditional">25&ndash;40% show rate</div>
        <div class="comparison-beacon">85%+ confirmed show rate</div>
      </div>
    </div>
  </div>
</section>

<!-- ── How It Works ── -->
<section class="how-it-works" id="how-it-works">
  <div style="max-width:1100px;margin:0 auto">
    <div class="section-label section-label-light reveal">How It Works</div>
    <h2 class="section-headline reveal">From prospect identification to <em>your calendar</em> in four steps.</h2>
    <div class="timeline">
      <div class="timeline-step reveal">
        <div class="timeline-number">01</div>
        <h3 class="timeline-title">Prospect Identification</h3>
        <p class="timeline-desc">Our team identifies retirement-age homeowners in your target area using financial, demographic, and behavioral data.</p>
      </div>
      <div class="timeline-step reveal">
        <div class="timeline-number">02</div>
        <h3 class="timeline-title">Initial Outreach</h3>
        <p class="timeline-desc">Trained appointment setters contact prospects by phone. The conversation is educational &mdash; focused on retirement income planning, not sales.</p>
      </div>
      <div class="timeline-step reveal">
        <div class="timeline-number">03</div>
        <h3 class="timeline-title">Qualification &amp; Confirmation</h3>
        <p class="timeline-desc">Prospects who express interest are pre-qualified on age, timeline, and assets. Virtual appointments are confirmed with date, time, and a video meeting link.</p>
      </div>
      <div class="timeline-step reveal">
        <div class="timeline-number">04</div>
        <h3 class="timeline-title">Delivery to You</h3>
        <p class="timeline-desc">You receive a complete prospect brief: name, age, financial snapshot, reason for interest, and a confirmed virtual meeting link. Log on and do what you do best.</p>
      </div>
    </div>
  </div>
</section>

<!-- ── Stats Ticker ── -->
<div class="stats-ticker" aria-hidden="true">
  <div class="stats-ticker-inner">
    <span class="stats-ticker-item">85%+ Confirmed Show Rate</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">$250K+ Average Prospect Assets</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">2.2x ROI vs. Direct Mail Seminars</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">Pre-Qualified Virtual Appointments</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">No Cost to Producers</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">85%+ Confirmed Show Rate</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">$250K+ Average Prospect Assets</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">2.2x ROI vs. Direct Mail Seminars</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">Pre-Qualified Virtual Appointments</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">No Cost to Producers</span><span class="stats-ticker-sep"> · </span>
  </div>
</div>

<!-- ── Testimonials ── -->
<section class="testimonials">
  <div class="section-label section-label-dark reveal">From the Field</div>
  <h2 class="section-headline reveal">Agents who switched to presets <em>never went back.</em></h2>
  <div class="testimonials-grid">
    <div class="testimonial-card reveal">
      <p class="testimonial-quote">I spent 15 years doing dinner seminars. The ROI was getting worse every year. Preset appointments cut my marketing spend in half and my close rate went up. I wish I'd switched five years ago.</p>
      <div>
        <p class="testimonial-attr">Robert K., Independent Producer, Arizona</p>
        <p class="testimonial-meta">$2.1M placed</p>
      </div>
    </div>
    <div class="testimonial-card reveal">
      <p class="testimonial-quote">The prospect brief is the game-changer. Joining a virtual meeting already knowing the client's age, assets, and what triggered their interest &mdash; that changes the entire dynamic. I close more in the first meeting now.</p>
      <div>
        <p class="testimonial-attr">Sarah M., Annuity Specialist, Ohio</p>
        <p class="testimonial-meta">9 years in the field</p>
      </div>
    </div>
  </div>
</section>

<!-- ── Final CTA ── -->
<section class="final-cta">
  <div class="final-cta-inner">
    <h2 class="section-headline reveal">Ready to stop chasing and <em>start closing?</em></h2>
    <p class="final-cta-sub reveal">Contract with Beacon and get access to our preset virtual appointment program &mdash; at no cost to you.</p>
    <div class="final-cta-links reveal">
      <a href="index.php#contact" class="btn-primary">Contact Us</a>
    </div>
    <a href="index.php" class="back-link reveal">Back to Home &rarr;</a>
  </div>
</section>

<?php include 'footer.php'; ?>
