<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_form_page([
    'slug' => 'hastelloy-c-22-wires',
    'grade' => 'hastelloy-c-22',
    'name' => 'Hastelloy C-22 Wire',
    'title' => 'Hastelloy C-22 Wire and ERNiCrMo-10 Welding Wire — EXOMET ALLOYS',
    'description' => 'Hastelloy C-22 wire (N06022) for welding, mesh and springs. ERNiCrMo-10 MIG and TIG wire, sizes, metres per kilo and what to write on a bulk order.',
    'h1' => 'Hastelloy C-22 Wire',
    'lead' => 'Welding wire, mesh wire and spring wire in alloy C-22, for plants that handle chlorine and mixed acids.',
    'text' => [
        'Welding wire or plain wire' => '<p>Most C-22 wire is bought for welding, under the code ERNiCrMo-10. The same metal is drawn as plain wire for filters, demister pads and springs. Tell us which one you need, because the surface, the tolerance and the papers are different.</p>',
        'Why fabricators weld other alloys with it' => '<p>C-22 wire has more chromium than C-276 wire, so the weld stands up better where the liquid contains oxygen or chlorine. Many shops use it on C-276 plate and on 6% molybdenum stainless steel, and so keep only one wire in stock. Your welding procedure must allow it.</p>',
        'Mesh and demister pads' => '<ul><li>Give the wire diameter, the weave and the size of the pad.</li><li>Order soft, bright annealed wire. Hard wire breaks on knitting machines.</li><li>Ask for one heat per pad lot, so that the plant has one certificate to file.</li></ul>',
    ],
    'sizes' => [
        'Plain wire' => '0.05 to 15 mm',
        'MIG wire' => '0.5 to 1.6 mm on spools, ERNiCrMo-10',
        'TIG rod' => '1.6 to 6.4 mm, cut straight',
        'Wire rod' => '6 to 20 mm in coils',
        'Chemistry' => 'UNS N06022',
    ],
    'weights' => [
        'wire',
        [
            ['0.25 mm', 0.25],
            ['0.5 mm', 0.5],
            ['1.2 mm', 1.2],
            ['1.6 mm', 1.6],
            ['2.4 mm', 2.4],
        ],
    ],
    'order' => 'ERNiCrMo-10 MIG wire, AWS A5.14, 1.2 mm, 15 kg spools, 900 kg from one heat. C-22 mesh wire, annealed, 0.28 mm, 250 kg on 10 kg spools. CIF Rotterdam.',
    'more' => ['hastelloy-wire', 'Hastelloy wire'],
]);
