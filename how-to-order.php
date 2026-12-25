<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/page.php';
$faq = [
    'What is the smallest order?' => '1 kg.',
    'Do you keep stock?' => 'Yes. Send us the alloy and size and we will tell you what is ready to dispatch.',
    'How long does delivery take?' => 'It depends on the item, the quantity and the country. We confirm the delivery time for each order.',
    'Why are there no prices on the website?' => 'Nickel and other metal prices change often, so prices are given on request. We reply within 24 hours.',
    'Can I get a sample?' => 'Yes. Samples are paid.',
    'Which certificate do I get?' => 'Every product comes with an EN 10204 3.1 mill test certificate.',
    'Can someone else inspect the goods?' => "Yes. Inspection by TUV, SGS, Lloyd's Register, Bureau Veritas or DNV can be arranged. Tell us before you order.",
    'What if the material fails my inspection?' => 'We take it back and replace it.',
    'How is the material packed?' => 'In standard packing, such as plastic wrapping and wooden cases. Tell us if you need something special.',
    'Which port or courier do you use?' => 'The one you prefer. We send by sea or by air.',
    'Which delivery terms do you offer?' => 'EXW, FCA, FAS, FOB, CFR, CIF, CPT, CIP, DDU and DDP. We can also quote on the older DAF, DES and DEQ terms.',
    'Can you cut or machine the material?' => 'Yes. See <a href="/services">cutting, machining, bending and polishing</a>.',
];
ex_page_top([
    'slug' => 'how-to-order',
    'name' => 'How to Order',
    'title' => 'How to Order: Minimum 1 kg, Samples, Delivery — EXOMET ALLOYS',
    'description' => 'How to buy nickel alloys from EXOMET ALLOYS. Orders from 1 kg, paid samples, EN 10204 3.1 certificates, delivery terms, and replacement if material fails.',
    'h1' => 'How to Order',
    'lead' => 'Orders start at 1 kg. Tell us what you need and we will reply with a price within 24 hours.',
    'faq' => $faq,
]);
?>
<h2>Four steps</h2>
<ol>
  <li><strong>Send your list.</strong> Fill in the <a href="/contact-us" class="js-open-quote">quote form</a>. You can then also reach us by phone, <a href="/contact-us" data-contact="whatsapp">WhatsApp</a> or email.</li>
  <li><strong>Get a quote.</strong> It covers the price, the delivery time and the delivery terms.</li>
  <li><strong>Confirm the order.</strong> Tell us about any extra test or inspection now, because it is hard to add later.</li>
  <li><strong>Receive the goods.</strong> We check the chemistry, pack the material and send it with its certificate.</li>
</ol>

<h2>What to include</h2>
<?php ex_table(['Detail', 'Example'], [
    ['Alloy', 'Inconel 625, UNS N06625'],
    ['Product', 'Seamless pipe'],
    ['Size', 'OD 60.3 mm, wall 3.91 mm, length 6 m'],
    ['Quantity', '10 pieces, or the weight in kg'],
    ['Standard', 'ASTM B444'],
    ['Extra tests', 'Ultrasonic test, third-party inspection'],
    ['Delivery', 'Hamburg, Germany, CIF'],
]); ?>
<p>If you know only the weight or only the size, our <a href="/nickel-alloy-weight-calculator">weight calculator</a> gives the other.</p>

<h2>Questions buyers ask</h2>
<?php ex_faq($faq); ?>
<?php ex_page_bottom();
