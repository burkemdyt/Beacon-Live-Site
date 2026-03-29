<?php $pageTitle = 'AI Lead Generation — BeaconFMO'; ?>
<?php include 'header.php'; ?>

<style>
/* ─── AI LEADS PAGE STYLES ─── */
.container { max-width: 1140px; margin: 0 auto; padding: 0 24px; }

.page-hero {
  padding-top: 72px;
  min-height: 55vh;
  background: var(--charcoal);
  display: flex;
  align-items: center;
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
.hero-content { position: relative; text-align: center; max-width: 740px; margin: 0 auto; padding: 60px 24px 70px; }
.hero-eyebrow { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 2.5px; color: var(--gold); margin-bottom: 22px; }
.hero-content h1 { font-family: 'Cormorant Garamond', serif; font-size: clamp(38px, 5.5vw, 64px); font-weight: 600; line-height: 1.1; color: var(--white); margin-bottom: 22px; }
.hero-content h1 em { font-style: italic; color: var(--gold); }
.hero-content .hero-sub { font-size: 17px; color: rgba(255,255,255,0.6); line-height: 1.7; max-width: 600px; margin: 0 auto 36px; }
.hero-buttons { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
.page-hero .btn-ghost { color: var(--gold-muted); border: 1px solid rgba(184,146,42,0.5); padding: 14px 32px; font-size: 14px; font-weight: 600; border-radius: var(--radius); }
.page-hero .btn-ghost:hover { border-color: var(--gold); color: var(--gold); background: rgba(184,146,42,0.08); }
.page-hero .btn-ghost::after { content: none; }

/* Problems */
.problems { padding: 100px 0; background: var(--cream); }
.problems-header { max-width: 620px; margin-bottom: 56px; }
.problems-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
.problem-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius); padding: 36px 30px; }
.problem-num { font-family: 'Cormorant Garamond', serif; font-size: 36px; font-weight: 700; color: var(--gold); line-height: 1; margin-bottom: 14px; }
.problem-card h3 { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; margin-bottom: 12px; color: var(--text-primary); }
.problem-card p { font-size: 15px; color: var(--text-secondary); line-height: 1.7; }

/* How It Works */
.how-it-works { padding: 100px 0; background: var(--charcoal-mid); }
.how-header { max-width: 580px; margin-bottom: 56px; }
.how-header .section-headline { color: var(--white); }
.how-header .section-headline em { color: var(--gold); }
.steps-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
.step-card { background: var(--charcoal-light); border: 1px solid rgba(184,146,42,0.12); border-radius: var(--radius); padding: 36px 30px; }
.step-num { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; color: var(--gold); margin-bottom: 16px; }
.step-card h3 { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: var(--white); margin-bottom: 14px; }
.step-card p { font-size: 15px; color: rgba(255,255,255,0.55); line-height: 1.7; }

/* Features */
.features { padding: 100px 0; background: var(--white); }
.features-header { max-width: 580px; margin-bottom: 56px; }
.features-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
.feature-card { background: var(--cream); border: 1px solid var(--border); border-radius: var(--radius); padding: 36px 32px; }
.feature-icon { width: 44px; height: 44px; margin-bottom: 18px; }
.feature-icon svg { width: 44px; height: 44px; }
.feature-card h3 { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: var(--text-primary); margin-bottom: 12px; }
.feature-card p { font-size: 15px; color: var(--text-secondary); line-height: 1.7; }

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

/* CTA */
.page-cta { padding: 100px 0; background: var(--charcoal); text-align: center; }
.page-cta .section-headline { color: var(--white); max-width: 600px; margin: 0 auto 18px; }
.page-cta .section-headline em { color: var(--gold); }
.cta-sub { font-size: 17px; color: rgba(255,255,255,0.55); max-width: 520px; margin: 0 auto 36px; line-height: 1.7; }
.cta-buttons { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; align-items: center; }
.cta-ghost-link { font-size: 14px; font-weight: 600; color: var(--gold-muted); transition: color 0.25s; }
.cta-ghost-link:hover { color: var(--gold); }

