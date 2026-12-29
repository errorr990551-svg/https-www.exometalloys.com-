<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/page.php';
$faq = [
    'Are you a manufacturer or a supplier?' => 'For strip we are a supplier and exporter. It is rolled by mills in Europe and China. We check the chemistry before dispatch and send the EN 10204 3.1 mill test certificate with the goods.',
    'Can one coil be certified as both 800H and 800HT?' => 'Yes, if its chemistry and grain size meet both. This is common. Ask for dual certification in your enquiry.',
    'Can I get strip cut to length?' => 'Yes. Send the length, the tolerance and the number of pieces.',
    'What is the smallest order?' => '1 kg. Larger lots are quoted by weight.',
];
ex_page_top([
    'type' => 'CollectionPage',
    'slug' => 'incoloy-strip',
    'parent' => ['Strip', 'nickel-alloy-strip'],
    'name' => 'Incoloy Strip',
    'title' => 'Incoloy Strip Supplier: 800H, 825, 330 — EXOMET ALLOYS',
    'description' => 'Incoloy strip for furnaces, exhausts and acid plants: 800, 800H, 800HT, 825, 330, 864 and A-286. 0.05 to 3 mm thick, 5 to 200 mm wide, from 1 kg to bulk.',
    'h1' => 'Incoloy Strip in Bulk',
    'lead' => 'Incoloy strip in 20 grades, from 0.05 to 3 mm thick and 5 to 200 mm wide. It holds more iron than Inconel, so it usually costs less for heat and acid work.',
    'faq' => $faq,
]);
?>
<h2>Start with the job</h2>
<?php ex_table(['Job', 'Grade to ask for', 'Usual standard'], [
    ['Heater sheaths and hot parts below about 600 °C', '<a href="/incoloy-800-strip">800</a> (N08800)', 'ASTM B409'],
    ['Parts that carry load above about 600 °C', '<a href="/incoloy-800h-strip">800H</a> (N08810) or <a href="/incoloy-800ht-strip">800HT</a> (N08811)', 'ASTM B409'],
    ['Furnace belts, trays and muffles', '<a href="/incoloy-330-strip">330</a> (N08330)', 'ASTM B536'],
    ['Sulphuric or phosphoric acid, sour gas', '<a href="/incoloy-825-strip">825</a> (N08825)', 'ASTM B424'],
    ['Sulphuric acid plants', '<a href="/incoloy-020-strip">020</a> (N08020)', 'ASTM B463'],
    ['Seawater and other salty water', '<a href="/incoloy-926-strip">926</a> (N08926) or <a href="/incoloy-25-6hn-strip">25-6HN</a> (N08367)', 'ASTM B625 or B688'],
    ['Flexible exhaust couplings', '<a href="/incoloy-864-strip">864</a> (S35135)', 'ASTM A240'],
    ['Hot springs, clips and rings', '<a href="/incoloy-a-286-strip">A-286</a> (S66286)', 'AMS 5525'],
    ['Oil and gas parts that need high strength', '<a href="/incoloy-925-strip">925</a> (N09925)', 'ASTM B872'],
    ['Superconductor cable jackets', '<a href="/incoloy-908-strip">908</a> (N09908)', 'ASTM B872'],
    ['Parts that must hardly grow when heated', '<a href="/incoloy-903-strip">903</a> or <a href="/incoloy-909-strip">909</a>', 'Agree in the order'],
]); ?>
<p class="xi-grades">We also supply <a href="/incoloy-028-strip">028</a>, <a href="/incoloy-27-7mo-strip">27-7MO</a>, <a href="/incoloy-803-strip">803</a>, <a href="/incoloy-832-strip">832</a>, <a href="/incoloy-890-strip">890</a> and <a href="/incoloy-ds-strip">DS</a>. The <a href="/incoloy">Incoloy guide</a> compares the alloys in other forms.</p>

<h2>800, 800H or 800HT?</h2>
<p>All three share one basic recipe. The difference is how they behave when they stay hot under load.</p>
<?php ex_table(['Grade', 'Annealed strength (min)', 'Choose it when'], [
    ['800', 'Tensile 520 MPa, yield 205 MPa', 'The part stays below about 600 °C. It is the strongest of the three at room temperature.'],
    ['800H', 'Tensile 450 MPa, yield 170 MPa', 'The part is loaded and hotter. Coarser grains slow down stretching (creep).'],
    ['800HT', 'Tensile 450 MPa, yield 170 MPa', 'You need the best creep strength. Carbon, aluminium and titanium are held to a tighter range.'],
]); ?>
<p>Buying 800H for a cool part gains you nothing. Buying plain 800 for a loaded part at 800 °C can mean an early failure.</p>

<h2>Thin strip in a furnace</h2>
<p>Hot air slowly turns the surface into scale. A thick plate can lose a little metal, but 0.2 mm strip cannot. For furnace use, tell us the temperature, the gas and the hours per day, and ask for a price one gauge thicker.</p>

<h2>Weight of 100 metres</h2>
<?php ex_table(['Thickness × width', '800, 800H, 800HT', '825'], [
    ['0.2 × 20 mm', '3.2 kg', '3.3 kg'],
    ['0.5 × 30 mm', '11.9 kg', '12.2 kg'],
    ['1.0 × 50 mm', '39.7 kg', '40.7 kg'],
    ['2.0 × 100 mm', '159 kg', '163 kg'],
    ['3.0 × 150 mm', '357 kg', '366 kg'],
]); ?>

<h2>An enquiry we can price straight away</h2>
<p class="xi-note">Incoloy 800H strip, ASTM B409, annealed, 1.0 × 50 mm, slit edge, 1,500 kg in coils up to 100 kg. Dual certified 800H/800HT if possible. CIF Jebel Ali.</p>
<p>Not sure of the grade? Send the temperature, what touches the metal and a sketch of the part. We will suggest an alloy to check with your engineer.</p>

<h2>Questions buyers ask</h2>
<?php ex_faq($faq); ?>
<?php ex_guide_cta('Get a bulk price for Incoloy strip'); ?>
<?php ex_page_bottom();
