<?php
declare(strict_types=1);
require_once __DIR__ . '/page.php';
require_once __DIR__ . '/site.php';

/**
 * Builds the alloy, family, product and industry pages from the facts in grades.php and products.php.
 * A page file such as inconel-625.php only calls ex_grade_page('inconel-625').
 */

const EX_ELEMENTS = ['Ni' => 'Nickel', 'Cu' => 'Copper', 'Fe' => 'Iron', 'Mn' => 'Manganese', 'Si' => 'Silicon', 'C' => 'Carbon', 'Al' => 'Aluminium', 'Ti' => 'Titanium',
    'Cr' => 'Chromium', 'Mo' => 'Molybdenum', 'Nb' => 'Niobium', 'Co' => 'Cobalt', 'W' => 'Tungsten', 'N' => 'Nitrogen', 'Zr' => 'Zirconium', 'Y' => 'Yttrium', 'B' => 'Boron',
    'V' => 'Vanadium', 'La' => 'Lanthanum', 'S' => 'Sulphur', 'Nb+Ta' => 'Niobium + tantalum', 'Al+Ti' => 'Aluminium + titanium', 'Y2O3' => 'Yttrium oxide'];

const EX_KINDS = [
    'solid' => ['Not hardened by heat', 'Heat treatment only softens this alloy. Extra strength comes from cold working.'],
    'age' => ['Hardened by heat (aged)', 'This alloy is delivered soft for machining, or already aged to full strength. Say which one you need.'],
    'ods' => ['Strengthened by oxide powder', 'The strength comes from fine oxide powder inside the metal, so it stays strong close to its melting point.'],
    'wear' => ['Hard cobalt alloy', 'Hard particles in the metal carry the wear. Parts are cast or welded on, and then ground to size.'],
];

/** Who owns the trade name of each family. */
const EX_OWNERS = ['Monel' => 'Special Metals Corporation', 'Inconel' => 'Special Metals Corporation', 'Incoloy' => 'Special Metals Corporation', 'Nimonic' => 'Special Metals Corporation',
    'Hastelloy' => 'Haynes International, Inc.', 'Stellite' => 'Kennametal Inc.', 'Nitronic' => 'Cleveland-Cliffs'];

/** Form in a list of standards => product page. */
const EX_FORM_PAGES = [
    'Seamless pipe and tube' => 'seamless-pipe-tube', 'Seamless pipe' => 'seamless-pipe-tube', 'Seamless tube' => 'seamless-pipe-tube', 'Tube' => 'seamless-pipe-tube', 'Heat-exchanger tube' => 'seamless-pipe-tube',
    'Welded pipe' => 'welded-pipe-tube', 'Welded tube' => 'welded-pipe-tube', 'Fittings' => 'fittings', 'Forgings' => '/forgings',
    'Plate, sheet and strip' => 'sheets', 'Plate and sheet' => 'sheets', 'Sheet and plate' => 'sheets', 'Plate and strip' => 'sheets', 'Sheet and strip' => 'sheets', 'Sheet' => 'sheet',
    'Bar' => 'round-bar-rod', 'Bar and wire' => 'round-bar-rod', 'Bar and forgings' => 'round-bar-rod', 'Bar and rings' => 'round-bar-rod', 'Oilfield bar' => 'round-bar-rod', 'Spring wire' => 'wire',
    'Welding wire' => 'filler-metal', 'Welding rod and wire' => 'filler-metal', 'Electrodes' => 'welding-electrode',
];

function ex_grade_data(): array
{
    static $data = null;
    return $data ??= require __DIR__ . '/grades.php';
}

/** Density for reading: two decimals, or "about 8.6" where makers publish different figures. */
function ex_density(array $g): string
{
    return isset($g['about']) ? 'about ' . number_format($g['density'], 1) : number_format($g['density'], 2);
}

function ex_product_data(): array
{
    static $data = null;
    return $data ??= require __DIR__ . '/products.php';
}

/** 5.82 kg, 58.2 kg, 1,164 kg */
function ex_kg(float $kg): string
{
    return number_format($kg, $kg >= 100 ? 0 : ($kg >= 10 ? 1 : ($kg >= 1 ? 2 : 3))) . ' kg';
}

