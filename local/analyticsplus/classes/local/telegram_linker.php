<?php
namespace local_analyticsplus\local;

defined('MOODLE_INTERNAL') || die();

final class telegram_linker {

    public static function is_user_linked(int $userid): bool {
        global $DB;
        $rec = $DB->get_record('ap_telegram_link', ['userid' => $userid], 'used, chatid');
        return $rec && (int)$rec->used === 1 && !empty($rec->chatid);
    }

    public static function get_or_create_link(int $userid, int $ttlsec = 3600): \stdClass {
        global $DB;
        $now = time();

        $rec = $DB->get_record('ap_telegram_link', ['userid' => $userid]);
        if ($rec && (int)$rec->used === 0 && (int)$rec->expiresat > $now) {
            return $rec; // still valid
        }

        // Create new code
        $code = substr(bin2hex(random_bytes(16)), 0, 16); // 16 hex chars
        $obj = (object)[
            'userid' => $userid,
            'code' => $code,
            'expiresat' => $now + $ttlsec,
            'used' => 0,
            'chatid' => null,
            'timecreated' => $now,
            'timemodified' => $now,
        ];

        if ($rec) {
            $obj->id = $rec->id;
            $DB->update_record('ap_telegram_link', $obj);
            return $DB->get_record('ap_telegram_link', ['id' => $rec->id], '*', MUST_EXIST);
        } else {
            $id = $DB->insert_record('ap_telegram_link', $obj);
            return $DB->get_record('ap_telegram_link', ['id' => $id], '*', MUST_EXIST);
        }
    }
}

