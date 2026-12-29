<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_page_top([
    'type' => 'CollectionPage',
    'slug' => 'nickel-alloy',
    'name' => 'Products',
    'title' => 'Nickel Alloy Products: Pipe, Bar, Sheet, Wire, Fittings — EXOMET ALLOYS',
    'description' => 'Nickel alloy pipe, tube, fittings, flanges, bar, sheet, plate, strip, wire and welding products from Mumbai, India. From 1 kg to bulk, price within 24 hours.',
    'h1' => 'Nickel Alloy Products',
    'lead' => 'Every form in one place, in Monel, Inconel, Incoloy, Hastelloy and more. Send one list, and get one offer and one set of certificates.',
    'photo' => ['nickel-alloy-tubes-and-sheet-12', 'Nickel alloy tube, bar and sheet side by side'],
]);
foreach (EX_PRODUCTS as $group => [$label]) {
    echo '<h2><a href="/nickel-alloy-' . $group . '">' . ex_h($label) . '</a></h2>';
    ex_group_cards($group);
}
?>
<h2>Made or cut to your drawing</h2>
<?php ex_link_cards([
    'forgings' => ['Forgings', 'Rings, discs, shafts and blocks'],
    'fasteners' => ['Fasteners', 'Bolts, studs, nuts and washers'],
    'valves' => ['Valves', 'Gate, globe, check and ball valves'],
    'gaskets' => ['Gaskets', 'Flat, spiral wound and ring joint'],
    'services' => ['Cutting and Machining', 'Blanks and finished parts'],
    'other-metals' => ['Other Metals', 'Stainless, duplex, titanium and more'],
]); ?>
<h2>How a bulk order runs</h2>
<ol>
  <li><strong>You send the list.</strong> A spreadsheet with item numbers works best.</li>
  <li><strong>We price it within 24 hours</strong> and mark every line that needs a question or a mill lot.</li>
  <li><strong>You confirm the inspection.</strong> TUV, SGS, Lloyd's, BV or DNV can visit before dispatch.</li>
  <li><strong>We test and pack.</strong> The chemistry of every lot is checked, and each piece can be traced to its certificate.</li>
</ol>
<p>Read more on <a href="/how-to-order">how to order</a>, or download the <a href="/catalogues">catalogues</a>.</p>
<?php ex_page_end('nickel-alloy', 'Send your list');
