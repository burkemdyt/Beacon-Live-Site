<?php $pageTitle = 'BeaconFMO — Independent Annuity Distribution'; ?>
<?php include 'header.php'; ?>


<!-- ═══════════════════════════════════════
     HERO
═══════════════════════════════════════ -->
<section class="hero">
  <div class="hero-bg"></div>

  <div class="hero-left">
    <div class="hero-eyebrow">Independent Annuity Distribution</div>

    <h1 class="hero-headline">
      Your clients<br>
      deserve a plan.<br>
      <em>We build yours.</em>
    </h1>

    <p class="hero-sub">
      Beacon partners with independent agents to deliver the annuity contracts, carrier access, and back-office support you need to grow a practice worth keeping.
    </p>

    <div class="hero-ctas">
      <a href="#contact" class="btn-primary">Contact Us</a>
      <a href="#why"     class="btn-ghost">See how we work</a>
    </div>

    <div class="hero-divider"></div>

    <div class="hero-stats">
      <div>
        <div class="hero-stat-num">40+</div>
        <div class="hero-stat-label">Carrier Relationships</div>
      </div>
      <div>
        <div class="hero-stat-num">15 min</div>
        <div class="hero-stat-label">Avg. Response Time</div>
      </div>
    </div>
  </div>

  <!-- Right: Interactive Beacon Constellation -->
  <div class="hero-right">
    <div class="beacon-constellation">
      <svg class="beacon-svg" viewBox="0 0 480 480" fill="none">
        <!-- Concentric rings -->
        <circle cx="240" cy="240" r="200" stroke="rgba(184,146,42,0.06)" stroke-width="1"/>
        <circle cx="240" cy="240" r="150" stroke="rgba(184,146,42,0.08)" stroke-width="1"/>
        <circle cx="240" cy="240" r="100" stroke="rgba(184,146,42,0.11)" stroke-width="1"/>
        <!-- Constellation lines from center to nodes -->
        <line x1="240" y1="240" x2="240" y2="60"  class="constellation-line"/>
        <line x1="240" y1="240" x2="410" y2="120" class="constellation-line"/>
        <line x1="240" y1="240" x2="430" y2="310" class="constellation-line"/>
        <line x1="240" y1="240" x2="240" y2="430" class="constellation-line"/>
        <line x1="240" y1="240" x2="50"  y2="310" class="constellation-line"/>
        <line x1="240" y1="240" x2="70"  y2="120" class="constellation-line"/>
        <!-- Cross-constellation lines -->
        <line x1="240" y1="60"  x2="410" y2="120" class="constellation-line-faint"/>
        <line x1="410" y1="120" x2="430" y2="310" class="constellation-line-faint"/>
        <line x1="430" y1="310" x2="240" y2="430" class="constellation-line-faint"/>
        <line x1="240" y1="430" x2="50"  y2="310" class="constellation-line-faint"/>
        <line x1="50"  y1="310" x2="70"  y2="120" class="constellation-line-faint"/>
        <line x1="70"  y1="120" x2="240" y2="60"  class="constellation-line-faint"/>
        <!-- Center beacon glow -->
        <circle cx="240" cy="240" r="28" fill="rgba(184,146,42,0.08)"/>
        <circle cx="240" cy="240" r="14" fill="rgba(184,146,42,0.18)"/>
        <circle cx="240" cy="240" r="7"  fill="#b8922a" opacity="0.95"/>
      </svg>

      <!-- Interactive constellation nodes -->
      <div class="beacon-node" style="top:7%;left:50%;transform:translateX(-50%)" data-service="case-design">
        <div class="node-dot"></div>
        <div class="node-tooltip">
          <div class="node-tooltip-title">Advanced Case Design</div>
          <div class="node-tooltip-text">Custom annuity strategies built around your client's specific retirement goals, tax situation, and income needs.</div>
        </div>
      </div>

      <div class="beacon-node" style="top:20%;right:5%" data-service="ai-consult">
        <div class="node-dot"></div>
        <div class="node-tooltip node-tooltip-left">
          <div class="node-tooltip-title">AI Consultation</div>
          <div class="node-tooltip-text">Leverage AI-powered insights for product positioning, client profiling, and competitive analysis in real time.</div>
        </div>
      </div>

      <div class="beacon-node" style="bottom:28%;right:3%" data-service="lead-gen">
        <div class="node-dot"></div>
        <div class="node-tooltip node-tooltip-left">
          <div class="node-tooltip-title">Effective Lead Generation</div>
          <div class="node-tooltip-text">AI-identified, exclusive leads delivered to your territory — pre-qualified, retirement-ready, and never shared.</div>
        </div>
      </div>

      <div class="beacon-node" style="bottom:5%;left:50%;transform:translateX(-50%)" data-service="appointments">
        <div class="node-dot"></div>
        <div class="node-tooltip">
          <div class="node-tooltip-title">Qualified Appointment Setting</div>
          <div class="node-tooltip-text">Pre-screened virtual appointments with asset-qualified prospects — delivered to your calendar at no cost.</div>
        </div>
      </div>

      <div class="beacon-node" style="bottom:28%;left:3%" data-service="websites">
        <div class="node-dot"></div>
        <div class="node-tooltip">
          <div class="node-tooltip-title">Agent Website Design</div>
          <div class="node-tooltip-text">Professional, compliance-ready websites with lead capture, appointment booking, and local SEO built in.</div>
        </div>
      </div>

      <div class="beacon-node" style="top:20%;left:5%" data-service="content">
        <div class="node-dot"></div>
        <div class="node-tooltip">
          <div class="node-tooltip-title">Content &amp; Marketing</div>
          <div class="node-tooltip-text">Social media, email campaigns, client presentations, and educational materials — all compliance-reviewed.</div>
        </div>
      </div>

      <!-- Center label -->
      <div class="beacon-center-label">
        <div class="bcl-title">Beacon</div>
        <div class="bcl-sub">Your Growth Engine</div>
      </div>
    </div>

    <!-- Floating stat card -->
    <div class="hero-float-card">
      <div class="fc-label">Avg. Agent Production</div>
      <div class="fc-value">$2.6M</div>
      <div class="fc-sub">Annual premium placed</div>
    </div>

    <div class="hero-float-card-2">
      <div class="fc-label">Active Carriers</div>
      <div class="fc-value">40+</div>
      <div class="fc-sub">FIA · MYGA · SPIA</div>
    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     TICKER
