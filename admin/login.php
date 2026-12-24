<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/db.php';
ex_start_session();

if (!empty($_SESSION['ex_admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!ex_verify_csrf($_POST['csrf'] ?? null)) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $u = trim((string) ($_POST['username'] ?? ''));
        $p = (string) ($_POST['password'] ?? '');
        $stmt = ExometDB::conn()->prepare('SELECT * FROM admins WHERE username = :u LIMIT 1');
        $stmt->execute([':u' => $u]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($p, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['ex_admin_id'] = (int) $admin['id'];
            $_SESSION['ex_admin_user'] = $admin['username'];
            header('Location: index.php');
            exit;
        }
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login — EXOMET ALLOYS</title>
  <style>
    body { margin: 0; font-family: 'Segoe UI', Inter, sans-serif; background: #0B1120; color: #F8FAFC; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
    .box { width: 100%; max-width: 400px; background: #162032; border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 36px; box-shadow: 0 24px 60px rgba(0,0,0,0.5); }
    .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 24px; }
    .brand img { height: 38px; }
    .brand h1 { font-size: 20px; margin: 0; }
    .brand span { font-size: 12px; color: #F59E0B; text-transform: uppercase; letter-spacing: 0.1em; }
    label { display: block; font-size: 13px; color: #94A3B8; margin-bottom: 6px; font-weight: 600; }
    input { width: 100%; padding: 11px 14px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.12); background: #111827; color: #fff; font-size: 14px; margin-bottom: 16px; box-sizing: border-box; }
    input:focus { outline: none; border-color: #F59E0B; }
    button { width: 100%; padding: 12px; border-radius: 8px; border: none; background: #2563EB; color: #fff; font-size: 15px; font-weight: 600; cursor: pointer; }
    button:hover { background: #1D4ED8; }
    .err { background: rgba(239,68,68,0.16); border: 1px solid rgba(239,68,68,0.35); color: #FCA5A5; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
    .back { display: block; text-align: center; margin-top: 18px; font-size: 13px; color: #94A3B8; text-decoration: none; }
    .back:hover { color: #F59E0B; }
  </style>
</head>
<body>
  <div class="box">
    <div class="brand">
      <img src="../exomet/logo.png" alt="EXOMET ALLOYS" />
      <div>
        <h1>EXOMET ALLOYS</h1>
        <span>Admin Panel Login</span>
      </div>
    </div>
    <?php if ($error !== ''): ?>
      <div class="err"><?= ex_h($error) ?></div>
    <?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= ex_h(ex_csrf_token()) ?>" />
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required autofocus placeholder="admin" />
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required placeholder="••••••••" />
      <button type="submit">Sign In to Admin Panel</button>
    </form>
    <a class="back" href="../index.php">&larr; Back to Website</a>
  </div>
</body>
</html>
