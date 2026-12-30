<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/layout.php';
ex_require_admin();

$rootDir = dirname(__DIR__);
$msg = '';
$err = '';

/** Title and description as they stand in a page file: patterns for HTML pages, then for pages that use ex_page_top(). null when the page builds its title from the alloy data. */
function ex_seo_patterns(string $source): ?array
{
    if (stripos($source, '<title>') !== false && !str_contains($source, '<title><?')) {
        return ['title' => '/(<title>)(.*?)(<\/title>)/is', 'description' => '/(<meta\s+name="description"\s+content=")([^"]*)(")/i', 'php' => false];
    }
    if (preg_match("/^    'title' => '/m", $source)) {
        return ['title' => "/^(    'title' => ')((?:[^'\\\\]|\\\\.)*)(',)/m", 'description' => "/^(    'description' => ')((?:[^'\\\\]|\\\\.)*)(',)/m", 'php' => true];
    }
    return null;
}

// Handle SEO title / meta description edit for a root .php page
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ex_verify_csrf($_POST['csrf'] ?? null)) {
    $file = basename((string) ($_POST['file'] ?? ''));
    $title = trim((string) ($_POST['page_title'] ?? ''));
    $desc  = trim((string) ($_POST['meta_desc'] ?? ''));
    $target = $rootDir . DIRECTORY_SEPARATOR . $file;

    if (str_ends_with($file, '.php') && is_file($target) && !in_array($file, ['header.php', 'footer.php', 'submit-quote.php', 'quote-popup.php', 'mcp.php'], true)) {
        $content = (string) file_get_contents($target);
        $patterns = ex_seo_patterns($content);
        if ($patterns === null) {
            $err = "The title of {$file} is made from the alloy data, so it cannot be changed here.";
        } else {
            foreach (['title' => $title, 'description' => $desc] as $part => $text) {
                if ($text !== '') {
                    $text = $patterns['php'] ? addcslashes($text, "'\\") : ex_h($text);
                    $content = preg_replace_callback($patterns[$part], static fn(array $m): string => $m[1] . $text . $m[3], $content, 1) ?? $content;
                }
            }
            file_put_contents($target, $content);
            $msg = "Updated SEO metadata for {$file}.";
        }
    } else {
        $err = 'Invalid page selected.';
    }
}

$q = trim((string) ($_GET['q'] ?? ''));
$editFile = basename((string) ($_GET['edit'] ?? ''));

$allFiles = array_map('basename', glob($rootDir . DIRECTORY_SEPARATOR . '*.php') ?: []);
$exclude = ['header.php', 'footer.php', 'submit-quote.php', 'quote-popup.php', 'mcp.php'];
$allFiles = array_values(array_filter($allFiles, static fn(string $f): bool => !in_array($f, $exclude, true)));
sort($allFiles);

if ($q !== '') {
    $allFiles = array_values(array_filter($allFiles, static fn(string $f): bool => stripos($f, $q) !== false));
}

$displayFiles = array_slice($allFiles, 0, 60);

ex_admin_header('PHP Pages Manager', 'pages');
?>
<?php if ($msg): ?><div class="alert alert-ok"><?= ex_h($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-err"><?= ex_h($err) ?></div><?php endif; ?>

<?php if ($editFile !== '' && is_file($rootDir . '/' . $editFile) && str_ends_with($editFile, '.php') && ($patterns = ex_seo_patterns($raw = (string) file_get_contents($rootDir . '/' . $editFile)))):
  $current = static function (string $part) use ($patterns, $raw): string {
      preg_match($patterns[$part], $raw, $m);
      return $patterns['php'] ? stripslashes($m[2] ?? '') : html_entity_decode($m[2] ?? '', ENT_QUOTES);
  };
?>
  <div class="card">
    <h2>Edit SEO Metadata: <?= ex_h($editFile) ?></h2>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= ex_h(ex_csrf_token()) ?>" />
      <input type="hidden" name="file" value="<?= ex_h($editFile) ?>" />
      <div class="fg"><label>Page &lt;title&gt;</label><input type="text" name="page_title" value="<?= ex_h($current('title')) ?>" /></div>
      <div class="fg"><label>Meta Description</label><textarea name="meta_desc" rows="3"><?= ex_h($current('description')) ?></textarea></div>
      <div style="display:flex; gap:10px;">
        <button type="submit" class="btn btn-primary">Save Page SEO</button>
        <a href="pages.php" class="btn btn-danger">Cancel</a>
      </div>
    </form>
  </div>
<?php endif; ?>

<div class="card">
  <form method="get" style="display:flex; gap:10px; margin-bottom:18px;">
    <input type="text" name="q" value="<?= ex_h($q) ?>" placeholder="Search root .php pages (e.g. monel-400, 625, aerospace, about)..." style="flex:1; padding:10px 14px; border-radius:8px; border:1px solid rgba(255,255,255,0.12); background:#111827; color:#fff;" />
    <button type="submit" class="btn btn-primary">Search</button>
    <?php if ($q !== ''): ?><a href="pages.php" class="btn btn-danger">Reset</a><?php endif; ?>
  </form>
  <p style="color:#94A3B8; font-size:13px; margin-bottom:14px;">Showing <?= count($displayFiles) ?> of <?= count($allFiles) ?> root PHP pages.</p>
  <table>
    <thead>
      <tr>
        <th>PHP Filename (Root Folder)</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($displayFiles as $f): ?>
        <tr>
          <td><strong><?= ex_h($f) ?></strong></td>
          <td style="display:flex; gap:8px;">
            <a href="../<?= ex_h($f) ?>" target="_blank" class="btn btn-primary btn-sm">Open Live</a>
            <?php if (ex_seo_patterns((string) file_get_contents($rootDir . '/' . $f))): ?><a href="pages.php?edit=<?= urlencode($f) ?>" class="btn btn-gold btn-sm">Edit SEO</a><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php ex_admin_footer(); ?>
