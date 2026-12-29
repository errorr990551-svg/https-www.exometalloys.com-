<?php require_once dirname(__DIR__) . '/page.php'; ?>
<section class="ex-guide">
<h2>Buying Hastelloy in quantity</h2>
<p>Hastelloy is bought for acids that eat stainless steel. It is also one of the costliest metals in a plant because of its molybdenum. On a bulk order, the right letter matters more than the last few percent of price.</p>
<h3>What the letters mean</h3>
<?php ex_table(['Letter', 'Made for', 'Keep it away from'], [
    ['B: <a href="/hastelloy-b-3">B-3</a>, <a href="/hastelloy-b-2">B-2</a>', 'Pure hydrochloric acid. Choose B-3 for new work, because it is easier to weld and form than B-2', 'Air, iron salts or copper salts in the acid. Attack is then fast'],
    ['C: <a href="/hastelloy-c-276">C-276</a>, <a href="/hastelloy-c-22">C-22</a>, <a href="/hastelloy-c-4">C-4</a>, <a href="/hastelloy-c-2000">C-2000</a>', 'Mixed and dirty acids, wet chlorine, waste streams', 'Long service at red heat'],
    ['G: <a href="/hastelloy-g-30">G-30</a>, <a href="/hastelloy-g-35">G-35</a>', 'Phosphoric acid from fertiliser plants, acid mixes with nitric', 'Strong hydrochloric acid'],
    ['<a href="/hastelloy-x">X</a>', 'Heat, not acid: burner cans and furnace parts up to about 1,200 °C in air', 'Being swapped for a C grade'],
    ['<a href="/hastelloy-n">N</a>, <a href="/hastelloy-s">S</a>, <a href="/hastelloy-w">W</a>', 'Molten fluoride salts (N), stable hot parts (S), joining unlike alloys (W)', 'General use. These are special orders'],
]); ?>
<h3>C-276 or C-22?</h3>
<?php ex_table(['Detail', 'C-276', 'C-22'], [
    ['UNS number', 'N10276', 'N06022'],
    ['Chromium', 'About 16%', 'About 22%'],
    ['Molybdenum', 'About 16%', 'About 13%'],
    ['Stronger in', 'Reducing acids such as hydrochloric', 'Oxidising mixtures and pitting'],
    ['<a href="/hastelloy-wire">Welding wire</a>', 'ERNiCrMo-4', 'ERNiCrMo-10'],
]); ?>
<p>Both grades share the same ASTM numbers: B575 for plate, B622 for seamless pipe, B619 for welded pipe and B574 for bar. A wrong delivery can therefore look right on paper. Write the UNS number on every line of your purchase order. We check the chemistry of every piece with PMI before dispatch.</p>
<h3>Notes for project buyers</h3>
<ul>
  <li><strong>Lining sheet</strong> is sold by weight but fitted by area. One square metre of 1.6 mm C-276 weighs about 14.2 kg.</li>
  <li><strong>Welded or seamless.</strong> Thin-wall chemical lines normally use welded pipe, which costs less. Keep seamless for high pressure or where your code demands it.</li>
  <li><strong>Surface.</strong> Ask for annealed and pickled material. Iron picked up from steel tools or racks can start rust spots and pitting.</li>
  <li><strong>Fittings and flanges.</strong> List them next to the pipe (ASTM B366 and B462) so that nothing arrives in a different grade.</li>
</ul>
<h3>What we need to know about the acid</h3>
<p>Send the acid name, strength, temperature and anything else dissolved in it. If you already hold a specification, the grade and quantity are enough.</p>
<?php ex_guide_cta('Get a bulk price for Hastelloy'); ?>
</section>