/** Weight in kg of one metre (or one square metre for sheet). Sizes in mm, density in g/cm3. */
function ex_weight(string $shape, float $a, float $b, float $density): float
{
    return $density / 1000 * match ($shape) {
        'pipe' => M_PI * ($a - $b) * $b,
        'round', 'wire' => M_PI * $a * $a / 4,
        'hex' => sqrt(3) / 2 * $a * $a,
        'flat', 'width' => $a * $b,
        'sheet' => $a * 1000,
    };
}

function ex_photo(string $name, string $alt, string $sizes, bool $first = false): void
{
    $base = 'exomet/image/photos/' . $name . '-';
    $set = [];
    foreach ([320, 500, 720, 1000, 1200] as $w) {
        if (is_file(dirname(__DIR__) . "/$base$w.webp")) {
            $set[] = "$base$w.webp {$w}w";
        }
    }
    [$w, $h] = getimagesize(dirname(__DIR__) . "/{$base}500.webp");
    echo '<img src="' . $base . '500.webp" srcset="' . implode(', ', $set) . '" sizes="' . $sizes . '" width="' . $w . '" height="' . $h . '" alt="' . ex_h($alt) . '"' . ($first ? ' fetchpriority="high"' : ' loading="lazy"') . '>';
}

/** A page description with the longest ending that keeps it at 160 letters or fewer. */
function ex_fit(string $text, string ...$endings): string
{
    foreach ($endings as $ending) {
        if (mb_strlen($text . $ending) <= 160) {
            return $text . $ending;
        }
    }
    return $text;
}

/** Boxes with links. $items: address => [title, line below it]. */
function ex_link_cards(array $items): void
{
    echo '<ul class="xi-cards">';
    foreach ($items as $href => [$title, $line]) {
        echo '<li><a href="/' . $href . '"><span><strong>' . ex_h($title) . '</strong>' . ex_h($line) . '</span></a></li>';
    }
    echo "</ul>\n";
}

function ex_owner_note(string $family): void
{
    if (isset(EX_OWNERS[$family])) {
        echo '<p class="xi-small">' . $family . ' is a trademark of ' . ex_h(rtrim(EX_OWNERS[$family], '.')) . '. EXOMET ALLOYS is an independent supplier. We quote and certify by UNS or W.Nr. number and by standard, and the certificate names the mill that made the metal.</p>' . "\n";
    }
}

