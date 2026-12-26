<?php require_once dirname(__DIR__) . '/page.php'; ?>
<section class="ex-guide">
<h2>Aerospace alloys by part, grade and AMS number</h2>
<?php ex_table(['Part', 'Grade', 'Numbers buyers quote'], [
    ['Discs, shafts, engine bolts', '<a href="/inconel-718">Inconel 718</a>', 'AMS 5662 (solution treated), AMS 5663 (aged), AMS 5596 sheet'],
    ['Ducts, bellows, exhaust parts', '<a href="/inconel-625">Inconel 625</a>', 'AMS 5599 sheet, AMS 5666 bar'],
    ['Springs and seals', '<a href="/inconel-x-750">Inconel X-750</a>', 'AMS 5698 and 5699 wire, AMS 5598 sheet'],
    ['Bolts and casings below 700 °C', '<a href="/incoloy-a-286">Incoloy A-286</a>', 'AMS 5731 and 5732 bar, AMS 5525 sheet'],
    ['Combustion liners', '<a href="/hastelloy-x">Hastelloy X</a>', 'AMS 5536 sheet, AMS 5754 bar'],
    ['Hotter liners and ducts', '<a href="/inconel-617">Inconel 617</a>', 'AMS 5888 and 5889 sheet and plate, AMS 5887 bar'],
    ['Casings with a tight running gap', '<a href="/incoloy-909">Incoloy 909</a>, <a href="/incoloy-907">907</a>', 'Customer specification. These grades expand less than 718'],
]); ?>
<h3>What a flight-part order has to say</h3>
<ul>
  <li><strong>The full AMS number with its revision letter.</strong> “AMS grade 718” is not enough, because the heat treatment differs from one number to the next.</li>
  <li><strong>The melting route.</strong> Rotating parts normally need metal that was melted in vacuum and then remelted. Say so if your drawing does.</li>
  <li><strong>Heat number on every piece.</strong> If bars will be cut before use, ask for the marking to repeat along the length.</li>
  <li><strong>Ultrasonic class.</strong> Give the standard and the class. It decides which bar can be offered.</li>
</ul>
<h3>Approvals: ask before you order</h3>
<p>Our quality system is certified to ISO 9001:2015. If your customer also asks for AS9100, a Nadcap heat treater or a mill from an approved list, write that in the enquiry. We will say what we can meet before you commit.</p>
<h3>Planning a production run</h3>
<p>Superalloy bar and sheet are often rolled to order, and the wait grows when engine makers are busy. Buyers who plan a run of parts usually do three things. They send the forecast for the year with the first order. They keep solution-treated and aged stock under separate item codes. And they buy a spare 300 mm from each heat, so that their own laboratory can repeat a test without cutting a finished bar.</p>
<p>Machining shops can save weight by ordering a <a href="/forgings">forged</a> ring or disc near the final shape. On a part where most of the metal ends up as chips, the saving can be larger than any price discount.</p>
<?php ex_guide_cta('Get a price for an aerospace order'); ?>
</section>
