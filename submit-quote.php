<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/mailer.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$name    = trim((string) ($_POST['name'] ?? ''));
$email   = trim((string) ($_POST['email'] ?? ''));
$phone   = trim((string) ($_POST['phone'] ?? ''));
$grade   = trim((string) ($_POST['grade'] ?? ''));
$product = trim((string) ($_POST['product'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
// Hidden field that only bots fill in
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    echo json_encode(['ok' => true, 'message' => 'Thank you! Your inquiry has been received.']);
    exit;
}
$pageUrl = trim((string) ($_POST['page_url'] ?? ($_SERVER['HTTP_REFERER'] ?? '')));

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Please enter a valid name, email address, and specification message.']);
    exit;
}

foreach (['name' => 190, 'email' => 190, 'phone' => 60, 'grade' => 190, 'product' => 190, 'message' => 5000, 'pageUrl' => 500] as $field => $max) {
    $$field = preg_match('/^.{0,' . $max . '}/us', $$field, $m) ? $m[0] : '';
}

try {
    $stmt = ExometDB::conn()->prepare('
        INSERT INTO inquiries (name, email, phone, grade, product, message, page_url)
        VALUES (:name, :email, :phone, :grade, :product, :message, :page_url)
    ');
    $stmt->execute([
        ':name'     => $name,
        ':email'    => $email,
        ':phone'    => $phone,
        ':grade'    => $grade,
        ':product'  => $product,
        ':message'  => $message,
        ':page_url' => $pageUrl,
    ]);
    // The inquiry is saved by now, so a mail problem must not show the visitor an error.
    // During a flood of spam, keep saving but stop emailing.
    try {
        $lastHour = (int) ExometDB::conn()->query("SELECT COUNT(*) FROM inquiries WHERE created_at > datetime('now', '-1 hour')")->fetchColumn();
        if ($lastHour <= 30) {
            ex_email_inquiry(['name' => $name, 'email' => $email, 'phone' => $phone, 'grade' => $grade, 'product' => $product, 'message' => $message, 'page_url' => $pageUrl]);
        }
    } catch (Throwable $e) {
        error_log('EXOMET: inquiry email failed: ' . $e->getMessage());
    }
    echo json_encode(['ok' => true, 'message' => 'Thank you! Your inquiry has been received. Our team will respond within 24 hours.']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Your request could not be saved. Please send it on WhatsApp: +91 7666666522.']);
}
