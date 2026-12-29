<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_page_top([
    'slug' => 'nickel-price',
    'parent' => ['Tools', 'tools'],
    'name' => 'How Prices Are Made',
    'title' => 'Nickel Alloy Price: What You Pay For and How to Lower It — EXOMET ALLOYS',
    'description' => 'How the price of nickel alloy pipe, bar and sheet is made up: nickel, molybdenum, cobalt and niobium, plus rolling, testing and quantity. Tips for bulk buyers.',
    'h1' => 'How Nickel Alloy Prices Are Made',
    'lead' => 'We quote every order on the day, within 24 hours. This page explains what is inside the price, so that you can compare offers and plan a bulk purchase.',
]);
?>
<h2>Five parts of the price</h2>
<?php ex_table(['Part', 'What moves it', 'Can you influence it?'], [
    ['Raw metals', 'Nickel, molybdenum, cobalt, copper and niobium are traded worldwide', 'Only by timing, or by choosing a grade with less of them'],
    ['Melting', 'Special melting routes for aircraft and oilfield grades', 'Yes. Do not ask for an aircraft standard on a furnace part'],
    ['Working', 'Thin tube, fine wire and tight tolerances take many steps', 'Yes. Accept a standard size and tolerance'],
    ['Testing and papers', 'Ultrasonic tests, visits by inspectors, special certificates', 'Yes. Name only what your client asks for'],
    ['Quantity and freight', 'Small lots carry the same set-up cost as large ones', 'Yes. Merge sizes and plan delivery by sea'],
]); ?>
<h2>Which metal drives your alloy</h2>
<?php ex_table(['Alloy', 'Watch this besides nickel'], [
    ['<a href="/monel-400">Monel 400</a>', 'Copper, about 30%'],
    ['<a href="/inconel-625">Inconel 625</a>', 'Molybdenum, about 9%, and niobium, over 3%'],
    ['<a href="/inconel-718">Inconel 718</a>', 'Niobium, about 5%'],
    ['<a href="/inconel-617">Inconel 617</a>', 'Cobalt, about 12%, and molybdenum, about 9%'],
    ['<a href="/incoloy-800h">Incoloy 800H</a>', 'Little else. About 40% is iron, so it moves less than the others'],
    ['<a href="/hastelloy-c-276">Hastelloy C-276</a>', 'Molybdenum, about 16%, and tungsten, about 4%'],
    ['<a href="/hastelloy-b-3">Hastelloy B-3</a>', 'Molybdenum, about 28%'],
    ['<a href="/stellite-6">Stellite 6</a>', 'Cobalt, which makes up more than half'],
]); ?>
<h2>Why two offers differ</h2>
<ul>
  <li>One is for the weight on the scale, the other for the weight worked out from the size.</li>
  <li>One includes the tests and the certificate, the other adds them later.</li>
  <li>One is stock metal in the nearest size, the other is a new mill lot.</li>
  <li>The delivery terms are not the same, such as FOB and CIF.</li>
</ul>
<p>Ask both suppliers for the price per kilo, the total weight and the terms. Then the comparison is fair.</p>
<h2>How bulk buyers lower the bill</h2>
<ol>
  <li>Send the whole year's need, even if you take it in four deliveries.</li>
  <li>Offer two grades that your engineer accepts, and let us price both.</li>
  <li>Accept random lengths and a second origin.</li>
  <li>Decide quickly. An offer rests on the metal price of that day, so it cannot stay open for long.</li>
</ol>
<?php ex_page_end('nickel-price', 'Get today’s price for your list');
