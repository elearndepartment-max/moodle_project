<?php
require_once(__DIR__ . '/../../config.php');
require_once('classes/output/renderable.php');

require_login();

$systemcontext = context_system::instance();
$PAGE->set_context($systemcontext);
foreach (scandir($CFG->dirroot . '/local/edwiserreports/externaljs/build/') as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) != 'js') {
        continue;
    }
    $PAGE->requires->js(new moodle_url('/local/edwiserreports/externaljs/build/' . $file));
}
local_edwiserreports_get_required_strings_for_js();
local_edwiserreports\utility::load_color_pallets();

// Check capability.
$capname = 'report/edwiserreports_courseactivitiessummary:view';
if (!has_capability($capname, $context) &&
    !can_view_block($capname)) {
    throw new moodle_exception(get_string('noaccess', 'local_edwiserreports'));
}
// Check if user has access to any group.
$blockbase = new local_edwiserreports\block_base();
if (empty($blockbase->get_courses_of_user($USER->id))) {
    throw new moodle_exception('noaccess', 'local_edwiserreports');
}
// Add CSS for edwiserreports.
$PAGE->requires->css('/local/edwiserreports/styles/edwiserreports.min.css');

$PAGE->set_url(new moodle_url('/local/edwiserreports/atriskstudents.php'));
$PAGE->set_pagelayout('report');
$PAGE->set_title(get_string('atriskstudents', 'local_edwiserreports'));
$PAGE->set_heading(get_string('atriskstudents', 'local_edwiserreports'));

$renderer = $PAGE->get_renderer('local_edwiserreports');
$renderable = new \local_edwiserreports\output\atriskstudents_renderable();

echo $OUTPUT->header();
echo $renderer->render_atriskstudents($renderable);
echo $OUTPUT->footer();
