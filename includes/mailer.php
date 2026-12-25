<?php
declare(strict_types=1);

/**
 * Sends the inquiry emails. With a mailbox set in the admin panel the site logs in to it and
 * sends through it. Without one it uses the server's own mail(), which many hosts refuse.
 */

/** Send a plain text email. Returns '' when it was accepted, or the reason in plain words. */
function ex_send_mail(array $to, string $subject, string $body, string $replyTo = '', ?array $box = null): string
{
    $box ??= ex_mailbox();
    $from = $box['user'] !== '' ? $box['user'] : 'info@exometalloys.com';
    $oneLine = fn(string $s): string => trim((string) preg_replace('/[\r\n]+/', ' ', $s));
    $subject = mb_encode_mimeheader(mb_substr($oneLine($subject), 0, 150), 'UTF-8', 'B', "\r\n");
    $headers = [
        'From'                      => 'EXOMET ALLOYS website <' . $from . '>',
        'MIME-Version'              => '1.0',
        'Content-Type'              => 'text/plain; charset=UTF-8',
        'Content-Transfer-Encoding' => 'base64',
    ];
    if (filter_var($replyTo, FILTER_VALIDATE_EMAIL) !== false) {
        $headers['Reply-To'] = $replyTo;
    }
    $data = chunk_split(base64_encode(str_replace("\n", "\r\n", str_replace("\r\n", "\n", $body))), 76, "\r\n");

    if ($box['user'] === '') {
        return @mail(implode(', ', $to), $subject, $data, $headers, '-f' . $from)
            ? '' : 'The hosting server refused to send the email. Set a mailbox under Site Settings.';
    }

    $headers += [
        'To'         => implode(', ', $to),
        'Subject'    => $subject,
        'Date'       => date('r'),
        'Message-ID' => '<' . bin2hex(random_bytes(16)) . '@exometalloys.com>',
    ];
    $head = '';
    foreach ($headers as $k => $v) {
        $head .= "$k: $v\r\n";
    }
    return ex_smtp_send($box, $to, $head . "\r\n" . $data);
}

/** The mailbox saved in the admin panel. */
function ex_mailbox(): array
{
    $rows = ExometDB::conn()->query("SELECT s_key, s_val FROM settings WHERE s_key IN ('smtp_host', 'smtp_user', 'smtp_pass')")->fetchAll(PDO::FETCH_KEY_PAIR);
    return ['host' => $rows['smtp_host'] ?? 'smtp.hostinger.com', 'user' => $rows['smtp_user'] ?? '', 'pass' => $rows['smtp_pass'] ?? ''];
}

/** Log in to the mailbox over an encrypted connection and hand the message over. */
function ex_smtp_send(array $box, array $to, string $message): string
{
    [$host, $port] = explode(':', $box['host']) + [1 => '465'];
    $conn = @stream_socket_client("ssl://$host:$port", $errNo, $errText, 8);
    if (!$conn) {
        error_log("EXOMET: no connection to mail server $host:$port: $errText");
        return "Could not connect to the mail server $host.";
    }
    stream_set_timeout($conn, 8);
    $say = function (?string $line) use ($conn): string {
        if ($line !== null) {
            fwrite($conn, $line . "\r\n");
        }
        do {
            $reply = (string) fgets($conn, 1024);
        } while (isset($reply[3]) && $reply[3] === '-');
        return trim($reply);
    };
    $ok = fn(string $reply, string $codes): bool => $reply !== '' && str_contains($codes, substr($reply, 0, 3));

    try {
        if (!$ok($say(null), '220') || !$ok($say('EHLO www.exometalloys.com'), '250')) {
            return "The mail server $host did not answer correctly.";
        }
        $say('AUTH LOGIN');
        $say(base64_encode($box['user']));
        if (!$ok($say(base64_encode($box['pass'])), '235')) {
            return 'The mail server did not accept this mailbox address and password.';
        }
        $reply = $say('MAIL FROM:<' . $box['user'] . '>');
        $accepted = 0;
        foreach ($to as $address) {
            $reply = $say("RCPT TO:<$address>");
            if ($ok($reply, '250 251')) {
                $accepted++;
            } else {
                error_log("EXOMET: mail server refused a recipient: $reply");
            }
        }
        if ($accepted > 0) {
            $reply = $say('DATA');
            if ($ok($reply, '354')) {
                // A line that starts with a dot gets a second one, or it would end the message early
                $reply = $say(preg_replace('/^\./m', '..', rtrim($message, "\r\n")) . "\r\n.");
                if ($ok($reply, '250')) {
                    return $accepted === count($to) ? '' : 'The mail server refused some of the addresses. The others received the email.';
                }
            }
        }
        error_log("EXOMET: mail server refused the message: $reply");
        return 'The mail server refused the message: ' . mb_substr(mb_scrub($reply), 0, 200);
    } finally {
        @fwrite($conn, "QUIT\r\n");
        fclose($conn);
    }
}

/** The addresses listed under "Send Inquiries To" in the admin panel. */
function ex_inquiry_addresses(): array
{
    $list = array_map('trim', explode(',', ExometDB::getSettings()['inquiry_emails']));
    return array_values(array_unique(array_filter($list, fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL) !== false)));
}

/** Email a new inquiry. A failure is remembered, so the admin panel can show it. */
function ex_email_inquiry(array $q): bool
{
    $to = ex_inquiry_addresses();
    if (!$to) {
        return false;
    }
    $line = fn(string $s): string => trim((string) preg_replace('/[\r\n]+/', ' ', $s));
    $about = implode(' ', array_filter([$line($q['grade']), $line($q['product'])]));
    $body = "Name: {$line($q['name'])}\nEmail: {$q['email']}\nPhone: {$line($q['phone'])}\nAlloy grade: {$line($q['grade'])}\n"
        . "Product: {$line($q['product'])}\n\nMessage:\n{$q['message']}\n\nSent from page: {$line($q['page_url'])}\n\n"
        . "Reply to this email to answer the customer. All inquiries are also saved in the admin panel of the website.\n";
    $error = ex_send_mail($to, 'Website inquiry from ' . $line($q['name']) . ($about !== '' ? ': ' . $about : ''), $body, $q['email']);
    ex_note_mail_result($error);
    return $error === '';
}

function ex_note_mail_result(string $error): void
{
    if ($error !== '') {
        error_log('EXOMET: inquiry email could not be sent: ' . $error);
    }
    ExometDB::conn()->prepare("INSERT INTO settings (s_key, s_val) VALUES ('mail_error', :v) ON CONFLICT(s_key) DO UPDATE SET s_val = excluded.s_val")
        ->execute([':v' => $error]);
}
