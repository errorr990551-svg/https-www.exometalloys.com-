<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_form_page([
    'slug' => 'inconel-625-wires',
    'grade' => 'inconel-625',
    'name' => 'Inconel 625 Wire',
    'title' => 'Inconel 625 Wire and ERNiCrMo-3 Welding Wire in Bulk — EXOMET ALLOYS',
    'description' => 'Inconel 625 wire: ERNiCrMo-3 for welding and overlay, spring wire, armour wire and mesh. Sizes, metres per kilo, deposit planning and bulk packing.',
    'h1' => 'Inconel 625 Wire',
    'lead' => 'ERNiCrMo-3 for welding and overlay, plus plain wire for springs, mesh and cable armour in seawater.',
    'text' => [
        'Overlay: how many kilos?' => '<p>To cover one square metre with a 3 mm layer you need about 25 kg of metal in the weld, plus about 5% for waste. Two passes are common, because the first one mixes with the steel below. For a clad pipe or vessel project, send the area and the thickness, and we work out the weight with you.</p>',
        'MIG, TIG or hot wire' => '<ul><li><strong>MIG:</strong> 1.0 to 1.2 mm on 15 kg spools, layer wound.</li><li><strong>Hot-wire TIG overlay:</strong> 1.0 to 1.2 mm with a very clean surface, since grease makes pores.</li><li><strong>Hand TIG:</strong> cut rods of 1.6 to 3.2 mm, with the code stamped on each rod.</li></ul>',
        'Plain 625 wire' => '<p>Springs, mesh and armour wire are drawn from the same alloy, but they are ordered by strength and not by an AWS code. Hard-drawn 625 stays non-magnetic and does not rust in seawater, which is why cable makers choose it.</p>',
    ],
    'sizes' => [
        'MIG wire' => '0.5 to 1.6 mm, AWS A5.14 ERNiCrMo-3',
        'TIG rod' => '1.6 to 6.4 mm, cut straight',
        'Plain wire' => '0.05 to 15 mm, annealed or hard drawn',
        'Wire rod' => '6 to 20 mm in coils',
    ],
    'weights' => [
        'wire',
        [
            ['0.8 mm', 0.8],
            ['1.0 mm', 1],
            ['1.2 mm', 1.2],
            ['1.6 mm', 1.6],
            ['2.4 mm', 2.4],
        ],
    ],
    'order' => 'ERNiCrMo-3 wire, AWS A5.14, 1.14 mm, for hot-wire overlay, 15 kg spools, iron 1% max, 4,000 kg from at most two heats. CIF Batam.',
    'more' => ['nickel-alloy-filler-metal', 'nickel alloy welding wire'],
]);
