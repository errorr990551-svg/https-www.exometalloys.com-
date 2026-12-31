<?php
declare(strict_types=1);
if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/includes/form.php';
?>
<!-- QUOTE POPUP (saves to the admin panel through submit-quote.php) -->
<link rel="stylesheet" href="exomet/quote-popup.css?v=4a7e6f2e">
<dialog class="exq" id="exQuotePopup" aria-labelledby="exQuoteTitle">
  <button type="button" class="exq-close" aria-label="Close">&times;</button>
  <div class="exq-scroll">
    <div class="exq-side">
      <span class="exq-logo"><img src="exomet/logo-full.webp" width="310" height="101" alt="EXOMET ALLOYS" loading="lazy"></span>
      <h2 id="exQuoteTitle" tabindex="-1">Get a Quote</h2>
      <p id="exQuoteLead">Tell us what you need and our team will contact you with a price.</p>
      <div class="exq-tips">
        <strong>To quote faster, please include:</strong>
        <ul>
          <li>Alloy grade</li>
          <li>Size and thickness</li>
          <li>Quantity</li>
          <li>Delivery country</li>
        </ul>
      </div>
    </div>
    <div class="exq-main">
<?php ex_quote_form(); ?>
    </div>
  </div>
</dialog>
<script src="exomet/quote-popup.js?v=b2d573d1" fetchpriority="high" defer></script>
