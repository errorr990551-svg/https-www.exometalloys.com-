<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/layout.php';

/**
 * Saves an uploaded banner as WebP in three sizes (computer, tablet, phone) so the home page stays fast.
 * Returns the file name to use; if the picture cannot be converted, the upload is kept as it is.
 */
function ex_banner_webp(string $dir, string $file): string
{
    if (!function_exists('imagewebp')) return $file;
    $src = @imagecreatefromstring((string) file_get_contents($dir . '/' . $file));
    if (!$src) return $file;
    $w = imagesx($src);
    $h = imagesy($src);
    $base = pathinfo($file, PATHINFO_FILENAME) . '-web';
    // Name ending, highest width, widest shape allowed (width / height); the middle of the picture is kept
    foreach ([['', 1920, 99], ['-tablet', 1280, 1280 / 700], ['-phone', 760, 760 / 700]] as [$end, $max, $shape]) {
        $cut = (int) min($w, round($h * $shape));
        $newW = min($max, $cut);
        $newH = max(1, (int) round($h * $newW / $cut));
        $img = imagecreatetruecolor($newW, $newH);
        imagefill($img, 0, 0, (int) imagecolorallocate($img, 255, 255, 255));
        imagecopyresampled($img, $src, 0, 0, intdiv($w - $cut, 2), 0, $newW, $newH, $cut, $h);
        if (!imagewebp($img, $dir . '/' . $base . $end . '.webp', 55)) return $file;
    }
    return $base . '.webp';
}
ex_require_admin();

$pdo = ExometDB::conn();
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!ex_verify_csrf($_POST['csrf'] ?? null)) {
        $err = 'Invalid CSRF token.';
    } else {
        $action = (string) ($_POST['action'] ?? '');

        if ($action === 'save') {
            $id        = (int) ($_POST['id'] ?? 0);
            $badge     = trim((string) ($_POST['badge'] ?? ''));
            $title     = trim((string) ($_POST['title'] ?? ''));
            $subtitle  = trim((string) ($_POST['subtitle'] ?? ''));
            $ctaText   = trim((string) ($_POST['cta_text'] ?? ''));
            $ctaLink   = trim((string) ($_POST['cta_link'] ?? ''));
            $cta2Text  = trim((string) ($_POST['cta2_text'] ?? ''));
            $cta2Link  = trim((string) ($_POST['cta2_link'] ?? ''));
            $sortOrder = (int) ($_POST['sort_order'] ?? 1);
            $isActive  = isset($_POST['is_active']) ? 1 : 0;
            $imagePath = trim((string) ($_POST['current_image'] ?? 'exomet/image/banners/banner-1.jpg'));

            // Handle optional file upload
            if (!empty($_FILES['banner_image']['name']) && $_FILES['banner_image']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['banner_image']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    $dir = dirname(__DIR__) . '/exomet/image/banners';
                    if (!is_dir($dir)) mkdir($dir, 0775, true);
                    $newName = 'banner-' . time() . '-' . random_int(100, 999) . '.' . $ext;
                    if (move_uploaded_file($_FILES['banner_image']['tmp_name'], $dir . '/' . $newName)) {
                        $imagePath = 'exomet/image/banners/' . ex_banner_webp($dir, $newName);
                    }
                } else {
                    $err = 'Only JPG, PNG, or WEBP banner images are allowed.';
                }
            }

            if ($err === '' && $title !== '') {
                if ($id > 0) {
                    $stmt = $pdo->prepare('
                        UPDATE banners SET badge=:badge, title=:title, subtitle=:subtitle, cta_text=:ct, cta_link=:cl,
                        cta2_text=:ct2, cta2_link=:cl2, image_path=:img, sort_order=:so, is_active=:ia, updated_at=CURRENT_TIMESTAMP
                        WHERE id=:id
                    ');
                    $stmt->execute([
                        ':badge'=>$badge, ':title'=>$title, ':subtitle'=>$subtitle, ':ct'=>$ctaText, ':cl'=>$ctaLink,
                        ':ct2'=>$cta2Text, ':cl2'=>$cta2Link, ':img'=>$imagePath, ':so'=>$sortOrder, ':ia'=>$isActive, ':id'=>$id
                    ]);
                    $msg = 'Banner updated successfully!';
                } else {
                    $stmt = $pdo->prepare('
                        INSERT INTO banners (badge, title, subtitle, cta_text, cta_link, cta2_text, cta2_link, image_path, sort_order, is_active)
                        VALUES (:badge, :title, :subtitle, :ct, :cl, :ct2, :cl2, :img, :so, :ia)
                    ');
                    $stmt->execute([
                        ':badge'=>$badge, ':title'=>$title, ':subtitle'=>$subtitle, ':ct'=>$ctaText, ':cl'=>$ctaLink,
                        ':ct2'=>$cta2Text, ':cl2'=>$cta2Link, ':img'=>$imagePath, ':so'=>$sortOrder, ':ia'=>$isActive
                    ]);
                    $msg = 'New banner added successfully!';
                }
            }
        } elseif ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0) {
                $pdo->prepare('DELETE FROM banners WHERE id = :id')->execute([':id' => $id]);
                $msg = 'Banner deleted.';
            }
        }
    }
}

