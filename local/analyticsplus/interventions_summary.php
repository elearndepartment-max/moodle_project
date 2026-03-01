<?php
require_once(__DIR__ . '/../../config.php');

use local_analyticsplus\local\access_helper;
use local_analyticsplus\local\config;

require_login();

global $DB, $USER, $OUTPUT, $PAGE;

$issiteviewer = access_helper::can_view_site();

if ($issiteviewer) {
    $PAGE->set_context(context_system::instance());
} else {
    $courseids = access_helper::require_teacher_scope($USER->id);
    $PAGE->set_context(context_course::instance($courseids[0]));
}

$PAGE->set_url(new moodle_url('/local/analyticsplus/interventions_summary.php'));
$PAGE->set_title(get_string('summary_title', 'local_analyticsplus'));
$PAGE->set_heading(get_string('summary_heading', 'local_analyticsplus'));

echo $OUTPUT->header();

$windowdays = config::intervention_window_days();
$lookback = config::summary_lookback_days();
$maxrows = config::summary_max_interventions();

echo html_writer::tag('h3', get_string('summary_what_title', 'local_analyticsplus'));
echo html_writer::tag('ul',
    html_writer::tag('li', get_string('summary_what_item1', 'local_analyticsplus')) .
    html_writer::tag('li', get_string('summary_what_item2', 'local_analyticsplus')) .
    html_writer::tag('li', get_string('summary_what_item3', 'local_analyticsplus'))
);
echo html_writer::tag('p', get_string('summary_params', 'local_analyticsplus', (object)[
    'window' => $windowdays,
    'lookback' => $lookback,
    'max' => $maxrows,
]));