function ex_grade_page(string $slug): void
{
    [$name, $family] = ex_grades()[$slug];
    $g = ex_grade_data()[$slug];
    $products = ex_product_data();
    $numbers = array_filter([$g['uns'] ? 'UNS ' . $g['uns'] : '', $g['wnr'] ? 'W.Nr. ' . $g['wnr'] : '']);
    $facts = array_filter(['UNS number' => $g['uns'], 'W.Nr.' => $g['wnr'], 'Density' => ex_density($g) . ' g/cm³', 'Type' => EX_KINDS[$g['kind']][0]]);
    ex_page_top([
        'slug' => $slug,
        'parent' => [$family, strtolower($family)],
        'name' => $name,
        'title' => $name . ($g['uns'] ? " ({$g['uns']})" : '') . ': Composition, Standards, Bulk Price — EXOMET ALLOYS',
        'description' => ex_fit("$name" . ($numbers ? ' (' . implode(', ', $numbers) . ')' : '') . '. ' . $g['use'] . '.', ' Composition, standards, weights and a bulk quote within 24 hours.', ' Standards, weights and a bulk quote in 24 hours.', ' Bulk quote in 24 hours.'),
        'h1' => $name . ($g['uns'] ? " (UNS {$g['uns']})" : ''),
        'lead' => ex_h($g['use']) . '.',
        'facts' => $facts,
    ]);

    echo '<h2>What ' . ex_h($name) . ' is</h2><p>' . ex_h($g['text']) . '</p><p>' . ex_h(EX_KINDS[$g['kind']][1]) . "</p>\n";

    echo '<h2>Composition in % by weight</h2>';
    $rows = [];
    foreach ($g['chemistry'] as $el => $limit) {
        $rows[] = [isset(EX_ELEMENTS[$el]) ? EX_ELEMENTS[$el] . (strlen($el) < 3 ? " ($el)" : '') : $el, ex_h($limit)];
    }
    echo '<div class="xi-half">';
    ex_table(['Element', 'Limit'], $rows);
    echo '</div>';
    if (isset($g['strength'])) {
        [$condition, $tensile, $yield, $elongation] = $g['strength'];
        echo '<h2>Lowest strength you should accept</h2><p>These are the minimum values in the standard at room temperature. The certificate for your lot must show the same or higher figures.</p>';
        ex_table(['Condition and standard', 'Tensile strength', 'Yield strength (0.2%)', 'Elongation'], [[ex_h($condition), $tensile . ' MPa', $yield . ' MPa', $elongation . '%']]);
    }

    echo '<h2>Forms, standards and sizes</h2>';
    if ($g['standards']) {
        $rows = [];
        foreach ($g['standards'] as $form => $standard) {
            $page = EX_FORM_PAGES[$form] ?? null;
            $href = $page === null ? null : ($page[0] === '/' ? $page : "/nickel-alloy-$page");
            $rows[] = [$href ? '<a href="' . $href . '">' . $form . '</a>' : $form, ex_h($standard)];
        }
        ex_table(['Form', 'Standard'], $rows);
        if ($g['kind'] !== 'wear') {
            echo '<p>We supply pipe and tube from 3 to 600 mm outside diameter, bar from 3 to 600 mm, plate up to 100 mm, strip from 0.05 mm and wire from 0.05 mm. Each <a href="/nickel-alloy">product page</a> has the full size range. Rare grades may need a mill lot for some sizes.</p>';
        }
    } elseif ($g['kind'] === 'wear') {
        echo '<p>This alloy is bought by its chemistry and hardness, since no common ASTM product standard covers it. Send the drawing or data sheet you work to, and we quote cast parts, welding rod or powder to match.</p>';
    } else {
        echo '<p>There is no widely used ASTM standard for this alloy. Send the standard or data sheet named on your drawing with the form and size, and we quote to that document.</p>';
    }
    if (isset(EX_FORM_BUYING[$slug])) {
        echo '<p>Buying one form only? See ';
        echo implode(', ', array_map(fn(string $h, string $l): string => '<a href="/' . $h . '">' . $l . '</a>', array_keys(EX_FORM_BUYING[$slug]), EX_FORM_BUYING[$slug])) . '.</p>';
    }

    if ($g['kind'] !== 'wear') {
        $d = $g['density'];
        echo '<h2>Weight for your order plan</h2>';
        ex_table(['Item in ' . $name, 'Weight'], [
            ['Pipe, 2 inch schedule 40S', ex_kg(ex_weight('pipe', 60.3, 3.91, $d)) . ' per metre'],
            ['Round bar, 25 mm', ex_kg(ex_weight('round', 25, 0, $d)) . ' per metre'],
            ['Round bar, 100 mm', ex_kg(ex_weight('round', 100, 0, $d)) . ' per metre'],
            ['Sheet, 2 mm', ex_kg(ex_weight('sheet', 2, 0, $d)) . ' per square metre'],
            ['Plate, 12 mm', ex_kg(ex_weight('sheet', 12, 0, $d)) . ' per square metre'],
            ['Wire, 1.2 mm', number_format(1 / ex_weight('wire', 1.2, 0, $d)) . ' metres per kg'],
        ]);
        echo '<p>Use the <a href="/nickel-alloy-weight-calculator">weight calculator</a> for other sizes.</p>';
    }

    echo '<h2>Before you order in bulk</h2><p class="xi-note">' . ex_h($g['tip']) . '</p>';
    echo '<ul><li>Send the alloy number, standard, condition, size, quantity and delivery port.</li><li>Ask for one heat per size, and you check one certificate in place of many.</li><li>For repeat needs, add the yearly weight. It can bring the price of a mill lot within reach.</li></ul>';

    echo '<h2>' . ex_h($name) . ' or another alloy?</h2>';
    $rows = [];
    foreach ($g['compare'] as $other => $why) {
        $rows[] = ['<a href="/' . $other . '">' . ex_grades()[$other][0] . '</a>', ucfirst(ex_h($why))];
    }
    ex_table(['Look at', 'Why'], $rows);
    echo '<p>See all <a href="/' . strtolower($family) . '">' . $family . ' grades</a>, or put two alloys next to each other in the <a href="/nickel-alloy-grades-comparison">grade comparison</a>.</p>';
    ex_owner_note($family);
    ex_page_end($slug, "Get a bulk price for $name");
}

/** The quote button and the end of the page. When includes/faqs has questions for this page, the footer prints them with the button. */
function ex_page_end(string $slug, string $button): void
{
    $GLOBALS['exCtaText'] = $button;
    if (empty($GLOBALS['exCtaShown']) && !is_file(__DIR__ . '/faqs/' . $slug . '.php')) {
        ex_guide_cta($button);
    }
    ex_page_bottom();
}

