<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/layout.php';
ex_require_admin();

$pdo = ExometDB::conn();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ex_verify_csrf($_POST['csrf'] ?? null)) {
    $act = (string) ($_POST['action'] ?? '');
    $id  = (int) ($_POST['id'] ?? 0);
    if ($act === 'status' && $id > 0) {
        $st = (string) ($_POST['status'] ?? 'New');
        if (in_array($st, ['New', 'Contacted', 'Closed'], true)) {
            $pdo->prepare('UPDATE inquiries SET status = :s WHERE id = :id')->execute([':s' => $st, ':id' => $id]);
            $msg = 'Inquiry status updated.';
        }
    } elseif ($act === 'delete' && $id > 0) {
        $pdo->prepare('DELETE FROM inquiries WHERE id = :id')->execute([':id' => $id]);
        $msg = 'Inquiry deleted.';
    }
}

$rows = $pdo->query('SELECT * FROM inquiries ORDER BY id DESC')->fetchAll();
ex_admin_header('Quote Inquiries', 'inquiries');
?>
<?php if ($msg): ?><div class="alert alert-ok"><?= ex_h($msg) ?></div><?php endif; ?>

<div class="card">
  <h2>All Submitted Quote Requests (<?= count($rows) ?>)</h2>
  <?php if (empty($rows)): ?>
    <p style="color:#94A3B8;">No quote requests received yet.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Date</th>
          <th>Customer</th>
          <th>Grade / Product</th>
          <th>Message</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= (int)$r['id'] ?></td>
            <td style="white-space:nowrap; color:#94A3B8;"><?= ex_h($r['created_at']) ?></td>
            <td><strong><?= ex_h($r['name']) ?></strong><?php if ($r['company'] !== ''): ?><br><?= ex_h($r['company']) ?><?php endif; ?><br><a href="mailto:<?= ex_h($r['email']) ?>" style="color:#60A5FA;"><?= ex_h($r['email']) ?></a>
              <?php if ($r['phone'] !== ''): $tel = preg_replace('/[^0-9+]/', '', $r['phone']); ?>
                <br><a href="tel:<?= ex_h($tel) ?>" style="color:#60A5FA;"><?= ex_h($r['phone']) ?></a>
              <?php endif; ?>
            </td>
            <td><?= ex_h($r['grade'] ?: '—') ?><br><span style="color:#94A3B8;"><?= ex_h($r['product'] ?: '—') ?></span>
              <?php if ($r['page_url'] !== ''): ?>
                <br><small style="color:#94A3B8; overflow-wrap:anywhere;">Page: <?= ex_h((string) (parse_url($r['page_url'], PHP_URL_PATH) ?: '/')) ?></small>
              <?php endif; ?>
            </td>
            <td style="max-width:300px;"><?= nl2br(ex_h($r['message'])) ?></td>
            <td>
              <form method="post" style="display:flex; gap:6px; align-items:center;">
                <input type="hidden" name="csrf" value="<?= ex_h(ex_csrf_token()) ?>" />
                <input type="hidden" name="action" value="status" />
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                <select name="status" onchange="this.form.submit()" style="padding:5px 8px; border-radius:6px; background:#111827; color:#fff; border:1px solid rgba(255,255,255,0.15);">
                  <?php foreach (['New', 'Contacted', 'Closed'] as $st): ?>
                    <option value="<?= $st ?>" <?= $r['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                  <?php endforeach; ?>
                </select>
              </form>
            </td>
            <td>
              <form method="post" onsubmit="return confirm('Delete this inquiry?');">
                <input type="hidden" name="csrf" value="<?= ex_h(ex_csrf_token()) ?>" />
                <input type="hidden" name="action" value="delete" />
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
<?php ex_admin_footer(); ?>
