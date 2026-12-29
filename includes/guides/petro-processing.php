<?php require_once dirname(__DIR__) . '/page.php'; ?>
<section class="ex-guide">
<h2>Alloys along a petrochemical plant</h2>
<?php ex_table(['Unit', 'Alloy', 'Why this one'], [
    ['Steam reformer outlet, pigtails', '<a href="/incoloy-800h">Incoloy 800H</a> or <a href="/incoloy-800ht">800HT</a>', 'Holds pressure at 800 °C and above for years'],
    ['Cracking furnace coils', '<a href="/incoloy-803">Incoloy 803</a>, <a href="/incoloy-890">890</a>', 'More chromium and silicon slow down carbon pick-up'],
    ['Syngas heat recovery', '<a href="/inconel-693">Inconel 693</a>, <a href="/inconel-690">690</a>', 'Metal dusting between about 450 and 800 °C'],
    ['Hydrofluoric acid alkylation', '<a href="/monel-400">Monel 400</a>', 'Handles the acid as long as no air gets in'],
    ['Overhead lines with chloride and acid water', '<a href="/hastelloy-c-276">Hastelloy C-276</a>, <a href="/inconel-625">Inconel 625</a>', 'The first drops of water are the most corrosive'],
    ['Hydrotreater effluent coolers', '<a href="/incoloy-825">Incoloy 825</a>', 'Copes with ammonium salts and sulphide'],
    ['Flare tips', '<a href="/incoloy-800h">Incoloy 800H</a>, <a href="/inconel-625">Inconel 625</a>', 'Fire, wind and salt air together'],
]); ?>
<h3>Creep decides the price of a furnace</h3>
<p>Above about 600 °C, metal under load stretches slowly until it breaks. Designers plan for a life of 100,000 hours. A tube that runs 20 °C hotter than planned can lose half of that. Before you buy the same tube again, ask the plant for the real wall temperature and not the one on the old drawing.</p>
<h3>Three papers inspectors ask for</h3>
<ul>
  <li>The EN 10204 3.1 certificate with chemistry, strength and heat number.</li>
  <li>The grain size for 800H and 800HT, because creep strength depends on it.</li>
  <li>A chemistry test on every piece at your gate. Pipe that looks the same can be a different alloy, and refineries have had fires for this reason.</li>
</ul>
<h3>How to split a shutdown order</h3>
<p>Buy long-lead items such as reformer pigtails, special fittings and thick plate six months ahead. Buy a small stock of standard pipe, elbows and welding wire for the surprises that appear when the equipment is opened. Mark both lists with the same shutdown name, so that we can pack them by unit.</p>
<p class="ex-guide-eg"><strong>Example:</strong> Incoloy 800H seamless pipe, ASTM B407, dual certified 800H/800HT, 33.4 × 4.55 mm, 6 m lengths, 1,100 m. Elbows 90 degrees, 1 inch schedule 80S, 220 pieces. ERNiCrCoMo-1 TIG rod 2.4 mm, 60 kg. On site by 1 September.</p>
<?php ex_guide_cta('Send your shutdown list'); ?>
</section>
