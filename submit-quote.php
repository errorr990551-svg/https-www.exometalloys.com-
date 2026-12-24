<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/db.php';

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
$pageUrl = trim((string) ($_POST['page_url'] ?? ($_SERVER['HTTP_REFERER'] ?? '')));

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Please enter a valid name, email address, and specification message.']);
    exit;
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
    echo json_encode(['ok' => true, 'message' => 'Thank you! Your inquiry has been received. Our team will respond within 24 hours.']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Unable to save inquiry right now. Please email info@exometalloys.com.']);
}
