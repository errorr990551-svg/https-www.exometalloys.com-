<?php require_once dirname(__DIR__) . '/page.php'; ?>
<section class="ex-guide">
<h2>How bulk buyers choose an Inconel grade</h2>
<p>“Inconel” on its own cannot be priced. The family has more than twenty alloys, and two of them can do opposite jobs. Start from the job and the grade usually picks itself.</p>
<?php ex_table(['The job', 'Grade to price', 'Why this one'], [
    ['Seawater, acids, weld overlay', '<a href="/inconel-625">625</a> (N06625)', 'Molybdenum and niobium stop pitting, and it is strong without heat treatment'],
    ['High load up to about 650 °C', '<a href="/inconel-718">718</a> (N07718)', 'Age-hardened. The usual choice for discs, bolts and tubing hangers'],
    ['Furnace parts in air', '<a href="/inconel-601">601</a> (N06601)', 'Aluminium helps the oxide skin stay on through heating and cooling'],
    ['Hot caustic soda, general heat service', '<a href="/inconel-600">600</a> (N06600)', 'High nickel resists chloride stress cracking'],
    ['High-purity water and steam', '<a href="/inconel-690">690</a> (N06690)', 'Nearly twice the chromium of 600'],
    ['Springs and seals that run hot', '<a href="/inconel-x-750">X-750</a> (N07750)', 'Keeps its spring force at temperature'],
    ['Loaded parts above 800 °C', '<a href="/inconel-617">617</a> (N06617)', 'Cobalt and molybdenum slow down creep'],
    ['Strong parts in sour wells', '<a href="/inconel-725">725</a> (N07725)', 'Close to 625 for corrosion, close to 718 for strength'],
]); ?>
<h3>Two details that stop a wrong delivery</h3>
<p><strong>625 has two conditions under one standard.</strong> Grade 1 is annealed and is normal for service below about 600 °C. Grade 2 is solution annealed at a higher temperature for creep service above that. An order that says only “ASTM B444” leaves the mill to choose.</p>
<p><strong>718 has several recipes.</strong> AMS 5662 bar arrives soft enough to machine, and you age it afterwards. AMS 5663 bar arrives already aged. Oilfield 718 follows API 6ACRA with a different heat treatment, so aircraft bar does not automatically qualify.</p>
<h3>Standards by form</h3>
<?php ex_table(['Form', '600 and 601', '625', '718'], [
    ['Seamless pipe and tube', 'ASTM B167', 'ASTM B444', 'ASTM B983'],
    ['Plate, sheet, <a href="/inconel-strip">strip</a>', 'ASTM B168', 'ASTM B443', 'ASTM B670'],
    ['Bar', 'ASTM B166', 'ASTM B446', 'ASTM B637'],
    ['Forgings', 'ASTM B564 (600)', 'ASTM B564', 'ASTM B637'],
    ['Welding wire', 'ERNiCr-3 (600), ERNiCrFe-11 (601)', 'ERNiCrMo-3', 'ERNiFeCr-2'],
]); ?>
<h3>Planning a large Inconel order</h3>
<ul>
  <li>Ask for all pieces of one size from one heat. You file one certificate and test one set of welds.</li>
  <li>For repeat work, send the yearly weight with the first lot. A mill run needs a minimum weight, and your forecast may reach it.</li>
  <li>Both 625 and 718 contain niobium and molybdenum, so their price does not follow nickel alone.</li>
  <li>Truck and container planning: 2 inch schedule 40 pipe in 625 is about 5.8 kg a metre. A 100 mm bar in 718 is about 64 kg a metre.</li>
</ul>
<?php ex_guide_cta('Get a bulk price for Inconel'); ?>
</section>