═══════════════════════════════════════ -->
<div class="ticker" aria-hidden="true">
  <div class="ticker-inner">
    <span class="ticker-item">Fixed Indexed Annuities</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Multi-Year Guaranteed</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Single Premium Immediate</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Income Benefit Riders</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Rollover Strategies</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Suitability Compliance</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">E-Application Support</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Life-Only Riders</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Rate Comparison Tool</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Fixed Indexed Annuities</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Multi-Year Guaranteed</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Single Premium Immediate</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Income Benefit Riders</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Rollover Strategies</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Suitability Compliance</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">E-Application Support</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Life-Only Riders</span><span class="ticker-sep"> · </span>
    <span class="ticker-item">Rate Comparison Tool</span><span class="ticker-sep"> · </span>
  </div>
</div>


<!-- ═══════════════════════════════════════
     WHY BEACONFMO
═══════════════════════════════════════ -->
<section class="why-section section-pad-lg on-light" id="why">
  <div class="why-grid">

    <div class="why-left">
      <div class="section-label reveal">Why Beacon</div>
      <h2 class="section-headline reveal reveal-d1">
        We exist to make <em>great agents</em><br>great businesses.
      </h2>
      <p class="section-sub reveal reveal-d2">
        Most FMOs hand you a contract and disappear. We're built differently — dedicated case managers, a real quoting desk, and carrier relationships that open doors others can't.
      </p>

      <div class="diff-list">
        <div class="diff-item reveal reveal-d1">
          <div class="diff-num">01</div>
          <div>
            <div class="diff-title">Direct Carrier Access</div>
            <div class="diff-text">We hold Tier 1 relationships with 40+ carriers — better comp schedules, faster contracting, and escalation access when a case needs it.</div>
          </div>
        </div>
        <div class="diff-item reveal reveal-d2">
          <div class="diff-num">02</div>
          <div>
            <div class="diff-title">A Real Back Office</div>
            <div class="diff-text">Dedicated case managers, a live quoting desk, and suitability review — all included. You sell. We handle the paperwork that kills momentum.</div>
          </div>
        </div>
        <div class="diff-item reveal reveal-d3">
          <div class="diff-num">03</div>
          <div>
            <div class="diff-title">No Captive Strings</div>
            <div class="diff-text">Contract across as many or as few carriers as you need. Your book of business is yours — always. No proprietary products, no strings attached.</div>
          </div>
        </div>
        <div class="diff-item reveal reveal-d4">
          <div class="diff-num">04</div>
          <div>
            <div class="diff-title">Marketing That Drives Production</div>
            <div class="diff-text">From AI-powered lead generation to pre-set client appointments — our marketing arm actively puts you in front of ready-to-buy prospects.</div>
          </div>
        </div>
      </div>
    </div>

    <div class="metric-stack reveal reveal-d2">
      <div class="metric-card">
        <div class="metric-num">40+</div>
        <div class="metric-label">Carrier contracts available at contracting</div>
      </div>
      <div class="metric-card">
        <div class="metric-num">100%</div>
        <div class="metric-label">Independent — no proprietary products pushed</div>
      </div>
      <div class="metric-card">
        <div class="metric-num">15 min</div>
        <div class="metric-label">Average response time from our support team</div>
      </div>
    </div>

  </div>
