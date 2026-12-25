<?php
declare(strict_types=1);

function ex_admin_header(string $pageTitle, string $activeNav): void
{
    $username = ex_h((string) ($_SESSION['ex_admin_user'] ?? 'admin'));
    $navItems = [
        'dashboard' => ['index.php', 'Dashboard'],
        'banners'   => ['banners.php', 'Banners (1920×700)'],
        'inquiries' => ['inquiries.php', 'Quote Inquiries'],
        'pages'     => ['pages.php', 'PHP Pages'],
        'settings'  => ['settings.php', 'Site Settings'],
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= ex_h($pageTitle) ?> — EXOMET ALLOYS Admin</title>
  <style>
    :root {
      --bg: #0B1120; --surface: #111827; --card: #162032; --border: rgba(255,255,255,0.09);
      --text: #F8FAFC; --muted: #94A3B8; --blue: #2563EB; --gold: #F59E0B; --green: #10B981; --red: #EF4444;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', Inter, system-ui, sans-serif; background: var(--bg); color: var(--text); display: flex; min-height: 100vh; }
    .sidebar { width: 250px; background: var(--surface); border-right: 1px solid var(--border); padding: 24px 16px; display: flex; flex-direction: column; flex-shrink: 0; }
    .sidebar-brand { display: flex; align-items: center; gap: 10px; padding: 0 10px 24px; border-bottom: 1px solid var(--border); margin-bottom: 20px; }
    .sidebar-brand img { height: 32px; }
    .sidebar-brand strong { font-size: 16px; letter-spacing: 0.04em; color: #fff; display: block; }
    .sidebar-brand span { font-size: 11px; color: var(--gold); text-transform: uppercase; letter-spacing: 0.1em; }
    .nav-list { list-style: none; display: flex; flex-direction: column; gap: 6px; }
    .nav-list a { display: block; padding: 11px 14px; border-radius: 8px; color: var(--muted); text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.18s; }
    .nav-list a:hover { background: rgba(255,255,255,0.05); color: #fff; }
    .nav-list a.active { background: var(--blue); color: #fff; font-weight: 600; }
    .sidebar-footer { margin-top: auto; padding-top: 20px; border-top: 1px solid var(--border); display: flex; flex-direction: column; gap: 8px; }
    .sidebar-footer a { font-size: 13px; color: var(--muted); text-decoration: none; padding: 8px 12px; border-radius: 6px; }
    .sidebar-footer a:hover { color: var(--gold); background: rgba(255,255,255,0.04); }
    .main { flex: 1; padding: 32px 36px; max-width: 1280px; }
    .topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; flex-wrap: wrap; gap: 12px; }
    .topbar h1 { font-size: 24px; font-weight: 700; }
    .user-pill { font-size: 13px; color: var(--muted); background: var(--surface); border: 1px solid var(--border); padding: 7px 14px; border-radius: 999px; }
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 18px; margin-bottom: 28px; }
    .stat-card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 20px; }
    .stat-card .lbl { font-size: 12px; color: var(--muted); text-transform: uppercase; letter-spacing: 0.08em; }
    .stat-card .val { font-size: 30px; font-weight: 700; margin-top: 8px; color: #fff; }
    .stat-card .val.gold { color: var(--gold); }
    .card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 24px; margin-bottom: 24px; }
    .card h2 { font-size: 17px; margin-bottom: 16px; }
    table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    th, td { text-align: left; padding: 12px 14px; border-bottom: 1px solid var(--border); vertical-align: top; }
    th { color: var(--muted); font-size: 12px; text-transform: uppercase; letter-spacing: 0.06em; }
    .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 8px; border: none; font-size: 13.5px; font-weight: 600; cursor: pointer; text-decoration: none; transition: 0.18s; }
    .btn-primary { background: var(--blue); color: #fff; }
    .btn-primary:hover { background: #1D4ED8; }
    .btn-gold { background: var(--gold); color: #0B1120; }
    .btn-danger { background: rgba(239,68,68,0.16); color: #FCA5A5; border: 1px solid rgba(239,68,68,0.3); }
    .btn-danger:hover { background: var(--red); color: #fff; }
    .btn-sm { padding: 6px 11px; font-size: 12px; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .fg { margin-bottom: 14px; }
    .fg label { display: block; font-size: 12.5px; color: var(--muted); margin-bottom: 6px; font-weight: 600; }
    .fg input, .fg select, .fg textarea { width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid var(--border); background: var(--surface); color: #fff; font-size: 14px; font-family: inherit; }
    .fg input:focus, .fg textarea:focus, .fg select:focus { outline: none; border-color: var(--gold); }
    .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
    .alert-ok { background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.35); color: #6EE7B7; }
    .alert-err { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.35); color: #FCA5A5; }
    .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
    .badge-new { background: rgba(245,158,11,0.18); color: #FCD34D; }
    .badge-ok { background: rgba(16,185,129,0.18); color: #6EE7B7; }
    .badge-muted { background: rgba(148,163,184,0.18); color: #CBD5E1; }
    @media (max-width: 820px) { body { flex-direction: column; } .sidebar { width: 100%; } .form-grid { grid-template-columns: 1fr; } .main { padding: 20px; } }
  </style>
</head>
<body>
  <aside class="sidebar">
    <div class="sidebar-brand">
      <img src="../exomet/logo.png" alt="EXOMET" />
      <div>
        <strong>EXOMET ALLOYS</strong>
        <span>PHP 8.2 Admin</span>
      </div>
    </div>
    <ul class="nav-list">
      <?php foreach ($navItems as $key => [$href, $label]): ?>
        <li><a href="<?= $href ?>" class="<?= $activeNav === $key ? 'active' : '' ?>"><?= ex_h($label) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="sidebar-footer">
      <a href="../index.php" target="_blank">&#8599; View Live Website</a>
      <a href="logout.php">&#10140; Sign Out (<?= $username ?>)</a>
    </div>
  </aside>
  <main class="main">
    <div class="topbar">
      <h1><?= ex_h($pageTitle) ?></h1>
      <div class="user-pill">Signed in as <strong><?= $username ?></strong> &bull; PHP <?= PHP_VERSION ?></div>
    </div>
    <?php
    $mailError = ExometDB::getSettings()['mail_error'] ?? '';
    if ($mailError !== '' && ($_POST['action'] ?? '') !== 'mail') {
        echo '<div class="alert alert-err">The last inquiry could not be emailed. It is saved under Quote Inquiries. Reason: '
            . ex_h($mailError) . ' <a href="settings.php#mail" style="color:inherit;">Check the email settings</a></div>';
    }
}

function ex_admin_footer(): void
{
    echo "</main></body></html>";
}