$banners = $pdo->query('SELECT * FROM banners ORDER BY sort_order ASC, id ASC')->fetchAll();

ex_admin_header('Homepage Banners (1920×700px)', 'banners');
?>
<?php if ($msg): ?><div class="alert alert-ok"><?= ex_h($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-err"><?= ex_h($err) ?></div><?php endif; ?>

<?php foreach ($banners as $b): ?>
  <div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; flex-wrap:wrap; gap:10px;">
      <h2 style="margin:0;">Banner #<?= (int)$b['id'] ?> — <?= ex_h($b['title']) ?></h2>
      <span class="badge <?= $b['is_active'] ? 'badge-ok' : 'badge-muted' ?>"><?= $b['is_active'] ? 'Active' : 'Hidden' ?></span>
    </div>
    <div style="margin-bottom:16px; border-radius:10px; overflow:hidden; border:1px solid rgba(255,255,255,0.1); max-height:220px;">
      <img src="../<?= ex_h($b['image_path']) ?>?v=<?= time() ?>" alt="Banner Preview" style="width:100%; height:220px; object-fit:cover; display:block;" />
    </div>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="csrf" value="<?= ex_h(ex_csrf_token()) ?>" />
      <input type="hidden" name="action" value="save" />
      <input type="hidden" name="id" value="<?= (int)$b['id'] ?>" />
      <input type="hidden" name="current_image" value="<?= ex_h($b['image_path']) ?>" />
      <div class="form-grid">
        <div class="fg">
          <label>Headline Title</label>
          <input type="text" name="title" value="<?= ex_h($b['title']) ?>" required />
        </div>
        <div class="fg">
          <label>Eyebrow Badge</label>
          <input type="text" name="badge" value="<?= ex_h($b['badge']) ?>" />
        </div>
      </div>
      <div class="fg">
        <label>Subtitle Description</label>
        <textarea name="subtitle" rows="2"><?= ex_h($b['subtitle']) ?></textarea>
      </div>
      <div class="form-grid">
        <div class="fg"><label>Primary CTA Text</label><input type="text" name="cta_text" value="<?= ex_h($b['cta_text']) ?>" /></div>
        <div class="fg"><label>Primary CTA Link</label><input type="text" name="cta_link" value="<?= ex_h($b['cta_link']) ?>" /></div>
        <div class="fg"><label>Secondary CTA Text</label><input type="text" name="cta2_text" value="<?= ex_h($b['cta2_text']) ?>" /></div>
        <div class="fg"><label>Secondary CTA Link</label><input type="text" name="cta2_link" value="<?= ex_h($b['cta2_link']) ?>" /></div>
        <div class="fg"><label>Replace Banner Image (1920×700px recommended)</label><input type="file" name="banner_image" accept=".jpg,.jpeg,.png,.webp" /></div>
        <div class="fg"><label>Sort Order</label><input type="number" name="sort_order" value="<?= (int)$b['sort_order'] ?>" min="1" /></div>
      </div>
      <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-top:8px;">
        <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-size:14px;">
          <input type="checkbox" name="is_active" value="1" <?= $b['is_active'] ? 'checked' : '' ?> style="width:auto;" /> Active on Homepage
        </label>
        <div style="display:flex; gap:10px;">
          <button type="submit" class="btn btn-primary">Save Banner Changes</button>
        </div>
      </div>
    </form>
  </div>
<?php endforeach; ?>
<?php ex_admin_footer(); ?>
