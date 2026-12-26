<?php require_once dirname(__DIR__) . '/page.php'; ?>
<section class="ex-guide">
<h2>Oilfield parts and the standards behind them</h2>
<?php ex_table(['Part', 'Alloy', 'Order to'], [
    ['Tubing hangers, packers, safety valve parts', '<a href="/inconel-718">Inconel 718</a>, <a href="/inconel-725">725</a>, <a href="/incoloy-925">Incoloy 925</a>', 'API 6ACRA bar'],
    ['Production tubing in sour wells', '<a href="/incoloy-825">Incoloy 825</a>, <a href="/incoloy-028">028</a>, <a href="/hastelloy-c-276">Hastelloy C-276</a>', 'API 5CRA'],
    ['Flowlines and process pipe', 'Incoloy 825, <a href="/inconel-625">Inconel 625</a>', 'ASTM B423, ASTM B444'],
    ['Weld overlay on steel valves and wellheads', 'Inconel 625', 'AWS A5.14 ERNiCrMo-3 wire'],
    ['Pump shafts, stems, non-magnetic tools', '<a href="/monel-k-500">Monel K-500</a>', 'ASTM B865'],
    ['Springs in safety valves', '<a href="/inconel-x-750">Inconel X-750</a>', 'Your drawing'],
    ['Valve seats and choke parts', '<a href="/stellite-6">Stellite 6</a>', 'Your drawing'],
]); ?>
<h3>“NACE material” needs one more line</h3>
<p>NACE MR0175 / ISO 15156 does not approve an alloy for every sour well. It allows a grade in a named condition, up to a set hardness, within limits for hydrogen sulphide, chloride and temperature. For example, Monel K-500 is limited to 35 HRC. So write the edition and the table your engineer used, or send the well data and let us quote to it. Without that, a certificate that says “NACE” proves little.</p>
<h3>Tender stage and order stage</h3>
<p>For a <strong>tender</strong>, a budget price is enough. Send the material list, the closing date and how long the price has to hold. For the <strong>order</strong>, we need the final revision, the inspection plan and the witness points. Changes to testing after the metal is cut are slow and expensive.</p>
<h3>Making a large bar order cheaper</h3>
<ul>
  <li>List finished size and bar size separately. A 5 mm smaller bar over 2 tonnes is real money.</li>
  <li>For long hollow parts, ask about thick-wall tube or a <a href="/forgings">hollow forging</a> in place of solid bar.</li>
  <li>Group diameters. Each size and heat needs its own test pieces, so ten sizes mean ten sets of tests.</li>
  <li>Order the prolongation, the extra length kept for your own laboratory, with the bar and not after it.</li>
</ul>
<h3>Inspection</h3>
<p>TUV, SGS, Bureau Veritas, DNV and Lloyd's Register can witness tests before dispatch. Tell us who pays the inspector and how many days of notice they need, so the visit does not delay the shipment.</p>
<?php ex_guide_cta('Send an oil and gas tender list'); ?>
</section>
