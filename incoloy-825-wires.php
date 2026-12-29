<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_form_page([
    'slug' => 'incoloy-825-wires',
    'grade' => 'incoloy-825',
    'name' => 'Incoloy 825 Wire',
    'title' => 'Incoloy 825 Wire (N08825) for Mesh, Springs and Slickline — EXOMET ALLOYS',
    'description' => 'Incoloy 825 wire for filters, mesh, springs and well service. ASTM B425, sizes 0.05 to 15 mm, metres per kilo and the welding wire used with alloy 825.',
    'h1' => 'Incoloy 825 Wire',
    'lead' => 'Corrosion-resisting wire for sour gas, sulphuric acid and seawater service.',
    'text' => [
        'Typical orders' => '<ul><li>Woven mesh and wedge wire for sand screens and filters</li><li>Springs and clips in acid pumps</li><li>Tie wire and lockwire on offshore equipment</li></ul>',
        'Strength comes from drawing' => '<p>Heat treatment cannot harden 825, so the drawing plan sets the strength. Soft wire has a tensile strength of about 600 to 700 MPa. Hard-drawn wire can reach about twice that, but it bends less. Send the range you need and the smallest bend.</p>',
        'Welding alloy 825' => '<p>The usual wire is ERNiCrMo-3, the 625 type. Its weld is stronger than the 825 around it and resists pitting better, so the seam is not the weak point. A matching wire, ERNiFeCr-1, exists for cases where the weld must have the same chemistry.</p>',
    ],
    'sizes' => [
        'Drawn wire' => '0.05 to 15 mm, ASTM B425',
        'Wire rod' => '6 to 20 mm in coils',
        'Condition' => 'Annealed, or cold drawn to a tensile range',
    ],
    'weights' => [
        'wire',
        [
            ['0.2 mm', 0.2],
            ['0.5 mm', 0.5],
            ['1.0 mm', 1],
            ['2.0 mm', 2],
            ['3.0 mm', 3],
        ],
    ],
    'order' => 'Incoloy 825 wire, ASTM B425, annealed, 0.50 mm, on 10 kg spools, 700 kg, for woven filter mesh. By air to Oslo.',
    'more' => ['nickel-alloy-wire', 'nickel alloy wire'],
]);
