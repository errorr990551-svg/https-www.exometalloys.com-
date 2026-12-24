<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';
$exSettings = ExometDB::getSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us — <?= ex_h($exSettings['site_name'] ?? 'EXOMET ALLOYS') ?></title>
        <link rel="canonical" href="https://www.exometalloys.com/about-us.php">
  <meta name="description" content="Learn about EXOMET ALLOYS, an independent nickel superalloy manufacturer and global exporter based in Mumbai, India." />
  <link rel="shortcut icon" href="exomet/favicon.ico" />
  <link rel="stylesheet" href="exomet/shared-layout.css?v=26dcc36c" />
  <link rel="stylesheet" href="exomet/home-modern.css?v=01fc71ee" />
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>

  <section class="section section-dark" style="padding: 72px 0;">
    <div class="container">
      <span class="eyebrow">Who We Are</span>
      <h1 style="color:#fff; font-size:clamp(2rem, 3.8vw, 3.2rem); margin-bottom:16px;">About EXOMET ALLOYS</h1>
      <p style="color:#CBD5E1; max-width:740px; font-size:1.06rem;">
        EXOMET ALLOYS is an independent specialty metallurgy manufacturer and global stockist headquartered in Mumbai, India—supplying precision-engineered nickel, copper-nickel, and cobalt superalloys to high-reliability industries across five continents.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="container split-feature">
      <div class="feature-visual">
        <img src="exomet/image/ai/hero.webp?v=2026" alt="EXOMET ALLOYS Superalloy Manufacturing" />
        <div class="feature-visual-caption">
          <div>
            <strong>Mumbai, India Export Hub</strong>
            <span>Global Air &amp; Sea Logistics with Full Mill Traceability</span>
          </div>
          <span class="mono" style="color:#F59E0B; font-weight:700;">ISO 9001</span>
        </div>
      </div>

      <div>
        <span class="eyebrow">Our Engineering Commitment</span>
        <h2 style="margin-bottom:16px;">Built on Metallurgical Integrity &amp; Technical Precision</h2>
        <p style="margin-bottom:16px;">
          Modern aerospace propulsion, deep-sea oil &amp; gas extraction, and aggressive chemical processing leave zero margin for material failure. EXOMET ALLOYS was established to bridge the gap between raw alloy melting and application-ready precision mill forms.
        </p>
        <p style="margin-bottom:24px;">
          Every pipe, forged fitting, round bar, plate, and welding consumable we dispatch is backed by positive material identification (PMI), controlled heat treatment, non-destructive testing, and certified EN 10204 / 3.1 mill test documentation.
        </p>
        <div class="pillars-grid">
          <div class="pillar-card">
            <h3>Our Mission</h3>
            <p>Deliver traceable, zero-defect superalloy mill products on schedule with transparent technical support.</p>
          </div>
          <div class="pillar-card">
            <h3>Our Vision</h3>
            <p>Serve as the preferred global supply partner for critical corrosion-resistant and high-temperature alloys.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-mist">
    <div class="container">
      <div class="section-header center">
        <span class="eyebrow">Core Capabilities</span>
        <h2>Six Pillars of EXOMET ALLOYS Quality</h2>
      </div>
      <div class="products-grid">
        <div class="panel-box"><h3>Spectrographic Verification</h3><p>100% optical emission spectroscopy and PMI checks verify exact elemental compliance before dispatch.</p></div>
        <div class="panel-box"><h3>Full NDT Coverage</h3><p>Hydrostatic pressure testing, ultrasonic flaw detection, and eddy current inspection on every lot.</p></div>
        <div class="panel-box"><h3>Custom Dimensions</h3><p>Cut-to-length bars, precision-slit strips, custom wall schedules, and CNC-machined forgings.</p></div>
        <div class="panel-box"><h3>Global Standards</h3><p>Produced to ASTM, ASME, DIN, EN, SAE AMS, and NACE MR0175 / ISO 15156 requirements.</p></div>
        <div class="panel-box"><h3>Third-Party Inspection</h3><p>Seamless coordination with TUV, SGS, Lloyd's Register, Bureau Veritas, and DNV inspectors.</p></div>
        <div class="panel-box"><h3>Seaworthy Packaging</h3><p>Protective end caps, VCI moisture barriers, and ISPM-15 certified export wooden crates.</p></div>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
