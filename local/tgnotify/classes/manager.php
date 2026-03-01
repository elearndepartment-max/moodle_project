<?php
namespace local_tgnotify;

defined('MOODLE_INTERNAL') || die();

class manager {
    public static function issue_link_code(int $userid): string {
        global $DB;

        $ttl = (int)get_config('local_tgnotify', 'code_ttl');
        if ($ttl <= 0) {
            $ttl = 600;
        }

        // Invalidate previous active codes for this user (optional but clean).
        $DB->execute(
            "UPDATE {local_tgnotify_link}
                SET usedat = :usedat
              WHERE userid = :userid AND usedat IS NULL AND expiresat > :now",
            ['usedat' => time(), 'userid' => $userid, 'now' => time()]
        );

        $code = self::generate_code();

        $rec = (object)[
            'userid' => $userid,
            'code' => $code,
            'createdat' => time(),
            'expiresat' => time() + $ttl,
            'usedat' => null,
            'chatid' => null,
            'tg_userid' => null,
        ];
        $DB->insert_record('local_tgnotify_link', $rec);

        return $code;
    }

    public static function get_active_link_code(int $userid): string {
        global $DB;
        $now = time();

        $rec = $DB->get_record_sql(
            "SELECT *
               FROM {local_tgnotify_link}
              WHERE userid = :userid
                AND usedat IS NULL
                AND expiresat > :now
           ORDER BY id DESC",
            ['userid' => $userid, 'now' => $now],
            IGNORE_MISSING
        );

        if ($rec && !empty($rec->code)) {
            return $rec->code;
        }
        return self::issue_link_code($userid);
    }

    public static function consume_link_code(string $code, string $chatid, ?string $tguserid, ?string $username): ?int {
        global $DB;

        $now = time();
        $link = $DB->get_record_sql(
            "SELECT *
               FROM {local_tgnotify_link}
              WHERE code = :code
                AND usedat IS NULL
                AND expiresat > :now",
            ['code' => $code, 'now' => $now],
            IGNORE_MISSING
        );

        if (!$link) {
            return null;
        }

        // Upsert user mapping.
        $existing = $DB->get_record('local_tgnotify_user', ['userid' => $link->userid], '*', IGNORE_MISSING);

        $data = (object)[
            'userid' => $link->userid,
            'chatid' => $chatid,
            'tg_userid' => $tguserid,
            'username' => $username,
            'lastseen' => $now,
        ];

        if ($existing) {
            $data->id = $existing->id;
            // Preserve firstlinked.
            $data->firstlinked = $existing->firstlinked ?? $now;
            $DB->update_record('local_tgnotify_user', $data);
        } else {
            $data->firstlinked = $now;
            $DB->insert_record('local_tgnotify_user', $data);
        }

        // Mark code used.
        $DB->update_record('local_tgnotify_link', (object)[
            'id' => $link->id,
            'usedat' => $now,
            'chatid' => $chatid,
            'tg_userid' => $tguserid
        ]);

        return (int)$link->userid;
    }

    public static function get_linked_chatid(int $userid): ?string {
        global $DB;
        $rec = $DB->get_record('local_tgnotify_user', ['userid' => $userid], 'chatid', IGNORE_MISSING);
        return $rec ? (string)$rec->chatid : null;
    }

    public static function send_message(string $chatid, string $text): bool {
        $token = (string)get_config('local_tgnotify', 'bottoken');
        if (empty($token) || empty($chatid)) {
            return false;
        }

        $url = "https://api.telegram.org/bot{$token}/sendMessage";
        $payload = [
            'chat_id' => $chatid,
            'text' => $text,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true,
        ];

        $curl = new \curl();
        $resp = $curl->post($url, $payload);

        return ($resp !== false && $resp !== '');
    }

    public static function cleanup_expired_links(): void {
        global $DB;
        $now = time();
        // Delete expired and unused older than now.
        $DB->delete_records_select('local_tgnotify_link', 'expiresat < :now AND usedat IS NULL', ['now' => $now]);
        // Optional: delete used codes older than 7 days.
        $DB->delete_records_select('local_tgnotify_link', 'usedat IS NOT NULL AND usedat < :old', ['old' => $now - 7 * DAYSECS]);
    }

    private static function generate_code(): string {
        // 10 bytes => 20 hex chars; format for readability.
        $raw = bin2hex(random_bytes(10));
        $raw = strtoupper($raw);
        return substr($raw, 0, 4) . '-' . substr($raw, 4, 4) . '-' . substr($raw, 8, 4);
    }

    public static function get_bot_username_hint(): string {
        // Optional hint; you can hardcode your bot username here if you want.
        // Example: return 'YourBotName';
        return 'YourBotName';
    }
}
