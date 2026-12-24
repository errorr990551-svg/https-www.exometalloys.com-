<?php
declare(strict_types=1);
if (!isset($exSettings)) {
    require_once __DIR__ . '/includes/db.php';
    $exSettings = ExometDB::getSettings();
}
?>
<!-- EXOMET ALLOYS EXECUTIVE FOOTER (EXACT MOCKUP LAYOUT, NO SOCIAL MEDIA ICONS) -->
<footer class="ex-site-footer">
  <div class="ex-container">
    <div class="ex-footer-grid">
      <div class="ex-footer-brand">
        <div style="display:inline-flex; align-items:center; background:#FFFFFF; padding:8px 14px; border-radius:10px;">
          <img src="exomet/logo-full.webp" width="310" height="101" alt="<?= ex_h($exSettings['site_name'] ?? 'EXOMET ALLOYS') ?>" style="height:36px; width:auto; display:block;" />
        </div>
        <p><?= ex_h($exSettings['footer_about'] ?? 'A global supplier of high-performance nickel, stainless, and specialty alloys for critical industrial applications.') ?></p>
      </div>

      <div class="ex-footer-col">
        <div class="ex-col-title">Quick Links</div>
        <ul>
          <li><a href="/">&rsaquo; Home</a></li>
          <li><a href="/about-us">&rsaquo; About Us</a></li>
          <li><a href="/nickel-alloy">&rsaquo; Products</a></li>
          <li><a href="/grades">&rsaquo; Alloy Grades</a></li>
          <li><a href="/solutions">&rsaquo; Industries</a></li>
          <li><a href="/tools">&rsaquo; Resources</a></li>
          <li><a href="/contact-us">&rsaquo; Contact</a></li>
        </ul>
      </div>

      <div class="ex-footer-col">
        <div class="ex-col-title">Our Products</div>
        <ul>
          <li><a href="/nickel-alloy-pipes">&rsaquo; Pipes &amp; Tubes</a></li>
          <li><a href="/nickel-alloy-fittings">&rsaquo; Fittings</a></li>
          <li><a href="/nickel-alloy-bars">&rsaquo; Bars &amp; Rods</a></li>
          <li><a href="/nickel-alloy-sheets">&rsaquo; Sheets &amp; Plates</a></li>
          <li><a href="/nickel-alloy-wires">&rsaquo; Wires &amp; Coils</a></li>
          <li><a href="/nickel-alloy-flange">&rsaquo; Flanges</a></li>
          <li><a href="/gallery">&rsaquo; Product Gallery</a></li>
        </ul>
      </div>

      <div class="ex-footer-col">
        <div class="ex-col-title">Industries</div>
        <ul>
          <li><a href="/oil-gas">&rsaquo; Oil &amp; Gas</a></li>
          <li><a href="/petro-processing">&rsaquo; Petrochemical</a></li>
          <li><a href="/power-generation">&rsaquo; Power &amp; Energy</a></li>
          <li><a href="/chemical-processing">&rsaquo; Chemical Processing</a></li>
          <li><a href="/marine">&rsaquo; Marine &amp; Shipbuilding</a></li>
          <li><a href="/aerospace">&rsaquo; Aerospace &amp; Defence</a></li>
        </ul>
      </div>

      <div class="ex-footer-col">
        <div class="ex-col-title">Contact Us</div>
        <ul style="gap:10px;">
          <li style="font-size:13px; color:#CBD5E1;">&#128205; Mumbai, Maharashtra, India</li>
          <li><a href="https://wa.me/917666666522" target="_blank" rel="noopener">&#128241; <?= ex_h($exSettings['phone'] ?? '+91 7666666522') ?> (WhatsApp)</a></li>
          <li><a href="tel:02266394468">&#9742; 022 66394468</a></li>
          <li><a href="mailto:<?= ex_h($exSettings['email'] ?? 'info@exometalloys.com') ?>">&#9993; <?= ex_h($exSettings['email'] ?? 'info@exometalloys.com') ?></a></li>
          <li><a href="/">&#127760; www.exometalloys.com</a></li>
        </ul>
      </div>

      <div class="ex-footer-col">
        <div class="ex-col-title">Global Supply Network</div>
        <svg viewBox="0 0 240 120" width="100%" style="max-width:230px; opacity:0.9;" aria-label="Global Export Network Map">
          <g fill="#334155">
            <!-- Americas -->
            <circle cx="38" cy="36" r="2.2"/><circle cx="45" cy="34" r="2.2"/><circle cx="52" cy="38" r="2.2"/><circle cx="42" cy="44" r="2.2"/><circle cx="50" cy="46" r="2.2"/><circle cx="58" cy="44" r="2.2"/><circle cx="54" cy="54" r="2.2"/>
            <circle cx="66" cy="68" r="2.2"/><circle cx="72" cy="74" r="2.2"/><circle cx="70" cy="84" r="2.2"/><circle cx="65" cy="92" r="2.2"/>
            <!-- Europe & Africa -->
            <circle cx="112" cy="34" r="2.2"/><circle cx="120" cy="32" r="2.2"/><circle cx="128" cy="34" r="2.2"/><circle cx="116" cy="42" r="2.2"/><circle cx="124" cy="42" r="2.2"/>
            <circle cx="114" cy="56" r="2.2"/><circle cx="122" cy="58" r="2.2"/><circle cx="130" cy="60" r="2.2"/><circle cx="120" cy="68" r="2.2"/><circle cx="126" cy="76" r="2.2"/><circle cx="122" cy="84" r="2.2"/>
            <!-- Middle East & Asia -->
            <circle cx="144" cy="46" r="2.2"/><circle cx="154" cy="42" r="2.2"/><circle cx="164" cy="38" r="2.2"/><circle cx="174" cy="40" r="2.2"/><circle cx="184" cy="44" r="2.2"/>
            <circle cx="152" cy="54" r="2.2"/><circle cx="162" cy="56" r="2.2"/><circle cx="172" cy="54" r="2.2"/><circle cx="182" cy="58" r="2.2"/><circle cx="192" cy="52" r="2.2"/>
            <circle cx="164" cy="66" r="2.2"/><circle cx="178" cy="68" r="2.2"/>
            <!-- Australia -->
            <circle cx="194" cy="84" r="2.2"/><circle cx="204" cy="86" r="2.2"/><circle cx="198" cy="94" r="2.2"/><circle cx="208" cy="92" r="2.2"/>
          </g>
          <!-- Glowing Orange Export Hubs -->
          <circle cx="52" cy="44" r="4.5" fill="#F59E0B" opacity="0.35"/><circle cx="52" cy="44" r="2.5" fill="#F59E0B"/>
          <circle cx="122" cy="38" r="4.5" fill="#F59E0B" opacity="0.35"/><circle cx="122" cy="38" r="2.5" fill="#F59E0B"/>
          <circle cx="162" cy="56" r="6" fill="#F59E0B" opacity="0.4"/><circle cx="162" cy="56" r="3" fill="#F59E0B"/>
          <circle cx="200" cy="88" r="4.5" fill="#F59E0B" opacity="0.35"/><circle cx="200" cy="88" r="2.5" fill="#F59E0B"/>
        </svg>
      </div>
    </div>

    <div class="ex-footer-bottom">
      <span><?= ex_h($exSettings['footer_copy'] ?? '© 2026 Exomet Alloys. All Rights Reserved.') ?></span>
      <div>
        <a href="/privacy-policy" style="margin-right:18px;">Privacy Policy</a>
        <a href="/disclaimer" style="margin-right:18px;">Legal &amp; Trademark Disclaimer</a>
        <a href="/contact-us">Contact</a>
      </div>
    </div>
    <p style="margin-top:12px; font-size:11.5px; color:#94A3B8; line-height:1.5;">
      Trademark Notice: EXOMET ALLOYS is an independent supplier. Monel&reg;, Inconel&reg;, Incoloy&reg; &amp; Nimonic&reg; are registered trademarks of Special Metals Corp.; Hastelloy&reg; is a registered trademark of Haynes International, Inc.; Stellite&reg; is a registered trademark of Kennametal Inc. Trade names are used solely for standard alloy identification.
    </p>
  </div>
