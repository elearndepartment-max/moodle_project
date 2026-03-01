<?php
require_once(__DIR__ . '/../../config.php');

use local_analyticsplus\local\access_helper;
use local_analyticsplus\local\config;

require_login();

global $DB, $USER, $OUTPUT, $PAGE;

$issiteviewer = access_helper::can_view_site();
$windowdays = config::intervention_window_days();

// Page context
if ($issiteviewer) {
    $systemcontext = context_system::instance();
    $PAGE->set_context($systemcontext);
} else {
    $courseids = access_helper::require_teacher_scope($USER->id);
    $PAGE->set_context(context_course::instance($courseids[0]));
}

$PAGE->set_url(new moodle_url('/local/analyticsplus/intervention_outcomes.php'));
$PAGE->set_title(get_string('intervention_outcomes_title', 'local_analyticsplus'));
$PAGE->set_heading(
    get_string('intervention_outcomes_heading', 'local_analyticsplus', $windowdays)
);

echo $OUTPUT->header();

echo html_writer::tag('h3',
    get_string('intervention_outcomes_intro_title', 'local_analyticsplus')
);

echo html_writer::tag('ul',
    html_writer::tag('li', get_string('intervention_outcomes_intro_1', 'local_analyticsplus')) .
    html_writer::tag('li', get_string('intervention_outcomes_intro_2', 'local_analyticsplus')) .
    html_writer::tag('li', get_string('intervention_outcomes_intro_3', 'local_analyticsplus'))
);


// Scope filter for teacher
$params = [];
$where = " WHERE 1=1 ";

if (!$issiteviewer) {
    $teacherCourses = array_keys(access_helper::teacher_courses($USER->id));
    list($insql, $inparams) = $DB->get_in_or_equal($teacherCourses, SQL_PARAMS_NAMED, 'c');
    $where .= " AND i.courseid $insql AND i.actorid = :actorid ";
    $params = array_merge($params, $inparams);
    $params['actorid'] = $USER->id;
}

$limit = 200;

$interventions = $DB->get_records_sql("
    SELECT i.*, u.firstname, u.lastname, c.fullname AS coursename
      FROM {ap_intervention} i
      JOIN {user} u ON u.id = i.userid
      JOIN {course} c ON c.id = i.courseid
     $where
  ORDER BY i.timecreated DESC
     LIMIT $limit
", $params);

if (!$interventions) {
echo $OUTPUT->notification(
    get_string('intervention_outcomes_empty', 'local_analyticsplus'),
    'notifymessage'
);
    echo $OUTPUT->footer();
    exit;
}

// Helpers
function ap_day(int $ts): string {
    return gmdate('Y-m-d', $ts);
}
function ap_add_days(string $day, int $days): string {
    $dt = new DateTime($day, new DateTimeZone('UTC'));
    $dt->modify(($days >= 0 ? '+' : '') . $days . ' days');
    return $dt->format('Y-m-d');
}
function ap_day_end_ts(string $day): int {
    // End of UTC day: 23:59:59
    $dt = new DateTime($day . ' 23:59:59', new DateTimeZone('UTC'));
    return $dt->getTimestamp();
}

/**
 * Completion% up to a timestamp:
 * completed_count_up_to / total_completion_activities
 */
function ap_completion_pct_upto(int $userid, int $courseid, int $endts): array {
    global $DB;

    // Total activities requiring completion in this course
    $total = $DB->count_records_select('course_modules', "course = ? AND completion <> 0", [$courseid]);

    if ($total <= 0) {
        return ['total' => 0, 'completed' => 0, 'pct' => null];
    }

    // Count distinct completed modules up to endts
    $sql = "
        SELECT COUNT(DISTINCT cmc.coursemoduleid) AS completed
          FROM {course_modules_completion} cmc
          JOIN {course_modules} cm ON cm.id = cmc.coursemoduleid
         WHERE cmc.userid = :userid
           AND cm.course = :courseid
           AND cm.completion <> 0
           AND cmc.completionstate = 1
           AND cmc.timemodified <= :endts
    ";
    $rec = $DB->get_record_sql($sql, ['userid' => $userid, 'courseid' => $courseid, 'endts' => $endts]);

    $completed = (int)($rec->completed ?? 0);
    $pct = round(($completed / $total) * 100, 2);

    return ['total' => $total, 'completed' => $completed, 'pct' => $pct];
}

/**
 * Grade% (course total) up to a timestamp:
 * latest grade_grades.timemodified <= endts for grade_items(itemtype='course')
 */
function ap_grade_pct_upto(int $userid, int $courseid, int $endts): ?float {
    global $DB;

    $sql = "
        SELECT gg.finalgrade, gi.grademax
          FROM {grade_items} gi
          JOIN {grade_grades} gg ON gg.itemid = gi.id
         WHERE gi.courseid = :courseid
           AND gi.itemtype = 'course'
           AND gi.grademax > 0
           AND gg.userid = :userid
           AND gg.finalgrade IS NOT NULL
           AND gg.timemodified <= :endts
      ORDER BY gg.timemodified DESC
         LIMIT 1
    ";
    $rec = $DB->get_record_sql($sql, ['courseid' => $courseid, 'userid' => $userid, 'endts' => $endts]);

    if (!$rec) return null;

    $pct = ((float)$rec->finalgrade / (float)$rec->grademax) * 100.0;
    return round($pct, 2);
}
function ap_risk_upto_day(int $userid, int $courseid, string $endday): ?array {
    global $DB;

    $rec = $DB->get_record_sql("
        SELECT riskscore, riskband, day
          FROM {ap_risk_user_course_daily}
         WHERE userid = :userid
           AND courseid = :courseid
           AND day <= :endday
      ORDER BY day DESC
         LIMIT 1
    ", [
        'userid' => $userid,
        'courseid' => $courseid,
        'endday' => $endday
    ]);

    if (!$rec) return null;

    return [
        'day' => $rec->day,
        'score' => (int)$rec->riskscore,
        'band' => (string)$rec->riskband
    ];
}

