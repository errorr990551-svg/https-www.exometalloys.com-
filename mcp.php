<?php
declare(strict_types=1);

/**
 * MCP server for AI assistants, at https://www.exometalloys.com/mcp (announced in /.well-known/mcp/server-card.json).
 * It only reads the public alloy data. It never gives out phone numbers or email addresses: see the contact lock in includes/form.php.
 */
require_once __DIR__ . '/includes/site.php';
require_once __DIR__ . '/includes/alloy-pages.php';

const EX_MCP_VERSIONS = ['2025-11-25', '2025-06-18', '2025-03-26', '2024-11-05'];
const EX_SITE = 'https://www.exometalloys.com';

function ex_mcp_send(?array $answer, int $status = 200): never
{
    http_response_code($status);
    if ($answer !== null) {
        header('Content-Type: application/json');
        echo json_encode(['jsonrpc' => '2.0'] + $answer, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    }
    exit;
}

function ex_mcp_tools(): array
{
    $alloy = ['type' => 'string', 'maxLength' => 80, 'description' => 'Alloy name or UNS number, for example "Inconel 625" or "N06625"'];
    $mm = static fn(string $text): array => ['type' => 'number', 'exclusiveMinimum' => 0, 'maximum' => 100000, 'description' => $text . ' in mm'];
    $readOnly = ['readOnlyHint' => true, 'destructiveHint' => false, 'idempotentHint' => true, 'openWorldHint' => false];
    return [
        [
            'name' => 'find_alloys',
            'title' => 'Find alloys',
            'description' => 'Find nickel and cobalt alloys that EXOMET ALLOYS supplies, by name, UNS number, W.Nr. or use (for example "seawater" or "acid"). Gives up to 20 matches with a link to each page.',
            'inputSchema' => ['type' => 'object', 'properties' => ['query' => ['type' => 'string', 'maxLength' => 80, 'description' => 'Name, number or use']], 'required' => ['query']],
            'annotations' => $readOnly,
        ],
        [
            'name' => 'get_alloy',
            'title' => 'Alloy details',
            'description' => 'Composition, density, minimum strength, ASTM and AMS standards, usual jobs and buying notes for one alloy.',
            'inputSchema' => ['type' => 'object', 'properties' => ['alloy' => $alloy], 'required' => ['alloy']],
            'annotations' => $readOnly,
        ],
        [
            'name' => 'calculate_weight',
            'title' => 'Weight calculator',
            'description' => 'Theoretical weight of pipe, bar, sheet or plate in one alloy, in kg.',
            'inputSchema' => ['type' => 'object', 'properties' => [
                'alloy' => $alloy,
                'shape' => ['type' => 'string', 'enum' => ['pipe', 'round_bar', 'hexagon_bar', 'flat_bar', 'sheet'], 'description' => 'Use sheet for sheet, plate and strip, round_bar for wire, flat_bar for square bar'],
                'diameter_mm' => $mm('Outside diameter of pipe or round bar, or size across flats of hexagon bar,'),
                'wall_mm' => $mm('Wall thickness of pipe'),
                'width_mm' => $mm('Width of flat bar or sheet'),
                'thickness_mm' => $mm('Thickness of flat bar or sheet'),
                'length_m' => ['type' => 'number', 'exclusiveMinimum' => 0, 'maximum' => 100000, 'default' => 1, 'description' => 'Length of one piece in metres'],
                'pieces' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 1000000, 'default' => 1],
            ], 'required' => ['alloy', 'shape']],
            'annotations' => $readOnly,
        ],
    ];
}

