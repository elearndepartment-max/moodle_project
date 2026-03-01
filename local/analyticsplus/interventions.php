<?php
require_once(__DIR__ . '/../../config.php');

use local_analyticsplus\local\access_helper;
use local_analyticsplus\local\notifier;
use local_analyticsplus\local\notify_queue;
use local_analyticsplus\form\intervention_form;

require_login();

global $DB, $USER, $OUTPUT, $PAGE;

$issiteviewer = access_helper::can_view_site();

$PAGE->set_url(new moodle_url('/local/analyticsplus/interventions.php'));
$PAGE->set_title(get_string('interventions_title', 'local_analyticsplus'));
$PAGE->set_heading(get_string('interventions_heading', 'local_analyticsplus'));
$placeholder = json_encode(get_string('select_user_placeholder', 'local_analyticsplus'));




// Context + course scope
$courses = [];
$courseid = optional_param('courseid', 0, PARAM_INT);

// Manager: all courses; Teacher: my courses
if ($issiteviewer) {
    $PAGE->set_context(context_system::instance());
    $allcourses = $DB->get_records_sql("SELECT id, fullname FROM {course} WHERE id <> 1 ORDER BY fullname");
    foreach ($allcourses as $c) {
        $courses[(int)$c->id] = format_string($c->fullname);
    }
} else {
    $courseids = access_helper::require_teacher_scope($USER->id);
    $courses = access_helper::teacher_courses($USER->id);
    $PAGE->set_context(context_course::instance($courseids[0]));

    if (!$courseid && $courses) {
        $courseid = array_key_first($courses);
    }
    if ($courseid && empty($courses[$courseid])) {
        throw new moodle_exception('nopermissions', 'error', '', get_string('err_no_course_access', 'local_analyticsplus'));
    }
    if ($courseid) {
        require_capability('local/analyticsplus:intervene', context_course::instance($courseid));
    } else {
        require_capability('local/analyticsplus:intervene', context_course::instance($courseids[0]));
    }
}

