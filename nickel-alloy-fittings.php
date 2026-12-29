<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_page_top([
    'type' => 'CollectionPage',
    'slug' => 'nickel-alloy-fittings',
    'parent' => ['Products', 'nickel-alloy'],
    'name' => 'Fittings',
    'title' => 'Nickel Alloy Pipe Fittings and Flanges for Bulk Orders — EXOMET ALLOYS',
    'description' => 'Elbows, tees, reducers, caps and flanges in Monel, Inconel, Incoloy and Hastelloy, ½ to 48 inch. Standards, how to write the list and what to check.',
    'h1' => 'Nickel Alloy Pipe Fittings and Flanges',
    'lead' => 'Everything that joins, turns, splits or closes a pipe, from ½ to 48 inch, in the same alloy as your pipe.',
    'photo' => ['nickel-alloy-fittings-7', 'Nickel alloy elbows, tees and reducers'],
]);
ex_group_cards('fittings');
?>
<h2>Three ways to join</h2>
<?php ex_table(['Joint', 'Usual sizes', 'Size standard', 'Good for'], [
    ['Butt weld', '½ to 48 inch', 'ASME B16.9', 'Pressure lines that will be X-rayed'],
    ['Socket weld or thread', '½ to 4 inch', 'ASME B16.11', 'Small lines and instrument connections'],
    ['Flange', '½ to 48 inch', 'ASME B16.5, B16.47', 'Joints that must open again'],
]); ?>
<h2>What the marking tells you</h2>
<p>Fittings to ASTM B366 are stamped with a class. WPNC, for example, is Monel 400 and WPNCMC is Inconel 625. After the class comes a letter. S means seamless, W means welded, and WX means welded with every seam X-rayed. If your project needs X-rayed seams, order the class and not only the size.</p>
<h2>Writing a list that gets one answer</h2>
<ul>
  <li>One line per item: type, size, schedule or class, alloy, standard, pieces.</li>
  <li>Use the same schedule as the pipe.</li>
  <li>For reducing parts, give the large size first.</li>
  <li>Add flanges, <a href="/gaskets">gaskets</a> and <a href="/fasteners">bolts</a>, so that the whole line comes from one source.</li>
</ul>
<h2>Small numbers in a rare alloy</h2>
<p>A single elbow in a rare alloy may need its own mould and heat treatment. For one to five pieces, ask if the part can be machined from bar or welded from pipe segments. It is often quicker, and your engineer can check if the pressure allows it.</p>
<?php ex_page_end('nickel-alloy-fittings', 'Send your list for a price');