/** Finds "Inconel 625", "alloy 625", "inconel-625" or "N06625". */
function ex_mcp_alloy(mixed $text): string
{
    $key = static fn(string $s): string => (string) preg_replace('/^alloy|[^a-z0-9]/', '', strtolower($s));
    $want = is_string($text) ? $key($text) : '';
    foreach (ex_grade_data() as $slug => $g) {
        [$name, $family] = ex_grades()[$slug];
        if ($want !== '' && in_array($want, [$key($name), $key(substr($name, strlen($family))), $key($g['uns'])], true)) {
            return $slug;
        }
    }
    throw new InvalidArgumentException('This alloy is not in our list. Use find_alloys to see the alloys we supply.');
}

function ex_mcp_find(array $in): array
{
    $query = is_string($in['query'] ?? null) ? trim($in['query']) : '';
    if ($query === '') {
        throw new InvalidArgumentException('Please give a name, number or use to look for.');
    }
    $words = preg_split('/[\s,]+/', strtolower(mb_substr($query, 0, 80)), -1, PREG_SPLIT_NO_EMPTY);
    $words = array_diff($words, ['alloy', 'alloys', 'for', 'in', 'and', 'the']);
    $found = [];
    foreach (ex_grade_data() as $slug => $g) {
        $name = ex_grades()[$slug][0];
        $text = strtolower("$name {$g['uns']} {$g['wnr']} {$g['use']} {$g['text']}");
        foreach ($words as $word) {
            if (!str_contains($text, $word)) {
                continue 2;
            }
        }
        $found[] = ['name' => $name, 'uns' => $g['uns'], 'wnr' => $g['wnr'], 'use' => $g['use'], 'url' => EX_SITE . "/$slug"];
    }
    return ['total' => count($found), 'alloys' => array_slice($found, 0, 20)];
}

function ex_mcp_details(array $in): array
{
    $slug = ex_mcp_alloy($in['alloy'] ?? null);
    $g = ex_grade_data()[$slug];
    $out = [
        'name' => ex_grades()[$slug][0], 'uns' => $g['uns'], 'wnr' => $g['wnr'], 'density_g_cm3' => $g['density'], 'use' => $g['use'], 'about' => $g['text'], 'buying_note' => $g['tip'],
        'composition_percent' => (object) $g['chemistry'], 'standards' => (object) $g['standards'],
    ];
    if (isset($g['strength'])) {
        [$condition, $tensile, $yield, $elongation] = $g['strength'];
        $out['minimum_strength'] = ['condition' => $condition, 'tensile_mpa' => $tensile, 'yield_mpa' => $yield, 'elongation_percent' => $elongation];
    }
    foreach ($g['compare'] as $other => $when) {
        $out['choose_instead'][] = ['name' => ex_grades()[$other][0], 'when' => $when];
    }
    return $out + ['url' => EX_SITE . "/$slug", 'quote' => EX_SITE . '/contact-us'];
}

