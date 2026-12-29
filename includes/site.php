<?php
declare(strict_types=1);

/**
 * How the site is organised: alloys, product types and page addresses.
 * Page files are named after their address: /monel-400 is monel-400.php.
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

/** Buying pages for one alloy in one form: alloy => [address => name]. */
const EX_FORM_BUYING = [
    'hastelloy-c' => ['hastelloy-c-plate' => 'Hastelloy C plate'],
    'hastelloy-c-4' => ['hastelloy-c-4-pipes' => 'Hastelloy C-4 pipe'],
    'hastelloy-c-22' => ['hastelloy-c-22-wires' => 'Hastelloy C-22 wire'],
    'incoloy-800' => ['incoloy-800-wires' => 'Incoloy 800 wire'],
    'incoloy-825' => ['incoloy-825-wires' => 'Incoloy 825 wire'],
    'incoloy-864' => ['incoloy-864-strip' => 'Incoloy 864 strip'],
    'incoloy-908' => ['incoloy-908-strip' => 'Incoloy 908 strip'],
    'incoloy-ma956' => ['incoloy-ma956-wire' => 'Incoloy MA956 wire'],
    'inconel-600' => ['inconel-600-wires' => 'Inconel 600 wire'],
    'inconel-625' => ['inconel-625-wires' => 'Inconel 625 wire'],
    'inconel-693' => ['inconel-693-wires' => 'Inconel 693 wire'],
    'monel-400' => ['monel-400-fittings' => 'Monel 400 fittings'],
    'monel-k-500' => ['monel-k-500-plate' => 'Monel K-500 plate'],
];

/** Industry pages: address => [name, one line for lists]. */
const EX_INDUSTRIES = [
    'oil-gas' => ['Oil and Gas', 'Hangers, packers, tubing and overlay for sour wells'],
    'petro-processing' => ['Petrochemical', 'Furnace tubes, acid units and transfer lines'],
    'chemical-processing' => ['Chemical Processing', 'Reactors, columns and pipe for strong acids'],
    'power-generation' => ['Power Generation', 'Boiler tubes, headers, bolts and turbine parts'],
    'marine' => ['Marine', 'Shafts, bolts and pipe for seawater'],
    'aerospace' => ['Aerospace', 'Bar, sheet and wire to AMS standards'],
    'automotive' => ['Automotive', 'Exhaust strip, valves and sensor parts'],
    'pollution-waste' => ['Pollution Control and Waste', 'Scrubbers, ducts and incinerators'],
    'thermal-processing' => ['Heat Treatment', 'Baskets, trays, belts and radiant tubes'],
    'electrical-resistance' => ['Heating Elements', 'Sheath tube and strip for electric heaters'],
    'electric-telecom' => ['Electrical and Telecom', 'Resistance wire and low-magnetic parts'],
    'welding-products' => ['Welding Products', 'Wire, rod and electrodes by AWS code'],
];

/** Old page names that do not follow a pattern. */
const EX_RENAMED = [
    'index' => '',
    'media' => 'tools',
    'satellite' => 'stellite',
    'gallery' => 'nickel-alloy',
    'gallery-pipes' => 'nickel-alloy-pipes',
    'gallery-fittings' => 'nickel-alloy-fittings',
    'gallery-bars' => 'nickel-alloy-bars',
    'gallery-sheets' => 'nickel-alloy-sheets',
    'gallery-wires' => 'nickel-alloy-wires',
    'pipe-tube' => 'nickel-alloy-pipes',
    'pipe-fitting' => 'nickel-alloy-fittings',
    'bar-rod' => 'nickel-alloy-bars',
    'sheet-coil' => 'nickel-alloy-sheets',
    'wire' => 'nickel-alloy-wires',
    'metal-price' => 'nickel-price',
    'cobalt-price' => 'nickel-price',
    'molybdenum-price' => 'nickel-price',
    'niobium-price' => 'nickel-price',
    'pipe-schedule-calculator' => 'nickel-alloy-weight-calculator',
    'alloy-unit-conversion' => 'tools',
];

