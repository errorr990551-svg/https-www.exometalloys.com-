<?php
declare(strict_types=1);

/**
 * Choose the admin login with a private one-time link: /admin/setup.php?k=TOKEN
 * The link works only while data/setup.key exists. That file holds the SHA-256 of the token and
 * a Unix expiry time, separated by a space, and can only be made by someone with server access.
 */
require_once __DIR__ . '/auth.php';
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
header('X-Robots-Tag: noindex');

$keyFile = dirname(__DIR__) . '/data/setup.key';
$token = (string) ($_POST['k'] ?? $_GET['k'] ?? '');
[$hash, $expires] = explode(' ', trim((string) @file_get_contents($keyFile))) + [1 => '0'];
$valid = $token !== '' && $hash !== '' && time() < (int) $expires && hash_equals($hash, hash('sha256', $token));

$error = '';
$user = trim((string) ($_POST['username'] ?? 'admin'));
if ($valid && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass = (string) ($_POST['password'] ?? '');
    if (!ex_verify_csrf($_POST['csrf'] ?? null)) {
        $error = 'This page was open for too long. Please try again.';
    } elseif (!preg_match('/^[A-Za-z0-9._@-]{3,60}$/', $user)) {
        $error = 'Please use 3 or more letters or numbers for the username, without spaces.';
    } elseif (mb_strlen($pass) < 10) {
        $error = 'Please choose a password with at least 10 characters.';
    } elseif ($pass !== (string) ($_POST['password2'] ?? '')) {
        $error = 'The two passwords are not the same.';
    } elseif (!unlink($keyFile)) {
        $error = 'The login could not be saved. Please try again.';
    } else {
        $pdo = ExometDB::conn();
        $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (:u, :p) ON CONFLICT(username) DO UPDATE SET password_hash = excluded.password_hash')
            ->execute([':u' => $user, ':p' => password_hash($pass, PASSWORD_DEFAULT)]);
        $stmt = $pdo->prepare('SELECT id FROM admins WHERE username = :u');
        $stmt->execute([':u' => $user]);
        session_regenerate_id(true);
        $_SESSION['ex_admin_id'] = (int) $stmt->fetchColumn();
        $_SESSION['ex_admin_user'] = $user;
        header('Location: settings.php#mail');
        exit;
    }
}
if (!$valid) {
    http_response_code(403);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Choose Your Admin Login — EXOMET ALLOYS</title>
  <style>
    body { margin: 0; font-family: 'Segoe UI', Inter, sans-serif; background: #0B1120; color: #F8FAFC; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; box-sizing: border-box; }
    .box { width: 100%; max-width: 400px; background: #162032; border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 32px; }
    h1 { font-size: 22px; margin: 0 0 8px; }
    p { color: #CBD5E1; font-size: 15px; line-height: 1.5; margin: 0 0 20px; }
    label { display: block; font-size: 14px; color: #CBD5E1; margin-bottom: 6px; font-weight: 600; }
    input { width: 100%; padding: 11px 14px; border-radius: 8px; border: 1px solid #64748B; background: #111827; color: #fff; font-size: 16px; margin-bottom: 16px; box-sizing: border-box; }
    input:focus { outline: 2px solid #F59E0B; }
    button { width: 100%; padding: 13px; border-radius: 8px; border: none; background: #2563EB; color: #fff; font-size: 16px; font-weight: 600; cursor: pointer; }
    a { color: #FBBF24; }
    .err { background: rgba(239,68,68,0.16); border: 1px solid rgba(239,68,68,0.5); color: #FCA5A5; padding: 10px 14px; border-radius: 8px; font-size: 14px; margin-bottom: 16px; }
  </style>
</head>
<body>
  <main class="box">
<?php if (!$valid): ?>
    <h1>This link does not work any more</h1>
    <p>It was already used, or it is too old. Ask for a new link, or <a href="login.php">sign in</a> if you already have a login.</p>
<?php else: ?>
    <h1>Choose your admin login</h1>
    <p>You will use it to read website inquiries and change company details. This link works only once.</p>
    <?php if ($error !== ''): ?><div class="err" role="alert"><?= ex_h($error) ?></div><?php endif; ?>
    <form method="post" action="setup.php">
      <input type="hidden" name="csrf" value="<?= ex_h(ex_csrf_token()) ?>" />
      <input type="hidden" name="k" value="<?= ex_h($token) ?>" />
      <label for="username">Username</label>
      <input type="text" id="username" name="username" value="<?= ex_h($user) ?>" autocomplete="username" required />
      <label for="password">Password (at least 10 characters)</label>
      <input type="password" id="password" name="password" minlength="10" autocomplete="new-password" required />
      <label for="password2">Password again</label>
      <input type="password" id="password2" name="password2" minlength="10" autocomplete="new-password" required />
      <button type="submit">Save and Sign In</button>
    </form>
<?php endif; ?>
  </main>
</body>
</html>
