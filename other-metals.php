<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/page.php';
ex_page_top([
    'slug' => 'other-metals',
    'name' => 'Other Metals',
    'title' => 'Stainless, Duplex, Titanium and Copper-Nickel — EXOMET ALLOYS',
    'description' => 'Besides nickel alloys we supply stainless steel, duplex, super duplex, titanium and copper-nickel. Common grades, UNS numbers and product standards.',
    'h1' => 'Stainless Steel, Duplex, Titanium and Copper-Nickel',
    'lead' => 'Nickel alloys are our main business, but many projects need other metals too. We can supply them in the same order.',
]);
?>
<h2>Common grades</h2>
<?php ex_table(['Metal', 'Common grades', 'Good for'], [
    ['Stainless steel', '304/304L (S30400, S30403), 316/316L (S31600, S31603), 321 (S32100), 347 (S34700), 310S (S31008), 317L (S31703), 904L (N08904)', 'Food, water, mild chemicals and heat'],
    ['Duplex', '2205 (S31803, S32205)', 'About twice the yield strength of 316L, with good resistance to stress cracking in chlorides'],
    ['Super duplex', '2507 (S32750), S32760', 'Seawater under pressure, offshore'],
    ['Titanium', 'Grade 2 (R50400), Grade 5 (R56400), Grade 7 (R52400), Grade 12 (R53400)', 'Seawater, wet chlorine and low weight'],
    ['Copper-nickel', '90/10 (C70600), 70/30 (C71500)', 'Seawater pipes that must resist marine growth'],
]); ?>
<p>Need a grade that is not listed? <a href="/contact-us">Ask us</a>.</p>

<h2>Product standards (ASTM)</h2>
<?php ex_table(['Product', 'Stainless', 'Duplex', 'Titanium', 'Copper-nickel'], [
    ['Pipe', 'A312', 'A790', 'B861, B862', 'B466'],
    ['Heat exchanger tube', 'A213, A249', 'A789', 'B338', 'B111'],
    ['Sheet and plate', 'A240', 'A240', 'B265', 'B122, B171'],
    ['Bar', 'A276, A479', 'A276, A479', 'B348', 'B151'],
    ['Weld fittings', 'A403', 'A815', 'B363', 'By drawing'],
    ['Forgings and flanges', 'A182', 'A182', 'B381', 'By drawing'],
]); ?>

<h2>Nickel and special alloys</h2>
<ul>
  <li><a href="/pure-nickel">Pure nickel 200 and 201</a>, for caustic soda and electrical parts</li>
  <li><a href="/nimonic">Nimonic</a>, for hot parts that carry load</li>
  <li><a href="/nitronic">Nitronic</a>, for wear and galling resistance</li>
  <li><a href="/precision">Precision alloys</a>, for controlled expansion and magnetic parts</li>
  <li><a href="/stellite">Stellite</a>, for severe wear</li>
</ul>

<h2>Papers and checks</h2>
<p>These metals come with the same EN 10204 3.1 certificate and chemistry check as our nickel alloys. See <a href="/how-to-order">how to order</a>.</p>
<?php ex_page_bottom();
