<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_form_page([
    'slug' => 'incoloy-864-strip',
    'grade' => 'incoloy-864',
    'name' => 'Incoloy 864 Strip',
    'title' => 'Incoloy 864 Strip (S35135) for Exhaust Bellows and Couplings — EXOMET ALLOYS',
    'description' => 'Incoloy 864 strip, UNS S35135, for flexible exhaust couplings, bellows and EGR tubes. Thickness, width, coil weights and what bellows makers should order.',
    'h1' => 'Incoloy 864 Strip',
    'lead' => 'Strip for exhaust bellows and flexible couplings that face road salt, heat and vibration on the same day.',
    'text' => [
        'Why car makers moved to 864' => '<p>Stainless 321 bellows can fail from salt long before the car is old. Alloy 864 adds more than 4% molybdenum against salt pits, and enough nickel to stop stress cracking. It costs less than Inconel 625, so it fills the gap between the two.</p>',
        'What a bellows line needs' => '<ul><li>Thickness held to a few hundredths of a millimetre, since thin spots crack first</li><li>A fine, even grain, usually given as an ASTM grain number</li><li>Soft temper with a good stretch value</li><li>Edges without burr for laser or TIG tube welding</li></ul>',
        'From sample to series' => '<p>Start with one or two coils for forming trials and cycle tests. Then send the yearly tonnes with the coil size your tube mill takes. A steady plan matters more than one large order, because the mill rolls this grade in campaigns.</p>',
    ],
    'sizes' => [
        'Thickness' => '0.05 to 3 mm',
        'Width' => '5 to 200 mm',
        'Standard' => 'ASTM A240, UNS S35135',
        'Edge' => 'Slit, or deburred on request',
    ],
    'weights' => [
        'width',
        [
            ['0.20 × 100 mm', 100, 0.2],
            ['0.30 × 150 mm', 150, 0.3],
            ['0.50 × 200 mm', 200, 0.5],
            ['1.0 × 200 mm', 200, 1],
        ],
    ],
    'order' => 'Incoloy 864 strip, ASTM A240 S35135, annealed, 0.25 × 178 mm, slit edge, coils up to 400 kg, 6 tonnes a year in quarterly lots. CIF Gdansk.',
    'more' => ['incoloy-strip', 'Incoloy strip'],
]);
