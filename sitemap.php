<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';
ex_page_top([
    'slug' => 'sitemap',
    'name' => 'Sitemap',
    'title' => 'Sitemap: All Pages — EXOMET ALLOYS',
    'description' => 'Every page of the EXOMET ALLOYS website: alloy grades, pipe, fittings, bar, sheet, wire, industries, tools and company information.',
    'h1' => 'All Pages',
    'lead' => 'A simple list of everything on this website.',
]);

$exLists = ['Company' => ['' => 'Home', 'about-us' => 'About Us', 'how-to-order' => 'How to Order', 'services' => 'Services', 'catalogues' => 'Catalogues', 'contact-us' => 'Contact Us', 'privacy-policy' => 'Privacy Policy', 'disclaimer' => 'Disclaimer']];
$exLists['Products'] = ['nickel-alloy' => 'All Products'];
foreach (EX_PRODUCTS as $group => [$label, $items]) {
    $exLists['Products']["nickel-alloy-$group"] = $label;
    foreach ($items as $type => $name) {
        $exLists['Products']["nickel-alloy-$type"] = $name;
    }
}
$exLists['Products'] += ['forgings' => 'Forgings', 'fasteners' => 'Fasteners', 'valves' => 'Valves', 'gaskets' => 'Gaskets', 'other-metals' => 'Other Metals', 'hastelloy-wire' => 'Hastelloy Wire', 'inconel-strip' => 'Inconel Strip', 'incoloy-strip' => 'Incoloy Strip'];
foreach (EX_FORM_BUYING as $pages) {
    $exLists['Products'] += $pages;
}
foreach (EX_GRADES as $family => $codes) {
    $exLists[$family] = [strtolower($family) => "$family Overview"];
    foreach ($codes as $code) {
        $exLists[$family][strtolower("$family-$code")] = "$family $code";
    }
}
$exLists['Other Alloys'] = ['grades' => 'All Alloy Grades', 'nimonic' => 'Nimonic', 'nitronic' => 'Nitronic', 'pure-nickel' => 'Pure Nickel', 'precision' => 'Invar 36'];
$exLists['Industries'] = ['solutions' => 'All Industries'] + array_map(fn(array $i): string => $i[0], EX_INDUSTRIES);
$exLists['Tools and Testing'] = ['tools' => 'All Tools', 'nickel-alloy-weight-calculator' => 'Weight Calculator', 'nickel-alloy-grades-comparison' => 'Grade Comparison', 'nickel-price' => 'How Prices Are Made', 'hydrostatic-testing' => 'Hydrostatic Testing', 'eddy-current-testing' => 'Eddy Current Testing'];

foreach ($exLists as $title => $links) {
    echo '<h2>' . ex_h($title) . '</h2><p class="xi-links">';
    foreach ($links as $slug => $label) {
        echo '<a href="/' . $slug . '">' . ex_h($label) . '</a> ';
    }
    echo "</p>\n";
}
ex_page_bottom();