$table = new html_table();
$table->head = [
    get_string('th_intervention_time', 'local_analyticsplus'),
    get_string('th_student', 'local_analyticsplus'),
    get_string('th_course', 'local_analyticsplus'),
    get_string('th_type', 'local_analyticsplus'),

    get_string('th_before_active', 'local_analyticsplus'),
    get_string('th_after_active', 'local_analyticsplus'),
    get_string('th_delta_active', 'local_analyticsplus'),

    get_string('th_before_events', 'local_analyticsplus'),
    get_string('th_after_events', 'local_analyticsplus'),
    get_string('th_delta_events', 'local_analyticsplus'),

    get_string('th_before_completion', 'local_analyticsplus'),
    get_string('th_after_completion', 'local_analyticsplus'),
    get_string('th_delta_completion', 'local_analyticsplus'),

    get_string('th_before_grade', 'local_analyticsplus'),
    get_string('th_after_grade', 'local_analyticsplus'),
    get_string('th_delta_grade', 'local_analyticsplus'),

    get_string('th_before_risk_score', 'local_analyticsplus'),
    get_string('th_before_risk_band', 'local_analyticsplus'),
    get_string('th_after_risk_score', 'local_analyticsplus'),
    get_string('th_after_risk_band', 'local_analyticsplus'),
    get_string('th_delta_risk', 'local_analyticsplus'),
    get_string('th_risk_change', 'local_analyticsplus'),
];

$table->data = [];

