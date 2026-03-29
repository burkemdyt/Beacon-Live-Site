<?php $pageTitle = 'Content Creation — BeaconFMO'; ?>
<?php include 'header.php'; ?>

<style>
/* ─── CONTENT PAGE STYLES ─── */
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

/* Services Grid */
.services-section { padding: 100px 0; background: var(--cream); }
.services-header { max-width: 620px; margin-bottom: 56px; }
.services-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
.service-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius); padding: 36px 30px; transition: transform 0.3s, box-shadow 0.3s; }
.service-card:hover { transform: translateY(-3px); box-shadow: 0 8px 32px rgba(0,0,0,0.06); }
.service-card-icon { width: 40px; height: 40px; color: var(--gold); margin-bottom: 18px; }
.service-card h3 { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: var(--text-primary); margin-bottom: 12px; }
.service-card p { font-size: 15px; color: var(--text-secondary); line-height: 1.7; }

/* Why Content Matters */
.content-why { padding: 100px 0; background: var(--charcoal-mid); }
.content-why .section-label { color: var(--gold); }
.content-why .section-headline { color: var(--white); }
.content-why .section-headline em { color: var(--gold); }
.why-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 56px; margin-top: 48px; align-items: start; }
.why-text p { font-size: 16px; font-weight: 300; line-height: 1.85; color: rgba(255,255,255,0.6); margin-bottom: 20px; }
.why-stats { display: flex; flex-direction: column; gap: 28px; }
.stat-block { background: var(--charcoal-light); border: 1px solid rgba(184,146,42,0.12); border-radius: var(--radius); padding: 30px; }
.stat-number { font-family: 'Cormorant Garamond', serif; font-size: 42px; font-weight: 700; color: var(--gold); line-height: 1; margin-bottom: 8px; }
.stat-desc { font-size: 14px; color: rgba(255,255,255,0.5); line-height: 1.6; }

/* Process */
.content-process { padding: 100px 0; background: var(--white); }
.content-process .process-header { max-width: 580px; margin-bottom: 56px; }
.steps-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
.step { background: var(--cream); border: 1px solid var(--border); border-radius: var(--radius); padding: 36px 30px; }
.step-number { font-family: 'Cormorant Garamond', serif; font-size: 36px; font-weight: 700; color: var(--gold); margin-bottom: 14px; }
.step h3 { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: var(--text-primary); margin-bottom: 12px; }
.step p { font-size: 15px; color: var(--text-secondary); line-height: 1.7; }

