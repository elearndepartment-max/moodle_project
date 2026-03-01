<?php
namespace local_analyticsplus\local;

defined('MOODLE_INTERNAL') || die();

final class access_helper {

    public static function can_view_site(): bool {
        $ctx = \context_system::instance();
        return has_capability('local/analyticsplus:viewsite', $ctx);
    }

    /**
     * Returns array of course IDs where user has teacher role assignment at course context.
     * Practical and fast. You can tighten later by checking actual capability in each context.
     */
    public static function teacher_course_ids(int $userid): array {
        global $DB;

        $sql = "
            SELECT c.id
              FROM {course} c
              JOIN {context} ctx ON ctx.instanceid = c.id AND ctx.contextlevel = :courselevel
              JOIN {role_assignments} ra ON ra.contextid = ctx.id AND ra.userid = :userid
             WHERE c.id <> 1
          GROUP BY c.id
          ORDER BY c.id";
        $params = ['courselevel' => CONTEXT_COURSE, 'userid' => $userid];

        $recs = $DB->get_records_sql($sql, $params);
        $ids = [];
        foreach ($recs as $r) {
            $ids[] = (int)$r->id;
        }
        return $ids;
    }

    public static function require_course_capability(int $courseid): void {
        $ctx = \context_course::instance($courseid);
        require_capability('local/analyticsplus:viewcourse', $ctx);
    }

    /**
     * Teacher scope guard: ensure user has at least one course, and has viewcourse capability in at least one.
     * For "all-my-courses", we will filter by course IDs; but we also want to block if none.
     */
    public static function require_teacher_scope(int $userid): array {
        $courseids = self::teacher_course_ids($userid);
        if (!$courseids) {
            throw new \moodle_exception('nopermissions', 'error', '', 'No teaching courses found.');
        }

        // Validate capability on first course (cheap). You can validate all if you want strictness.
        self::require_course_capability($courseids[0]);

        return $courseids;
    }
    public static function teacher_courses(int $userid): array {
    global $DB;
    $sql = "
        SELECT c.id, c.fullname
          FROM {course} c
          JOIN {context} ctx ON ctx.instanceid = c.id AND ctx.contextlevel = :courselevel
          JOIN {role_assignments} ra ON ra.contextid = ctx.id AND ra.userid = :userid
         WHERE c.id <> 1
      GROUP BY c.id, c.fullname
      ORDER BY c.fullname";
    $params = ['courselevel' => CONTEXT_COURSE, 'userid' => $userid];

    $recs = $DB->get_records_sql($sql, $params);
    $out = [];
    foreach ($recs as $r) {
        $out[(int)$r->id] = format_string($r->fullname);
    }
    return $out;
}

}
