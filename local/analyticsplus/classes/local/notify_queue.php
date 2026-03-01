<?php
namespace local_analyticsplus\local;

defined('MOODLE_INTERNAL') || die();

final class notify_queue {

    public static function enqueue(string $channel, int $userid, int $courseid, int $actorid, ?string $subject, string $body): int {
        global $DB;

        $now = time();
        $rec = (object)[
            'channel' => $channel,
            'userid' => $userid,
            'courseid' => $courseid,
            'actorid' => $actorid,
            'subject' => $subject,
            'body' => $body,
            'status' => 'pending',
            'attempts' => 0,
            'maxattempts' => config::notify_max_attempts(),
            'nextattempttime' => $now,
            'lasterror' => null,
            'timecreated' => $now,
            'timemodified' => $now,
        ];

        return (int)$DB->insert_record('ap_notify_queue', $rec);
    }

    public static function log_attempt(int $queueid, string $channel, int $userid, string $status, int $httpcode = 0, ?string $response = null, ?string $error = null): void {
        global $DB;
        $DB->insert_record('ap_notify_log', (object)[
            'queueid' => $queueid,
            'channel' => $channel,
            'userid' => $userid,
            'status' => $status,
            'httpcode' => $httpcode,
            'response' => $response,
            'error' => $error,
            'timecreated' => time(),
        ]);
    }

    public static function next_retry_delay_sec(int $attempts): int {
        // Exponential backoff: base * 2^(attempts-1), capped at 6 hours
        $base = config::notify_retry_base_sec();
        $delay = $base * (2 ** max(0, $attempts - 1));
        return min($delay, 21600);
    }
}