foreach ($interventions as $i) {
    $t = (int)$i->timecreated;
    $d0 = ap_day($t);

    // BEFORE window: [d0 - windowdays, d0 - 1]
    $beforeStart = ap_add_days($d0, -$windowdays);
    $beforeEnd   = ap_add_days($d0, -1);

    // AFTER window: [d0 + 0, d0 + (windowdays-1)]
    $afterStart = $d0;
    $afterEnd   = ap_add_days($d0, $windowdays - 1);

    // Engagement (active + events) from our daily aggregates inside windows
    $agg = $DB->get_record_sql("
    SELECT
      COALESCE(SUM(CASE WHEN d.day BETWEEN :bstart1 AND :bend1 THEN d.activesec ELSE 0 END),0) AS beforesec,
      COALESCE(SUM(CASE WHEN d.day BETWEEN :astart1 AND :aend1 THEN d.activesec ELSE 0 END),0) AS aftersec,
      COALESCE(SUM(CASE WHEN d.day BETWEEN :bstart2 AND :bend2 THEN d.eventscount ELSE 0 END),0) AS beforeevents,
      COALESCE(SUM(CASE WHEN d.day BETWEEN :astart2 AND :aend2 THEN d.eventscount ELSE 0 END),0) AS afterevents
    FROM {ap_user_course_daily} d
   WHERE d.userid = :userid
     AND d.courseid = :courseid
     AND d.day BETWEEN :range_start AND :range_end
", [
    'userid' => (int)$i->userid,
    'courseid' => (int)$i->courseid,

    'bstart1' => $beforeStart,
    'bend1'   => $beforeEnd,
    'astart1' => $afterStart,
    'aend1'   => $afterEnd,

    'bstart2' => $beforeStart,
    'bend2'   => $beforeEnd,
    'astart2' => $afterStart,
    'aend2'   => $afterEnd,

    'range_start' => $beforeStart,
    'range_end'   => $afterEnd,
]);


    $beforeMin = round(((int)$agg->beforesec) / 60, 1);
    $afterMin  = round(((int)$agg->aftersec) / 60, 1);
    $deltaMin  = round($afterMin - $beforeMin, 1);

    $beforeEvents = (int)$agg->beforeevents;
    $afterEvents  = (int)$agg->afterevents;
    $deltaEvents  = $afterEvents - $beforeEvents;

    // Completion/Grade are cumulative up to end of each window
    $beforeEndTs = ap_day_end_ts($beforeEnd);
    $afterEndTs  = ap_day_end_ts($afterEnd);

    $cBefore = ap_completion_pct_upto((int)$i->userid, (int)$i->courseid, $beforeEndTs);
    $cAfter  = ap_completion_pct_upto((int)$i->userid, (int)$i->courseid, $afterEndTs);

    $compBefore = $cBefore['pct'];
    $compAfter  = $cAfter['pct'];
    $compDelta  = (is_null($compBefore) || is_null($compAfter)) ? null : round($compAfter - $compBefore, 2);

    $gBefore = ap_grade_pct_upto((int)$i->userid, (int)$i->courseid, $beforeEndTs);
    $gAfter  = ap_grade_pct_upto((int)$i->userid, (int)$i->courseid, $afterEndTs);
    $gDelta  = (is_null($gBefore) || is_null($gAfter)) ? null : round($gAfter - $gBefore, 2);



    
    $rBefore = ap_risk_upto_day((int)$i->userid, (int)$i->courseid, $beforeEnd);
    $rAfter  = ap_risk_upto_day((int)$i->userid, (int)$i->courseid, $afterEnd);

    $rbScore = $rBefore ? $rBefore['score'] : null;
    $rbBand  = $rBefore ? $rBefore['band'] : null;

    $raScore = $rAfter ? $rAfter['score'] : null;
    $raBand  = $rAfter ? $rAfter['band'] : null;

    $rDelta = (!is_null($rbScore) && !is_null($raScore)) ? ($raScore - $rbScore) : null;

    $changeLabel = '-';
    if (!is_null($rDelta)) {
       if ($rDelta < 0) {
    $changeLabel = get_string('risk_improved', 'local_analyticsplus');
} else if ($rDelta > 0) {
    $changeLabel = get_string('risk_worsened', 'local_analyticsplus');
} else {
    $changeLabel = get_string('risk_nochange', 'local_analyticsplus');
}

    }
    // Display helpers
    // $fmtPct = function($v) {
    //     return is_null($v) ? '-' : (string)$v;
    // };

$fmt = function($v) {
    return is_null($v) ? '-' : (string)$v;
};

    $table->data[] = [
        userdate($t),
        fullname((object)['firstname' => $i->firstname, 'lastname' => $i->lastname]),
        format_string($i->coursename),
        s($i->type),

        $beforeMin, $afterMin, $deltaMin,
        $beforeEvents, $afterEvents, $deltaEvents,

        $fmt($compBefore), $fmt($compAfter), $fmt($compDelta),
        $fmt($gBefore), $fmt($gAfter), $fmt($gDelta),$fmt($rbScore),
$fmt($rbBand),
$fmt($raScore),
$fmt($raBand),
$fmt($rDelta),
$changeLabel,

    ];
}

echo html_writer::tag('h3', "Intervention Outcomes (last {$limit})");
echo html_writer::tag(
    'p',
    get_string('intervention_outcomes_footer', 'local_analyticsplus', $windowdays)
);
echo html_writer::table($table);

echo $OUTPUT->footer();
