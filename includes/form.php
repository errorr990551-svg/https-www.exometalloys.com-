<?php
declare(strict_types=1);

/**
 * CONTACT LOCK (rule from the site owner): phone numbers, WhatsApp and email addresses are shown
 * only after the visitor has sent the form. Never print them in a page, script, PDF, meta tag or
 * JSON-LD. A page shows a locked link instead, for example
 *   <a href="/contact-us" data-contact="landline"><span data-text="{}">Show phone number</span></a>
 * and quote-popup.js puts the real details in once submit-quote.php has sent them.
 */

/** The details a visitor gets after sending the form: key => [link, text]. */
function ex_contact(array $settings): array
{
    $out = [];
    if ($settings['phone'] !== '') {
        $out['whatsapp'] = ['https://wa.me/' . preg_replace('/\D/', '', $settings['phone']), $settings['phone']];
    }
    foreach (['phone2' => 'tel:', 'landline' => 'tel:', 'email' => 'mailto:', 'email2' => 'mailto:'] as $key => $scheme) {
        if ($settings[$key] !== '') {
            $out[$key] = [$scheme . ($scheme === 'tel:' ? ex_tel($settings[$key]) : $settings[$key]), $settings[$key]];
        }
    }
    return $out;
}

/** The one form of the website, used by the popup and the contact page, with its thank-you message. */
function ex_quote_form(): void
{
    ?>
<div class="exq-box">
  <form class="exq-form" method="post" action="/submit-quote.php">
    <div class="exq-row">
      <label>Name<input type="text" name="name" required maxlength="120" autocomplete="name"></label>
      <label>Email<input type="email" name="email" required maxlength="190" autocomplete="email"></label>
    </div>
    <div class="exq-row">
      <label>Company name<input type="text" name="company" required maxlength="160" autocomplete="organization"></label>
      <label>Phone number<input type="tel" name="phone" required maxlength="40" autocomplete="tel" placeholder="With country code"></label>
    </div>
    <label>Your requirement<textarea name="message" rows="3" required maxlength="5000" placeholder="Alloy, product, size, quantity and delivery country"></textarea></label>
    <div class="exq-trap" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
    <p class="exq-error" role="alert"></p>
    <button type="submit" class="exq-submit">Send Request</button>
    <p class="exq-privacy">You see our phone number and WhatsApp right after sending. <a href="/privacy-policy">Privacy Policy</a></p>
  </form>
  <div class="exq-done" hidden>
    <span class="exq-tick" aria-hidden="true">&#10003;</span>
    <h3 tabindex="-1">Request sent</h3>
    <p></p>
    <ul class="exq-direct">
      <li data-extra hidden><a class="exq-wa" data-contact="whatsapp" data-chat href="/contact-us"><span data-text="WhatsApp {}">WhatsApp</span></a></li>
      <li data-extra hidden><a data-contact="phone2" href="/contact-us"><span data-text="Call {}">Mobile</span></a></li>
      <li data-extra hidden><a data-contact="landline" href="/contact-us"><span data-text="Call {}">Landline</span></a></li>
      <li data-extra hidden><a data-contact="email" href="/contact-us"><span data-text="{}">Email</span></a></li>
      <li data-extra hidden><a data-contact="email2" href="/contact-us"><span data-text="{}">Second email</span></a></li>
    </ul>
  </div>
</div>
    <?php
}
