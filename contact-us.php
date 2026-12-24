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
        <link rel="canonical" href="https://www.exometalloys.com/contact-us.php">
  <meta name="description" content="Contact EXOMET ALLOYS in Mumbai, India for nickel superalloy quotes, technical data sheets, and global export inquiries." />
  <link rel="shortcut icon" href="exomet/favicon.ico" />
  <link rel="stylesheet" href="exomet/shared-layout.css?v=26dcc36c" />
  <link rel="stylesheet" href="exomet/home-modern.css?v=01fc71ee" />
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>

  <section class="section section-dark" style="padding: 64px 0;">
    <div class="container">
      <span class="eyebrow">Global Sales Desk</span>
      <h1 style="color:#fff; font-size:clamp(2rem, 3.8vw, 3rem); margin-bottom:14px;">Contact EXOMET ALLOYS</h1>
      <p style="color:#CBD5E1; max-width:680px;">Request mill pricing, stock availability, or technical alloy recommendations. Our engineering sales team responds within 24 business hours.</p>
    </div>
  </section>

  <section class="section section-mist">
    <div class="container quote-grid" style="align-items:start;">
      <div class="panel-box">
        <h3>Direct Contact Information</h3>
        <p>Reach our export metallurgy desk directly for urgent project BOQs or custom machining specs.</p>
        <div class="tool-list">
          <div class="tool-row"><span>Company</span><span><?= ex_h($exSettings['site_name'] ?? 'EXOMET ALLOYS') ?></span></div>
          <div class="tool-row"><span>Location</span><span><?= ex_h($exSettings['location'] ?? 'Mumbai, India') ?></span></div>
          <a href="mailto:<?= ex_h($exSettings['email'] ?? 'info@exometalloys.com') ?>" class="tool-row"><span>Sales Email</span><span><?= ex_h($exSettings['email'] ?? 'info@exometalloys.com') ?></span></a>
          <a href="https://wa.me/917666666522" target="_blank" rel="noopener" class="tool-row"><span>WhatsApp / Mobile</span><span><?= ex_h($exSettings['phone'] ?? '+91 7666666522') ?></span></a>
          <a href="tel:02266394468" class="tool-row"><span>Telephone</span><span>022 66394468</span></a>
        </div>
      </div>

      <form class="quote-form" id="contactQuoteForm">
        <h3>Send an Inquiry</h3>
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
          <label for="cProduct">Product Form</label>
          <select id="cProduct" name="product">
            <option value="Seamless Pipe & Tube">Seamless Pipe &amp; Tube</option>
            <option value="Welded Pipe & Tube">Welded Pipe &amp; Tube</option>
            <option value="Pipe Fittings & Flanges">Pipe Fittings &amp; Flanges</option>
            <option value="Bars & Rods">Bars &amp; Rods</option>
            <option value="Sheets, Plates & Coils">Sheets, Plates &amp; Coils</option>
            <option value="Wires & Welding Consumables">Wires &amp; Welding Consumables</option>
          </select>
        </div>
        <div class="form-group">
          <label for="cMsg">Project Specifications &amp; Quantity *</label>
          <textarea id="cMsg" name="message" rows="4" required placeholder="Include dimensions, ASTM standard, quantity, and delivery port..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary" id="cSubmitBtn" style="width:100%;">Submit Inquiry</button>
        <div class="form-status" id="cStatus"></div>
      </form>
    </div>
  </section>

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
          const res = await fetch('submit-quote.php', { method: 'POST', body: new FormData(f) });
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
