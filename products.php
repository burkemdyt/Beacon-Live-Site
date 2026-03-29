<?php $pageTitle = 'Annuity Products — BeaconFMO'; ?>
<?php include 'header.php'; ?>

<style>
/* ─── PRODUCTS PAGE STYLES ─── */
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

/* Philosophy Section */
.philosophy { padding: 100px 0; background: var(--cream); }
.philosophy-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; margin-top: 48px; align-items: center; }
.philosophy-text p { font-size: 16px; font-weight: 300; line-height: 1.85; color: var(--text-secondary); margin-bottom: 20px; }
.philosophy-text p strong { font-weight: 500; color: var(--text-primary); }
.philosophy-values { display: flex; flex-direction: column; gap: 20px; }
.philosophy-value {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 28px 30px;
  display: flex;
  align-items: flex-start;
  gap: 20px;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.philosophy-value:hover {
  border-color: rgba(184,146,42,0.35);
  box-shadow: 0 4px 20px rgba(184,146,42,0.08);
}
.philosophy-value-icon {
  width: 40px;
  height: 40px;
  flex-shrink: 0;
  color: var(--gold);
}
.philosophy-value h4 {
  font-family: 'Cormorant Garamond', serif;
  font-size: 20px;
  font-weight: 600;
  color: var(--text-primary);
  margin-bottom: 6px;
}
.philosophy-value p {
  font-size: 14px;
  color: var(--text-secondary);
  line-height: 1.7;
}

/* Products Grid */
.products-full { padding: 100px 0; background: var(--white); }
.products-full-header { max-width: 600px; margin-bottom: 56px; }
.products-full-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1px;
  background: var(--sand);
  border-radius: 4px;
  overflow: hidden;
}
.pf-card {
  background: var(--white);
  padding: 48px 44px;
  position: relative;
  transition: background 0.25s;
  cursor: default;
}
.pf-card:hover { background: var(--cream); }
.pf-card-icon { width: 44px; height: 44px; margin-bottom: 26px; }
.pf-card-tag {
  display: inline-block;
  font-size: 10.5px;
  font-weight: 500;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--gold);
  background: var(--gold-pale);
  border-radius: 2px;
  padding: 3px 9px;
  margin-bottom: 14px;
}
.pf-card h3 {
  font-family: 'Cormorant Garamond', serif;
  font-size: 26px;
  font-weight: 500;
  color: var(--charcoal);
  line-height: 1.2;
  margin-bottom: 14px;
}
.pf-card p {
  font-size: 15px;
  font-weight: 300;
  color: var(--text-secondary);
  line-height: 1.75;
  margin-bottom: 20px;
}
.pf-card-features {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin-bottom: 24px;
}
.pf-card-features li {
  font-size: 13.5px;
  color: var(--text-secondary);
  padding-left: 18px;
  position: relative;
  line-height: 1.6;
}
.pf-card-features li::before {
  content: '';
  position: absolute;
  left: 0;
  top: 8px;
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--gold);
  opacity: 0.6;
}
.pf-card-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 12.5px;
  font-weight: 500;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--gold);
  transition: gap 0.2s;
}
.pf-card-link:hover { gap: 10px; }
.pf-card-link::after { content: '→'; }

/* Stats */
.products-stats { background: var(--gold); padding: 56px 0; }
.products-stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; text-align: center; }
.ps-value { font-family: 'Cormorant Garamond', serif; font-size: clamp(36px, 4vw, 52px); font-weight: 700; color: var(--charcoal); line-height: 1; margin-bottom: 6px; }
.ps-label { font-size: 14px; color: var(--charcoal-mid); font-weight: 500; }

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
  .philosophy-grid { grid-template-columns: 1fr; }
  .products-full-grid { grid-template-columns: 1fr; }
  .products-stats-grid { grid-template-columns: repeat(2, 1fr); gap: 32px; }
}
@media (max-width: 480px) {
  .products-stats-grid { grid-template-columns: 1fr; }
}
</style>


<!-- ═══ HERO ═══ -->
<section class="page-hero">
  <div class="container">
    <div class="hero-content reveal">
      <p class="hero-eyebrow">Annuity Products</p>
      <h1>The Right Product for <em>Every Client.</em></h1>
      <p class="hero-sub">40+ carrier relationships. Every annuity type. One quoting desk that finds the best fit — not the biggest commission. We sell what works.</p>
      <div class="hero-buttons">
        <a href="index.php#contact" class="btn-primary">Get Contracted</a>
        <a href="#philosophy" class="btn-ghost">Our Approach</a>
      </div>
    </div>
  </div>
</section>


