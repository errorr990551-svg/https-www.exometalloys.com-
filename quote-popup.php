<?php
declare(strict_types=1);
if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) {
    http_response_code(404);
    exit;
}
?>
<!-- QUOTE POPUP (saves to the admin panel through submit-quote.php) -->
<link rel="stylesheet" href="exomet/quote-popup.css?v=a0a8bfc4">
<button type="button" class="exq-open js-open-quote">Get a Quote</button>
<dialog class="exq" id="exQuotePopup" aria-labelledby="exQuoteTitle">
  <button type="button" class="exq-close" aria-label="Close">&times;</button>
  <div class="exq-scroll">
    <div class="exq-side">
      <span class="exq-logo"><img src="exomet/logo-full.webp" width="310" height="101" alt="EXOMET ALLOYS" loading="lazy"></span>
      <h2 id="exQuoteTitle" tabindex="-1">Get a Quote</h2>
      <p>Tell us what you need and our team will contact you with a price.</p>
      <div class="exq-tips">
        <strong>To quote faster, please include:</strong>
        <ul>
          <li>Alloy grade</li>
          <li>Size and thickness</li>
          <li>Quantity</li>
          <li>Delivery country</li>
        </ul>
      </div>
      <p class="exq-call">Prefer to call? <a href="tel:<?= ex_h(ex_tel($exSettings['landline'])) ?>"><?= ex_h($exSettings['landline']) ?></a></p>
    </div>
    <div class="exq-main">
      <form id="exQuoteForm" novalidate>
        <div class="exq-row">
          <label>Full name *<input type="text" name="name" required maxlength="120" autocomplete="name"></label>
          <label>Email *<input type="email" name="email" required maxlength="190" autocomplete="email"></label>
        </div>
        <div class="exq-row">
          <label>Phone / WhatsApp<input type="tel" name="phone" maxlength="40" autocomplete="tel" placeholder="With country code"></label>
          <label>Alloy grade<input type="text" name="grade" maxlength="120" placeholder="e.g. Inconel 625"></label>
        </div>
        <label>Product
          <select name="product">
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
        </label>
        <label>Size, quantity and delivery country *<textarea name="message" rows="3" required maxlength="5000"></textarea></label>
        <div class="exq-trap" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <p class="exq-error" role="alert"></p>
        <button type="submit" class="exq-submit">Send Request</button>
        <a class="exq-wa" href="https://wa.me/917666666522" target="_blank" rel="noopener">Send on WhatsApp instead</a>
        <p class="exq-privacy">See our <a href="/privacy-policy">Privacy Policy</a>.</p>
      </form>
      <div class="exq-done" hidden>
        <span class="exq-tick" aria-hidden="true">&#10003;</span>
        <h3 tabindex="-1">Request sent</h3>
        <p></p>
        <button type="button" class="exq-submit exq-ok">Close</button>
      </div>
    </div>
  </div>
</dialog>
<script src="exomet/quote-popup.js?v=5f0f15a5" defer></script>
