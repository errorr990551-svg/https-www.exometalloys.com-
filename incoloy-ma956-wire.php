<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_form_page([
    'slug' => 'incoloy-ma956-wire',
    'grade' => 'incoloy-ma956',
    'name' => 'Incoloy MA956 Wire',
    'title' => 'Incoloy MA956 Wire (S67956): What Buyers Can Still Get — EXOMET ALLOYS',
    'description' => 'Incoloy MA956 wire and rod, UNS S67956, for burners and furnace parts up to about 1,300 °C. Availability, equal alloys, handling and how to ask for a price.',
    'h1' => 'Incoloy MA956 Wire',
    'lead' => 'Oxide-strengthened iron alloy for thin parts close to 1,300 °C. Hard to find today, so read this before you design it in.',
    'text' => [
        'Can it still be bought?' => '<p>The first maker of this alloy has stopped producing it. What is on the market is remaining stock, or similar metal from a few powder makers. We search on request and tell you openly if we find nothing.</p>',
        'What could take its place' => '<ul><li><strong>Similar oxide-strengthened alloys</strong>, if the part carries load above 1,200 °C.</li><li><strong>Iron-chromium-aluminium heating wire</strong>, if it only has to survive the heat.</li><li><a href="/inconel-602ca">Inconel 602CA</a>, if 1,200 °C is the limit and the part must be welded.</li></ul>',
        'Working with the wire' => '<p>It is brittle when cold. Warm it to about 100 to 200 °C before you bend it. Do not melt it when joining, because the oxide powder floats out and the joint loses its strength. Clamp, rivet or resistance-weld it.</p>',
    ],
    'sizes' => [
        'Form' => 'Wire and thin rod, as available',
        'Chemistry' => 'UNS S67956',
        'What we need' => 'Diameter, length, temperature and whether an equal alloy is allowed',
    ],
    'weights' => [
        'wire',
        [
            ['0.5 mm', 0.5],
            ['1.0 mm', 1],
            ['2.0 mm', 2],
            ['3.0 mm', 3],
        ],
    ],
    'order' => 'Incoloy MA956 wire or equal, 2.0 mm, 300 m, for thermocouple supports at 1,250 °C in air. Please offer what is in stock. By air to Boston.',
    'more' => ['nickel-alloy-wire', 'nickel alloy wire'],
]);
