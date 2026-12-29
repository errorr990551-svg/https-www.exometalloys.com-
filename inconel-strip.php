<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/page.php';
$faq = [
    'Do you make the strip yourselves?' => 'No, we supply it. The strip is rolled by mills in Europe and China. We check the chemistry before dispatch, and every order comes with an EN 10204 3.1 mill test certificate.',
    'Can you slit the strip to my width?' => 'Yes, to any width from 5 to 200 mm. Tell us the width tolerance and which edge you need.',
    'What is the smallest order?' => '1 kg. Very thin or very narrow strip may need a larger lot, and we tell you that in the quote.',
    'What is the difference between strip and coil?' => 'Width. Our strip is 5 to 200 mm wide. <a href="/nickel-alloy-coil">Coil</a> is 0.5 to 1.2 m wide.',
];
ex_page_top([
    'type' => 'CollectionPage',
    'slug' => 'inconel-strip',
    'parent' => ['Strip', 'nickel-alloy-strip'],
    'name' => 'Inconel Strip',
    'title' => 'Inconel Strip Supplier: 625, 718, X-750 — EXOMET ALLOYS',
    'description' => 'Inconel strip in coils or cut lengths: 0.05 to 3 mm thick, 5 to 200 mm wide. Grades 600, 601, 625, 718 and X-750, from 1 kg to bulk, with 3.1 certificate.',
    'h1' => 'Inconel Strip in Bulk',
    'lead' => 'Inconel strip from 0.05 to 3 mm thick and 5 to 200 mm wide, in 12 grades. Buy 1 kg for a trial or full coils for production. Every order comes with an EN 10204 3.1 certificate.',
    'faq' => $faq,
]);
?>
<h2>Which grade to order</h2>
<p>Four grades cover most strip orders: 625 for corrosion, 718 and X-750 for springs, and 600 for general heat and corrosion work.</p>
<?php ex_table(['Grade', 'Buy it for', 'Usual standard'], [
    ['<a href="/inconel-625-strip">625</a> (N06625)', 'Bellows, expansion joints and parts in seawater or acid', 'ASTM B443, AMS 5599'],
    ['<a href="/inconel-625lcf-strip">625LCF</a> (N06626)', 'Bellows that must flex thousands of times', 'AMS 5879'],
    ['<a href="/inconel-718-strip">718</a> (N07718)', 'Strong springs, clips and seals, up to about 650 °C', 'ASTM B670, AMS 5596'],
    ['<a href="/inconel-x-750-strip">X-750</a> (N07750)', 'Springs and seal rings that stay hot', 'AMS 5542, AMS 5598'],
    ['<a href="/inconel-600-strip">600</a> (N06600)', 'Gasket winding, springs and furnace parts', 'ASTM B168, AMS 5540'],
    ['<a href="/inconel-601-strip">601</a> (N06601)', 'Furnace parts in hot air', 'ASTM B168'],
    ['<a href="/inconel-617-strip">617</a> (N06617)', 'Hot-gas parts that carry load, up to about 1,000 °C', 'ASTM B168, AMS 5889'],
    ['<a href="/inconel-690-strip">690</a> (N06690)', 'Nitric acid and nuclear work', 'ASTM B168'],
    ['<a href="/inconel-686-strip">686</a> (N06686)', 'Scrubbers and strong acids with chlorides', 'ASTM B575'],
]); ?>
<p class="xi-grades">We also supply <a href="/inconel-602ca-strip">602CA</a>, <a href="/inconel-693-strip">693</a> and <a href="/inconel-706-strip">706</a> strip. For the alloys themselves, see the <a href="/inconel">Inconel guide</a>.</p>

<h2>Soft, hard or ready to age</h2>
<p>The same grade can arrive soft enough to fold or stiff enough to work as a spring. If the order does not say which, you may get strip that cracks in your press.</p>
<ul>
  <li><strong>Annealed (soft).</strong> For bellows, deep drawing and tight bends.</li>
  <li><strong>Cold rolled (quarter-hard to hard).</strong> For springs and clips in 600 and 625. Harder strip bends less before it cracks. In Inconel 600, quarter-hard is 88 to 94 HRB and half-hard is 93 to 98 HRB.</li>
  <li><strong>For ageing.</strong> 718 and X-750 are usually bought soft, formed, and then hardened in a furnace. Aged 718 strip reaches at least 1,241 MPa tensile strength, so form the part first.</li>
</ul>

<h2>How much a coil weighs</h2>
<p>These figures are for Inconel 625, at 8.44 g/cm³.</p>
<?php ex_table(['Thickness × width', 'Weight of 100 m', 'Length per kg'], [
    ['0.1 × 10 mm', '0.84 kg', '118 m'],
    ['0.2 × 25 mm', '4.2 kg', '23.7 m'],
    ['0.5 × 50 mm', '21.1 kg', '4.7 m'],
    ['1.0 × 100 mm', '84.4 kg', '1.2 m'],
    ['3.0 × 200 mm', '506 kg', '0.2 m'],
]); ?>
<p>For other sizes, multiply thickness by width in mm, then by the density, and divide by 1,000. The answer is kg per metre. Use 8.47 for 600, 8.19 for 718 and 8.28 for X-750.</p>

<h2>What makes strip cost more</h2>
<ul>
  <li><strong>Thin gauge.</strong> Each step thinner means more rolling and annealing. If 0.12 mm works as well as 0.10 mm, ask for both prices.</li>
  <li><strong>Tight tolerance.</strong> Ask for a closer tolerance only on the size that matters to your part.</li>
  <li><strong>Many widths.</strong> One coil slit into equal widths wastes less than a mix of widths.</li>
  <li><strong>Aerospace papers.</strong> Strip to an AMS standard costs more than the same grade to ASTM.</li>
</ul>

<h2>What to put in your enquiry</h2>
<p>Give the grade, standard, temper, thickness, width, edge (slit, square or round), largest coil weight your machine can take, quantity and port.</p>
<p class="xi-note">Inconel 625 strip, ASTM B443, annealed, 0.5 × 50 mm, slit edge, coils up to 50 kg, total 500 kg. CIF Hamburg.</p>

<h2>Questions buyers ask</h2>
<?php ex_faq($faq); ?>
<?php ex_guide_cta('Get a bulk price for Inconel strip'); ?>
<?php ex_page_bottom();
