<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/alloy-pages.php';

$exAll = ex_grades();
$exPick = fn(string $field, string $else): string => is_string($_GET[$field] ?? null) && isset($exAll[$_GET[$field]]) ? $_GET[$field] : $else;
$exA = $exPick('a', 'inconel-625');
$exB = $exPick('b', 'hastelloy-c-276');

/** Middle of a limit such as "20–23". null when the limit is no range. */
function ex_middle(?string $limit): ?float
{
    return $limit !== null && preg_match('/^([\d.]+)–([\d.]+)/', $limit, $m) ? ((float) $m[1] + (float) $m[2]) / 2 : null;
}

function ex_pren(array $g): string
{
    $cr = ex_middle($g['chemistry']['Cr'] ?? null);
    $mo = ex_middle($g['chemistry']['Mo'] ?? null);
    // The score is made for alloys that rely on chromium.
    return $cr === null || $cr < 12 || $mo === null || $g['kind'] === 'wear' ? '–' : (string) round($cr + 3.3 * $mo + 16 * (ex_middle($g['chemistry']['N'] ?? null) ?? 0));
}

function ex_grade_select(string $field, string $label, string $selected): void
{
    echo '<label>' . $label . '<select name="' . $field . '">';
    foreach (EX_GRADES as $family => $codes) {
        echo '<optgroup label="' . $family . '">';
        foreach ($codes as $code) {
            $slug = strtolower("$family-$code");
            echo '<option value="' . $slug . '"' . ($slug === $selected ? ' selected' : '') . '>' . "$family $code" . '</option>';
        }
        echo '</optgroup>';
    }
    echo '</select></label>';
}

ex_page_top([
    'slug' => 'nickel-alloy-grades-comparison',
    'parent' => ['Tools', 'tools'],
    'name' => 'Grade Comparison',
    'title' => 'Compare Nickel Alloys: Monel, Inconel, Incoloy, Hastelloy — EXOMET ALLOYS',
    'description' => 'Compare two nickel alloys side by side: composition, density, strength, standards and pitting score for 80 Monel, Inconel, Incoloy, Hastelloy and Stellite grades.',
    'h1' => 'Compare Two Alloys',
    'lead' => 'Pick two grades and see composition, strength and standards next to each other.',
]);
$a = ex_grade_data()[$exA];
$b = ex_grade_data()[$exB];
?>
<form class="xi-form" method="get" action="/nickel-alloy-grades-comparison">
  <?php ex_grade_select('a', 'First alloy', $exA); ex_grade_select('b', 'Second alloy', $exB); ?>
  <button type="submit" class="xi-btn">Compare</button>
</form>
<?php
$rows = [
    ['UNS number', $a['uns'] ?: '–', $b['uns'] ?: '–'],
    ['W.Nr.', $a['wnr'] ?: '–', $b['wnr'] ?: '–'],
    ['Density, g/cm³', ex_density($a), ex_density($b)],
    ['Type', EX_KINDS[$a['kind']][0], EX_KINDS[$b['kind']][0]],
];
foreach (array_unique(array_merge(array_keys($a['chemistry']), array_keys($b['chemistry']))) as $el) {
    $rows[] = [isset(EX_ELEMENTS[$el]) ? EX_ELEMENTS[$el] . ', %' : $el, ex_h($a['chemistry'][$el] ?? '–'), ex_h($b['chemistry'][$el] ?? '–')];
}
$rows[] = ['Pitting score (PREN)', ex_pren($a), ex_pren($b)];
$strength = fn(array $g, int $i, string $unit): string => isset($g['strength']) ? $g['strength'][$i] . $unit : '–';
$rows[] = ['Lowest tensile strength', $strength($a, 1, ' MPa'), $strength($b, 1, ' MPa')];
$rows[] = ['Lowest yield strength', $strength($a, 2, ' MPa'), $strength($b, 2, ' MPa')];
$rows[] = ['Strength measured on', $strength($a, 0, ''), $strength($b, 0, '')];
$rows[] = ['Usual jobs', ex_h($a['use']), ex_h($b['use'])];
echo '<h2>' . $exAll[$exA][0] . ' and ' . $exAll[$exB][0] . '</h2>';
ex_table(['Property', $exAll[$exA][0], $exAll[$exB][0]], $rows);
echo '<p>Full pages: <a href="/' . $exA . '">' . $exAll[$exA][0] . '</a> and <a href="/' . $exB . '">' . $exAll[$exB][0] . '</a>. A dash means that the standard sets no limit, or that we have no figure we trust.</p>';
?>
<h2>Pairs that buyers often compare</h2>
<p class="xi-links"><?php
foreach ([['inconel-600', 'inconel-601'], ['inconel-625', 'inconel-718'], ['inconel-625', 'incoloy-825'], ['incoloy-800h', 'incoloy-800ht'], ['incoloy-825', 'incoloy-925'], ['hastelloy-c-276', 'hastelloy-c-22'], ['monel-400', 'monel-k-500'], ['stellite-6', 'stellite-12']] as [$x, $y]) {
    echo '<a rel="nofollow" href="/nickel-alloy-grades-comparison?a=' . $x . '&amp;b=' . $y . '">' . $exAll[$x][0] . ' / ' . $exAll[$y][0] . '</a> ';
}
?></p>
<h2>How to read the numbers</h2>
<ul>
  <li><strong>Balance</strong> means that this element fills up the rest to 100%.</li>
  <li><strong>PREN</strong> is chromium + 3.3 × molybdenum + 16 × nitrogen, worked out here from the middle of each range. It ranks resistance to pits in salty water. It says nothing about heat or strength, and it does not work for alloys with little chromium, such as Hastelloy B-3.</li>
  <li><strong>Strength</strong> is the minimum in the standard for the form shown. Two alloys can be listed in different forms, so check the line below the figures.</li>
</ul>
<h2>All alloys in one table</h2>
<?php
$rows = [];
foreach ($exAll as $slug => [$name]) {
    $g = ex_grade_data()[$slug];
    $c = $g['chemistry'];
    $rows[] = ['<a href="/' . $slug . '">' . $name . '</a>', $g['uns'] ?: '–', ex_h($c['Ni'] ?? '–'), ex_h($c['Cr'] ?? '–'), ex_h($c['Mo'] ?? '–'), ex_h($c['Fe'] ?? '–'), ex_pren($g), ex_density($g)];
}
ex_table(['Alloy', 'UNS', 'Nickel %', 'Chromium %', 'Molybdenum %', 'Iron %', 'PREN', 'Density'], $rows);
ex_page_end('nickel-alloy-grades-comparison', 'Price two grades side by side');
