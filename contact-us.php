<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/form.php';
$exSettings = ExometDB::getSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us — <?= ex_h($exSettings['site_name'] ?? 'EXOMET ALLOYS') ?></title>
        <link rel="canonical" href="https://www.exometalloys.com/contact-us">
  <meta name="description" content="Request a nickel alloy quote from EXOMET ALLOYS in Mumbai, India. Send your requirement and get a reply within 24 hours. Office and works addresses and working hours." />
  <link rel="shortcut icon" href="exomet/favicon.ico" />
  <link rel="stylesheet" href="exomet/shared-layout.css?v=302a8eb2" />
  <link rel="stylesheet" href="exomet/home-modern.css?v=45eb6e35" />
  <link rel="stylesheet" href="exomet/quote-popup.css?v=4a7e6f2e" />
        <script type="application/ld+json">{"@context": "https://schema.org", "@graph": [{"@type": "ContactPage", "@id": "https://www.exometalloys.com/contact-us", "url": "https://www.exometalloys.com/contact-us", "name": "Contact Us", "inLanguage": "en", "isPartOf": {"@id": "https://www.exometalloys.com/#website"}, "publisher": {"@id": "https://www.exometalloys.com/#organization"}, "breadcrumb": {"@id": "https://www.exometalloys.com/contact-us#breadcrumb"}}, {"@type": "BreadcrumbList", "@id": "https://www.exometalloys.com/contact-us#breadcrumb", "itemListElement": [{"@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.exometalloys.com/"}, {"@type": "ListItem", "position": 2, "name": "Contact Us", "item": "https://www.exometalloys.com/contact-us"}]}, {"@type": "WebSite", "@id": "https://www.exometalloys.com/#website", "name": "EXOMET ALLOYS", "url": "https://www.exometalloys.com/", "publisher": {"@id": "https://www.exometalloys.com/#organization"}}, {"@type": "Organization", "@id": "https://www.exometalloys.com/#organization", "name": "EXOMET ALLOYS", "url": "https://www.exometalloys.com/"}]}</script>
    </head>
<body>
  <?php include __DIR__ . '/header.php'; ?>
  <main>

  <section class="section section-dark" style="padding: 64px 0;">
    <div class="container">
      <span class="eyebrow">Mumbai, India</span>
      <h1 style="color:#fff; font-size:clamp(2rem, 3.8vw, 3rem); margin-bottom:14px;">Contact EXOMET ALLOYS</h1>
      <p style="color:#CBD5E1; max-width:680px;">Send us the alloy, size and quantity you need, or ask us which alloy fits the job. We reply within 24 hours.</p>
    </div>
  </section>

  <section class="section section-mist">
    <div class="container quote-grid" style="align-items:start;">
      <div class="panel-box">
        <h2>Contact Details</h2>
        <p class="contact-who"><?= ex_h($exSettings['contact_person']) ?> answers inquiries, within 24 hours.</p>
        <div class="tool-list">
          <a href="/contact-us" class="tool-row" data-contact="whatsapp"><span>WhatsApp</span><span class="ct-value" data-text="{}">Show number</span></a>
          <a href="/contact-us" class="tool-row" data-contact="phone2" data-extra hidden><span>Mobile</span><span class="ct-value" data-text="{}">Show number</span></a>
          <a href="/contact-us" class="tool-row" data-contact="landline"><span>Phone</span><span class="ct-value" data-text="{}">Show number</span></a>
          <a href="/contact-us" class="tool-row" data-contact="email"><span>Email</span><span class="ct-value" data-text="{}">Show email</span></a>
          <a href="/contact-us" class="tool-row" data-contact="email2" data-extra hidden><span>Email 2</span><span class="ct-value" data-text="{}">Show email</span></a>
          <div class="tool-row"><span>Hours</span><span><?= ex_h($exSettings['hours']) ?></span></div>
        </div>
        <h3 class="contact-place">Office</h3>
        <address><?= ex_h($exSettings['address']) ?></address>
        <h3 class="contact-place">Works &amp; Warehouse</h3>
        <address><?= ex_h($exSettings['works_address']) ?></address>
      </div>

      <div class="quote-form">
        <h2>Send an Inquiry</h2>
<?php ex_quote_form(); ?>
      </div>
    </div>
  </section>

  </main>
  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