<!-- ═══ OUR PHILOSOPHY ═══ -->
<section class="philosophy" id="philosophy">
  <div class="container">
    <div class="section-label reveal">How We Do Business</div>
    <h2 class="section-headline reveal">We sell on <em>contractual guarantees</em> — not hypotheticals.</h2>
    <div class="philosophy-grid">
      <div class="philosophy-text reveal">
        <p>At Beacon, our wholesalers have a specific way of doing business. We build every recommendation around <strong>what the contract actually guarantees</strong> — not inflated projections, not hypothetical income illustrations, and not best-case scenarios that rarely play out.</p>
        <p>We've seen what happens when agents lean on over-inflated projections to close a sale. The client wins on paper and loses in reality. That's not how we operate. We present products that genuinely fit the need — with realistic expectations, transparent mechanics, and outcomes the client can count on.</p>
        <p>Whatever case may come across your desk, we'll have a fit for it. And we'll show you products that we believe will <strong>perform exactly how they say they will</strong>. We look forward to meeting with you, learning how you currently do business, and offering solutions that help you secure the sale — while doing right by the client.</p>
      </div>
      <div class="philosophy-values reveal">
        <div class="philosophy-value">
          <svg class="philosophy-value-icon" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.3">
            <path d="M20 4 L20 36" stroke-linecap="round"/>
            <path d="M12 12 L20 4 L28 12" stroke-linecap="round" stroke-linejoin="round"/>
            <rect x="6" y="18" width="28" height="18" rx="2"/>
            <line x1="14" y1="26" x2="26" y2="26" opacity="0.5"/>
            <line x1="14" y1="30" x2="22" y2="30" opacity="0.5"/>
          </svg>
          <div>
            <h4>Contractual Guarantees First</h4>
            <p>We lead with what the policy guarantees in writing — not what it might do in a best-case scenario.</p>
          </div>
        </div>
        <div class="philosophy-value">
          <svg class="philosophy-value-icon" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.3">
            <circle cx="20" cy="20" r="16"/>
            <path d="M12 20 L18 26 L28 14" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
          </svg>
          <div>
            <h4>No Inflated Projections</h4>
            <p>We don't chase renewals with hypothetical income numbers. If it can't be counted on, we don't present it.</p>
          </div>
        </div>
        <div class="philosophy-value">
          <svg class="philosophy-value-icon" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.3">
            <path d="M6 34 L6 16 L14 8 L22 16 L22 34" stroke-linejoin="round"/>
            <rect x="22" y="14" width="14" height="20" rx="2"/>
            <circle cx="14" cy="22" r="3"/>
            <line x1="26" y1="22" x2="32" y2="22" opacity="0.5"/>
            <line x1="26" y1="26" x2="30" y2="26" opacity="0.5"/>
          </svg>
          <div>
            <h4>Client-First Fit</h4>
            <p>We match the product to the need — not the commission schedule. When the client wins, everybody wins.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ═══ PRODUCTS ═══ -->
