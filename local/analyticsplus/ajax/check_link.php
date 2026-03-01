<?php
define('AJAX_SCRIPT', true);
require_once(__DIR__ . '/../../../config.php');

use local_analyticsplus\local\telegram_linker;

require_login();

header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'linked' => telegram_linker::is_user_linked((int)$USER->id)
]);
exit;







































