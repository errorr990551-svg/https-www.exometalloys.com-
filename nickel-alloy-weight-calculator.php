<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';

/** Pipe sizes to ASME B36.19M: size => [outside diameter, walls for schedule 5S, 10S, 40S and 80S] in mm. */
const EX_PIPE_SIZES = [
    '½' => [21.3, 1.65, 2.11, 2.77, 3.73], '¾' => [26.7, 1.65, 2.11, 2.87, 3.91], '1' => [33.4, 1.65, 2.77, 3.38, 4.55], '1¼' => [42.2, 1.65, 2.77, 3.56, 4.85],
    '1½' => [48.3, 1.65, 2.77, 3.68, 5.08], '2' => [60.3, 1.65, 2.77, 3.91, 5.54], '2½' => [73.0, 2.11, 3.05, 5.16, 7.01], '3' => [88.9, 2.11, 3.05, 5.49, 7.62],
    '4' => [114.3, 2.11, 3.05, 6.02, 8.56], '5' => [141.3, 2.77, 3.40, 6.55, 9.53], '6' => [168.3, 2.77, 3.40, 7.11, 10.97], '8' => [219.1, 2.77, 3.76, 8.18, 12.70],
    '10' => [273.1, 3.40, 4.19, 9.27, 12.70], '12' => [323.9, 3.96, 4.57, 9.53, 12.70],
];
$exSchedules = ['5S', '10S', '40S', '80S'];
/** Metals without their own page here: name => density. */
$exOthers = ['Nickel 200 and 201' => 8.89, 'Nimonic 80A' => 8.19, 'Nimonic 90' => 8.18, 'Nitronic 50' => 7.88, 'Nitronic 60' => 7.62, 'Invar 36' => 8.1, 'Stainless 304' => 7.93, 'Stainless 316' => 7.98, 'Duplex 2205' => 7.8, 'Titanium Grade 2' => 4.51, 'Carbon steel' => 7.85];

ex_page_top([
    'type' => 'WebPage',
    'slug' => 'nickel-alloy-weight-calculator',
    'parent' => ['Tools', 'tools'],
    'name' => 'Weight Calculator',
    'title' => 'Nickel Alloy Weight Calculator: Pipe, Bar, Sheet, Wire — EXOMET ALLOYS',
    'description' => 'Work out the weight of nickel alloy pipe, tube, bar, plate, strip and wire in 80 grades. With inch pipe sizes and schedules, piece count and total weight.',
    'h1' => 'Nickel Alloy Weight Calculator',
    'lead' => 'Choose the shape and alloy, enter the size, and read the weight per metre, per piece and for the whole order.',
]);
?>
<form class="xi-calc" id="exCalc">
  <div class="xi-calc-in">
    <label>Shape
      <select name="shape">
        <option value="pipe">Pipe or tube</option>
        <option value="round">Round bar or wire</option>
        <option value="hex">Hexagon bar</option>
        <option value="flat">Flat or square bar, strip</option>
        <option value="sheet">Sheet or plate</option>
        <option value="ring">Ring or disc</option>
      </select>
    </label>
    <label>Alloy
      <select name="density">
        <?php foreach (EX_GRADES as $family => $codes): ?>
        <optgroup label="<?= $family ?>">
          <?php foreach ($codes as $code): ?><option value="<?= ex_grade_data()[strtolower("$family-$code")]['density'] ?>"<?= "$family $code" === 'Inconel 625' ? ' selected' : '' ?>><?= "$family $code" ?></option><?php endforeach; ?>

        </optgroup>
        <?php endforeach; ?>
        <optgroup label="Other metals">
          <?php foreach ($exOthers as $name => $density): ?><option value="<?= $density ?>"><?= $name ?></option><?php endforeach; ?>

        </optgroup>
      </select>
    </label>
    <label data-for="pipe" class="xi-calc-full">Inch pipe size (fills in the two boxes below)
      <select name="nps">
        <option value="">I will type the size</option>
        <?php foreach (EX_PIPE_SIZES as $size => $dims): foreach ($exSchedules as $i => $schedule): ?><option value="<?= $dims[0] . '|' . $dims[$i + 1] ?>"><?= $size ?> inch, schedule <?= $schedule ?></option><?php endforeach; endforeach; ?>

      </select>
    </label>
    <label data-for="pipe round ring"><span>Outside diameter</span> (mm)<input name="d" type="number" inputmode="decimal" min="0" step="any" value="60.3"></label>
    <label data-for="pipe">Wall (mm)<input name="t" type="number" inputmode="decimal" min="0" step="any" value="3.91"></label>
    <label data-for="hex">Across flats (mm)<input name="s" type="number" inputmode="decimal" min="0" step="any" value="27"></label>
    <label data-for="ring">Inside diameter (mm), 0 for a disc<input name="i" type="number" inputmode="decimal" min="0" step="any" value="0"></label>
    <label data-for="flat sheet">Width (mm)<input name="w" type="number" inputmode="decimal" min="0" step="any" value="1000"></label>
    <label data-for="flat sheet ring">Thickness (mm)<input name="h" type="number" inputmode="decimal" min="0" step="any" value="3"></label>
    <label data-for="pipe round hex flat sheet">Length of one piece (m)<input name="l" type="number" inputmode="decimal" min="0" step="any" value="6"></label>
    <label>Pieces<input name="n" type="number" inputmode="numeric" min="1" step="1" value="10"></label>
  </div>
  <div class="xi-calc-out">
    <p>Total weight</p>
    <output id="exTotal">–</output>
    <dl>
      <div><dt id="exUnitName">Per metre</dt><dd id="exUnit">–</dd></div>
      <div><dt>Per piece</dt><dd id="exPiece">–</dd></div>
      <div id="exPerKgRow"><dt>Metres in one kilo</dt><dd id="exPerKg">–</dd></div>
    </dl>
    <button type="button" class="xi-btn" id="exCalcQuote">Get a price for this</button>
  </div>
