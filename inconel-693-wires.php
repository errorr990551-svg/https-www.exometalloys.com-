<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_form_page([
    'slug' => 'inconel-693-wires',
    'grade' => 'inconel-693',
    'name' => 'Inconel 693 Wire',
    'title' => 'Inconel 693 Wire and ERNiCrFeAl-1 for Metal Dusting — EXOMET ALLOYS',
    'description' => 'Inconel 693 wire, UNS N06693, and ERNiCrFeAl-1 welding wire for syngas and reformer plants. Sizes, welding notes, metres per kilo and small lots.',
    'h1' => 'Inconel 693 Wire',
    'lead' => 'Wire for plants where carbon-rich gas eats ordinary alloys. Used for welding 693 tube and for overlay on other metals.',
    'text' => [
        'Two reasons to buy it' => '<p>The first is to join 693 tube and plate with a weld that resists metal dusting as well as the pipe does. The second is to protect a cheaper alloy by welding a layer of 693 on the face that meets the gas.</p>',
        'Notes for the weld shop' => '<ul><li>Clean the joint to bright metal. The aluminium in this alloy forms a tough skin.</li><li>Use argon of high purity, and shield the root as well.</li><li>Keep the heat low and brush between passes.</li><li>Test one joint before the wire for the whole job arrives.</li></ul>',
        'Plan ahead' => '<p>This wire is made in few places and in small lots. For a turnaround, order it when you order the tubes. If the wire is late, finished tubes will wait on the floor.</p>',
    ],
    'sizes' => [
        'MIG wire' => '0.5 to 1.6 mm, ERNiCrFeAl-1',
        'TIG rod' => '1.6 to 6.4 mm',
        'Plain wire' => '0.05 to 15 mm, ASTM B166',
        'Wire rod' => '6 to 20 mm in coils of about 100 kg',
    ],
    'weights' => [
        'wire',
        [
            ['1.0 mm', 1],
            ['1.2 mm', 1.2],
            ['1.6 mm', 1.6],
            ['2.4 mm', 2.4],
            ['3.2 mm', 3.2],
        ],
    ],
    'order' => 'ERNiCrFeAl-1 TIG rod, AWS A5.14, 2.4 × 1,000 mm, 80 kg, plus MIG wire 1.2 mm, 150 kg, same heat. CIF Al Jubail.',
    'more' => ['nickel-alloy-filler-metal', 'nickel alloy welding wire'],
]);
