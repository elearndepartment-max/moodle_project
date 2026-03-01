<?php
namespace local_analyticsplus\task;

use core\task\scheduled_task;
use local_analyticsplus\local\config;

defined('MOODLE_INTERNAL') || die();

class build_assign_agg extends scheduled_task {

    public function get_name(): string {
        return 'Build assignment submission aggregates (late/on-time)';
    }

    public function execute(): void {
        global $DB;

        mtrace('[analyticsplus] build_assign_agg started');

        $days = config::late_window_days();
        $since = time() - ($days * 86400);

        // We will rebuild the last N days (simple + safe for 400 users).
        // 1) Delete window rows
        $sinceDay = gmdate('Y-m-d', $since);
        $DB->delete_records_select('ap_assign_user_course_daily', "day >= ?", [$sinceDay]);

        /**
         * Logic:
         * - Use mdl_assign (course)
         * - Use mdl_assign_submission:
         *    - status='submitted'
         *    - latest=1 (optional, but good)
         *    - timemodified >= $since
         * - Late if assign.duedate > 0 AND submission.timemodified > assign.duedate
         */
        $sql = "
            SELECT
              FROM_UNIXTIME(s.timemodified, '%Y-%m-%d') AS day,
              s.userid AS userid,
              a.course AS courseid,
              COUNT(*) AS submittedcount,
              SUM(CASE
                    WHEN a.duedate > 0 AND s.timemodified > a.duedate THEN 1
                    ELSE 0
                  END) AS latecount,
              MAX(s.timemodified) AS lastmod
            FROM {assign_submission} s
            JOIN {assign} a ON a.id = s.assignment
            WHERE s.status = 'submitted'
              AND s.timemodified >= :since
              AND s.userid > 0
            GROUP BY FROM_UNIXTIME(s.timemodified, '%Y-%m-%d'), s.userid, a.course
        ";

        // Note: FROM_UNIXTIME is MySQL-specific. You are on MySQL ✅.
        $rows = $DB->get_records_sql($sql, ['since' => $since]);

        foreach ($rows as $r) {
            $rec = (object)[
                'day' => $r->day,
                'userid' => (int)$r->userid,
                'courseid' => (int)$r->courseid,
                'submittedcount' => (int)$r->submittedcount,
                'latecount' => (int)$r->latecount,
                'timemodified' => time(),
            ];

            // Upsert by unique key (day, userid, courseid)
            $existing = $DB->get_record('ap_assign_user_course_daily', [
                'day' => $rec->day,
                'userid' => $rec->userid,
                'courseid' => $rec->courseid
            ]);

            if ($existing) {
                $rec->id = $existing->id;
                $DB->update_record('ap_assign_user_course_daily', $rec);
            } else {
                $DB->insert_record('ap_assign_user_course_daily', $rec);
            }
        }

        mtrace('[analyticsplus] build_assign_agg finished');
    }
}
