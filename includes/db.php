<?php
declare(strict_types=1);

/**
 * EXOMET ALLOYS — PHP 8.2+ Core Database & Helper Layer (PDO SQLite)
 */

// Only the admin panel needs a session. Starting one on public pages stops browsers caching them.
function ex_start_session(): void
{
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        session_start();
    }
}

/** Company details used when the admin panel has no value of its own. */
const EX_SETTINGS = [
    'site_name'       => 'EXOMET ALLOYS',
    'tagline'         => 'Precision Metallurgy',
    'email'           => 'info@exometalloys.com',
    'email2'          => 'kiranpipefitting@gmail.com',
    'inquiry_emails'  => 'info@exometalloys.com, kiranpipefitting@gmail.com',
    'phone'           => '+91 7666666522',
    'phone2'          => '+91 9820652157',
    'landline'        => '022 66394468',
    'location'        => 'Mumbai, India • Worldwide Export',
    'address'         => 'Shop No. 7, 3rd Cross Lane, 7-11, 3rd Falkland Road, opp. 6th Khetwadi Back Road, Mumbai 400004, India',
    'works_address'   => 'Gala No. 3, National Highway No. 8, next to Baramasil Petrol Pump, near Kamatka Compound, Sativali, Vasai (E), Dist. Thane, India',
    'hours'           => '9 AM to 8 PM (India time)',
    'contact_person'  => 'Vikram Purohit',
    'footer_about'    => 'Supplier, stockist and exporter of nickel and other high-performance alloys since 1992, with our own forging works at Vasai, near Mumbai.',
    'footer_copy'     => '© 2026 EXOMET ALLOYS. All rights reserved.',
    'seo_title'       => 'Nickel Alloy Supplier & Exporter in Mumbai since 1992 — EXOMET ALLOYS',
    'seo_description' => 'EXOMET ALLOYS supplies Monel, Inconel, Incoloy and Hastelloy pipes, fittings, forgings, bars, sheets and wires from Mumbai, India. Orders from 1 kg. EN 10204 3.1 certificates.',
];

/** Texts that shipped with the first version of the site. They are replaced only if nobody edited them. */
const EX_OLD_SETTINGS = [
    'footer_about'    => 'Precision manufacturer and global exporter of high-performance nickel-based superalloys—serving aerospace, marine, oil & gas, power generation, and chemical industries worldwide from Mumbai, India.',
    'seo_title'       => 'EXOMET ALLOYS — Precision Nickel Superalloy Manufacturer & Global Supplier',
    'seo_description' => 'EXOMET ALLOYS manufactures and exports Monel, Inconel, Incoloy, and Hastelloy pipes, fittings, bars, sheets, and wires from Mumbai, India.',
];

final class ExometDB
{
    private static ?PDO $pdo = null;

