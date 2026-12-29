<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_form_page([
    'slug' => 'monel-k-500-plate',
    'grade' => 'monel-k-500',
    'name' => 'Monel K-500 Plate',
    'title' => 'Monel K-500 Plate (N05500): Condition, Weight, Blanks — EXOMET ALLOYS',
    'description' => 'Monel K-500 plate and cut blanks, UNS N05500, W.Nr. 2.4375. Annealed or aged, weights per square metre, machining notes and when a forging is cheaper.',
    'h1' => 'Monel K-500 Plate',
    'lead' => 'Strong, non-magnetic plate for seawater parts that would bend or wear in Monel 400.',
    'text' => [
        'Is plate really what you need?' => '<p>K-500 is mainly made as bar, and plate is less common. Before you wait for a mill lot, check the shape. Rings and discs can be cut from forged blocks, and narrow parts from <a href="/nickel-alloy-flat-bar">flat bar</a>. Send the drawing, and we price the quickest route.</p>',
        'Machine first, then harden' => '<p>Rough-machine the plate soft, age it in a furnace at about 600 °C, and finish it to size. Parts shrink very slightly during ageing, so leave a little stock on fits. Welding must also be done before the final ageing.</p>',
        'Good uses for plate' => '<ul><li>Wear plates and scraper blades</li><li>Instrument parts for ships and drilling tools that must not disturb a compass</li><li>Valve gates and pump plates</li></ul>',
    ],
    'sizes' => [
        'Plate' => '2.5 to 100 mm thick, up to 2 × 6 m, depending on the mill',
        'Cut blanks' => 'To drawing, water-jet cut or sawn',
        'Condition' => 'Annealed, or annealed and aged',
        'Chemistry' => 'UNS N05500, W.Nr. 2.4375',
    ],
    'weights' => [
        'sheet',
        [
            ['5 mm', 5],
            ['10 mm', 10],
            ['20 mm', 20],
            ['40 mm', 40],
        ],
    ],
    'order' => 'Monel K-500 plate, UNS N05500, annealed, 20 mm, cut to 300 × 450 mm, 60 blanks, heat number on each. CIF Aberdeen.',
    'more' => ['nickel-alloy-plate', 'nickel alloy plate'],
]);
