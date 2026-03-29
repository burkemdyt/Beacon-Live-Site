<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? $pageTitle : 'BeaconFMO — Independent Annuity Distribution'; ?></title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='15' fill='%231a1917' stroke='%23b8922a'/%3E%3Cline x1='16' y1='5' x2='16' y2='27' stroke='%23b8922a' stroke-width='1.5'/%3E%3Ccircle cx='16' cy='5' r='3' fill='%23b8922a'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,600&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
</head>
<body>

<!-- ═══════════════════════════════════════
     NAV
═══════════════════════════════════════ -->
<nav id="site-nav">
  <a href="index.php" class="nav-logo">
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

  <ul class="nav-links">
    <li><a href="about.php">Our Story</a></li>
    <li class="nav-dropdown-wrap">
      <span class="nav-dd-trigger">Marketing Services</span>
      <div class="nav-dropdown">
        <a href="ai-leads.php">AI Lead Generation</a>
        <a href="content.php">Content Creation</a>
        <a href="appointments.php">Preset Appointments</a>
        <a href="websites.php">Website Design</a>
      </div>
    </li>
    <li><a href="products.php">Products</a></li>
    <li><a href="index.php#stories">Agent Stories</a></li>
  </ul>

  <a href="index.php#contact" class="nav-cta-btn">Contact Us</a>

  <button class="nav-hamburger" id="hamburger" aria-label="Toggle menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- Mobile nav drawer -->
<div class="nav-mobile" id="mobile-menu" role="dialog" aria-modal="true">
  <a href="about.php">Our Story</a>
  <a href="ai-leads.php">AI Lead Generation</a>
  <a href="content.php">Content Creation</a>
  <a href="appointments.php">Preset Appointments</a>
  <a href="websites.php">Website Design</a>
  <a href="products.php">Products</a>
  <a href="index.php#stories"  onclick="closeMobileMenu()">Agent Stories</a>
  <a href="index.php#contact"  class="nav-mobile-cta" onclick="closeMobileMenu()">Contact Us</a>
</div>
