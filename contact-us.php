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
  <title>Contact Us — <?= ex_h($exSettings['site_name'] ?? 'EXOMET ALLOYS') ?></title>
        <link rel="canonical" href="https://www.exometalloys.com/contact-us">
  <meta name="description" content="Call, WhatsApp or email EXOMET ALLOYS in Mumbai, India for a nickel alloy quote. Office and works addresses, phone numbers and working hours." />
  <link rel="shortcut icon" href="exomet/favicon.ico" />
  <link rel="stylesheet" href="exomet/shared-layout.css?v=43a852e5" />
  <link rel="stylesheet" href="exomet/home-modern.css?v=7d8250f2" />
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
          <a href="https://wa.me/917666666522" target="_blank" rel="noopener" class="tool-row"><span>WhatsApp</span><span><?= ex_h($exSettings['phone']) ?></span></a>
          <?php if ($exSettings['phone2'] !== ''): ?><a href="tel:<?= ex_h(ex_tel($exSettings['phone2'])) ?>" class="tool-row"><span>Mobile</span><span><?= ex_h($exSettings['phone2']) ?></span></a><?php endif; ?>

          <a href="tel:<?= ex_h(ex_tel($exSettings['landline'])) ?>" class="tool-row"><span>Landline</span><span><?= ex_h($exSettings['landline']) ?></span></a>
          <a href="mailto:<?= ex_h($exSettings['email']) ?>" class="tool-row"><span>Email</span><span><?= ex_h($exSettings['email']) ?></span></a>
          <?php if ($exSettings['email2'] !== ''): ?><a href="mailto:<?= ex_h($exSettings['email2']) ?>" class="tool-row"><span>Email 2</span><span><?= ex_h($exSettings['email2']) ?></span></a><?php endif; ?>

          <div class="tool-row"><span>Hours</span><span><?= ex_h($exSettings['hours']) ?></span></div>
        </div>
        <h3 class="contact-place">Office</h3>
        <address><?= ex_h($exSettings['address']) ?></address>
        <h3 class="contact-place">Works &amp; Warehouse</h3>
        <address><?= ex_h($exSettings['works_address']) ?></address>
      </div>

      <form class="quote-form" id="contactQuoteForm">
        <h2>Send an Inquiry</h2>
        <div class="form-row">
          <div class="form-group">
            <label for="cName">Full Name *</label>
            <input type="text" id="cName" name="name" required placeholder="Your full name" />
          </div>
          <div class="form-group">
            <label for="cEmail">Business Email *</label>
            <input type="email" id="cEmail" name="email" required placeholder="you@company.com" />
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="cPhone">Phone / WhatsApp</label>
            <input type="text" id="cPhone" name="phone" placeholder="+91 / International" />
          </div>
          <div class="form-group">
            <label for="cGrade">Alloy Grade</label>
            <input type="text" id="cGrade" name="grade" placeholder="e.g. Monel 400, Inconel 625" />
          </div>
        </div>
        <div class="form-group">
          <label for="cProduct">Product</label>
          <select id="cProduct" name="product">
            <option value="">Select a product</option>
            <option>Seamless Pipe &amp; Tube</option>
            <option>Welded Pipe &amp; Tube</option>
            <option>Thick-Walled Pipe</option>
            <option>Capillary &amp; Coil Tube</option>
            <option>Pipe Fittings &amp; Flanges</option>
            <option>Bars &amp; Rods</option>
            <option>Sheets, Plates &amp; Coils</option>
            <option>Wires &amp; Welding Consumables</option>
            <option>Forgings</option>
            <option>Fasteners, Valves &amp; Gaskets</option>
            <option>Cutting or Machining</option>
          </select>
        </div>
        <div class="form-group">
          <label for="cMsg">Size, quantity and delivery country *</label>
          <textarea id="cMsg" name="message" rows="4" required placeholder="Include dimensions, ASTM standard, quantity, and delivery port..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary" id="cSubmitBtn" style="width:100%;">Submit Inquiry</button>
        <div class="form-status" id="cStatus"></div>
      </form>
    </div>
  </section>

  </main>
  <?php include __DIR__ . '/footer.php'; ?>

  <script>
    const f = document.getElementById('contactQuoteForm');
    const st = document.getElementById('cStatus');
    const btn = document.getElementById('cSubmitBtn');
    if (f) {
      f.addEventListener('submit', async (e) => {
        e.preventDefault();
        btn.disabled = true;
        btn.textContent = 'Sending...';
        try {
          const res = await fetch('/submit-quote.php', { method: 'POST', body: new FormData(f) });
          const data = await res.json();
          st.style.display = 'block';
          st.style.color = data.ok ? '#059669' : '#DC2626';
          st.textContent = data.ok ? data.message : (data.error || 'Error submitting form.');
          if (data.ok) f.reset();
        } catch (err) {
          st.style.display = 'block';
          st.style.color = '#DC2626';
          st.textContent = 'Network error. Please email info@exometalloys.com.';
        } finally {
          btn.disabled = false;
          btn.textContent = 'Submit Inquiry';
        }
      });
    }
  </script>
</body>
</html>
