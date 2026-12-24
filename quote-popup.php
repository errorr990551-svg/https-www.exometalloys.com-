<?php
declare(strict_types=1);
if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) {
    http_response_code(404);
    exit;
}
// Pages with their own form still get the popup on click, but it never opens by itself there.
$exAutoPopup = !in_array(basename((string) $_SERVER['SCRIPT_FILENAME']), ['contact-us.php', 'Error.php', 'privacy-policy.php', 'disclaimer.php'], true);
?>
<!-- QUOTE POPUP (saves to the admin panel through submit-quote.php) -->
<dialog class="ex-popup" id="exQuotePopup" aria-labelledby="exQuoteTitle" data-auto="<?= $exAutoPopup ? '1' : '0' ?>">
  <button type="button" class="ex-popup-close" aria-label="Close">&times;</button>
  <div class="ex-popup-body">
    <h2 id="exQuoteTitle">Get a Quote</h2>
    <p class="ex-popup-intro">Tell us the grade, size and quantity you need and our team will contact you.</p>
    <form id="exQuoteForm" novalidate>
      <div class="ex-popup-row">
        <label>Full name *<input type="text" name="name" required maxlength="120" autocomplete="name"></label>
        <label>Email *<input type="email" name="email" required maxlength="190" autocomplete="email"></label>
      </div>
      <div class="ex-popup-row">
        <label>Phone / WhatsApp<input type="tel" name="phone" maxlength="40" autocomplete="tel"></label>
        <label>Alloy grade<input type="text" name="grade" maxlength="120" placeholder="e.g. Inconel 625"></label>
      </div>
      <label>Product
        <select name="product">
          <option value="">Select a product</option>
          <option>Seamless Pipe &amp; Tube</option>
          <option>Welded Pipe &amp; Tube</option>
          <option>Pipe Fittings &amp; Flanges</option>
          <option>Bars &amp; Rods</option>
          <option>Sheets, Plates &amp; Coils</option>
          <option>Wires &amp; Welding Consumables</option>
        </select>
      </label>
      <label>Size, quantity and other details *<textarea name="message" rows="3" required maxlength="5000"></textarea></label>
      <div class="ex-popup-trap" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <button type="submit" class="ex-popup-submit">Send Request</button>
      <p class="ex-popup-status" role="status"></p>
    </form>
  </div>
</dialog>
<script src="exomet/quote-popup.js?v=23c53771" defer></script>