// Load enrolled users for selected course (for autocomplete options)
$useropts = [];
if ($courseid) {
    $users = $DB->get_records_sql("
        SELECT DISTINCT u.id, u.firstname, u.lastname
          FROM {user} u
          JOIN {user_enrolments} ue ON ue.userid = u.id AND ue.status = 0
          JOIN {enrol} e ON e.id = ue.enrolid AND e.courseid = :courseid AND e.status = 0
         WHERE u.deleted = 0
      ORDER BY u.lastname, u.firstname
    ", ['courseid' => $courseid]);

    foreach ($users as $u) {
        $useropts[(int)$u->id] = fullname($u);
    }
}

// Build form (pass data)
$form = new intervention_form(null, [
    'courses' => $courses,
    'courseid' => $courseid,
    'useropts' => $useropts,
]);

// Cancel
if ($form->is_cancelled()) {
    redirect(new moodle_url('/local/analyticsplus/interventions.php'));
}

// Handle submit (PRG)
if ($data = $form->get_data()) {
    $courseid = (int)$data->courseid;
    $userid = (int)$data->userid;
    $type = (string)$data->type;
    $notes = (string)$data->notes;
    $now = time();

    // Re-check teacher course access + capability
    if (!$issiteviewer) {
        if (empty($courses[$courseid])) {
            throw new moodle_exception('nopermissions', 'error', '', get_string('err_no_course_access', 'local_analyticsplus'));
        }
        require_capability('local/analyticsplus:intervene', context_course::instance($courseid));
    }

    // Save intervention
    $DB->insert_record('ap_intervention', (object)[
        'userid' => $userid,
        'courseid' => $courseid,
        'actorid' => $USER->id,
        'type' => $type,
        'notes' => $notes,
        'timecreated' => $now,
    ]);

    // Queue notification if needed
    if ($type === 'email' || $type === 'telegram') {
        $student = $DB->get_record('user', ['id' => $userid], '*', MUST_EXIST);
        $course  = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
        $teacher = $DB->get_record('user', ['id' => $USER->id], '*', MUST_EXIST);

        $subject = get_string('email_subject_prefix', 'local_analyticsplus', format_string($course->fullname));
        $body = notifier::render_template($notes, $student, $course, $teacher);

        if ($type === 'email') {
            notify_queue::enqueue('email', (int)$student->id, (int)$course->id, (int)$teacher->id, $subject, $body);
            redirect(new moodle_url('/local/analyticsplus/interventions.php', ['courseid' => $courseid]),
                get_string('msg_email_queued', 'local_analyticsplus'), null, \core\output\notification::NOTIFY_SUCCESS);
        } else {
            notify_queue::enqueue('telegram', (int)$student->id, (int)$course->id, (int)$teacher->id, null, $body);
            redirect(new moodle_url('/local/analyticsplus/interventions.php', ['courseid' => $courseid]),
                get_string('msg_telegram_queued', 'local_analyticsplus'), null, \core\output\notification::NOTIFY_SUCCESS);
        }
    }

    redirect(new moodle_url('/local/analyticsplus/interventions.php', ['courseid' => $courseid]),
        get_string('msg_intervention_saved', 'local_analyticsplus'), null, \core\output\notification::NOTIFY_SUCCESS);
}

// Render
echo $OUTPUT->header();

echo html_writer::tag('h3', get_string('interventions_intro_title', 'local_analyticsplus'));
echo html_writer::tag('ul',
    html_writer::tag('li', get_string('interventions_intro_1', 'local_analyticsplus')) .
    html_writer::tag('li', get_string('interventions_intro_2', 'local_analyticsplus')) .
    html_writer::tag('li', get_string('interventions_intro_3', 'local_analyticsplus'))
);

// Tiny UX improvement: show a hint if course has many users
if ($courseid && count($useropts) > 500) {
    echo $OUTPUT->notification(get_string('hint_many_users_autocomplete', 'local_analyticsplus'), 'notifymessage');
}

$form->display();
echo html_writer::tag('script', <<<JS
$(function() {

    var \$course = $('#id_courseid');
    var \$search = $('#id_usersearch');
    var \$users  = $('#id_userid');
    var timer    = null;

    function clearUsers() {
        \$users.empty();
        \$users.append($('<option>', { value: '', text: '' }));
    }

    function loadUsers(courseid, query) {
        if (!courseid || !query || query.length < 2) {
            clearUsers();
            return;
        }

        $.ajax({
            url: M.cfg.wwwroot + '/lib/ajax/service.php',
            method: 'POST',
            dataType: 'json',
            data: {
                sesskey: M.cfg.sesskey,
                info: 'local_analyticsplus_user_search',
                args: JSON.stringify({
                    courseid: courseid,
                    query: query,
                    page: 0,
                    pagesize: 20
                })
            }
        }).done(function(resp) {
            clearUsers();

            if (!resp || !resp.data || !resp.data.results) {
                return;
            }

            resp.data.results.forEach(function(u) {
                \$users.append(
                    $('<option>', { value: u.id, text: u.text })
                );
            });
        }).fail(function(xhr) {
            console.error('AJAX error', xhr.responseText);
        });
    }

    // debounce typing
    \$search.on('keyup', function() {
        var courseid = parseInt(\$course.val(), 10) || 0;
        var query = \$(this).val();

        clearTimeout(timer);
        timer = setTimeout(function() {
            loadUsers(courseid, query);
        }, 300);
    });

    // reset when course changes
    \$course.on('change', function() {
        \$search.val('');
        clearUsers();
    });

});
JS
);


// Recent interventions list (same as before)
echo html_writer::tag('h3', $issiteviewer ? get_string('recent_interventions_site', 'local_analyticsplus')
                                         : get_string('recent_interventions_mycourses', 'local_analyticsplus'));

$params = [];
$where = '';
if (!$issiteviewer) {
    $mycourseids = array_keys($courses);
    if ($mycourseids) {
        list($insql, $inparams) = $DB->get_in_or_equal($mycourseids, SQL_PARAMS_NAMED, 'c');
        $where = " AND i.courseid $insql ";
        $params = array_merge($params, $inparams);
    } else {
        $where = " AND 1=0 ";
    }
}

$rows = $DB->get_records_sql("
    SELECT i.*, u.firstname, u.lastname, c.fullname AS coursename
      FROM {ap_intervention} i
      JOIN {user} u ON u.id = i.userid
      JOIN {course} c ON c.id = i.courseid
     WHERE u.deleted = 0
           $where
  ORDER BY i.timecreated DESC
     LIMIT 200
", $params);

$table = new html_table();
$table->head = [
    get_string('col_time', 'local_analyticsplus'),
    get_string('col_user', 'local_analyticsplus'),
    get_string('col_course', 'local_analyticsplus'),
    get_string('col_actorid', 'local_analyticsplus'),
    get_string('col_type', 'local_analyticsplus'),
    get_string('col_notes', 'local_analyticsplus')
];
$table->data = [];

foreach ($rows as $r) {
    $table->data[] = [
        userdate($r->timecreated),
        fullname((object)['firstname' => $r->firstname, 'lastname' => $r->lastname]),
        format_string($r->coursename),
        (int)$r->actorid,
        s($r->type),
        s($r->notes),
    ];
}

echo html_writer::table($table);

echo $OUTPUT->footer();