@media (max-width: 860px) {
  .problems-grid, .steps-grid { grid-template-columns: 1fr; }
  .features-grid { grid-template-columns: 1fr; }
}
</style>


<!-- ═══ HERO ═══ -->
<section class="page-hero">
  <div class="container">
    <div class="hero-content reveal">
      <p class="hero-eyebrow">Marketing Services &mdash; AI Lead Generation</p>
      <h1>AI-Powered Leads That <em>Actually Convert.</em></h1>
      <p class="hero-sub">Stop chasing cold lists. Our AI identifies retirement-ready prospects based on real data &mdash; age, assets, life events &mdash; and delivers them exclusively to your desk.</p>
      <div class="hero-buttons">
        <a href="index.php#contact" class="btn-primary">Get Started</a>
        <a href="#how-it-works" class="btn-ghost">See How It Works</a>
      </div>
    </div>
  </div>
</section>

<!-- ═══ PROBLEMS ═══ -->
<section class="problems">
  <div class="container">
    <div class="problems-header reveal">
      <div class="section-label">Why AI Leads</div>
      <h2 class="section-headline">Old-school lead gen is <em>broken</em>. Here's what agents tell us.</h2>
    </div>
    <div class="problems-grid">
      <div class="problem-card reveal">
        <div class="problem-num">01</div>
        <h3>Shared Leads</h3>
        <p>You pay $30 for a lead that five other agents already called. By the time you dial, the prospect is annoyed.</p>
      </div>
      <div class="problem-card reveal">
        <div class="problem-num">02</div>
        <h3>Outdated Data</h3>
        <p>Direct mail lists from 2019. Internet leads that bounced three inboxes ago. You're burning budget on ghosts.</p>
      </div>
      <div class="problem-card reveal">
        <div class="problem-num">03</div>
        <h3>No Pre-Qualification</h3>
        <p>A "lead" that turns out to be a 32-year-old with $4K in savings isn't a lead. It's a waste of your afternoon.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ HOW IT WORKS ═══ -->
<section class="how-it-works" id="how-it-works">
  <div class="container">
    <div class="how-header reveal">
      <div class="section-label">How It Works</div>
      <h2 class="section-headline">From data to <em>doorstep</em> in three steps.</h2>
    </div>
    <div class="steps-grid">
      <div class="step-card reveal">
        <div class="step-num">Step 01</div>
        <h3>AI Identification</h3>
        <p>Our models analyze public financial data, life-event triggers, and demographic patterns to identify prospects with annuity-appropriate profiles &mdash; retirement-age, asset-holding, and actively planning.</p>
      </div>
      <div class="step-card reveal">
        <div class="step-num">Step 02</div>
        <h3>Qualification &amp; Scoring</h3>
        <p>Each prospect is scored on readiness-to-buy. Only leads above our qualification threshold make it to your queue. No tire-kickers, no unqualified names.</p>
      </div>
      <div class="step-card reveal">
        <div class="step-num">Step 03</div>
        <h3>Exclusive Delivery</h3>
        <p>Leads are delivered in real-time to your CRM or inbox. Every lead is exclusive to you &mdash; never shared, never resold. Your territory, your prospects.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ FEATURES ═══ -->
