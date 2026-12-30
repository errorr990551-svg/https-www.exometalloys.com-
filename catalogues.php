<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/page.php';
$files = [
    ['company', 'Company-Brochure-EXOMET-ALLOYS', 'Company brochure', 'Who we are, all products, sizes and grades'],
    ['pipes', 'exomet-pipes-and-tubes', 'Pipes and tubes', 'Seamless, welded, capillary, coil and thick-walled'],
    ['fittings', 'exomet-fittings-and-flanges', 'Fittings and flanges', 'Elbows, flanges, reducers, tees and caps'],
    ['bars', 'exomet-bars-and-rods', 'Bars and rods', 'Round, flat, square and hexagon'],
    ['sheets', 'exomet-sheet-plate-and-strip', 'Sheet and plate', 'Sheet, plate, coil and strip'],
    ['wires', 'exomet-wire-and-welding', 'Wire and welding', 'Wire, wire rod, filler metal and electrodes'],
];
ex_page_top([
    'slug' => 'catalogues',
    'name' => 'Catalogues',
    'title' => 'Nickel Alloy Catalogues and Company Brochure (PDF) — EXOMET ALLOYS',
    'description' => 'Download our company brochure and five PDF catalogues: nickel alloy pipes, fittings, bars, sheets and wires, with sizes, UNS numbers and standards.',
    'h1' => 'Brochure and Catalogues',
    'lead' => 'Free PDF files with our sizes, alloy grades, UNS numbers and standards. No form to fill in.',
]);
?>
<ul class="xi-cards">
<?php foreach ($files as [$cover, $file, $name, $text]):
    $pdf = 'exomet/catalog/' . $file . '.pdf'; ?>
  <li><a href="/<?= $pdf ?>" target="_blank" rel="noopener">
    <img src="exomet/catalog/cover-<?= $cover ?>.webp" alt="" width="480" height="678" loading="lazy" />
    <span><strong><?= ex_h($name) ?></strong><?= ex_h($text) ?><br />PDF, <?= (int) round(filesize(__DIR__ . '/' . $pdf) / 1024) ?> KB</span>
  </a></li>
<?php endforeach; ?>
</ul>
<h2>Looking for one alloy?</h2>
<p>Each alloy has its own page with composition, strength, density and standards. Start with <a href="/hastelloy-c-276">Hastelloy C-276</a>, <a href="/monel-400">Monel 400</a> or <a href="/inconel-625">Inconel 625</a>, or see <a href="/grades">all grades</a>.</p>
<p>For a test certificate or a drawing of a certain item, <a href="/contact-us">ask us</a>.</p>
<?php ex_page_bottom();
