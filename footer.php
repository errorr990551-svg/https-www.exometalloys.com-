<?php
declare(strict_types=1);
if (!isset($exSettings)) {
    require_once __DIR__ . '/includes/db.php';
    $exSettings = ExometDB::getSettings();
}
// Questions and answers for this page, when includes/faqs has a file with the same name
$exFaqFile = __DIR__ . '/includes/faqs/' . basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''), '.php') . '.php';
if (http_response_code() !== 404 && is_file($exFaqFile)) {
    require_once __DIR__ . '/includes/page.php';
    ex_faq_section(require $exFaqFile);
}
?>
<!-- EXOMET ALLOYS EXECUTIVE FOOTER (EXACT MOCKUP LAYOUT, NO SOCIAL MEDIA ICONS) -->
<footer class="ex-site-footer">
  <div class="ex-container">
    <ul class="ex-facts">
      <li><strong>Since 1992</strong> in nickel alloys</li>
      <li><strong>Own forging works</strong> at Vasai</li>
      <li><strong>Orders from 1 kg</strong> up to bulk</li>
      <li><strong>EN 10204 3.1</strong> test certificate</li>
      <li><strong>Replacement</strong> if material fails inspection</li>
    </ul>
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
          <li><a href="/how-to-order">&rsaquo; How to Order</a></li>
          <li><a href="/services">&rsaquo; Cutting &amp; Machining</a></li>
          <li><a href="/catalogues">&rsaquo; Catalogues</a></li>
          <li><a href="/gallery">&rsaquo; Gallery</a></li>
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
          <li><a href="/forgings">&rsaquo; Forgings</a></li>
          <li><a href="/fasteners">&rsaquo; Fasteners</a></li>
          <li><a href="/valves">&rsaquo; Valves</a></li>
          <li><a href="/gaskets">&rsaquo; Gaskets</a></li>
          <li><a href="/other-metals">&rsaquo; Other Metals</a></li>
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
          <li><a href="/contact-us" data-contact="whatsapp">&#128241; <span data-text="{} (WhatsApp)">Chat on WhatsApp</span></a></li>
          <li data-extra hidden><a href="/contact-us" data-contact="phone2">&#128241; <span data-text="{}">Mobile number</span></a></li>
          <li><a href="/contact-us" data-contact="landline">&#9742; <span data-text="{}">Show phone number</span></a></li>
          <li><a href="/contact-us" data-contact="email">&#9993; <span data-text="{}">Show email</span></a></li>
          <li data-extra hidden><a href="/contact-us" data-contact="email2">&#9993; <span data-text="{}">Second email</span></a></li>
          <li class="ex-hours">&#128339; <?= ex_h($exSettings['hours']) ?></li>
        </ul>
      </div>

      <div class="ex-footer-col ex-footer-places">
        <div class="ex-col-title">Office</div>
        <p><?= ex_h($exSettings['address']) ?></p>
        <div class="ex-col-title">Works &amp; Warehouse</div>
        <p><?= ex_h($exSettings['works_address']) ?></p>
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

<!-- QUOTE AND WHATSAPP BUTTONS THAT STAY ON SCREEN -->
<div class="ex-bar" role="region" aria-label="Quick contact">
  <button type="button" class="exq-open js-open-quote">Get a Quote</button>
  <a href="/contact-us" class="ex-wa-float" data-contact="whatsapp" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
    <svg viewBox="0 0 32 32" aria-hidden="true">
      <path d="M16.004 3C8.832 3 3 8.832 3 16.004c0 2.293.6 4.53 1.74 6.501L3 29l6.678-1.714a12.94 12.94 0 0 0 6.326 1.644h.006C23.175 28.93 29 23.098 29 15.926 29 12.465 27.652 9.21 25.206 6.762 22.76 4.315 19.505 3 16.004 3zm7.584 18.49c-.322.906-1.872 1.734-2.596 1.842-.666.1-1.508.142-2.435-.153-.56-.178-1.278-.416-2.198-.814-3.868-1.67-6.394-5.57-6.587-5.828-.193-.258-1.573-2.094-1.573-3.995 0-1.9.995-2.835 1.348-3.222.354-.387.772-.484 1.03-.484.258 0 .515.002.74.013.237.012.556-.09.87.665.322.774 1.094 2.675 1.19 2.869.097.193.161.419.032.677-.129.258-.193.419-.386.645-.193.226-.406.504-.58.677-.193.193-.394.403-.17.79.226.387 1.003 1.655 2.154 2.681 1.48 1.32 2.728 1.729 3.115 1.922.387.193.612.161.838-.097.226-.258.967-1.128 1.225-1.515.258-.387.515-.322.87-.193.354.129 2.256 1.064 2.642 1.257.387.193.645.29.74.451.097.161.097.935-.225 1.841z"/>
    </svg>
    <span>WhatsApp</span>
  </a>
</div>

<!-- Fetch the next page while the visitor is still about to tap its link -->
<script type="speculationrules">{"prefetch":[{"where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":"/admin*"}},{"not":{"href_matches":"/*.pdf"}},{"not":{"href_matches":"/submit-quote*"}}]},"eagerness":"moderate"}]}</script>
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
    if (el) {
      e.preventDefault();
      window.location.href = '/contact-us';
    }
  });
})();
</script>
