<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/page.php';
ex_page_top([
    'slug' => 'services',
    'name' => 'Cutting and Machining',
    'title' => 'Nickel Alloy Cutting, Machining, Bending and Polishing — EXOMET ALLOYS',
    'description' => 'We cut, machine, bend and polish nickel alloys before dispatch, and make parts from your drawings. What each service needs from you for a quote.',
    'h1' => 'Cutting, Machining, Bending and Polishing',
    'lead' => 'Your material can arrive ready to use. We cut, machine, bend and polish before dispatch, and we work from your drawings.',
]);
?>
<h2>Our services</h2>
<?php ex_table(['Service', 'What you get', 'Tell us'], [
    ['Cutting', 'Bar, pipe, plate or sheet in the size you need', 'Finished length or size, tolerance, and number of pieces'],
    ['Machining', 'Turned, drilled or threaded parts from our CNC machines', 'A drawing with tolerances and surface finish'],
    ['Bending', 'Bent pipe, tube or bar', 'Outside diameter, wall, bend radius and angle'],
    ['Polishing', 'A smoother, cleaner surface', 'The Ra value or grit, and which sides'],
    ['Forging', 'Shapes that are stronger than cut bar. See <a href="/forgings">forgings</a>.', 'A drawing, the alloy and the quantity'],
]); ?>

<h2>Why have it done before dispatch</h2>
<ul>
  <li><strong>Nickel alloys are hard to cut.</strong> They harden while they are being machined, so a workshop used to mild steel can lose time and tools.</li>
  <li><strong>You pay to ship only what you use.</strong> Offcuts of these alloys are heavy and expensive.</li>
  <li><strong>The parts can be checked first.</strong> Sizes and chemistry are checked before the goods leave us.</li>
</ul>

<h2>Sending a drawing</h2>
<p>A PDF is best, but a clear photo of a hand sketch is enough to start. Send it on <a href="https://wa.me/917666666522" target="_blank" rel="noopener">WhatsApp</a> or by <a href="mailto:info@exometalloys.com">email</a> with:</p>
<ol>
  <li>The alloy and its standard</li>
  <li>The quantity</li>
  <li>The sizes that matter most, with tolerances</li>
  <li>The delivery country</li>
</ol>
<p>Not sure of the weight? Use our <a href="/nickel-alloy-weight-calculator">weight calculator</a>.</p>
<?php ex_page_bottom();
