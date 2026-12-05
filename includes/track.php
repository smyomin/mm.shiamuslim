<?php
require_once __DIR__ . '/db.php';

function track_view(): void
{
    try {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || http_response_code() !== 200) {
            return;
        }
        if (($_SERVER['HTTP_DNT'] ?? '') === '1') {
            return;
        }
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        if ($ua === '' || preg_match('/bot|crawl|spider|slurp|facebookexternalhit|preview|monitor|curl|wget|python|httpclient|headless/i', $ua)) {
            return;
        }

        $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
        if (isset($_GET['id']) && ctype_digit((string) $_GET['id'])) {
            $path .= '?id=' . (int) $_GET['id'];
        }
        $path = substr($path, 0, 120);

        $tz = new DateTimeZone('Asia/Yangon');
        $day = (new DateTime('now', $tz))->format('Y-m-d');
        $lang = ($GLOBALS['lang'] ?? 'en') === 'my' ? 'my' : 'en';
        $device = stripos($ua, 'mobi') !== false ? 'mobile' : 'desktop';

        $c = require __DIR__ . '/../config.local.php';
        $visitor = hash_hmac('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . $ua, $c['pass'] . '|' . $day);

        $pdo = db();
        $pdo->prepare('INSERT INTO stats_daily (day, path, lang, device, views) VALUES (?, ?, ?, ?, 1) ON DUPLICATE KEY UPDATE views = views + 1')
            ->execute([$day, $path, $lang, $device]);
        $pdo->prepare('INSERT IGNORE INTO stats_visitors (day, visitor_hash) VALUES (?, ?)')
            ->execute([$day, $visitor]);

        if (random_int(1, 200) === 1) {
            $pdo->prepare('DELETE FROM stats_visitors WHERE day < ?')
                ->execute([(new DateTime('-90 days', $tz))->format('Y-m-d')]);
        }
    } catch (Throwable $e) {
        // Counting must never break a page.
    }
}