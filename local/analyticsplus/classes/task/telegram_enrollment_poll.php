<?php
namespace local_analyticsplus\task;

use core\task\scheduled_task;

defined('MOODLE_INTERNAL') || die();

class telegram_enrollment_poll extends scheduled_task {

    public function get_name(): string {
        return 'Telegram enrollment polling (link users)';
    }

    public function execute(): void {
        global $DB;

        $token = trim((string)get_config('local_analyticsplus', 'telegram_bot_token'));
        if ($token === '') {
            mtrace('[analyticsplus] telegram poll: missing token');
            return;
        }

        require_once($GLOBALS['CFG']->libdir . '/filelib.php');
        $curl = new \curl();

        $offset = (int)get_config('local_analyticsplus', 'telegram_update_offset');
        $url = 'https://api.telegram.org/bot' . $token . '/getUpdates';
        $params = ['timeout' => 0];
        if ($offset > 0) $params['offset'] = $offset;

        $resp = $curl->get($url . '?' . http_build_query($params));
        if (!$resp) return;

        $json = json_decode($resp, true);
        if (!$json || empty($json['ok']) || empty($json['result'])) return;

        $maxUpdateId = $offset;
        $now = time();

        foreach ($json['result'] as $u) {
            if (!isset($u['update_id'])) continue;
            $maxUpdateId = max($maxUpdateId, (int)$u['update_id']);

            $text  = $u['message']['text'] ?? '';
            $chatid = $u['message']['chat']['id'] ?? null;
            if (!$text || !$chatid) continue;

            $code = trim($text);

            $link = $DB->get_record('ap_telegram_link', ['code' => $code]);
            if (!$link) continue;
            if ((int)$link->used === 1) continue;
            if ((int)$link->expiresat < $now) continue;

            // Mark linked
            $link->used = 1;
            $link->chatid = (string)$chatid;
            $link->timemodified = $now;
            $DB->update_record('ap_telegram_link', $link);

            mtrace('[analyticsplus] telegram linked: userid=' . (int)$link->userid . ' chatid=' . (string)$chatid);
        }

        if ($maxUpdateId > 0) {
            set_config('telegram_update_offset', $maxUpdateId + 1, 'local_analyticsplus');
        }
    }
}
