<?php $pageTitle = 'Website Design — BeaconFMO'; ?>
<?php include 'header.php'; ?>

<style>
/* ─── WEBSITES PAGE STYLES ─── */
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
.hero-content .section-label { justify-content: center; }
.headline { font-family: 'Cormorant Garamond', serif; font-size: clamp(38px, 5.5vw, 64px); font-weight: 600; line-height: 1.1; color: var(--white); margin-bottom: 22px; }
.headline em { font-style: italic; color: var(--gold); }
.hero-content p { font-size: 17px; color: rgba(255,255,255,0.6); line-height: 1.7; max-width: 600px; margin: 0 auto 36px; }
.hero-ctas { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
.btn { display: inline-block; padding: 14px 32px; font-size: 14px; font-weight: 600; border-radius: var(--radius); letter-spacing: 0.5px; transition: background 0.3s, color 0.3s, border-color 0.3s; }
.btn.btn-primary { background: var(--gold); color: var(--charcoal); border: 1px solid var(--gold); }
.btn.btn-primary:hover { background: var(--gold-light); border-color: var(--gold-light); }
.btn.btn-ghost { color: var(--gold-muted); border: 1px solid rgba(184,146,42,0.5); background: transparent; }
.btn.btn-ghost:hover { border-color: var(--gold); color: var(--gold); background: rgba(184,146,42,0.08); }
.btn.btn-ghost::after { content: none; }

/* Features */
.features { padding: 100px 0; background: var(--cream); }
.features-header { max-width: 620px; margin-bottom: 56px; }
.features-header .headline { color: var(--text-primary); font-size: clamp(34px, 4.5vw, 56px); }
.features-header p { color: var(--text-secondary); font-size: 17px; line-height: 1.7; max-width: 560px; margin: 0; }
.features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
.feature-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius); padding: 36px 30px; transition: transform 0.3s, box-shadow 0.3s; }
.feature-card:hover { transform: translateY(-3px); box-shadow: 0 8px 32px rgba(0,0,0,0.06); }
.feature-icon { width: 42px; height: 42px; color: var(--gold); margin-bottom: 18px; }
.feature-card h3 { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: var(--text-primary); margin-bottom: 12px; }
.feature-card p { font-size: 15px; color: var(--text-secondary); line-height: 1.7; }

/* Process */
.process { padding: 100px 0; background: var(--charcoal-mid); }
.process-header { max-width: 580px; margin-bottom: 56px; }
.process .headline { color: var(--white); font-size: clamp(34px, 4.5vw, 56px); }
.process .headline em { color: var(--gold); }
.process-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
.process-step { background: var(--charcoal-light); border: 1px solid rgba(184,146,42,0.12); border-radius: var(--radius); padding: 36px 30px; }
.step-number { font-family: 'Cormorant Garamond', serif; font-size: 36px; font-weight: 700; color: var(--gold); margin-bottom: 14px; }
.process-step h3 { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: var(--white); margin-bottom: 12px; }
.process-step p { font-size: 15px; color: rgba(255,255,255,0.55); line-height: 1.7; }

/* Included */
.included { padding: 100px 0; background: var(--white); }
.included-header { max-width: 580px; margin-bottom: 48px; }
.included .headline { color: var(--text-primary); font-size: clamp(34px, 4.5vw, 56px); }
.included .headline em { color: var(--gold); }
.included-list { max-width: 700px; }
.included-item { display: flex; align-items: center; justify-content: space-between; padding: 18px 0; border-bottom: 1px solid var(--border-light); }
.included-left { display: flex; align-items: center; gap: 14px; }
.included-tag { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: var(--gold); background: rgba(184,146,42,0.1); padding: 4px 10px; border-radius: 3px; }
.included-text { font-size: 15px; color: var(--text-primary); font-weight: 400; }
.included-arrow { width: 18px; height: 18px; color: var(--gold); opacity: 0.5; }

