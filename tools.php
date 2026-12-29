<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_page_top([
    'type' => 'CollectionPage',
    'slug' => 'tools',
    'name' => 'Tools',
    'title' => 'Tools for Buyers: Weight, Grade Comparison, Price Guide — EXOMET ALLOYS',
    'description' => 'Free tools for alloy buyers: weight calculator for pipe, bar, sheet and wire, grade comparison for 80 alloys, a guide to nickel alloy prices and catalogues.',
    'h1' => 'Tools for Buyers',
    'lead' => 'Work out the weight, compare two grades and see what stands behind a price, before you send the enquiry.',
]);
ex_link_cards([
    'nickel-alloy-weight-calculator' => ['Weight Calculator', 'Pipe, bar, sheet and wire in any alloy, with pipe sizes built in'],
    'nickel-alloy-grades-comparison' => ['Grade Comparison', 'Two alloys next to each other, or all 80 in one table'],
    'nickel-price' => ['How Prices Are Made', 'What moves the price of a nickel alloy'],
    'catalogues' => ['Catalogues', 'PDF files with grades, sizes and standards'],
    'how-to-order' => ['How to Order', 'What to send and what happens next'],
    'grades' => ['List of Grades', 'Find an alloy by UNS or W.Nr. number'],
]);
?>
<h2>Useful conversions</h2>
<?php ex_table(['From', 'To', 'Do this'], [
    ['Inches', 'Millimetres', '× 25.4'],
    ['Feet', 'Metres', '× 0.3048'],
    ['Pounds', 'Kilos', '× 0.4536'],
    ['ksi (strength)', 'MPa', '× 6.895'],
    ['psi (pressure)', 'bar', '÷ 14.5'],
    ['°F', '°C', '− 32, then ÷ 1.8'],
    ['lb/in³ (density)', 'g/cm³', '× 27.68'],
]); ?>
<?php ex_page_end('tools', 'Send your list for a price');
