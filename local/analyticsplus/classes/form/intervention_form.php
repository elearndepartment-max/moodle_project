<?php
namespace local_analyticsplus\form;

defined('MOODLE_INTERNAL') || die();

require_once($GLOBALS['CFG']->libdir . '/formslib.php');

class intervention_form extends \moodleform {

    public function definition() {
        global $DB, $USER;

        $mform = $this->_form;
        $customdata = $this->_customdata ?? [];
        $courses = $customdata['courses'] ?? [];
        $courseid = $customdata['courseid'] ?? 0;
        $useropts = $customdata['useropts'] ?? [];

        // Hidden action
        $mform->addElement('hidden', 'action', 'add');
        $mform->setType('action', PARAM_ALPHA);

        // Course selector
        $mform->addElement('select', 'courseid',
            get_string('field_course', 'local_analyticsplus'),
            $courses
        );
        $mform->setType('courseid', PARAM_INT);
        $mform->addRule('courseid', null, 'required', null, 'client');
$mform->addElement('text', 'usersearch',
    get_string('search_student', 'local_analyticsplus')
);
$mform->setType('usersearch', PARAM_RAW);

        // Student selector (depends on selected course; we pass options for currently selected course)
        // UX upgrade: use autocomplete instead of select (much nicer)
            $mform->addElement('select', 'userid',
            get_string('field_user', 'local_analyticsplus'),
            [] // empty, AJAX will populate
        );
        $mform->setType('userid', PARAM_INT);
        $mform->addRule('userid', null, 'required', null, 'client');
        // Type selector
        $typeopts = [
            'message'  => get_string('type_message', 'local_analyticsplus'),
            'email'    => get_string('type_email', 'local_analyticsplus'),
            'telegram' => get_string('type_telegram', 'local_analyticsplus'),
            'call'     => get_string('type_call', 'local_analyticsplus'),
            'meeting'  => get_string('type_meeting', 'local_analyticsplus'),
            'other'    => get_string('type_other', 'local_analyticsplus'),
        ];

        $mform->addElement('select', 'type', get_string('field_type', 'local_analyticsplus'), $typeopts);
        $mform->setType('type', PARAM_ALPHANUMEXT);
        $mform->setDefault('type', 'message');

        // Notes
        $mform->addElement('textarea', 'notes', get_string('field_notes', 'local_analyticsplus'),
            ['rows' => 4, 'cols' => 80]
        );
        $mform->setType('notes', PARAM_TEXT);

        // Submit button
        $this->add_action_buttons(true, get_string('btn_save_intervention', 'local_analyticsplus'));
    }

    public function validation($data, $files) {
        global $DB;

        $errors = parent::validation($data, $files);

        $courseid = (int)($data['courseid'] ?? 0);
        $userid = (int)($data['userid'] ?? 0);

        if ($courseid && $userid) {
            $enrolled = $DB->record_exists_sql("
                SELECT 1
                  FROM {user_enrolments} ue
                  JOIN {enrol} e ON e.id = ue.enrolid
                 WHERE ue.userid = :userid
                   AND e.courseid = :courseid
                   AND ue.status = 0
                   AND e.status = 0
            ", ['userid' => $userid, 'courseid' => $courseid]);

            if (!$enrolled) {
                $errors['userid'] = get_string('err_user_not_enrolled', 'local_analyticsplus');
            }
        }

        return $errors;
    }
}