// Helpers
function ap_day(int $ts): string { return gmdate('Y-m-d', $ts); }
function ap_add_days(string $day, int $days): string {
    $dt = new DateTime($day, new DateTimeZone('UTC'));
    $dt->modify(($days >= 0 ? '+' : '') . $days . ' days');
    return $dt->format('Y-m-d');
}
function ap_day_end_ts(string $day): int {
    $dt = new DateTime($day . ' 23:59:59', new DateTimeZone('UTC'));
    return $dt->getTimestamp();
}
function ap_completion_pct_upto(int $userid, int $courseid, int $endts): ?float {
    global $DB;
    $total = $DB->count_records_select('course_modules', "course = ? AND completion <> 0", [$courseid]);
    if ($total <= 0) return null;

    $rec = $DB->get_record_sql("
        SELECT COUNT(DISTINCT cmc.coursemoduleid) AS completed
          FROM {course_modules_completion} cmc
          JOIN {course_modules} cm ON cm.id = cmc.coursemoduleid
         WHERE cmc.userid = :userid
           AND cm.course = :courseid
           AND cm.completion <> 0
           AND cmc.completionstate = 1
           AND cmc.timemodified <= :endts
    ", ['userid' => $userid, 'courseid' => $courseid, 'endts' => $endts]);

    $completed = (int)($rec->completed ?? 0);
    return round(($completed / $total) * 100, 2);
}
function ap_grade_pct_upto(int $userid, int $courseid, int $endts): ?float {
    global $DB;
    $rec = $DB->get_record_sql("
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
    ", ['courseid' => $courseid, 'userid' => $userid, 'endts' => $endts]);

    if (!$rec) return null;
    return round(((float)$rec->finalgrade / (float)$rec->grademax) * 100.0, 2);
}
function ap_risk_upto_day(int $userid, int $courseid, string $endday): ?array {
    global $DB;
    $rec = $DB->get_record_sql("
        SELECT riskscore, riskband, day
          FROM {ap_risk_user_course_daily}
         WHERE userid = :userid AND courseid = :courseid AND day <= :endday
      ORDER BY day DESC
         LIMIT 1
    ", ['userid' => $userid, 'courseid' => $courseid, 'endday' => $endday]);

    if (!$rec) return null;
    return ['score' => (int)$rec->riskscore, 'band' => (string)$rec->riskband, 'day' => (string)$rec->day];
}
function ap_engagement_window(int $userid, int $courseid, string $startday, string $endday): array {
    global $DB;
    $rec = $DB->get_record_sql("
        SELECT COALESCE(SUM(activesec),0) AS sec,
               COALESCE(SUM(eventscount),0) AS events
          FROM {ap_user_course_daily}
         WHERE userid = :u AND courseid = :c
           AND day BETWEEN :s AND :e
    ", ['u' => $userid, 'c' => $courseid, 's' => $startday, 'e' => $endday]);

    return ['min' => round(((int)$rec->sec)/60, 1), 'events' => (int)$rec->events];
}

// Load interventions
$since = time() - ($lookback * 86400);

$params = ['since' => $since];
$where = " WHERE i.timecreated >= :since ";

if (!$issiteviewer) {
    $teacherCourses = array_keys(access_helper::teacher_courses($USER->id));
    if (!$teacherCourses) {
        echo $OUTPUT->notification(get_string('summary_no_courses', 'local_analyticsplus'), 'notifyproblem');
        echo $OUTPUT->footer();
        exit;
    }
    list($insql, $inparams) = $DB->get_in_or_equal($teacherCourses, SQL_PARAMS_NAMED, 'c');
    $where .= " AND i.courseid $insql AND i.actorid = :actorid ";
    $params = array_merge($params, $inparams);
    $params['actorid'] = $USER->id;
}

$interventions = $DB->get_records_sql("
    SELECT i.id, i.userid, i.courseid, i.actorid, i.type, i.timecreated, c.fullname AS coursename
      FROM {ap_intervention} i
      JOIN {course} c ON c.id = i.courseid
     $where
  ORDER BY i.timecreated DESC
     LIMIT $maxrows
", $params);

if (!$interventions) {
    echo $OUTPUT->notification(get_string('summary_none', 'local_analyticsplus'), 'notifymessage');
    echo $OUTPUT->footer();
    exit;
}

// Aggregate containers
$initStats = function() {
    return [
        'count' => 0,
        'improved' => 0, 'worsened' => 0, 'nochange' => 0, 'unknown' => 0,
        'sum_d_risk' => 0.0, 'n_d_risk' => 0,
        'sum_d_comp' => 0.0, 'n_d_comp' => 0,
        'sum_d_grade' => 0.0, 'n_d_grade' => 0,
        'sum_d_min' => 0.0,
        'sum_d_events' => 0.0,
        'coursename' => null,
    ];
};

$overall = $initStats();
$bytype = [];
$bycourse = [];

foreach ($interventions as $i) {
    $overall['count']++;

    $t = (int)$i->timecreated;
    $d0 = ap_day($t);

    $beforeStart = ap_add_days($d0, -$windowdays);
    $beforeEnd   = ap_add_days($d0, -1);
    $afterStart  = $d0;
    $afterEnd    = ap_add_days($d0, $windowdays - 1);

    $engB = ap_engagement_window((int)$i->userid, (int)$i->courseid, $beforeStart, $beforeEnd);
    $engA = ap_engagement_window((int)$i->userid, (int)$i->courseid, $afterStart, $afterEnd);

    $dMin = $engA['min'] - $engB['min'];
    $dEvents = $engA['events'] - $engB['events'];

    $bEndTs = ap_day_end_ts($beforeEnd);
    $aEndTs = ap_day_end_ts($afterEnd);

    $cB = ap_completion_pct_upto((int)$i->userid, (int)$i->courseid, $bEndTs);
    $cA = ap_completion_pct_upto((int)$i->userid, (int)$i->courseid, $aEndTs);
    $dComp = (!is_null($cB) && !is_null($cA)) ? ($cA - $cB) : null;

    $gB = ap_grade_pct_upto((int)$i->userid, (int)$i->courseid, $bEndTs);
    $gA = ap_grade_pct_upto((int)$i->userid, (int)$i->courseid, $aEndTs);
    $dGrade = (!is_null($gB) && !is_null($gA)) ? ($gA - $gB) : null;

    $rB = ap_risk_upto_day((int)$i->userid, (int)$i->courseid, $beforeEnd);
    $rA = ap_risk_upto_day((int)$i->userid, (int)$i->courseid, $afterEnd);
    $dRisk = (!is_null($rB) && !is_null($rA)) ? ($rA['score'] - $rB['score']) : null;

    $change = 'unknown';
    if (!is_null($dRisk)) {
        if ($dRisk < 0) $change = 'improved';
        else if ($dRisk > 0) $change = 'worsened';
        else $change = 'nochange';
    }

    $overall['sum_d_min'] += $dMin;
    $overall['sum_d_events'] += $dEvents;
    if (!is_null($dRisk)) { $overall['sum_d_risk'] += $dRisk; $overall['n_d_risk']++; }
    if (!is_null($dComp)) { $overall['sum_d_comp'] += $dComp; $overall['n_d_comp']++; }
    if (!is_null($dGrade)) { $overall['sum_d_grade'] += $dGrade; $overall['n_d_grade']++; }
    $overall[$change]++;

    $type = $i->type ?: 'unknown';
    if (!isset($bytype[$type])) $bytype[$type] = $initStats();
    $bytype[$type]['count']++;
    $bytype[$type]['sum_d_min'] += $dMin;
    $bytype[$type]['sum_d_events'] += $dEvents;
    if (!is_null($dRisk)) { $bytype[$type]['sum_d_risk'] += $dRisk; $bytype[$type]['n_d_risk']++; }
    if (!is_null($dComp)) { $bytype[$type]['sum_d_comp'] += $dComp; $bytype[$type]['n_d_comp']++; }
    if (!is_null($dGrade)) { $bytype[$type]['sum_d_grade'] += $dGrade; $bytype[$type]['n_d_grade']++; }
    $bytype[$type][$change]++;

    $cid = (int)$i->courseid;
    if (!isset($bycourse[$cid])) {
        $bycourse[$cid] = $initStats();
        $bycourse[$cid]['coursename'] = format_string($i->coursename);
    }
    $bycourse[$cid]['count']++;
    $bycourse[$cid]['sum_d_min'] += $dMin;
    $bycourse[$cid]['sum_d_events'] += $dEvents;
    if (!is_null($dRisk)) { $bycourse[$cid]['sum_d_risk'] += $dRisk; $bycourse[$cid]['n_d_risk']++; }
    if (!is_null($dComp)) { $bycourse[$cid]['sum_d_comp'] += $dComp; $bycourse[$cid]['n_d_comp']++; }
    if (!is_null($dGrade)) { $bycourse[$cid]['sum_d_grade'] += $dGrade; $bycourse[$cid]['n_d_grade']++; }
    $bycourse[$cid][$change]++;
}

$avg = function(float $sum, int $n): string {
    return $n <= 0 ? '-' : (string)round($sum / $n, 2);
};
$avgSimple = function(float $sum, int $n): string {
    return $n <= 0 ? '-' : (string)round($sum / $n, 2);
};

// Overall summary
echo html_writer::tag('h3', get_string('summary_overall_title', 'local_analyticsplus'));
echo html_writer::start_tag('ul');
echo html_writer::tag('li', get_string('summary_interventions_analyzed', 'local_analyticsplus', $overall['count']));
echo html_writer::tag('li', get_string('summary_risk_change_counts', 'local_analyticsplus', (object)[
    'improved' => $overall['improved'],
    'worsened' => $overall['worsened'],
    'nochange' => $overall['nochange'],
    'unknown' => $overall['unknown'],
]));
echo html_writer::tag('li', get_string('summary_avg_delta_risk', 'local_analyticsplus', $avg($overall['sum_d_risk'], $overall['n_d_risk'])));
echo html_writer::tag('li', get_string('summary_avg_delta_completion', 'local_analyticsplus', $avg($overall['sum_d_comp'], $overall['n_d_comp'])));
echo html_writer::tag('li', get_string('summary_avg_delta_grade', 'local_analyticsplus', $avg($overall['sum_d_grade'], $overall['n_d_grade'])));
echo html_writer::tag('li', get_string('summary_avg_delta_active', 'local_analyticsplus', $avgSimple($overall['sum_d_min'], $overall['count'])));
echo html_writer::tag('li', get_string('summary_avg_delta_events', 'local_analyticsplus', $avgSimple($overall['sum_d_events'], $overall['count'])));
echo html_writer::end_tag('ul');

// By type
echo html_writer::tag('h3', get_string('summary_by_type_title', 'local_analyticsplus'));
$typetable = new html_table();
$typetable->head = [
    get_string('col_type', 'local_analyticsplus'),
    get_string('col_count', 'local_analyticsplus'),
    get_string('col_improved', 'local_analyticsplus'),
    get_string('col_worsened', 'local_analyticsplus'),
    get_string('col_nochange', 'local_analyticsplus'),
    get_string('col_unknown', 'local_analyticsplus'),
    get_string('col_avg_delta_risk', 'local_analyticsplus'),
    get_string('col_avg_delta_completion', 'local_analyticsplus'),
    get_string('col_avg_delta_grade', 'local_analyticsplus'),
    get_string('col_avg_delta_active', 'local_analyticsplus'),
    get_string('col_avg_delta_events', 'local_analyticsplus'),
];
$typetable->data = [];

ksort($bytype);
foreach ($bytype as $type => $s) {
    $typetable->data[] = [
        s($type),
        (int)$s['count'],
        (int)$s['improved'],
        (int)$s['worsened'],
        (int)$s['nochange'],
        (int)$s['unknown'],
        $avg($s['sum_d_risk'], $s['n_d_risk']),
        $avg($s['sum_d_comp'], $s['n_d_comp']),
        $avg($s['sum_d_grade'], $s['n_d_grade']),
        $avgSimple($s['sum_d_min'], $s['count']),
        $avgSimple($s['sum_d_events'], $s['count']),
    ];
}
echo html_writer::table($typetable);

// Top courses
echo html_writer::tag('h3', get_string('summary_top_courses_title', 'local_analyticsplus'));

uasort($bycourse, function($a, $b) {
    $aHas = $a['n_d_risk'] > 0;
    $bHas = $b['n_d_risk'] > 0;
    if ($aHas && $bHas) {
        $avA = $a['sum_d_risk'] / $a['n_d_risk'];
        $avB = $b['sum_d_risk'] / $b['n_d_risk'];
        return $avA <=> $avB;
    }
    if ($aHas && !$bHas) return -1;
    if (!$aHas && $bHas) return 1;
    return $b['count'] <=> $a['count'];
});

$coursetable = new html_table();
$coursetable->head = [
    get_string('col_course', 'local_analyticsplus'),
    get_string('col_count', 'local_analyticsplus'),
    get_string('col_improved', 'local_analyticsplus'),
    get_string('col_worsened', 'local_analyticsplus'),
    get_string('col_nochange', 'local_analyticsplus'),
    get_string('col_unknown', 'local_analyticsplus'),
    get_string('col_avg_delta_risk', 'local_analyticsplus'),
    get_string('col_avg_delta_completion', 'local_analyticsplus'),
    get_string('col_avg_delta_grade', 'local_analyticsplus'),
    get_string('col_avg_delta_active', 'local_analyticsplus'),
    get_string('col_avg_delta_events', 'local_analyticsplus'),
];
$coursetable->data = [];

$shown = 0;
foreach ($bycourse as $cid => $s) {
    $coursetable->data[] = [
        s($s['coursename'] ?? ('Course ' . $cid)),
        (int)$s['count'],
        (int)$s['improved'],
        (int)$s['worsened'],
        (int)$s['nochange'],
        (int)$s['unknown'],
        $avg($s['sum_d_risk'], $s['n_d_risk']),
        $avg($s['sum_d_comp'], $s['n_d_comp']),
        $avg($s['sum_d_grade'], $s['n_d_grade']),
        $avgSimple($s['sum_d_min'], $s['count']),
        $avgSimple($s['sum_d_events'], $s['count']),
    ];
    $shown++;
    if ($shown >= 30) break;
}
echo html_writer::table($coursetable);

echo $OUTPUT->footer();
