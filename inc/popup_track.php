<?php
/**
 * AJAX Pop-up View & Click Event Tracker
 * Increments view and click statistics for active pop-up campaigns with same-origin & rate-limit guards.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/functions.php';

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Same-origin check when Origin or Referer header is provided
$expected_host = strtolower(preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? '')));
$origin_header = trim((string)($_SERVER['HTTP_ORIGIN'] ?? ''));
$referer_header = trim((string)($_SERVER['HTTP_REFERER'] ?? ''));
if ($expected_host !== '') {
    $source_url = $origin_header !== '' ? $origin_header : $referer_header;
    if ($source_url !== '') {
        $source_host = strtolower((string)(parse_url($source_url, PHP_URL_HOST) ?? ''));
        if ($source_host !== '' && $source_host !== $expected_host) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Forbidden origin']);
            exit;
        }
    }
}

$raw = file_get_contents('php://input');
$data = json_decode((string)$raw, true);

if (!is_array($data) || empty($data['popup_id']) || empty($data['event'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid payload']);
    exit;
}

$popup_id = intval($data['popup_id']);
$event = strtolower(trim((string)$data['event']));

if ($popup_id <= 0 || !in_array($event, ['view', 'click'], true)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid event payload']);
    exit;
}

// Lightweight per-IP rate limiting (max 30 tracking events per 60s window)
$client_ip = admin_client_ip();
$rl_dir = DIR_CACHE . 'ratelimit/';
if (!is_dir($rl_dir)) {
    @mkdir($rl_dir, 0755, true);
}
$rl_file = $rl_dir . 'popup_' . hash('sha256', $client_ip) . '.json';
$now = time();
$rl_data = ['window' => $now, 'count' => 0];
if (is_file($rl_file)) {
    $decoded = json_decode((string)@file_get_contents($rl_file), true);
    if (is_array($decoded) && isset($decoded['window'], $decoded['count']) && ($now - (int)$decoded['window']) < 60) {
        $rl_data = ['window' => (int)$decoded['window'], 'count' => (int)$decoded['count']];
    }
}
if ($rl_data['count'] >= 30) {
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Too many requests']);
    exit;
}
$rl_data['count']++;
@file_put_contents($rl_file, json_encode($rl_data), LOCK_EX);

try {
    $now_wib = date('Y-m-d H:i:s');
    if ($event === 'view') {
        Database::query(
            "UPDATE popups SET views_count = views_count + 1
             WHERE id = ? AND status = 1
               AND (start_date IS NULL OR start_date <= ?)
               AND (end_date IS NULL OR end_date >= ?)",
            [$popup_id, $now_wib, $now_wib]
        );
    } else {
        Database::query(
            "UPDATE popups SET clicks_count = clicks_count + 1
             WHERE id = ? AND status = 1
               AND (start_date IS NULL OR start_date <= ?)
               AND (end_date IS NULL OR end_date >= ?)",
            [$popup_id, $now_wib, $now_wib]
        );
    }
    echo json_encode(['success' => true]);
    exit;
} catch (Exception $e) {
    error_log("Failed tracking popup event: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
    exit;
}