</section>


<!-- ═══════════════════════════════════════
     HOW IT WORKS
═══════════════════════════════════════ -->
<section class="process-section section-pad on-dark" id="process">
  <div class="process-header">
    <div class="section-label reveal">How It Works</div>
    <h2 class="section-headline reveal reveal-d1">
      From contract to close<br>in <em>three steps.</em>
    </h2>
    <p class="section-sub reveal reveal-d2">
      We've eliminated every step that slows agents down. Contracting is free, onboarding is fast, and support starts the day you sign.
    </p>
  </div>

  <div class="process-steps">

    <div class="process-step reveal reveal-d1">
      <span class="process-step-num">01</span>
      <svg class="process-step-icon" viewBox="0 0 38 38" fill="none" aria-hidden="true">
        <rect x="4" y="6" width="30" height="26" rx="3" stroke="#b8922a" stroke-width="1.2" opacity="0.7"/>
        <line x1="10" y1="14" x2="28" y2="14" stroke="#b8922a" stroke-width="1" opacity="0.5"/>
        <line x1="10" y1="20" x2="22" y2="20" stroke="#b8922a" stroke-width="1" opacity="0.5"/>
        <circle cx="28" cy="28" r="6" fill="rgba(184,146,42,0.15)" stroke="#b8922a" stroke-width="1.2"/>
        <path d="M25.5 28 L27.2 29.7 L30.5 26.5" stroke="#b8922a" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <div class="process-step-title">Get Contracted</div>
      <div class="process-step-text">
        Submit your information in under 10 minutes. Our contracting team reviews every request and activates your carrier appointments typically within one business day — no fees, no delays.
      </div>
      <div class="process-step-arrow">→</div>
    </div>

    <div class="process-step reveal reveal-d2">
      <span class="process-step-num">02</span>
      <svg class="process-step-icon" viewBox="0 0 38 38" fill="none" aria-hidden="true">
        <circle cx="19" cy="19" r="14" stroke="#b8922a" stroke-width="1.2" opacity="0.6"/>
        <path d="M12 19 L17 24 L26 14" stroke="#b8922a" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <div class="process-step-title">Access Our Platform</div>
      <div class="process-step-text">
        Log in to live carrier rates, the annuity quoting desk, income illustrators, and your dedicated case manager. Every tool you need to quote, compare, and close — in one place.
      </div>
      <div class="process-step-arrow">→</div>
    </div>

    <div class="process-step reveal reveal-d3">
      <span class="process-step-num">03</span>
      <svg class="process-step-icon" viewBox="0 0 38 38" fill="none" aria-hidden="true">
        <path d="M6 30 L6 14 L14 8 L22 14 L22 30" stroke="#b8922a" stroke-width="1.2" stroke-linejoin="round" opacity="0.7"/>
        <rect x="16" y="20" width="16" height="10" rx="2" stroke="#b8922a" stroke-width="1.2" opacity="0.8"/>
        <circle cx="24" cy="17" r="4.5" stroke="#b8922a" stroke-width="1.2" opacity="0.6"/>
        <line x1="19" y1="25" x2="29" y2="25" stroke="#b8922a" stroke-width="0.8" opacity="0.4"/>
      </svg>
      <div class="process-step-title">Grow Your Practice</div>
      <div class="process-step-text">
        With case support handling the back office, tap into our marketing services — AI leads, pre-set appointments, and compliance-ready materials — to scale production without scaling overhead.
      </div>
    </div>

  </div>