</footer>

<?php include __DIR__ . '/quote-popup.php'; ?>

<!-- FLOATING WHATSAPP BUTTON (REPLACES LEGACY #float-form) -->
<style>
  #float-form, #floatbutton { display: none !important; }
  .click-event { cursor: pointer; }
  .ex-wa-float {
    position: fixed;
    right: 24px;
    bottom: 24px;
    z-index: 9999;
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: #25D366;
    color: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.45);
    text-decoration: none;
    transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
  }
  .ex-wa-float:hover {
    background: #1EBE5D;
    transform: translateY(-2px) scale(1.06);
    box-shadow: 0 10px 26px rgba(37, 211, 102, 0.55);
  }
  .ex-wa-float svg {
    width: 32px;
    height: 32px;
    fill: #FFFFFF;
    display: block;
  }
  @media (max-width: 600px) {
    .ex-wa-float {
      right: 16px;
      bottom: 16px;
      width: 52px;
      height: 52px;
    }
    .ex-wa-float svg {
      width: 28px;
      height: 28px;
    }
  }
</style>
<a
  href="https://wa.me/917666666522?text=Hello%20EXOMET%20ALLOYS%2C%20I%20would%20like%20to%20request%20a%20quote."
  class="ex-wa-float"
  target="_blank"
  rel="noopener noreferrer"
  aria-label="Chat on WhatsApp"
  title="Chat on WhatsApp (+91 7666666522)"
