<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/page.php';
ex_page_top([
    'slug' => 'fasteners',
    'name' => 'Fasteners',
    'title' => 'Monel, Inconel and Hastelloy Bolts, Nuts and Studs — EXOMET ALLOYS',
    'description' => 'Nickel alloy fasteners: hex bolts, studs, nuts and washers in Monel, Inconel, Incoloy and Hastelloy. Standards, alloy choice and how to stop threads seizing.',
    'h1' => 'Nickel Alloy Bolts, Nuts and Studs',
    'lead' => 'We supply fasteners in nickel alloys, stainless steel and duplex, for joints that face heat, seawater or strong chemicals.',
]);
?>
<h2>Types and size standards</h2>
<?php ex_table(['Fastener', 'Inch standard', 'Metric standard'], [
    ['Hex bolts and screws', 'ASME B18.2.1', 'ISO 4014, ISO 4017'],
    ['Socket head cap screws', 'ASME B18.3', 'ISO 4762'],
    ['Stud bolts for flanges', 'ASME B18.31.2', 'By drawing'],
    ['Threaded rod', 'ASME B18.31.3', 'DIN 976'],
    ['Hex nuts', 'ASME B18.2.2', 'ISO 4032'],
    ['Plain washers', 'ASME B18.21.1', 'ISO 7089'],
]); ?>

<h2>Which alloy to choose</h2>
<?php ex_table(['Alloy', 'Bolting standard', 'Good for'], [
    ['<a href="/monel-400">Monel 400</a>', 'ASTM F468 (bolts), F467 (nuts)', 'Seawater and hydrofluoric acid'],
    ['<a href="/monel-k-500">Monel K-500</a>', 'ASTM F468, F467', 'As Monel 400, with much higher strength'],
    ['<a href="/inconel-625">Inconel 625</a>', 'ASTM F468, F467', 'Seawater, acids and heat together'],
    ['<a href="/inconel-718">Inconel 718</a>', 'ASTM B637', 'Very high strength, hot and cold'],
    ['<a href="/inconel-x-750">Inconel X-750</a>', 'ASTM B637', 'Hot bolting and springs'],
    ['<a href="/incoloy-a-286">Incoloy A-286</a>', 'ASTM A453 Grade 660', 'Turbines and exhaust joints'],
    ['<a href="/hastelloy-c-276">Hastelloy C-276</a>', 'ASTM F468, F467', 'Strong acids and chlorides'],
    ['Stainless 316', 'ASTM A193 B8M, A194 8M', 'General corrosion resistance at lower cost'],
]); ?>

<h2>How to stop threads from seizing</h2>
<p>Nickel alloy and stainless threads can lock together while they are being tightened. This is called galling, and the bolt usually has to be cut off. To avoid it:</p>
<ul>
  <li>Use an anti-seize paste that suits the temperature and the product in the pipe.</li>
  <li>Choose a nut with a different alloy or hardness from the bolt.</li>
  <li>Tighten slowly and by hand tool where you can. Speed makes heat, and heat causes galling.</li>
  <li>Keep the threads clean and undamaged.</li>
</ul>

<h2>A warning for subsea bolts</h2>
<p class="xi-note">Tell us if the bolts will be used in seawater with cathodic protection. High-strength bolts, Monel K-500 included, can absorb hydrogen there and crack without warning. The alloy and its hardness must be chosen for this.</p>

<h2>What to send us</h2>
<ol>
  <li>The type, diameter, thread and length</li>
  <li>The alloy and the standard</li>
  <li>The number of pieces, and whether you need nuts and washers too</li>
  <li>The temperature, and what the joint is exposed to</li>
  <li>The delivery country</li>
</ol>
<p>Joining flanges? We also supply <a href="/nickel-alloy-flange">flanges</a> and <a href="/gaskets">gaskets</a>, so the whole joint can come in one order.</p>
<?php ex_page_bottom();