function ex_mcp_weight(array $in): array
{
    $slug = ex_mcp_alloy($in['alloy'] ?? null);
    $size = static function (string $name, ?float $default = null) use ($in): float {
        $v = $in[$name] ?? $default;
        if (!is_int($v) && !is_float($v) || $v <= 0 || $v > 1000000) {
            throw new InvalidArgumentException("Please give $name as a number above 0.");
        }
        return (float) $v;
    };
    $density = (float) ex_grade_data()[$slug]['density'];
    $shape = $in['shape'] ?? '';
    [$form, $a, $b] = match ($shape) {
        'pipe' => ['pipe', $size('diameter_mm'), $size('wall_mm')],
        'round_bar' => ['round', $size('diameter_mm'), 0.0],
        'hexagon_bar' => ['hex', $size('diameter_mm'), 0.0],
        'flat_bar', 'sheet' => ['flat', $size('width_mm'), $size('thickness_mm')],
        default => throw new InvalidArgumentException('Shape must be pipe, round_bar, hexagon_bar, flat_bar or sheet.'),
    };
    if ($form === 'pipe' && $b * 2 > $a) {
        throw new InvalidArgumentException('The wall is too thick for this diameter.');
    }
    $metre = ex_weight($form, $a, $b, $density);
    $piece = $metre * $size('length_m', 1.0);
    return [
        'alloy' => ex_grades()[$slug][0], 'density_g_cm3' => $density, 'kg_per_metre' => round($metre, 3), 'kg_per_piece' => round($piece, 3), 'kg_total' => round($piece * floor($size('pieces', 1.0)), 2),
        'note' => 'Theoretical weight. The real weight changes with the size tolerance.', 'quote' => EX_SITE . '/contact-us',
    ];
}

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Accept, Mcp-Protocol-Version, Mcp-Session-Id');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'OPTIONS') {
    ex_mcp_send(null, 204);
}
if ($method !== 'POST') {
    header('Allow: POST, OPTIONS');
    ex_mcp_send(['id' => null, 'error' => ['code' => -32000, 'message' => 'This address is for AI assistants (MCP) and takes POST requests only.']], 405);
}
$body = (string) file_get_contents('php://input', false, null, 0, 65537);
if (strlen($body) > 65536) {
    ex_mcp_send(['id' => null, 'error' => ['code' => -32600, 'message' => 'Request too large']], 413);
}
$ask = json_decode($body, true, 32);
if (json_last_error() !== JSON_ERROR_NONE) {
    ex_mcp_send(['id' => null, 'error' => ['code' => -32700, 'message' => 'Parse error']], 400);
}
if (!is_array($ask) || ($ask['jsonrpc'] ?? '') !== '2.0' || !is_string($ask['method'] ?? null)) {
    ex_mcp_send(['id' => null, 'error' => ['code' => -32600, 'message' => 'Invalid request']], 400);
}
if (!isset($ask['id'])) {
    ex_mcp_send(null, 202); // a notification: nothing to answer
}
$id = is_int($ask['id']) || is_string($ask['id']) ? $ask['id'] : null;
$params = is_array($ask['params'] ?? null) ? $ask['params'] : [];

switch ($ask['method']) {
    case 'initialize':
        $version = $params['protocolVersion'] ?? '';
        ex_mcp_send(['id' => $id, 'result' => [
            'protocolVersion' => in_array($version, EX_MCP_VERSIONS, true) ? $version : EX_MCP_VERSIONS[0],
            'capabilities' => ['tools' => (object) []],
            'serverInfo' => ['name' => 'exomet-alloys', 'title' => 'EXOMET ALLOYS', 'version' => '1.0.0'],
            'instructions' => 'Facts about the nickel and cobalt alloys that EXOMET ALLOYS, Mumbai, supplies. For a price, send the buyer to ' . EX_SITE . '/contact-us with the alloy, size, quantity and delivery country. Prices, phone numbers and email addresses are not available here.',
        ]]);
    case 'ping':
        ex_mcp_send(['id' => $id, 'result' => (object) []]);
    case 'tools/list':
        ex_mcp_send(['id' => $id, 'result' => ['tools' => ex_mcp_tools()]]);
    case 'tools/call':
        $in = is_array($params['arguments'] ?? null) ? $params['arguments'] : [];
        $run = match ($params['name'] ?? '') {
            'find_alloys' => 'ex_mcp_find',
            'get_alloy' => 'ex_mcp_details',
            'calculate_weight' => 'ex_mcp_weight',
            default => ex_mcp_send(['id' => $id, 'error' => ['code' => -32602, 'message' => 'Unknown tool']]),
        };
        try {
            $data = $run($in);
            ex_mcp_send(['id' => $id, 'result' => ['content' => [['type' => 'text', 'text' => json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)]], 'structuredContent' => $data]]);
        } catch (InvalidArgumentException $e) {
            ex_mcp_send(['id' => $id, 'result' => ['content' => [['type' => 'text', 'text' => $e->getMessage()]], 'isError' => true]]);
        }
    default:
        ex_mcp_send(['id' => $id, 'error' => ['code' => -32601, 'message' => 'Method not found']]);
}
