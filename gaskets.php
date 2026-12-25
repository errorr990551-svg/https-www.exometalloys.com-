<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/page.php';
ex_page_top([
    'slug' => 'gaskets',
    'name' => 'Gaskets',
    'title' => 'Nickel Alloy Spiral Wound and Ring Joint Gaskets — EXOMET ALLOYS',
    'description' => 'Spiral wound, ring joint, grooved metal and metal jacketed gaskets in Monel, Inconel, Incoloy and Hastelloy. Types, fillers, temperature limits and sizes.',
    'h1' => 'Nickel Alloy Gaskets',
    'lead' => 'We supply metal and part-metal gaskets for flanged joints that run hot, under high pressure, or with corrosive products.',
]);
?>
<h2>Choose the type</h2>
<?php ex_table(['Gasket', 'Best for', 'Standard'], [
    ['Spiral wound', 'Most raised-face flanges, and joints that heat up and cool down', 'ASME B16.20'],
    ['Ring joint (RTJ)', 'High pressure oil and gas lines with grooved flanges', 'ASME B16.20, API 6A'],
    ['Grooved metal (kammprofile)', 'Heat exchangers and large joints that need a tight seal', 'ASME B16.20'],
    ['Metal jacketed', 'Heat exchangers and vessels with narrow sealing faces', 'ASME B16.20'],
    ['Flat, non-metal', 'Low pressure joints', 'ASME B16.21'],
]); ?>

<h2>Choose the metal</h2>
<p>Match the gasket metal to the pipe, or use one that resists corrosion better than the pipe does.</p>
<?php ex_table(['Metal', 'Good for'], [
    ['<a href="/monel-400">Monel 400</a>', 'Seawater and hydrofluoric acid'],
    ['<a href="/inconel-625">Inconel 625</a>', 'Offshore service and hot, corrosive gas'],
    ['<a href="/inconel-x-750">Inconel X-750</a>', 'High heat, where the gasket must keep its spring'],
    ['<a href="/incoloy-825">Incoloy 825</a>', 'Sour oil and gas, and sulphuric acid'],
    ['<a href="/hastelloy-c-276">Hastelloy C-276</a>', 'Strong acids, chlorine and chlorides'],
    ['Stainless 316L', 'General service at lower cost'],
]); ?>

<h2>Choose the filler</h2>
<?php ex_table(['Filler', 'Typical limit', 'Note'], [
    ['Flexible graphite', 'About 450 °C in air', 'The usual choice. Not for strong oxidising acids.'],
    ['PTFE', 'About 260 °C', 'Resists almost every chemical'],
]); ?>
<p>Limits depend on the grade of the filler and the pressure. Tell us your working temperature so the right one is quoted.</p>
<p class="xi-note">A ring joint gasket must be softer than the flange groove, so that the ring deforms and not the flange. Give us the flange alloy and its hardness when you order.</p>

<h2>What to send us</h2>
<ol>
  <li>The flange size, pressure class and facing</li>
  <li>The gasket type, or the ring number (R, RX or BX)</li>
  <li>The metal for the winding or ring, and the filler</li>
  <li>For spiral wound gaskets: the inner and outer ring metals</li>
  <li>What is in the pipe, with its temperature and pressure</li>
  <li>The quantity and the delivery country</li>
</ol>
<p>We also supply the <a href="/nickel-alloy-flange">flanges</a> and the <a href="/fasteners">stud bolts</a>.</p>
<?php ex_page_bottom();
