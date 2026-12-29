<?php require_once dirname(__DIR__) . '/page.php'; ?>
<section class="ex-guide">
<h2>Which wire for which alloy</h2>
<?php ex_table(['Base metal', 'TIG and MIG wire (AWS A5.14)', 'Coated electrode (AWS A5.11)'], [
    ['<a href="/monel-400">Monel 400</a>', 'ERNiCu-7', 'ENiCu-7'],
    ['<a href="/inconel-600">Inconel 600</a>, <a href="/incoloy-800">Incoloy 800</a>', 'ERNiCr-3', 'ENiCrFe-3'],
    ['<a href="/inconel-625">Inconel 625</a>, <a href="/incoloy-825">Incoloy 825</a> and 926', 'ERNiCrMo-3', 'ENiCrMo-3'],
    ['<a href="/inconel-718">Inconel 718</a>', 'ERNiFeCr-2', 'Not usual. Weld with TIG'],
    ['<a href="/inconel-617">Inconel 617</a>, <a href="/incoloy-800ht">Incoloy 800HT</a>', 'ERNiCrCoMo-1', 'ENiCrCoMo-1'],
    ['<a href="/hastelloy-c-276">Hastelloy C-276</a>', 'ERNiCrMo-4', 'ENiCrMo-4'],
    ['<a href="/hastelloy-c-22">Hastelloy C-22</a>', 'ERNiCrMo-10', 'ENiCrMo-10'],
    ['<a href="/hastelloy-b-3">Hastelloy B-3</a>', 'ERNiMo-10', 'ENiMo-10'],
    ['Nickel 200 and 201', 'ERNi-1', 'ENi-1'],
]); ?>
<p>To join a nickel alloy to carbon steel or stainless steel, buyers usually stock two wires: ERNiCr-3 for hot service and ERNiCrMo-3 for corrosion. Your welding procedure has the final say.</p>
<h3>Buy by heat, not only by kilo</h3>
<p>On large projects, each new heat of wire can mean another test weld and more paperwork. Estimate the total for the job and ask for it from one heat, or as few as possible. AWS A5.01 has lot classes for this, so your inspector will know the wording. We send an EN 10204 3.1 certificate with the heat number, and the number should match the label on every box.</p>
<h3>How much to order</h3>
<p>Ask your welding engineer for the weight per joint, then multiply by the number of joints. Add for losses. With TIG rods, count on around 10% for stubs. With coated electrodes, a third or more goes to slag, spatter and stubs. MIG wire on spools wastes the least.</p>
<h3>Sizes and packing to put on the order</h3>
<?php ex_table(['Type', 'Common sizes', 'Tell us'], [
    ['TIG rod', '1.6, 2.0, 2.4 and 3.2 mm, 1 m long', 'Weight per tube, and stamping on each rod if required'],
    ['MIG wire', '0.8, 1.0, 1.2 and 1.6 mm', 'Spool size, layer winding, machine type'],
    ['Submerged-arc wire', '1.6, 2.4 and 3.2 mm', 'Coil size, and which flux you use'],
    ['Coated electrode', '2.5, 3.2 and 4.0 mm', 'Box weight, sealed or vacuum packed'],
]); ?>
<h3>Stockists and distributors</h3>
<p>If you resell, ERNiCrMo-3, ERNiCr-3 and ERNiCu-7 cover most of what customers ask for. Say if you need neutral labels, export cartons or small boxes. Keep electrodes in their sealed packs in a dry room, and re-dry opened ones as the maker's label says.</p>
<?php ex_guide_cta('Get a price for welding wire'); ?>
</section>
