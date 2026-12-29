<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_form_page([
    'slug' => 'incoloy-800-wires',
    'grade' => 'incoloy-800',
    'name' => 'Incoloy 800 Wire',
    'title' => 'Incoloy 800 Wire (N08800): Sizes, Welding, Metres per kg — EXOMET ALLOYS',
    'description' => 'Incoloy 800 wire for furnace belts, mesh, hangers and springs. Which welding wire to use, sizes from 0.05 to 15 mm, metres per kilo and bulk packing.',
    'h1' => 'Incoloy 800 Wire',
    'lead' => 'Heat-resisting wire for conveyor belts, mesh, hangers and springs that work in hot air.',
    'text' => [
        'Where it is used' => '<p>Belt makers weave it for ovens and brazing furnaces. Heater makers use it for hooks and supports. It costs less than Inconel 600 wire, because about 40% of it is iron.</p>',
        '800, 800H or 800HT in wire' => '<p>For a belt or a basket below about 600 °C, plain 800 is right. For wire that carries load in a hotter furnace, ask for 800H with its coarser grain. In thin wire a coarse grain means only a few grains across the section, so discuss diameters below 1 mm with us first.</p>',
        'Which wire welds alloy 800' => '<p>Alloy 800 is not normally welded with wire of its own kind. ERNiCr-3 is the usual choice, and ERNiCrCoMo-1 is used for the highest heat. If you ask for “Incoloy 800 welding wire”, we will check with you which one you mean.</p>',
    ],
    'sizes' => [
        'Drawn wire' => '0.05 to 15 mm',
        'Wire rod' => '6 to 20 mm in coils',
        'Condition' => 'Annealed or cold drawn',
        'Chemistry' => 'UNS N08800, as in ASTM B408',
    ],
    'weights' => [
        'wire',
        [
            ['0.5 mm', 0.5],
            ['1.0 mm', 1],
            ['1.6 mm', 1.6],
            ['2.5 mm', 2.5],
            ['4.0 mm', 4],
        ],
    ],
    'order' => 'Incoloy 800 wire, annealed, 1.6 mm, for woven furnace belts, 2,000 kg in coils up to 80 kg. CIF Izmir.',
    'more' => ['nickel-alloy-wire', 'nickel alloy wire'],
]);
