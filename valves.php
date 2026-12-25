<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/page.php';
ex_page_top([
    'slug' => 'valves',
    'name' => 'Valves',
    'title' => 'Monel, Inconel, Hastelloy and Alloy 20 Valves — EXOMET ALLOYS',
    'description' => 'Nickel alloy valves for corrosive and hot service. Gate, globe, check, ball and butterfly types, matching cast grades, and what to send for a quote.',
    'h1' => 'Nickel Alloy Valves',
    'lead' => 'We supply valves for acids, seawater and hot gas, where standard stainless valves wear out too soon.',
]);
?>
<h2>Which type does what</h2>
<?php ex_table(['Valve', 'What it does', 'Design standard'], [
    ['Gate', 'Fully open or fully closed, with little pressure loss', 'API 600, API 602, API 603'],
    ['Globe', 'Controls the flow', 'ASME B16.34, API 602'],
    ['Check', 'Lets the flow go one way only', 'API 594, API 602'],
    ['Ball', 'Opens or closes with a quarter turn', 'API 608, API 6D'],
    ['Butterfly', 'Light and compact for large pipes', 'API 609'],
    ['Plug', 'Quarter turn, for thick or dirty liquids', 'API 599'],
]); ?>

<h2>Cast grades that match each alloy</h2>
<p>Many valve bodies are cast, and cast alloys have their own names. Use this table to match your pipe.</p>
<?php ex_table(['Pipe alloy', 'Cast body grade', 'Casting standard'], [
    ['<a href="/monel-400">Monel 400</a>', 'M35-1', 'ASTM A494'],
    ['<a href="/inconel-600">Inconel 600</a>', 'CY40', 'ASTM A494'],
    ['<a href="/inconel-625">Inconel 625</a>', 'CW6MC', 'ASTM A494'],
    ['<a href="/incoloy-825">Incoloy 825</a>', 'CU5MCuC', 'ASTM A494'],
    ['<a href="/hastelloy-c-276">Hastelloy C-276</a>', 'CW12MW', 'ASTM A494'],
    ['<a href="/hastelloy-c-22">Hastelloy C-22</a>', 'CX2MW', 'ASTM A494'],
    ['<a href="/hastelloy-b-2">Hastelloy B-2</a>', 'N7M', 'ASTM A494'],
    ['<a href="/incoloy-020">Alloy 20</a>', 'CN7M', 'ASTM A351'],
]); ?>
<p>Small valves are often made from <a href="/forgings">forged</a> bodies instead, usually to ASTM B564.</p>

<h2>Body and trim can be different</h2>
<p>The trim is the set of parts that move and seal: the stem, disc and seat. It wears first. A stainless body with a Monel or Hastelloy trim can cost much less than a full nickel alloy valve and still last. Tell us what flows through the valve and ask for both prices.</p>

<h2>What to send us</h2>
<ol>
  <li>The valve type, size and pressure class</li>
  <li>The end connection: flanged, butt weld, socket weld or threaded</li>
  <li>The body and trim alloy, if you know them</li>
  <li>What flows through it, with its temperature and pressure</li>
  <li>How it is operated: hand wheel, lever, gear or actuator</li>
  <li>The test standard, for example API 598, and NACE MR0175 for sour gas</li>
  <li>The quantity and the delivery country</li>
</ol>
<?php ex_page_bottom();
