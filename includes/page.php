<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

/** Address of a CSS or JS file with a version number that changes when the file changes. */
function ex_asset(string $path): string
{
    return $path . '?v=' . substr((string) md5_file(dirname(__DIR__) . '/' . $path), 0, 8);
}

/**
 * Start an information page: head, menu and heading.
 * $page: type (schema.org page type, optional), slug, parent ([name, slug] of the page above it, optional), name (short, for the breadcrumb), title, description, h1, lead (may hold links), faq (question => answer),
 * photo ([file in exomet/image/photos, description], optional), facts (label => value, optional): shown beside the heading.
 */
function ex_page_top(array $page): void
{
    global $exSettings;
    $exSettings = ExometDB::getSettings();
    $url = 'https://www.exometalloys.com/' . $page['slug'];
    $site = 'https://www.exometalloys.com/';
    $crumbs = [['Home', $site]];
    if (isset($page['parent'])) {
        $crumbs[] = [$page['parent'][0], $site . $page['parent'][1]];
    }
    $crumbs[] = [$page['name'], $url];
    $graph = [
        ['@type' => $page['type'] ?? 'WebPage', '@id' => $url, 'url' => $url, 'name' => $page['h1'], 'description' => $page['description'], 'inLanguage' => 'en',
            'isPartOf' => ['@id' => $site . '#website'], 'publisher' => ['@id' => $site . '#organization'], 'breadcrumb' => ['@id' => $url . '#breadcrumb']],
        ['@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => array_map(
            fn(int $i, array $c): array => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]],
            array_keys($crumbs),
            $crumbs
        )],
        ['@type' => 'WebSite', '@id' => $site . '#website', 'name' => 'EXOMET ALLOYS', 'url' => $site, 'publisher' => ['@id' => $site . '#organization']],
        ['@type' => 'Organization', '@id' => $site . '#organization', 'name' => 'EXOMET ALLOYS', 'url' => $site],
    ];
    if (!empty($page['faq'])) {
        $graph[] = ex_faq_schema($page['faq'], $url);
    }
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= ex_h($page['title']) ?></title>
  <link rel="canonical" href="<?= ex_h($url) ?>">
  <meta name="description" content="<?= ex_h($page['description']) ?>" />
  <meta property="og:title" content="<?= ex_h($page['title']) ?>" />
  <meta property="og:description" content="<?= ex_h($page['description']) ?>" />
  <meta property="og:url" content="<?= ex_h($url) ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="EXOMET ALLOYS" />
  <meta property="og:image" content="https://www.exometalloys.com/exomet/logo-full.png" />
  <link rel="shortcut icon" href="exomet/favicon.ico" />
  <link rel="stylesheet" href="<?= ex_asset('exomet/shared-layout.css') ?>" />
  <link rel="stylesheet" href="<?= ex_asset('exomet/info-pages.css') ?>" />
  <script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
</head>
<body class="xi">
  <?php include dirname(__DIR__) . '/header.php'; ?>
  <main>
  <div class="xi-hero">
    <div class="xi-wrap<?= isset($page['photo']) || !empty($page['facts']) ? ' xi-split' : '' ?>">
      <div>
      <nav aria-label="Breadcrumb"><a href="/">Home</a> <span aria-hidden="true">/</span> <?php if (isset($page['parent'])): ?><a href="/<?= ex_h($page['parent'][1]) ?>"><?= ex_h($page['parent'][0]) ?></a> <span aria-hidden="true">/</span> <?php endif; ?><span aria-current="page"><?= ex_h($page['name']) ?></span></nav>
      <h1><?= ex_h($page['h1']) ?></h1>
      <p><?= $page['lead'] ?></p>
      <div class="xi-actions">
        <button type="button" class="xi-btn js-open-quote">Get a Quote</button>
        <a class="xi-btn xi-btn-line" href="/contact-us" data-contact="whatsapp"><span data-text="WhatsApp {}">Chat on WhatsApp</span></a>
      </div>
      </div>
<?php if (isset($page['photo'])): ?>
      <div class="xi-photo"><?php ex_photo($page['photo'][0], $page['photo'][1], '(max-width: 860px) 92vw, 430px', true); ?></div>
<?php elseif (!empty($page['facts'])): ?>
      <dl class="xi-facts"><?php foreach ($page['facts'] as $label => $value): ?><div><dt><?= ex_h($label) ?></dt><dd><?= ex_h($value) ?></dd></div><?php endforeach; ?></dl>
<?php endif; ?>
    </div>
  </div>
  <div class="xi-wrap xi-body">
    <?php
}

/** Questions and answers. Use the same list as the page's faq entry. */
function ex_faq(array $faq): void
{
    foreach ($faq as $q => $a) {
        echo '<details class="xi-faq"><summary>' . ex_h($q) . '</summary><p>' . $a . "</p></details>\n";
    }
}

/** The same questions for search engines. */
function ex_faq_schema(array $faq, string $url): array
{
    return ['@type' => 'FAQPage', '@id' => $url . '#faq', 'mainEntity' => array_map(
        fn(string $q, string $a): array => ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($a)]],
        array_keys($faq),
        array_values($faq)
    )];
}

/** The block of questions above the footer. $set is a file from includes/faqs: ['heading' => ..., 'faq' => [question => answer]]. */
function ex_faq_section(array $set): void
{
    $slug = basename((string) $_SERVER['SCRIPT_NAME'], '.php');
    $url = 'https://www.exometalloys.com/' . ($slug === 'index' ? '' : $slug);
    ?>
<section class="ex-faqs" id="faq" aria-labelledby="faq-title">
  <h2 id="faq-title"><?= ex_h($set['heading']) ?></h2>
  <div class="ex-faqs-list">
<?php ex_faq($set['faq']); ?>
  </div>
<?php if (empty($GLOBALS['exCtaShown'])) { ex_guide_cta($GLOBALS['exCtaText'] ?? 'Send your list for a price'); } ?>
</section>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org'] + ex_faq_schema($set['faq'], $url), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php
}

/** A table. With more than three columns it scrolls sideways on phones. $rows may hold HTML. */
function ex_table(array $head, array $rows): void
{
    echo count($head) > 3
        ? '<div class="xi-scroll xi-wide" tabindex="0" role="region" aria-label="' . ex_h($head[0]) . ' table">'
        : '<div class="xi-scroll">';
    echo '<table><thead><tr>';
    foreach ($head as $h) {
        echo '<th scope="col">' . ex_h($h) . '</th>';
    }
    echo "</tr></thead><tbody>\n";
    foreach ($rows as $r) {
        echo '<tr><th scope="row">' . array_shift($r) . '</th>';
        foreach ($r as $c) {
            echo '<td>' . $c . '</td>';
        }
        echo "</tr>\n";
    }
    echo "</tbody></table></div>\n";
}

/** The quote button that ends a buying guide (includes/guides). */
function ex_guide_cta(string $button): void
{
    $GLOBALS['exCtaShown'] = true;
    echo '<div class="ex-guide-cta"><button type="button" class="js-open-quote">' . ex_h($button) . '</button>'
        . '<p>From 1 kg to bulk. EN 10204 3.1 certificate with every order. Price within 24 hours. <a href="/how-to-order">How to order</a></p></div>' . "\n";
}

function ex_page_bottom(): void
{
    global $exSettings;
    ?>
  </div>
  </main>
  <?php include dirname(__DIR__) . '/footer.php'; ?>
</body>
</html>
    <?php
}