/* Results */
.results { padding: 100px 0; background: var(--cream-dark); }
.results-header { text-align: center; margin-bottom: 48px; }
.results .headline { color: var(--text-primary); font-size: clamp(34px, 4.5vw, 56px); }
.results .headline em { color: var(--gold); }
.stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; max-width: 900px; margin: 0 auto; }
.stat-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius); padding: 36px 30px; text-align: center; }
.stat-number { font-family: 'Cormorant Garamond', serif; font-size: 48px; font-weight: 700; color: var(--gold); line-height: 1; margin-bottom: 12px; }
.stat-card p { font-size: 14px; color: var(--text-secondary); line-height: 1.6; }

/* CTA */
.page-cta { padding: 100px 0; background: var(--charcoal); text-align: center; position: relative; overflow: hidden; }
.page-cta::before { content: ''; position: absolute; inset: 0; background-image: linear-gradient(rgba(184,146,42,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(184,146,42,0.03) 1px, transparent 1px); background-size: 60px 60px; pointer-events: none; }
.page-cta .headline { color: var(--white); max-width: 600px; margin: 0 auto 18px; font-size: clamp(34px, 4vw, 52px); position: relative; }
.page-cta p { font-size: 17px; color: rgba(255,255,255,0.55); max-width: 520px; margin: 0 auto 36px; line-height: 1.7; position: relative; }
.cta-actions { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; align-items: center; position: relative; }
.back-link { font-size: 14px; font-weight: 600; color: var(--gold-muted); transition: color 0.25s; }
.back-link:hover { color: var(--gold); }

@media (max-width: 860px) {
  .features-grid, .process-grid { grid-template-columns: 1fr; }
  .stats-grid { grid-template-columns: 1fr; }
}
</style>


<!-- ═══ HERO ═══ -->
<section class="page-hero">
  <div class="container">
    <div class="hero-content reveal">
      <div class="section-label">Marketing Services — Website Design</div>
      <h1 class="headline">A Website That Works <em>As Hard As You Do.</em></h1>
      <p>Your website is your first impression. We build professional, compliance-ready sites for annuity agents — designed to capture leads, educate prospects, and book appointments while you're focused on selling.</p>
      <div class="hero-ctas">
        <a href="index.php#contact" class="btn btn-primary">Get Started</a>
        <a href="#features" class="btn btn-ghost">See Features</a>
      </div>
    </div>
  </div>
</section>

<!-- ═══ FEATURES ═══ -->
<section class="features" id="features">
  <div class="container">
    <div class="features-header reveal">
      <div class="section-label">Agent Websites</div>
      <h2 class="headline">Not a template. A website built for <em>your practice.</em></h2>
      <p>Generic website builders don't understand compliance, annuity language, or what motivates retirement-age prospects. We do.</p>
    </div>
    <div class="features-grid">
      <div class="feature-card reveal">
        <svg class="feature-icon" viewBox="0 0 42 42" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <rect x="8" y="4" width="26" height="34" rx="2"/><line x1="14" y1="12" x2="28" y2="12"/><line x1="14" y1="18" x2="28" y2="18"/><line x1="14" y1="24" x2="22" y2="24"/><rect x="13" y="29" width="4" height="4" rx="1"/><line x1="20" y1="31" x2="28" y2="31"/>
        </svg>
        <h3>Lead Capture Forms</h3>
        <p>Smart forms that collect prospect info — name, age, retirement timeline, assets — and route it directly to your inbox or CRM. Every submission is a qualified lead.</p>
      </div>
      <div class="feature-card reveal">
        <svg class="feature-icon" viewBox="0 0 42 42" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <rect x="6" y="6" width="30" height="30" rx="2"/><line x1="6" y1="14" x2="36" y2="14"/><line x1="14" y1="6" x2="14" y2="14"/><line x1="28" y1="6" x2="28" y2="14"/>
          <rect x="12" y="19" width="5" height="4" rx="1"/><rect x="19" y="19" width="5" height="4" rx="1"/><rect x="26" y="19" width="5" height="4" rx="1"/><rect x="12" y="27" width="5" height="4" rx="1"/><rect x="19" y="27" width="5" height="4" rx="1"/>
        </svg>
        <h3>Appointment Booking</h3>
        <p>Integrated calendar booking. Prospects pick a time that works, you get a notification. No phone tag, no back-and-forth.</p>
      </div>
      <div class="feature-card reveal">
        <svg class="feature-icon" viewBox="0 0 42 42" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M8 36V8a2 2 0 0 1 2-2h16l8 8v22a2 2 0 0 1-2 2H10a2 2 0 0 1-2-2z"/><polyline points="24 6 24 14 34 14"/>
          <line x1="14" y1="20" x2="28" y2="20"/><line x1="14" y1="26" x2="28" y2="26"/><line x1="14" y1="32" x2="22" y2="32"/>
          <circle cx="30" cy="32" r="5" fill="none"/><path d="M28.5 32l1.2 1.2 2.3-2.4"/>
        </svg>
        <h3>Annuity Education Pages</h3>
        <p>Pre-written, compliance-reviewed content pages explaining FIAs, MYGAs, income riders, and rollover strategies. Your prospects educate themselves — and trust you more.</p>
      </div>
      <div class="feature-card reveal">
        <svg class="feature-icon" viewBox="0 0 42 42" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <rect x="11" y="4" width="20" height="34" rx="3"/><line x1="18" y1="8" x2="24" y2="8"/><circle cx="21" cy="33" r="1.5"/><rect x="14" y="14" width="14" height="14" rx="1"/>
        </svg>
        <h3>Mobile-First Design</h3>
        <p>Over 70% of your prospects will visit your site from a phone. Every site we build is mobile-first, fast-loading, and touch-optimized.</p>
      </div>
      <div class="feature-card reveal">
        <svg class="feature-icon" viewBox="0 0 42 42" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="19" cy="19" r="12"/><line x1="28" y1="28" x2="37" y2="37"/><line x1="14" y1="16" x2="24" y2="16"/><line x1="14" y1="21" x2="21" y2="21"/>
        </svg>
        <h3>SEO for Local Search</h3>
        <p>We optimize for "[your city] retirement advisor," "annuity agent near me," and similar local searches. When prospects search, you show up.</p>
      </div>
      <div class="feature-card reveal">
        <svg class="feature-icon" viewBox="0 0 42 42" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 4l5 3v8c0 8-5 14-10 17.5a1 1 0 0 1-1 0C10 29 5 23 5 15V7l5-3h11z" transform="translate(5.5,1)"/><polyline points="17 21 20 24 26 18"/>
        </svg>
        <h3>Compliance-Ready</h3>
        <p>Every page, form, and disclosure is reviewed for insurance marketing compliance. No fine print surprises, no regulatory headaches.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ PROCESS ═══ -->
<section class="process">
  <div class="container">
    <div class="process-header reveal">
      <div class="section-label">How It Works</div>
      <h2 class="headline">From first call to <em>live site</em> in under two weeks.</h2>
    </div>
    <div class="process-grid">
      <div class="process-step reveal">
        <div class="step-number">01</div>
        <h3>Discovery</h3>
        <p>A 30-minute call to understand your practice, your market, and your goals. We learn who you serve, what you specialize in, and what sets you apart.</p>
      </div>
      <div class="process-step reveal">
        <div class="step-number">02</div>
        <h3>Design &amp; Build</h3>
        <p>Our team designs and builds your site. You review a live preview, request changes, and approve. No coding on your end — ever.</p>
      </div>
      <div class="process-step reveal">
        <div class="step-number">03</div>
        <h3>Launch &amp; Support</h3>
        <p>We handle hosting, domain setup, SSL certificates, and ongoing maintenance. Need a change? Our support team responds within one business day.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ INCLUDED ═══ -->
<section class="included">
  <div class="container">
    <div class="included-header reveal">
      <div class="section-label">Your Package</div>
      <h2 class="headline">Everything included — <em>no hidden costs.</em></h2>
    </div>
    <div class="included-list">
      <div class="included-item reveal">
        <div class="included-left"><span class="included-tag">Included</span><span class="included-text">Custom 5-7 page website</span></div>
        <span class="included-arrow"><svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="9" x2="14" y2="9"/><polyline points="10 5 14 9 10 13"/></svg></span>
      </div>
      <div class="included-item reveal">
        <div class="included-left"><span class="included-tag">Included</span><span class="included-text">Mobile-responsive design</span></div>
        <span class="included-arrow"><svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="9" x2="14" y2="9"/><polyline points="10 5 14 9 10 13"/></svg></span>
      </div>
      <div class="included-item reveal">
        <div class="included-left"><span class="included-tag">Included</span><span class="included-text">Lead capture forms with email routing</span></div>
        <span class="included-arrow"><svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="9" x2="14" y2="9"/><polyline points="10 5 14 9 10 13"/></svg></span>
      </div>
      <div class="included-item reveal">
        <div class="included-left"><span class="included-tag">Included</span><span class="included-text">Appointment booking integration</span></div>
        <span class="included-arrow"><svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="9" x2="14" y2="9"/><polyline points="10 5 14 9 10 13"/></svg></span>
      </div>
      <div class="included-item reveal">
        <div class="included-left"><span class="included-tag">Included</span><span class="included-text">3 compliance-reviewed content pages</span></div>
        <span class="included-arrow"><svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="9" x2="14" y2="9"/><polyline points="10 5 14 9 10 13"/></svg></span>
      </div>
      <div class="included-item reveal">
        <div class="included-left"><span class="included-tag">Included</span><span class="included-text">SEO setup for local search</span></div>
        <span class="included-arrow"><svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="9" x2="14" y2="9"/><polyline points="10 5 14 9 10 13"/></svg></span>
      </div>
      <div class="included-item reveal">
        <div class="included-left"><span class="included-tag">Included</span><span class="included-text">SSL certificate &amp; hosting</span></div>
        <span class="included-arrow"><svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="9" x2="14" y2="9"/><polyline points="10 5 14 9 10 13"/></svg></span>
      </div>
      <div class="included-item reveal">
        <div class="included-left"><span class="included-tag">Included</span><span class="included-text">Ongoing support &amp; edits</span></div>
        <span class="included-arrow"><svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="9" x2="14" y2="9"/><polyline points="10 5 14 9 10 13"/></svg></span>
      </div>
    </div>
  </div>
</section>

<!-- ═══ RESULTS ═══ -->
<section class="results">
  <div class="container">
    <div class="results-header reveal">
      <div class="section-label" style="justify-content:center">Results</div>
      <h2 class="headline">What happens when agents get a <em>real website.</em></h2>
    </div>
    <div class="stats-grid">
      <div class="stat-card reveal">
        <div class="stat-number">340%</div>
        <p>Average increase in online lead inquiries within 90 days</p>
      </div>
      <div class="stat-card reveal">
        <div class="stat-number">2.8x</div>
        <p>More appointment bookings vs. agents without a dedicated site</p>
      </div>
      <div class="stat-card reveal">
        <div class="stat-number">&lt; 3 sec</div>
        <p>Average page load time across all devices</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ CTA ═══ -->
<section class="page-cta">
  <div class="container reveal">
    <h2 class="headline">Ready for a website that <em>actually generates business?</em></h2>
    <p>Contract with Beacon and get your professional agent website included with our marketing platform.</p>
    <div class="cta-actions">
      <a href="index.php#contact" class="btn btn-primary">Contact Us</a>
      <a href="index.php" class="back-link">Back to Home &rarr;</a>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
