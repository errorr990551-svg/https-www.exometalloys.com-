<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/page.php';
$faq = [
    'What do ET and ECT mean?' => 'Both are short for eddy current testing. It is one type of non-destructive testing (NDT), which means the part is not harmed.',
    'Can it be used on any metal?' => 'Only on metals that conduct electricity, which includes all nickel alloys. Strongly magnetic steel needs an extra magnet to steady the signal.',
    'Does it replace a hydrostatic test?' => 'Sometimes. Some tube standards accept either test. Check yours, and ask for both if the tube is critical.',
    'Can it check heat treatment or mixed metals?' => 'Yes. The signal changes with conductivity, so an instrument set on a known good sample can pick out a part with the wrong alloy or the wrong heat treatment.',
    'Are your tubes tested?' => 'Yes. Every lot of pipe and tube we supply gets eddy current, ultrasonic and hydrostatic testing.',
];
ex_page_top([
    'slug' => 'eddy-current-testing',
    'name' => 'Eddy Current Testing',
    'title' => 'Eddy Current Testing of Tubes: How It Works — EXOMET ALLOYS',
    'description' => 'How eddy current testing finds cracks in metal tubes, the three types of coil, what it misses, how deep it sees in nickel alloys, and what to ask for.',
    'h1' => 'Eddy Current Testing of Tubes',
    'lead' => 'Eddy current testing uses a coil to find cracks and pits in metal without cutting or harming it. It is fast, so a mill can check long tubes from one end to the other. Here is how it works and where it falls short.',
    'faq' => $faq,
]);
?>
<h2>How it works</h2>
<ol>
  <li><strong>A coil carries alternating current.</strong> This makes a changing magnetic field around it.</li>
  <li><strong>The field makes small loops of current in the metal.</strong> These loops are the eddy currents.</li>
  <li><strong>A crack gets in their way.</strong> The currents must flow around it, and this changes the field.</li>
  <li><strong>The instrument shows a signal.</strong> The size and shape of the signal are compared with a known flaw.</li>
</ol>
<p>The known flaw is in a reference tube: a piece of the same alloy and size with small holes or notches cut in it. If a tube gives a bigger signal than the reference, it is set aside. Without a proper reference tube, the test means little.</p>

<h2>Three types of coil</h2>
<?php ex_table(['Coil', 'Where it goes', 'Used for'], [
    ['Encircling coil', 'Around the tube', 'New tube, wire and small bar at the mill'],
    ['Bobbin probe', 'Inside the tube', 'Heat-exchanger tubes already in service'],
    ['Surface probe', 'On the surface, held by hand or by a machine', 'Welds, bolt holes and finished parts'],
]); ?>

<h2>What it finds, and what other tests find</h2>
<?php ex_table(['Test', 'Good at finding', 'Weak at'], [
    ['Eddy current', 'Small cracks, pits and pinholes at or near the surface of thin tube', 'Flaws deep in a thick wall, and flaws near the tube ends'],
    ['Ultrasonic', 'Flaws deep inside, and wall thickness', 'Very thin walls and rough surfaces'],
    ['<a href="/hydrostatic-testing">Hydrostatic</a>', 'Leaks and weak walls', 'Cracks that have not gone through'],
    ['PMI (chemistry check)', 'The wrong alloy', 'Cracks of any kind'],
]); ?>

<h2>How deep it sees</h2>
<p>Eddy currents fade with depth. How fast depends on the metal and on the frequency. Nickel alloys conduct electricity poorly, so the currents reach deeper than they do in copper.</p>
<?php ex_table(['Metal', 'Depth at 10 kHz', 'Depth at 100 kHz'], [
    ['Copper', '0.7 mm', '0.2 mm'],
    ['Monel 400', '3.7 mm', '1.2 mm'],
    ['Inconel 600', '5.1 mm', '1.6 mm'],
    ['Inconel 625', '5.7 mm', '1.8 mm'],
]); ?>
<p>This is the depth where the current has dropped to 37% of its surface strength, worked out from the resistivity of each metal when it is not magnetic. A low frequency sees deeper, and a high frequency sees smaller flaws.</p>

<h2>Monel 400 needs care</h2>
<p>Monel 400 is slightly magnetic at around room temperature. This can add noise that hides a small crack. The usual answers are a strong magnet around the coil, or testing the tube while it is warm. If you buy <a href="/monel-400-seamless-pipe-tube">Monel 400 tube</a> for a heat exchanger, ask which one was used.</p>

<h2>Standards to name in your order</h2>
<?php ex_table(['Standard', 'Covers'], [
    ['ASTM E571', 'Nickel and nickel alloy tube, up to 50.8 mm outside diameter and 0.889 to 3.04 mm wall. Other sizes by agreement.'],
    ['ASTM E426', 'Stainless steel, titanium and similar tube'],
    ['ASTM E309', 'Steel tube, tested with a magnet'],
    ['ASTM E690', 'Non-magnetic heat-exchanger tubes already installed'],
]); ?>
<p>Also give the size of the reference hole or notch, or name the tube standard that sets it. Ask for the result on the EN 10204 3.1 certificate.</p>
<p>We supply <a href="/nickel-alloy-seamless-pipe-tube">seamless tube</a>, <a href="/nickel-alloy-welded-pipe-tube">welded tube</a>, <a href="/nickel-alloy-coil-tube">coil tube</a> and <a href="/nickel-alloy-capillary-tube">capillary tube</a> in Monel, Inconel, Incoloy and Hastelloy.</p>

<h2>Common questions</h2>
<?php ex_faq($faq); ?>
<?php ex_guide_cta('Get a price for tested tube'); ?>
<?php ex_page_bottom();