<section class="products-full" id="products">
  <div class="container">
    <div class="products-full-header reveal">
      <div class="section-label">Product Suite</div>
      <h2 class="section-headline">Every annuity type, <em>one quoting desk.</em></h2>
    </div>
    <div class="products-full-grid">

      <!-- FIA -->
      <div class="pf-card reveal">
        <svg class="pf-card-icon" viewBox="0 0 40 40" fill="none" aria-hidden="true">
          <rect x="3"  y="20" width="6" height="14" fill="#b8922a"/>
          <rect x="13" y="13" width="6" height="21" fill="#b8922a" opacity="0.7"/>
          <rect x="23" y="7"  width="6" height="27" fill="#b8922a" opacity="0.5"/>
          <rect x="33" y="2"  width="4" height="32" fill="#b8922a" opacity="0.3"/>
          <path d="M6 18 L16 11 L26 5 L36 0" stroke="#b8922a" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round" opacity="0.4"/>
        </svg>
        <div class="pf-card-tag">Most Popular</div>
        <h3>Fixed Indexed Annuities</h3>
        <p>Upside participation with no direct market loss. Ideal for clients transitioning from growth to protection — with index strategies spanning S&amp;P 500, NASDAQ, and proprietary indices.</p>
        <ul class="pf-card-features">
          <li>Principal protection with index-linked growth</li>
          <li>Multiple crediting strategies available</li>
          <li>Optional income riders for lifetime income</li>
          <li>Surrender periods typically 5–10 years</li>
        </ul>
        <a href="index.php#contact" class="pf-card-link">Get Contracted</a>
      </div>

      <!-- MYGA -->
      <div class="pf-card reveal">
        <svg class="pf-card-icon" viewBox="0 0 40 40" fill="none" aria-hidden="true">
          <rect x="3" y="3" width="34" height="34" rx="3" stroke="#b8922a" stroke-width="1.2" opacity="0.5"/>
          <path d="M10 24 L18 14 L26 20 L34 10" stroke="#b8922a" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
          <circle cx="10" cy="24" r="2.5" fill="#b8922a"/>
          <circle cx="18" cy="14" r="2.5" fill="#b8922a"/>
          <circle cx="26" cy="20" r="2.5" fill="#b8922a"/>
          <circle cx="34" cy="10" r="2.5" fill="#b8922a"/>
        </svg>
        <div class="pf-card-tag">Guaranteed Rate</div>
        <h3>Multi-Year Guaranteed Annuities</h3>
        <p>Fixed rates across defined terms — the annuity equivalent of a CD, without the bank. Our MYGA desk monitors rates daily and pushes top-of-market options to contracted agents in real time.</p>
        <ul class="pf-card-features">
          <li>Guaranteed fixed rate for the full term</li>
          <li>Terms from 2 to 10 years</li>
          <li>No market risk — rate locked at issue</li>
          <li>Competitive with bank CDs, tax-deferred</li>
        </ul>
        <a href="index.php#contact" class="pf-card-link">Get Contracted</a>
      </div>

      <!-- Income Riders -->
      <div class="pf-card reveal">
        <svg class="pf-card-icon" viewBox="0 0 40 40" fill="none" aria-hidden="true">
          <circle cx="20" cy="20" r="15" stroke="#b8922a" stroke-width="1.2" opacity="0.5"/>
          <path d="M20 8 L20 32" stroke="#b8922a" stroke-width="0.8" opacity="0.3"/>
          <path d="M8 20 L32 20"  stroke="#b8922a" stroke-width="0.8" opacity="0.3"/>
          <path d="M20 12 L26 20 L20 28 L14 20 Z" fill="#b8922a" opacity="0.45"/>
          <circle cx="20" cy="20" r="4" fill="#b8922a"/>
        </svg>
        <div class="pf-card-tag">Retirement Income</div>
        <h3>Income Riders &amp; SPIA</h3>
        <p>Guaranteed income for clients who need a paycheck in retirement. We quote across carriers for the highest payout factor relative to your client's age, health, and time horizon.</p>
        <ul class="pf-card-features">
          <li>Lifetime income guarantees</li>
          <li>Single and joint-life payout options</li>
          <li>Immediate and deferred income starts</li>
          <li>We quote across carriers for best payout</li>
        </ul>
        <a href="index.php#contact" class="pf-card-link">Get Contracted</a>
      </div>

      <!-- Rollover -->
      <div class="pf-card reveal">
        <svg class="pf-card-icon" viewBox="0 0 40 40" fill="none" aria-hidden="true">
          <path d="M8 32 C8 20 14 10 20 8" stroke="#b8922a" stroke-width="1.4" stroke-linecap="round" opacity="0.6"/>
          <path d="M32 32 C32 20 26 10 20 8" stroke="#b8922a" stroke-width="1.4" stroke-linecap="round" opacity="0.6"/>
          <path d="M20 8 L17 13 L20 11 L23 13 Z" fill="#b8922a" opacity="0.7"/>
          <path d="M8 32 L32 32" stroke="#b8922a" stroke-width="1.2" stroke-linecap="round" opacity="0.5"/>
          <circle cx="20" cy="32" r="3.5" fill="#b8922a" opacity="0.8"/>
        </svg>
        <div class="pf-card-tag">IRA / 401k Rollovers</div>
        <h3>Rollover &amp; Transfer Strategies</h3>
        <p>From direct IRA rollovers to 401(k)/403(b) transfers, we provide compliant letter-of-instruction templates, transfer tracking, and carrier-specific guidance for every rollover scenario.</p>
        <ul class="pf-card-features">
          <li>Direct and indirect rollover support</li>
          <li>Compliant letter-of-instruction templates</li>
          <li>Transfer tracking and status updates</li>
          <li>Carrier-specific guidance for each scenario</li>
        </ul>
        <a href="index.php#contact" class="pf-card-link">Get Contracted</a>
      </div>

    </div>
  </div>
</section>


<!-- ═══ STATS ═══ -->
<section class="products-stats">
  <div class="container">
    <div class="products-stats-grid">
      <div class="reveal">
        <div class="ps-value">40+</div>
        <div class="ps-label">Carrier relationships</div>
      </div>
      <div class="reveal">
        <div class="ps-value">100%</div>
        <div class="ps-label">Independent — no proprietary products</div>
      </div>
      <div class="reveal">
        <div class="ps-value">15 min</div>
        <div class="ps-label">Avg. response from our quoting desk</div>
      </div>
      <div class="reveal">
        <div class="ps-value">$2.6M</div>
        <div class="ps-label">Avg. agent annual production</div>
      </div>
    </div>
  </div>
</section>


<!-- ═══ CTA ═══ -->
<section class="page-cta">
  <div class="container reveal">
    <h2>Ready to sell products that <em>actually perform?</em></h2>
    <p>Contract with Beacon and get access to 40+ carriers, a dedicated quoting desk, and a team that puts the client first.</p>
    <div class="cta-buttons">
      <a href="index.php#contact" class="btn-primary">Contact Us</a>
      <a href="index.php" class="cta-back">Back to Home &rarr;</a>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
