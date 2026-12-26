<?php require_once dirname(__DIR__) . '/page.php'; ?>
<section class="ex-guide">
<h2>Monel 401 and 404 are not the same</h2>
<p>Both are nickel-copper and both go into electronic parts. The difference is what they are good at, and a mill certificate will not warn you if the wrong one arrives.</p>
<?php ex_table(['What the part needs', 'Grade', 'Usual form'], [
    ['Resistance that hardly changes with temperature', '<a href="/monel-401">Monel 401</a>', 'Wire and thin strip'],
    ['No magnetism, and a clean joint when brazed to ceramic', '<a href="/monel-404">Monel 404</a>', 'Strip, tube and drawn cups'],
    ['Parts that run hot in air', '<a href="/inconel-603xl">Inconel 603XL</a>', 'Small tube and wire'],
    ['Leads, tabs and battery links', '<a href="/pure-nickel">Nickel 200 or 201</a>', 'Strip in coils'],
    ['Housings that must not grow with heat', '<a href="/precision">Invar 36</a>', 'Bar and sheet'],
]); ?>
<h3>Small sections, very long lengths</h3>
<p>Electronics orders look light on paper. Nickel wire of 0.8 mm weighs about 4.5 g a metre, so 200 kg is roughly 45 km of wire. At that length, how the wire is wound matters as much as what it is made of. Please tell us:</p>
<ul>
  <li>Spool type, or the inside and outside diameter of the coil</li>
  <li>Longest single length, and how many joins you accept on one spool</li>
  <li>Temper: soft for drawing and bending, harder for springs and contacts</li>
  <li>Surface: bright annealed and free of grease for brazing or vacuum use</li>
  <li>Thickness and width limits for strip</li>
</ul>
<h3>Tests that are not on a normal certificate</h3>
<p>An EN 10204 3.1 certificate lists chemistry and mechanical results. It does not list electrical resistivity or magnetic permeability. If your part depends on either one, name the limit, the test temperature and the field strength in the enquiry, so the test is included in the price.</p>
<h3>Before the first production spool</h3>
<p>Brazing and stamping lines react to small changes. Run a paid sample first, on your own machines and with your own filler. When it works, quote the same condition and surface on the bulk order. Ask for one heat per delivery, and use up one heat before you open the next.</p>
<h3>Packing and declarations</h3>
<p>For sea freight, ask for sealed bags with a drying agent, since a stained surface can spoil a vacuum joint. If your customer needs RoHS or REACH statements, mention that at the start.</p>
<?php ex_guide_cta('Get a price for strip or wire'); ?>
</section>
