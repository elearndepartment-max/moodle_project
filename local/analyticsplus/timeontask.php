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

$PAGE->set_url(new moodle_url('/local/analyticsplus/timeontask.php'));
$PAGE->set_title(get_string('timeontask_title', 'local_analyticsplus'));
$PAGE->set_heading(get_string('timeontask_heading', 'local_analyticsplus'));

echo $OUTPUT->header();
global $DB;

echo html_writer::tag('h3', get_string('timeontask_what_title', 'local_analyticsplus'));
echo html_writer::tag('ul',
    html_writer::tag('li', get_string('timeontask_what_item1', 'local_analyticsplus')) .
    html_writer::tag('li', get_string('timeontask_what_item2', 'local_analyticsplus')) .
    html_writer::tag('li', get_string('timeontask_what_item3', 'local_analyticsplus'))
);

$since = gmdate('Y-m-d', time() - (7 * 86400));
$params = ['since' => $since];
$where = '';

if (!$issiteviewer) {
    list($insql, $inparams) = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED, 'c');
    $where = " AND d.courseid $insql ";
    $params = array_merge($params, $inparams);
}

echo html_writer::tag('h3', $issiteviewer
    ? get_string('timeontask_top_courses', 'local_analyticsplus')
    : get_string('timeontask_my_courses', 'local_analyticsplus')
);

$rows = $DB->get_records_sql("
    SELECT d.courseid, c.fullname AS coursename,
           SUM(d.activesec) AS activesec, SUM(d.eventscount) AS events
      FROM {ap_user_course_daily} d
      JOIN {course} c ON c.id = d.courseid
     WHERE d.day >= :since
           $where
  GROUP BY d.courseid, c.fullname
  ORDER BY activesec DESC
     LIMIT 100
", $params);

$table = new html_table();
$table->head = [
    get_string('col_course', 'local_analyticsplus'),
    get_string('timeontask_col_active_hours', 'local_analyticsplus'),
    get_string('timeontask_col_events_7d', 'local_analyticsplus'),
];
$table->data = [];

foreach ($rows as $r) {
    $hours = round(((int)$r->activesec) / 3600, 2);
    $table->data[] = [
        format_string($r->coursename),
        $hours,
        (int)$r->events
    ];
}

echo html_writer::table($table);
echo $OUTPUT->footer();
