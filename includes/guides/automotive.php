<?php require_once dirname(__DIR__) . '/page.php'; ?>
<section class="ex-guide">
<h2>Which alloy for which vehicle part</h2>
<?php ex_table(['Part', 'Grade', 'Bought as'], [
    ['Flexible exhaust joints and bellows', '<a href="/incoloy-864">Incoloy 864</a>, <a href="/inconel-625lcf">Inconel 625LCF</a>', 'Thin strip in coils'],
    ['Exhaust valves', '<a href="/inconel-751">Inconel 751</a>', 'Bar, cut to blanks'],
    ['Turbocharger bolts and studs', '<a href="/incoloy-a-286">Incoloy A-286</a>, <a href="/inconel-718">Inconel 718</a>', 'Wire or bar for heading'],
    ['Exhaust gaskets and ring seals', '<a href="/inconel-718">Inconel 718</a>, <a href="/inconel-x-750">X-750</a>', 'Cold-rolled strip'],
    ['Sensor and glow plug sheaths', '<a href="/inconel-600">Inconel 600</a>, <a href="/inconel-601">601</a>', 'Small thin-wall tube'],
]); ?>
<h3>Strip coils: the details that cause rejections</h3>
<p>Grade errors are rare in this trade. Coils get sent back for smaller reasons, so put these on the order:</p>
<ul>
  <li>Thickness limits, not only the nominal thickness</li>
  <li>Width after slitting, and the largest burr your press accepts</li>
  <li>Grain size, if the strip will be deep drawn or formed into bellows</li>
  <li>Inside diameter and greatest weight of a coil your line can hold</li>
  <li>Whether joins inside a coil are allowed</li>
</ul>
<h3>From sample to series</h3>
<ol>
  <li><strong>Sample.</strong> A paid sample lets you test forming and welding before you spend on a coil.</li>
  <li><strong>Trial lot.</strong> Order enough for a full shift, and note the heat number that worked.</li>
  <li><strong>Series.</strong> Give the yearly weight and the monthly need. We confirm price and delivery for each order, and the yearly figure helps us plan the material behind it.</li>
</ol>
<h3>Saving money without losing life</h3>
<p>Incoloy 864 was developed for exhaust couplings and holds far less nickel and molybdenum than 625. For many couplings it is the cheaper answer. Go up to 625LCF when the joint runs hotter or moves more. If you can share the gas temperature and the number of movements, we can quote both.</p>
<h3>Customer paperwork</h3>
<p>Our system is certified to ISO 9001:2015. Car makers may also ask their suppliers for IATF 16949, PPAP files, or REACH and conflict-mineral statements. Send that list with the enquiry so that we can answer before you place the order, not after.</p>
<?php ex_guide_cta('Get a price for a series order'); ?>
</section>
