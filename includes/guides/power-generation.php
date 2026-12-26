<?php require_once dirname(__DIR__) . '/page.php'; ?>
<section class="ex-guide">
<h2>Power plant parts and the alloys behind them</h2>
<?php ex_table(['Part of the plant', 'Alloy', 'Why'], [
    ['Headers and tubes for very hot steam', '<a href="/incoloy-800h">Incoloy 800H</a>, <a href="/inconel-617">Inconel 617</a>, <a href="/inconel-740h">740H</a>', 'Creep strength, rising from left to right'],
    ['Gas turbine discs and bolts', '<a href="/inconel-706">Inconel 706</a>, <a href="/inconel-718">718</a>', 'High strength below about 650 °C'],
    ['Combustion parts', '<a href="/hastelloy-x">Hastelloy X</a>, Inconel 617', 'Resist scaling and are easy to weld'],
    ['Nuclear steam generators', '<a href="/inconel-690">Inconel 690</a>', 'Replaced 600, which cracked in hot, pure water'],
    ['Condensers cooled by seawater', '<a href="/incoloy-926">Incoloy 926</a>, <a href="/incoloy-27-7mo">27-7MO</a>', 'Resist pitting under deposits'],
    ['Expansion joints', '<a href="/inconel-625">Inconel 625</a>, <a href="/inconel-625lcf">625LCF</a>', 'Take many movements without cracking'],
]); ?>
<h3>Tube bundles are bought by the piece</h3>
<p>For heaters, coolers and condensers, a weight in tonnes is not enough. Send a tube list with:</p>
<ul>
  <li>Number of tubes, plus spares for damage during fitting</li>
  <li>Outside diameter, and whether the wall is a <strong>minimum</strong> or an <strong>average</strong>. A minimum wall makes the whole bundle heavier</li>
  <li>Straight length, or a table of U-bend radii with the count for each</li>
  <li>Stress relief after bending, if your design asks for it</li>
  <li>Tests: eddy current, water pressure, or both</li>
</ul>
<p>ASTM B163 covers seamless condenser and heat-exchanger tube in most of these grades.</p>
<h3>Boiler rules decide the paperwork</h3>
<p>For ASME boilers, ask for the SB number as well as the ASTM one. Alloy 740H is used under an ASME code case, so name the case on the order. For boilers in India, the Indian Boiler Regulations may apply. Tell us which IBR form your inspector expects before we quote, because that inspection has to happen while the material is still with the maker.</p>
<h3>Orders for an outage</h3>
<p>An outage has a fixed first day. Work back from it: site delivery, sea freight, inspection, production. For tube bundles, send the enquiry as soon as the last inspection report shows how many tubes are worn. If the final count is not known, ask for a price per tube at two quantities. You can then confirm the exact number later without starting again.</p>
<h3>Repairs and small lots</h3>
<p>Turbine and valve repairs often need a few bars, not a tonne. We accept orders from 1 kg, so spare bolts and test pieces can go in the same order as the large items.</p>
<?php ex_guide_cta('Send your tube or bar list'); ?>
</section>
