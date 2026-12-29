<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_page_top([
    'type' => 'CollectionPage',
    'slug' => 'nickel-alloy-pipes',
    'parent' => ['Products', 'nickel-alloy'],
    'name' => 'Pipes & Tubes',
    'title' => 'Nickel Alloy Pipe and Tube: Seamless, Welded, Coiled — EXOMET ALLOYS',
    'description' => 'Seamless and welded nickel alloy pipe, capillary, coil tube and thick-walled pipe in Monel, Inconel, Incoloy and Hastelloy. Sizes, tests and bulk ordering.',
    'h1' => 'Nickel Alloy Pipe and Tube',
    'lead' => 'Five kinds of pipe and tube, from a 0.4 mm capillary to a 600 mm pipe.',
    'photo' => ['nickel-alloy-pipe-rack-2', 'Nickel alloy pipes on storage racks'],
]);
ex_group_cards('pipes');
?>
<h2>Which kind do you need?</h2>
<?php ex_table(['Your job', 'Ask for'], [
    ['Pressure, heat or strong acid', '<a href="/nickel-alloy-seamless-pipe-tube">Seamless pipe</a>'],
    ['Large diameter with a thin wall', '<a href="/nickel-alloy-welded-pipe-tube">Welded pipe</a>'],
    ['Heat exchanger bundle', 'Seamless or welded tube, by outside diameter and wall'],
    ['Long line without joints', '<a href="/nickel-alloy-coil-tube">Coil tube</a>'],
    ['Sensors and dosing', '<a href="/nickel-alloy-capillary-tube">Capillary tube</a>'],
    ['Rings, sleeves and couplings', '<a href="/nickel-alloy-thick-walled-pipe">Thick-walled pipe</a>'],
]); ?>
<h2>Tests to name on the order</h2>
<ul>
  <li><a href="/hydrostatic-testing">Water pressure test</a> shows that the pipe holds.</li>
  <li><a href="/eddy-current-testing">Eddy current test</a> finds small cracks and holes while the tube runs through a coil.</li>
  <li>Ultrasonic test looks through thick walls.</li>
  <li>Flattening and flaring tests show that the tube can be formed.</li>
</ul>
<p>The standard often lets the mill choose between a water test and an electric test. If your client wants one of them, or both, write it down.</p>
<h2>Heat exchanger tubes in quantity</h2>
<p>Order bundles by the piece and not by the metre: number of tubes, exact length with a plus tolerance, and any U-bends with their radius. Add a few spare tubes. A single tube damaged on site is cheap to replace only if it is already there.</p>
<?php ex_page_end('nickel-alloy-pipes', 'Send your list for a price');
