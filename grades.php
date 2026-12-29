<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_page_top([
    'type' => 'CollectionPage',
    'slug' => 'grades',
    'name' => 'Alloy Grades',
    'title' => 'Alloy Grades: Monel, Inconel, Incoloy, Hastelloy, Stellite — EXOMET ALLOYS',
    'description' => 'All 80 Monel, Inconel, Incoloy, Hastelloy and Stellite grades we supply, with UNS and W.Nr. numbers and usual jobs. Also Nimonic, Nitronic, pure nickel and Invar.',
    'h1' => 'Alloy Grades',
    'lead' => 'Find your alloy by name, UNS or W.Nr. number. Every grade has its own page with composition, standards, weights and buying notes.',
]);
?>
<h2>Start from your problem</h2>
<?php ex_table(['What the metal must survive', 'Look at first'], [
    ['Seawater', '<a href="/monel-400">Monel 400</a>, <a href="/inconel-625">Inconel 625</a>, <a href="/incoloy-926">Incoloy 926</a>'],
    ['Strong acids', '<a href="/hastelloy-c-276">Hastelloy C-276</a>, <a href="/hastelloy-b-3">Hastelloy B-3</a>, <a href="/incoloy-825">Incoloy 825</a>'],
    ['Hot air up to 1,200 °C', '<a href="/inconel-601">Inconel 601</a>, <a href="/inconel-602ca">Inconel 602CA</a>'],
    ['Pressure at red heat', '<a href="/incoloy-800ht">Incoloy 800HT</a>, <a href="/inconel-617">Inconel 617</a>'],
    ['High load', '<a href="/inconel-718">Inconel 718</a>, <a href="/monel-k-500">Monel K-500</a>, <a href="/incoloy-925">Incoloy 925</a>'],
    ['Rubbing and grit', '<a href="/stellite-6">Stellite 6</a>, <a href="/stellite-12">Stellite 12</a>'],
]); ?>
<p class="xi-links"><?php foreach (array_keys(EX_GRADES) as $family) { echo '<a href="#' . strtolower($family) . '">' . $family . '</a> '; } ?><a href="/nimonic">Nimonic</a> <a href="/nitronic">Nitronic</a> <a href="/pure-nickel">Pure nickel</a> <a href="/precision">Invar</a> <a href="/other-metals">Other metals</a></p>
<?php
foreach (array_keys(EX_GRADES) as $family) {
    echo '<h2 id="' . strtolower($family) . '">' . $family . '</h2>';
    ex_family_table($family);
    echo '<p><a href="/' . strtolower($family) . '">How to choose and buy ' . $family . '</a></p>';
}
?>
<h2>Trade names and numbers</h2>
<p>Monel, Inconel and Incoloy are trademarks of Special Metals Corporation, Hastelloy is a trademark of Haynes International, and Stellite is a trademark of Kennametal. We are an independent supplier and use the names only to describe the alloy. On an order, write the UNS or W.Nr. number: it fixes the chemistry whoever made the metal.</p>
<?php ex_page_end('grades', 'Get a price for your grade');
