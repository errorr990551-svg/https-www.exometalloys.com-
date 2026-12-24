<?php
declare(strict_types=1);

/**
 * How the site is organised: alloys, product types and page addresses.
 * Page files are named after their address: /monel-400-elbow is monel-400-elbow.php.
 */

const EX_GRADES = [
    'Monel' => ['400', '401', '404', '502', 'K-500', 'R-405'],
    'Inconel' => ['600', '601', '601GC', '602CA', '603XL', '617', '625', '625LCF', '686', '690', '693', '706', '718', '718SPF', '725', '740H', '751', '783', 'MA754', 'MA758', 'X-750'],
    'Incoloy' => ['020', '028', '25-6HN', '27-7MO', '330', '800', '800H', '800HT', '803', '825', '832', '864', '890', '903', '907', '908', '909', '925', '926', '945', '945X', 'A-286', 'DS', 'MA956'],
    'Hastelloy' => ['B', 'B-2', 'B-3', 'C', 'C-4', 'C-22', 'C-22HS', 'C-276', 'C-2000', 'G-3', 'G-30', 'G-35', 'N', 'S', 'W', 'X'],
    'Stellite' => ['1', '3', '4', '6', '6B', '6K', '12', '19', '20', '21', '31', '190', '694'],
];

/** Product groups, each with the product types inside it. */
const EX_PRODUCTS = [
    'pipes' => ['Pipes', ['seamless-pipe-tube' => 'Seamless Pipe & Tube', 'welded-pipe-tube' => 'Welded Pipe & Tube', 'capillary-tube' => 'Capillary Tube', 'coil-tube' => 'Coil Tube', 'thick-walled-pipe' => 'Thick-Walled Pipe']],
    'fittings' => ['Fittings', ['elbow' => 'Elbow', 'flange' => 'Flange', 'reducer' => 'Reducer', 'tee' => 'Tee', 'pipe-cap' => 'Pipe Cap']],
    'bars' => ['Bars', ['round-bar-rod' => 'Round Bar & Rod', 'flat-bar' => 'Flat Bar', 'square-bar' => 'Square Bar', 'hexagon-bar' => 'Hexagon Bar']],
    'sheets' => ['Sheets', ['sheet' => 'Sheet', 'plate' => 'Plate', 'coil' => 'Coil', 'strip' => 'Strip']],
    'wires' => ['Wires', ['wire' => 'Wire', 'wire-rod' => 'Wire Rod', 'filler-metal' => 'Filler Metal', 'welding-electrode' => 'Welding Electrode']],
];

/** Old page names that do not follow a pattern. */
const EX_RENAMED = [
    'index' => '',
    'satellite' => 'stellite',
    'pipe-tube' => 'gallery-pipes',
    'pipe-fitting' => 'gallery-fittings',
    'bar-rod' => 'gallery-bars',
    'sheet-coil' => 'gallery-sheets',
    'wire' => 'gallery-wires',
];

function ex_page_exists(string $slug): bool
{
    return preg_match('/^[a-z0-9-]+$/', $slug) === 1 && is_file(dirname(__DIR__) . '/' . $slug . '.php');
}

/** @return array<string, array{string, string}> alloy address => [name, family] */
function ex_grades(): array
{
    static $all = null;
    if ($all === null) {
        $all = [];
        foreach (EX_GRADES as $family => $codes) {
            foreach ($codes as $code) {
                $all[strtolower("$family-$code")] = ["$family $code", $family];
            }
        }
    }
    return $all;
}

/**
 * Where an old or mistyped address lives now, or null when there is no such page.
 * Handles /625.php, /exomet/grades/625.html, /Monel-400-nickel-alloy-elbow.php and /inconel-625/.
 */
function ex_find_page(string $path): ?string
{
    if (!preg_match('~^/(?:exomet/(?:(?:grades|products|solutions|tools|gallery)/)?)?([A-Za-z0-9-]+)(?:\.php|\.html)?/?$~', $path, $m)) {
        return null;
    }
    $name = strtolower($m[1]);
    if (isset(EX_RENAMED[$name])) {
        return '/' . EX_RENAMED[$name];
    }
    foreach (ex_grades() as $slug => [, $family]) {
        if ($name === substr($slug, strlen($family) + 1)) {
            return '/' . $slug;
        }
    }
    $slug = preg_replace('/^((?:monel|inconel|incoloy|hastelloy)-.+)-nickel-alloy-/', '$1-', $name);
    return ex_page_exists($slug) && !in_array($slug, ['header', 'footer', 'quote-popup', 'submit-quote'], true) ? '/' . $slug : null;
}

/** Links from a product page to the same alloy in other forms, and the same form in other alloys. */
function ex_related_links(): void
{
    $current = basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? ''), '.php');
    $types = [];
    foreach (EX_PRODUCTS as $group => [$label, $items]) {
        $types[$group] = $label;
        $types += $items;
    }

    // Longest match first, so /hastelloy-c-22hs-pipes is C-22HS and not C-22 or C.
    $grade = '';
    foreach (ex_grades() as $slug => $info) {
        if (str_starts_with($current, $slug . '-') && isset($types[substr($current, strlen($slug) + 1)]) && strlen($slug) > strlen($grade)) {
            $grade = $slug;
        }
    }
    if ($grade === '') {
        return;
    }
    $type = substr($current, strlen($grade) + 1);
    [$name, $family] = ex_grades()[$grade];

    $sameGrade = ['/' . $grade => $name . ' Overview'];
    foreach ($types as $slug => $label) {
        if ($slug !== $type && ex_page_exists("$grade-$slug")) {
            $sameGrade["/$grade-$slug"] = $label;
        }
    }
    $sameType = $others = [];
    foreach (ex_grades() as $slug => [$otherName, $otherFamily]) {
        if ($slug !== $grade && ex_page_exists("$slug-$type")) {
            if ($otherFamily === $family) {
                $sameType["/$slug-$type"] = $otherName;
            } else {
                $others["/$slug-$type"] = $otherName;
            }
        }
    }
    if (count($sameType) < 12) {
        $sameType += array_slice($others, 0, 12 - count($sameType), true);
    }
    $sameType["/nickel-alloy-$type"] = 'All ' . $types[$type] . ' Alloys';

    echo '<div class="ex-related" role="navigation" aria-label="Related products">';
    foreach ([['More ' . $name . ' Products', $sameGrade], [$types[$type] . ' in Other Alloys', $sameType]] as [$title, $links]) {
        echo '<h2>' . htmlspecialchars($title) . '</h2><ul>';
        foreach ($links as $href => $label) {
            echo '<li><a href="' . $href . '">' . htmlspecialchars($label) . '</a></li>';
        }
        echo '</ul>';
    }
    echo '</div>';
}
