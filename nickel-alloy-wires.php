<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_page_top([
    'type' => 'CollectionPage',
    'slug' => 'nickel-alloy-wires',
    'parent' => ['Products', 'nickel-alloy'],
    'name' => 'Wires',
    'title' => 'Nickel Alloy Wire, Rod and Welding Consumables in Bulk — EXOMET ALLOYS',
    'description' => 'Nickel alloy wire, wire rod, welding wire and electrodes in Monel, Inconel, Incoloy and Hastelloy. Which product to order, packing and quantities in bulk.',
    'h1' => 'Nickel Alloy Wire and Welding Products',
    'lead' => 'Drawn wire, wire rod, welding wire and coated electrodes. Four products that look alike and are ordered in different ways.',
    'photo' => ['nickel-alloy-wire-spools-3', 'Spools, coils and rods of nickel alloy wire'],
]);
ex_group_cards('wires');
?>
<h2>Four products, four orders</h2>
<?php ex_table(['Product', 'You order by', 'Usual pack'], [
    ['<a href="/nickel-alloy-wire">Wire</a>', 'Alloy, diameter and tensile strength', 'Spools or coils'],
    ['<a href="/nickel-alloy-wire-rod">Wire rod</a>', 'Alloy, diameter and surface', 'Coils of about 100 kg'],
    ['<a href="/nickel-alloy-filler-metal">Welding wire</a>', 'AWS code and diameter', '15 kg spools or 5 kg tubes'],
    ['<a href="/nickel-alloy-welding-electrode">Electrodes</a>', 'AWS code and diameter', 'Sealed packs'],
]); ?>
<h2>Kilos, metres and spools</h2>
<p>Machines eat metres, but wire is sold in kilos. In Inconel 625, one kilo of 1.2 mm wire is about 105 metres and one kilo of 0.5 mm wire is about 600 metres. Work out the metres per shift first, and then choose the spool that lasts a full shift.</p>
<h2>Keeping lots apart</h2>
<p>All nickel alloy wires look the same once the label is gone. Ask for the heat number on the spool itself and not only on the box. In your store, keep one alloy per shelf. Mixed welding wire is a common cause of failed weld tests.</p>
<h2>Regular supply</h2>
<p>If you use a few hundred kilos every quarter, give us the yearly figure per diameter. We can then price one production lot with several delivery dates, and your weld tests stay valid for longer.</p>
<?php ex_page_end('nickel-alloy-wires', 'Send your list for a price');
