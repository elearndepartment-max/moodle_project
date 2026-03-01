<?php
defined('MOODLE_INTERNAL') || die();

function local_uistyles_before_standard_html_head() {
    global $PAGE;

    if ($PAGE->url->get_path() == '/mod/quiz/attempt.php') {

        $PAGE->requires->css('/local/uistyles/styles/ui.css');

    }
    if ($PAGE->url->get_path() == '/question/edit.php') {
        $PAGE->requires->css('/local/uistyles/flexible_table/participants.css');
    }
    
}
