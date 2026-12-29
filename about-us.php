<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/page.php';
$exSettings = ExometDB::getSettings();
ex_page_top([
    'type' => 'AboutPage',
    'slug' => 'about-us',
    'name' => 'About Us',
    'title' => 'About EXOMET ALLOYS: Nickel Alloy Supplier in Mumbai since 1992',
    'description' => 'EXOMET ALLOYS has supplied nickel alloys from Mumbai since 1992. We forge at our own works, import from mills in Europe and China, and export worldwide.',
    'h1' => 'Nickel alloys from Mumbai since 1992',
    'lead' => 'EXOMET ALLOYS forges, stocks, trades and exports nickel and other high-performance alloys. We serve 1000+ clients in 50+ countries.',
]);
?>
<h2>What we do</h2>
<p>Buyers come to us for alloys that ordinary metal suppliers do not carry: Monel, Inconel, Incoloy, Hastelloy and Stellite, in <a href="/grades">85+ grades</a>. We supply them as pipe, fittings, bar, sheet and wire, and we make forged parts ourselves.</p>
<ul>
  <li><strong>We forge.</strong> Our own works has a drop hammer and CNC machines. See <a href="/forgings">forgings</a>.</li>
  <li><strong>We import.</strong> Other products come from mills in Europe and China.</li>
  <li><strong>We stock.</strong> Send us your size and we will tell you what is ready to dispatch.</li>
  <li><strong>We finish.</strong> We <a href="/services">cut, machine, bend and polish</a> material, and work from drawings.</li>
</ul>

<h2>Company facts</h2>
<?php ex_table(['Detail', 'Information'], [
    ['Company name', ex_h($exSettings['site_name'])],
    ['In business since', '1992'],
    ['Run by', ex_h($exSettings['contact_person'])],
    ['Office', ex_h($exSettings['address'])],
    ['Works and warehouse', ex_h($exSettings['works_address'])],
    ['Working hours', ex_h($exSettings['hours'])],
    ['Quality system', 'ISO 9001:2015'],
    ['Main industries', '<a href="/chemical-processing">Chemical processing</a>, <a href="/oil-gas">oil and gas</a>, <a href="/aerospace">aerospace and defence</a>'],
    ['Smallest order', '1 kg'],
]); ?>

<h2>How we check material</h2>
<ul>
  <li>The chemistry of all material is checked before dispatch (100% PMI testing).</li>
  <li>Every lot gets <a href="/hydrostatic-testing">hydrostatic</a>, ultrasonic and <a href="/eddy-current-testing">eddy current</a> testing.</li>
  <li>Every product comes with an EN 10204 3.1 mill test certificate.</li>
  <li>TUV, SGS, Lloyd's Register, Bureau Veritas and DNV inspections can be arranged.</li>
</ul>
<p>If material still fails your inspection, we take it back and replace it. <a href="/how-to-order">How to order</a> covers samples, packing and delivery terms.</p>

<h2>Talk to us</h2>
<p><?= ex_h($exSettings['contact_person']) ?> answers inquiries. Send your requirement through the <a href="/contact-us">contact page</a>, and you can then <a href="/contact-us" data-contact="landline">call us</a> or chat on <a href="/contact-us" data-contact="whatsapp">WhatsApp</a>.</p>
<?php ex_page_bottom();
