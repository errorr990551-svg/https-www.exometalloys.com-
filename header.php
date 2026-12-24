<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';
$exSettings = ExometDB::getSettings();
?>
<!-- EXOMET ALLOYS SHARED TOP BAR & NAVIGATION (MOCKUP EXACT) -->
<div class="ex-top-bar">
  <div class="ex-container ex-top-bar-inner">
    <div class="ex-top-left">
      <span style="color:#F59E0B;">&#9733;</span>
      <span>ISO 9001:2015</span>
      <span class="ex-top-sep">|</span>
      <span>Global Supplier of High Performance Alloys</span>
    </div>
    <div class="ex-top-contact">
      <a href="mailto:<?= ex_h($exSettings['email'] ?? 'info@exometalloys.com') ?>">&#9993; <?= ex_h($exSettings['email'] ?? 'info@exometalloys.com') ?></a>
      <span class="ex-top-sep">|</span>
      <a href="https://wa.me/917666666522" target="_blank" rel="noopener">&#128241; WhatsApp: <?= ex_h($exSettings['phone'] ?? '+91 7666666522') ?></a>
      <span class="ex-top-sep">|</span>
      <a href="tel:02266394468">&#9742; 022 66394468</a>
    </div>
  </div>
</div>

<header class="ex-site-header">
  <div class="ex-container ex-nav-inner">
    <a href="index.php" class="ex-brand" aria-label="EXOMET ALLOYS Home">
      <img src="exomet/logo-full.png?v=2026" alt="<?= ex_h($exSettings['site_name'] ?? 'EXOMET ALLOYS') ?>" style="height:46px; width:auto; display:block;" />
    </a>

    <ul class="ex-nav-links" id="exNavLinks">
      <li class="ex-nav-item">
        <a class="ex-nav-link" href="index.php">Home</a>
      </li>
      <li class="ex-nav-item">
        <a class="ex-nav-link" href="about-us.php">About Us</a>
      </li>

      <li class="ex-nav-item">
        <a class="ex-nav-link" href="nickel-alloy.php">Products <span class="ex-nav-caret">&#9662;</span></a>
        <div class="ex-mega-menu">
          <div class="ex-mega-col">
            <h4><a href="nickel-alloy-pipes.php">Pipes &amp; Tubes</a></h4>
            <ul>
              <li><a href="nickel-alloy-seamless-pipe-tube.php">Seamless Pipe &amp; Tube</a></li>
              <li><a href="nickel-alloy-welded-pipe-tube.php">Welded Pipe &amp; Tube</a></li>
              <li><a href="nickel-alloy-capillary-tube.php">Capillary Tube</a></li>
              <li><a href="nickel-alloy-coil-tube.php">Coil Tube</a></li>
              <li><a href="nickel-alloy-thick-walled-pipe.php">Thick-Walled Pipe</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <h4><a href="nickel-alloy-fittings.php">Fittings &amp; Flanges</a></h4>
            <ul>
              <li><a href="nickel-alloy-elbow.php">Butt-Weld Elbow</a></li>
              <li><a href="nickel-alloy-flange.php">Forged Flange</a></li>
              <li><a href="nickel-alloy-reducer.php">Concentric / Eccentric Reducer</a></li>
              <li><a href="nickel-alloy-tee.php">Equal / Reducing Tee</a></li>
              <li><a href="nickel-alloy-pipe-cap.php">Pipe Cap</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <h4><a href="nickel-alloy-bars.php">Bars &amp; Rods</a></h4>
            <ul>
              <li><a href="nickel-alloy-round-bar-rod.php">Round Bar &amp; Rod</a></li>
              <li><a href="nickel-alloy-flat-bar.php">Flat Bar</a></li>
              <li><a href="nickel-alloy-square-bar.php">Square Bar</a></li>
              <li><a href="nickel-alloy-hexagon-bar.php">Hexagon Bar</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <h4><a href="nickel-alloy-sheets.php">Sheets &amp; Plates</a></h4>
            <ul>
              <li><a href="nickel-alloy-sheet.php">Cold-Rolled Sheet</a></li>
              <li><a href="nickel-alloy-plate.php">Hot-Rolled Plate</a></li>
              <li><a href="nickel-alloy-coil.php">Alloy Coil</a></li>
              <li><a href="nickel-alloy-strip.php">Precision Strip</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <h4><a href="nickel-alloy-wires.php">Wires &amp; Welding</a></h4>
            <ul>
              <li><a href="nickel-alloy-wire.php">Alloy Wire</a></li>
              <li><a href="nickel-alloy-wire-rod.php">Wire Rod</a></li>
              <li><a href="nickel-alloy-filler-metal.php">TIG/MIG Filler Metal</a></li>
              <li><a href="nickel-alloy-welding-electrode.php">Welding Electrode</a></li>
            </ul>
          </div>
        </div>
      </li>

      <li class="ex-nav-item">
        <a class="ex-nav-link" href="grades.php">Alloy Grades <span class="ex-nav-caret">&#9662;</span></a>
        <div class="ex-mega-menu">
          <div class="ex-mega-col">
            <h4><a href="monel.php">MONEL</a></h4>
            <ul>
              <li><a href="400.php">Monel 400 (N04400)</a></li>
              <li><a href="K-500.php">Monel K-500 (N05500)</a></li>
              <li><a href="R-405.php">Monel R-405</a></li>
              <li><a href="401.php">Monel 401</a></li>
              <li><a href="404.php">Monel 404</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <h4><a href="inconel.php">INCONEL</a></h4>
            <ul>
              <li><a href="600.php">Inconel 600 (N06600)</a></li>
              <li><a href="601.php">Inconel 601 (N06601)</a></li>
              <li><a href="625.php">Inconel 625 (N06625)</a></li>
              <li><a href="718.php">Inconel 718 (N07718)</a></li>
              <li><a href="X-750.php">Inconel X-750</a></li>
              <li><a href="617.php">Inconel 617</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <h4><a href="incoloy.php">INCOLOY</a></h4>
            <ul>
              <li><a href="800.php">Incoloy 800 (N08800)</a></li>
              <li><a href="800H.php">Incoloy 800H</a></li>
              <li><a href="800HT.php">Incoloy 800HT</a></li>
              <li><a href="825.php">Incoloy 825 (N08825)</a></li>
              <li><a href="925.php">Incoloy 925</a></li>
              <li><a href="A-286.php">Alloy A-286</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <h4><a href="hastelloy.php">HASTELLOY</a></h4>
            <ul>
              <li><a href="C-276.php">Hastelloy C-276 (N10276)</a></li>
              <li><a href="C-22.php">Hastelloy C-22 (N06022)</a></li>
              <li><a href="B-2.php">Hastelloy B-2</a></li>
              <li><a href="B-3.php">Hastelloy B-3</a></li>
              <li><a href="X.php">Hastelloy X</a></li>
              <li><a href="C-2000.php">Hastelloy C-2000</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <h4><a href="grades.php">SPECIALTY</a></h4>
            <ul>
              <li><a href="pure-nickel.php">Pure Nickel 200 / 201</a></li>
              <li><a href="nimonic.php">Nimonic Series</a></li>
              <li><a href="nitronic.php">Nitronic Series</a></li>
              <li><a href="precision.php">Precision Alloys</a></li>
              <li><a href="satellite.php">Stellite Alloys</a></li>
            </ul>
          </div>
        </div>
      </li>

      <li class="ex-nav-item">
        <a class="ex-nav-link" href="solutions.php">Industries <span class="ex-nav-caret">&#9662;</span></a>
        <div class="ex-mega-menu ex-mega-3">
          <div class="ex-mega-col">
            <h4>Energy &amp; Offshore</h4>
            <ul>
              <li><a href="oil-gas.php">Oil &amp; Gas Extraction</a></li>
              <li><a href="petro-processing.php">Petrochemical Processing</a></li>
              <li><a href="power-generation.php">Power Generation</a></li>
              <li><a href="marine.php">Marine &amp; Subsea</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <h4>High-Tech &amp; Mobility</h4>
            <ul>
              <li><a href="aerospace.php">Aerospace &amp; Propulsion</a></li>
              <li><a href="automotive.php">Automotive Exhaust</a></li>
              <li><a href="electric-telecom.php">Electronics &amp; Telecom</a></li>
              <li><a href="electrical-resistance.php">Electrical Resistance</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <h4>Industrial Systems</h4>
            <ul>
              <li><a href="chemical-processing.php">Chemical Processing</a></li>
              <li><a href="thermal-processing.php">Thermal Processing</a></li>
              <li><a href="pollution-waste.php">Pollution &amp; Waste Control</a></li>
              <li><a href="welding-products.php">Welding &amp; Overlay</a></li>
            </ul>
          </div>
        </div>
      </li>

      <li class="ex-nav-item">
        <a class="ex-nav-link" href="tools.php">Resources <span class="ex-nav-caret">&#9662;</span></a>
        <div class="ex-mega-menu ex-mega-2">
          <div class="ex-mega-col">
            <h4>Engineering Tools</h4>
            <ul>
              <li><a href="nickel-alloy-weight-calculator.php">Alloy Weight Calculator</a></li>
              <li><a href="nickel-alloy-grades-comparison.php">Grades Comparison Matrix</a></li>
              <li><a href="pipe-schedule-calculator.php">Pipe Schedule Calculator</a></li>
              <li><a href="alloy-unit-conversion.php">Unit Conversion Tool</a></li>
              <li><a href="metal-price.php">Global Metal Benchmarks</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <h4>Media &amp; Gallery</h4>
            <ul>
              <li><a href="gallery.php">Full Product Gallery</a></li>
              <li><a href="pipe-tube.php">Pipes &amp; Tubes Photos</a></li>
              <li><a href="pipe-fitting.php">Fittings &amp; Flanges Photos</a></li>
              <li><a href="bar-rod.php">Bars &amp; Rods Photos</a></li>
              <li><a href="sheet-coil.php">Sheets &amp; Coils Photos</a></li>
            </ul>
          </div>
        </div>
      </li>

      <li class="ex-nav-item">
        <a class="ex-nav-link" href="contact-us.php">Contact</a>
      </li>
    </ul>

    <div class="ex-nav-cta-group">
      <a href="grades.php" class="ex-search-icon-btn" title="Search Alloy Grades" aria-label="Search Alloy Grades">&#128269;</a>
      <a href="index.php#quote-section" class="ex-btn-quote">Request a Quote &rarr;</a>
    </div>

    <button class="ex-mobile-toggle" id="exMobileToggle" aria-label="Toggle menu">&#9776;</button>
  </div>
</header>
