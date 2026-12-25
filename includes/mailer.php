<?php
declare(strict_types=1);

/**
 * Sends the inquiry emails like the other sites: a Cloudflare Worker (backend/) passes them to
 * Resend, which sends from no-reply@inquiry.errorr.in. The Resend key is a secret in Cloudflare.
 * Each request is signed with data/mail.key, so nobody else can send through the Worker.
 */
const EX_MAIL_WORKER = 'https://exomet.errorr990551.workers.dev/';

/** Send an email. Returns '' when Resend accepted it, or the reason in plain words. */
function ex_send_mail(string $subject, string $html, string $replyTo = ''): string
{
    $to = ex_addresses('inquiry_emails');
    if (!$to) {
        return 'There is no address under "Send Inquiries To".';
    }
    $mail = [
        'to'      => $to,
        'subject' => mb_substr(trim((string) preg_replace('/\s+/u', ' ', $subject)), 0, 200),
        'html'    => $html,
    ];
    $cc = array_values(array_diff(ex_addresses('inquiry_cc'), $to));
    if ($cc) {
        $mail['cc'] = $cc;
    }
    [$status, $error] = ex_mail_worker($replyTo !== '' ? $mail + ['reply_to' => $replyTo] : $mail);
    if ($status === 422 && $replyTo !== '') {
        // Resend may refuse the customer's address. The inquiry still goes out, only without "Reply"
        [$status, $error] = ex_mail_worker($mail);
    }
    return $error;
}

/** One signed request to the Worker. Returns the HTTP status and '' or the reason it failed. */
function ex_mail_worker(array $mail): array
{
    $body = json_encode($mail, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    $time = (string) time();
    $key = openssl_pkey_get_private((string) @file_get_contents(dirname(__DIR__) . '/data/mail.key'));
    if (!$key || !openssl_sign("$time.$body", $signature, $key, OPENSSL_ALGO_SHA256)) {
        return [0, 'The signing key data/mail.key is missing on the server.'];
    }
    $curl = curl_init(EX_MAIL_WORKER);
    curl_setopt_array($curl, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 6,
        CURLOPT_TIMEOUT        => 12,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'X-Time: ' . $time, 'X-Signature: ' . base64_encode($signature)],
        CURLOPT_POSTFIELDS     => $body,
    ]);
    $answer = curl_exec($curl);
    $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    if ($answer === false) {
        return [0, 'Could not connect to the Cloudflare Worker: ' . curl_error($curl)];
    }
    $data = json_decode((string) $answer, true);
    if ($status >= 200 && $status < 300 && !empty($data['id'])) {
        return [$status, ''];
    }
    if ($status === 404 && !is_array($data)) {
        return [$status, 'The Cloudflare Worker "exomet" is not set up yet.'];
    }
    return [$status, "The email was not accepted ($status): " . mb_substr((string) ($data['message'] ?? 'no reason given'), 0, 300)];
}

/** A comma-separated list of addresses from the admin panel. */
function ex_addresses(string $setting): array
{
    $list = array_map('trim', explode(',', ExometDB::getSettings()[$setting]));
    return array_values(array_unique(array_filter($list, fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL) !== false)));
}

/** The look of the inquiry email. $rows are label => value; empty ones are left out. */
function ex_mail_html(string $heading, array $rows, string $message): string
{
    $table = '';
    foreach ($rows as $label => $value) {
        if ($value === '') {
            continue;
        }
        $text = ex_h($value);
        if ($label === 'Email') {
            $text = '<a href="mailto:' . $text . '" style="color:#B45309;">' . $text . '</a>';
        } elseif ($label === 'Page' && preg_match('#^https?://#', $value)) {
            $text = '<a href="' . $text . '" style="color:#B45309;">' . $text . '</a>';
        }
        $table .= '<tr><td style="padding:8px 0;font-weight:bold;width:130px;color:#475569;vertical-align:top;">' . ex_h($label)
            . ':</td><td style="padding:8px 0;color:#0f172a;">' . $text . '</td></tr>';
    }
    return '<div style="font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:600px;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;">'
        . '<div style="background-color:#0F172A;padding:20px;text-align:center;"><h2 style="margin:0;color:#ffffff;">EXOMET ALLOYS</h2>'
        . '<p style="margin:5px 0 0;color:#cbd5e1;font-size:14px;">' . ex_h($heading) . '</p></div><div style="padding:24px;">'
        . ($table !== '' ? '<table style="width:100%;border-collapse:collapse;margin-bottom:20px;">' . $table . '</table>' : '')
        . '<div style="background-color:#f8fafc;border-left:4px solid #F59E0B;padding:16px;"><p style="margin:0;font-size:14px;color:#334155;">'
        . nl2br(ex_h($message), false) . '</p></div></div>'
        . '<div style="background-color:#f1f5f9;padding:12px 24px;text-align:center;font-size:12px;color:#64748b;">Sent automatically from the inquiry form on exometalloys.com</div></div>';
}

/** Email a new inquiry. A failure is remembered, so the admin panel can show it. */
function ex_email_inquiry(array $q): void
{
    $about = trim($q['grade'] . ' ' . $q['product']);
    $html = ex_mail_html('New Website Inquiry / Quote Request', [
        'Name' => $q['name'], 'Email' => $q['email'], 'Phone' => $q['phone'] !== '' ? $q['phone'] : 'Not provided',
        'Alloy grade' => $q['grade'], 'Product' => $q['product'], 'Page' => $q['page_url'],
    ], $q['message']);
    ex_note_mail_result(ex_send_mail($about !== '' ? "New RFQ: $about - {$q['name']}" : "New Website Inquiry from {$q['name']}", $html, $q['email']));
}

function ex_note_mail_result(string $error): void
{
    if ($error !== '') {
        error_log('EXOMET: inquiry email could not be sent: ' . $error);
    }
    ExometDB::conn()->prepare("INSERT INTO settings (s_key, s_val) VALUES ('mail_error', :v) ON CONFLICT(s_key) DO UPDATE SET s_val = excluded.s_val")
        ->execute([':v' => $error]);
}
