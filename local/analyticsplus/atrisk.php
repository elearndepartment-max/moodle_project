<?php
require_once(__DIR__ . '/../../config.php');

use local_analyticsplus\local\access_helper;

require_login();

$systemcontext = context_system::instance();
$issiteviewer = access_helper::can_view_site();

if ($issiteviewer) {
    $PAGE->set_context($systemcontext);
} else {
    $courseids = access_helper::require_teacher_scope($USER->id);
    $PAGE->set_context(context_course::instance($courseids[0]));
}

$PAGE->set_url(new moodle_url('/local/analyticsplus/atrisk.php'));
$PAGE->set_title(get_string('atrisk_title', 'local_analyticsplus'));
$PAGE->set_heading(get_string('atrisk_heading', 'local_analyticsplus'));

echo $OUTPUT->header();
global $DB;

// Build course filter for teacher
$where = '';
$params = [];
if (!$issiteviewer) {
    list($insql, $inparams) = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED, 'c');
    $where = " AND r.courseid $insql ";
    $params = array_merge($params, $inparams);
}

echo html_writer::tag('h3', get_string('atrisk_what_title', 'local_analyticsplus'));
echo html_writer::tag('ul',
    html_writer::tag('li', get_string('atrisk_what_item1', 'local_analyticsplus')) .
    html_writer::tag('li', get_string('atrisk_what_item2', 'local_analyticsplus')) .
    html_writer::tag('li', get_string('atrisk_what_item3', 'local_analyticsplus'))
);

// Summary by band
$summary = $DB->get_records_sql("
    SELECT r.riskband, COUNT(*) AS cnt
      FROM {ap_risk_user_course} r
      JOIN {user} u ON u.id = r.userid
     WHERE u.deleted = 0
           $where
  GROUP BY r.riskband
", $params);

$cntBy = ['high' => 0, 'medium' => 0, 'low' => 0];
foreach ($summary as $s) {
    if (isset($cntBy[$s->riskband])) {
        $cntBy[$s->riskband] = (int)$s->cnt;
    }
}

echo html_writer::tag('h3', get_string('atrisk_overview', 'local_analyticsplus'));
echo html_writer::start_tag('ul');
echo html_writer::tag('li', get_string('risk_high', 'local_analyticsplus') . ': ' . $cntBy['high']);
echo html_writer::tag('li', get_string('risk_medium', 'local_analyticsplus') . ': ' . $cntBy['medium']);
echo html_writer::tag('li', get_string('risk_low', 'local_analyticsplus') . ': ' . $cntBy['low']);
echo html_writer::end_tag('ul');

// Top list
$rows = $DB->get_records_sql("
    SELECT r.*, u.firstname, u.lastname, c.fullname AS coursename
      FROM {ap_risk_user_course} r
      JOIN {user} u ON u.id = r.userid
      JOIN {course} c ON c.id = r.courseid
     WHERE u.deleted = 0
           $where
  ORDER BY r.riskscore DESC, r.scoredat DESC
     LIMIT 200
", $params);

echo html_writer::tag('h3', get_string('atrisk_top_students', 'local_analyticsplus'));

$table = new html_table();
$table->head = [
    get_string('col_user', 'local_analyticsplus'),
    get_string('col_course', 'local_analyticsplus'),
    get_string('col_score', 'local_analyticsplus'),
    get_string('col_band', 'local_analyticsplus'),
    get_string('col_reasons', 'local_analyticsplus'),
    get_string('col_details', 'local_analyticsplus'),
];

$table->data = [];

foreach ($rows as $r) {
    $drivers = json_decode($r->driversjson ?? '{}', true) ?: [];
    $reasons = isset($drivers['main_reasons'])
        ? implode(', ', $drivers['main_reasons'])
        : '';

    $details = [];
    if (isset($drivers['last_activity_days'])) {
        $details[] = get_string('detail_inactive_days', 'local_analyticsplus', (int)$drivers['last_activity_days']);
    }
    if (isset($drivers['completion_pct'])) {
        $details[] = get_string('detail_completion', 'local_analyticsplus', (float)$drivers['completion_pct']);
    }
    if (isset($drivers['grade_pct'])) {
        $details[] = get_string('detail_grade', 'local_analyticsplus', (float)$drivers['grade_pct']);
    }
    if (isset($drivers['active_sec_7d'])) {
        $details[] = get_string(
            'detail_active_7d',
            'local_analyticsplus',
            round(((int)$drivers['active_sec_7d']) / 60, 1)
        );
    }

    $table->data[] = [
        fullname((object)['firstname' => $r->firstname, 'lastname' => $r->lastname]),
        format_string($r->coursename),
        (int)$r->riskscore,
        s($r->riskband),
        s($reasons),
        s(implode(' | ', $details)),
    ];
}

echo html_writer::table($table);
echo $OUTPUT->footer();
