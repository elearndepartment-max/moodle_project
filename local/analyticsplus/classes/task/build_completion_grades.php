<?php
namespace local_analyticsplus\task;

use core\task\scheduled_task;

defined('MOODLE_INTERNAL') || die();

class build_completion_grades extends scheduled_task {
    public function get_name(): string {
        return get_string('task_build_completion_grades', 'local_analyticsplus');
    }

    public function execute(): void {
        global $DB;

        mtrace('[analyticsplus] build_completion_grades started');

        // 1) Completion aggregate
        // total activities requiring completion per course:
        $courseMods = $DB->get_records_sql("
            SELECT cm.course, cm.id AS cmid
              FROM {course_modules} cm
             WHERE cm.completion <> 0
        ");

        $totalByCourse = [];
        foreach ($courseMods as $r) {
            $totalByCourse[(int)$r->course] = ($totalByCourse[(int)$r->course] ?? 0) + 1;
        }

        // completed per user/course:
        $completed = $DB->get_records_sql("
            SELECT cm.course AS courseid, c.userid, COUNT(*) AS completedcount, MAX(c.timemodified) AS lastcompleted
              FROM {course_modules_completion} c
              JOIN {course_modules} cm ON cm.id = c.coursemoduleid
             WHERE c.completionstate = 1 AND cm.completion <> 0
          GROUP BY cm.course, c.userid
        ");

        // Write ap_completion_user_course
        foreach ($completed as $row) {
            $courseid = (int)$row->courseid;
            $userid = (int)$row->userid;
            $total = (int)($totalByCourse[$courseid] ?? 0);
            $done = (int)$row->completedcount;
            $pct = $total > 0 ? round(($done / $total) * 100, 2) : 0;

            $rec = (object)[
                'userid' => $userid,
                'courseid' => $courseid,
                'totalactivities' => $total,
                'completedactivities' => $done,
                'completionpct' => $pct,
                'lastcompletedat' => (int)($row->lastcompleted ?? 0),
                'timemodified' => time(),
            ];

            $existing = $DB->get_record('ap_completion_user_course', ['userid' => $userid, 'courseid' => $courseid]);
            if ($existing) {
                $rec->id = $existing->id;
                $DB->update_record('ap_completion_user_course', $rec);
            } else {
                $DB->insert_record('ap_completion_user_course', $rec);
            }
        }

        // 2) Grade aggregate (MVP): use course total item if exists
        // grade_items.itemtype='course' gives total course grade.
        $grades = $DB->get_records_sql("
            SELECT gg.userid, gi.courseid,
                   gg.finalgrade, gi.grademax, gg.timemodified
              FROM {grade_items} gi
              JOIN {grade_grades} gg ON gg.itemid = gi.id
             WHERE gi.itemtype = 'course'
               AND gi.grademax > 0
               AND gg.finalgrade IS NOT NULL
        ");

        foreach ($grades as $g) {
            $pct = round(((float)$g->finalgrade / (float)$g->grademax) * 100, 2);
            $pass = ($pct >= 60) ? 1 : 0; // عدلها حسب سياسة النجاح عندكم

            $rec = (object)[
                'userid' => (int)$g->userid,
                'courseid' => (int)$g->courseid,
                'gradepct' => $pct,
                'passflag' => $pass,
                'lastgradedat' => (int)$g->timemodified,
                'timemodified' => time(),
            ];

            $existing = $DB->get_record('ap_grade_user_course', ['userid' => $rec->userid, 'courseid' => $rec->courseid]);
            if ($existing) {
                $rec->id = $existing->id;
                $DB->update_record('ap_grade_user_course', $rec);
            } else {
                $DB->insert_record('ap_grade_user_course', $rec);
            }
        }

        mtrace('[analyticsplus] build_completion_grades finished');
    }
}
