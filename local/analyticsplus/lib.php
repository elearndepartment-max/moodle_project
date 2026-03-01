<?php
defined('MOODLE_INTERNAL') || die();

// function local_analyticsplus_before_http_headers() {
//     global $USER;

//     if (!isloggedin() || isguestuser()) return;

//     // اجعل الأدمن يتجاوز (اختياري)
//     if (has_capability('moodle/site:config', \context_system::instance())) return;

//     $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';

//     // صفحات مسموحة بدون ربط
//     $allowed = [
//         '/local/analyticsplus/telegram_link.php',
//         '/login/logout.php',
//     ];
//     foreach ($allowed as $a) {
//         if (strpos($path, $a) === 0) return;
//     }

//     require_once(__DIR__ . '/classes/local/telegram_linker.php');
//     if (!\local_analyticsplus\local\telegram_linker::is_user_linked((int)$USER->id)) {
//         redirect(new \moodle_url('/local/analyticsplus/telegram_link.php', ['forced' => 1]));
//     }
// }
