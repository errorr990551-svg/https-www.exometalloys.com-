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
  <title>Legal &amp; Trademark Disclaimer — <?= ex_h($exSettings['site_name'] ?? 'EXOMET ALLOYS') ?></title>
        <link rel="canonical" href="https://www.exometalloys.com/disclaimer.php">
  <meta name="description" content="Intellectual property, trademark ownership, and technical data disclaimer for EXOMET ALLOYS." />
  <link rel="shortcut icon" href="exomet/favicon.ico" />
  <link rel="stylesheet" href="exomet/shared-layout.css?v=26dcc36c" />
  <link rel="stylesheet" href="exomet/home-modern.css?v=01fc71ee" />
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>

  <section class="section section-dark" style="padding: 56px 0;">
    <div class="container">
      <span class="eyebrow">Legal &amp; Compliance</span>
      <h1 style="color:#fff; font-size:clamp(1.8rem, 3.4vw, 2.8rem);">Intellectual Property &amp; Trademark Disclaimer</h1>
    </div>
  </section>

  <section class="section">
    <div class="container" style="max-width:880px;">
      <div class="panel-box" style="margin-bottom:24px;">
        <h3>1. Independent Manufacturer &amp; Supplier Status</h3>
        <p style="color:#334155; margin-bottom:0;">
          <strong>EXOMET ALLOYS</strong> is an independent manufacturer, stockist, and global exporter of nickel-based, copper-nickel, and specialty alloy mill products. EXOMET ALLOYS is not affiliated with, endorsed by, or an authorized distributor of Special Metals Corporation, Haynes International, Inc., Kennametal Inc., or any other third-party trademark holder unless explicitly stated in writing.
        </p>
      </div>

      <div class="panel-box" style="margin-bottom:24px;">
        <h3>2. Third-Party Registered Trademarks</h3>
        <p style="color:#334155; margin-bottom:12px;">
          All alloy trade names referenced on this website are used strictly for descriptive, technical, and industry-standard material identification alongside their corresponding UNS, W.Nr., ASTM, and ASME designations:
        </p>
        <ul style="padding-left:20px; color:#334155; display:flex; flex-direction:column; gap:8px;">
          <li><strong>MONEL&reg;</strong>, <strong>INCONEL&reg;</strong>, <strong>INCOLOY&reg;</strong>, and <strong>NIMONIC&reg;</strong> are registered trademarks of Special Metals Corporation.</li>
          <li><strong>HASTELLOY&reg;</strong> is a registered trademark of Haynes International, Inc.</li>
          <li><strong>STELLITE&reg;</strong> is a registered trademark of Kennametal Inc.</li>
          <li><strong>NITRONIC&reg;</strong> is a registered trademark of Cleveland-Cliffs / AK Steel Corporation.</li>
        </ul>
      </div>

      <div class="panel-box" style="margin-bottom:24px;">
        <h3>3. Technical Data Accuracy</h3>
        <p style="color:#334155; margin-bottom:0;">
          Chemical compositions, mechanical properties, and dimensional standards listed on this website are provided for general engineering reference based on published ASTM, ASME, DIN, and SAE AMS specifications. Final certified values are governed exclusively by the official EN 10204 / 3.1 Mill Test Certificate issued for each shipment.
        </p>
      </div>

      <div class="panel-box">
        <h3>4. Intellectual Property / DMCA Contact</h3>
        <p style="color:#334155; margin-bottom:0;">
          EXOMET ALLOYS respects the intellectual property rights of all third parties. If you believe any content, text, or media on this website requires attribution, modification, or removal, please contact us immediately at <a href="mailto:<?= ex_h($exSettings['email'] ?? 'info@exometalloys.com') ?>" style="color:#1D4ED8; font-weight:600;"><?= ex_h($exSettings['email'] ?? 'info@exometalloys.com') ?></a> and we will respond promptly.
        </p>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
