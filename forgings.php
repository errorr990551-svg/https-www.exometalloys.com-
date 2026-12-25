<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/page.php';
ex_page_top([
    'slug' => 'forgings',
    'name' => 'Forgings',
    'title' => 'Nickel Alloy Forgings, Forged near Mumbai — EXOMET ALLOYS',
    'description' => 'Monel, Inconel, Incoloy and Hastelloy forgings from our own works near Mumbai. Forged shapes, ASTM standards by alloy, and what to send for a quote.',
    'h1' => 'Nickel Alloy Forgings',
    'lead' => 'We forge parts in our own works at Vasai, near Mumbai, with a drop hammer and CNC machines. Send us a drawing, the alloy and the quantity.',
]);
?>
<h2>Shapes suited to forging</h2>
<?php ex_table(['Shape', 'Where it is used'], [
    ['<a href="/nickel-alloy-flange">Flanges</a>', 'Joining pipes, valves and pumps'],
    ['Rings', 'Valve seats, seals and bearing housings'],
    ['Discs and blanks', 'Tube sheets, covers and blind flanges'],
    ['Shafts', 'Pump, mixer and propeller shafts'],
    ['Blocks', 'Parts that will be machined on every side'],
    ['Hubs and stepped parts', 'Couplings and valve bodies'],
]); ?>
<p>If your part is not listed, send the drawing. We will tell you if we can forge it.</p>

<h2>Forging standards by alloy</h2>
<?php ex_table(['Alloy', 'UNS number', 'Forging standard'], [
    ['<a href="/monel-400">Monel 400</a>', 'N04400', 'ASTM B564'],
    ['<a href="/monel-k-500">Monel K-500</a>', 'N05500', 'ASTM B865'],
    ['<a href="/inconel-600">Inconel 600</a>', 'N06600', 'ASTM B564'],
    ['<a href="/inconel-625">Inconel 625</a>', 'N06625', 'ASTM B564'],
    ['<a href="/inconel-718">Inconel 718</a>', 'N07718', 'ASTM B637'],
    ['<a href="/inconel-x-750">Inconel X-750</a>', 'N07750', 'ASTM B637'],
    ['<a href="/incoloy-800">Incoloy 800</a>, <a href="/incoloy-800h">800H</a>, <a href="/incoloy-800ht">800HT</a>', 'N08800, N08810, N08811', 'ASTM B564'],
    ['<a href="/incoloy-825">Incoloy 825</a>', 'N08825', 'ASTM B564'],
    ['<a href="/incoloy-a-286">Incoloy A-286</a>', 'S66286', 'ASTM A638'],
    ['<a href="/hastelloy-c-276">Hastelloy C-276</a>', 'N10276', 'ASTM B564'],
    ['<a href="/hastelloy-c-22">Hastelloy C-22</a>', 'N06022', 'ASTM B564'],
]); ?>
<p>We also supply forgings in <a href="/other-metals">stainless steel, duplex and titanium</a>.</p>

<h2>Why forge a part instead of cutting it from bar</h2>
<ul>
  <li><strong>Strength follows the shape.</strong> Hammering makes the grain of the metal flow along the part, which helps it resist fatigue and shock.</li>
  <li><strong>Less waste.</strong> The forging starts close to the final shape. That matters with nickel alloys, where the metal is most of the cost.</li>
  <li><strong>Sounder metal inside.</strong> Working the hot metal closes small gaps that can remain after casting.</li>
</ul>
<p>For a few small, simple parts, machining from <a href="/nickel-alloy-round-bar-rod">round bar</a> can be cheaper and faster. Ask us to quote both.</p>

<h2>Checks and papers</h2>
<ul>
  <li>The chemistry of all material is checked before dispatch (100% PMI testing).</li>
  <li>Every order comes with an EN 10204 3.1 test certificate.</li>
  <li>TUV, SGS, Lloyd's Register, Bureau Veritas or DNV can inspect the parts on request.</li>
</ul>

<h2>What to send us</h2>
<ol>
  <li>The drawing, or the finished size with tolerances</li>
  <li>The alloy and the ASTM or other standard</li>
  <li>The quantity. Our smallest order is 1 kg.</li>
  <li>The condition: annealed, solution-treated or aged</li>
  <li>Any extra test, such as ultrasonic testing</li>
  <li>The delivery country</li>
</ol>
<?php ex_page_bottom();
