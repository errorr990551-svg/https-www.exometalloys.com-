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
      <a href="tel:<?= ex_h(ex_tel($exSettings['landline'])) ?>">&#9742; <?= ex_h($exSettings['landline']) ?></a>
    </div>
  </div>
</div>

<header class="ex-site-header">
  <div class="ex-container ex-nav-inner">
    <a href="/" class="ex-brand" aria-label="EXOMET ALLOYS Home">
      <img src="exomet/logo-full.webp" width="310" height="101" alt="<?= ex_h($exSettings['site_name'] ?? 'EXOMET ALLOYS') ?>" style="height:46px; width:auto; display:block;" />
    </a>

    <ul class="ex-nav-links" id="exNavLinks">
      <li class="ex-nav-item">
        <a class="ex-nav-link" href="/">Home</a>
      </li>
      <li class="ex-nav-item">
        <a class="ex-nav-link" href="/about-us">About Us</a>
      </li>

      <li class="ex-nav-item">
        <a class="ex-nav-link" href="/nickel-alloy">Products <span class="ex-nav-caret">&#9662;</span></a>
        <div class="ex-mega-menu">
          <div class="ex-mega-col">
            <div class="ex-col-title"><a href="/nickel-alloy-pipes">Pipes &amp; Tubes</a></div>
            <ul>
              <li><a href="/nickel-alloy-seamless-pipe-tube">Seamless Pipe &amp; Tube</a></li>
              <li><a href="/nickel-alloy-welded-pipe-tube">Welded Pipe &amp; Tube</a></li>
              <li><a href="/nickel-alloy-capillary-tube">Capillary Tube</a></li>
              <li><a href="/nickel-alloy-coil-tube">Coil Tube</a></li>
              <li><a href="/nickel-alloy-thick-walled-pipe">Thick-Walled Pipe</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <div class="ex-col-title"><a href="/nickel-alloy-fittings">Fittings &amp; Flanges</a></div>
            <ul>
              <li><a href="/nickel-alloy-elbow">Butt-Weld Elbow</a></li>
              <li><a href="/nickel-alloy-flange">Forged Flange</a></li>
              <li><a href="/nickel-alloy-reducer">Concentric / Eccentric Reducer</a></li>
              <li><a href="/nickel-alloy-tee">Equal / Reducing Tee</a></li>
              <li><a href="/nickel-alloy-pipe-cap">Pipe Cap</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <div class="ex-col-title"><a href="/nickel-alloy-bars">Bars &amp; Rods</a></div>
            <ul>
              <li><a href="/nickel-alloy-round-bar-rod">Round Bar &amp; Rod</a></li>
              <li><a href="/nickel-alloy-flat-bar">Flat Bar</a></li>
              <li><a href="/nickel-alloy-square-bar">Square Bar</a></li>
              <li><a href="/nickel-alloy-hexagon-bar">Hexagon Bar</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <div class="ex-col-title"><a href="/nickel-alloy-sheets">Sheets &amp; Plates</a></div>
            <ul>
              <li><a href="/nickel-alloy-sheet">Cold-Rolled Sheet</a></li>
              <li><a href="/nickel-alloy-plate">Hot-Rolled Plate</a></li>
              <li><a href="/nickel-alloy-coil">Alloy Coil</a></li>
              <li><a href="/nickel-alloy-strip">Precision Strip</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <div class="ex-col-title"><a href="/nickel-alloy-wires">Wires &amp; Welding</a></div>
            <ul>
              <li><a href="/nickel-alloy-wire">Alloy Wire</a></li>
              <li><a href="/nickel-alloy-wire-rod">Wire Rod</a></li>
              <li><a href="/nickel-alloy-filler-metal">TIG/MIG Filler Metal</a></li>
              <li><a href="/nickel-alloy-welding-electrode">Welding Electrode</a></li>
            </ul>
          </div>
          <div class="ex-mega-more">
            <strong>We also supply:</strong>
            <a href="/forgings">Forgings</a>
            <a href="/fasteners">Fasteners</a>
            <a href="/valves">Valves</a>
            <a href="/gaskets">Gaskets</a>
            <a href="/other-metals">Stainless, Duplex, Titanium &amp; Copper-Nickel</a>
            <a href="/services">Cutting &amp; Machining</a>
          </div>
        </div>
      </li>

      <li class="ex-nav-item">
        <a class="ex-nav-link" href="/grades">Alloy Grades <span class="ex-nav-caret">&#9662;</span></a>
        <div class="ex-mega-menu">
          <div class="ex-mega-col">
            <div class="ex-col-title"><a href="/monel">MONEL</a></div>
            <ul>
              <li><a href="/monel-400">Monel 400 (N04400)</a></li>
              <li><a href="/monel-k-500">Monel K-500 (N05500)</a></li>
              <li><a href="/monel-r-405">Monel R-405</a></li>
              <li><a href="/monel-401">Monel 401</a></li>
              <li><a href="/monel-404">Monel 404</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <div class="ex-col-title"><a href="/inconel">INCONEL</a></div>
            <ul>
              <li><a href="/inconel-600">Inconel 600 (N06600)</a></li>
              <li><a href="/inconel-601">Inconel 601 (N06601)</a></li>
              <li><a href="/inconel-625">Inconel 625 (N06625)</a></li>
              <li><a href="/inconel-718">Inconel 718 (N07718)</a></li>
              <li><a href="/inconel-x-750">Inconel X-750</a></li>
              <li><a href="/inconel-617">Inconel 617</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <div class="ex-col-title"><a href="/incoloy">INCOLOY</a></div>
            <ul>
              <li><a href="/incoloy-800">Incoloy 800 (N08800)</a></li>
              <li><a href="/incoloy-800h">Incoloy 800H</a></li>
              <li><a href="/incoloy-800ht">Incoloy 800HT</a></li>
              <li><a href="/incoloy-825">Incoloy 825 (N08825)</a></li>
              <li><a href="/incoloy-925">Incoloy 925</a></li>
              <li><a href="/incoloy-a-286">Alloy A-286</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <div class="ex-col-title"><a href="/hastelloy">HASTELLOY</a></div>
            <ul>
              <li><a href="/hastelloy-c-276">Hastelloy C-276 (N10276)</a></li>
              <li><a href="/hastelloy-c-22">Hastelloy C-22 (N06022)</a></li>
              <li><a href="/hastelloy-b-2">Hastelloy B-2</a></li>
              <li><a href="/hastelloy-b-3">Hastelloy B-3</a></li>
              <li><a href="/hastelloy-x">Hastelloy X</a></li>
              <li><a href="/hastelloy-c-2000">Hastelloy C-2000</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <div class="ex-col-title"><a href="/grades">SPECIALTY</a></div>
            <ul>
              <li><a href="/pure-nickel">Pure Nickel 200 / 201</a></li>
              <li><a href="/nimonic">Nimonic Series</a></li>
              <li><a href="/nitronic">Nitronic Series</a></li>
              <li><a href="/precision">Precision Alloys</a></li>
              <li><a href="/stellite">Stellite Alloys</a></li>
            </ul>
          </div>
        </div>
      </li>

      <li class="ex-nav-item">
        <a class="ex-nav-link" href="/solutions">Industries <span class="ex-nav-caret">&#9662;</span></a>
        <div class="ex-mega-menu ex-mega-3">
          <div class="ex-mega-col">
            <div class="ex-col-title">Energy &amp; Offshore</div>
            <ul>
              <li><a href="/oil-gas">Oil &amp; Gas Extraction</a></li>
              <li><a href="/petro-processing">Petrochemical Processing</a></li>
              <li><a href="/power-generation">Power Generation</a></li>
              <li><a href="/marine">Marine &amp; Subsea</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <div class="ex-col-title">High-Tech &amp; Mobility</div>
            <ul>
              <li><a href="/aerospace">Aerospace &amp; Propulsion</a></li>
              <li><a href="/automotive">Automotive Exhaust</a></li>
              <li><a href="/electric-telecom">Electronics &amp; Telecom</a></li>
              <li><a href="/electrical-resistance">Electrical Resistance</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <div class="ex-col-title">Industrial Systems</div>
            <ul>
              <li><a href="/chemical-processing">Chemical Processing</a></li>
              <li><a href="/thermal-processing">Thermal Processing</a></li>
              <li><a href="/pollution-waste">Pollution &amp; Waste Control</a></li>
              <li><a href="/welding-products">Welding &amp; Overlay</a></li>
            </ul>
          </div>
        </div>
      </li>

      <li class="ex-nav-item">
        <a class="ex-nav-link" href="/tools">Resources <span class="ex-nav-caret">&#9662;</span></a>
        <div class="ex-mega-menu ex-mega-3">
          <div class="ex-mega-col">
            <div class="ex-col-title">Engineering Tools</div>
            <ul>
              <li><a href="/nickel-alloy-weight-calculator">Alloy Weight Calculator</a></li>
              <li><a href="/nickel-alloy-grades-comparison">Grades Comparison Matrix</a></li>
              <li><a href="/pipe-schedule-calculator">Pipe Schedule Calculator</a></li>
              <li><a href="/alloy-unit-conversion">Unit Conversion Tool</a></li>
              <li><a href="/metal-price">Global Metal Benchmarks</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <div class="ex-col-title">Buying from Us</div>
            <ul>
              <li><a href="/how-to-order">How to Order</a></li>
              <li><a href="/catalogues">Brochure &amp; Catalogues</a></li>
              <li><a href="/services">Cutting &amp; Machining</a></li>
              <li><a href="/contact-us">Contact</a></li>
            </ul>
          </div>
          <div class="ex-mega-col">
            <div class="ex-col-title">Media &amp; Gallery</div>
            <ul>
              <li><a href="/gallery">Full Product Gallery</a></li>
              <li><a href="/gallery-pipes">Pipes &amp; Tubes Photos</a></li>
              <li><a href="/gallery-fittings">Fittings &amp; Flanges Photos</a></li>
              <li><a href="/gallery-bars">Bars &amp; Rods Photos</a></li>
              <li><a href="/gallery-sheets">Sheets &amp; Coils Photos</a></li>
            </ul>
          </div>
        </div>
      </li>

      <li class="ex-nav-item">
        <a class="ex-nav-link" href="/contact-us">Contact</a>
      </li>
    </ul>

    <div class="ex-nav-cta-group">
      <a href="/grades" class="ex-search-icon-btn" title="Search Alloy Grades" aria-label="Search Alloy Grades">&#128269;</a>
      <a href="/contact-us" class="ex-btn-quote">Request a Quote &rarr;</a>
    </div>

    <button class="ex-mobile-toggle" id="exMobileToggle" aria-label="Toggle menu">&#9776;</button>
  </div>
</header>
