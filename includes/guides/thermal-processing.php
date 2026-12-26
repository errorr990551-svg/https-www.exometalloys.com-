<?php require_once dirname(__DIR__) . '/page.php'; ?>
<section class="ex-guide">
<h2>Choose furnace alloys by atmosphere</h2>
<?php ex_table(['Inside the furnace', 'Alloy', 'Remember'], [
    ['Air, up to about 1,150 °C', '<a href="/inconel-601">Inconel 601</a>, <a href="/inconel-602ca">602CA</a>', '602CA for the hottest and longest runs'],
    ['Carburising gas', '<a href="/incoloy-330">Incoloy 330</a>, <a href="/incoloy-ds">DS</a>, Inconel 602CA', 'Silicon or aluminium keeps carbon out'],
    ['Nitriding, ammonia', '<a href="/inconel-600">Inconel 600</a>', 'High nickel forms fewer brittle nitrides'],
    ['Bright annealing in hydrogen', 'Inconel 600, 601', 'Keep sulphur out of the gas'],
    ['Gas with sulphur', '<a href="/incoloy-890">Incoloy 890</a>', 'High-nickel grades suffer most here'],
    ['Heat and quench, many cycles', 'Incoloy 330, DS', 'Thin sections last longer than thick ones'],
    ['Heavy load at red heat', '<a href="/incoloy-800ht">Incoloy 800HT</a>, <a href="/inconel-617">Inconel 617</a>', 'Sagging is creep, not weakness when cold'],
]); ?>
<p>The Hastelloy B, C and G grades listed further down are for the wet side of a heat-treatment shop, such as pickling tanks and acid fume scrubbers. They are not furnace alloys.</p>
<h3>What heat treaters order most</h3>
<ul>
  <li><strong>Baskets and trays:</strong> round bar, flat bar and mesh</li>
  <li><strong>Muffles and retorts:</strong> sheet and plate, with matching welding wire</li>
  <li><strong>Radiant tubes:</strong> welded tube, ordered with the bends</li>
  <li><strong>Conveyor belts:</strong> wire in coils, by diameter and total length</li>
  <li><strong>Rollers and shafts:</strong> thick-wall tube and bar</li>
</ul>
<h3>Buy by cost per month, not per kilo</h3>
<p>Say a tray in one alloy costs 100 and lasts 10 months. In a better alloy it costs 150 and lasts 24. The second tray costs over a third less per month and saves a furnace stop. Lighter fixtures help as well, because the furnace heats the tray in every cycle. Work out both numbers before you choose the lowest offer.</p>
<h3>Before you repeat an order for 50 trays</h3>
<p>Look at how the old ones died. The damage usually names the right fix:</p>
<?php ex_table(['What you see', 'Likely cause', 'What to change'], [
    ['Sagging', 'Too much load for the temperature', 'A creep grade such as 800HT, or a deeper section'],
    ['Cracks at corners and welds', 'Quench stress', 'Looser joints, thinner bars, 330'],
    ['Thinning and flakes', 'Oxidation', '601 or 602CA'],
    ['Swollen, brittle, magnetic', 'Carbon pick-up', '330, DS or 602CA'],
]); ?>
<p>Send a photo of a failed piece with your enquiry, along with the top temperature, the gas and the number of cycles in a week. For a new alloy, build two or three trays first and order the rest once they have proved themselves.</p>
<?php ex_guide_cta('Get a price for furnace parts'); ?>
</section>