</section>



<!-- ═══════════════════════════════════════
     AGENT RESOURCES
═══════════════════════════════════════ -->
<section class="resources-section section-pad on-light" id="resources">
  <div class="section-label reveal">Agent Resources</div>
  <h2 class="section-headline reveal reveal-d1">
    Everything you need to<br><em>close</em> with confidence.
  </h2>

  <div class="resources-layout">

    <div>
      <p class="section-sub reveal" style="margin-bottom: 36px;">
        Tools, training, and support built the way agents actually work — fast, specific, and focused on the case in front of you.
      </p>

      <div class="resource-list reveal reveal-d1">
        <a href="#" class="resource-item">
          <div class="resource-item-left">
            <span class="resource-tag">Tool</span>
            <span class="resource-title">Live Annuity Rate Comparison</span>
          </div>
          <span class="resource-arrow">→</span>
        </a>
        <a href="#" class="resource-item">
          <div class="resource-item-left">
            <span class="resource-tag">Tool</span>
            <span class="resource-title">Income Rider Illustrator</span>
          </div>
          <span class="resource-arrow">→</span>
        </a>
        <a href="#" class="resource-item">
          <div class="resource-item-left">
            <span class="resource-tag">Guide</span>
            <span class="resource-title">Suitability &amp; Disclosure Checklist</span>
          </div>
          <span class="resource-arrow">→</span>
        </a>
        <a href="ai-leads.php" class="resource-item">
          <div class="resource-item-left">
            <span class="resource-tag">Marketing</span>
            <span class="resource-title">AI-Powered Lead Generation</span>
          </div>
          <span class="resource-arrow">→</span>
        </a>
        <a href="appointments.php" class="resource-item">
          <div class="resource-item-left">
            <span class="resource-tag">Marketing</span>
            <span class="resource-title">Preset Virtual Appointments</span>
          </div>
          <span class="resource-arrow">→</span>
        </a>
        <a href="content.php" class="resource-item">
          <div class="resource-item-left">
            <span class="resource-tag">Marketing</span>
            <span class="resource-title">Content &amp; Marketing Creation</span>
          </div>
          <span class="resource-arrow">→</span>
        </a>
        <a href="websites.php" class="resource-item">
          <div class="resource-item-left">
            <span class="resource-tag">Marketing</span>
            <span class="resource-title">Agent Website Design</span>
          </div>
          <span class="resource-arrow">→</span>
        </a>
        <a href="#" class="resource-item">
          <div class="resource-item-left">
            <span class="resource-tag">Portal</span>
            <span class="resource-title">Agent Portal &amp; Case Status</span>
          </div>
          <span class="resource-arrow">→</span>
        </a>
      </div>
    </div>

    <div class="featured-card reveal reveal-d2">
      <div class="featured-tag-dark">From the Field</div>
      <blockquote class="featured-quote">
        I went from waiting hours, sometimes days for a response, to getting my case design in a quick phone call. The team at Beacon is there when you need them. The comp is competitive, marketing is effective, but most of all — it is the support that keeps me here.
      </blockquote>
      <div class="featured-author">
        <strong>David R. — Independent Producer</strong>
        <span>Licensed in 12 states &nbsp;·&nbsp; $3.2M placed YTD</span>
      </div>
    </div>

  </div>
