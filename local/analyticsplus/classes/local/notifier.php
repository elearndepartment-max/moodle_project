<?php
namespace local_analyticsplus\local;

defined('MOODLE_INTERNAL') || die();

final class notifier {

    public static function render_template(string $body, \stdClass $student, \stdClass $course, \stdClass $teacher): string {
        $tpl = config::message_template();

        $repl = [
            '{firstname}' => $student->firstname ?? '',
            '{lastname}' => $student->lastname ?? '',
            '{coursename}' => $course->fullname ?? '',
            '{teachername}' => fullname($teacher),
            '{body}' => $body,
        ];

        return strtr($tpl, $repl);
    }

    public static function send_email(\stdClass $student, \stdClass $teacher, string $subject, string $plainbody): bool {
        if (!config::notify_email_enabled()) {
            return false;
        }
        // email_to_user($to, $from, $subject, $message)
        return (bool)email_to_user($student, $teacher, $subject, $plainbody);
    }

    /**
     * Telegram send: needs bot token and student's chat_id.
     * chat_id is fetched from a custom profile field shortname (default telegram_chatid).
     */
    public static function send_telegram(\stdClass $student, string $plainbody): bool {
        if (!config::notify_telegram_enabled()) {
            return false;
        }

        $token = trim((string)config::telegram_bot_token());
        if ($token === '') {
            return false;
        }

        $chatid = self::get_student_telegram_chatid((int)$student->id);
        if ($chatid === null || $chatid === '') {
            return false;
        }

        $url = 'https://api.telegram.org/bot' . $token . '/sendMessage';

        $payload = [
            'chat_id' => $chatid,
            'text' => $plainbody,
            'disable_web_page_preview' => true,
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $resp = curl_exec($ch);
        $err  = curl_error($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($resp === false || $code < 200 || $code >= 300) {
            // You can add logging to mdl_logstore or a custom table later
            return false;
        }
        return true;
    }

    private static function get_student_telegram_chatid(int $userid): ?string {
        global $DB;


        // Moodle custom profile fields live in user_info_field (shortname) and user_info_data (data).
         
        $sql = "
            SELECT code
              FROM {ap_telegram_link} d
             
             WHERE d.userid = :userid 
             LIMIT 1
        ";
       
        $rec = $DB->get_record_sql($sql, ['userid' => $userid]);
        if (!$rec) return null;

        return trim((string)$rec->code);
    }
}
