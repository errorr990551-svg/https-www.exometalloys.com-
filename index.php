<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';
$exSettings = ExometDB::getSettings();
$banners = ExometDB::getActiveBanners();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= ex_h($exSettings['seo_title'] ?? 'EXOMET ALLOYS — Global Supplier of High Performance Alloys') ?></title>
        <link rel="canonical" href="https://www.exometalloys.com/">
  <meta name="description" content="<?= ex_h($exSettings['seo_description'] ?? '') ?>" />
  <meta name="keywords" content="EXOMET ALLOYS, Nickel Alloy, Monel, Inconel, Incoloy, Hastelloy, Seamless Pipes, Fittings, Bars, Sheets" />
  <meta name="author" content="<?= ex_h($exSettings['site_name'] ?? 'EXOMET ALLOYS') ?>" />
  <link rel="shortcut icon" href="exomet/favicon.ico" />
  <link rel="stylesheet" href="exomet/shared-layout.css?v=26dcc36c" />
  <link rel="stylesheet" href="exomet/home-mockup.css?v=66dee568" />
  <script type="application/ld+json">{"@context": "https://schema.org", "@type": "Organization", "name": "EXOMET ALLOYS", "url": "https://www.exometalloys.com/", "logo": "https://www.exometalloys.com/exomet/logo-full.png", "email": "info@exometalloys.com", "telephone": "+91 7666666522", "address": {"@type": "PostalAddress", "addressLocality": "Mumbai", "addressCountry": "IN"}}</script>
