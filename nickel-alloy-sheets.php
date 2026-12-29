<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_page_top([
    'type' => 'CollectionPage',
    'slug' => 'nickel-alloy-sheets',
    'parent' => ['Products', 'nickel-alloy'],
    'name' => 'Sheets',
    'title' => 'Nickel Alloy Sheet, Plate, Coil and Strip in Bulk — EXOMET ALLOYS',
    'description' => 'Flat nickel alloys in Monel, Inconel, Incoloy and Hastelloy from 0.05 mm strip to 100 mm plate. How sheet, plate, coil and strip differ, and how to buy.',
    'h1' => 'Nickel Alloy Sheet, Plate, Coil and Strip',
    'lead' => 'Flat metal from 0.05 to 100 mm thick, as single sheets, full coils, narrow strip or cut blanks.',
    'photo' => ['nickel-alloy-plates-4', 'Nickel alloy plates on a pallet'],
]);
ex_group_cards('sheets');
?>
<h2>Sheet, plate, coil or strip</h2>
<?php ex_table(['Name', 'Thickness', 'How it arrives', 'Usual buyer'], [
    ['<a href="/nickel-alloy-sheet">Sheet</a>', '0.1 to 5 mm', 'Flat, on pallets', 'Fabricators, duct and lining shops'],
    ['<a href="/nickel-alloy-plate">Plate</a>', '2.5 to 100 mm', 'Flat, hot rolled', 'Vessel and flange makers'],
    ['<a href="/nickel-alloy-coil">Coil</a>', '0.1 to 5 mm', 'Full width, rolled up', 'Tube mills and roll formers'],
    ['<a href="/nickel-alloy-strip">Strip</a>', '0.05 to 3 mm', 'Narrow, rolled up', 'Spring, bellows and stamping shops'],
]); ?>
<h2>How flat is flat?</h2>
<p>The normal tolerance allows a sheet to wave by several millimetres. That is fine for a tank and useless for a laser table with a tight nozzle gap. If flatness matters, say what machine the sheet goes into, or name the largest gap under a straight edge.</p>
<h2>One order for several shops</h2>
<p>Fabricators often split a job between two or three workshops. We can pack and mark the plates per workshop, with a copy of the certificate in each case. Give the split when you ask for the price, because cutting and packing are planned together.</p>
<h2>Lining a tank or duct</h2>
<p>For thin linings, order sheets with the longest length your crew can lift. Fewer sheets mean fewer welds, and each metre of weld on a 1.6 mm lining costs more than the metal under it.</p>
<?php ex_page_end('nickel-alloy-sheets', 'Send your list for a price');
