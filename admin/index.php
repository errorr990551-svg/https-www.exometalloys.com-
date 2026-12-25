<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/layout.php';
ex_require_admin();

$pdo = ExometDB::conn();
$bannerCount   = (int) $pdo->query('SELECT COUNT(*) FROM banners WHERE is_active = 1')->fetchColumn();
$inquiryCount  = (int) $pdo->query('SELECT COUNT(*) FROM inquiries')->fetchColumn();
$newInquiries  = (int) $pdo->query("SELECT COUNT(*) FROM inquiries WHERE status = 'New'")->fetchColumn();
$rootPhpFiles  = glob(dirname(__DIR__) . DIRECTORY_SEPARATOR . '*.php') ?: [];
$pageCount     = count($rootPhpFiles);
$recentInq     = $pdo->query('SELECT * FROM inquiries ORDER BY id DESC LIMIT 8')->fetchAll();

ex_admin_header('Dashboard', 'dashboard');
?>
<div class="stats-grid">
  <div class="stat-card">
    <div class="lbl">Root PHP Pages</div>
    <div class="val"><?= number_format($pageCount) ?></div>
  </div>
  <div class="stat-card">
    <div class="lbl">Active 1920×700 Banners</div>
    <div class="val gold"><?= $bannerCount ?></div>
  </div>
  <div class="stat-card">
    <div class="lbl">Total Quote Inquiries</div>
    <div class="val"><?= $inquiryCount ?></div>
  </div>
  <div class="stat-card">
    <div class="lbl">New / Unread Quotes</div>
    <div class="val gold"><?= $newInquiries ?></div>
  </div>
</div>

<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
    <h2 style="margin:0;">Recent Quote Inquiries</h2>
    <a href="inquiries.php" class="btn btn-primary btn-sm">Manage All Inquiries</a>
  </div>
  <?php if (empty($recentInq)): ?>
    <p style="color:#94A3B8; font-size:14px;">No quote inquiries submitted yet. Test submitting the quote form on <a href="../index.php#quote-section" style="color:#F59E0B;" target="_blank">index.php</a>.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Date</th>
          <th>Name / Email</th>
          <th>Grade &amp; Product</th>
          <th>Message</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentInq as $r): ?>
          <tr>
            <td style="white-space:nowrap; color:#94A3B8;"><?= ex_h($r['created_at']) ?></td>
            <td><strong><?= ex_h($r['name']) ?></strong><?php if ($r['company'] !== ''): ?>, <?= ex_h($r['company']) ?><?php endif; ?><br><span style="color:#94A3B8;"><?= ex_h($r['email']) ?></span></td>
            <td><?= ex_h($r['grade'] ?: '—') ?><br><span style="color:#94A3B8;"><?= ex_h($r['product'] ?: '—') ?></span></td>
            <td><?= ex_h(mb_strimwidth($r['message'], 0, 90, '...')) ?></td>
            <td><span class="badge <?= $r['status'] === 'New' ? 'badge-new' : 'badge-ok' ?>"><?= ex_h($r['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<div class="card">
  <h2>Quick Actions</h2>
  <div style="display:flex; gap:12px; flex-wrap:wrap;">
    <a href="banners.php" class="btn btn-gold">Manage 1920×700 Banners</a>
    <a href="pages.php" class="btn btn-primary">Search &amp; Edit PHP Pages</a>
    <a href="settings.php" class="btn btn-primary">Update Company Info &amp; SEO</a>
    <a href="../index.php" target="_blank" class="btn btn-primary">Preview Homepage</a>
  </div>
</div>
<?php ex_admin_footer(); ?>
