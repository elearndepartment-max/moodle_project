<?php
namespace local_analyticsplus\task;

use core\task\scheduled_task;
use local_analyticsplus\local\config;
use local_analyticsplus\local\notifier;
use local_analyticsplus\local\notify_queue;

defined('MOODLE_INTERNAL') || die();

class send_notifications extends scheduled_task {

    public function get_name(): string {
        return 'Send queued notifications (email/telegram) with retries';
    }

    public function execute(): void {
        global $DB;

        $now = time();
        $batch = config::notify_batch_size();

        mtrace("[analyticsplus] send_notifications started, batch={$batch}");

        $items = $DB->get_records_sql("
            SELECT *
              FROM {ap_notify_queue}
             WHERE status IN ('pending','retry')
               AND nextattempttime <= :now
          ORDER BY nextattempttime ASC, id ASC
             LIMIT {$batch}
        ", ['now' => $now]);

        foreach ($items as $q) {
            $q->attempts = (int)$q->attempts + 1;
            $q->timemodified = $now;

            $student = $DB->get_record('user', ['id' => $q->userid], '*', MUST_EXIST);
            $teacher = $q->actorid ? $DB->get_record('user', ['id' => $q->actorid]) : null;
            $course = $q->courseid ? $DB->get_record('course', ['id' => $q->courseid]) : null;

            $sent = false;
            $httpcode = 0;
            $response = null;
            $error = null;

            try {
                if ($q->channel === 'email') {
                    if (!config::notify_email_enabled()) {
                        throw new \moodle_exception('Email disabled by settings');
                    }
                    $from = $teacher ?: \core_user::get_noreply_user();
                    $subject = $q->subject ?: 'Notification';
                    $sent = notifier::send_email($student, $from, $subject, $q->body);

                } else if ($q->channel === 'telegram') {
                    if (!config::notify_telegram_enabled()) {
                        throw new \moodle_exception('Telegram disabled by settings');
                    }
                    // send_telegram returns bool; we’ll treat transport details as internal
                    $sent = notifier::send_telegram($student, $q->body);

                } else {
                    throw new \moodle_exception('Unknown channel: ' . $q->channel);
                }
            } catch (\Throwable $e) {
                $sent = false;
                $error = $e->getMessage();
            }

            if ($sent) {
                $q->status = 'sent';
                $q->lasterror = null;
                $q->nextattempttime = 0;
                $DB->update_record('ap_notify_queue', $q);

                notify_queue::log_attempt((int)$q->id, $q->channel, (int)$q->userid, 'sent', $httpcode, $response, null);
            } else {
                $q->lasterror = $error ?: 'Send failed';
                if ($q->attempts >= (int)$q->maxattempts) {
                    $q->status = 'failed';
                    $q->nextattempttime = 0;
                } else {
                    $q->status = 'retry';
                    $q->nextattempttime = $now + notify_queue::next_retry_delay_sec((int)$q->attempts);
                }
                $DB->update_record('ap_notify_queue', $q);

                notify_queue::log_attempt((int)$q->id, $q->channel, (int)$q->userid, 'failed', $httpcode, $response, $q->lasterror);
            }
        }

        mtrace("[analyticsplus] send_notifications finished");
    }
}
