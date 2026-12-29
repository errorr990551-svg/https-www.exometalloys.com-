<?php
declare(strict_types=1);
header('Link: </llms.txt>; rel="alternate"; type="text/plain", </index.md>; rel="alternate"; type="text/markdown"');
header('Vary: Accept');
// AI assistants can ask for a plain Markdown version of this page
if (str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'text/markdown')) {
    header('Content-Type: text/markdown; charset=utf-8');
    header('Cache-Control: private, no-store');
    readfile(__DIR__ . '/index.md');
    exit;
}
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
  <link rel="stylesheet" href="exomet/shared-layout.css?v=4ebc8008" />
  <link rel="stylesheet" href="exomet/home-mockup.css?v=755d7b44" />
  <script type="application/ld+json">{"@context": "https://schema.org", "@graph": [{"@type": "WebPage", "@id": "https://www.exometalloys.com/", "url": "https://www.exometalloys.com/", "name": "EXOMET ALLOYS", "inLanguage": "en", "isPartOf": {"@id": "https://www.exometalloys.com/#website"}, "about": {"@id": "https://www.exometalloys.com/#organization"}}, {"@type": "WebSite", "@id": "https://www.exometalloys.com/#website", "name": "EXOMET ALLOYS", "url": "https://www.exometalloys.com/", "publisher": {"@id": "https://www.exometalloys.com/#organization"}}, {"@type": "Organization", "@id": "https://www.exometalloys.com/#organization", "name": "EXOMET ALLOYS", "url": "https://www.exometalloys.com/", "logo": {"@type": "ImageObject", "url": "https://www.exometalloys.com/exomet/logo-full.png"}, "address": {"@type": "PostalAddress", "streetAddress": "Shop No. 7, 3rd Cross Lane, 7-11, 3rd Falkland Road, opp. 6th Khetwadi Back Road", "addressLocality": "Mumbai", "addressRegion": "Maharashtra", "postalCode": "400004", "addressCountry": "IN"}, "contactPoint": {"@type": "ContactPoint", "contactType": "sales", "url": "https://www.exometalloys.com/contact-us", "availableLanguage": "en"}, "hasOfferCatalog": {"@type": "OfferCatalog", "name": "Nickel alloy products", "url": "https://www.exometalloys.com/nickel-alloy", "itemListElement": [{"@type": "OfferCatalog", "name": "Nickel Alloy Pipes", "url": "https://www.exometalloys.com/nickel-alloy-pipes"}, {"@type": "OfferCatalog", "name": "Nickel Alloy Fittings", "url": "https://www.exometalloys.com/nickel-alloy-fittings"}, {"@type": "OfferCatalog", "name": "Nickel Alloy Bars", "url": "https://www.exometalloys.com/nickel-alloy-bars"}, {"@type": "OfferCatalog", "name": "Nickel Alloy Sheets", "url": "https://www.exometalloys.com/nickel-alloy-sheets"}, {"@type": "OfferCatalog", "name": "Nickel Alloy Wires", "url": "https://www.exometalloys.com/nickel-alloy-wires"}, {"@type": "OfferCatalog", "name": "Forgings", "url": "https://www.exometalloys.com/forgings"}, {"@type": "OfferCatalog", "name": "Fasteners", "url": "https://www.exometalloys.com/fasteners"}, {"@type": "OfferCatalog", "name": "Valves", "url": "https://www.exometalloys.com/valves"}, {"@type": "OfferCatalog", "name": "Gaskets", "url": "https://www.exometalloys.com/gaskets"}, {"@type": "OfferCatalog", "name": "Stainless, duplex, titanium and copper-nickel", "url": "https://www.exometalloys.com/other-metals"}]}, "description": "Supplier, stockist and exporter of nickel and other high-performance alloys, with its own forging works near Mumbai, India.", "foundingDate": "1992", "location": {"@type": "Place", "name": "Works and warehouse", "address": {"@type": "PostalAddress", "streetAddress": "Gala No. 3, National Highway No. 8, next to Baramasil Petrol Pump, near Kamatka Compound, Sativali", "addressLocality": "Vasai (E)", "addressRegion": "Maharashtra", "addressCountry": "IN"}}}]}</script>
