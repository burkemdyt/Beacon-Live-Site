<!-- ═══════════════════════════════════════
     FOOTER
═══════════════════════════════════════ -->
<footer>
  <div class="footer-grid">

    <div>
      <a href="index.php" class="nav-logo" style="display:inline-flex;">
        <svg class="nav-logo-svg" viewBox="0 0 30 30" fill="none" aria-hidden="true">
          <circle cx="15" cy="15" r="14" stroke="#b8922a" stroke-width="0.9"/>
          <line x1="15" y1="4" x2="15" y2="26" stroke="#b8922a" stroke-width="1.4" stroke-linecap="round"/>
          <line x1="15" y1="4" x2="9"  y2="19" stroke="#b8922a" stroke-width="0.9" stroke-linecap="round" opacity="0.5"/>
          <line x1="15" y1="4" x2="21" y2="19" stroke="#b8922a" stroke-width="0.9" stroke-linecap="round" opacity="0.5"/>
          <line x1="9.5" y1="17" x2="20.5" y2="17" stroke="#b8922a" stroke-width="0.7" stroke-linecap="round" opacity="0.4"/>
          <circle cx="15" cy="4" r="2.2" fill="#b8922a"/>
        </svg>
        <span class="nav-logo-wordmark">Beacon<span>FMO</span></span>
      </a>
      <p class="footer-tagline">Annuity distribution built for independent agents who want carrier access, real support, and a partner that actually shows up.</p>
    </div>

    <div>
      <div class="footer-col-title">Company</div>
      <ul class="footer-links">
        <li><a href="index.php#why">Why Beacon</a></li>
        <li><a href="about.php">Our Story</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="index.php#stories">Agent Stories</a></li>
        <li><a href="index.php#contact">Contact Us</a></li>
      </ul>
    </div>

    <div>
      <div class="footer-col-title">Marketing Services</div>
      <ul class="footer-links">
        <li><a href="ai-leads.php">AI Lead Generation</a></li>
        <li><a href="content.php">Content Creation</a></li>
        <li><a href="appointments.php">Preset Appointments</a></li>
        <li><a href="websites.php">Website Design</a></li>
      </ul>
    </div>

    <div>
      <div class="footer-col-title">Support</div>
      <ul class="footer-links">
        <li><a href="https://ecamarketing.com/Account/SignIn?ReturnUrl=%2Fportal" target="_blank">Agent Portal Login</a></li>
        <li><a href="https://ecamarketing.com/Account/SignIn?ReturnUrl=%2Fportal" target="_blank">Case Status</a></li>
        <li><a href="https://ecamarketing.com/Account/SignIn?ReturnUrl=%2Fportal" target="_blank">Rate Comparison Tool</a></li>
        <li><a href="#">CE Credits</a></li>
        <li><a href="index.php#contact">Contact a Case Manager</a></li>
      </ul>
    </div>

  </div>

  <div class="footer-bottom">
    <p class="footer-legal">Beacon is an independent marketing organization (IMO/FMO). Annuity products are issued by insurance carriers and backed solely by their claims-paying ability. Marketing services are offered separately and are not tied to insurance carrier contracts. This site is intended for licensed insurance professionals only. Not for consumer distribution. All contracting subject to carrier approval and applicable state licensing requirements.</p>
    <span class="footer-copy">&copy; <?php echo date('Y'); ?> Beacon</span>
  </div>
</footer>


<!-- ═══════════════════════════════════════
     SHARED SCRIPTS
═══════════════════════════════════════ -->
<script>
  /* ── Scroll reveal ── */
  const revealEls = document.querySelectorAll('.reveal');
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        revealObserver.unobserve(e.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
  revealEls.forEach(el => revealObserver.observe(el));

  /* ── Nav scroll tint ── */
  const nav = document.getElementById('site-nav');
  window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 50);
  }, { passive: true });

  /* ── Mobile hamburger ── */
  const hamburger  = document.getElementById('hamburger');
  const mobileMenu = document.getElementById('mobile-menu');

  hamburger.addEventListener('click', () => {
    const open = mobileMenu.classList.toggle('open');
    hamburger.classList.toggle('open', open);
    document.body.style.overflow = open ? 'hidden' : '';
  });

  function closeMobileMenu() {
    mobileMenu.classList.remove('open');
    hamburger.classList.remove('open');
    document.body.style.overflow = '';
  }
</script>

</body>
</html>