</form>
<p id="exCalcError" class="xi-note" role="alert" hidden></p>
<noscript><p class="xi-note">The calculator needs JavaScript. Without it, use the formulas below.</p></noscript>

<h2>The formulas</h2>
<p>All sizes in mm and density in g/cm³. The result is kilos per metre.</p>
<?php ex_table(['Shape', 'Formula', 'Example in Inconel 625 (8.44)'], [
    ['Pipe and tube', '(outside diameter − wall) × wall × 0.0031416 × density', '60.3 × 3.91 mm: ' . ex_kg(ex_weight('pipe', 60.3, 3.91, 8.44))],
    ['Round bar and wire', 'diameter × diameter × 0.0007854 × density', '50 mm: ' . ex_kg(ex_weight('round', 50, 0, 8.44))],
    ['Hexagon bar', 'across flats × across flats × 0.000866 × density', '27 mm: ' . ex_kg(ex_weight('hex', 27, 0, 8.44))],
    ['Flat, square, strip', 'width × thickness × density ÷ 1,000', '50 × 10 mm: ' . ex_kg(ex_weight('flat', 50, 10, 8.44))],
    ['Sheet and plate', 'thickness × density, for one square metre', '10 mm: ' . ex_kg(ex_weight('sheet', 10, 0, 8.44))],
]); ?>
<h2>Inch pipe sizes and walls</h2>
<p>Outside diameter and wall in mm, to ASME B36.19M. This is the standard for stainless and nickel alloy pipe.</p>
<?php ex_table(['Size, inch', 'Outside diameter', 'Schedule 5S', 'Schedule 10S', 'Schedule 40S', 'Schedule 80S'], array_map(
    fn(string $size, array $d): array => array_merge([$size], array_map(fn(float $v, int $i): string => number_format($v, $i ? 2 : 1), $d, array_keys($d))),
    array_map('strval', array_keys(EX_PIPE_SIZES)),
    EX_PIPE_SIZES
)); ?>
<script src="<?= ex_asset('exomet/weight-calculator.js') ?>" defer></script>
<?php ex_page_end('nickel-alloy-weight-calculator', 'Send your list for a price');
