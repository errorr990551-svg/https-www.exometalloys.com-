<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_form_page([
    'slug' => 'hastelloy-c-4-pipes',
    'grade' => 'hastelloy-c-4',
    'name' => 'Hastelloy C-4 Pipe',
    'title' => 'Hastelloy C-4 Pipe (N06455, 2.4610): Sizes and Weights — EXOMET ALLOYS',
    'description' => 'Hastelloy C-4 seamless and welded pipe and tube, UNS N06455, W.Nr. 2.4610. ASTM B622, B619 and B626, sizes, weights and when to accept C-276 in its place.',
    'h1' => 'Hastelloy C-4 Pipe and Tube',
    'lead' => 'For reactors and lines that are welded, heat treated or kept hot for years. Known in Germany as 2.4610.',
    'text' => [
        'What makes C-4 pipe special' => '<p>Most nickel-molybdenum alloys form brittle particles when they stay between about 650 and 1,040 °C. C-4 was designed to avoid them. A clad steel vessel can go into the furnace for stress relief with its C-4 nozzles already welded on, and the nozzles keep their resistance.</p>',
        'Pipe, tube or capillary' => '<p>Plants order C-4 as pipe for product lines, as tube for heat exchangers and as thin tube for sampling. The standard changes with the form, so give both the form and the size.</p>',
        'When supply is tight' => '<p>Few mills keep C-4 pipe on the shelf. Ask for three prices at once: stock in the nearest size, a mill lot in the exact size, and C-276 as an alternative if your rules allow it.</p>',
    ],
    'sizes' => [
        'Seamless pipe and tube' => '3 to 600 mm outside, 0.5 to 30 mm wall, ASTM B622',
        'Welded pipe' => '6 to 200 mm outside, 0.35 to 6 mm wall, ASTM B619',
        'Welded tube' => 'ASTM B626',
        'Length' => '0.5 to 12 m',
    ],
    'weights' => [
        'pipe',
        [
            ['½ inch schedule 40S', 21.3, 2.77],
            ['1 inch schedule 10S', 33.4, 2.77],
            ['2 inch schedule 10S', 60.3, 2.77],
            ['4 inch schedule 10S', 114.3, 3.05],
            ['4 inch schedule 40S', 114.3, 6.02],
        ],
    ],
    'order' => 'Hastelloy C-4 seamless pipe, 2.4610, ASTM B622, 60.3 × 3.91 mm, 6 m lengths, 90 m, plus 12 elbows 90 degrees. CIF Hamburg.',
    'more' => ['nickel-alloy-pipes', 'nickel alloy pipe and tube'],
]);
