<?php
/**
 * First-Party Analytics & Event Collector
 * Lightweight, non-blocking endpoint (called via navigator.sendBeacon / fetch keepalive)
 * that records page views and conversion events with channel attribution into MySQL.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/functions.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Ignore logged-in admin browsing in production so internal previews don't skew metrics.
// In local DEV_MODE, allow recording so developers/admins can verify tracking locally.
if ((!defined('DEV_MODE') || !DEV_MODE) && is_admin()) {
    echo json_encode(['success' => true, 'skipped' => 'admin']);
    exit;
}

// Filter out known crawlers, bots, scanners, HTTP clients, and headless scrapers
$ua = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
$bot_ua_pattern = '/bot|crawl|spider|slurp|mediapartners|headless|lighthouse|pagespeed|gtmetrix|pingdom|uptimerobot|curl|wget|python|scrapy|aiohttp|httpx|go-http-client|axios|node-fetch|okhttp|java\/|libwww|playwright|puppeteer|selenium|phantom|zgrab|censys|shodan|masscan|nuclei|nikto|sqlmap|postman|insomnia|ahrefs|semrush|mj12bot|dotbot|dataforseo|bingpreview|facebookexternalhit|facebookbot|meta-externalagent|whatsapp|telegrambot|discordbot|twitterbot|linkedinbot|yandex|baiduspider|bytespider|sogou|duckduckbot|gptbot|oai-searchbot|chatgpt-user|claudebot|anthropic|cohere-ai|ccbot|diffbot|omgili|perplexitybot|petalbot|applebot|amazonbot|googleother|google-inspectiontool|adsbot|storebot/i';
if ($ua === '' || strlen($ua) < 20 || preg_match($bot_ua_pattern, $ua)) {
    echo json_encode(['success' => true, 'skipped' => 'bot']);
    exit;
}

// Reject spoofed cross-origin / headerless automated POST floods in production
if (!defined('DEV_MODE') || !DEV_MODE) {
    $origin_hdr  = trim((string) ($_SERVER['HTTP_ORIGIN'] ?? ''));
    $referer_hdr = trim((string) ($_SERVER['HTTP_REFERER'] ?? ''));
    $accept_lang = trim((string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''));
    $host_now    = strtolower(preg_replace('/^www\./', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));

    $is_trusted_host = static function (string $url) use ($host_now): bool {
        if ($url === '') return false;
        $h = strtolower(preg_replace('/^www\./', '', (string) (parse_url($url, PHP_URL_HOST) ?? '')));
        if ($h === '') return false;
        return ($host_now !== '' && $h === $host_now)
            || $h === 'urbanoffice.co.id'
            || substr($h, -18) === '.urbanoffice.co.id';
    };

    if ($origin_hdr !== '' && !$is_trusted_host($origin_hdr)) {
        echo json_encode(['success' => true, 'skipped' => 'origin']);
        exit;
    }
    if ($origin_hdr === '' && $referer_hdr !== '' && !$is_trusted_host($referer_hdr)) {
        echo json_encode(['success' => true, 'skipped' => 'referer']);
        exit;
    }
    if ($origin_hdr === '' && $referer_hdr === '' && $accept_lang === '') {
        echo json_encode(['success' => true, 'skipped' => 'no_browser_headers']);
        exit;
    }
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data) || empty($data['event_name'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid payload']);
    exit;
}

$allowed_events = [
    'page_view',
    'booking_cta_click',
    'webapp_portal_click',
    'whatsapp_click',
    'lead_form_submit',
    'homepage_search',
];

$event_name = strtolower(trim((string) ($data['event_name'] ?? '')));
if (!in_array($event_name, $allowed_events, true)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Unsupported event']);
    exit;
}

$allowed_channels = [
    'google_ads',
    'meta_ads',
    'paid_ads',
    'geo_ai',
    'seo_organic',
    'social_organic',
    'referral',
    'direct',
];

$channel = strtolower(trim((string) ($data['traffic_channel'] ?? 'direct')));
if (!in_array($channel, $allowed_channels, true)) {
    $channel = 'direct';
}

$clip = static function ($val, int $max): ?string {
    $s = trim((string) ($val ?? ''));
    if ($s === '') return null;
    if (function_exists('mb_substr')) {
        return mb_substr($s, 0, $max, 'UTF-8');
    }
    return substr($s, 0, $max);
};

$page_path = $clip($data['page_path'] ?? '/', 255) ?: '/';
// Never record admin panel paths, legacy WordPress spam numeric URLs (/6386047680), or probe paths
if (
    strpos($page_path, '/admin') === 0 ||
    strpos($page_path, '/admin/') !== false ||
    preg_match('#^/\d{5,}/?$#', $page_path) ||
    preg_match('#^/(?:wp-|xmlrpc\.php|\.env|\.git|vendor/|phpmyadmin)#i', $page_path)
) {
    echo json_encode(['success' => true, 'skipped' => 'non_content_path']);
    exit;
}

$ip = $_SERVER['REMOTE_ADDR'] ?? '';
if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $ip = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
}
$ip = $clip($ip, 45);

// Lightweight file-based per-IP rate limit (blocks bot floods BEFORE hitting MySQL)
if ($ip !== null && $ip !== '' && (!defined('DEV_MODE') || !DEV_MODE)) {
    $rl_dir = DIR_CACHE . 'analytics_rl/';
    if (!is_dir($rl_dir)) {
        @mkdir($rl_dir, 0755, true);
        @file_put_contents($rl_dir . '.htaccess', "Require all denied\n");
    }
    // Probabilistic cleanup (~1% of hits) to keep tiny footprint
    if (mt_rand(1, 100) === 1 && is_dir($rl_dir)) {
        $cutoff = time() - 300;
        foreach (glob($rl_dir . '*.json') ?: [] as $old_f) {
            if (@filemtime($old_f) < $cutoff) {
                @unlink($old_f);
            }
        }
    }
    $rl_file = $rl_dir . hash('sha256', $ip) . '.json';
    $now = time();
    $window = 60; // seconds
    $bucket = ['ts' => $now, 'total' => 0, 'pv' => 0];
    $fp = @fopen($rl_file, 'c+');
    if ($fp) {
        if (@flock($fp, LOCK_EX)) {
            $content = stream_get_contents($fp);
            $decoded = $content ? json_decode($content, true) : null;
            if (is_array($decoded) && isset($decoded['ts']) && ($now - (int) $decoded['ts']) < $window) {
                $bucket = $decoded;
            }
            $bucket['total'] = (int) ($bucket['total'] ?? 0) + 1;
            if ($event_name === 'page_view') {
                $bucket['pv'] = (int) ($bucket['pv'] ?? 0) + 1;
            }
            $blocked = ($bucket['total'] > 60) || ($event_name === 'page_view' && $bucket['pv'] > 25);
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, json_encode($bucket));
            fflush($fp);
            @flock($fp, LOCK_UN);
            fclose($fp);
            if ($blocked) {
                echo json_encode(['success' => true, 'skipped' => 'rate_limit']);
                exit;
            }
        } else {
            fclose($fp);
        }
    }
}

$raw_sid = trim((string) ($data['session_id'] ?? ''));
$session_hash = ($raw_sid !== '')
    ? hash('sha256', $raw_sid)
    : hash('sha256', ($ip ?? '') . '|' . $ua . '|' . date('Y-m-d'));

$device_type = 'desktop';
if (preg_match('/ipad|tablet|playbook|silk/i', $ua)) {
    $device_type = 'tablet';
} elseif (preg_match('/mobile|android|iphone|ipod|blackberry|opera mini|iemobile/i', $ua)) {
    $device_type = 'mobile';
}

$traffic_source   = $clip($data['traffic_source'] ?? 'direct', 100) ?: 'direct';
$traffic_medium   = $clip($data['traffic_medium'] ?? 'none', 64) ?: 'none';
$traffic_campaign = $clip($data['traffic_campaign'] ?? null, 150);
if ($traffic_campaign === '(none)') {
    $traffic_campaign = null;
}
$landing_page = $clip($data['landing_page'] ?? $page_path, 255);
$service_name = $clip($data['service_name'] ?? null, 100);
$branch_slug  = $clip($data['branch_slug'] ?? null, 80);
$wa_channel   = $clip($data['wa_channel'] ?? null, 20);
$event_detail = $clip($data['event_detail'] ?? null, 255);

try {
    Database::insert(
        "INSERT INTO analytics_events
            (session_hash, event_name, traffic_channel, traffic_source, traffic_medium, traffic_campaign, page_path, landing_page, service_name, branch_slug, wa_channel, event_detail, device_type, ip_address)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
        [
            $session_hash,
            $event_name,
            $channel,
            $traffic_source,
            $traffic_medium,
            $traffic_campaign,
            $page_path,
            $landing_page,
            $service_name,
            $branch_slug,
            $wa_channel,
            $event_detail,
            $device_type,
            $ip,
        ]
    );
    echo json_encode(['success' => true]);
    exit;
} catch (Exception $e) {
    error_log('Analytics track error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false]);
    exit;
}
