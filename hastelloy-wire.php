<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/page.php';
$faq = [
    'Do you draw the wire yourselves?' => 'No, we supply it. The wire is drawn by mills in Europe and China. We check the chemistry before dispatch, and an EN 10204 3.1 mill test certificate comes with every order.',
    'Can I weld C-276 with C-22 wire?' => 'It is often done, but your approved welding procedure decides. Order the wire code that is written in it.',
    'What is the difference between wire and wire rod?' => 'Wire is drawn to its final size, from 0.05 to 15 mm. <a href="/nickel-alloy-wire-rod">Wire rod</a> is 6 to 20 mm and is mostly bought to be drawn further.',
    'What is the smallest order?' => '1 kg. Very fine wire may need a larger lot, and we tell you that in the quote.',
];
ex_page_top([
    'type' => 'CollectionPage',
    'slug' => 'hastelloy-wire',
    'parent' => ['Wire', 'nickel-alloy-wire'],
    'name' => 'Hastelloy Wire',
    'title' => 'Hastelloy Wire Supplier: C-276, C-22, X — EXOMET ALLOYS',
    'description' => 'Hastelloy wire for welding, mesh, springs and fasteners: C-276, C-22, C-2000, B-3 and X. 0.05 to 15 mm diameter, from 1 kg to bulk, with 3.1 certificate.',
    'h1' => 'Hastelloy Wire in Bulk',
    'lead' => 'Hastelloy wire from 0.05 to 15 mm in diameter, in 16 grades, for welding, woven mesh, springs and fasteners. Orders run from 1 kg to bulk lots.',
    'faq' => $faq,
]);
?>
<h2>Welding wire or plain wire?</h2>
<p>Settle this first. Both can have the same diameter and almost the same chemistry, but they are sold to different standards. Welding wire has a code that your welding inspector will look for on the label.</p>
<?php ex_table(['Grade', 'Welding wire code', 'Where the grade is used'], [
    ['<a href="/hastelloy-c-276-wire">C-276</a> (N10276)', '<a href="/hastelloy-c-276-filler-metal">ERNiCrMo-4</a>', 'Strong acids with chlorides, scrubbers, sour gas'],
    ['<a href="/hastelloy-c-22-wire">C-22</a> (N06022)', '<a href="/hastelloy-c-22-filler-metal">ERNiCrMo-10</a>', 'Mixed acids, chlorine, pharmaceutical plants'],
    ['<a href="/hastelloy-c-2000-wire">C-2000</a> (N06200)', '<a href="/hastelloy-c-2000-filler-metal">ERNiCrMo-17</a>', 'Sulphuric and hydrochloric acid when conditions change'],
    ['<a href="/hastelloy-c-4-wire">C-4</a> (N06455)', '<a href="/hastelloy-c-4-filler-metal">ERNiCrMo-7</a>', 'Welded parts in hot acid'],
    ['<a href="/hastelloy-b-3-wire">B-3</a> (N10675)', '<a href="/hastelloy-b-3-filler-metal">ERNiMo-10</a>', 'Hydrochloric acid with no air or iron salts in it'],
    ['<a href="/hastelloy-g-35-wire">G-35</a> (N06035)', '<a href="/hastelloy-g-35-filler-metal">ERNiCrMo-22</a>', 'Fertiliser plants making phosphoric acid'],
    ['<a href="/hastelloy-x-wire">X</a> (N06002)', '<a href="/hastelloy-x-filler-metal">ERNiCrMo-2</a>', 'Hot gas: burners, furnace mesh, engine parts'],
    ['<a href="/hastelloy-w-wire">W</a> (N10004)', '<a href="/hastelloy-w-filler-metal">ERNiMo-3</a>', 'Joining unlike metals, engine repair'],
]); ?>
<p class="xi-grades">We also supply <a href="/hastelloy-b-wire">B</a>, <a href="/hastelloy-b-2-wire">B-2</a>, <a href="/hastelloy-c-wire">C</a>, <a href="/hastelloy-c-22hs-wire">C-22HS</a>, <a href="/hastelloy-g-3-wire">G-3</a>, <a href="/hastelloy-g-30-wire">G-30</a>, <a href="/hastelloy-n-wire">N</a> and <a href="/hastelloy-s-wire">S</a> wire. For the alloys in other forms, see the <a href="/hastelloy">Hastelloy guide</a>.</p>

<h2>Which standard to write on the order</h2>
<ul>
  <li><strong>Welding wire:</strong> AWS A5.14 and the code from the table.</li>
  <li><strong>Plain wire in C grades:</strong> chemistry to ASTM B574.</li>
  <li><strong>Plain wire in B grades:</strong> chemistry to ASTM B335.</li>
  <li><strong>Plain wire in X:</strong> chemistry to ASTM B572.</li>
</ul>
<p>The three ASTM standards are written for rod and bar. For plain wire, also agree the diameter tolerance, the tensile strength and the finish, or two mills may quote you two different products.</p>

<h2>Soft wire or spring wire</h2>
<p>Most Hastelloy grades cannot be hardened in a furnace. They get their strength from being drawn cold, so the mill must know the target before it starts. C-22HS is the exception.</p>
<ul>
  <li><strong>Annealed (soft)</strong> for weaving mesh, tying, bending and cold heading.</li>
  <li><strong>Cold drawn</strong> for springs and pins. State the lowest tensile strength you can accept.</li>
  <li><strong>Clean and bright</strong> for welding. Drawing grease left on the wire causes holes in the weld.</li>
</ul>

<h2>How many metres in a kilo</h2>
<p>For C-276, at 8.89 g/cm³:</p>
<?php ex_table(['Diameter', 'Length per kg', 'Typical use'], [
    ['0.25 mm', '2,290 m', 'Fine mesh and filters'],
    ['0.5 mm', '573 m', 'Mesh, small springs'],
    ['1.0 mm', '143 m', 'MIG welding, springs'],
    ['1.2 mm', '100 m', 'MIG welding'],
    ['1.6 mm', '56 m', 'TIG rods, MIG welding'],
    ['2.4 mm', '25 m', 'TIG rods'],
    ['3.2 mm', '14 m', 'TIG rods, pins'],
]); ?>

<h2>What moves the price</h2>
<ul>
  <li><strong>Molybdenum.</strong> C-276 holds about 16% and B-3 about 28%, so watch the <a href="/molybdenum-price">molybdenum price</a> as well as nickel.</li>
  <li><strong>Diameter.</strong> Fine wire goes through many more dies than thick wire.</li>
  <li><strong>Spools.</strong> One spool size for the whole order is cheaper to pack than several.</li>
  <li><strong>Heats.</strong> For a big welding job, ask for as few heats as possible. Each new heat can mean another test weld.</li>
</ul>

<h2>An enquiry we can price straight away</h2>
<p class="xi-note">Hastelloy C-276 wire, annealed, 0.25 mm, for woven mesh, 200 kg on 5 kg spools. Hastelloy C-22 welding wire, ERNiCrMo-10, 1.2 mm, 300 kg on 15 kg spools. CIF Rotterdam.</p>

<h2>Questions buyers ask</h2>
<?php ex_faq($faq); ?>
<?php ex_guide_cta('Get a bulk price for Hastelloy wire'); ?>
<?php ex_page_bottom();
