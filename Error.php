<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/site.php';

// Old and mistyped addresses go straight to the page's current address
$exNewAddress = ex_find_page((string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH));
if ($exNewAddress !== null) {
    $exQuery = (string) ($_SERVER['QUERY_STRING'] ?? '');
    header('Location: https://www.exometalloys.com' . $exNewAddress . ($exQuery !== '' ? '?' . $exQuery : ''), true, 301);
    exit;
}
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Page not found — EXOMET ALLOYS</title>
  <meta name="robots" content="noindex">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <base href="/">
  <link rel="shortcut icon" href="exomet/favicon.ico">
  <link rel="stylesheet" href="exomet/shared-layout.css?v=f8d6aac8">
  <style>
    body { margin: 0; }
    .nf { max-width: 760px; margin: 0 auto; padding: 96px 24px; text-align: center; font-family: 'Segoe UI', sans-serif; }
    .nf h1 { font-size: 2.2rem; margin: 0 0 12px; }
    .nf a { display: inline-block; margin: 8px; padding: 10px 18px; border: 1px solid #D97706; border-radius: 8px; color: #B45309; text-decoration: none; }
  </style>
</head>
<body>
  <?php include __DIR__ . '/header.php'; ?>
  <main class="nf">
    <h1>Page not found</h1>
    <p>Sorry, this page does not exist or has moved.</p>
    <a href="/">Home</a><a href="/grades">Alloy grades</a><a href="/nickel-alloy-pipes">Pipes</a><a href="/nickel-alloy-fittings">Fittings</a><a href="/nickel-alloy-bars">Bars</a><a href="/nickel-alloy-sheets">Sheets</a><a href="/nickel-alloy-wires">Wires</a><a href="/contact-us">Contact us</a>
  </main>
  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
