<?php
define('NO_DEBUG_DISPLAY', true);
define('NO_MOODLE_COOKIES', true);

require_once(__DIR__ . '/../../config.php');

$raw = file_get_contents('php://input');
if (!$raw) {
    http_response_code(200);
    exit;
}

$data = json_decode($raw, true);
if (!$data || empty($data['message']['text']) || empty($data['message']['chat']['id'])) {
    http_response_code(200);
    exit;
}

$text   = trim($data['message']['text']);
$chatid = (string)$data['message']['chat']['id'];

global $DB;
$now = time();

/*
 * نبحث عن code داخل النص (سواء أُرسل وحده أو مع /start)
 */
$code = preg_replace('/^\/start\s*/', '', $text);
$code = trim($code);

if ($code === '') {
    http_response_code(200);
    exit;
}

$link = $DB->get_record('ap_telegram_link', ['code' => $code, 'used' => 0]);
if (!$link) {
    http_response_code(200);
    exit;
}

if ((int)$link->expiresat < $now) {
    http_response_code(200);
    exit;
}

// ربط المستخدم
$link->used = 1;
$link->chatid = $chatid;
$link->timemodified = $now;
$DB->update_record('ap_telegram_link', $link);

http_response_code(200);
echo 'OK';