</head>
<body>

  <?php include __DIR__ . '/header.php'; ?>

  <!-- 1. HERO SECTION (3 AUTO-SCROLLING 1920x700 AI BANNERS + EXACT MOCKUP LAYOUT) -->
  <section class="m-hero" id="heroSlider">
    <?php foreach ($banners as $i => $b): ?>
      <div class="m-slide <?= $i === 0 ? 'active' : '' ?>">
        <img class="m-slide-img" <?= $i === 0 ? 'src' : 'data-src' ?>="<?= ex_h(ex_webp($b['image_path'])) ?>" alt="<?= ex_h($b['title']) ?>" width="1920" height="700"<?= $i === 0 ? ' fetchpriority="high"' : '' ?> />
        <div class="m-slide-overlay"></div>
        <div class="m-container m-hero-inner">
          <div class="m-hero-left">
            <div class="m-eyebrow light">HIGH PERFORMANCE ALLOYS</div>
            <?php if ($i === 0): ?>
              <h1>Engineered Metal Solutions for <span>Critical Industries</span></h1>
            <?php else: ?>
              <h2><?= ex_h($b['title']) ?></h2>
            <?php endif; ?>
            <p><?= $i === 0 ? 'A global supplier of Nickel, Stainless, and Specialty Alloys for high-temperature, high-pressure, and corrosive environments.' : ex_h($b['subtitle']) ?></p>
            <div class="m-hero-btns">
              <button type="button" class="m-btn-orange js-open-quote">Get a Quote &rarr;</button>
              <a href="nickel-alloy.php" class="m-btn-glass">Explore Products</a>
            </div>
            <div class="m-hero-badges">
              <span><i>&#10004;</i> Certified Quality</span>
              <span><i>&#127760;</i> Global Supply</span>
              <span><i>&#128295;</i> Technical Support</span>
              <span><i>&#128666;</i> On-Time Delivery</span>
            </div>
          </div>

          <div class="m-hero-stats">
            <div class="m-stat-row">
              <div class="num">85<span>+</span></div>
              <div class="txt">Alloy Grades</div>
            </div>
            <div class="m-stat-row">
              <div class="num">50<span>+</span></div>
              <div class="txt">Countries Served</div>
            </div>
            <div class="m-stat-row">
              <div class="num">1000<span>+</span></div>
              <div class="txt">Satisfied Clients</div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <div class="m-hero-dots" id="heroDots">
      <?php foreach ($banners as $i => $b): ?>
        <button class="m-dot <?= $i === 0 ? 'active' : '' ?>" data-slide="<?= $i ?>" aria-label="Banner <?= $i + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 2. OVERLAPPING FLOATING WHITE CAPABILITY BAR -->
  <div class="m-cap-wrap">
    <div class="m-container">
      <div class="m-cap-bar">
        <div class="m-cap-item">
          <div class="m-cap-icon">&#9881;</div>
          <div><strong>Custom</strong><span>Material Solutions</span></div>
        </div>
        <div class="m-cap-item">
          <div class="m-cap-icon">&#128230;</div>
          <div><strong>Small &amp; Bulk</strong><span>Order Supply</span></div>
        </div>
        <div class="m-cap-item">
          <div class="m-cap-icon">&#127758;</div>
          <div><strong>Global</strong><span>Logistics</span></div>
        </div>
        <div class="m-cap-item">
          <div class="m-cap-icon">&#128203;</div>
          <div><strong>Certified</strong><span>Test Reports</span></div>
        </div>
        <div class="m-cap-item">
          <div class="m-cap-icon">&#128196;</div>
          <div><strong>Export</strong><span>Documentation</span></div>
        </div>
      </div>
    </div>
  </div>

  <!-- 3. OUR PRODUCT RANGE — COMPREHENSIVE ALLOY PRODUCT PORTFOLIO -->
  <section class="m-section" id="products">
    <div class="m-container m-product-layout">
      <div class="m-product-intro">
        <div class="m-eyebrow">Our Product Range</div>
        <h2>Comprehensive Alloy Product Portfolio</h2>
        <p>A complete range of pipes, tubes, fittings, bars, sheets and custom metal solutions in nickel, stainless and high-performance alloys.</p>
        <a href="nickel-alloy.php" class="m-btn-outline-orange">View All Products &rarr;</a>
      </div>

      <div class="m-product-cards">
        <a href="nickel-alloy-pipes.php" class="m-pcard">
          <div class="m-pcard-img"><img src="exomet/image/ai/pipes_seamless.webp?v=2026" alt="Pipes & Tubes" loading="lazy" /></div>
          <div class="m-pcard-foot"><span>Pipes &amp; Tubes</span><span class="m-arrow-circle">&rarr;</span></div>
        </a>
        <a href="nickel-alloy-fittings.php" class="m-pcard">
          <div class="m-pcard-img"><img src="exomet/image/ai/fittings_elbow.webp?v=2026" alt="Fittings" loading="lazy" /></div>
          <div class="m-pcard-foot"><span>Fittings</span><span class="m-arrow-circle">&rarr;</span></div>
        </a>
        <a href="nickel-alloy-bars.php" class="m-pcard">
          <div class="m-pcard-img"><img src="exomet/image/ai/bars_round.webp?v=2026" alt="Bars & Rods" loading="lazy" /></div>
          <div class="m-pcard-foot"><span>Bars &amp; Rods</span><span class="m-arrow-circle">&rarr;</span></div>
        </a>
        <a href="nickel-alloy-sheets.php" class="m-pcard">
          <div class="m-pcard-img"><img src="exomet/image/ai/sheets_plate.webp?v=2026" alt="Sheets & Plates" loading="lazy" /></div>
          <div class="m-pcard-foot"><span>Sheets &amp; Plates</span><span class="m-arrow-circle">&rarr;</span></div>
        </a>
        <a href="nickel-alloy-wires.php" class="m-pcard">
          <div class="m-pcard-img"><img src="exomet/image/ai/wires_spool.webp?v=2026" alt="Wires & Coils" loading="lazy" /></div>
          <div class="m-pcard-foot"><span>Wires &amp; Coils</span><span class="m-arrow-circle">&rarr;</span></div>
        </a>
      </div>
    </div>
  </section>

  <!-- 4. ALLOY GRADES — 4 GLOWING METALLIC HEXAGONS ON DARK NAVY BAND -->
  <section class="m-hex-band" id="grades">
    <div class="m-container m-hex-layout">
      <div class="m-hex-intro">
        <div class="m-eyebrow light">Alloy Grades</div>
        <h2>Specialty Alloys for Extreme Conditions</h2>
        <p>High-performance alloys designed for superior strength, corrosion resistance, and long service life in the most demanding environments.</p>
        <a href="grades.php" class="m-btn-orange">Explore Alloy Grades &rarr;</a>
      </div>

      <div class="m-hex-grid">
        <a href="monel.php" class="m-hex-wrap hex-silver">
          <div class="m-hex silver"><strong>Monel&reg;</strong><span>Alloys</span></div>
        </a>
        <a href="inconel.php" class="m-hex-wrap">
          <div class="m-hex blue"><strong>Inconel&reg;</strong><span>Alloys</span></div>
        </a>
        <a href="incoloy.php" class="m-hex-wrap hex-silver">
          <div class="m-hex steel"><strong>Incoloy&reg;</strong><span>Alloys</span></div>
        </a>
        <a href="hastelloy.php" class="m-hex-wrap hex-gold">
          <div class="m-hex gold"><strong>Hastelloy&reg;</strong><span>Alloys</span></div>
        </a>
      </div>
    </div>
  </section>

  <!-- 5. INDUSTRIES WE SERVE — 8 PHOTO CARDS ROW -->
  <section class="m-section">
    <div class="m-container">
      <div class="m-ind-head">
        <div>
          <div class="m-eyebrow">Industries We Serve</div>
          <h2>Powering Key Industries Worldwide</h2>
          <p>Our alloy solutions are trusted across a wide range of mission-critical global industries.</p>
        </div>
        <div class="m-ind-nav">
          <a href="solutions.php" class="m-btn-outline-orange">All Industries &rarr;</a>
        </div>
      </div>

      <div class="m-ind-grid">
        <a href="oil-gas.php" class="m-icard"><img src="exomet/image/industries/oil-gas.webp?v=2026" alt="Oil & Gas" loading="lazy" /><span>Oil &amp; Gas</span></a>
        <a href="petro-processing.php" class="m-icard"><img src="exomet/image/industries/petrochemical.webp?v=2026" alt="Petrochemical" loading="lazy" /><span>Petrochemical</span></a>
        <a href="power-generation.php" class="m-icard"><img src="exomet/image/industries/power-energy.webp?v=2026" alt="Power & Energy" loading="lazy" /><span>Power &amp; Energy</span></a>
        <a href="chemical-processing.php" class="m-icard"><img src="exomet/image/industries/chemical.webp?v=2026" alt="Chemical Processing" loading="lazy" /><span>Chemical Processing</span></a>
        <a href="marine.php" class="m-icard"><img src="exomet/image/industries/marine.webp?v=2026" alt="Marine & Shipbuilding" loading="lazy" /><span>Marine &amp; Shipbuilding</span></a>
        <a href="aerospace.php" class="m-icard"><img src="exomet/image/industries/aerospace.webp?v=2026" alt="Aerospace & Defence" loading="lazy" /><span>Aerospace &amp; Defence</span></a>
        <a href="solutions.php" class="m-icard"><img src="exomet/image/industries/pharmaceutical.webp?v=2026" alt="Pharmaceutical" loading="lazy" /><span>Pharmaceutical</span></a>
        <a href="pollution-waste.php" class="m-icard"><img src="exomet/image/industries/water-treatment.webp?v=2026" alt="Water Treatment" loading="lazy" /><span>Water Treatment</span></a>
      </div>
    </div>
  </section>

  <!-- 6. QUALITY & COMPLIANCE + WHY CHOOSE EXOMET -->
  <section class="m-section" style="padding-top:10px;">
    <div class="m-container m-qw-grid">
      <div class="m-quality-card">
        <div class="m-quality-img">
          <img src="exomet/image/industries/quality-inspector.webp?v=2026" alt="EXOMET Quality & Compliance Inspector" loading="lazy" />
        </div>
        <div class="m-quality-body">
          <div class="m-eyebrow">Quality &amp; Compliance</div>
          <p>Stringent testing, inspection and certification to ensure highest quality and global compliance.</p>
          <ul class="m-checklist">
            <li><span class="m-check-dot">&#10003;</span> Material Test Certificates (MTC)</li>
            <li><span class="m-check-dot">&#10003;</span> Third-Party Inspection (TPI)</li>
            <li><span class="m-check-dot">&#10003;</span> International Standards (ASTM, ASME, DIN, EN)</li>
            <li><span class="m-check-dot">&#10003;</span> Full Traceability &amp; Documentation</li>
          </ul>
        </div>
      </div>

      <div class="m-why-card">
        <div class="m-eyebrow">Why Choose EXOMET?</div>
        <div class="m-why-grid">
          <div class="m-why-item"><div class="m-why-icon">&#128142;</div><strong>Premium<br>Quality</strong></div>
          <div class="m-why-item"><div class="m-why-icon">&#9881;</div><strong>Wide<br>Inventory</strong></div>
          <div class="m-why-item"><div class="m-why-icon">&#128666;</div><strong>Reliable<br>Delivery</strong></div>
          <div class="m-why-item"><div class="m-why-icon">&#128101;</div><strong>Expert<br>Support</strong></div>
        </div>
      </div>
    </div>
  </section>

  <!-- 7. PURPLE-NAVY GRADIENT CTA BANNER -->
  <section class="m-section" style="padding: 20px 0 44px;" id="quote-section">
    <div class="m-container">
      <div class="m-cta-banner">
        <div>
          <h2>Need a Custom Alloy Solution?</h2>
          <p>Share your requirements and our technical team will get back with the best solution.</p>
        </div>
        <div class="m-cta-btns">
          <button type="button" class="m-btn-orange js-open-quote">Request a Quote &rarr;</button>
          <a href="contact-us.php" class="m-btn-white">&#9742; Contact Our Experts &rarr;</a>
        </div>
      </div>
    </div>
  </section>

  <!-- 8. RESOURCES & INSIGHTS -->
  <section class="m-section" style="padding-top: 12px; padding-bottom: 36px;">
    <div class="m-container m-res-layout">
      <div class="m-res-intro">
        <div class="m-eyebrow">Resources &amp; Insights</div>
        <p>Stay updated with technical catalogs, product datasheets, and metallurgical calculators.</p>
      </div>
      <div class="m-res-grid">
        <a href="exomet/catalog/Alloy-Pipes-Catalog-EXOMET-ALLOYS.pdf" target="_blank" class="m-rcard">
          <div class="m-rcard-icon">&#128196;</div>
          <strong>Datasheets</strong>
          <span class="m-rcard-arrow">&rarr;</span>
        </a>
        <a href="grades.php" class="m-rcard">
          <div class="m-rcard-icon">&#128218;</div>
          <strong>Material Specs</strong>
          <span class="m-rcard-arrow">&rarr;</span>
        </a>
        <a href="about-us.php" class="m-rcard">
          <div class="m-rcard-icon">&#127941;</div>
          <strong>Certificates</strong>
          <span class="m-rcard-arrow">&rarr;</span>
        </a>
        <a href="nickel-alloy-weight-calculator.php" class="m-rcard">
          <div class="m-rcard-icon">&#9878;</div>
          <strong>Weight Calculator</strong>
          <span class="m-rcard-arrow">&rarr;</span>
        </a>
        <a href="nickel-alloy-grades-comparison.php" class="m-rcard">
          <div class="m-rcard-icon">&#128202;</div>
          <strong>Grade Comparison</strong>
          <span class="m-rcard-arrow">&rarr;</span>
        </a>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/footer.php'; ?>

  <script>
    // Auto-Scroll 3 Hero Banners
    (function(){
      // Load the other banners after the page itself
      window.addEventListener('load', () => setTimeout(() => document.querySelectorAll('.m-slide-img[data-src]').forEach(i => { i.src = i.dataset.src; }), 1500));
      const slides = document.querySelectorAll('.m-slide');
      const dots = document.querySelectorAll('.m-dot');
      const slider = document.getElementById('heroSlider');
      if (!slides.length) return;
      let cur = 0, t = null;
      function go(i) {
        slides[cur].classList.remove('active');
        if (dots[cur]) dots[cur].classList.remove('active');
        cur = (i + slides.length) % slides.length;
        slides[cur].classList.add('active');
        if (dots[cur]) dots[cur].classList.add('active');
      }
      function start() { stop(); t = setInterval(() => go(cur + 1), 5000); }
      function stop() { if (t) clearInterval(t); }
      dots.forEach(d => d.addEventListener('click', () => { go(Number(d.dataset.slide)); start(); }));
      if (slider) { slider.addEventListener('mouseenter', stop); slider.addEventListener('mouseleave', start); }
      start();
    })();
  </script>
</body>
</html>
