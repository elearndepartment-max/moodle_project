<?php
define('NO_DEBUG_DISPLAY', true);
define('AJAX_SCRIPT', true);

require(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/classes/manager.php');

use local_tgnotify\manager;

// 1) Verify webhook secret header.
$expected = (string)get_config('local_tgnotify', 'webhooksecret');
if (empty($expected)) {
    http_response_code(500);
    echo 'Missing webhook secret';
    exit;
}

$got = $_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'] ?? '';
if (!hash_equals($expected, (string)$got)) {
    http_response_code(401);
    echo 'Unauthorized';
    exit;
}

// 2) Read update JSON.
$raw = file_get_contents('php://input');
$update = json_decode($raw, true);
if (!is_array($update)) {
    http_response_code(400);
    echo 'Bad JSON';
    exit;
}

// 3) Extract text.
$message = $update['message'] ?? null;
if (!is_array($message)) {
    // Could be edited_message, callback_query, etc. ignore.
    http_response_code(200);
    echo 'OK';
    exit;
}

$text = trim((string)($message['text'] ?? ''));
$chatid = (string)($message['chat']['id'] ?? '');
$tguserid = isset($message['from']['id']) ? (string)$message['from']['id'] : null;
$username = isset($message['from']['username']) ? (string)$message['from']['username'] : null;

// Only handle "/start CODE"
if (!preg_match('~^/start\s+([A-Z0-9-]{8,})$~', $text, $m)) {
    // You may optionally respond with help text.
    http_response_code(200);
    echo 'OK';
    exit;
}
$code = $m[1];

$userid = manager::consume_link_code($code, $chatid, $tguserid, $username);

if (!$userid) {
    // Invalid or expired
    manager::send_message($chatid, "❌ Invalid or expired code.\nPlease generate a new code from Moodle and try again.");
    http_response_code(200);
    echo 'OK';
    exit;
}

manager::send_message($chatid, "✅ Linked successfully! You will now receive course notifications here.");
http_response_code(200);
echo 'OK';
