<?php
require_once(__DIR__ . '/../../config.php');

use local_analyticsplus\local\access_helper;
use local_analyticsplus\local\config;

require_login();

$systemcontext = context_system::instance();
$issiteviewer = access_helper::can_view_site();

if ($issiteviewer) {
    $PAGE->set_context($systemcontext);
} else {
    $courseids = access_helper::require_teacher_scope($USER->id);
    $PAGE->set_context(context_course::instance($courseids[0]));
}

$PAGE->set_url(new moodle_url('/local/analyticsplus/alerts.php'));
$PAGE->set_title(get_string('alerts_title', 'local_analyticsplus'));
$PAGE->set_heading(get_string('alerts_heading', 'local_analyticsplus'));

echo $OUTPUT->header();
global $DB;

echo html_writer::tag('h3', get_string('alerts_what_title', 'local_analyticsplus'));
echo html_writer::tag('ul',
    html_writer::tag('li', get_string('alerts_what_item1', 'local_analyticsplus')) .
    html_writer::tag('li', get_string('alerts_what_item2', 'local_analyticsplus')) .
    html_writer::tag('li', get_string('alerts_what_item3', 'local_analyticsplus'))
);

// Seed default rules once (admin/manager)
if ($issiteviewer && $DB->count_records('ap_alert_rule') == 0) {
    $rule1 = (object)[
        'name' => get_string('rule_inactive_14', 'local_analyticsplus'),
        'scope' => 'site',
        'courseid' => 0,
        'categoryid' => 0,
        'enabled' => 1,
        'conditionjson' => json_encode(['inactive_days_gte' => 14], JSON_UNESCAPED_UNICODE),
        'severity' => 'high',
        'cooldownhours' => config::default_cooldown_hours(),
        'createdby' => $USER->id,
        'timecreated' => time(),
    ];
    $rule2 = (object)[
        'name' => get_string('rule_completion_below_20', 'local_analyticsplus'),
        'scope' => 'site',
        'courseid' => 0,
        'categoryid' => 0,
        'enabled' => 1,
        'conditionjson' => json_encode(['completion_below_pct' => 20], JSON_UNESCAPED_UNICODE),
        'severity' => 'medium',
        'cooldownhours' => config::default_cooldown_hours(),
        'createdby' => $USER->id,
        'timecreated' => time(),
    ];
    $DB->insert_record('ap_alert_rule', $rule1);
    $DB->insert_record('ap_alert_rule', $rule2);
}

if ($issiteviewer) {
    echo html_writer::tag('h3', get_string('alerts_rules_active', 'local_analyticsplus'));
    $rules = $DB->get_records('ap_alert_rule', ['enabled' => 1]);

    $t = new html_table();
    $t->head = [
        get_string('col_rule_name', 'local_analyticsplus'),
        get_string('col_severity', 'local_analyticsplus'),
        get_string('col_cooldown', 'local_analyticsplus'),
        get_string('col_conditions', 'local_analyticsplus')
    ];
    $t->data = [];
    foreach ($rules as $r) {
        $t->data[] = [s($r->name), s($r->severity), (int)$r->cooldownhours, s($r->conditionjson)];
    }
    echo html_writer::table($t);
}

// Teacher scope filter
$params = [];
$where = '';
if (!$issiteviewer) {
    list($insql, $inparams) = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED, 'c');
    $where = " AND a.courseid $insql ";
    $params = array_merge($params, $inparams);
}

echo html_writer::tag('h3', get_string('alerts_recent', 'local_analyticsplus'));

$alerts = $DB->get_records_sql("
    SELECT a.*, u.firstname, u.lastname, c.fullname AS coursename, r.name AS rulename
      FROM {ap_alert_event} a
      JOIN {user} u ON u.id = a.userid
      JOIN {course} c ON c.id = a.courseid
      JOIN {ap_alert_rule} r ON r.id = a.ruleid
     WHERE u.deleted = 0
           $where
  ORDER BY a.timecreated DESC
     LIMIT 200
", $params);

$table2 = new html_table();
$table2->head = [
    get_string('col_time', 'local_analyticsplus'),
    get_string('col_rule', 'local_analyticsplus'),
    get_string('col_user', 'local_analyticsplus'),
    get_string('col_course', 'local_analyticsplus'),
    get_string('col_severity', 'local_analyticsplus'),
    get_string('col_status', 'local_analyticsplus'),
    get_string('col_reasons', 'local_analyticsplus')
];
$table2->data = [];

foreach ($alerts as $a) {
    $dj = json_decode($a->driversjson ?? '{}', true) ?: [];
    $reasons = isset($dj['reasons']) ? implode('; ', $dj['reasons']) : '';

    $table2->data[] = [
        userdate($a->timecreated),
        s($a->rulename),
        fullname((object)['firstname'=>$a->firstname,'lastname'=>$a->lastname]),
        format_string($a->coursename),
        s($a->severity),
        s($a->status),
        s($reasons),
    ];
}

echo html_writer::table($table2);
echo $OUTPUT->footer();