<section class="features">
  <div class="container">
    <div class="features-header reveal">
      <div class="section-label">What's Included</div>
      <h2 class="section-headline">Everything you need to <em>start closing</em> from day one.</h2>
    </div>
    <div class="features-grid">
      <div class="feature-card reveal">
        <div class="feature-icon">
          <svg viewBox="0 0 44 44" fill="none">
            <rect x="4" y="4" width="36" height="36" rx="2" stroke="#b8922a" stroke-width="1.4" fill="none"/>
            <line x1="22" y1="4" x2="22" y2="40" stroke="#b8922a" stroke-width="1" stroke-dasharray="3 3"/>
            <line x1="4" y1="22" x2="40" y2="22" stroke="#b8922a" stroke-width="1" stroke-dasharray="3 3"/>
            <circle cx="14" cy="14" r="4" fill="none" stroke="#b8922a" stroke-width="1.2"/>
            <circle cx="30" cy="30" r="4" fill="none" stroke="#b8922a" stroke-width="1.2"/>
          </svg>
        </div>
        <h3>Exclusive Territory</h3>
        <p>Your leads come from your defined geography. No overlap, no competition from other agents using the same system.</p>
      </div>
      <div class="feature-card reveal">
        <div class="feature-icon">
          <svg viewBox="0 0 44 44" fill="none">
            <circle cx="22" cy="22" r="17" stroke="#b8922a" stroke-width="1.4" fill="none"/>
            <polyline points="14,22 20,28 30,16" stroke="#b8922a" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
        <h3>Real-Time Delivery</h3>
        <p>Leads hit your inbox or CRM within minutes of qualification. Speed-to-contact is everything &mdash; we optimize for it.</p>
      </div>
      <div class="feature-card reveal">
        <div class="feature-icon">
          <svg viewBox="0 0 44 44" fill="none">
            <rect x="6" y="6" width="32" height="32" rx="2" stroke="#b8922a" stroke-width="1.4" fill="none"/>
            <line x1="6" y1="14" x2="38" y2="14" stroke="#b8922a" stroke-width="1"/>
            <line x1="6" y1="22" x2="38" y2="22" stroke="#b8922a" stroke-width="1"/>
            <line x1="6" y1="30" x2="38" y2="30" stroke="#b8922a" stroke-width="1"/>
            <circle cx="12" cy="18" r="1.5" fill="#b8922a"/>
            <circle cx="12" cy="26" r="1.5" fill="#b8922a"/>
            <circle cx="12" cy="34" r="1.5" fill="#b8922a"/>
          </svg>
        </div>
        <h3>Prospect Dossier</h3>
        <p>Every lead includes age, estimated assets, life event trigger, and a suggested approach script. You walk in prepared.</p>
      </div>
      <div class="feature-card reveal">
        <div class="feature-icon">
          <svg viewBox="0 0 44 44" fill="none">
            <rect x="4" y="10" width="36" height="28" rx="2" stroke="#b8922a" stroke-width="1.4" fill="none"/>
            <polyline points="10,32 18,22 24,26 34,16" stroke="#b8922a" stroke-width="1.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="34" cy="16" r="2" fill="#b8922a"/>
          </svg>
        </div>
        <h3>Performance Dashboard</h3>
        <p>Track conversion rates, ROI, and pipeline value. See exactly what's working and where to double down.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ STATS TICKER ═══ -->
<div class="stats-ticker" aria-hidden="true">
  <div class="stats-ticker-inner">
    <span class="stats-ticker-item">Higher Conversion, Better Quality, Same Cost</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">100% Exclusive Leads</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">Sales System to Manage Them Properly</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">Never Shared, Never Resold</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">AI-Identified &amp; Pre-Qualified</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">Higher Conversion, Better Quality, Same Cost</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">100% Exclusive Leads</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">Sales System to Manage Them Properly</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">Never Shared, Never Resold</span><span class="stats-ticker-sep"> · </span>
    <span class="stats-ticker-item">AI-Identified &amp; Pre-Qualified</span><span class="stats-ticker-sep"> · </span>
  </div>
</div>

<!-- ═══ CTA ═══ -->
<section class="page-cta">
  <div class="container">
    <h2 class="section-headline reveal">Ready to fill your pipeline with <em>qualified prospects?</em></h2>
    <p class="cta-sub reveal">Contract with Beacon and get access to AI lead generation as part of our marketing platform.</p>
    <div class="cta-buttons reveal">
      <a href="index.php#contact" class="btn-primary">Contact Us</a>
      <a href="index.php" class="cta-ghost-link">Back to Home &rarr;</a>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