/** Table of all grades in a family. */
function ex_family_table(string $family): void
{
    $rows = [];
    foreach (EX_GRADES[$family] as $code) {
        $slug = strtolower("$family-$code");
        $g = ex_grade_data()[$slug];
        $rows[] = ['<a href="/' . $slug . '">' . "$family $code" . '</a>', $g['uns'] ?: '–', $g['wnr'] ?: '–', ex_h($g['use'])];
    }
    ex_table(["$family grade", 'UNS', 'W.Nr.', 'Usual jobs'], $rows);
}

/** A family page: heading, table of grades, buying guide and questions. $page as in ex_page_top. */
function ex_family_page(string $family, array $page): void
{
    ex_page_top($page + ['parent' => ['Alloy Grades', 'grades'], 'name' => $family]);
    foreach ($page['intro'] as $p) {
        echo "<p>$p</p>\n";
    }
    if (isset(EX_GRADES[$family])) {
        echo '<h2>All ' . $family . ' grades we supply</h2>';
        ex_family_table($family);
    }
    require __DIR__ . '/guides/' . $page['slug'] . '.php';
    ex_owner_note($family);
    ex_page_end($page['slug'], 'Get a bulk price');
}

/** An industry page: heading, buying guide and questions. */
function ex_industry_page(array $page): void
{
    ex_page_top($page + ['parent' => ['Industries', 'solutions']]);
    foreach ($page['intro'] as $p) {
        echo "<p>$p</p>\n";
    }
    require __DIR__ . '/guides/' . $page['slug'] . '.php';
    echo '<h2>Other industries</h2><p class="xi-links">';
    $links = [];
    foreach (EX_INDUSTRIES as $slug => [$name]) {
        if ($slug !== $page['slug']) {
            $links[] = '<a href="/' . $slug . '">' . ex_h($name) . '</a>';
        }
    }
    echo implode(' ', $links) . '</p>';
    ex_page_end($page['slug'], 'Send your parts list for a price');
}

/** Standards for one product => alloys, collected from the alloy facts. */
function ex_product_standards(array $product): array
{
    if (isset($product['standards'])) {
        return $product['standards'];
    }
    $by = [];
    foreach (ex_grade_data() as $slug => $g) {
        foreach ($product['forms'] as $form) {
            if (!isset($g['standards'][$form])) {
                continue;
            }
            foreach (preg_split('/, | and | or /', $g['standards'][$form]) as $standard) {
                if (preg_match('/^(ASTM [A-Z]\d+|ER[A-Za-z0-9-]+)/', $standard, $m)) {
                    $by[$m[1]][$slug] = '<a href="/' . $slug . '">' . ex_grades()[$slug][0] . '</a>';
                }
            }
        }
    }
    ksort($by, SORT_NATURAL);
    return array_map(fn(string $s, array $links): array => [$s, implode(', ', $links)], array_keys($by), $by);
}

/** Weights of common sizes in four alloys. */
function ex_weight_table(string $shape, array $rows, array $slugs): void
{
    $head = [['sheet' => 'Thickness', 'wire' => 'Diameter'][$shape] ?? 'Size'];
    foreach ($slugs as $s) {
        $head[] = ex_grades()[$s][0];
    }
    $out = [];
    foreach ($rows as $r) {
        $line = [ex_h($r[0])];
        foreach ($slugs as $s) {
            $kg = ex_weight($shape, $r[1], $r[2] ?? 0, ex_grade_data()[$s]['density']);
            $line[] = $shape === 'wire' ? number_format(1 / $kg, 1 / $kg < 100 ? 1 : 0) . ' m' : ex_kg($kg);
        }
        $out[] = $line;
    }
    ex_table($head, $out);
    echo '<p>' . (['sheet' => 'Weight of one square metre.', 'wire' => 'Metres in one kilo.'][$shape] ?? 'Weight of one metre.') . ' The <a href="/nickel-alloy-weight-calculator">weight calculator</a> does the same for any size and alloy.</p>';
}