/**
 * Articles of the old website (/exomet/media/media-140/media.html) that people still find in Google => the page that covers the subject now.
 * Articles without a matching page are left out on purpose: they show "Page not found".
 */
const EX_OLD_ARTICLES = [
    'eddy-current-testing' => [138, 140],
    'hydrostatic-testing' => [136],
    'services' => [115, 135],
    'forgings' => [110],
    'nickel-alloy-plate' => [25],
    'nickel-alloy-wire' => [58],
    'monel' => [26, 64],
    'monel-400' => [3, 59],
    'valves' => [17],
    'inconel' => [11, 27, 33, 44, 79],
    'inconel-600' => [66, 103],
    'inconel-625' => [16, 60, 69, 77],
    'inconel-718' => [62],
    'incoloy' => [10, 28, 47, 51],
    'incoloy-800' => [8, 97],
    'hastelloy' => [12, 15, 48, 91, 102, 109, 123],
    'hastelloy-c-276' => [63, 78],
    'hastelloy-x' => [19],
    'stellite' => [73, 116],
    'nickel-alloy-grades-comparison' => [6, 13, 18, 20, 21, 34, 35, 36, 37, 38, 53, 54, 56, 57, 61, 65, 70, 76, 80, 81, 82, 93, 95, 101, 104, 106, 137],
    'grades' => [32, 71, 72],
    'aerospace' => [5],
    'automotive' => [75],
    'electric-telecom' => [107],
    'marine' => [22],
    'oil-gas' => [24],
    'power-generation' => [74],
    'thermal-processing' => [108, 141],
];

/** The old website's lists of articles => the page that takes their place. */
const EX_OLD_ARTICLE_LISTS = [
    'alloy-knowledge' => 'grades',
    'applications' => 'solutions',
    'chemical-element' => 'nickel-alloy-grades-comparison',
    'leads' => 'grades',
    'metal-technology' => 'services',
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
    if (preg_match('~^/(?:exomet/media/)?media-(\d+)(?:/media)?(?:\.html|\.php)?/?$~', $path, $m)) {
        foreach (EX_OLD_ARTICLES as $slug => $numbers) {
            if (in_array((int) $m[1], $numbers, true)) {
                return '/' . $slug;
            }
        }
        return null;
    }
    if (preg_match('~^/exomet/media/([a-z-]+)(?:/|/index\.html)?$~', $path, $m)) {
        return isset(EX_OLD_ARTICLE_LISTS[$m[1]]) ? '/' . EX_OLD_ARTICLE_LISTS[$m[1]] : null;
    }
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
    if (ex_page_exists($slug)) {
        return in_array($slug, ['header', 'footer', 'quote-popup', 'submit-quote'], true) ? null : '/' . $slug;
    }
    return ex_old_product($slug);
}

/** The former pages for one alloy in one form, such as /inconel-718-flange => the page about that alloy. */
function ex_old_product(string $slug): ?string
{
    $groups = [];
    foreach (EX_PRODUCTS as $group => [, $items]) {
        $groups += [$group => $group] + array_fill_keys(array_keys($items), $group);
    }
    // Longest match first, so /hastelloy-c-22hs-pipes is C-22HS and not C-22 or C.
    $found = '';
    foreach (array_keys(ex_grades()) as $grade) {
        if (str_starts_with($slug, $grade . '-') && isset($groups[substr($slug, strlen($grade) + 1)]) && strlen($grade) > strlen($found)) {
            $found = $grade;
        }
    }
    if ($found === '') {
        return null;
    }
    foreach (EX_FORM_BUYING[$found] ?? [] as $page => $name) {
        if ($groups[substr($page, strlen($found) + 1)] === $groups[substr($slug, strlen($found) + 1)]) {
            return '/' . $page;
        }
    }
    return '/' . $found;
}