</section>


<!-- ═══════════════════════════════════════
     AGENT STORIES
═══════════════════════════════════════ -->
<section class="stories-section section-pad on-light" id="stories">

  <div class="stories-intro">
    <div class="section-label reveal">Agent Stories</div>
    <h2 class="section-headline reveal reveal-d1">
      Agents who made the<br><em>switch — and stayed.</em>
    </h2>
  </div>

  <div class="stories-grid">

    <div class="story-card reveal reveal-d1">
      <div class="story-stars">
        <span class="story-star">★</span><span class="story-star">★</span><span class="story-star">★</span><span class="story-star">★</span><span class="story-star">★</span>
      </div>
      <p class="story-quote">
        "I'd been with a captive carrier for six years. Beacon gave me access to 30 carriers in one week. My first year here I doubled my annuity production because I finally had the right product for every client."
      </p>
      <div class="story-author">
        <div class="story-name">Marcus T.</div>
        <div class="story-meta">Independent Agent · Florida · $2.8M placed</div>
      </div>
    </div>

    <div class="story-card reveal reveal-d2">
      <div class="story-stars">
        <span class="story-star">★</span><span class="story-star">★</span><span class="story-star">★</span><span class="story-star">★</span><span class="story-star">★</span>
      </div>
      <p class="story-quote">
        "The case manager they assigned me knew FIA mechanics better than anyone I'd worked with at the carrier level. That expertise is rare. Every new case I run goes through Beacon first now."
      </p>
      <div class="story-author">
        <div class="story-name">Linda S.</div>
        <div class="story-meta">Financial Advisor · Texas · 14 years in the field</div>
      </div>
    </div>

    <div class="story-card reveal reveal-d3">
      <div class="story-stars">
        <span class="story-star">★</span><span class="story-star">★</span><span class="story-star">★</span><span class="story-star">★</span><span class="story-star">★</span>
      </div>
      <p class="story-quote">
        "I'd tried marketing programs at two other FMOs — paid for leads that went nowhere and mailers that never converted. When I moved to Beacon, I was skeptical it would be any different. But their lead gen actually delivered qualified prospects, and the preset appointments changed everything. For the first time, marketing wasn't a cost — it was the engine that built my business."
      </p>
      <div class="story-author">
        <div class="story-name">James W.</div>
        <div class="story-meta">Life &amp; Annuity Producer · Georgia · $1.1M first year</div>
      </div>
    </div>

  </div>
</section>


<!-- ═══════════════════════════════════════
     CONTACT
