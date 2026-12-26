<?php require_once dirname(__DIR__) . '/page.php'; ?>
<section class="ex-guide">
<h2>Buying Monel in bulk</h2>
<p>Most Monel bought by weight is one grade, 400. It is about two thirds nickel and one third copper, and it goes into seawater lines, salt plants, hydrofluoric acid units and steam valves. The other grades each solve one narrow problem. A typical project list is a lot of 400 with a little K-500.</p>
<h3>Which grade belongs on your list</h3>
<?php ex_table(['Grade', 'Order it for', 'Watch out for'], [
    ['<a href="/monel-400">400</a> (N04400)', 'Pipe, plate, fittings and forgings in contact with seawater, brine, caustic or hydrofluoric acid', 'Soft when annealed. Never use it in nitric acid or ferric chloride. For acid vapour, ask for stress-relieved parts.'],
    ['<a href="/monel-k-500">K-500</a> (N05500)', 'Pump shafts, valve stems, bolts and blades that need several times the strength of 400', 'Buy it aged if it is ready to use, or annealed if you will machine it first and age it later.'],
    ['<a href="/monel-r-405">R-405</a> (N04405)', 'Small turned parts from automatic lathes', 'Extra sulphur makes the chips break. Buy it as bar or wire.'],
    ['<a href="/monel-401">401</a> and <a href="/monel-404">404</a>', 'Electrical and vacuum-tube parts', 'Compare them on our <a href="/electric-telecom">electronics page</a>.'],
    ['<a href="/monel-502">502</a> (N05502)', 'A few special age-hardened parts', 'Uncommon. Check delivery before you put it on a drawing.'],
]); ?>
<h3>Standards for the purchase order</h3>
<?php ex_table(['Form', 'Monel 400', 'Monel K-500'], [
    ['Seamless pipe', 'ASTM B165', 'By agreement'],
    ['Heat-exchanger tube', 'ASTM B163', '—'],
    ['Plate, sheet and strip', 'ASTM B127', 'By agreement'],
    ['Round bar', 'ASTM B164', 'ASTM B865'],
    ['Forgings', 'ASTM B564', 'ASTM B865'],
    ['Butt-weld fittings', 'ASTM B366', '—'],
    ['Welding wire', 'AWS A5.14 ERNiCu-7', 'ERNiCu-7, or ERNiCu-8 for overlay'],
]); ?>
<h3>What moves the price of a large Monel order</h3>
<ul>
  <li><strong>Two metals, not one.</strong> Monel follows both nickel and copper, so compare offers made on the same day.</li>
  <li><strong>Number of sizes.</strong> Ten diameters at 20 kg each is a harder order than one diameter at 200 kg. Merge close sizes if your machining allows it.</li>
  <li><strong>Length.</strong> Random mill lengths cost less than pieces cut to size.</li>
  <li><strong>Testing.</strong> Aged and ultrasonically tested K-500 costs more per kg than plain annealed 400.</li>
</ul>
<p>To plan freight: one metre of 50 mm round bar in Monel 400 weighs about 17.3 kg, and one square metre of 6 mm plate about 53 kg.</p>
<h3>An enquiry we can price straight away</h3>
<p class="ex-guide-eg">Monel 400 seamless pipe, ASTM B165, annealed, 2 inch schedule 40, 600 m in random lengths. Monel K-500 round bar, ASTM B865, aged, 60 mm, 1,200 kg, ultrasonic tested. CIF Rotterdam.</p>
<?php ex_guide_cta('Get a bulk price for Monel'); ?>
</section>
