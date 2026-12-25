<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/layout.php';
require_once dirname(__DIR__) . '/includes/mailer.php';
ex_require_admin();

$pdo = ExometDB::conn();
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!ex_verify_csrf($_POST['csrf'] ?? null)) {
        $err = 'Invalid CSRF token.';
    } else {
        $action = (string) ($_POST['action'] ?? 'settings');
        if ($action === 'settings') {
            $keys = ['site_name', 'tagline', 'email', 'email2', 'inquiry_emails', 'inquiry_cc', 'phone', 'phone2', 'landline', 'location', 'address', 'works_address', 'hours', 'contact_person', 'footer_about', 'footer_copy', 'seo_title', 'seo_description'];
            $stmt = $pdo->prepare('INSERT INTO settings (s_key, s_val) VALUES (:k, :v) ON CONFLICT(s_key) DO UPDATE SET s_val = excluded.s_val');
            foreach ($keys as $k) {
                $stmt->execute([':k' => $k, ':v' => trim((string) ($_POST[$k] ?? ''))]);
            }
            $msg = 'Site settings saved and applied to header.php, footer.php, and index.php!';
        } elseif ($action === 'mail') {
            $key = trim((string) ($_POST['resend_key'] ?? '')) ?: ex_resend_key();
            $problem = preg_match('/^re_[A-Za-z0-9_]{10,200}$/', $key) !== 1
                ? 'Please enter the Resend API key. It starts with re_.'
                : ex_send_mail('Test email from exometalloys.com', ex_mail_html('Test email', [], "This is a test. The website can send you emails.\nNew inquiries will arrive at this address."), '', $key);
            if ($problem !== '') {
                $err = $problem . ' Nothing was changed.';
            } else {
                $pdo->prepare("INSERT INTO settings (s_key, s_val) VALUES ('resend_key', :v) ON CONFLICT(s_key) DO UPDATE SET s_val = excluded.s_val")->execute([':v' => $key]);
                ex_note_mail_result('');
                $msg = 'Saved. A test email was sent to ' . implode(', ', array_unique([...ex_addresses('inquiry_emails'), ...ex_addresses('inquiry_cc')])) . '. Please check that it arrived, also in the spam folder.';
            }
        } elseif ($action === 'password') {
            $newPass = (string) ($_POST['new_password'] ?? '');
            if (strlen($newPass) < 8) {
                $err = 'Password must be at least 8 characters.';
            } else {
                $pdo->prepare('UPDATE admins SET password_hash = :h WHERE id = :id')->execute([
                    ':h'  => password_hash($newPass, PASSWORD_DEFAULT),
                    ':id' => (int) $_SESSION['ex_admin_id'],
                ]);
                $msg = 'Admin password updated successfully!';
            }
        }
    }
}

$s = ExometDB::getSettings();
$hasKey = ex_resend_key() !== '';
ex_admin_header('Site Settings', 'settings');
?>
<?php if ($msg): ?><div class="alert alert-ok"><?= ex_h($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-err"><?= ex_h($err) ?></div><?php endif; ?>

<div class="card">
  <h2>Company Profile, Header/Footer &amp; SEO</h2>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= ex_h(ex_csrf_token()) ?>" />
    <input type="hidden" name="action" value="settings" />
    <div class="form-grid">
      <div class="fg"><label>Company Name</label><input type="text" name="site_name" value="<?= ex_h($s['site_name'] ?? '') ?>" required /></div>
      <div class="fg"><label>Brand Tagline</label><input type="text" name="tagline" value="<?= ex_h($s['tagline'] ?? '') ?>" /></div>
      <div class="fg"><label>Sales Email</label><input type="email" name="email" value="<?= ex_h($s['email'] ?? '') ?>" required /></div>
      <div class="fg"><label>Second Email</label><input type="email" name="email2" value="<?= ex_h($s['email2']) ?>" /></div>
      <div class="fg"><label>Send Inquiries To (separate emails with a comma)</label><input type="text" name="inquiry_emails" value="<?= ex_h($s['inquiry_emails']) ?>" /></div>
      <div class="fg"><label>Also Send a Copy To (separate emails with a comma)</label><input type="text" name="inquiry_cc" value="<?= ex_h($s['inquiry_cc']) ?>" /></div>
      <div class="fg"><label>WhatsApp Number (shown on the site)</label><input type="text" name="phone" value="<?= ex_h($s['phone'] ?? '') ?>" /></div>
      <div class="fg"><label>Second Mobile</label><input type="text" name="phone2" value="<?= ex_h($s['phone2']) ?>" /></div>
      <div class="fg"><label>Landline</label><input type="text" name="landline" value="<?= ex_h($s['landline']) ?>" /></div>
      <div class="fg"><label>Working Hours</label><input type="text" name="hours" value="<?= ex_h($s['hours']) ?>" /></div>
      <div class="fg"><label>Contact Person</label><input type="text" name="contact_person" value="<?= ex_h($s['contact_person']) ?>" /></div>
      <div class="fg"><label>Top Bar Location Text</label><input type="text" name="location" value="<?= ex_h($s['location'] ?? '') ?>" /></div>
      <div class="fg"><label>Footer Copyright</label><input type="text" name="footer_copy" value="<?= ex_h($s['footer_copy'] ?? '') ?>" /></div>
    </div>
    <div class="fg"><label>Office Address</label><input type="text" name="address" value="<?= ex_h($s['address']) ?>" /></div>
    <div class="fg"><label>Works and Warehouse Address</label><input type="text" name="works_address" value="<?= ex_h($s['works_address']) ?>" /></div>
    <div class="fg"><label>Footer Brand Summary</label><textarea name="footer_about" rows="2"><?= ex_h($s['footer_about'] ?? '') ?></textarea></div>
    <div class="fg"><label>Homepage SEO Title</label><input type="text" name="seo_title" value="<?= ex_h($s['seo_title'] ?? '') ?>" /></div>
    <div class="fg"><label>Homepage SEO Meta Description</label><textarea name="seo_description" rows="2"><?= ex_h($s['seo_description'] ?? '') ?></textarea></div>
    <button type="submit" class="btn btn-primary">Save Settings</button>
  </form>
</div>

<div class="card" id="mail">
  <h2>Email for Inquiries</h2>
  <p style="max-width:620px; margin-bottom:18px;"><?= $hasKey
      ? 'New inquiries are emailed through Resend.'
      : '<strong>Not set up yet, so inquiries are only saved here and not emailed.</strong> Paste the Resend API key to turn emails on.' ?></p>
  <form method="post" style="max-width:420px;">
    <input type="hidden" name="csrf" value="<?= ex_h(ex_csrf_token()) ?>" />
    <input type="hidden" name="action" value="mail" />
    <div class="fg"><label for="resend_key">Resend API Key<?= $hasKey ? ' (leave empty to keep the saved one)' : '' ?></label><input type="password" id="resend_key" name="resend_key" autocomplete="new-password" placeholder="re_..." /></div>
    <button type="submit" class="btn btn-primary">Save and Send a Test Email</button>
  </form>
</div>

<div class="card">
  <h2>Change Admin Password</h2>
  <form method="post" style="max-width:420px;">
    <input type="hidden" name="csrf" value="<?= ex_h(ex_csrf_token()) ?>" />
    <input type="hidden" name="action" value="password" />
    <div class="fg"><label>New Password (min 8 characters)</label><input type="password" name="new_password" minlength="8" required /></div>
    <button type="submit" class="btn btn-gold">Update Password</button>
  </form>
</div>
<?php ex_admin_footer(); ?>
