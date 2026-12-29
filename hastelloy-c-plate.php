<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_form_page([
    'slug' => 'hastelloy-c-plate',
    'grade' => 'hastelloy-c-276',
    'name' => 'Hastelloy C Plate',
    'title' => 'Hastelloy C Plate: C-276, C-22 and C-4 to ASTM B575 — EXOMET ALLOYS',
    'description' => 'Hastelloy C plate and sheet for vessels, linings and tube sheets. How C-276, C-22, C-4 and C-2000 differ, weights per square metre and bulk ordering.',
    'h1' => 'Hastelloy C Plate and Sheet',
    'lead' => '“Hastelloy C” on a drawing can mean five alloys today. This page helps you order the right plate the first time.',
    'text' => [
        'What to order when the drawing says Hastelloy C' => '<p>The first alloy C is no longer rolled as plate. New orders use one of its successors, all to ASTM B575:</p><ul><li><a href="/hastelloy-c-276">C-276</a> (N10276): the normal replacement.</li><li><a href="/hastelloy-c-22">C-22</a> (N06022): better with chlorine and oxidising acid.</li><li><a href="/hastelloy-c-4">C-4</a> (N06455): stable when welded and heat treated.</li><li><a href="/hastelloy-c-2000">C-2000</a> (N06200): for plants that switch between acids.</li></ul><p>Ask the owner of the drawing to confirm the UNS number before you buy.</p>',
        'Thick vessel or thin lining' => '<p>Below about 10 mm, solid plate is normal. For a thicker wall, compare it with clad steel plate, or with thin sheet welded inside a steel vessel. The lining needs the least alloy, but every seam must be tested for leaks.</p>',
        'Cutting and forming' => '<ul><li>Cut with water jet, or grind off the edge after plasma.</li><li>Bend cold and slowly. These alloys spring back more than stainless steel.</li><li>After heavy forming, the part must be annealed and cooled fast. Plan it before you weld.</li></ul>',
    ],
    'sizes' => [
        'Plate' => '2.5 to 100 mm thick, up to 2 × 6 m, ASTM B575',
        'Sheet' => '0.1 to 5 mm thick, up to 1 × 6 m, ASTM B575',
        'Cut parts' => 'Rings, discs and tube sheet blanks to your drawing',
    ],
    'weights' => [
        'sheet',
        [
            ['2 mm', 2],
            ['5 mm', 5],
            ['10 mm', 10],
            ['20 mm', 20],
        ],
    ],
    'order' => 'Hastelloy C-276 plate, ASTM B575, 10 × 2,000 × 6,000 mm, 5 plates, and 16 mm, 3 plates, ultrasonic tested, EN 10204 3.1. CIF Mumbai.',
    'more' => ['nickel-alloy-plate', 'nickel alloy plate'],
]);