    public static function conn(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $dataDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data';
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0775, true);
        }

        $dbPath = $dataDir . DIRECTORY_SEPARATOR . 'exomet.sqlite';
        $pdo = new PDO('sqlite:' . $dbPath, null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        // Create tables and defaults once, not on every page view
        $version = (int) $pdo->query('PRAGMA user_version')->fetchColumn();
        if ($version < 2 || getenv('EXOMET_ADMIN_PASSWORD') !== false) {
            self::initSchema($pdo);
            if ($version === 1) {
                $stmt = $pdo->prepare('UPDATE settings SET s_val = :new WHERE s_key = :k AND s_val = :old');
                foreach (EX_OLD_SETTINGS as $k => $old) {
                    $stmt->execute([':new' => EX_SETTINGS[$k], ':k' => $k, ':old' => $old]);
                }
            }
            $pdo->exec('PRAGMA user_version = 2');
        }
        self::$pdo = $pdo;
        return $pdo;
    }

    private static function initSchema(PDO $pdo): void
    {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS settings (
                s_key TEXT PRIMARY KEY,
                s_val TEXT NOT NULL
            );

            CREATE TABLE IF NOT EXISTS banners (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                badge TEXT NOT NULL DEFAULT '',
                title TEXT NOT NULL,
                subtitle TEXT NOT NULL DEFAULT '',
                cta_text TEXT NOT NULL DEFAULT 'Explore Products',
                cta_link TEXT NOT NULL DEFAULT '/nickel-alloy',
                cta2_text TEXT NOT NULL DEFAULT 'Request Quote',
                cta2_link TEXT NOT NULL DEFAULT '#quote-section',
                image_path TEXT NOT NULL,
                sort_order INTEGER NOT NULL DEFAULT 1,
                is_active INTEGER NOT NULL DEFAULT 1,
                updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS inquiries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL,
                phone TEXT NOT NULL DEFAULT '',
                grade TEXT NOT NULL DEFAULT '',
                product TEXT NOT NULL DEFAULT '',
                message TEXT NOT NULL,
                page_url TEXT NOT NULL DEFAULT '',
                status TEXT NOT NULL DEFAULT 'New',
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS admins (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT UNIQUE NOT NULL,
                password_hash TEXT NOT NULL,
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
            );
        ");

        // Seed default settings if empty
        $defaults = EX_SETTINGS;
        $stmt = $pdo->prepare('INSERT OR IGNORE INTO settings (s_key, s_val) VALUES (:k, :v)');
        foreach ($defaults as $k => $v) {
            $stmt->execute([':k' => $k, ':v' => $v]);
        }

        // Seed default 3x 1920x700 AI banners if empty
        $bannerCount = (int) $pdo->query('SELECT COUNT(*) FROM banners')->fetchColumn();
        if ($bannerCount === 0) {
            $bStmt = $pdo->prepare('
                INSERT INTO banners (badge, title, subtitle, cta_text, cta_link, cta2_text, cta2_link, image_path, sort_order, is_active)
                VALUES (:badge, :title, :subtitle, :cta_text, :cta_link, :cta2_text, :cta2_link, :image_path, :sort_order, 1)
            ');
            $seedBanners = [
                [
                    ':badge'      => 'EN 10204 / 3.1 Certified • Mumbai, India',
                    ':title'      => 'Engineered Nickel Superalloys Built for Extreme Environments',
                    ':subtitle'   => 'Precision-manufactured Monel, Inconel, Incoloy & Hastelloy pipes, forged fittings, bars, plates, and welding consumables exported globally.',
                    ':cta_text'   => 'Explore Product Range',
                    ':cta_link'   => '#products',
                    ':cta2_text'  => 'Browse 85+ Grades',
                    ':cta2_link'  => '#grades',
                    ':image_path' => 'exomet/image/banners/banner-1.jpg',
                    ':sort_order' => 1,
                ],
                [
                    ':badge'      => 'ASTM B165 / B444 / B622 • 100% Hydrostatic Tested',
                    ':title'      => 'Seamless Pipes, Forged Flanges & Precision Alloy Tubing',
                    ':subtitle'   => 'Cold-pilgered seamless pipes (OD 3–600 mm), ASME B16.9 butt-weld fittings, and solution-annealed heat exchanger tubes ready for global dispatch.',
                    ':cta_text'   => 'View Monel 400 Pipes',
                    ':cta_link'   => '/monel-400-seamless-pipe-tube',
                    ':cta2_text'  => 'Request Mill Quote',
                    ':cta2_link'  => '#quote-section',
                    ':image_path' => 'exomet/image/banners/banner-2.jpg',
                    ':sort_order' => 2,
                ],
                [
                    ':badge'      => 'Aerospace • Offshore Oil & Gas • Chemical Processing',
                    ':title'      => 'High-Temperature & Corrosion-Resistant Alloy Solutions',
                    ':subtitle'   => 'Trusted by mission-critical engineering projects in 50+ countries with full PMI spectroscopy, ultrasonic NDT, and third-party inspection.',
                    ':cta_text'   => 'Explore Inconel 625',
                    ':cta_link'   => '/inconel-625',
                    ':cta2_text'  => 'Industry Solutions',
                    ':cta2_link'  => '/solutions',
                    ':image_path' => 'exomet/image/banners/banner-3.jpg',
                    ':sort_order' => 3,
                ],
            ];
            foreach ($seedBanners as $b) {
                $bStmt->execute($b);
            }
        }

        // Create the first admin account only when EXOMET_ADMIN_PASSWORD is set on the server.
        // Existing accounts are never changed here.
        $adminCount = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
        $adminPass = (string) getenv('EXOMET_ADMIN_PASSWORD');
        if ($adminCount === 0 && strlen($adminPass) >= 8) {
            $aStmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (:u, :p)');
            $aStmt->execute([
                ':u' => 'admin',
                ':p' => password_hash($adminPass, PASSWORD_DEFAULT),
            ]);
        }
    }

    public static function getSettings(): array
    {
        $rows = self::conn()->query('SELECT s_key, s_val FROM settings')->fetchAll();
        $out = EX_SETTINGS;
        foreach ($rows as $r) {
            $out[$r['s_key']] = $r['s_val'];
        }
        return $out;
    }

    public static function getActiveBanners(): array
    {
        return self::conn()
            ->query('SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC, id ASC')
            ->fetchAll();
    }
}

function ex_h(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function ex_csrf_token(): string
{
    if (empty($_SESSION['ex_csrf'])) {
        $_SESSION['ex_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['ex_csrf'];
}

function ex_verify_csrf(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['ex_csrf']) && hash_equals($_SESSION['ex_csrf'], $token);
}

/** Prefer the smaller WebP copy of an image when there is one. */
function ex_webp(string $path): string
{
    $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $path);
    return is_string($webp) && is_file(dirname(__DIR__) . '/' . $webp) ? $webp : $path;
}

/** A phone number as a tel: link target. Indian landlines get the country code. */
function ex_tel(string $number): string
{
    $digits = (string) preg_replace('/[^0-9+]/', '', $number);
    return str_starts_with($digits, '0') ? '+91' . substr($digits, 1) : $digits;
}

/** Email a new inquiry to everyone listed under "Send inquiries to" in the admin panel. */
function ex_email_inquiry(array $q): bool
{
    $settings = ExometDB::getSettings();
    $to = array_filter(array_map('trim', explode(',', $settings['inquiry_emails'])), fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL) !== false);
    if (!$to) {
        return false;
    }
    $line = fn(string $s): string => trim((string) preg_replace('/[\r\n]+/', ' ', $s));
    $about = implode(' ', array_filter([$line($q['grade']), $line($q['product'])]));
    $subject = 'Website inquiry from ' . $line($q['name']) . ($about !== '' ? ': ' . $about : '');
    $body = "Name: {$line($q['name'])}\nEmail: {$q['email']}\nPhone: {$line($q['phone'])}\nAlloy grade: {$line($q['grade'])}\n"
        . "Product: {$line($q['product'])}\n\nMessage:\n{$q['message']}\n\nSent from page: {$line($q['page_url'])}\n\n"
        . "Reply to this email to answer the customer. All inquiries are also saved in the admin panel of the website.\n";
    $from = filter_var($settings['email'], FILTER_VALIDATE_EMAIL) && str_ends_with(strtolower($settings['email']), '@exometalloys.com') ? $settings['email'] : 'info@exometalloys.com';
    $sent = @mail(
        implode(', ', $to),
        mb_encode_mimeheader(mb_substr($subject, 0, 150), 'UTF-8', 'B', "\r\n"),
        str_replace("\n", "\r\n", str_replace("\r\n", "\n", $body)),
        [
            'From' => 'EXOMET ALLOYS website <' . $from . '>',
            'Reply-To' => $q['email'],
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => '8bit',
        ],
        '-f' . $from
    );
    if (!$sent) {
        error_log('EXOMET: inquiry email could not be sent');
    }
    return $sent;
}