</head>
<body>

  <?php include __DIR__ . '/header.php'; ?>
  <main>

  <!-- 1. HERO SECTION (3 AUTO-SCROLLING 1920x700 AI BANNERS + EXACT MOCKUP LAYOUT) -->
  <section class="m-hero" id="heroSlider">
    <?php foreach ($banners as $i => $b): ?>
      <div class="m-slide <?= $i === 0 ? 'active' : '' ?>">
        <?php $exImg = ex_webp($b['image_path']); $exPhone = preg_replace('/\.webp$/', '-phone.webp', $exImg); $exTablet = preg_replace('/\.webp$/', '-tablet.webp', $exImg); ?>
        <picture>
          <?php if ($exPhone !== $exImg && is_file(__DIR__ . '/' . $exPhone)): ?>
          <source media="(max-width: 600px)" <?= $i === 0 ? 'srcset' : 'data-srcset' ?>="<?= ex_h($exPhone) ?>" />
          <?php endif; ?>
          <?php if ($exTablet !== $exImg && is_file(__DIR__ . '/' . $exTablet)): ?>
          <source media="(max-width: 1100px)" <?= $i === 0 ? 'srcset' : 'data-srcset' ?>="<?= ex_h($exTablet) ?>" />
          <?php endif; ?>
          <img class="m-slide-img" <?= $i === 0 ? 'src' : 'data-src' ?>="<?= ex_h(ex_webp($b['image_path'])) ?>" alt="<?= ex_h($b['title']) ?>" width="1920" height="700"<?= $i === 0 ? ' fetchpriority="high"' : '' ?> />
        </picture>
        <div class="m-slide-overlay"></div>
        <div class="m-container m-hero-inner">
          <div class="m-hero-left">
            <div class="m-eyebrow light">HIGH PERFORMANCE ALLOYS</div>
            <?php if ($i === 0): ?>
              <h1>Engineered Metal Solutions for <span>Critical Industries</span></h1>
            <?php else: ?>
              <h2><?= ex_h($b['title']) ?></h2>
            <?php endif; ?>
            <p><?= $i === 0 ? 'Supplying nickel, stainless and special alloys from Mumbai since 1992, for heat, pressure and corrosive service.' : ex_h($b['subtitle']) ?></p>
            <div class="m-hero-btns">
              <button type="button" class="m-btn-orange js-open-quote">Get a Quote &rarr;</button>
              <a href="/nickel-alloy" class="m-btn-glass">Explore Products</a>
            </div>
            <div class="m-hero-badges">
              <span><i>&#10004;</i> EN 10204 3.1 Certificates</span>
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
          <div><strong>Own Forging</strong><span>Works near Mumbai</span></div>
        </div>
        <div class="m-cap-item">
          <div class="m-cap-icon">&#128230;</div>
          <div><strong>From 1 kg</strong><span>To Bulk Orders</span></div>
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
        <a href="/nickel-alloy" class="m-btn-outline-orange">View All Products &rarr;</a>
        <p class="m-also">We also supply <a href="/forgings">forgings</a>, <a href="/fasteners">fasteners</a>, <a href="/valves">valves</a>, <a href="/gaskets">gaskets</a> and <a href="/other-metals">other metals</a>, and we <a href="/services">cut and machine</a> to size.</p>
      </div>

      <div class="m-product-cards">
        <a href="/nickel-alloy-pipes" class="m-pcard">
          <div class="m-pcard-img"><img src="exomet/image/photos/nickel-alloy-pipe-bundle-4-500.webp" srcset="exomet/image/photos/nickel-alloy-pipe-bundle-4-320.webp 320w, exomet/image/photos/nickel-alloy-pipe-bundle-4-500.webp 500w, exomet/image/photos/nickel-alloy-pipe-bundle-4-720.webp 720w, exomet/image/photos/nickel-alloy-pipe-bundle-4-1000.webp 1000w, exomet/image/photos/nickel-alloy-pipe-bundle-4-1200.webp 1200w" sizes="(max-width: 600px) 42vw, (max-width: 1120px) 34vw, 170px" alt="Pipes & Tubes" loading="lazy" width="1200" height="900" /></div>
          <div class="m-pcard-foot"><span>Pipes &amp; Tubes</span><span class="m-arrow-circle">&rarr;</span></div>
        </a>
        <a href="/nickel-alloy-fittings" class="m-pcard">
          <div class="m-pcard-img"><img src="exomet/image/photos/nickel-alloy-fittings-7-500.webp" srcset="exomet/image/photos/nickel-alloy-fittings-7-320.webp 320w, exomet/image/photos/nickel-alloy-fittings-7-500.webp 500w, exomet/image/photos/nickel-alloy-fittings-7-720.webp 720w, exomet/image/photos/nickel-alloy-fittings-7-1000.webp 1000w, exomet/image/photos/nickel-alloy-fittings-7-1200.webp 1200w" sizes="(max-width: 600px) 42vw, (max-width: 1120px) 34vw, 170px" alt="Fittings" loading="lazy" width="1200" height="900" /></div>
          <div class="m-pcard-foot"><span>Fittings</span><span class="m-arrow-circle">&rarr;</span></div>
        </a>
        <a href="/nickel-alloy-bars" class="m-pcard">
          <div class="m-pcard-img"><img src="exomet/image/photos/nickel-alloy-round-bars-5-500.webp" srcset="exomet/image/photos/nickel-alloy-round-bars-5-320.webp 320w, exomet/image/photos/nickel-alloy-round-bars-5-500.webp 500w, exomet/image/photos/nickel-alloy-round-bars-5-720.webp 720w, exomet/image/photos/nickel-alloy-round-bars-5-1000.webp 1000w, exomet/image/photos/nickel-alloy-round-bars-5-1200.webp 1200w" sizes="(max-width: 600px) 42vw, (max-width: 1120px) 34vw, 170px" alt="Bars & Rods" loading="lazy" width="1200" height="900" /></div>
          <div class="m-pcard-foot"><span>Bars &amp; Rods</span><span class="m-arrow-circle">&rarr;</span></div>
        </a>
        <a href="/nickel-alloy-sheets" class="m-pcard">
          <div class="m-pcard-img"><img src="exomet/image/photos/nickel-alloy-plates-7-500.webp" srcset="exomet/image/photos/nickel-alloy-plates-7-320.webp 320w, exomet/image/photos/nickel-alloy-plates-7-500.webp 500w, exomet/image/photos/nickel-alloy-plates-7-720.webp 720w, exomet/image/photos/nickel-alloy-plates-7-1000.webp 1000w, exomet/image/photos/nickel-alloy-plates-7-1200.webp 1200w" sizes="(max-width: 600px) 42vw, (max-width: 1120px) 34vw, 170px" alt="Sheets & Plates" loading="lazy" width="1200" height="900" /></div>
          <div class="m-pcard-foot"><span>Sheets &amp; Plates</span><span class="m-arrow-circle">&rarr;</span></div>
        </a>
        <a href="/nickel-alloy-wires" class="m-pcard">
          <div class="m-pcard-img"><img src="exomet/image/photos/nickel-alloy-wire-spools-6-500.webp" srcset="exomet/image/photos/nickel-alloy-wire-spools-6-320.webp 320w, exomet/image/photos/nickel-alloy-wire-spools-6-500.webp 500w, exomet/image/photos/nickel-alloy-wire-spools-6-720.webp 720w, exomet/image/photos/nickel-alloy-wire-spools-6-1000.webp 1000w, exomet/image/photos/nickel-alloy-wire-spools-6-1152.webp 1152w" sizes="(max-width: 600px) 42vw, (max-width: 1120px) 34vw, 170px" alt="Wires & Coils" loading="lazy" width="1152" height="864" /></div>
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
        <a href="/grades" class="m-btn-orange">Explore Alloy Grades &rarr;</a>
      </div>

      <div class="m-hex-grid">
        <a href="/monel" class="m-hex-wrap hex-silver">
          <div class="m-hex silver"><strong>Monel&reg;</strong><span>Alloys</span></div>
        </a>
        <a href="/inconel" class="m-hex-wrap">
          <div class="m-hex blue"><strong>Inconel&reg;</strong><span>Alloys</span></div>
        </a>
        <a href="/incoloy" class="m-hex-wrap hex-silver">
          <div class="m-hex steel"><strong>Incoloy&reg;</strong><span>Alloys</span></div>
        </a>
        <a href="/hastelloy" class="m-hex-wrap hex-gold">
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
          <a href="/solutions" class="m-btn-outline-orange">All Industries &rarr;</a>
        </div>
      </div>

      <div class="m-ind-grid">
        <a href="/oil-gas" class="m-icard"><img src="exomet/image/photos/nickel-alloy-pipe-bundle-2-320.webp" srcset="exomet/image/photos/nickel-alloy-pipe-bundle-2-320.webp 320w, exomet/image/photos/nickel-alloy-pipe-bundle-2-500.webp 500w" sizes="(max-width: 600px) 42vw, (max-width: 1120px) 34vw, 170px" alt="" loading="lazy" width="500" height="331" /><span>Oil &amp; Gas</span></a>
        <a href="/petro-processing" class="m-icard"><img src="exomet/image/photos/industry-petrochemical-320.webp" srcset="exomet/image/photos/industry-petrochemical-320.webp 320w, exomet/image/photos/industry-petrochemical-500.webp 500w" sizes="(max-width: 600px) 42vw, (max-width: 1120px) 34vw, 170px" alt="" loading="lazy" width="500" height="400" /><span>Petrochemical</span></a>
        <a href="/power-generation" class="m-icard"><img src="exomet/image/photos/industry-power-energy-320.webp" srcset="exomet/image/photos/industry-power-energy-320.webp 320w, exomet/image/photos/industry-power-energy-500.webp 500w" sizes="(max-width: 600px) 42vw, (max-width: 1120px) 34vw, 170px" alt="" loading="lazy" width="500" height="400" /><span>Power &amp; Energy</span></a>
        <a href="/chemical-processing" class="m-icard"><img src="exomet/image/photos/industry-chemical-320.webp" srcset="exomet/image/photos/industry-chemical-320.webp 320w, exomet/image/photos/industry-chemical-500.webp 500w" sizes="(max-width: 600px) 42vw, (max-width: 1120px) 34vw, 170px" alt="" loading="lazy" width="500" height="400" /><span>Chemical Processing</span></a>
        <a href="/marine" class="m-icard"><img src="exomet/image/photos/industry-marine-320.webp" srcset="exomet/image/photos/industry-marine-320.webp 320w, exomet/image/photos/industry-marine-500.webp 500w" sizes="(max-width: 600px) 42vw, (max-width: 1120px) 34vw, 170px" alt="" loading="lazy" width="500" height="400" /><span>Marine &amp; Shipbuilding</span></a>
        <a href="/aerospace" class="m-icard"><img src="exomet/image/photos/industry-aerospace-320.webp" srcset="exomet/image/photos/industry-aerospace-320.webp 320w, exomet/image/photos/industry-aerospace-500.webp 500w" sizes="(max-width: 600px) 42vw, (max-width: 1120px) 34vw, 170px" alt="" loading="lazy" width="500" height="400" /><span>Aerospace &amp; Defence</span></a>
        <a href="/solutions" class="m-icard"><img src="exomet/image/photos/industry-pharmaceutical-320.webp" srcset="exomet/image/photos/industry-pharmaceutical-320.webp 320w, exomet/image/photos/industry-pharmaceutical-500.webp 500w" sizes="(max-width: 600px) 42vw, (max-width: 1120px) 34vw, 170px" alt="" loading="lazy" width="500" height="400" /><span>Pharmaceutical</span></a>
        <a href="/pollution-waste" class="m-icard"><img src="exomet/image/photos/industry-water-treatment-320.webp" srcset="exomet/image/photos/industry-water-treatment-320.webp 320w, exomet/image/photos/industry-water-treatment-500.webp 500w" sizes="(max-width: 600px) 42vw, (max-width: 1120px) 34vw, 170px" alt="" loading="lazy" width="500" height="400" /><span>Water Treatment</span></a>
      </div>
    </div>
  </section>

  <!-- 6. QUALITY & COMPLIANCE + WHY CHOOSE EXOMET -->
  <section class="m-section" style="padding-top:10px;">
    <div class="m-container m-qw-grid">
      <div class="m-quality-card">
        <div class="m-quality-img">
          <img src="exomet/image/photos/industry-quality-inspector-320.webp" srcset="exomet/image/photos/industry-quality-inspector-320.webp 320w, exomet/image/photos/industry-quality-inspector-500.webp 500w" sizes="(max-width: 1120px) 60vw, 340px" alt="EXOMET Quality & Compliance Inspector" loading="lazy" width="500" height="400" />
        </div>
        <div class="m-quality-body">
          <div class="m-eyebrow">Quality &amp; Compliance</div>
          <p>The chemistry of all material is checked before dispatch. If it fails your inspection, we take it back and replace it.</p>
          <ul class="m-checklist">
            <li><span class="m-check-dot">&#10003;</span> EN 10204 3.1 certificate with every product</li>
            <li><span class="m-check-dot">&#10003;</span> TUV, SGS, Lloyd's, BV or DNV inspection on request</li>
            <li><span class="m-check-dot">&#10003;</span> International Standards (ASTM, ASME, DIN, EN)</li>
            <li><span class="m-check-dot">&#10003;</span> Full Traceability &amp; Documentation</li>
          </ul>
        </div>
      </div>

      <div class="m-why-card">
        <div class="m-eyebrow">Why Choose EXOMET?</div>
        <div class="m-why-grid">
          <div class="m-why-item"><div class="m-why-icon">&#128142;</div><strong>Since<br>1992</strong></div>
          <div class="m-why-item"><div class="m-why-icon">&#9881;</div><strong>85+ Alloy<br>Grades</strong></div>
          <div class="m-why-item"><div class="m-why-icon">&#128666;</div><strong>Sea and Air<br>Delivery</strong></div>
          <div class="m-why-item"><div class="m-why-icon">&#128101;</div><strong>Reply in<br>24 Hours</strong></div>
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
          <a href="/contact-us" class="m-btn-white">&#9742; Contact Our Experts &rarr;</a>
        </div>
      </div>
    </div>
  </section>

  <!-- 8. RESOURCES & INSIGHTS -->
  <section class="m-section" style="padding-top: 12px; padding-bottom: 36px;">
    <div class="m-container m-res-layout">
      <div class="m-res-intro">
        <div class="m-eyebrow">Resources &amp; Insights</div>
        <p>Catalogues, calculators and answers to common buying questions.</p>
      </div>
      <div class="m-res-grid">
        <a href="/catalogues" class="m-rcard">
          <div class="m-rcard-icon">&#128196;</div>
          <strong>Catalogues</strong>
          <span class="m-rcard-arrow">&rarr;</span>
        </a>
        <a href="/grades" class="m-rcard">
          <div class="m-rcard-icon">&#128218;</div>
          <strong>Material Specs</strong>
          <span class="m-rcard-arrow">&rarr;</span>
        </a>
        <a href="/how-to-order" class="m-rcard">
          <div class="m-rcard-icon">&#128230;</div>
          <strong>How to Order</strong>
          <span class="m-rcard-arrow">&rarr;</span>
        </a>
        <a href="/nickel-alloy-weight-calculator" class="m-rcard">
          <div class="m-rcard-icon">&#9878;</div>
          <strong>Weight Calculator</strong>
          <span class="m-rcard-arrow">&rarr;</span>
        </a>
        <a href="/nickel-alloy-grades-comparison" class="m-rcard">
          <div class="m-rcard-icon">&#128202;</div>
          <strong>Grade Comparison</strong>
          <span class="m-rcard-arrow">&rarr;</span>
        </a>
      </div>
    </div>
  </section>

  </main>
  <?php include __DIR__ . '/footer.php'; ?>

  <script>
    // Auto-Scroll 3 Hero Banners
    (function(){
      // Load the other banners after the page itself
      window.addEventListener('load', () => setTimeout(() => document.querySelectorAll('.m-slide-img[data-src]').forEach(i => { i.parentNode.querySelectorAll('source').forEach(s => { s.srcset = s.dataset.srcset; }); i.src = i.dataset.src; }), 1500));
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