═══════════════════════════════════════ -->
<section class="contact-section section-pad on-dark" id="contact">
  <div class="contact-grid">

    <div class="contact-left">
      <div class="section-label reveal">Get Started</div>
      <h2 class="section-headline reveal reveal-d1">
        Ready to work with an FMO<br>that <em>actually shows up?</em>
      </h2>
      <p class="section-sub reveal reveal-d2">
        Contracting takes less than 10 minutes. Our team reviews every submission and follows up within one business day — usually the same afternoon.
      </p>

      <div class="contact-info-blocks reveal reveal-d3">
        <div class="contact-row">
          <div class="contact-icon-wrap">
            <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
              <path d="M2 4L8 9L14 4M2 3H14a1 1 0 011 1v8a1 1 0 01-1 1H2a1 1 0 01-1-1V4a1 1 0 011-1z" stroke="#b8922a" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div>
            <div class="contact-info-label">Email</div>
            <div class="contact-info-value">info@beaconfmo.com</div>
          </div>
        </div>
        <div class="contact-row">
          <div class="contact-icon-wrap">
            <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
              <path d="M1.5 2.5a1 1 0 011-1h2.22l.8 3.2a1 1 0 01-.276.993L4.1 6.836A10.03 10.03 0 008.667 11.4l1.14-1.14a1 1 0 01.993-.277l3.2.8a1 1 0 01.75.97V13.5a1 1 0 01-1 1C5.67 14.5 1.5 10.33 1.5 5.5v-3z" stroke="#b8922a" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div>
            <div class="contact-info-label">Phone</div>
            <div class="contact-info-value">(770) 527-6144</div>
          </div>
        </div>
        <div class="contact-row">
          <div class="contact-icon-wrap">
            <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
              <circle cx="8" cy="7" r="2.5" stroke="#b8922a" stroke-width="1.3"/>
              <path d="M8 1C5.24 1 3 3.24 3 6c0 3.75 5 9 5 9s5-5.25 5-9c0-2.76-2.24-5-5-5z" stroke="#b8922a" stroke-width="1.3" stroke-linejoin="round"/>
            </svg>
          </div>
          <div>
            <div class="contact-info-label">Headquarters</div>
            <div class="contact-info-value">Atlanta, GA · Licensed Nationally</div>
          </div>
        </div>
      </div>
    </div>

    <form class="contact-form-card reveal reveal-d2" id="contracting-form">
      <div class="form-title">Start Your Contracting Request</div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="fname">First Name</label>
          <input id="fname" name="fname" type="text" class="form-input" placeholder="James" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="lname">Last Name</label>
          <input id="lname" name="lname" type="text" class="form-input" placeholder="Wilson" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <input id="email" name="email" type="email" class="form-input" placeholder="james@example.com" required>
      </div>

      <div class="form-group">
        <label class="form-label" for="phone">Phone</label>
        <input id="phone" name="phone" type="tel" class="form-input" placeholder="(404) 555-0100" required>
      </div>

      <div class="form-group">
        <label class="form-label" for="product">Primary Product Interest</label>
        <select id="product" name="product" class="form-select">
          <option value="">Select a product type</option>
          <option>Fixed Indexed Annuities (FIA)</option>
          <option>Multi-Year Guaranteed (MYGA)</option>
          <option>Single Premium Immediate (SPIA)</option>
          <option>Income Rider Products</option>
          <option>All Annuity Products</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label" for="volume">Approximate Annual Premium Volume</label>
        <select id="volume" name="volume" class="form-select">
          <option value="">Select range</option>
          <option>Under $500K</option>
          <option>$500K – $1M</option>
          <option>$1M – $3M</option>
          <option>$3M – $5M</option>
          <option>$5M+</option>
        </select>
      </div>

      <button class="form-submit" type="submit" id="form-submit">Submit Contracting Request →</button>
      <div id="form-message" style="margin-top:14px;font-size:14px;display:none;"></div>
    </form>

  </div>
</section>


<!-- Page-specific script -->
<script>
  document.getElementById('contracting-form').addEventListener('submit', function (e) {
    e.preventDefault();
    var btn = document.getElementById('form-submit');
    var msg = document.getElementById('form-message');
    var form = this;

    btn.textContent = 'Submitting…';
    btn.disabled = true;
    msg.style.display = 'none';

    var formData = new FormData(form);

    fetch('mail.php', { method: 'POST', body: formData })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (data.status === 'success') {
          btn.textContent = 'Request Submitted ✓';
          btn.style.background = '#2e6b22';
          btn.style.color = '#fff';
          msg.textContent = 'We\'ll be in touch within one business day.';
          msg.style.color = '#2e6b22';
          msg.style.display = 'block';
        } else {
          btn.textContent = 'Submit Contracting Request →';
          btn.disabled = false;
          msg.textContent = data.message || 'Something went wrong. Please try again.';
          msg.style.color = '#c0392b';
          msg.style.display = 'block';
        }
      })
      .catch(function () {
        btn.textContent = 'Submit Contracting Request →';
        btn.disabled = false;
        msg.textContent = 'Connection error. Please email us at info@beaconfmo.com';
        msg.style.color = '#c0392b';
        msg.style.display = 'block';
      });
  });
</script>

<?php include 'footer.php'; ?>
