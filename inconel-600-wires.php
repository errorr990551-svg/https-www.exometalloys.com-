<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_form_page([
    'slug' => 'inconel-600-wires',
    'grade' => 'inconel-600',
    'name' => 'Inconel 600 Wire',
    'title' => 'Inconel 600 Wire (N06600): Lockwire, Springs, Mesh — EXOMET ALLOYS',
    'description' => 'Inconel 600 wire for lockwire, springs, mesh and thermocouple parts. ASTM B166, sizes 0.05 to 15 mm, metres per kilo, tempers and bulk packing.',
    'h1' => 'Inconel 600 Wire',
    'lead' => 'The all-round heat-resisting wire: lockwire, springs, brushes, mesh and thermocouple parts.',
    'text' => [
        'Four common jobs' => '<ul><li><strong>Lockwire:</strong> soft wire, usually 0.5 to 1.6 mm, that is twisted by hand on hot bolts.</li><li><strong>Springs:</strong> cold-drawn wire for use up to about 350 °C.</li><li><strong>Mesh and belts:</strong> soft wire for heat treatment and brazing.</li><li><strong>Brushes and seals:</strong> fine crimped wire.</li></ul>',
        'Pick the temper' => '<p>Annealed wire can be twisted many times. Spring-temper wire has a tensile strength above about 1,000 MPa and breaks if you twist it like lockwire. The two look alike on the spool, so check the label and the certificate.</p>',
        'Wire for welding alloy 600' => '<p>Use ERNiCr-3, not plain 600 wire. It contains niobium and manganese, which stop the weld from cracking.</p>',
    ],
    'sizes' => [
        'Drawn wire' => '0.05 to 15 mm, ASTM B166',
        'Wire rod' => '6 to 20 mm in coils',
        'Condition' => 'Annealed, quarter-hard, half-hard or spring temper',
    ],
    'weights' => [
        'wire',
        [
            ['0.3 mm', 0.3],
            ['0.5 mm', 0.5],
            ['0.8 mm', 0.8],
            ['1.2 mm', 1.2],
            ['2.0 mm', 2],
        ],
    ],
    'order' => 'Inconel 600 wire, ASTM B166, annealed, 0.81 mm, lockwire on 0.45 kg cans, 500 cans. CIF Dubai.',
    'more' => ['nickel-alloy-wire', 'nickel alloy wire'],
]);