/* CTA */
.page-cta { padding: 100px 0; background: var(--charcoal); text-align: center; position: relative; overflow: hidden; }
.page-cta::before { content: ''; position: absolute; inset: 0; background-image: linear-gradient(rgba(184,146,42,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(184,146,42,0.03) 1px, transparent 1px); background-size: 60px 60px; pointer-events: none; }
.page-cta h2 { font-family: 'Cormorant Garamond', serif; font-size: clamp(34px, 4vw, 52px); font-weight: 600; line-height: 1.15; color: var(--white); max-width: 600px; margin: 0 auto 18px; position: relative; }
.page-cta h2 em { font-style: italic; color: var(--gold); }
.page-cta p { font-size: 17px; color: rgba(255,255,255,0.55); max-width: 520px; margin: 0 auto 36px; line-height: 1.7; position: relative; }
.cta-buttons { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; align-items: center; position: relative; }
.cta-back { font-size: 14px; font-weight: 600; color: var(--gold-muted); transition: color 0.25s; }
.cta-back:hover { color: var(--gold); }

@media (max-width: 860px) {
  .services-grid { grid-template-columns: 1fr; }
  .why-grid { grid-template-columns: 1fr; }
  .steps-row { grid-template-columns: 1fr; }
}
</style>


<!-- ═══ HERO ═══ -->
<section class="page-hero">
  <div class="container">
    <div class="hero-content reveal">
      <div class="hero-eyebrow">Marketing Services — Content Creation</div>
      <h1>Professional Content That <em>Builds Trust</em> Before You Walk In.</h1>
      <p class="hero-sub">Your prospects research you before they meet you. We create compliance-ready content that positions you as the expert — so by the time they sit down, they're already sold.</p>
      <div class="hero-buttons">
        <a href="index.php#contact" class="btn-primary">Get Started</a>
        <a href="#services" class="btn-ghost">See What We Create</a>
      </div>
    </div>
  </div>
</section>

<!-- ═══ WHAT WE CREATE ═══ -->
<section class="services-section" id="services">
  <div class="container">
    <div class="services-header reveal">
      <div class="section-label">Content Services</div>
      <h2 class="section-headline">Everything your practice needs to <em>look the part</em> — and close the deal.</h2>
    </div>
    <div class="services-grid">
      <div class="service-card reveal">
        <svg class="service-card-icon" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5">
          <rect x="4" y="4" width="16" height="16" rx="2"/><rect x="24" y="4" width="16" height="16" rx="2"/>
          <rect x="4" y="24" width="16" height="16" rx="2"/><rect x="24" y="24" width="16" height="16" rx="2"/>
        </svg>
        <h3>Social Media Content</h3>
        <p>Branded posts for LinkedIn, Facebook, and Instagram. Educational content about retirement planning, annuity basics, and market commentary — written to engage, not just inform.</p>
      </div>
      <div class="service-card reveal">
        <svg class="service-card-icon" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5">
          <rect x="3" y="10" width="38" height="26" rx="2"/><polyline points="3,10 22,26 41,10"/>
        </svg>
        <h3>Email Campaigns</h3>
        <p>Drip sequences that nurture prospects from curious to committed. Pre-built for common scenarios: post-seminar follow-up, birthday outreach, rollover reminders, annual review invitations.</p>
      </div>
      <div class="service-card reveal">
        <svg class="service-card-icon" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5">
          <rect x="4" y="6" width="36" height="24" rx="2"/>
          <line x1="22" y1="30" x2="22" y2="38"/><line x1="14" y1="38" x2="30" y2="38"/>
          <line x1="12" y1="15" x2="24" y2="15"/><line x1="12" y1="20" x2="20" y2="20"/>
        </svg>
        <h3>Client Presentations</h3>
        <p>Polished slide decks for kitchen-table meetings. Carrier-neutral, compliance-reviewed, and designed to explain FIAs, MYGAs, and income riders in plain English.</p>
      </div>
      <div class="service-card reveal">
        <svg class="service-card-icon" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M8 6 C8 6 22 4 22 4 L22 36 C22 36 8 38 8 38 Z"/>
          <path d="M36 6 C36 6 22 4 22 4 L22 36 C22 36 36 38 36 38 Z"/>
          <line x1="12" y1="14" x2="18" y2="13"/><line x1="12" y1="20" x2="18" y2="19"/><line x1="12" y1="26" x2="18" y2="25"/>
        </svg>
        <h3>Educational Guides</h3>
        <p>Downloadable PDFs your prospects actually read. Topics include 'Understanding Fixed Index Annuities,' 'IRA Rollover Checklist,' 'Retirement Income Planning 101.'</p>
      </div>
      <div class="service-card reveal">
        <svg class="service-card-icon" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5">
          <circle cx="22" cy="22" r="18"/>
          <polygon points="18,14 32,22 18,30" fill="currentColor" stroke="none"/>
        </svg>
        <h3>Video Scripts</h3>
        <p>Teleprompter-ready scripts for YouTube, social reels, and webinar intros. We handle the research and compliance — you just hit record.</p>
      </div>
      <div class="service-card reveal">
        <svg class="service-card-icon" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5">
          <rect x="10" y="4" width="24" height="10" rx="1"/>
          <rect x="4" y="14" width="36" height="16" rx="2"/>
          <rect x="12" y="30" width="20" height="10" rx="1"/>
          <line x1="16" y1="34" x2="28" y2="34"/><line x1="16" y1="37" x2="24" y2="37"/>
          <circle cx="34" cy="22" r="2" fill="currentColor" stroke="none"/>
        </svg>
        <h3>Print Materials</h3>
        <p>Brochures, leave-behinds, and seminar invitations. Professionally designed, print-ready, and customized with your branding and contact information.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ WHY CONTENT MATTERS ═══ -->
<section class="content-why">
  <div class="container">
    <div class="section-label reveal">Why Content Matters</div>
    <h2 class="section-headline reveal">Agents who educate <em>close more.</em> The data proves it.</h2>
    <div class="why-grid">
      <div class="why-text reveal">
        <p>Modern consumers don't just pick up the phone and call an agent anymore. They search. They read. They compare. Before a prospect ever agrees to sit down with you, they've already spent time evaluating your online presence — your social posts, your website, your reviews. If you're invisible, you're irrelevant.</p>
        <p>Agents who consistently share educational content — articles, videos, social posts about retirement planning and annuity strategies — build trust before the first handshake. They establish authority in their market, and that authority translates directly into higher close rates and larger case sizes.</p>
      </div>
      <div class="why-stats reveal">
        <div class="stat-block">
          <div class="stat-number">400%</div>
          <div class="stat-desc">increase in searches for virtual financial advice — prospects are looking online first, and they need to find you</div>
        </div>
        <div class="stat-block">
          <div class="stat-number">74%</div>
          <div class="stat-desc">of prospects research an advisor online before scheduling a meeting</div>
        </div>
        <div class="stat-block">
          <div class="stat-number">3.1x</div>
          <div class="stat-desc">higher close rate for agents who share educational content pre-meeting</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ PROCESS ═══ -->
<section class="content-process">
  <div class="container">
    <div class="process-header reveal">
      <div class="section-label">The Process</div>
      <h2 class="section-headline">From strategy to <em>publish-ready</em> in days, not weeks.</h2>
    </div>
    <div class="steps-row">
      <div class="step reveal">
        <div class="step-number">01</div>
        <h3>Strategy Call</h3>
        <p>We learn your market, your voice, and your goals. Are you targeting retirees? Pre-retirees rolling 401(k)s? Existing policyholders for reviews? We tailor content to your audience.</p>
      </div>
      <div class="step reveal">
        <div class="step-number">02</div>
        <h3>AI Tools &amp; Implementation Plan</h3>
        <p>We build you a custom content plan powered by AI tools — from automated post generation to email sequence builders. You get a clear roadmap of what to publish, when, and on which platforms, tailored to your market and goals.</p>
      </div>
      <div class="step reveal">
        <div class="step-number">03</div>
        <h3>Consultation &amp; Execution</h3>
        <p>We schedule a one-on-one consultation to walk through your content structure, the tools you'll use, and exactly where our team fits in to help. You'll leave with a clear plan — and a partner ready to execute it with you.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ CTA ═══ -->
<section class="page-cta">
  <div class="container reveal">
    <h2>Ready to let your content <em>do the selling?</em></h2>
    <p>Contract with Beacon and unlock our full content creation platform.</p>
    <div class="cta-buttons">
      <a href="index.php#contact" class="btn-primary">Contact Us</a>
      <a href="index.php" class="cta-back">Back to Home &rarr;</a>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
