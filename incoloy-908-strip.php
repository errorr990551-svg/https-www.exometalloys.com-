<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_form_page([
    'slug' => 'incoloy-908-strip',
    'grade' => 'incoloy-908',
    'name' => 'Incoloy 908 Strip',
    'title' => 'Incoloy 908 Strip (N09908) for Superconductor Jackets — EXOMET ALLOYS',
    'description' => 'Incoloy 908 strip, UNS N09908, ASTM B872. Low-expansion, high-strength strip for superconducting magnets. Sizes, heat treatment warning and small lots.',
    'h1' => 'Incoloy 908 Strip',
    'lead' => 'Low-expansion strip that turns very strong after ageing, made for the jackets of superconducting cables.',
    'text' => [
        'Who buys it' => '<p>Magnet laboratories, fusion projects and makers of precision parts. Orders are usually small, the tests are many, and the delivery date hangs on a project plan. Send that plan with the enquiry.</p>',
        'Buy it soft, age it later' => '<p>Strip is formed and welded in the annealed condition. The ageing step normally runs together with the heat treatment of the superconductor, so the jacket reaches full strength at the end. Ask for test pieces from the same coil, and age them with your parts.</p>',
        'Papers for research buyers' => '<ul><li>Chemistry with cobalt shown, if the part will see neutrons</li><li>Strength before and after ageing</li><li>Oxygen limit of the furnace gas in your own procedure, because air between 500 and 800 °C can crack stressed parts</li></ul>',
    ],
    'sizes' => [
        'Thickness' => '0.05 to 3 mm',
        'Width' => '5 to 200 mm',
        'Standard' => 'ASTM B872, UNS N09908',
        'Smallest order' => '1 kg',
    ],
    'weights' => [
        'width',
        [
            ['0.5 × 50 mm', 50, 0.5],
            ['1.0 × 50 mm', 50, 1],
            ['2.0 × 100 mm', 100, 2],
            ['3.0 × 150 mm', 150, 3],
        ],
    ],
    'order' => 'Incoloy 908 strip, ASTM B872, annealed, 1.0 × 60 mm, 120 kg, with 6 tensile test pieces from the same coil. By air to Geneva.',
    'more' => ['incoloy-strip', 'Incoloy strip'],
]);