>
  <svg viewBox="0 0 32 32" aria-hidden="true">
    <path d="M16.004 3C8.832 3 3 8.832 3 16.004c0 2.293.6 4.53 1.74 6.501L3 29l6.678-1.714a12.94 12.94 0 0 0 6.326 1.644h.006C23.175 28.93 29 23.098 29 15.926 29 12.465 27.652 9.21 25.206 6.762 22.76 4.315 19.505 3 16.004 3zm7.584 18.49c-.322.906-1.872 1.734-2.596 1.842-.666.1-1.508.142-2.435-.153-.56-.178-1.278-.416-2.198-.814-3.868-1.67-6.394-5.57-6.587-5.828-.193-.258-1.573-2.094-1.573-3.995 0-1.9.995-2.835 1.348-3.222.354-.387.772-.484 1.03-.484.258 0 .515.002.74.013.237.012.556-.09.87.665.322.774 1.094 2.675 1.19 2.869.097.193.161.419.032.677-.129.258-.193.419-.386.645-.193.226-.406.504-.58.677-.193.193-.394.403-.17.79.226.387 1.003 1.655 2.154 2.681 1.48 1.32 2.728 1.729 3.115 1.922.387.193.612.161.838-.097.226-.258.967-1.128 1.225-1.515.258-.387.515-.322.87-.193.354.129 2.256 1.064 2.642 1.257.387.193.645.29.74.451.097.161.097.935-.225 1.841z"/>
  </svg>
</a>

<script>
(function(){
  var btn = document.getElementById('exMobileToggle');
  var nav = document.getElementById('exNavLinks');
  if (btn && nav) {
    btn.addEventListener('click', function(){ nav.classList.toggle('open'); });
  }
  // Connect all "Contact Now" / "Request Technical Quote" (.click-event) buttons across all pages to the contact page
  document.addEventListener('click', function(e){
    var el = e.target && e.target.closest ? e.target.closest('.click-event') : null;
    if (el && el.id !== 'floatbutton') {
      e.preventDefault();
      window.location.href = '/contact-us';
    }
  });
})();
</script>