function ex_product_page(string $type): void
{
    $p = ex_product_data()[$type];
    foreach (EX_PRODUCTS as $group => [$groupName, $items]) {
        if (isset($items[$type])) {
            break;
        }
    }
    $slug = "nickel-alloy-$type";
    ex_page_top([
        'slug' => $slug,
        'parent' => ['Nickel Alloy ' . $groupName, "nickel-alloy-$group"],
        'name' => $items[$type],
        'title' => $p['h1'] . ': Sizes and Bulk Price — EXOMET ALLOYS',
        'description' => ex_fit($p['h1'] . ' in Monel, Inconel, Incoloy and Hastelloy. ' . implode(', ', array_map(fn(string $k, string $v): string => "$k $v", array_keys(array_slice($p['sizes'], 0, 2)), array_slice($p['sizes'], 0, 2))) . '.', ' From 1 kg to bulk, price within 24 hours.', ' Price within 24 hours.'),
        'h1' => $p['h1'],
        'lead' => ex_h($p['lead']),
        'photo' => $p['photo'],
    ]);
    echo '<h2>Sizes we supply</h2><div class="xi-half">';
    ex_table(['Size', 'Range'], array_map(fn(string $k, string $v): array => [$k, ex_h($v)], array_keys($p['sizes']), $p['sizes']));
    echo '</div>';
    foreach ($p['text'] as $heading => $html) {
        echo '<h2>' . ex_h($heading) . "</h2>$html\n";
    }
    $standards = ex_product_standards($p);
    if ($standards) {
        $welding = str_starts_with($standards[0][0], 'E');
        echo '<h2>' . ($welding ? 'Which code for which alloy' : 'Which standard for which alloy') . '</h2>';
        ex_table([$welding ? 'AWS code' : 'Standard', 'Alloys'], $standards);
        if ($type === 'flange' || isset(EX_PRODUCTS['fittings'][1][$type])) {
            echo '<p>These standards cover the metal. The shape and size follow the ASME standards named above.</p>';
        }
    }
    if (isset($p['weights'])) {
        echo '<h2>Weight of common sizes</h2>';
        ex_weight_table($p['weights'][0], $p['weights'][1], ['monel-400', 'inconel-625', 'incoloy-800h', 'hastelloy-c-276']);
    }
    echo '<h2>An enquiry we can price straight away</h2><p class="xi-note">' . ex_h($p['order']) . '</p>';
    echo '<p>Not sure about a detail? Leave it open and tell us what the part does. See <a href="/how-to-order">how to order</a>.</p>';
    echo '<h2>Related products</h2><p class="xi-links">';
    foreach ($items as $other => $label) {
        if ($other !== $type) {
            echo '<a href="/nickel-alloy-' . $other . '">' . ex_h($label) . '</a> ';
        }
    }
    echo '<a href="/nickel-alloy">All products</a></p>';
    ex_page_end($slug, 'Get a bulk price');
}

/** Boxes for the product types of one group. */
function ex_group_cards(string $group): void
{
    $cards = [];
    foreach (EX_PRODUCTS[$group][1] as $type => $label) {
        $cards["nickel-alloy-$type"] = [$label, ex_product_data()[$type]['use']];
    }
    ex_link_cards($cards);
}

/** One alloy in one form, such as /inconel-600-wires. $page also holds grade, sizes, weights, text and order. */
function ex_form_page(array $page): void
{
    $slug = $page['slug'];
    [$name, $family] = ex_grades()[$page['grade']];
    $g = ex_grade_data()[$page['grade']];
    ex_page_top($page + ['parent' => [$name, $page['grade']],
        'facts' => array_filter(['Alloy' => $name, 'UNS number' => $g['uns'], 'W.Nr.' => $g['wnr'], 'Density' => ex_density($g) . ' g/cm³'])]);
    foreach ($page['text'] as $heading => $html) {
        echo '<h2>' . ex_h($heading) . "</h2>$html\n";
    }
    echo '<h2>Sizes and standards</h2>';
    ex_table(['What to order', 'Range or standard'], array_map(fn(string $k, string $v): array => [$k, $v], array_keys($page['sizes']), $page['sizes']));
    if (isset($page['weights'])) {
        echo '<h2>Weight of common sizes</h2>';
        ex_weight_table($page['weights'][0], $page['weights'][1], [$page['grade']]);
    }
    echo '<h2>An enquiry we can price straight away</h2><p class="xi-note">' . ex_h($page['order']) . '</p>';
    echo '<p>For composition and strength, see <a href="/' . $page['grade'] . '">' . $name . '</a>. For other alloys in this form, see <a href="/' . $page['more'][0] . '">' . $page['more'][1] . '</a>.</p>';
    ex_owner_note($family);
    ex_page_end($slug, "Get a bulk price for {$page['name']}");
}
